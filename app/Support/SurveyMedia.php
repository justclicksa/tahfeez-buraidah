<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * حفظ/حذف صور «المسح الأمني» من data URL إلى قرص public — منقول من tahfeedh-survey.
 */
class SurveyMedia
{
    /**
     * Allowed image mime → extension.
     *
     * @var array<string, string>
     */
    private const EXT = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /**
     * Decode a base64 data URL and store it on the public disk.
     * Returns the stored relative path, or null when the value is not a data URL.
     */
    public static function saveDataUrl(?string $dataUrl, string $dir): ?string
    {
        if (! is_string($dataUrl) || ! self::isDataUrl($dataUrl)) {
            return null;
        }

        if (! preg_match('#^(?:data:(image/[a-zA-Z.+-]+);base64,|imgb64:(image/[a-zA-Z.+-]+),)(.+)$#s', $dataUrl, $m)) {
            return null;
        }

        $mime = strtolower($m[1] ?: $m[2]);
        $ext = self::EXT[$mime] ?? null;
        if (! $ext) {
            return null;
        }

        $binary = base64_decode($m[3], true);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }

        // Guard against oversized payloads (~8 MB decoded).
        if (strlen($binary) > 8 * 1024 * 1024) {
            return null;
        }

        $path = trim($dir, '/').'/'.Str::random(32).'.'.$ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /**
     * Delete a stored file (safe to call with null).
     */
    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * True when the value looks like a fresh base64 data URL (a new upload,
     * not an existing "/storage/…" URL echoed back).
     */
    public static function isDataUrl(?string $value): bool
    {
        return is_string($value) && (Str::startsWith($value, 'data:image/') || Str::startsWith($value, 'imgb64:image/'));
    }
}
