<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;

trait HandlesSystemConfig
{
    public $reg_no_auto = false;
    public $reg_no_prefix = '';
    public $reg_no_auto_mandiri = false;
    public $reg_no_prefix_mandiri = '';
    public $enable_peringkat = true;
    public $enable_pendaftaran_mandiri = true;
    public $enable_pendaftaran_panitia = true;
    public $enable_ukur_jarak = true;
    public $enable_pengumuman = true;

    public function saveSystemConfig()
    {
        AppSetting::updateOrCreate(['key' => 'reg_no_auto'], ['value' => $this->reg_no_auto ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'reg_no_prefix'], ['value' => $this->reg_no_prefix, 'type' => 'string']);
        AppSetting::updateOrCreate(['key' => 'reg_no_auto_mandiri'], ['value' => $this->reg_no_auto_mandiri ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'reg_no_prefix_mandiri'], ['value' => $this->reg_no_prefix_mandiri, 'type' => 'string']);
        
        Cache::forget('app_setting_reg_no_auto');
        Cache::forget('app_setting_reg_no_prefix');
        Cache::forget('app_setting_reg_no_auto_mandiri');
        Cache::forget('app_setting_reg_no_prefix_mandiri');

        session()->flash('success', 'Pengaturan sistem aplikasi berhasil disimpan!');
    }

    public function saveFeatureConfig()
    {
        AppSetting::updateOrCreate(['key' => 'enable_peringkat'], ['value' => $this->enable_peringkat ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_mandiri'], ['value' => $this->enable_pendaftaran_mandiri ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pendaftaran_panitia'], ['value' => $this->enable_pendaftaran_panitia ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_ukur_jarak'], ['value' => $this->enable_ukur_jarak ? '1' : '0', 'type' => 'boolean']);
        AppSetting::updateOrCreate(['key' => 'enable_pengumuman'], ['value' => $this->enable_pengumuman ? '1' : '0', 'type' => 'boolean']);

        Cache::forget('app_setting_enable_peringkat');
        Cache::forget('app_setting_enable_pendaftaran_mandiri');
        Cache::forget('app_setting_enable_pendaftaran_panitia');
        Cache::forget('app_setting_enable_ukur_jarak');
        Cache::forget('app_setting_enable_pengumuman');
        Cache::forget('settings'); 
        
        session()->flash('success', 'Pengaturan fitur baru berhasil diperbarui!');
    }
}
