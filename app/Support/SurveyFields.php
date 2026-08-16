<?php

namespace App\Support;

use App\Models\SurveySetting;

/**
 * كتالوج حقول استمارة «المسح الأمني» + أعلام «مطلوب» التي يتحكّم بها المدير.
 * منقول من tahfeedh-survey (FormFields) مع استخدام SurveySetting بدل Setting.
 * التخزين تحت المفتاح `field_requirements` كـ { fieldKey: bool }.
 */
class SurveyFields
{
    public const SETTING_KEY = 'field_requirements';

    /**
     * key => [label, group, type, defaultRequired, locked]
     *   type:  text | select | date | image | signature
     *   group: personal | qualifications | work | contact | address | media
     *   locked: true = المدير لا يستطيع تغييره (سلامة البيانات)
     *
     * @var array<string, array{0:string,1:string,2:string,3:bool,4:bool}>
     */
    public const CATALOG = [
        // البيانات الشخصية
        'firstName' => ['الاسم الأول', 'personal', 'text', true, false],
        'fatherName' => ['اسم الأب', 'personal', 'text', true, false],
        'grandName' => ['اسم الجد', 'personal', 'text', true, false],
        'familyName' => ['اسم العائلة', 'personal', 'text', true, false],
        'idNumber' => ['رقم الهوية', 'personal', 'text', true, true], // مفتاح التعريف — مقفل
        'idType' => ['نوع الهوية', 'personal', 'select', true, false],
        'idExpiry' => ['تاريخ انتهاء الهوية', 'personal', 'date', false, false],
        'nationality' => ['الجنسية', 'personal', 'text', true, false],
        'gender' => ['الجنس', 'personal', 'select', true, false],
        'birthPlace' => ['مكان الميلاد', 'personal', 'text', false, false],
        'birthDate' => ['تاريخ الميلاد', 'personal', 'date', false, false],
        // المؤهلات
        'qualification' => ['المؤهل العلمي', 'qualifications', 'text', false, false],
        'major' => ['التخصص', 'qualifications', 'text', false, false],
        // العمل
        'workplace' => ['مكان العمل (المجمع)', 'work', 'text', false, false],
        'jobTitle' => ['المسمى الوظيفي', 'work', 'text', false, false],
        // التواصل
        'phone' => ['رقم الهاتف', 'contact', 'text', false, false],
        'mobile' => ['رقم الجوال', 'contact', 'text', true, false],
        'email' => ['البريد الإلكتروني', 'contact', 'text', true, false],
        'twitter' => ['تويتر / X', 'contact', 'text', false, false],
        'facebook' => ['فيسبوك', 'contact', 'text', false, false],
        // العنوان
        'region' => ['المنطقة', 'address', 'text', false, false],
        'city' => ['المدينة', 'address', 'text', false, false],
        'district' => ['الحي', 'address', 'text', false, false],
        'street' => ['الشارع', 'address', 'text', false, false],
        'buildingNo' => ['رقم المبنى', 'address', 'text', false, false],
        'aptNo' => ['رقم الشقة', 'address', 'text', false, false],
        // الوسائط
        'photo' => ['الصورة الشخصية', 'media', 'image', false, false],
        'idPhoto' => ['صورة الهوية', 'media', 'image', false, false],
        'signature' => ['التوقيع الإلكتروني', 'media', 'signature', false, false],
    ];

    /** @var array<string,string> */
    public const GROUPS = [
        'personal' => 'البيانات الشخصية',
        'qualifications' => 'المؤهلات العلمية',
        'work' => 'بيانات العمل',
        'contact' => 'بيانات التواصل',
        'address' => 'بيانات العنوان',
        'media' => 'الصور والتوقيع',
    ];

    /** Stored override map { key: bool }. */
    public static function overrides(): array
    {
        $raw = SurveySetting::read(self::SETTING_KEY, []);

        return is_array($raw) ? $raw : [];
    }

    /**
     * Effective required flags for every field: override ?? default.
     * Locked fields always keep their default.
     *
     * @return array<string, bool>
     */
    public static function effective(): array
    {
        $ov = self::overrides();
        $out = [];
        foreach (self::CATALOG as $key => [$label, $group, $type, $default, $locked]) {
            $out[$key] = $locked ? $default : (array_key_exists($key, $ov) ? (bool) $ov[$key] : $default);
        }

        return $out;
    }

    /** Persist admin overrides (only sensible keys, locked ignored). */
    public static function saveOverrides(array $input): void
    {
        $clean = [];
        foreach (self::CATALOG as $key => [$label, $group, $type, $default, $locked]) {
            if ($locked) {
                continue;
            }
            if (array_key_exists($key, $input)) {
                $clean[$key] = (bool) $input[$key];
            }
        }
        SurveySetting::write(self::SETTING_KEY, $clean);
    }

    /** Required keys filtered by field type. @return list<string> */
    public static function requiredKeysOfType(array $types): array
    {
        $eff = self::effective();
        $keys = [];
        foreach (self::CATALOG as $key => [$label, $group, $type, $default, $locked]) {
            if (in_array($type, $types, true) && ! empty($eff[$key])) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    /**
     * Catalog shaped for the admin UI + form, grouped, with current required flags.
     *
     * @return array<string, mixed>
     */
    public static function forClient(): array
    {
        $eff = self::effective();
        $fields = [];
        foreach (self::CATALOG as $key => [$label, $group, $type, $default, $locked]) {
            $fields[] = [
                'key' => $key,
                'label' => $label,
                'group' => $group,
                'type' => $type,
                'required' => $eff[$key],
                'locked' => $locked,
            ];
        }

        return [
            'groups' => self::GROUPS,
            'fields' => $fields,
            'required' => $eff,
        ];
    }
}
