@extends('admin.layouts.app')

@section('title', 'اللوحة الرئيسية')

@section('content')
<div class="panel">
    <div class="panel-head"><h2>زيارات الموقع</h2><span class="form-hint">عدد زوّار الموقع</span></div>
    <div class="panel-body">
        <div class="cards-grid">
            <div class="stat-card">
                <div class="ic" style="background:#e6f4f9;color:#007497;"><i class="fa-solid fa-eye"></i></div>
                <div>
                    <div class="num">{{ number_format($visits['total']) }}</div>
                    <div class="lbl">إجمالي الزيارات</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="ic" style="background:#e9f7ee;color:#1aa779;"><i class="fa-solid fa-calendar-day"></i></div>
                <div>
                    <div class="num">{{ number_format($visits['today']) }}</div>
                    <div class="lbl">زيارات اليوم</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="ic" style="background:#fff3e0;color:#e6a740;"><i class="fa-solid fa-calendar-week"></i></div>
                <div>
                    <div class="num">{{ number_format($visits['week']) }}</div>
                    <div class="lbl">آخر 7 أيام</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2>صناديق الوارد</h2><span class="form-hint">الطلبات الجديدة بحاجة لمتابعة</span></div>
    <div class="panel-body">
        <div class="cards-grid">
            @foreach ($inbox as $box)
                @continue(!auth()->user()->hasPermission($box['route'], 'view'))
                <a href="{{ route('admin.resource.index', $box['route']) }}" class="stat-card">
                    <div class="ic" style="background:#fff3e0;color:#e6a740;"><i class="{{ $box['icon'] }}"></i></div>
                    <div>
                        <div class="num">{{ $box['count'] }}</div>
                        <div class="lbl">{{ $box['label'] }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

@if(auth()->user()->hasPermission('surveys', 'view'))
<div class="panel">
    <div class="panel-head"><h2>المسح الأمني</h2><span class="form-hint">النماذج المُعبّأة عبر الاستمارة</span></div>
    <div class="panel-body">
        <div class="cards-grid">
            <a href="{{ route('admin.surveys.index') }}" class="stat-card">
                <div class="ic" style="background:#eef2ff;color:#3949ab;"><i class="fa-solid fa-clipboard-list"></i></div>
                <div>
                    <div class="num">{{ $surveyTotal }}</div>
                    <div class="lbl">نماذج المسح الأمني</div>
                </div>
            </a>
        </div>
    </div>
</div>
@endif

<div class="panel">
    <div class="panel-head"><h2>محتوى الموقع</h2></div>
    <div class="panel-body">
        <div class="cards-grid">
            @foreach ($stats as $s)
                @continue(!auth()->user()->hasPermission($s['route'], 'view'))
                <a href="{{ route('admin.resource.index', $s['route']) }}" class="stat-card">
                    <div class="ic"><i class="{{ $s['icon'] }}"></i></div>
                    <div>
                        <div class="num">{{ $s['count'] }}</div>
                        <div class="lbl">{{ $s['label'] }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;">
    @if(auth()->user()->hasPermission('complaints', 'view'))
    <div class="panel">
        <div class="panel-head"><h2>أحدث الشكاوى</h2><div class="spacer"></div>
            <a href="{{ route('admin.resource.index', 'complaints') }}" class="btn btn-light btn-sm">عرض الكل</a></div>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>الاسم</th><th>رقم التواصل</th><th>التاريخ</th></tr></thead>
                <tbody>
                    @forelse ($recentComplaints as $c)
                        <tr><td>{{ $c->full_name }}</td><td>{{ $c->contact_number }}</td>
                            <td class="form-hint">{{ $c->created_at->format('Y-m-d') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="empty-state">لا توجد شكاوى.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(auth()->user()->hasPermission('visit-requests', 'view'))
    <div class="panel">
        <div class="panel-head"><h2>أحدث طلبات الزيارة</h2><div class="spacer"></div>
            <a href="{{ route('admin.resource.index', 'visit-requests') }}" class="btn btn-light btn-sm">عرض الكل</a></div>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>الاسم</th><th>الجهة</th><th>التاريخ</th></tr></thead>
                <tbody>
                    @forelse ($recentVisits as $v)
                        <tr><td>{{ $v->name }}</td><td>{{ $v->organization }}</td>
                            <td class="form-hint">{{ $v->created_at->format('Y-m-d') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="empty-state">لا توجد طلبات.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
