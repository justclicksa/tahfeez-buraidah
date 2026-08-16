<?php

namespace App\Http\Controllers;

use App\Models\AssemblyMember;
use App\Models\Award;
use App\Models\BankAccount;
use App\Models\BoardMember;
use App\Models\Competition;
use App\Models\Complaint;
use App\Models\ContentBlock;
use App\Models\Department;
use App\Models\Document;
use App\Models\Founder;
use App\Models\Imam;
use App\Models\JobApplication;
use App\Models\JobFormField;
use App\Models\MediaSection;
use App\Models\News;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PhotoAlbum;
use App\Models\Program;
use App\Models\ProgramBadge;
use App\Models\Slider;
use App\Models\Statistic;
use App\Models\Store;
use App\Models\TeamMember;
use App\Models\Vacancy;
use App\Models\Video;
use App\Models\VisitRequest;
use App\Models\VolunteerApplication;
use App\Models\VolunteerOpportunity;
use App\Services\GoogleDriveService;
use App\Services\JobFormService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'sliders' => Slider::active()->get(),
            'statistics' => Statistic::active()->category('home')->get(),
            'news' => News::published()->take(8)->get(),
            'awards' => Award::active()->get(),
            'partners' => Partner::active()->get(),
            'programBadge' => ProgramBadge::active()->first(),
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'blocks' => ContentBlock::orderBy('sort_order')->get()->keyBy('key'),
            'strategyAxes' => ContentBlock::where('group', 'strategy')->orderBy('sort_order')->get(),
            'founders' => Founder::orderBy('sort_order')->get(),
            'board' => BoardMember::active()->get(),
            'team' => TeamMember::active()->get(),
            'programs' => Program::active()->get(),
        ]);
    }

    public function organize()
    {
        return view('public.organize', [
            'departments' => Department::active()->get(),
        ]);
    }

    public function transparency()
    {
        return view('public.transparency', [
            'assembly' => AssemblyMember::orderBy('sort_order')->get(),
            'documents' => Document::active()->get()->groupBy('category'),
        ]);
    }

    public function departments()
    {
        return view('public.departments', [
            'departments' => Department::active()->get(),
        ]);
    }

    public function services()
    {
        return view('public.services');
    }

    public function imams()
    {
        return view('public.imams', [
            'imams' => Imam::active()->get(),
        ]);
    }

    public function newsIndex()
    {
        return view('public.news.index', [
            'news' => News::published()->paginate(9),
        ]);
    }

    public function newsShow(string $slug)
    {
        // يشمل الأخبار غير المنشورة المتاحة بالرابط المباشر
        $item = News::viewable()->where('slug', $slug)->firstOrFail();
        $item->increment('views');

        return view('public.news.show', [
            'item' => $item,
            'related' => News::published()->where('id', '!=', $item->id)->take(3)->get(),
        ]);
    }

    public function awards()
    {
        return view('public.awards', [
            'local' => Competition::active()->type('local')->get(),
            'international' => Competition::active()->type('international')->get(),
            'awards' => Award::active()->get(),
        ]);
    }

    public function stats()
    {
        return view('public.stats', [
            'statistics' => Statistic::active()->get(),
        ]);
    }

    public function mediaCenter()
    {
        return view('public.media-center', [
            'sections' => MediaSection::active()->get(),
        ]);
    }

    /** مركز الصور: قائمة المواضيع المصوّرة (بنفس نمط الإنتاج المرئي) */
    public function photos()
    {
        return view('public.photos', [
            'albums' => PhotoAlbum::active()->withCount('photos')->get(),
        ]);
    }

    /** تصفّح صور موضوع واحد داخل الموقع — دون الانتقال إلى Google Drive */
    public function photoAlbum(GoogleDriveService $drive, int $id)
    {
        // يشمل المواضيع غير المنشورة المتاحة بالرابط المباشر
        $album = PhotoAlbum::viewable()->findOrFail($id);

        if ($album->isDrive()) {
            $images = collect($drive->images($album->drive_folder_url))
                ->map(fn ($img) => [
                    'thumb' => $img['thumb'],
                    'full' => $img['full'],
                    'caption' => $img['name'],
                ])->all();

            // بديل يُعرض فقط إذا لم يُضبط مفتاح الواجهة أو تعذّر جلب المجلد
            $fallbackEmbed = $images === [] ? $drive->embedUrl($album->drive_folder_url) : null;
        } else {
            $images = $album->photos->map(fn ($p) => [
                'thumb' => asset($p->image),
                'full' => asset($p->image),
                'caption' => $p->caption,
            ])->all();
            $fallbackEmbed = null;
        }

        return view('public.photo-album', compact('album', 'images', 'fallbackEmbed'));
    }

    public function videos()
    {
        return view('public.videos', [
            'videos' => Video::active()->get(),
        ]);
    }

    /** صفحة فيديو مفردة — تمنح كل فيديو رابطاً قابلاً للمشاركة (يشمل غير المُدرج) */
    public function videoShow(int $id)
    {
        $video = Video::viewable()->findOrFail($id);

        return view('public.video-show', [
            'video' => $video,
            'related' => Video::active()->where('id', '!=', $video->id)->take(3)->get(),
        ]);
    }

    public function jobs()
    {
        return view('public.jobs', [
            'vacancies' => Vacancy::active()->with('departmentRef')->get(),
        ]);
    }

    public function jobShow(int $id)
    {
        $vacancy = Vacancy::active()->with('departmentRef')->findOrFail($id);

        return view('public.job-show', compact('vacancy'));
    }

    public function jobApply(JobFormService $formService, ?int $vacancy = null)
    {
        $selected = $vacancy ? Vacancy::active()->find($vacancy) : null;

        return view('public.job-apply', [
            'vacancy' => $selected,
            'vacancies' => Vacancy::active()->get()->filter(fn ($v) => $v->is_open)->values(),
            'fields' => JobFormField::forVacancy($selected?->id),
            'formService' => $formService,
        ]);
    }

    public function jobStore(Request $request, JobFormService $formService)
    {
        $request->validate(['vacancy_id' => 'required|exists:vacancies,id']);
        $vacancy = Vacancy::findOrFail($request->integer('vacancy_id'));

        abort_unless($vacancy->is_open, 403, 'باب التقديم على هذه الوظيفة مغلق.');

        $validation = $formService->validationRules($vacancy);
        $request->validate($validation['rules'], [], $validation['attributes']);

        // منع التقديم المكرر على نفس الوظيفة بنفس رقم الهوية أو الجوال
        $duplicate = JobApplication::where('vacancy_id', $vacancy->id)
            ->where(function ($q) use ($request) {
                if ($request->filled('national_id')) {
                    $q->orWhere('national_id', $request->input('national_id'));
                }
                if ($request->filled('phone')) {
                    $q->orWhere('phone', $request->input('phone'));
                }
            })
            ->exists();

        if ($duplicate) {
            return back()->withInput()
                ->with('error', 'سبق أن تقدّمت على هذه الوظيفة، وسيتم التواصل معك بعد مراجعة طلبك.');
        }

        $data = $formService->extractData($request, $vacancy);
        $data['vacancy_id'] = $vacancy->id;
        $data['ip_address'] = $request->ip();

        JobApplication::create($data);

        return redirect()->route('jobs')
            ->with('success', 'تم استلام طلب التقديم بنجاح، وسيتم التواصل معك بعد مراجعة الطلب.');
    }

    public function volunteer()
    {
        return view('public.volunteer', [
            'opportunities' => VolunteerOpportunity::active()->get(),
        ]);
    }

    public function volunteerApply(?int $opportunity = null)
    {
        return view('public.volunteer-apply', [
            'opportunity' => $opportunity ? VolunteerOpportunity::find($opportunity) : null,
            'opportunities' => VolunteerOpportunity::active()->get(),
        ]);
    }

    public function volunteerStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'national_id' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female',
            'opportunity_id' => 'nullable|exists:volunteer_opportunities,id',
        ]);
        VolunteerApplication::create($data);

        return back()->with('success', 'تم استلام طلب التطوع بنجاح، وسيتم التواصل معك قريباً.');
    }

    public function visitRequest()
    {
        return view('public.visit-request');
    }

    public function visitStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'organization' => 'nullable|string|max:255',
            'purpose' => 'required|string',
        ]);
        VisitRequest::create($data);

        return back()->with('success', 'تم استلام طلب الزيارة بنجاح، وسيتم التواصل معك قريباً.');
    }

    public function complaints()
    {
        return view('public.complaints');
    }

    public function complaintStore(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'user_type' => 'nullable|in:student,teacher,parent,staff,other',
            'message' => 'required|string',
        ]);
        Complaint::create($data);

        return back()->with('success', 'تم استلام رسالتك بنجاح، شكراً لتواصلك معنا.');
    }

    public function donateAccounts()
    {
        return view('public.donate-accounts', [
            'accounts' => BankAccount::active()->get(),
        ]);
    }

    public function donateShops()
    {
        return view('public.donate-shops', [
            'stores' => Store::active()->get(),
        ]);
    }

    public function page(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('public.page', ['page' => $page]);
    }
}
