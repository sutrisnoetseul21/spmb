<?php

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('get_setting')) {
    /**
     * Get an application setting from the database or cache.
     */
    function get_setting($key, $default = null)
    {
        try {
            $value = Cache::rememberForever("app_setting_{$key}", function () use ($key) {
                $setting = AppSetting::where('key', $key)->first();
                return $setting ? $setting->value : null;
            });

            return $value ?? $default;
        } catch (\Exception $e) {
            return $default;
        }
    }
}

if (!function_exists('get_address_contact_rules')) {
    function get_address_contact_rules()
    {
        return [
            'alamat_jalan' => 'nullable|string',
            'desa_kelurahan' => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kabupaten_kota' => 'nullable|string',
        ];
    }
}

if (!function_exists('get_setting_array')) {
    /**
     * Get a JSON-stored setting as an array.
     */
    function get_setting_array($key, $default = [])
    {
        $value = get_setting($key);
        if (!$value) return $default;

        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $default;
    }
}

if (!function_exists('get_pendidikan_list')) {
    function get_pendidikan_list()
    {
        return [
            '01) Tidak sekolah', '02) Putus SD', '03) SD Sederajat', '04) SMP Sederajat', 
            '05) SMA Sederajat', '06) D1', '07) D2', '08) D3', '09) D4/S1', '10) S2', '11) S3'
        ];
    }
}

if (!function_exists('get_pekerjaan_list')) {
    function get_pekerjaan_list()
    {
        return [
            '01) Tidak bekerja', '02) Nelayan', '03) Petani', '04) Peternak', 
            '05) PNS/TNI/POLRI', '06) Karyawan Swasta', '07) Pedagang Kecil', 
            '08) Pedagang Besar', '09) Wiraswasta', '10) Wirausaha', '11) Buruh', '12) Pensiunan'
        ];
    }
}

if (!function_exists('get_penghasilan_list')) {
    function get_penghasilan_list()
    {
        return [
            '01) < Rp. 500.000', '02) Rp. 500.000-Rp.999.999', '03) Rp. 1.000.000-Rp.1.999.999', 
            '04) Rp.2.000.000-Rp.4.999.999', '05) Rp.5.000.000-Rp.20.000.000', 
            '06) > Rp.20.000.000', '07) Tidak Berpenghasilan'
        ];
    }
}
