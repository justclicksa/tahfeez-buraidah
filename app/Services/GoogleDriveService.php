<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * يقرأ محتويات مجلد Google Drive عامّ ويحوّله إلى قائمة صور
 * تُعرض داخل الموقع مباشرة — دون أن ينتقل الزائر إلى Google Drive.
 *
 * المتطلبات: المجلد مشارَك بـ «أي شخص لديه الرابط — مُشاهد»،
 * ومفتاح Google Drive API مُدخل في إعدادات الموقع.
 */
class GoogleDriveService
{
    /** مدة التخزين المؤقت لقائمة صور المجلد (دقائق) */
    protected const CACHE_MINUTES = 60;

    /** أقصى عدد صفحات نتائج نطلبها من واجهة Drive (200 صورة لكل صفحة) */
    protected const MAX_PAGES = 5;

    public function isConfigured(): bool
    {
        return filled($this->apiKey());
    }

    protected function apiKey(): ?string
    {
        return setting('google_drive_api_key') ?: null;
    }

    /**
     * يستخرج معرّف المجلد من أي صيغة رابط يرسلها فريق الإعلام:
     *  - https://drive.google.com/drive/folders/{ID}
     *  - https://drive.google.com/drive/u/0/folders/{ID}?usp=sharing
     *  - https://drive.google.com/open?id={ID}
     *  - أو المعرّف نفسه مباشرة
     */
    public function extractFolderId(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~/folders/([A-Za-z0-9_-]{10,})~', $url, $m)) {
            return $m[1];
        }
        if (preg_match('~[?&]id=([A-Za-z0-9_-]{10,})~', $url, $m)) {
            return $m[1];
        }
        if (preg_match('~^[A-Za-z0-9_-]{10,}$~', $url)) {
            return $url;
        }

        return null;
    }

    /**
     * قائمة صور المجلد جاهزة للعرض.
     *
     * @return array<int, array{id: string, name: string, thumb: string, full: string}>
     */
    public function images(?string $folderUrl): array
    {
        $folderId = $this->extractFolderId($folderUrl);

        if (! $folderId || ! $this->isConfigured()) {
            return [];
        }

        return Cache::remember(
            'drive.images.' . $folderId,
            now()->addMinutes(self::CACHE_MINUTES),
            fn () => $this->fetchImages($folderId)
        );
    }

    /** يفرغ التخزين المؤقت لمجلد معيّن (يُستدعى عند تعديل الموضوع من اللوحة) */
    public function forget(?string $folderUrl): void
    {
        if ($folderId = $this->extractFolderId($folderUrl)) {
            Cache::forget('drive.images.' . $folderId);
        }
    }

    protected function fetchImages(string $folderId): array
    {
        $images = [];
        $pageToken = null;
        $page = 0;

        do {
            $page++;

            $query = array_filter([
                'key' => $this->apiKey(),
                'q' => \sprintf("'%s' in parents and mimeType contains 'image/' and trashed = false", $folderId),
                'fields' => 'nextPageToken, files(id, name, thumbnailLink)',
                'orderBy' => 'name_natural',
                'pageSize' => 200,
                'pageToken' => $pageToken,
                'supportsAllDrives' => 'true',
                'includeItemsFromAllDrives' => 'true',
            ], fn ($v) => $v !== null);

            $payload = $this->request('https://www.googleapis.com/drive/v3/files?' . http_build_query($query), $folderId);

            if ($payload === null) {
                return $images;
            }

            foreach ($payload['files'] ?? [] as $file) {
                if (empty($file['id'])) {
                    continue;
                }
                $images[] = [
                    'id' => $file['id'],
                    'name' => $file['name'] ?? '',
                    'thumb' => $this->thumbUrl($file['id'], $file['thumbnailLink'] ?? null, 800),
                    'full' => $this->thumbUrl($file['id'], null, 1920),
                ];
            }

            $pageToken = $payload['nextPageToken'] ?? null;
        } while ($pageToken && $page < self::MAX_PAGES);

        return $images;
    }

    /**
     * طلب HTTP عبر cURL مباشرة — بلا اعتماد على حزم خارجية،
     * حتى يعمل النظام على أي استضافة دون تثبيت إضافي.
     */
    protected function request(string $url, string $folderId): ?array
    {
        if (! \function_exists('curl_init')) {
            Log::warning('Google Drive: امتداد cURL غير مفعّل على الخادم');

            return null;
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($body === false || $error !== '') {
            Log::warning('Google Drive: تعذّر الاتصال', ['folder' => $folderId, 'error' => $error]);

            return null;
        }

        $payload = json_decode($body, true);

        if ($status < 200 || $status >= 300 || ! \is_array($payload)) {
            Log::warning('Google Drive: استجابة غير ناجحة', [
                'folder' => $folderId,
                'status' => $status,
                'message' => $payload['error']['message'] ?? null,
            ]);

            return null;
        }

        return $payload;
    }

    /**
     * رابط عرض الصورة بمقاس محدّد.
     * نفضّل thumbnailLink القادم من الواجهة (مع تكبير مقاسه)، وإلا نستخدم رابط المصغّرات العام.
     */
    protected function thumbUrl(string $fileId, ?string $thumbnailLink, int $width): string
    {
        if ($thumbnailLink) {
            // يأتي بصيغة ...=s220 — نستبدل المقاس بالعرض المطلوب
            return preg_replace('~=s\d+$~', '=w' . $width, $thumbnailLink);
        }

        return 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w' . $width;
    }

    /** رابط العرض المدمج للمجلد — يُستخدم كبديل عند غياب مفتاح الواجهة */
    public function embedUrl(?string $folderUrl): ?string
    {
        $folderId = $this->extractFolderId($folderUrl);

        return $folderId ? 'https://drive.google.com/embeddedfolderview?id=' . $folderId . '#grid' : null;
    }
}
