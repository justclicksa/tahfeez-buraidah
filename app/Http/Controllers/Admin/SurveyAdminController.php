<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SurveyController;
use App\Models\SurveySubmission;
use App\Support\SurveyFields;
use App\Support\SurveyMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * إدارة نماذج «المسح الأمني» داخل لوحة تحكم الموقع.
 * منقول من Admin\SubmissionController + Admin\SettingsController في tahfeedh-survey،
 * مع حارس صلاحيات على نمط MenuController (المفتاح: surveys).
 */
class SurveyAdminController extends Controller
{
    /** يتحقق من صلاحية المستخدم لإجراء معيّن على وحدة «المسح الأمني». */
    protected function guard(string $action): void
    {
        abort_unless(auth()->user()?->hasPermission('surveys', $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    /** Admin dashboard shell (data is loaded by JS from apiIndex). */
    public function index(): View
    {
        $this->guard('view');

        return view('admin.surveys.index', [
            'total' => SurveySubmission::count(),
        ]);
    }

    /** All submissions as JSON (newest first) for the client-side table/export. */
    public function apiIndex(): JsonResponse
    {
        $this->guard('view');

        $items = SurveySubmission::latest()->get()
            ->map(fn (SurveySubmission $s) => $s->toFormArray())
            ->values();

        return response()->json(['ok' => true, 'items' => $items]);
    }

    /** Update text fields, hijri dates and media for one submission. */
    public function apiUpdate(Request $request, SurveySubmission $surveySubmission): JsonResponse
    {
        $this->guard('edit');

        $data = $request->validate([
            'idNumber' => ['required', 'string', 'regex:/^\d{10}$/'],
            'idType' => ['nullable', 'string', 'in:هوية وطنية,إقامة'],
            'gender' => ['nullable', 'string', 'in:ذكر,أنثى'],
            'birthDate' => ['nullable', 'string', 'regex:#^\d{3,4}/\d{1,2}/\d{1,2}$#'],
            'idExpiry' => ['nullable', 'string', 'regex:#^\d{3,4}/\d{1,2}/\d{1,2}$#'],
            'email' => ['nullable', 'email', 'max:150'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'string'],
            'idPhoto' => ['nullable', 'string'],
            'signature' => ['nullable', 'string'],
        ]);

        // نص عام لباقي الحقول (بدون قيود صارمة — للإدارة).
        $payload = $request->all();
        $attrs = [];
        foreach (SurveySubmission::FIELD_MAP as $camel => $snake) {
            if (array_key_exists($camel, $payload)) {
                $attrs[$snake] = is_string($payload[$camel]) ? trim($payload[$camel]) : $payload[$camel];
            }
        }
        // القيم المُتحقَّق منها تُعطى الأولوية.
        foreach (['idNumber' => 'id_number', 'birthDate' => 'birth_date', 'idExpiry' => 'id_expiry'] as $c => $s) {
            if (array_key_exists($c, $data)) {
                $attrs[$s] = $data[$c];
            }
        }

        $surveySubmission->fill($attrs)->save();

        SurveyController::applyMedia($surveySubmission, $payload, SurveyController::MEDIA);

        return response()->json([
            'ok' => true,
            'submission' => $surveySubmission->fresh()->toFormArray(),
        ]);
    }

    /** Delete a submission and its media files. */
    public function destroy(SurveySubmission $surveySubmission): JsonResponse
    {
        $this->guard('delete');

        SurveyMedia::delete($surveySubmission->photo_path);
        SurveyMedia::delete($surveySubmission->id_photo_path);
        SurveyMedia::delete($surveySubmission->signature_path);
        $surveySubmission->delete();

        return response()->json(['ok' => true]);
    }

    /** Current field catalog + required flags for the admin settings UI. */
    public function settingsIndex(): JsonResponse
    {
        $this->guard('view');

        return response()->json(['ok' => true] + SurveyFields::forClient());
    }

    /** Save the admin's required/optional choices. */
    public function settingsUpdate(Request $request): JsonResponse
    {
        $this->guard('edit');

        $data = $request->validate([
            'required' => ['required', 'array'],
        ]);

        SurveyFields::saveOverrides($data['required']);

        return response()->json(['ok' => true] + SurveyFields::forClient());
    }
}
