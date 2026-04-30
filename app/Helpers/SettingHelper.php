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
