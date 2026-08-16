<?php

namespace App\Services;

use App\Models\JobFormField;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * محرك نموذج التقديم الديناميكي:
 * يحوّل الحقول التي بناها موظف الموارد البشرية إلى قواعد تحقق Laravel،
 * ثم يعالج الإجابات والملفات المرفوعة إلى بيانات جاهزة للحفظ.
 */
class JobFormService
{
    /** امتدادات الملفات المسموح بها افتراضياً */
    protected const DEFAULT_ACCEPT = 'pdf,doc,docx';

    /** الحد الأقصى الافتراضي لحجم الملف (كيلوبايت) */
    protected const DEFAULT_MAX_SIZE = 5120;

    /**
     * بناء قواعد التحقق لكل الحقول المعروضة في نموذج وظيفة معيّنة.
     *
     * @return array{rules: array, attributes: array}
     */
    public function validationRules(?Vacancy $vacancy): array
    {
        $rules = [];
        $attributes = [];

        foreach (JobFormField::forVacancy($vacancy?->id) as $field) {
            if ($field->type === 'section') {
                continue;
            }

            $name = $this->inputName($field);
            $rules[$name] = $this->rulesForField($field);
            $attributes[$name] = $field->label;

            // «اختيارات متعددة» تصل مصفوفة: التحقق من كل عنصر على حدة
            if ($field->type === 'checkbox') {
                $rules[$name . '.*'] = ['string', 'in:' . $this->optionValues($field)];
            }
        }

        return ['rules' => $rules, 'attributes' => $attributes];
    }

    /** اسم الحقل في الطلب: الأساسية بأسماء أعمدتها، والمخصصة تحت fields[] */
    public function inputName(JobFormField $field): string
    {
        return $field->is_core ? $field->column : 'fields.' . $field->key;
    }

    protected function rulesForField(JobFormField $field): array
    {
        $r = $field->rules ?? [];
        $rules = [$field->is_required ? 'required' : 'nullable'];

        switch ($field->type) {
            case 'email':
                $rules[] = 'email';
                $rules[] = 'max:255';
                break;

            case 'phone':
                $rules[] = 'string';
                $rules[] = 'regex:/^05[0-9]{8}$/';
                break;

            case 'national_id':
                $rules[] = 'string';
                $rules[] = 'regex:/^[0-9]{10}$/';
                break;

            case 'number':
                $rules[] = 'numeric';
                if (isset($r['min'])) $rules[] = 'min:' . $r['min'];
                if (isset($r['max'])) $rules[] = 'max:' . $r['max'];
                break;

            case 'date':
                $rules[] = 'date';
                break;

            case 'select':
            case 'radio':
                $rules[] = 'string';
                $rules[] = 'in:' . $this->optionValues($field);
                break;

            case 'checkbox':
                $rules[] = 'array';
                break;

            case 'file':
                $rules[] = 'file';
                $rules[] = 'mimes:' . ($r['accept'] ?? self::DEFAULT_ACCEPT);
                $rules[] = 'max:' . ($r['max_size'] ?? self::DEFAULT_MAX_SIZE);
                break;

            case 'textarea':
                $rules[] = 'string';
                $rules[] = 'max:' . ($r['max_length'] ?? 5000);
                break;

            default: // text
                $rules[] = 'string';
                if (isset($r['min_length'])) $rules[] = 'min:' . $r['min_length'];
                $rules[] = 'max:' . ($r['max_length'] ?? 255);
        }

        return $rules;
    }

    protected function optionValues(JobFormField $field): string
    {
        return collect($field->options ?? [])->pluck('value')->filter(fn ($v) => $v !== null && $v !== '')->implode(',');
    }

    /**
     * استخراج بيانات الطلب الجاهزة للحفظ في job_applications:
     * الحقول الأساسية إلى أعمدتها، والمخصصة إلى answers (JSON) بملصقاتها وقت التقديم.
     */
    public function extractData(Request $request, ?Vacancy $vacancy): array
    {
        $data = ['answers' => []];

        foreach (JobFormField::forVacancy($vacancy?->id) as $field) {
            if ($field->type === 'section') {
                continue;
            }

            $name = $this->inputName($field);

            if ($field->type === 'file') {
                $path = $request->hasFile($name) ? $this->storeUpload($request->file($name)) : null;

                if ($field->is_core) {
                    $data[$field->column] = $path;
                } elseif ($path !== null) {
                    $data['answers'][] = $this->answerRow($field, $path);
                }
                continue;
            }

            $value = $request->input($name);

            if ($field->is_core) {
                $data[$field->column] = $value;
            } elseif ($value !== null && $value !== '' && $value !== []) {
                $data['answers'][] = $this->answerRow($field, $value);
            }
        }

        return $data;
    }

    /** صف إجابة محفوظ مع ملصق الحقل ونوعه وقت التقديم (حتى لو عدّل الحقل لاحقاً) */
    protected function answerRow(JobFormField $field, mixed $value): array
    {
        // خيارات الاختيار تُحفظ بملصقاتها المقروءة لا بقيمها البرمجية
        if (in_array($field->type, JobFormField::OPTION_TYPES, true)) {
            $labels = collect($field->options ?? [])->pluck('label', 'value');
            $value = is_array($value)
                ? array_values(array_map(fn ($v) => $labels[$v] ?? $v, $value))
                : ($labels[$value] ?? $value);
        }

        return [
            'key' => $field->key,
            'label' => $field->label,
            'type' => $field->type,
            'value' => $value,
        ];
    }

    protected function storeUpload($file): string
    {
        $dir = public_path('uploads/job-applications');
        File::ensureDirectoryExists($dir);
        $name = date('Ymd_His') . '_' . Str::random(8) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return 'uploads/job-applications/' . $name;
    }
}
