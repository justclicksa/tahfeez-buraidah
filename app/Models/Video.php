<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Video extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'is_unlisted' => 'boolean',
    ];

    /** للقوائم: المفعّل فقط */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** لصفحة التفاصيل: المفعّل، أو غير المفعّل المتاح بالرابط المباشر */
    public function scopeViewable($query)
    {
        return $query->where(fn ($q) => $q->where('is_active', true)->orWhere('is_unlisted', true));
    }

    // استخراج معرّف اليوتيوب من أي صيغة رابط
    public function getYoutubeIdAttribute(): ?string
    {
        $url = $this->youtube_url ?? '';
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        if (preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) {
            return $url;
        }
        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id ? "https://www.youtube.com/embed/{$this->youtube_id}" : null;
    }

    public function getAutoThumbnailAttribute(): ?string
    {
        return $this->youtube_id ? "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg" : null;
    }
}
