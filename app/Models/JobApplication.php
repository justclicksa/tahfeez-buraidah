<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    protected $guarded = [];

    protected $casts = [
        'answers' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public const STATUSES = [
        'new'         => 'جديد',
        'in_progress' => 'قيد المعالجة',
        'shortlisted' => 'مرشّح للمقابلة',
        'accepted'    => 'مقبول',
        'rejected'    => 'معتذر عنه',
        'closed'      => 'مغلق',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getGenderLabelAttribute(): ?string
    {
        return ['male' => 'ذكر', 'female' => 'أنثى'][$this->gender] ?? $this->gender;
    }
}
