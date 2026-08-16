<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitRequest extends Model
{
    protected $guarded = [];

    public const STATUSES = [
        'new'         => 'جديد',
        'in_progress' => 'قيد المعالجة',
        'closed'      => 'مغلق',
    ];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
