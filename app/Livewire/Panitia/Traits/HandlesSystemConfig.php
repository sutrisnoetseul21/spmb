<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;

trait HandlesSystemConfig
{
    public $reg_no_auto = false;
    public $reg_no_auto_mandiri = false;
    public $path_prefixes = [];
    public $enable_peringkat = true;
    public $enable_data_pendaftar = true;
    public $enable_pendaftaran_mandiri = true;
    public $enable_pendaftaran_panitia = true;
    public $enable_ukur_jarak = true;
    public $enable_pengumuman = true;
    public $enable_mode_verifikasi = false;
    public $pendingCount = 0;

    public $pendaftaran_mandiri_open_title = '';
    public $pendaftaran_mandiri_open_desc = '';
    public $pendaftaran_mandiri_closed_title = '';
    public $pendaftaran_mandiri_closed_desc = '';

    public $pendaftaran_mandiri_draft_title = '';
    public $pendaftaran_mandiri_draft_desc = '';
    public $pendaftaran_mandiri_verified_title = '';
    public $pendaftaran_mandiri_verified_desc = '';
    public $pendaftaran_mandiri_accepted_title = '';
    public $pendaftaran_mandiri_accepted_desc = '';
    public $pendaftaran_mandiri_rejected_title = '';
    public $pendaftaran_mandiri_rejected_desc = '';
    public $pendaftaran_mandiri_withdrawn_title = '';
    public $pendaftaran_mandiri_withdrawn_desc = '';

    public $mode_verifikasi_title = '';
    public $mode_verifikasi_desc = '';

    public function updatedEnablePengumuman($value)
    {
        // If trying to turn ON the announcement
        if ($value) {
            $count = \App\Models\Student::where('status_seleksi', 'verified')
                ->when(auth()->user()->school_info_id, fn($q) => $q->where('school_info_id', auth()->user()->school_info_id))
                ->count();

            if ($count > 0) {
                $this->enable_pengumuman = false; // Revert toggle
                session()->flash('error', 'Gagal mengaktifkan pengumuman! Masih ada ' . $count . ' siswa yang berstatus VERIFIED (belum diputuskan Diterima/Ditolak). Silakan selesaikan verifikasi di menu Verifikasi Pengumuman.');
            }
        }
    }

    // Announcement Files
    public $file_sk_pengumuman;
    public $file_daftar_siswa;
    public $current_file_sk;
    public $current_file_daftar;

    public function saveSystemConfig()
    {
        AppSetting::updateOrCreate(['key' => 'reg_no_auto'], ['value' => $this->reg_no_auto ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'reg_no_auto_mandiri'], ['value' => $this->reg_no_auto_mandiri ? '1' : '0', 'type' => 'boolean']);
        
        Cache::forget('app_setting_reg_no_auto');
        Cache::forget('app_setting_reg_no_auto_mandiri');

        foreach ($this->path_prefixes as $pathId => $prefixes) {
            \App\Models\AdmissionPath::where('id', $pathId)->update([
                'prefix_panitia' => $prefixes['panitia'] ?? '',
                'prefix_mandiri' => $prefixes['mandiri'] ?? '',
            ]);
        }

        session()->flash('success', 'Pengaturan sistem aplikasi berhasil disimpan!');
    }

    public function saveFeatureConfig()
    {
        // Handle File SK Upload
        if ($this->file_sk_pengumuman) {
            // Delete old file if exists
            if ($this->current_file_sk) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($this->current_file_sk);
            }

            $pathSk = $this->file_sk_pengumuman->store('pengumuman', 'public');
            AppSetting::updateOrCreate(['key' => 'file_sk_pengumuman'], ['value' => $pathSk, 'type' => 'string']);
            $this->current_file_sk = $pathSk;
            $this->file_sk_pengumuman = null;
        }

