<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Vacancy extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'accepts_applications' => 'boolean',
        'opens_at' => 'date',
        'closes_at' => 'date',
    ];

    /** أنواع الدوام */
    public const EMPLOYMENT_TYPES = [
        'full_time' => 'دوام كامل',
        'part_time' => 'دوام جزئي',
        'contract' => 'عقد',
        'temporary' => 'مؤقت',
        'internship' => 'تدريب',
        'remote' => 'عن بُعد',
    ];

    /** اشتراط الجنس */
    public const GENDER_REQUIREMENTS = [
        'any' => 'الجميع',
        'male' => 'رجال',
        'female' => 'نساء',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function formFields(): HasMany
    {
        return $this->hasMany(JobFormField::class);
    }

    public function departmentRef(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /** اسم الإدارة: من العلاقة إن وُجدت، وإلا من الحقل النصي القديم */
    public function getDepartmentNameAttribute(): ?string
    {
        return $this->departmentRef?->name ?: $this->department;
    }

    public function getEmploymentTypeLabelAttribute(): ?string
    {
        return $this->employment_type ? (self::EMPLOYMENT_TYPES[$this->employment_type] ?? $this->employment_type) : null;
    }

    public function getGenderRequirementLabelAttribute(): string
    {
        return self::GENDER_REQUIREMENTS[$this->gender_requirement ?? 'any'] ?? 'الجميع';
    }

    /** هل باب التقديم مفتوح الآن؟ (التفعيل + سماح التقديم + نافذة التاريخين) */
    public function getIsOpenAttribute(): bool
    {
        if (! $this->is_active || ! ($this->accepts_applications ?? true)) {
            return false;
        }
        $today = Carbon::today();
        if ($this->opens_at && $today->lt($this->opens_at)) {
            return false;
        }
        if ($this->closes_at && $today->gt($this->closes_at)) {
            return false;
        }

        return true;
    }

    /** الأيام المتبقية على إغلاق التقديم (null = غير محدد) */
    public function getDaysLeftAttribute(): ?int
    {
        if (! $this->closes_at) {
            return null;
        }
        $diff = Carbon::today()->diffInDays($this->closes_at, false);

        return $diff >= 0 ? (int) $diff : null;
    }
}
