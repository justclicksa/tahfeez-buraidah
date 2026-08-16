<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $guarded = [];

    public const USER_TYPES = [
        'student' => 'طالب',
        'teacher' => 'معلم',
        'parent'  => 'ولي أمر',
        'staff'   => 'منسوب',
        'other'   => 'غير ذلك',
    ];

    public const STATUSES = [
        'new'         => 'جديدة',
        'in_progress' => 'قيد المعالجة',
        'closed'      => 'مغلقة',
    ];

    public function getUserTypeLabelAttribute(): string
    {
        return self::USER_TYPES[$this->user_type] ?? $this->user_type ?? '-';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
