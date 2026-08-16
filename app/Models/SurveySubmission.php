<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نموذج «المسح الأمني» — منقول من نظام tahfeedh-survey.
 * عقد البيانات (FIELD_MAP + toFormArray + روابط /storage) مطابق للأصل
 * لأن واجهة JS المُجمّعة تعتمده حرفياً — لا يجوز تغيير المفاتيح.
 */
class SurveySubmission extends Model
{
    protected $table = 'survey_submissions';

    /**
     * Hijri month names (index 0 = محرم).
     *
     * @var list<string>
     */
    public const HIJRI_MONTHS = [
        'محرم', 'صفر', 'ربيع الأول', 'ربيع الآخر', 'جمادى الأولى', 'جمادى الآخرة',
        'رجب', 'شعبان', 'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة',
    ];

    /**
     * Mass-assignable columns.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name', 'father_name', 'grand_name', 'family_name',
        'id_number', 'id_type', 'id_expiry', 'nationality', 'gender',
        'birth_place', 'birth_date',
        'qualification', 'major', 'workplace', 'job_title',
        'phone', 'mobile', 'email', 'twitter', 'facebook',
        'region', 'city', 'district', 'street', 'building_no', 'apt_no',
        'photo_path', 'id_photo_path', 'signature_path',
    ];

    /**
     * Map JS camelCase keys → DB snake_case columns (text fields only).
     *
     * @var array<string, string>
     */
    public const FIELD_MAP = [
        'firstName' => 'first_name', 'fatherName' => 'father_name',
        'grandName' => 'grand_name', 'familyName' => 'family_name',
        'idNumber' => 'id_number', 'idType' => 'id_type', 'idExpiry' => 'id_expiry',
        'nationality' => 'nationality', 'gender' => 'gender',
        'birthPlace' => 'birth_place', 'birthDate' => 'birth_date',
        'qualification' => 'qualification', 'major' => 'major',
        'workplace' => 'workplace', 'jobTitle' => 'job_title',
        'phone' => 'phone', 'mobile' => 'mobile', 'email' => 'email',
        'twitter' => 'twitter', 'facebook' => 'facebook',
        'region' => 'region', 'city' => 'city', 'district' => 'district',
        'street' => 'street', 'buildingNo' => 'building_no', 'aptNo' => 'apt_no',
    ];

    /* ----------------------------- Derived values ------------------------- */

    public function getFullNameAttribute(): string
    {
        return collect([$this->first_name, $this->father_name, $this->grand_name, $this->family_name])
            ->filter()->implode(' ');
    }

    public function getIdTypeShortAttribute(): string
    {
        return $this->id_type === 'إقامة' ? 'إقامة' : 'وطنية';
    }

    public function getBirthInfoAttribute(): string
    {
        return collect([$this->birth_place, $this->birth_date])->filter()->implode('  -  ');
    }

    public function getBirthDatePrettyAttribute(): string
    {
        return self::prettyHijri($this->birth_date);
    }

    public function getIdExpiryPrettyAttribute(): string
    {
        return self::prettyHijri($this->id_expiry);
    }

    /**
     * Turn "1447/09/15" into "15 رمضان 1447هـ".
     */
    public static function prettyHijri(?string $val): string
    {
        if (! $val || ! preg_match('#(\d{3,4})/(\d{1,2})/(\d{1,2})#', $val, $m)) {
            return '';
        }

        $month = self::HIJRI_MONTHS[(int) $m[2] - 1] ?? '';

        return trim(((int) $m[3]).' '.$month.' '.((int) $m[1]).'هـ');
    }

    /* ------------------------------- Media URLs --------------------------- */

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        // مسار جذري نسبي (/storage) — same-origin دائماً مع الصفحة، يمنع فشل
        // html2canvas في التقاط الصور فتظهر في PDF بشكل صحيح.
        return '/storage/' . ltrim($path, '/');
    }

    /**
     * The exact shape the front-end (official document + admin) expects.
     * Keys match the original client data object (camelCase + data-doc keys).
     *
     * @return array<string, mixed>
     */
    public function toFormArray(): array
    {
        $out = ['id' => $this->id];

        foreach (self::FIELD_MAP as $camel => $snake) {
            $out[$camel] = (string) ($this->{$snake} ?? '');
        }

        $out['fullName'] = $this->full_name;
        $out['idTypeShort'] = $this->id_type_short;
        $out['birthInfo'] = $this->birth_info;
        $out['birthDatePretty'] = $this->birth_date_pretty;
        $out['idExpiryPretty'] = $this->id_expiry_pretty;

        $out['photo'] = $this->url($this->photo_path);
        $out['idPhoto'] = $this->url($this->id_photo_path);
        $out['signature'] = $this->url($this->signature_path);

        $out['hasPhoto'] = (bool) $this->photo_path;
        $out['hasIdPhoto'] = (bool) $this->id_photo_path;
        $out['hasSignature'] = (bool) $this->signature_path;

        $out['savedAt'] = optional($this->created_at)->toIso8601String();
        $out['savedAtHuman'] = optional($this->created_at)
            ->locale('ar')->translatedFormat('Y/m/d - h:i A');

        return $out;
    }
}
