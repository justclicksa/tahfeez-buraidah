@extends('public.layouts.app')

@section('title', 'التنظيم والمقرات')

@push('styles')
<style>
    .section-title {
        text-align: center;
        color: var(--primary);
        border-bottom: 3px solid var(--secondary);
        display: inline-block;
        margin-bottom: 40px;
        padding-bottom: 10px;
        width: 100%;
    }

    .category-header {
        color: #072C49;
        padding: 15px;
        border-radius: 8px;
        margin-top: 50px;
        margin-bottom: 25px;
        font-size: 1rem;
        font-weight: bold;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }

    .card {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card h3 {
        color: var(--primary);
        margin-top: 0;
        border-right: 4px solid var(--secondary);
        padding-right: 10px;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .card p {
        line-height: 1.6;
        font-size: 14px;
        color: #555;
        flex-grow: 1;
    }

    .stats {
        background: #f9f9f9;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .stat-item {
        background: white;
        padding: 5px 12px;
        border-radius: 20px;
        border: 1px solid #eee;
        font-size: 0.85rem;
        font-weight: bold;
        color: var(--secondary);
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
                        <li class="is-active"><a href="#" aria-current="page">عن تحفيظ بريدة</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">التنظيم و المقرات</h1>
        </div>
    </div>

    <div class="section">
        <div style="margin-top: 56px;" class="container">
            <div class="columns">
                <div data-aos="fade-left" data-aos-anchor="#example-anchor" data-aos-offset="500" data-aos-duration="1500" class="column is-one-quarter vertical-tabs">
                    <div style="position: sticky;top: 40px;" class="cos-tabs is-toggle is-fullwidth">
                        <ul>
                            <li class="is-active">
                                <a style="color: black !important;" href="#tab_1">
                                    <span class="icon is-small"></span>
                                    <span>الهيكل التنظيمي</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_2">
                                    <span class="icon is-small"></span>
                                    <span>مقرات المجمعات القرآنية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_3">
                                    <span class="icon is-small"></span>
                                    <span>مقرات الدور النسائية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_4">
                                    <span class="icon is-small"></span>
                                    <span>مقرات معاهد الفتيات</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="column is-three-quarters">
                    <div data-aos="fade-right" data-aos-anchor="#example-anchor" data-aos-offset="500" data-aos-duration="1500" id="tab_1" class="anchor-section is-info-light">
                        <h2 class="title is-4">الهيكل التنظيمي</h2>

                        @if(isset($departments) && count($departments) > 0)
                            <div class="grid">
                                @foreach($departments as $department)
                                    <div class="card">
                                        @if(!empty($department->logo))
                                            <figure class="image" style="max-width: 80px; margin-bottom: 12px;">
                                                <img src="{{ asset($department->logo) }}" alt="{{ $department->name }}">
                                            </figure>
                                        @endif
                                        <h3>{{ $department->name }}</h3>
                                        @if(!empty($department->description))
                                            <p>{{ $department->description }}</p>
                                        @endif
                                        @if(!empty($department->stats) && count($department->stats))
                                            <div class="stats">
                                                @foreach($department->stats as $stat)
                                                    <span class="stat-item">{{ $stat['label'] }}: {{ $stat['value'] }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="has-text-grey">لا توجد بيانات متاحة حالياً.</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_2" class="anchor-section is-warning-light">
                        <h2 class="title is-4">مقرات المجمعات القرآنية</h2>
                        <p class="has-text-grey">لا توجد بيانات متاحة حالياً.</p>
                    </div>

                    <hr>

                    <div id="tab_3" class="anchor-section is-success-light">
                        <h2 class="title is-4">مقرات الدور النسائية</h2>
                        <p class="has-text-grey">لا توجد بيانات متاحة حالياً.</p>
                    </div>

                    <hr>

                    <div id="tab_4" class="anchor-section is-success-light">
                        <h2 class="title is-4">مقرات معاهد الفتيات</h2>
                        <p class="has-text-grey">لا توجد بيانات متاحة حالياً.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        var sections = $('.anchor-section');
        var tabs = $('.vertical-tabs li');

        $('.vertical-tabs a').on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();

                var hash = this.hash;

                tabs.removeClass('is-active');
                $(this).parent('li').addClass('is-active');

                var targetPosition = $(hash).offset().top;

                $('html, body').animate({
                    scrollTop: targetPosition - 10
                }, 800);
            }
        });

        $(window).on('scroll', function() {
            var currentScroll = $(window).scrollTop();

            sections.each(function() {
                var sectionTop = $(this).offset().top - 150;
                var sectionBottom = sectionTop + $(this).outerHeight();
                var sectionId = $(this).attr('id');

                if (currentScroll >= sectionTop && currentScroll < sectionBottom) {
                    tabs.removeClass('is-active');
                    $('.vertical-tabs a[href="#' + sectionId + '"]').parent('li').addClass('is-active');
                }
            });
        });
    });
</script>
@endpush
