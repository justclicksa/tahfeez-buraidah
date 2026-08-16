@extends('public.layouts.app')

@section('title', 'التوظيف')

@push('styles')
    <meta name="description" content="الوظائف الشاغرة في جمعية تحفيظ القرآن الكريم بمحافظة بريدة — تصفح الشواغر وقدّم طلبك إلكترونياً.">
    <link rel="stylesheet" href="{{ asset('assets/css/jobs.css') }}?v=20260803">
@endpush

@section('content')

    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><span aria-current="page">التوظيف</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">التوظيف</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="jobs-page">

        @if (session('success'))
            <div class="notification is-success jobs-flash">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ session('success') }}
            </div>
        @endif

        <div class="columns is-multiline">
            @forelse($vacancies as $vacancy)
                <div class="column is-3-desktop is-4-tablet">

                    <article class="service-card job-card">
                        <div class="card-header">
                            <span class="icon-placeholder">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true" focusable="false"><path d="M264 112L376 112C380.4 112 384 115.6 384 120L384 160L256 160L256 120C256 115.6 259.6 112 264 112zM208 120L208 160L128 160C92.7 160 64 188.7 64 224L64 320L576 320L576 224C576 188.7 547.3 160 512 160L432 160L432 120C432 89.1 406.9 64 376 64L264 64C233.1 64 208 89.1 208 120zM576 368L384 368L384 384C384 401.7 369.7 416 352 416L288 416C270.3 416 256 401.7 256 384L256 368L64 368L64 480C64 515.3 92.7 544 128 544L512 544C547.3 544 576 515.3 576 480L576 368z"/></svg>
                            </span>
                            @if (! $vacancy->is_open)
                                <span class="job-badge job-badge-closed">التقديم مغلق</span>
                            @elseif (! is_null($vacancy->days_left) && $vacancy->days_left <= 7)
                                <span class="job-badge job-badge-urgent">
                                    {{ $vacancy->days_left === 0 ? 'آخر يوم للتقديم' : 'متبقي ' . $vacancy->days_left . ' أيام' }}
                                </span>
                            @endif
                        </div>

                        <h3 class="card-title">{{ $vacancy->title }}</h3>

                        @if ($vacancy->department_name)
                            <p class="card-subtitle">{{ $vacancy->department_name }}</p>
                        @endif

                        <div class="job-meta">
                            @if ($vacancy->employment_type_label)
                                <span class="job-meta-item"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $vacancy->employment_type_label }}</span>
                            @endif
                            @if ($vacancy->location)
                                <span class="job-meta-item"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $vacancy->location }}</span>
                            @endif
                            @if (($vacancy->gender_requirement ?? 'any') !== 'any')
                                <span class="job-meta-item"><i class="fa-solid fa-user-check" aria-hidden="true"></i> {{ $vacancy->gender_requirement_label }}</span>
                            @endif
                        </div>

                        @if ($vacancy->description)
                            <p class="card-description job-clamp">{{ $vacancy->description }}</p>
                        @endif

                        <div class="job-card-actions">
                            <a href="{{ route('jobs.show', $vacancy->id) }}" class="job-details-link">التفاصيل</a>
                            @if ($vacancy->is_open)
                                <a href="{{ route('jobs.apply', $vacancy->id) }}" class="details-button job-apply-btn">التقديم على الوظيفة</a>
                            @else
                                <span class="details-button job-apply-btn is-disabled" aria-disabled="true">التقديم مغلق</span>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="column">
                    <div class="jobs-empty">
                        <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                        <p class="jobs-empty-title">لا توجد وظائف شاغرة حالياً</p>
                        <p class="jobs-empty-text">تابع صفحاتنا في وسائل التواصل، وسنعلن هنا عن أي شاغر جديد بإذن الله.</p>
                        <a href="{{ route('volunteer') }}" class="details-button">تصفّح فرص التطوع</a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>

@endsection
