<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('brand_mobile_logo')) {
    /**
     * Logo untuk tampilan mobile: emblem transparan (tanpa latar putih).
     * Urutan: pengaturan "logo_icon" -> emblem bawaan di uploads/ -> pengaturan "logo" -> logo bawaan.
     */
    function brand_mobile_logo($settings)
    {
        $settings = is_array($settings) ? $settings : array();
        $candidates = array(
            $settings['logo_icon'] ?? '',
            'uploads/logo-dwn-emblem-transparan.webp',
            $settings['logo'] ?? '',
        );
        foreach ($candidates as $path) {
            $path = trim((string) $path);
            if ($path !== '' && strpos($path, '..') === false && is_file(FCPATH . $path)) return $path;
        }
        return 'assets/mockup/logo.webp';
    }
}
