@php
    use App\Admin\ResourceRegistry;
    use App\Models\Complaint;
    use App\Models\VisitRequest;
    use App\Models\VolunteerApplication;
    use App\Models\JobApplication;

    $all = ResourceRegistry::all();
    $groups = ResourceRegistry::groups();
    $current = request()->route('resource');

    $inboxCounts = [
        'complaints' => Complaint::where('status', 'new')->count(),
        'visit-requests' => VisitRequest::where('status', 'new')->count(),
        'volunteer-applications' => VolunteerApplication::where('status', 'new')->count(),
        'job-applications' => JobApplication::where('status', 'new')->count(),
    ];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/img/logo.png') }}" alt="تحفيظ بريدة">
        <span>تحفيظ بريدة</span>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge-high"></i> <span>اللوحة الرئيسية</span>
    </a>

    @php $user = auth()->user(); @endphp
    @foreach ($groups as $groupKey => $groupLabel)
        @php
            $groupResources = collect($all)->filter(fn ($cfg, $key) => ($cfg['group'] ?? null) === $groupKey && $user->hasPermission($key, 'view'));
        @endphp
        @if ($groupResources->count())
            <div class="sidebar-group-title">{{ $groupLabel }}</div>
            @foreach ($groupResources as $key => $cfg)
                @php
                    // طلبات التوظيف لها شاشة مخصّصة بمسار مسمّى خاص
                    $isActive = $current === $key
                        || ($key === 'job-applications' && request()->routeIs('admin.job-applications.*'));
                @endphp
                <a href="{{ route('admin.resource.index', $key) }}"
                   class="sidebar-link {{ $isActive ? 'active' : '' }}">
                    <i class="{{ $cfg['icon'] }}"></i> <span>{{ $cfg['plural'] }}</span>
                    @if (($inboxCounts[$key] ?? 0) > 0)
                        <span class="badge-count">{{ $inboxCounts[$key] }}</span>
                    @endif
                </a>
                @if ($key === 'vacancies' && $user->hasPermission('vacancies', 'edit'))
                    <a href="{{ route('admin.job-form.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.job-form.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> <span>مصمم نموذج التقديم</span>
                    </a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($user->hasPermission('menu', 'view') || $user->hasPermission('pages', 'view'))
        <div class="sidebar-group-title">بناء الموقع</div>
        @if ($user->hasPermission('menu', 'view'))
            <a href="{{ route('admin.menu.index') }}" class="sidebar-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bars-staggered"></i> <span>القوائم والتبويبات</span>
            </a>
        @endif
        @if ($user->hasPermission('pages', 'view'))
            <a href="{{ route('admin.pages.index') }}" class="sidebar-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> <span>الصفحات المخصّصة</span>
            </a>
        @endif
    @endif

    @if ($user->hasPermission('surveys', 'view'))
        <div class="sidebar-group-title">المسح الأمني</div>
        <a href="{{ route('admin.surveys.index') }}" class="sidebar-link {{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clipboard-list"></i> <span>نماذج المسح الأمني</span>
        </a>
    @endif

    <div class="sidebar-group-title">النظام</div>
    @if ($user->hasPermission('settings', 'view'))
        <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-gear"></i> <span>إعدادات الموقع</span>
        </a>
    @endif
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-shield"></i> <span>المستخدمون</span>
        </a>
    @endif
    <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="fa-solid fa-id-badge"></i> <span>ملفي الشخصي</span>
    </a>
</aside>
