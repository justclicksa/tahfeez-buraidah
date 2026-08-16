<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $table = 'news';

    protected $guarded = [];

    protected $casts = [
        'is_published' => 'boolean',
        'is_unlisted' => 'boolean',
        'published_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (News $news) {
            if (empty($news->slug)) {
                $news->slug = static::uniqueSlug($news->title);
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'news';
        $slug = $base;
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    /** للقوائم: المنشور فقط */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderByDesc('published_at')->orderByDesc('id');
    }

    /** لصفحة التفاصيل: المنشور، أو غير المنشور المتاح بالرابط المباشر */
    public function scopeViewable($query)
    {
        return $query->where(fn ($q) => $q->where('is_published', true)->orWhere('is_unlisted', true));
    }
}
