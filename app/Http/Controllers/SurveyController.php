<?php

namespace App\Http\Controllers;

use App\Models\SurveySubmission;
use App\Support\SurveyFields;
use App\Support\SurveyMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * الاستمارة العامة لـ«المسح الأمني» — منقولة من FormController في tahfeedh-survey.
 */
class SurveyController extends Controller
{
    /**
     * Media payload keys → [column, storage directory].
     *
     * @var array<string, array{col:string, dir:string}>
     */
    public const MEDIA = [
        'photo' => ['col' => 'photo_path', 'dir' => 'photos'],
        'idPhoto' => ['col' => 'id_photo_path', 'dir' => 'id_photos'],
        'signature' => ['col' => 'signature_path', 'dir' => 'signatures'],
    ];

    /**
     * Format constraints per field (applied whenever a value is present).
     *
     * @var array<string, list<string>>
     */
    private const BASE_RULES = [
        'firstName' => ['string', 'max:60'],
        'fatherName' => ['string', 'max:60'],
        'grandName' => ['string', 'max:60'],
        'familyName' => ['string', 'max:60'],
        'idNumber' => ['string', 'regex:/^\d{10}$/'],
        'idType' => ['string', 'in:هوية وطنية,إقامة'],
        'idExpiry' => ['string', 'regex:#^\d{3,4}/\d{1,2}/\d{1,2}$#'],
        'nationality' => ['string', 'max:60'],
        'gender' => ['string', 'in:ذكر,أنثى'],
        'birthPlace' => ['string', 'max:120'],
        'birthDate' => ['string', 'regex:#^\d{3,4}/\d{1,2}/\d{1,2}$#'],
        'qualification' => ['string', 'max:120'],
        'major' => ['string', 'max:120'],
        'workplace' => ['string', 'max:120'],
        'jobTitle' => ['string', 'max:120'],
        'phone' => ['string', 'max:20'],
        'mobile' => ['string', 'regex:/^05\d{8}$/'],
        'email' => ['email', 'max:150'],
        'twitter' => ['string', 'max:150'],
        'facebook' => ['string', 'max:255'],
        'region' => ['string', 'max:80'],
        'city' => ['string', 'max:80'],
        'district' => ['string', 'max:80'],
        'street' => ['string', 'max:120'],
        'buildingNo' => ['string', 'max:20'],
        'aptNo' => ['string', 'max:20'],
    ];

    /** Show the public survey form. */
    public function show(): View
    {
        return view('survey.form', ['fieldConfig' => SurveyFields::forClient()]);
    }

    /** Store (or update by national ID) a submission sent as JSON. */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateSubmission($request);

        $attrs = [];
        foreach (SurveySubmission::FIELD_MAP as $camel => $snake) {
            $attrs[$snake] = $data[$camel] ?? null;
        }

        // منع التكرار: نفس رقم الهوية => تحديث؛ رقم فارغ => نموذج جديد دائماً.
        $idn = trim((string) ($attrs['id_number'] ?? ''));
        $submission = $idn !== '' ? SurveySubmission::firstOrNew(['id_number' => $idn]) : new SurveySubmission();
        $wasExisting = $submission->exists;
        $submission->fill($attrs);
        $submission->save();

        self::applyMedia($submission, $request->all(), self::MEDIA);

        return response()->json([
            'ok' => true,
            'updated' => $wasExisting,
            'submission' => $submission->fresh()->toFormArray(),
        ]);
    }

    /**
     * Validation rules built from the admin-controlled required flags.
     *
     * @return array<string, mixed>
     */
    private function validateSubmission(Request $request): array
    {
        $eff = SurveyFields::effective();
        $rules = [];

        foreach (self::BASE_RULES as $key => $base) {
            $rules[$key] = array_merge([($eff[$key] ?? false) ? 'required' : 'nullable'], $base);
        }

        // الوسائط: إجباري => لا بدّ من dataURL صورة؛ اختياري => نص/فارغ.
        foreach (array_keys(self::MEDIA) as $m) {
            $rules[$m] = ($eff[$m] ?? false)
                ? ['required', 'string', 'regex:/^(data:image\/|imgb64:image\/)/']
                : ['nullable', 'string'];
        }

        return $request->validate($rules, $this->messages());
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            'idNumber.regex' => 'أدخل رقم هوية صحيح (10 أرقام).',
            'mobile.regex' => 'أدخل رقم جوال صحيح يبدأ بـ 05.',
            'email.email' => 'أدخل بريداً إلكترونياً صحيحاً.',
            'photo.required' => 'الصورة الشخصية مطلوبة.',
            'photo.starts_with' => 'الصورة الشخصية مطلوبة.',
            'idPhoto.required' => 'صورة الهوية مطلوبة.',
            'idPhoto.starts_with' => 'صورة الهوية مطلوبة.',
            'signature.required' => 'التوقيع الإلكتروني مطلوب.',
            'signature.starts_with' => 'التوقيع الإلكتروني مطلوب.',
        ];
    }

    /**
     * Apply media rules to a submission:
     *  - key absent          → unchanged
     *  - value is data URL    → save new file, delete old
     *  - value null/empty     → clear (delete old)
     *  - value is other URL   → unchanged (existing "/storage/…" echoed back)
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, array{col:string, dir:string}>  $map
     */
    public static function applyMedia(SurveySubmission $submission, array $payload, array $map): void
    {
        $dirty = false;

        foreach ($map as $key => $meta) {
            if (! array_key_exists($key, $payload)) {
                continue;
            }

            $value = $payload[$key];
            $col = $meta['col'];

            if (SurveyMedia::isDataUrl($value)) {
                SurveyMedia::delete($submission->{$col});
                $submission->{$col} = SurveyMedia::saveDataUrl($value, $meta['dir']);
                $dirty = true;
            } elseif ($value === null || $value === '') {
                SurveyMedia::delete($submission->{$col});
                $submission->{$col} = null;
                $dirty = true;
            }
            // else: existing URL echoed back → leave unchanged
        }

        if ($dirty) {
            $submission->save();
        }
    }
}
