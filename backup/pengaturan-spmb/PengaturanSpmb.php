<?php

namespace App\Livewire\Panitia;

use App\Models\SchoolInfo;
use App\Models\PpdbSchedule;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\SchoolOfOrigin;
use App\Models\AppSetting;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class PengaturanSpmb extends Component
{
    use WithPagination, WithFileUploads;

    public $activeTab = 'informasi';
    public bool $hasPermission = true;
    
    // Tab: Informasi Sekolah
    public $schoolInfoId;
    public $nama_sekolah, $npsn, $alamat, $kelurahan, $kecamatan, $kabupaten_kota, $provinsi, $kode_pos, $telepon, $email, $website, $kepala_sekolah, $nip_ks, $nama_ketua_panitia, $nip_ketua_panitia, $daya_tampung;
    public $logo, $currentLogo;
    public $logo_kanan, $currentLogoKanan;

    // Tab: Jadwal
    public $scheduleId;
    public $tgl_pendaftaran_1, $tgl_pendaftaran_2, $tgl_pendaftaran_3, $tgl_pendaftaran_4;
    public $tgl_ukur_jarak_1, $tgl_ukur_jarak_2;
    public $tgl_analisis_mulai, $tgl_analisis_selesai;
    public $tgl_pengumuman;
    public $tgl_daftar_ulang_1, $tgl_daftar_ulang_2;
    public $tgl_awal_tahun;
    public $is_aktif_jadwal, $keterangan_jadwal;

    // Tab: Jalur (State for modal)
    public $showPathModal = false;
    public $pathId;
    public $path_nama, $path_kuota, $path_kuota_persen, $path_dasar_seleksi, $path_status;

    // Tab: Range (State for modals)
    public $showRangeModal = false;
    public $rangeType; // 'distance' or 'score'
    public $rangeId;
    public $range_name, $range_min, $range_max;

    // Tab: Perhitungan Nilai
    public $bobot_rapot, $bobot_tka;

    // Tab: Asal Sekolah
    public $searchSchool = '';
    public $showSchoolModal = false;
    public $schoolId;
    public $school_nama, $school_npsn, $school_alamat, $school_kecamatan, $school_kabupaten;
    
    // Tab: Konfig Aplikasi
    public $reg_no_auto = false;
    public $reg_no_prefix = '';
    public $reg_no_auto_mandiri = false;
    public $reg_no_prefix_mandiri = '';
    public $enable_peringkat = true;
    public $enable_pendaftaran_mandiri = true;
    public $enable_pendaftaran_panitia = true;
    public $enable_ukur_jarak = true;
    public $enable_pengumuman = true;

    protected $rules = [
        'nama_sekolah' => 'required|min:5',
        'npsn' => 'required|numeric',
        'logo' => 'nullable|image|max:2048', // 2MB max
        'logo_kanan' => 'nullable|image|max:2048', // 2MB max
    ];

    public function mount()
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['pengaturan_spmb'] ?? false)) {
                $this->hasPermission = false;
            }
        }

        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        // Load School Info
        $school = SchoolInfo::where('id', $user->school_info_id)->first() ?? SchoolInfo::first();
        if ($school) {
            $this->schoolInfoId = $school->id;
            $this->nama_sekolah = $school->nama_sekolah;
            $this->npsn = $school->npsn;
            $this->alamat = $school->alamat;
            $this->kelurahan = $school->kelurahan;
            $this->kecamatan = $school->kecamatan;
            $this->kabupaten_kota = $school->kabupaten_kota;
            $this->provinsi = $school->provinsi;
            $this->kode_pos = $school->kode_pos;
            $this->telepon = $school->telepon;
            $this->email = $school->email;
            $this->website = $school->website;
            $this->kepala_sekolah = $school->kepala_sekolah;
            $this->nip_ks = $school->nip_ks;
            $this->nama_ketua_panitia = $school->nama_ketua_panitia;
            $this->nip_ketua_panitia = $school->nip_ketua_panitia;
            $this->daya_tampung = $school->daya_tampung;
            $this->currentLogo = $school->logo;
            $this->currentLogoKanan = $school->logo_kanan;
        }

        // Load Schedule
        if ($activeYear) {
            $schedule = PpdbSchedule::where('academic_year_id', $activeYear->id)
                ->whereNull('school_info_id')
                ->first();
            
            if ($schedule) {
                $this->scheduleId = $schedule->id;
                $this->tgl_pendaftaran_1 = $schedule->tgl_pendaftaran_1?->format('Y-m-d');
                $this->tgl_pendaftaran_2 = $schedule->tgl_pendaftaran_2?->format('Y-m-d');
                $this->tgl_pendaftaran_3 = $schedule->tgl_pendaftaran_3?->format('Y-m-d');
                $this->tgl_pendaftaran_4 = $schedule->tgl_pendaftaran_4?->format('Y-m-d');
                $this->tgl_ukur_jarak_1 = $schedule->tgl_ukur_jarak_1?->format('Y-m-d');
                $this->tgl_ukur_jarak_2 = $schedule->tgl_ukur_jarak_2?->format('Y-m-d');
                $this->tgl_analisis_mulai = $schedule->tgl_analisis_mulai?->format('Y-m-d');
                $this->tgl_analisis_selesai = $schedule->tgl_analisis_selesai?->format('Y-m-d');
                $this->tgl_pengumuman = $schedule->tgl_pengumuman?->format('Y-m-d');
                $this->tgl_daftar_ulang_1 = $schedule->tgl_daftar_ulang_1?->format('Y-m-d');
                $this->tgl_daftar_ulang_2 = $schedule->tgl_daftar_ulang_2?->format('Y-m-d');
                $this->tgl_awal_tahun = $schedule->tgl_awal_tahun?->format('Y-m-d');
                $this->is_aktif_jadwal = $schedule->is_aktif;
                $this->keterangan_jadwal = $schedule->keterangan;
            }
        }

        // Load Scoring Config
        $this->bobot_rapot = AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25;
        $this->bobot_tka = AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75;

        // Load App Settings
        $this->reg_no_auto = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->reg_no_prefix = AppSetting::where('key', 'reg_no_prefix')->first()?->value ?? '';
        $this->reg_no_auto_mandiri = AppSetting::where('key', 'reg_no_auto_mandiri')->first()?->value == '1';
        $this->reg_no_prefix_mandiri = AppSetting::where('key', 'reg_no_prefix_mandiri')->first()?->value ?? '';
        $this->enable_peringkat = AppSetting::where('key', 'enable_peringkat')->first()?->value != '0'; // Default true
        $this->enable_pendaftaran_mandiri = AppSetting::where('key', 'enable_pendaftaran_mandiri')->first()?->value != '0'; // Default true
        $this->enable_pendaftaran_panitia = AppSetting::where('key', 'enable_pendaftaran_panitia')->first()?->value != '0'; // Default true
        $this->enable_ukur_jarak = AppSetting::where('key', 'enable_ukur_jarak')->first()?->value != '0'; // Default true
        $this->enable_pengumuman = AppSetting::where('key', 'enable_pengumuman')->first()?->value != '0'; // Default true
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function saveSchoolInfo()
    {
        $this->validate([
            'nama_sekolah' => 'required',
            'npsn' => 'required',
        ]);

        $school = SchoolInfo::find($this->schoolInfoId);

        // Proteksi: Hanya Superadmin yang bisa mengubah Nama Sekolah dan NPSN
        if (!Auth::user()->hasRole('superadmin')) {
            $this->nama_sekolah = $school->nama_sekolah;
            $this->npsn = $school->npsn;
        }
        
        $updateData = [
            'nama_sekolah' => $this->nama_sekolah,
            'npsn' => $this->npsn,
            'alamat' => $this->alamat,
            'kelurahan' => $this->kelurahan,
            'kecamatan' => $this->kecamatan,
            'kabupaten_kota' => $this->kabupaten_kota,
            'provinsi' => $this->provinsi,
            'kode_pos' => $this->kode_pos,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'website' => $this->website,
            'kepala_sekolah' => $this->kepala_sekolah,
            'nip_ks' => $this->nip_ks,
            'nama_ketua_panitia' => $this->nama_ketua_panitia,
            'nip_ketua_panitia' => $this->nip_ketua_panitia,
            'daya_tampung' => $this->daya_tampung,
        ];

        if ($this->logo) {
            try {
                $logoName = 'logo_' . time() . '.' . $this->logo->extension();
                $path = $this->logo->storeAs('school', $logoName, 'public');
                
                // Compress Image
                $manager = new ImageManager(new Driver());
                $fullPath = Storage::disk('public')->path($path);
                
                if (file_exists($fullPath)) {
                    $image = $manager->read($fullPath);
                    if ($image->width() > 1920) {
                        $image->scale(width: 1920);
                    }
                    $image->toJpeg(80)->save($fullPath);
                }

                $updateData['logo'] = 'school/' . $logoName;
                $this->currentLogo = $updateData['logo'];
                $this->logo = null;
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal menyimpan logo: ' . $e->getMessage());
                return;
            }
        }

        if ($this->logo_kanan) {
            try {
                $logoName = 'logo_kanan_' . time() . '.' . $this->logo_kanan->extension();
                $path = $this->logo_kanan->storeAs('school', $logoName, 'public');
                
                // Compress Image
                $manager = new ImageManager(new Driver());
                $fullPath = Storage::disk('public')->path($path);
                
                if (file_exists($fullPath)) {
                    $image = $manager->read($fullPath);
                    if ($image->width() > 1920) {
                        $image->scale(width: 1920);
                    }
                    $image->toJpeg(80)->save($fullPath);
                }

                $updateData['logo_kanan'] = 'school/' . $logoName;
                $this->currentLogoKanan = $updateData['logo_kanan'];
                $this->logo_kanan = null;
            } catch (\Exception $e) {
                session()->flash('error', 'Gagal menyimpan logo kanan: ' . $e->getMessage());
                return;
            }
        }

        $school->update($updateData);

        session()->flash('success', 'Profil sekolah berhasil diperbarui.');
    }

    public function saveSchedule()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        if (!$activeYear) return;

        PpdbSchedule::updateOrCreate(
            ['academic_year_id' => $activeYear->id, 'school_info_id' => null],
            [
                'tgl_pendaftaran_1' => $this->tgl_pendaftaran_1,
                'tgl_pendaftaran_2' => $this->tgl_pendaftaran_2,
                'tgl_pendaftaran_3' => $this->tgl_pendaftaran_3,
                'tgl_pendaftaran_4' => $this->tgl_pendaftaran_4,
                'tgl_ukur_jarak_1' => $this->tgl_ukur_jarak_1,
                'tgl_ukur_jarak_2' => $this->tgl_ukur_jarak_2,
                'tgl_analisis_mulai' => $this->tgl_analisis_mulai,
                'tgl_analisis_selesai' => $this->tgl_analisis_selesai,
                'tgl_pengumuman' => $this->tgl_pengumuman,
                'tgl_daftar_ulang_1' => $this->tgl_daftar_ulang_1,
                'tgl_daftar_ulang_2' => $this->tgl_daftar_ulang_2,
                'tgl_awal_tahun' => $this->tgl_awal_tahun,
                'is_aktif' => $this->is_aktif_jadwal,
                'keterangan' => $this->keterangan_jadwal,
            ]
        );

        session()->flash('success', 'Jadwal SPMB berhasil diperbarui.');
    }

    // Modal Path Handlers
    public function openPathModal($id = null)
    {
        $this->pathId = $id;
        if ($id) {
            $path = AdmissionPath::find($id);
            $this->path_nama = $path->nama;
            $this->path_kuota = $path->kuota;
            $this->path_kuota_persen = $path->kuota_persen;
            $this->path_dasar_seleksi = $path->dasar_seleksi;
            $this->path_status = $path->status;
        } else {
            $this->reset(['path_nama', 'path_kuota', 'path_kuota_persen', 'path_dasar_seleksi', 'path_status']);
            $this->path_status = true;
            $this->path_dasar_seleksi = 'jarak';
            $this->path_kuota = 0;
            $this->path_kuota_persen = 0;
        }
        $this->showPathModal = true;
    }

    public function savePath()
    {
        $this->validate([
            'path_nama' => 'required',
            'path_kuota' => 'required|numeric',
            'path_kuota_persen' => 'nullable|numeric',
            'path_dasar_seleksi' => 'required',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;
        
        AdmissionPath::updateOrCreate(
            ['id' => $this->pathId],
            [
                'school_info_id' => $schoolId,
                'academic_year_id' => $activeYear->id,
                'nama' => $this->path_nama,
                'kuota' => $this->path_kuota,
                'kuota_persen' => $this->path_kuota_persen ?? 0,
                'dasar_seleksi' => $this->path_dasar_seleksi,
                'status' => $this->path_status,
            ]
        );

        $this->showPathModal = false;
        session()->flash('success', 'Jalur pendaftaran berhasil disimpan.');
    }

    public function saveScoringConfig()
    {
        $this->validate([
            'bobot_rapot' => 'required|numeric|min:0|max:100',
            'bobot_tka' => 'required|numeric|min:0|max:100',
        ]);

        if ((int)$this->bobot_rapot + (int)$this->bobot_tka !== 100) {
            session()->flash('error', 'Total bobot harus 100%!');
            return;
        }

        AppSetting::updateOrCreate(['key' => 'bobot_rapot'], ['value' => $this->bobot_rapot, 'type' => 'number']);
        AppSetting::updateOrCreate(['key' => 'bobot_tka'], ['value' => $this->bobot_tka, 'type' => 'number']);

        session()->flash('success', 'Pengaturan bobot penilaian berhasil disimpan.');
    }

    // Modal Range Handlers
    public function openRangeModal($type, $id = null)
    {
        $this->rangeType = $type;
        $this->rangeId = $id;

        if ($id) {
            $model = $type == 'distance' ? DistanceRange::find($id) : ScoreRange::find($id);
            $this->range_name = $model->name;
            $this->range_min = ($type == 'distance') ? $model->min_distance : $model->min_score;
            $this->range_max = ($type == 'distance') ? $model->max_distance : $model->max_score;
        } else {
            $this->reset(['range_name', 'range_min', 'range_max']);
        }
        $this->showRangeModal = true;
    }

    public function saveRange()
    {
        $this->validate([
            'range_name' => 'required',
            'range_min' => 'nullable|numeric',
            'range_max' => 'nullable|numeric',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;

        if ($this->rangeType == 'distance') {
            DistanceRange::updateOrCreate(
                ['id' => $this->rangeId],
                [
                    'name' => $this->range_name, 
                    'min_distance' => $this->range_min, 
                    'max_distance' => $this->range_max,
                    'school_info_id' => $schoolId,
                    'academic_year_id' => $activeYear?->id
                ]
            );
        } else {
            ScoreRange::updateOrCreate(
                ['id' => $this->rangeId],
                [
                    'name' => $this->range_name, 
                    'min_score' => $this->range_min, 
                    'max_score' => $this->range_max,
                    'school_info_id' => $schoolId,
                    'academic_year_id' => $activeYear?->id
                ]
            );
        }

        $this->showRangeModal = false;
        session()->flash('success', 'Range berhasil disimpan.');
    }

    public function deleteRange($type, $id)
    {
        if ($type == 'distance') {
            DistanceRange::find($id)->delete();
        } else {
            ScoreRange::find($id)->delete();
        }
        session()->flash('success', 'Range berhasil dihapus.');
    }

    // Modal School Handlers
    public function openSchoolModal($id = null)
    {
        $this->schoolId = $id;

        if ($id) {
            $school = SchoolOfOrigin::find($id);
            $this->school_nama = $school->nama;
            $this->school_npsn = $school->npsn;
            $this->school_alamat = $school->alamat;
            $this->school_kecamatan = $school->kecamatan;
            $this->school_kabupaten = $school->kabupaten_kota;
        } else {
            $this->reset(['school_nama', 'school_npsn', 'school_alamat', 'school_kecamatan', 'school_kabupaten']);
        }
        $this->showSchoolModal = true;
    }

    public function saveSchool()
    {
        $this->validate([
            'school_nama' => 'required',
            'school_npsn' => 'required|numeric',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;

        SchoolOfOrigin::updateOrCreate(
            ['id' => $this->schoolId],
            [
                'nama' => $this->school_nama,
                'npsn' => $this->school_npsn,
                'alamat' => $this->school_alamat,
                'kecamatan' => $this->school_kecamatan,
                'kabupaten_kota' => $this->school_kabupaten,
                'school_info_id' => $schoolId,
                'academic_year_id' => $activeYear?->id
            ]
        );

        $this->showSchoolModal = false;
        session()->flash('success', 'Sekolah asal berhasil disimpan.');
    }

    public function deleteSchool($id)
    {
        SchoolOfOrigin::find($id)->delete();
        session()->flash('success', 'Sekolah asal berhasil dihapus.');
    }

    public function saveSystemConfig()
    {
        AppSetting::updateOrCreate(['key' => 'reg_no_auto'], ['value' => $this->reg_no_auto ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'reg_no_prefix'], ['value' => $this->reg_no_prefix, 'type' => 'string']);
        
        AppSetting::updateOrCreate(['key' => 'reg_no_auto_mandiri'], ['value' => $this->reg_no_auto_mandiri ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'reg_no_prefix_mandiri'], ['value' => $this->reg_no_prefix_mandiri, 'type' => 'string']);
        
        \Illuminate\Support\Facades\Cache::forget('app_setting_reg_no_auto');
        \Illuminate\Support\Facades\Cache::forget('app_setting_reg_no_prefix');
        \Illuminate\Support\Facades\Cache::forget('app_setting_reg_no_auto_mandiri');
        \Illuminate\Support\Facades\Cache::forget('app_setting_reg_no_prefix_mandiri');

        session()->flash('success', 'Pengaturan sistem aplikasi berhasil disimpan!');
    }

    public function saveFeatureConfig()
    {
        AppSetting::updateOrCreate(['key' => 'enable_peringkat'], ['value' => $this->enable_peringkat ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_mandiri'], ['value' => $this->enable_pendaftaran_mandiri ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_panitia'], ['value' => $this->enable_pendaftaran_panitia ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_ukur_jarak'], ['value' => $this->enable_ukur_jarak ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pengumuman'], ['value' => $this->enable_pengumuman ? '1' : '0', 'type' => 'boolean']);

        // Bersihkan cache spesifik sesuai helper get_setting
        \Illuminate\Support\Facades\Cache::forget('app_setting_enable_peringkat');
        \Illuminate\Support\Facades\Cache::forget('app_setting_enable_pendaftaran_mandiri');
        \Illuminate\Support\Facades\Cache::forget('app_setting_enable_pendaftaran_panitia');
        \Illuminate\Support\Facades\Cache::forget('app_setting_enable_ukur_jarak');
        \Illuminate\Support\Facades\Cache::forget('app_setting_enable_pengumuman');
        \Illuminate\Support\Facades\Cache::forget('settings'); 
        
        session()->flash('success', 'Pengaturan fitur baru berhasil diperbarui!');
    }

    public function render()
    {
        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        $schoolId = $user->school_info_id ?? SchoolInfo::first()?->id;

        $paths = AdmissionPath::where('school_info_id', $schoolId)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();

        $distanceRanges = DistanceRange::where(function($q) use ($schoolId) {
                $q->where('school_info_id', $schoolId)->orWhereNull('school_info_id');
            })->orderBy('min_distance')->get();
            
        $scoreRanges = ScoreRange::where(function($q) use ($schoolId) {
                $q->where('school_info_id', $schoolId)->orWhereNull('school_info_id');
            })->orderBy('min_score')->get();

        $schoolsOfOrigin = SchoolOfOrigin::where(function($q) {
                $q->where('nama', 'like', '%' . $this->searchSchool . '%')
                  ->orWhere('npsn', 'like', '%' . $this->searchSchool . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.panitia.pengaturan-spmb', [
            'paths' => $paths,
            'distanceRanges' => $distanceRanges,
            'scoreRanges' => $scoreRanges,
            'schoolsOfOrigin' => $schoolsOfOrigin,
        ]);
    }
}