        // Handle File Daftar Siswa Upload
        if ($this->file_daftar_siswa) {
            // Delete old file if exists
            if ($this->current_file_daftar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($this->current_file_daftar);
            }

            $pathDaftar = $this->file_daftar_siswa->store('pengumuman', 'public');
            AppSetting::updateOrCreate(['key' => 'file_daftar_siswa'], ['value' => $pathDaftar, 'type' => 'string']);
            $this->current_file_daftar = $pathDaftar;
            $this->file_daftar_siswa = null;
        }

        AppSetting::updateOrCreate(['key' => 'enable_peringkat'], ['value' => $this->enable_peringkat ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_data_pendaftar'], ['value' => $this->enable_data_pendaftar ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_mandiri'], ['value' => $this->enable_pendaftaran_mandiri ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_panitia'], ['value' => $this->enable_pendaftaran_panitia ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_ukur_jarak'], ['value' => $this->enable_ukur_jarak ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pengumuman'], ['value' => $this->enable_pengumuman ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_mode_verifikasi'], ['value' => $this->enable_mode_verifikasi ? '1' : '0', 'type' => 'boolean']);

        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_open_title'], ['value' => $this->pendaftaran_mandiri_open_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_open_desc'], ['value' => $this->pendaftaran_mandiri_open_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_closed_title'], ['value' => $this->pendaftaran_mandiri_closed_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_closed_desc'], ['value' => $this->pendaftaran_mandiri_closed_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'mode_verifikasi_title'], ['value' => $this->mode_verifikasi_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'mode_verifikasi_desc'], ['value' => $this->mode_verifikasi_desc, 'type' => 'string']);

        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_draft_title'], ['value' => $this->pendaftaran_mandiri_draft_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_draft_desc'], ['value' => $this->pendaftaran_mandiri_draft_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_verified_title'], ['value' => $this->pendaftaran_mandiri_verified_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_verified_desc'], ['value' => $this->pendaftaran_mandiri_verified_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_accepted_title'], ['value' => $this->pendaftaran_mandiri_accepted_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_accepted_desc'], ['value' => $this->pendaftaran_mandiri_accepted_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_rejected_title'], ['value' => $this->pendaftaran_mandiri_rejected_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_rejected_desc'], ['value' => $this->pendaftaran_mandiri_rejected_desc, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_withdrawn_title'], ['value' => $this->pendaftaran_mandiri_withdrawn_title, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'pendaftaran_mandiri_withdrawn_desc'], ['value' => $this->pendaftaran_mandiri_withdrawn_desc, 'type' => 'string']);

        Cache::forget('app_setting_enable_peringkat');
        Cache::forget('app_setting_enable_data_pendaftar');
        Cache::forget('app_setting_enable_pendaftaran_mandiri');
        Cache::forget('app_setting_enable_pendaftaran_panitia');
        Cache::forget('app_setting_enable_ukur_jarak');
        Cache::forget('app_setting_enable_pengumuman');
        Cache::forget('app_setting_enable_mode_verifikasi');
        Cache::forget('app_setting_file_sk_pengumuman');
        Cache::forget('app_setting_file_daftar_siswa');
        Cache::forget('app_setting_pendaftaran_mandiri_open_title');
        Cache::forget('app_setting_pendaftaran_mandiri_open_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_closed_title');
        Cache::forget('app_setting_pendaftaran_mandiri_closed_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_draft_title');
        Cache::forget('app_setting_pendaftaran_mandiri_draft_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_verified_title');
        Cache::forget('app_setting_pendaftaran_mandiri_verified_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_accepted_title');
        Cache::forget('app_setting_pendaftaran_mandiri_accepted_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_rejected_title');
        Cache::forget('app_setting_pendaftaran_mandiri_rejected_desc');
        Cache::forget('app_setting_pendaftaran_mandiri_withdrawn_title');
        Cache::forget('app_setting_pendaftaran_mandiri_withdrawn_desc');
        Cache::forget('app_setting_mode_verifikasi_title');
        Cache::forget('app_setting_mode_verifikasi_desc');
        Cache::forget('settings'); 
        
        session()->flash('success', 'Pengaturan fitur & file pengumuman berhasil diperbarui!');
    }
}
