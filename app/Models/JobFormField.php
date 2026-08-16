<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * حقل في نموذج التقديم على الوظائف — يبنيه موظف الموارد البشرية من مصمم النموذج.
 * vacancy_id = NULL يعني حقلاً في النموذج العام المطبّق على جميع الوظائف.
 */
class JobFormField extends Model
{
    protected $guarded = [];

    protected $casts = [
        'options' => 'array',
        'rules' => 'array',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'is_core' => 'boolean',
    ];

    /** أنواع الحقول المتاحة في مصمم النموذج */
    public const TYPES = [
        'text' => 'نص قصير',
        'textarea' => 'نص طويل',
        'email' => 'بريد إلكتروني',
        'phone' => 'رقم جوال',
        'national_id' => 'رقم هوية',
        'number' => 'رقم',
        'date' => 'تاريخ',
        'select' => 'قائمة منسدلة',
        'radio' => 'اختيار واحد',
        'checkbox' => 'اختيارات متعددة',
        'file' => 'رفع ملف',
        'section' => 'عنوان قسم',
    ];

    /** الأنواع التي تحتاج قائمة خيارات */
    public const OPTION_TYPES = ['select', 'radio', 'checkbox'];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** حقول النموذج العام (المطبّق على كل الوظائف) */
    public function scopeGeneral($query)
    {
        return $query->whereNull('vacancy_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * الحقول التي ستُعرض في نموذج التقديم لوظيفة معيّنة:
     * الحقول العامة + الحقول الخاصة بالوظيفة، مرتّبة معاً.
     */
    public static function forVacancy(?int $vacancyId): \Illuminate\Support\Collection
    {
        return static::active()
            ->where(function ($q) use ($vacancyId) {
                $q->whereNull('vacancy_id');
                if ($vacancyId) {
                    $q->orWhere('vacancy_id', $vacancyId);
                }
            })
            ->get()
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->values();
    }
}
