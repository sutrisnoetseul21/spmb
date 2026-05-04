<?php

if (!function_exists('public_url')) {
    /**
     * Generate URL yang otomatis menambahkan prefix /s/{slug} jika mode per-sekolah path-based.
     */
    function public_url(string $path = '/'): string
    {
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        // Cek apakah kita di mode path-based (/s/{slug})
        $request = request();
        $schoolSlug = $request->route('schoolSlug');

        if ($schoolSlug && $currentSchool) {
            return url('/s/' . $schoolSlug . ($path === '/' ? '' : $path));
        }

        return url($path);
    }
}
