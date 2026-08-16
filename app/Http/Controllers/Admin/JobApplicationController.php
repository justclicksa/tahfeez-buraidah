<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * إدارة طلبات التوظيف: قائمة مفلترة، تفاصيل الطلب بإجاباته الديناميكية،
 * تغيير الحالة مع تسجيل المراجع، وتصدير CSV.
 */
class JobApplicationController extends Controller
{
    protected function guard(string $action): void
    {
        abort_unless(auth()->user()?->hasPermission('job-applications', $action), 403, 'ليس لديك صلاحية لهذا الإجراء.');
    }

    public function index(Request $request)
    {
        $this->guard('view');

        $applications = $this->filtered($request)->with('vacancy')->paginate(15)->withQueryString();

        return view('admin.jobs.applications-index', [
            'applications' => $applications,
            'vacancies' => Vacancy::orderBy('sort_order')->orderBy('id')->get(),
            'statuses' => JobApplication::STATUSES,
            'counts' => JobApplication::query()
                ->selectRaw('status, COUNT(*) as c')
                ->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(JobApplication $application)
    {
        $this->guard('view');
        $application->load(['vacancy', 'reviewer']);

        return view('admin.jobs.application-show', [
            'application' => $application,
            'statuses' => JobApplication::STATUSES,
        ]);
    }

    public function update(Request $request, JobApplication $application)
    {
        $this->guard('edit');

        $data = $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(JobApplication::STATUSES)),
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        $application->update($data + [
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }

    public function destroy(JobApplication $application)
    {
        $this->guard('delete');

        if ($application->cv_file && Str::startsWith($application->cv_file, 'uploads/')) {
            $full = public_path($application->cv_file);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
        $application->delete();

        return redirect()->route('admin.job-applications.index')->with('success', 'تم حذف الطلب.');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->guard('view');

        $rows = $this->filtered($request)->with('vacancy')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM حتى يقرأ Excel العربية

            fputcsv($out, ['#', 'الاسم', 'رقم الهوية', 'الجوال', 'البريد', 'الجنس', 'الوظيفة', 'الحالة', 'تاريخ التقديم', 'إجابات إضافية']);

            foreach ($rows as $app) {
                $answers = collect($app->answers ?? [])
                    ->map(fn ($a) => ($a['label'] ?? '') . ': ' . (is_array($a['value'] ?? null) ? implode('، ', $a['value']) : ($a['value'] ?? '')))
                    ->implode(' | ');

                fputcsv($out, [
                    $app->id,
                    $app->name,
                    $app->national_id,
                    $app->phone,
                    $app->email,
                    $app->gender_label,
                    $app->vacancy?->title ?? '—',
                    $app->status_label,
                    $app->created_at?->format('Y-m-d H:i'),
                    $answers,
                ]);
            }
            fclose($out);
        }, 'job-applications-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function filtered(Request $request)
    {
        return JobApplication::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('vacancy'), fn ($q) => $q->where('vacancy_id', $request->integer('vacancy')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->input('q') . '%';
                $q->where(fn ($w) => $w
                    ->where('name', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('national_id', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->orderByDesc('id');
    }
}
