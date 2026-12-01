<?php

use App\Models\Setting;
use App\Models\Widget;
use App\Models\SeoPage;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        try {
            return Setting::get($key, $default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (!function_exists('widget')) {
    function widget($code, $field = 'description', $default = '')
    {
        try {
            $w = Widget::getWidget($code);
            if ($w) {
                return $w->{$field} ?? $default;
            }
        } catch (\Throwable $e) {}
        return $default;
    }
}

if (!function_exists('seo')) {
    function seo($page, $field = 'meta_title', $default = '')
    {
        try {
            $seo = SeoPage::getByPage($page);
            if ($seo && !empty($seo->{$field})) {
                return $seo->{$field};
            }
        } catch (\Throwable $e) {}
        return $default;
    }
}

if (!function_exists('media_url')) {
    function media_url($path)
    {
        if (empty($path)) return '';
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }
}

if (!function_exists('format_address')) {
    function format_address($address = null)
    {
        $val = $address ?? setting('address');
        if (empty($val)) return '';
        // Decode HTML entities if stored as &lt;br&gt;
        $val = html_entity_decode($val, ENT_QUOTES, 'UTF-8');
        // Standardize any line breaks to \n
        $val = preg_replace('/<br\s*\/?>/i', "\n", $val);
        // Normalize lines and trim whitespace
        $lines = array_map('trim', explode("\n", $val));
        $lines = array_filter($lines, fn($l) => $l !== '');
        return implode("<br>\n", $lines);
    }
}
