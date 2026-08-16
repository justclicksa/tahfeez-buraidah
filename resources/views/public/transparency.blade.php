@extends('public.layouts.app')

@section('title', 'الحوكمة والشفافية')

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

    .doc-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--white);
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }

    .doc-item:hover {
        transform: translateY(-3px);
    }

    .doc-item .doc-title {
        color: var(--primary);
        font-weight: bold;
        font-size: 14px;
    }

    .doc-item .doc-year {
        color: var(--secondary);
        font-size: 0.85rem;
        font-weight: bold;
    }

    .empty-section {
        color: #888;
        font-size: 14px;
        padding: 20px 0;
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
            <h1 style="margin-top: 1rem;" class="title is-3">الحوكمة و الشفافية</h1>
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
                                    <span>اللوائح و السياسات</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_2">
                                    <span class="icon is-small"></span>
                                    <span>القوائم المالية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_3">
                                    <span class="icon is-small"></span>
                                    <span>الجمعية العمومية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_4">
                                    <span class="icon is-small"></span>
                                    <span>اللجان المعتمدة</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_5">
                                    <span class="icon is-small"></span>
                                    <span>الخطط التشغيلية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_6">
                                    <span class="icon is-small"></span>
                                    <span>الخطط الاستراتيجية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_7">
                                    <span class="icon is-small"></span>
                                    <span>قياسات الرضا</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="column is-three-quarters">
                    <div data-aos="fade-right" data-aos-anchor="#example-anchor" data-aos-offset="500" data-aos-duration="1500" id="tab_1" class="anchor-section is-info-light">
                        <h2 class="title is-4">اللوائح و السياسات</h2>
                        @php $regulations = $documents['regulations'] ?? collect(); @endphp
                        @if($regulations->count())
                            @foreach($regulations as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_2" class="anchor-section is-warning-light">
                        <h2 class="title is-4">القوائم المالية</h2>
                        @php $financial = $documents['financial'] ?? collect(); @endphp
                        @if($financial->count())
                            @foreach($financial as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_3" class="anchor-section is-success-light">
                        <h2 class="title is-4">الجمعية العمومية</h2>
                        <div class="max-w-7xl mx-auto">
                            @if($assembly && count($assembly))
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 bg-white p-10 shadow-sm rounded-xl border border-gray-100">
                                    @foreach(array_chunk(is_array($assembly) ? $assembly : $assembly->all(), (int) ceil(count($assembly) / 4)) as $chunk)
                                        <div class="flex flex-col space-y-3">
                                            <div class="text-gray-700 leading-relaxed space-y-1">
                                                @foreach($chunk as $member)
                                                    <p>{{ is_object($member) ? $member->name : $member }}</p>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="empty-section">سيتم النشر قريباً</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div id="tab_4" class="anchor-section is-success-light">
                        <h2 class="title is-4">اللجان المعتمدة</h2>
                        @php $committees = $documents['committees'] ?? collect(); @endphp
                        @if($committees->count())
                            @foreach($committees as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_5" class="anchor-section is-success-light">
                        <h2 class="title is-4">الخطط التشغيلية</h2>
                        @php $plansOperational = $documents['plans_operational'] ?? collect(); @endphp
                        @if($plansOperational->count())
                            @foreach($plansOperational as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_6" class="anchor-section is-success-light">
                        <h2 class="title is-4">الخطط الاستراتيجية</h2>
                        @php $plansStrategic = $documents['plans_strategic'] ?? collect(); @endphp
                        @if($plansStrategic->count())
                            @foreach($plansStrategic as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>

                    <hr>

                    <div id="tab_7" class="anchor-section is-success-light">
                        <h2 class="title is-4">قياسات الرضا</h2>
                        @php $satisfaction = $documents['satisfaction'] ?? collect(); @endphp
                        @if($satisfaction->count())
                            @foreach($satisfaction as $doc)
                                @include('public.partials.doc-item', ['doc' => $doc])
                            @endforeach
                        @else
                            <p class="empty-section">سيتم النشر قريباً</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if (typeof AOS !== 'undefined') {
            AOS.init();
        }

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
