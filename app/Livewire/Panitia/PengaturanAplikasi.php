<?php

namespace App\Livewire\Panitia;

use App\Models\AppSetting;
use App\Models\User;
use App\Models\SchoolInfo;
use App\Services\BackupService;
use App\Exports\ParticipantsExport;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PengaturanAplikasi extends Component
{
    use WithFileUploads, WithPagination;

    public $activeTab = 'umum';
    public bool $hasPermission = true;
    
    // Tab: Umum
    public $site_name;
    public $site_logo;
    public $current_logo;

    // Tab: Tampilan Home
    public $home_marquee_text;
    public $home_hero_btn1_text;
    public $home_hero_btn1_link;
    public $home_hero_btn2_text;
    public $home_hero_btn2_link;
    public $home_hero_slides = [];
    public $temp_slide_images = [];

    // Tab: Akun Panitia
    public $showUserModal = false;
    public $userId;
    public $user_name, $user_nip, $user_email, $user_password, $user_password_confirmation;
    public $showPermissionModal = false;
    public $user_permissions = []; // To store dashboard toggles


    // Tab: Halaman Informasi
    public $informasi_judul;
    public $info_jadwal = [];
    public $info_persyaratan;
    public $info_jalur;
    public $info_prosedur;
    public $info_catatan;
    public $info_no_hp_pengaduan;

    // Tab: Backup & Restore
    public $backups = [];
    public $restoreFile;
    public $confirmPassword;
    public $isProcessing = false;
    public $dbDumpToolFound = true;

    // Import/Export Panitia
    public $importFile;
    public $importPreviewData = [];

    public function updatedImportFile()
    {
        $this->validate([
            'importFile' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $data = Excel::toArray(new \App\Imports\UsersImport, $this->importFile);
            if (isset($data[0])) {
                $this->importPreviewData = array_slice($data[0], 0, 10); // Preview first 10 rows
            }
        } catch (\Exception $e) {
            $this->addError('importFile', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    public function mount()
    {
        // Only superadmin and admin_sekolah can access this
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->hasPermission = false;
        }

        // Load Umum
        $this->site_name = get_setting('site_name', 'SPMB');
        $this->current_logo = get_setting('site_logo');

        // Load Home
        $this->home_marquee_text = get_setting('home_marquee_text', 'Pendaftaran Calon Peserta Didik Baru telah dibuka. Silakan lengkapi berkas Anda sesuai jadwal yang telah ditentukan.');
        $this->home_hero_btn1_text = get_setting('home_hero_btn1_text', 'Informasi');
        $this->home_hero_btn1_link = get_setting('home_hero_btn1_link', '/informasi');
        $this->home_hero_btn2_text = get_setting('home_hero_btn2_text', 'Kuota Pendaftaran');
        $this->home_hero_btn2_link = get_setting('home_hero_btn2_link', '/kuota-pendaftaran');
        
        $slidesJson = get_setting('home_hero_slides');
        $decodedSlides = json_decode($slidesJson, true);
        $this->home_hero_slides = is_array($decodedSlides) ? $decodedSlides : [
            [
                'image' => '',
                'welcome_text' => 'Selamat Datang',
                'main_title' => 'Sistem Penerimaan Murid Baru (SPMB)',
                'subtitle' => 'Tahun 2026',
                'school_name' => $this->site_name
            ]
        ];

        // Load Halaman Informasi
        $this->informasi_judul = get_setting('informasi_judul', 'Informasi Penting SPMB');
        $this->info_catatan = get_setting('info_catatan');
        $this->info_persyaratan = get_setting('info_persyaratan');
        $this->info_jalur = get_setting('info_jalur');
        $this->info_prosedur = get_setting('info_prosedur');
        $this->info_no_hp_pengaduan = get_setting('info_no_hp_pengaduan', '628123456789');
        
        $jadwalJson = get_setting('info_jadwal');
        $decodedJadwal = json_decode($jadwalJson, true);
        $this->info_jadwal = is_array($decodedJadwal) ? $decodedJadwal : [];

        if ($this->activeTab === 'backup') {
            $this->loadBackups();
            $this->checkDbDumpTool();
        }
    }

    public function checkDbDumpTool()
    {
        $connection = config('database.default');
        $cmd = ($connection === 'pgsql') ? 'which pg_dump' : 'which mysqldump || which mariadb-dump';

        $process = proc_open($cmd, [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ], $pipes);
        
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        
        fclose($pipes[1]);
        fclose($pipes[2]);
        
        $returnCode = proc_close($process);
        
        $this->dbDumpToolFound = ($returnCode === 0);
    }

    public function setTab($tab)
    {
        if ($tab === 'akun' && !Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            return;
        }
        if ($tab === 'backup' && !Auth::user()->hasRole('superadmin')) {
            return;
        }
        $this->activeTab = $tab;
        if ($tab === 'akun') {
            $this->resetPage();
        }
        if ($tab === 'backup') {
            $this->loadBackups();
            $this->checkDbDumpTool();
        }
    }

    public function saveUmum()
    {
        $this->validate(['site_name' => 'required|min:3', 'site_logo' => 'nullable|image|max:2048']);
        AppSetting::updateOrCreate(['key' => 'site_name'], ['value' => $this->site_name, 'type' => 'string']);
        if ($this->site_logo) {
            $path = $this->site_logo->store('settings', 'public');
            AppSetting::updateOrCreate(['key' => 'site_logo'], ['value' => $path, 'type' => 'string']);
            $this->current_logo = $path;
            $this->site_logo = null;
        }
        Cache::flush();
        session()->flash('success', 'Pengaturan umum berhasil diperbarui.');
    }

    public function saveTheme(string $theme)
    {
        $allowedThemes = ['ocean-blue', 'forest-green', 'royal-purple', 'crimson-red', 'midnight-dark'];
        if (!in_array($theme, $allowedThemes)) {
            session()->flash('error', 'Tema tidak valid.');
            return;
        }
        AppSetting::updateOrCreate(['key' => 'app_theme'], ['value' => $theme, 'type' => 'string']);
        Cache::flush();
        session()->flash('success', 'Tema berhasil diubah ke ' . ucwords(str_replace('-', ' ', $theme)) . '. Refresh halaman untuk melihat perubahan.');
        $this->activeTab = 'tema';
    }

    public function addSlide()
    {
        $this->home_hero_slides[] = ['image' => '', 'welcome_text' => 'Selamat Datang', 'main_title' => 'Judul Baru', 'subtitle' => 'Sub Judul', 'school_name' => $this->site_name];
    }

    public function removeSlide($index)
    {
        unset($this->home_hero_slides[$index]);
        $this->home_hero_slides = array_values($this->home_hero_slides);
    }

    public function saveHome()
    {
        $this->validate(['home_marquee_text' => 'required', 'home_hero_btn1_text' => 'required', 'home_hero_btn1_link' => 'required', 'home_hero_btn2_text' => 'required', 'home_hero_btn2_link' => 'required']);
        $finalSlides = [];
        foreach ($this->home_hero_slides as $index => $slide) {
            $slideData = $slide;
            if (isset($this->temp_slide_images[$index]) && $this->temp_slide_images[$index]) {
                $path = $this->temp_slide_images[$index]->store('settings/home', 'public');
                $slideData['image'] = $path;
            }
            $finalSlides[] = $slideData;
        }
        AppSetting::updateOrCreate(['key' => 'home_marquee_text'], ['value' => $this->home_marquee_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn1_text'], ['value' => $this->home_hero_btn1_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn1_link'], ['value' => $this->home_hero_btn1_link, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn2_text'], ['value' => $this->home_hero_btn2_text, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_btn2_link'], ['value' => $this->home_hero_btn2_link, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'home_hero_slides'], ['value' => json_encode($finalSlides), 'type' => 'json']);
        $this->home_hero_slides = $finalSlides;
        $this->temp_slide_images = [];
        Cache::flush();
        session()->flash('success', 'Tampilan Home berhasil diperbarui.');
    }

    public function openUserModal($id = null)
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        $this->userId = $id;
        if ($id) {
            $user = User::findOrFail($id);
            $this->user_name = $user->name;
            $this->user_nip = $user->nip;
            $this->user_email = $user->email;
            $this->user_password = '';
            $this->user_password_confirmation = '';
        } else {
            $this->reset(['user_name', 'user_nip', 'user_email', 'user_password', 'user_password_confirmation']);
        }
        $this->showUserModal = true;
    }

    public function openPermissionModal($id)
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        $this->userId = $id;
        $user = User::findOrFail($id);
        $this->user_name = $user->name;
        $this->user_permissions = $user->dashboard_permissions ?? [
            'registrasi' => true,
            'daftar_peserta' => true,
            'pindah_jalur' => false,
            'cabut_berkas' => false,
            'berkas_siswa' => true,
            'verifikasi' => false,
            'ukur_jarak' => false,
            'rekap_laporan' => false,
            'live_ranking' => false,
            'cetak_berkas' => true,
            'pengaturan_spmb' => false,
        ];
        $this->showPermissionModal = true;
    }


    public function saveUser()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        $this->validate([
            'user_name' => 'required|string|max:255', 
            'user_nip' => 'nullable|string|max:25',
            'user_email' => 'required|email|unique:users,email,' . ($this->userId ?: 'NULL'), 
            'user_password' => $this->userId ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed'
        ]);
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id ?? 1;
        $user = User::updateOrCreate(['id' => $this->userId], [
            'name' => $this->user_name, 
            'nip' => $this->user_nip,
            'email' => $this->user_email, 
            'school_info_id' => $schoolId, 
            'password' => $this->user_password ? Hash::make($this->user_password) : User::find($this->userId)->password,
        ]);
        if (!$this->userId) { 
            $user->assignRole('input_peserta'); 
            // Default permissions for new panitia
            $user->update(['dashboard_permissions' => [
                'registrasi' => true,
                'daftar_peserta' => true,
                'pindah_jalur' => false,
                'cabut_berkas' => false,
                'berkas_siswa' => true,
                'verifikasi' => false,
                'ukur_jarak' => false,
                'rekap_laporan' => false,
                'live_ranking' => false,
                'cetak_berkas' => true,
                'pengaturan_spmb' => false,
            ]]);
        }
        $this->showUserModal = false;
        session()->flash('success', 'Akun panitia berhasil disimpan.');
    }

    public function savePermissions()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        $user = User::findOrFail($this->userId);
        $user->update(['dashboard_permissions' => $this->user_permissions]);
        $this->showPermissionModal = false;
        session()->flash('success', 'Izin akses akun ' . $user->name . ' berhasil diperbarui.');
    }


    public function deleteUser($id)
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        User::findOrFail($id)->delete();
        session()->flash('success', 'Akun panitia berhasil dihapus.');
    }

    public function exportUsers()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);
        return Excel::download(new \App\Exports\UsersExport, 'AKUN_PANITIA_' . date('Ymd_His') . '.xlsx');
    }

    public function importUsers()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        $this->validate([
            'importFile' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new \App\Imports\UsersImport, $this->importFile);
            $this->importFile = null;
            $this->importPreviewData = [];
            session()->flash('success', 'Data panitia berhasil diimpor.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal impor: ' . $e->getMessage());
        }
    }

    // --- HALAMAN INFORMASI METHODS ---

    public function addJadwal()
    {
        $this->info_jadwal[] = ['kegiatan' => '', 'tanggal' => ''];
    }

    public function removeJadwal($index)
    {
        unset($this->info_jadwal[$index]);
        $this->info_jadwal = array_values($this->info_jadwal);
    }

    public function saveInformasi()
    {
        $this->validate([
            'informasi_judul' => 'required',
        ]);

        AppSetting::updateOrCreate(['key' => 'informasi_judul'], ['value' => $this->informasi_judul, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_catatan'], ['value' => $this->info_catatan, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_persyaratan'], ['value' => $this->info_persyaratan, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_jalur'], ['value' => $this->info_jalur, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_prosedur'], ['value' => $this->info_prosedur, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_no_hp_pengaduan'], ['value' => $this->info_no_hp_pengaduan, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'info_jadwal'], ['value' => json_encode($this->info_jadwal), 'type' => 'json']);

        Cache::flush();
        session()->flash('success', 'Halaman informasi berhasil diperbarui.');
    }

    // --- BACKUP & RESTORE METHODS ---


    public function loadBackups()
    {
        $this->backups = app(BackupService::class)->getBackupList();
    }

    public function runBackup(string $option = 'all')
    {
        if (!auth()->user()->hasRole('superadmin')) {
            session()->flash('error', 'Hanya Superadmin yang dapat melakukan backup.');
            return;
        }

        /* Batasi jam (16:00 - 05:00 WIB) - Kecuali untuk backup DB saja
        if ($option !== 'db') {
            $now = now()->timezone('Asia/Jakarta');
            $hour = $now->hour;
            if ($hour >= 5 && $hour < 16) {
                session()->flash('error', 'Proses backup storage/full hanya diperbolehkan mulai jam 16:00 sore sampai 05:00 pagi WIB.');
                return;
            }
        } */

        // Batasi 5 menit sekali untuk semua aksi backup/export
        $lastActionKey = 'last_backup_export_action_' . auth()->id();
        $lastAction = Cache::get($lastActionKey);
        if ($lastAction && now()->diffInMinutes($lastAction) < 5) {
            $wait = 5 - now()->diffInMinutes($lastAction);
            session()->flash('error', "Mohon tunggu {$wait} menit lagi untuk menjalankan aksi backup/export berikutnya.");
            return;
        }
        Cache::put($lastActionKey, now(), now()->addMinutes(10));

        $this->isProcessing = true;
        try {
            $backupService = app(BackupService::class);
            $backupService->runBackup($option);
            
            // Ambil daftar backup terbaru untuk mendapatkan file yang baru saja dibuat
            $newBackups = $backupService->getBackupList();
            $latestBackup = $newBackups[0] ?? null;

            // Otomatis hapus jika lebih dari 10 file
            $backupService->cleanupOldBackups(10);
            
            $this->loadBackups();
            session()->flash('success', 'Backup berhasil dibuat dan otomatis diunduh.');

            // Jika ada file baru, otomatis trigger download
            if ($latestBackup) {
                return redirect()->route('backup.download', ['path' => $latestBackup['path']]);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal backup: ' . $e->getMessage());
        }
        $this->isProcessing = false;
    }

    public function downloadBackup(string $path)
    {
        if (!auth()->user()->hasRole('superadmin')) {
            session()->flash('error', 'Hanya Superadmin yang dapat mengunduh backup.');
            return;
        }

        if (!Storage::disk('backups')->exists($path)) {
            session()->flash('error', 'File backup tidak ditemukan di server.');
            return;
        }

        return redirect()->route('backup.download', ['path' => $path]);
    }

    public function deleteBackup(string $path)
    {
        if (!auth()->user()->hasRole('superadmin')) {
            session()->flash('error', 'Hanya Superadmin yang dapat menghapus backup.');
            return;
        }

        app(BackupService::class)->deleteBackup($path);
        $this->loadBackups();
        session()->flash('success', 'File backup berhasil dihapus.');
    }

    public function exportExcel()
    {
        // Batasi jam (12:00 - 17:00 WIB)
        $now = now()->timezone('Asia/Jakarta');
        $hour = $now->hour;
        if ($hour < 12 || $hour >= 17) {
            session()->flash('error', 'Download Excel Peserta hanya diperbolehkan mulai jam 12:00 siang sampai 17:00 sore WIB.');
            return;
        }

        // Batasi 5 menit sekali
        $lastActionKey = 'last_backup_export_action_' . auth()->id();
        $lastAction = Cache::get($lastActionKey);
        if ($lastAction && now()->diffInMinutes($lastAction) < 5) {
            $wait = 5 - now()->diffInMinutes($lastAction);
            session()->flash('error', "Mohon tunggu {$wait} menit lagi untuk menjalankan aksi backup/export berikutnya.");
            return;
        }
        Cache::put($lastActionKey, now(), now()->addMinutes(10));

        return Excel::download(new ParticipantsExport, 'DATA_PESERTA_SPMB_' . date('Ymd_His') . '.xlsx');
    }

    public function runRestore()
    {
        if (!auth()->user()->hasRole('superadmin')) {
            session()->flash('error', 'Hanya Superadmin yang dapat melakukan restore.');
            return;
        }

        /* Batasi jam (16:00 - 05:00 WIB)
        $now = now()->timezone('Asia/Jakarta');
        $hour = $now->hour;
        if ($hour >= 5 && $hour < 16) {
            session()->flash('error', 'Proses Restore Database hanya diperbolehkan mulai jam 16:00 sore sampai 05:00 pagi WIB.');
            return;
        } */

        $this->validate([
            'restoreFile' => 'required|file|max:51200', // max 50MB
            'confirmPassword' => 'required'
        ]);

        if (!Hash::check($this->confirmPassword, auth()->user()->getAuthPassword())) {
            $this->addError('confirmPassword', 'Password konfirmasi salah.');
            return;
        }

        $this->isProcessing = true;

        try {
            // Put app in maintenance mode
            Artisan::call('down');

            // Store uploaded file temporarily in backups disk
            $path = $this->restoreFile->storeAs('restores', 'restore_' . time() . '_' . $this->restoreFile->getClientOriginalName(), 'backups');
            
            $backupService = app(BackupService::class);
            
            // Backup current state first
            $backupService->runBackup('db');

            // Restore Database Only
            $backupService->restoreDatabase($path);

            Artisan::call('up');
            $this->reset(['restoreFile', 'confirmPassword']);
            $this->loadBackups();
            session()->flash('success', 'Data sistem telah berhasil dipulihkan.');
        } catch (\Exception $e) {
            Artisan::call('up');
            session()->flash('error', 'Restore gagal: ' . $e->getMessage());
        }

        $this->isProcessing = false;
    }

    public function exportFullSettings()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        // Batasi 5 menit sekali
        $lastActionKey = 'last_backup_export_action_' . auth()->id();
        $lastAction = Cache::get($lastActionKey);
        if ($lastAction && now()->diffInMinutes($lastAction) < 5) {
            $wait = 5 - now()->diffInMinutes($lastAction);
            session()->flash('error', "Mohon tunggu {$wait} menit lagi untuk menjalankan aksi backup/export berikutnya.");
            return;
        }
        Cache::put($lastActionKey, now(), now()->addMinutes(10));

        return Excel::download(new \App\Exports\FullSettingsExport, 'BACKUP_PENGATURAN_' . date('Ymd_His') . '.xlsx');
    }

    public function importFullSettings()
    {
        if (!Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah'])) abort(403);

        /* Batasi jam (16:00 - 23:00 WIB)
        $now = now()->timezone('Asia/Jakarta');
        $hour = $now->hour;
        if ($hour < 16 || $hour >= 23) {
            session()->flash('error', 'Import Pengaturan hanya diperbolehkan mulai jam 16:00 sore sampai 23:00 malam WIB.');
            return;
        } */

        $this->validate([
            'importFile' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new \App\Imports\FullSettingsImport, $this->importFile);
            $this->importFile = null;
            Cache::flush();
            session()->flash('success', 'Seluruh pengaturan berhasil dipulihkan dari Excel.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal impor pengaturan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id ?? 1;
        $inputers = User::role('input_peserta')->where('school_info_id', $schoolId)->latest()->paginate(10);
        return view('livewire.panitia.pengaturan-aplikasi', ['inputers' => $inputers]);
    }
}
