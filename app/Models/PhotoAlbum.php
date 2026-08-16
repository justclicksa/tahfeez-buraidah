<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * موضوع مصوّر في مركز الصور — مصدره إما مجلد Google Drive أو صور مرفوعة من اللوحة.
 */
class PhotoAlbum extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'is_unlisted' => 'boolean',
        'event_date' => 'date',
    ];

    public const SOURCE_TYPES = [
        'drive' => 'مجلد Google Drive',
        'upload' => 'صور مرفوعة من اللوحة',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(AlbumPhoto::class, 'album_id')->orderBy('sort_order')->orderBy('id');
    }

    /** للقوائم: المنشور فقط */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** لصفحة التفاصيل: المنشور، أو غير المنشور المتاح بالرابط المباشر */
    public function scopeViewable($query)
    {
        return $query->where(fn ($q) => $q->where('is_active', true)->orWhere('is_unlisted', true));
    }

    public function getSourceTypeLabelAttribute(): string
    {
        return self::SOURCE_TYPES[$this->source_type] ?? $this->source_type;
    }

    public function isDrive(): bool
    {
        return $this->source_type === 'drive';
    }
}
