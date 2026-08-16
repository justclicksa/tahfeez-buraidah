<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramBadge extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    protected static function booted(): void
    {
        // فرض قاعدة "قالب واحد مفعّل فقط": عند تفعيل قالب، تُلغى بقية القوالب المفعّلة.
        static::saved(function (ProgramBadge $badge) {
            if ($badge->is_active) {
                static::where('id', '!=', $badge->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }
        });
    }
}
