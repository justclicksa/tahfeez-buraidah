<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardMember;
use App\Models\Complaint;
use App\Models\Founder;
use App\Models\JobApplication;
use App\Models\News;
use App\Models\Program;
use App\Models\Slider;
use App\Models\Statistic;
use App\Models\SurveySubmission;
use App\Models\Vacancy;
use App\Models\Visit;
use App\Models\VisitRequest;
use App\Models\VolunteerApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $visits = [
            'total' => Visit::total(),
            'today' => Visit::today(),
            'week' => Visit::lastDays(7),
        ];

        $stats = [
            ['label' => 'الأخبار', 'count' => News::count(), 'icon' => 'fa-solid fa-newspaper', 'route' => 'news'],
            ['label' => 'الإحصائيات', 'count' => Statistic::count(), 'icon' => 'fa-solid fa-chart-simple', 'route' => 'statistics'],
            ['label' => 'الشرائح', 'count' => Slider::count(), 'icon' => 'fa-solid fa-images', 'route' => 'sliders'],
            ['label' => 'البرامج', 'count' => Program::count(), 'icon' => 'fa-solid fa-diagram-project', 'route' => 'programs'],
            ['label' => 'مجلس الإدارة', 'count' => BoardMember::count(), 'icon' => 'fa-solid fa-users-gear', 'route' => 'board-members'],
            ['label' => 'المؤسسون', 'count' => Founder::count(), 'icon' => 'fa-solid fa-user-tie', 'route' => 'founders'],
            ['label' => 'الوظائف', 'count' => Vacancy::count(), 'icon' => 'fa-solid fa-briefcase', 'route' => 'vacancies'],
        ];

        $inbox = [
            ['label' => 'شكاوى جديدة', 'count' => Complaint::where('status', 'new')->count(), 'icon' => 'fa-solid fa-comment-dots', 'route' => 'complaints'],
            ['label' => 'طلبات زيارة جديدة', 'count' => VisitRequest::where('status', 'new')->count(), 'icon' => 'fa-solid fa-door-open', 'route' => 'visit-requests'],
            ['label' => 'طلبات تطوع جديدة', 'count' => VolunteerApplication::where('status', 'new')->count(), 'icon' => 'fa-solid fa-hand-holding-heart', 'route' => 'volunteer-applications'],
            ['label' => 'طلبات توظيف جديدة', 'count' => JobApplication::where('status', 'new')->count(), 'icon' => 'fa-solid fa-file-signature', 'route' => 'job-applications'],
        ];

        $recentComplaints = Complaint::latest()->take(5)->get();
        $recentVisits = VisitRequest::latest()->take(5)->get();

        $surveyTotal = SurveySubmission::count();

        return view('admin.dashboard', compact('stats', 'inbox', 'recentComplaints', 'recentVisits', 'visits', 'surveyTotal'));
    }
}
