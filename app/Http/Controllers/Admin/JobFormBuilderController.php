<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobFormField;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * مصمم نموذج التقديم على الوظائف — بأسلوب Google Forms.
 * موظف الموارد البشرية يبني الحقول ويرتبها ويعاينها حياً، للنموذج العام أو لوظيفة بعينها.
 */
class JobFormBuilderController extends Controller
{
    protected function guard(): void
    {
        abort_unless(auth()->user()?->hasPermission('vacancies', 'edit'), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index(Request $request)
    {
        $this->guard();

        $vacancyId = $request->integer('vacancy') ?: null;
        $vacancy = $vacancyId ? Vacancy::findOrFail($vacancyId) : null;

        $fields = JobFormField::query()
            ->when($vacancyId, fn ($q) => $q->where('vacancy_id', $vacancyId), fn ($q) => $q->whereNull('vacancy_id'))
            ->orderBy('sort_order')->orderBy('id')
            ->get();

        // في وضع وظيفة معيّنة: نعرض الحقول العامة للمعاينة فقط (غير قابلة للتعديل هنا)
        $generalFields = $vacancyId
            ? JobFormField::general()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        // تجهيز الحقول لمصمم Alpine.js
        $builderFields = $fields->map(fn (JobFormField $f) => [
            'id' => $f->id,
            'uid' => 'f' . $f->id,
            'label' => $f->label,
            'type' => $f->type,
            'placeholder' => $f->placeholder,
            'hint' => $f->hint,
            'options' => $f->options ?? [],
            'is_required' => $f->is_required,
            'is_active' => $f->is_active,
            'is_core' => $f->is_core,
            'width' => $f->width,
            'rules' => (object) ($f->rules ?? []),
        ])->values();

        return view('admin.jobs.form-builder', [
            'builderFields' => $builderFields,
            'generalFields' => $generalFields,
            'vacancy' => $vacancy,
            'vacancies' => Vacancy::orderBy('sort_order')->orderBy('id')->get(),
            'types' => JobFormField::TYPES,
        ]);
    }

    public function save(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'vacancy_id' => 'nullable|exists:vacancies,id',
            'fields' => 'required|json',
        ]);

        $vacancyId = $data['vacancy_id'] ?? null;
        $incoming = collect(json_decode($data['fields'], true) ?: []);

        $existing = JobFormField::query()
            ->when($vacancyId, fn ($q) => $q->where('vacancy_id', $vacancyId), fn ($q) => $q->whereNull('vacancy_id'))
            ->get()->keyBy('id');

        $keptIds = [];
        $sort = 0;

        foreach ($incoming as $row) {
            $sort++;
            $type = in_array($row['type'] ?? '', array_keys(JobFormField::TYPES), true) ? $row['type'] : 'text';
            $options = collect($row['options'] ?? [])
                ->filter(fn ($o) => trim((string) ($o['label'] ?? '')) !== '')
                ->map(fn ($o) => [
                    'value' => trim((string) ($o['value'] ?? '')) !== '' ? trim($o['value']) : Str::slug($o['label'], '_'),
                    'label' => trim($o['label']),
                ])->values()->all();

            $attrs = [
                'label' => trim((string) ($row['label'] ?? '')) ?: 'حقل بدون عنوان',
                'placeholder' => $row['placeholder'] ?? null,
                'hint' => $row['hint'] ?? null,
                'is_required' => (bool) ($row['is_required'] ?? false),
                'is_active' => (bool) ($row['is_active'] ?? true),
                'width' => in_array($row['width'] ?? '', ['full', 'half'], true) ? $row['width'] : 'full',
                'sort_order' => $sort,
            ];

            $id = $row['id'] ?? null;
            $field = $id ? $existing->get($id) : null;

            if ($field) {
                // الحقول الأساسية: تُعدّل بياناتها الوصفية فقط — لا نوعها ولا خياراتها المرتبطة بالأعمدة
                if (! $field->is_core) {
                    $attrs['type'] = $type;
                    $attrs['options'] = in_array($type, JobFormField::OPTION_TYPES, true) ? $options : null;
                    $attrs['rules'] = $this->cleanRules($row['rules'] ?? []);
                } elseif ($field->type === 'radio' || $field->type === 'select') {
                    $attrs['options'] = $options ?: $field->options;
                }
                $field->update($attrs);
                $keptIds[] = $field->id;
            } else {
                $created = JobFormField::create($attrs + [
                    'vacancy_id' => $vacancyId,
                    'key' => $this->uniqueKey($row['label'] ?? 'field', $vacancyId),
                    'type' => $type,
                    'options' => in_array($type, JobFormField::OPTION_TYPES, true) ? $options : null,
                    'rules' => $this->cleanRules($row['rules'] ?? []),
                    'is_core' => false,
                ]);
                $keptIds[] = $created->id;
            }
        }

        // حذف الحقول المزالة من المصمم — عدا الأساسية فلا تُحذف أبداً
        $existing->whereNotIn('id', $keptIds)->each(function (JobFormField $f) {
            if (! $f->is_core) {
                $f->delete();
            }
        });

        return redirect()
            ->route('admin.job-form.index', $vacancyId ? ['vacancy' => $vacancyId] : [])
            ->with('success', 'تم حفظ نموذج التقديم بنجاح.');
    }

    /** توليد معرّف برمجي فريد للحقل من ملصقه */
    protected function uniqueKey(string $label, ?int $vacancyId): string
    {
        $base = Str::slug($label, '_') ?: 'field';
        $base = Str::limit($base, 40, '');
        $key = $base;
        $i = 1;

        while (JobFormField::where('key', $key)
            ->when($vacancyId, fn ($q) => $q->where('vacancy_id', $vacancyId), fn ($q) => $q->whereNull('vacancy_id'))
            ->exists()) {
            $key = $base . '_' . (++$i);
        }

        return $key;
    }

    /** تنقية قواعد التحقق الإضافية القادمة من المصمم */
    protected function cleanRules(array $rules): ?array
    {
        $clean = array_filter([
            'min' => $rules['min'] ?? null,
            'max' => $rules['max'] ?? null,
            'min_length' => $rules['min_length'] ?? null,
            'max_length' => $rules['max_length'] ?? null,
            'accept' => $rules['accept'] ?? null,
            'max_size' => $rules['max_size'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        return $clean ?: null;
    }
}
