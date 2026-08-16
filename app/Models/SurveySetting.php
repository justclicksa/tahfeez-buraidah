<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * إعدادات نظام «المسح الأمني» (مفتاح/قيمة JSON) — منفصلة عن Setting العام للموقع.
 */
class SurveySetting extends Model
{
    protected $table = 'survey_settings';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    /** Read a setting's value (array) with a fallback. */
    public static function read(string $key, mixed $default = null): mixed
    {
        return static::query()->find($key)->value ?? $default;
    }

    /** Create or update a setting. */
    public static function write(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
