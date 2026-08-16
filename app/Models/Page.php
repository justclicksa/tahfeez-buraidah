<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $guarded = [];

    protected $casts = [
        'blocks' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Page $page) {
            if (empty($page->slug)) {
                $base = Str::slug($page->title) ?: 'page';
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->where('id', '!=', $page->id)->exists()) {
                    $slug = $base . '-' . (++$i);
                }
                $page->slug = $slug;
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
