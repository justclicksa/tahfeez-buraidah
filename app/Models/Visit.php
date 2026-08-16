<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $guarded = [];

    protected $casts = [
        'day' => 'date',
    ];

    /** إجمالي كل الزيارات */
    public static function total(): int
    {
        return (int) static::sum('count');
    }

    /** زيارات اليوم */
    public static function today(): int
    {
        return (int) (static::where('day', now()->toDateString())->value('count') ?? 0);
    }

    /** زيارات آخر N يوم */
    public static function lastDays(int $days): int
    {
        return (int) static::where('day', '>=', now()->subDays($days - 1)->toDateString())->sum('count');
    }
}
