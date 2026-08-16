@extends('public.layouts.app')

@section('title', $vacancy->title . ' — التوظيف')

@push('styles')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($vacancy->description ?: 'تفاصيل وظيفة ' . $vacancy->title . ' في جمعية تحفيظ القرآن الكريم بمحافظة بريدة', 160) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jobs.css') }}?v=20260803">
@endpush

@section('content')

    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('jobs') }}">التوظيف</a></li>
                        <li class="is-active"><span aria-current="page">{{ $vacancy->title }}</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">{{ $vacancy->title }}</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="job-show-wrap">
        <div class="columns">

            {{-- تفاصيل الوظيفة --}}
            <div class="column is-8">
                @if ($vacancy->description)
                    <section class="job-section">
                        <h2 class="job-section-title"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> الوصف الوظيفي</h2>
                        <div class="job-prose">{{ $vacancy->description }}</div>
                    </section>
                @endif

                @if ($vacancy->responsibilities)
                    <section class="job-section">
                        <h2 class="job-section-title"><i class="fa-solid fa-list-check" aria-hidden="true"></i> المهام والمسؤوليات</h2>
                        <ul class="job-list">
                            @foreach (preg_split('/\r\n|\r|\n/', $vacancy->responsibilities) as $line)
                                @if (trim($line) !== '')<li>{{ trim($line) }}</li>@endif
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($vacancy->requirements)
                    <section class="job-section">
                        <h2 class="job-section-title"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> المتطلبات</h2>
                        <ul class="job-list">
                            @foreach (preg_split('/\r\n|\r|\n/', $vacancy->requirements) as $line)
                                @if (trim($line) !== '')<li>{{ trim($line) }}</li>@endif
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            {{-- بطاقة الملخص والتقديم --}}
            <div class="column is-4">
                <aside class="job-summary-card">
                    <h2 class="job-summary-title">ملخص الوظيفة</h2>

                    <ul class="job-summary-list">
                        @if ($vacancy->department_name)
                            <li><i class="fa-solid fa-sitemap" aria-hidden="true"></i><span>الإدارة</span><b>{{ $vacancy->department_name }}</b></li>
                        @endif
                        @if ($vacancy->employment_type_label)
                            <li><i class="fa-regular fa-clock" aria-hidden="true"></i><span>نوع الدوام</span><b>{{ $vacancy->employment_type_label }}</b></li>
                        @endif
                        @if ($vacancy->location)
                            <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>الموقع</span><b>{{ $vacancy->location }}</b></li>
                        @endif
                        @if (($vacancy->positions_count ?? 1) > 1)
                            <li><i class="fa-solid fa-users" aria-hidden="true"></i><span>عدد الشواغر</span><b>{{ $vacancy->positions_count }}</b></li>
                        @endif
                        @if (($vacancy->gender_requirement ?? 'any') !== 'any')
                            <li><i class="fa-solid fa-user-check" aria-hidden="true"></i><span>متاحة لـ</span><b>{{ $vacancy->gender_requirement_label }}</b></li>
                        @endif
                        @if ($vacancy->education_level)
                            <li><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span>المؤهل</span><b>{{ $vacancy->education_level }}</b></li>
                        @endif
                        @if ($vacancy->experience)
                            <li><i class="fa-solid fa-briefcase" aria-hidden="true"></i><span>الخبرة</span><b>{{ $vacancy->experience }}</b></li>
                        @endif
                        @if ($vacancy->salary_range)
                            <li><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i><span>الراتب</span><b>{{ $vacancy->salary_range }}</b></li>
                        @endif
                        @if ($vacancy->closes_at)
                            <li><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i><span>آخر موعد للتقديم</span><b>{{ $vacancy->closes_at->format('Y-m-d') }}</b></li>
                        @endif
                    </ul>

                    @if ($vacancy->is_open)
                        @if (! is_null($vacancy->days_left) && $vacancy->days_left <= 7)
                            <p class="job-deadline-note">
                                <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
                                {{ $vacancy->days_left === 0 ? 'اليوم آخر يوم للتقديم!' : 'متبقي ' . $vacancy->days_left . ' أيام على إغلاق التقديم' }}
                            </p>
                        @endif
                        <a href="{{ route('jobs.apply', $vacancy->id) }}" class="details-button job-apply-btn job-apply-lg">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> التقديم على الوظيفة
                        </a>
                    @else
                        <p class="job-closed-note"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> باب التقديم على هذه الوظيفة مغلق حالياً.</p>
                        <a href="{{ route('jobs') }}" class="job-details-link">تصفّح بقية الوظائف</a>
                    @endif
                </aside>
            </div>

        </div>
    </div>

@endsection
