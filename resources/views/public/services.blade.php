@extends('public.layouts.app')

@section('title', 'بوابة الخدمات')

@push('styles')
<style>
    .service-card {
        background-color: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        text-align: right;
        height: 100%; /* Ensure all cards have the same height */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        align-items: flex-start; /* This aligns elements like the title and icon to the right side of the card */
        text-align: right;
    }

    /* Header/Icon Section */
    .card-header {
        margin-bottom: 15px;
    }

    .icon-placeholder {
        width: 35px;
        height: 35px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #eef4f8; /* احتياطي للمتصفحات القديمة */
        background-color: color-mix(in srgb, var(--primary) 10%, transparent); /* مشتق من لون الهوية */
        color: var(--dark-green); /* Green icon color */
        border-radius: 6px;
        padding: 5px;
    }

    .icon-placeholder svg {
        width: 20px;
        height: 20px;
    }

    /* Title */
    .card-title {
        font-size: 1.15rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    /* Description */
    .card-description {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.5;
        /* Ensure the description takes up available space before the rating/button */
        flex-grow: 1;
        margin-bottom: 15px;
    }

    /* Category Tag */
    .card-tag {
        font-size: 0.75rem;
        color: var(--primary);
        background-color: #eef4f8; /* احتياطي */
        background-color: color-mix(in srgb, var(--primary) 10%, transparent);
        padding: 4px 8px;
        border-radius: 4px;
        margin-bottom: 15px;
        align-self: flex-start; /* Align tag to the right (visually, left in RTL) */
    }

    /* Rating Section */
    .card-rating-section {
        display: flex;
        align-items: center;
        /* Use a spacer to push the button to the bottom */
        margin-top: auto;
        padding-top: 10px; /* Separator from content above */
        width: 100%;
        /* Align rating count to the right and stars to the left */
        justify-content: space-between;
    }

    .rating-count {
        font-size: 0.8rem;
        color: #999;
    }

    /* Star Rating Styling - The core trick! */
    .stars {
        font-size: 1.2rem;
        position: relative;
        display: inline-block;
        color: #e0e0e0; /* Default color for unrated stars */
        white-space: nowrap;
    }

    .stars .star {
        /* Create a subtle outline for unrated stars */
        text-shadow: 0 0 1px #999;
        margin-left: 2px;
    }

    /* Styles for different rating levels */
    /* Full Stars (for example: card 2) */
    .stars.full {
        color: #FFC107; /* Gold color for full stars */
    }
    .stars.full .star {
        text-shadow: none;
    }

    /* Partial/Empty Stars (for example: card 1) */
    .stars.empty {
        color: #e0e0e0;
    }
    .stars.empty .star {
        color: #e0e0e0;
    }

    /* Rating with 3 stars (for example: card 3) */
    .stars.partial-3 {
        /* Target the first three stars to be gold */
        color: #FFC107;
    }
    .stars.partial-3 .star:nth-child(n+4) {
        /* Target stars 4 and 5 to be grey/outline only */
        color: #e0e0e0;
        text-shadow: 0 0 1px #999;
    }

    /* Rating with 4 stars (for example: card 4) */
    .stars.partial-4 {
        /* Target the first four stars to be gold */
        color: #FFC107;
    }
    .stars.partial-4 .star:nth-child(n+5) {
        /* Target star 5 to be grey/outline only */
        color: #e0e0e0;
        text-shadow: 0 0 1px #999;
    }


    /* Details Button */
    .details-button {
        padding: 10px;
        background-color: var(--dark-green); /* Green background color */
        color: white;
        border: none;
        border-radius: 6px;
        font-size: .9rem;
        font-weight: 400;
        cursor: pointer;
        margin-top: 15px; /* Separate button from rating section */
        transition: background-color 0.3s ease;
    }
</style>
@endpush

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="is-active"><a href="#" aria-current="page">بوابة الخدمات</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الخدمات</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="columns">

        <div class="column">

            <div class="service-card">
                    <div class="card-header">
                        <span class="icon-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                    </div>

                    <h3 class="card-title">التسجيل في الجمعات والدور </h3>

                    <p class="card-description">
                       خدمة تتيح الانضمام للبرامج التعليمية والتربوية لجمعية تحفيظ القرآن الكريم، وذلك لإتقان حفظ كتاب الله والمراجعة الدورية...
                    </p>

                    <button onclick="window.location.href='https://justclick.net.sa/quran-registration/'" class="details-button">بداية خدمة</button>
            </div>
        </div>

        <div class="column">

            <div class="service-card">
                    <div class="card-header">
                        <span class="icon-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                    </div>

                    <h3 class="card-title">التسجيل في البرامج</h3>

                    <p class="card-description">
                       خدمة تتيح الانضمام للبرامج التعليمية والتربوية لجمعية تحفيظ القرآن الكريم، وذلك لإتقان حفظ كتاب الله والمراجعة الدورية...
                    </p>

                    <button onclick="window.location.href='https://justclick.net.sa/quran-registration/'" class="details-button">بداية خدمة</button>
            </div>
        </div>

        <div class="column">

            <div class="service-card">
                    <div class="card-header">
                        <span class="icon-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                    </div>

                    <h3 class="card-title">التطوع</h3>

                    <p class="card-description">
                       خدمة تتيح الانضمام للبرامج التعليمية والتربوية لجمعية تحفيظ القرآن الكريم، وذلك لإتقان حفظ كتاب الله والمراجعة الدورية...
                    </p>

                    <button onclick="window.location.href='{{ route('volunteer') }}'" class="details-button">بداية خدمة</button>
            </div>
        </div>

        <div class="column">

            <div class="service-card">
                    <div class="card-header">
                        <span class="icon-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </span>
                    </div>

                    <h3 class="card-title">التوظيف</h3>

                    <p class="card-description">
                       تصفّح الوظائف الشاغرة في الجمعية وقدّم طلبك إلكترونياً، وتابع فريق الموارد البشرية معالجة الطلبات والتواصل مع المرشحين.
                    </p>

                    <button onclick="window.location.href='{{ route('jobs') }}'" class="details-button">الوظائف الشاغرة</button>
            </div>
        </div>

    </div>
@endsection
