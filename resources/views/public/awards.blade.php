@extends('public.layouts.app')

@section('title', 'الإنجازات والجوائز')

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

    .awards-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
                        <li><a href="{{ route('media.center') }}">المركز الإعلامي</a></li>
                        <li class="is-active"><a href="#" aria-current="page">الإنجازات و الجوائز</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الإنجازات و الجوائز</h1>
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
                                    <span>المحلية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_2">
                                    <span class="icon is-small"></span>
                                    <span>الدولية</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="column is-three-quarters">
                    <div data-aos="fade-right" data-aos-anchor="#example-anchor" data-aos-offset="500" data-aos-duration="1500" id="tab_1" class="anchor-section is-info-light">
                        <h2 class="title is-4 ">المسابقات المحلية</h2>
                        <div class="box table-container">
                            <div class="table-container">
                                <table class="table is-fullwidth is-hoverable is-striped">
                                    <thead>
                                        <tr>
                                            <th class="has-text-right">المسابقة</th>
                                            <th class="has-text-right">الفرع</th>
                                            <th class="has-text-centered">المركز</th>
                                        </tr>
                                    </thead>
                                    <tbody id="localTable">
                                        @forelse($local as $item)
                                            <tr>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->branch }}</td>
                                                <td class="has-text-centered"><span class="tag is-gold is-warning">{{ $item->rank }}</span></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="has-text-centered">لا توجد مسابقات محلية حالياً</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div id="tab_2" class="anchor-section is-warning-light">
                        <h2 class="title is-4">المسابقات الدولية</h2>
                        <div class="box table-container">
                            <div class="table-container">
                                <table class="table is-fullwidth is-hoverable is-striped">
                                    <thead>
                                        <tr>
                                            <th class="has-text-right">المسابقة</th>
                                            <th class="has-text-right">الفرع</th>
                                            <th class="has-text-centered">المركز</th>
                                        </tr>
                                    </thead>
                                    <tbody id="intlTable">
                                        @forelse($international as $item)
                                            <tr>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->branch }}</td>
                                                <td class="has-text-centered"><span class="tag is-info is-light">{{ $item->rank }}</span></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="has-text-centered">لا توجد مسابقات دولية حالياً</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            @if(isset($awards) && count($awards))
                <div class="columns">
                    <div class="column">
                        <h2 class="title is-4 section-title">صور الجوائز و الإنجازات</h2>
                        <div class="grid">
                            @foreach($awards as $award)
                                @if(!empty($award->image))
                                    <div class="card" style="padding: 0;">
                                        <img class="awards-image" src="{{ asset($award->image) }}" alt="{{ $award->title ?? 'جائزة' }}">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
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
