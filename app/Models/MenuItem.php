<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** روابط عناصر القائمة الرئيسية (الجذور) مع أبنائها المفعّلين */
    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order')->orderBy('id');
    }

    /** يبني عنوان URL النهائي للعنصر حسب نوعه */
    public function url(): string
    {
        return match ($this->type) {
            'url' => $this->value ?: '#',
            'page' => $this->value ? url('/p/' . $this->value) : '#',
            'route' => $this->value && \Illuminate\Support\Facades\Route::has($this->value)
                ? route($this->value)
                : '#',
            default => '#',
        };
    }
}
