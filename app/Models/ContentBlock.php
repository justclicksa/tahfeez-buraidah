<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentBlock extends Model
{
    protected $guarded = [];

    public static function body(string $key, $default = ''): string
    {
        return optional(static::where('key', $key)->first())->body ?? $default;
    }
}
