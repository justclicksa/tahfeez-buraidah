<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /**
     * جلب قيمة إعداد من قاعدة البيانات (مع تخزين مؤقت).
     */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('asset_url')) {
    /**
     * يُرجع رابط الأصل سواء كان مساراً نسبياً مخزّناً أو رابطاً خارجياً كاملاً.
     */
    function asset_url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback ? asset($fallback) : null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return asset($path);
    }
}
