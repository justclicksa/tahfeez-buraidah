@extends('public.layouts.app')

@section('title', 'من نحن')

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

    /* بطاقات الأعضاء (مجلس الإدارة / فريق العمل) */
    .members-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 20px;
        margin-top: 10px;
    }

    .member-card {
        background: var(--white);
        border-radius: 12px;
        padding: 18px 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .member-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0,0,0,0.12);
    }

    .member-photo {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 12px;
        display: block;
        border: 3px solid var(--primary-light, #9DDAE5);
        background: #f4f6f8;
    }

    .member-photo--placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        color: #fff;
        background: linear-gradient(135deg, var(--primary, #007497), #005f7a);
        border-color: transparent;
    }

    .member-name {
        color: #072C49;
        font-size: 14px;
        font-weight: bold;
        line-height: 1.5;
    }

    .member-position {
        color: var(--secondary, #6b7c8e);
        font-size: 12px;
        margin-top: 4px;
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
            <h1 style="margin-top: 1rem;" class="title is-3">من نحن</h1>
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
                                    <span>المرتكزات الاستراتيجية</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_2">
                                    <span class="icon is-small"></span>
                                    <span>المؤسسين</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_3">
                                    <span class="icon is-small"></span>
                                    <span>أعضاء مجلس الإدارة</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_4">
                                    <span class="icon is-small"></span>
                                    <span>فريق العمل</span>
                                </a>
                            </li>
                            <li>
                                <a style="color: black !important;" href="#tab_5">
                                    <span class="icon is-small"></span>
                                    <span>أبرز البرامج و المشاريع</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="column is-three-quarters">
                    <div data-aos="fade-right" data-aos-anchor="#example-anchor" data-aos-offset="500" data-aos-duration="1500" id="tab_1" class="anchor-section is-info-light">
                        <h2 class="title is-4">عن تحفيظ بريدة</h2>
                        @if(isset($blocks['about_intro']) && $blocks['about_intro']->body)
                        <p style="font-size: 16px; margin-bottom: 15px;">
                            {{ $blocks['about_intro']->body }}
                        </p>
                        @endif

                        <ul style="list-style-type: none; padding: 0; margin-bottom: 20px;">
                            @if(isset($blocks['vision']))
                            <li style="margin-bottom: 10px; padding-left: 20px; position: relative;">
                                <strong style="color: #072C49;">{{ $blocks['vision']->title }} :</strong>
                                <p class="mt-2">{{ $blocks['vision']->body }}</p>
                            </li>
                            @endif
                            @if(isset($blocks['mission']))
                            <li style="margin-bottom: 10px; padding-left: 20px; position: relative;">
                                <strong style="color: #072C49;">{{ $blocks['mission']->title }} :</strong>
                                <p class="mt-2">{{ $blocks['mission']->body }}</p>
                            </li>
                            @endif
                            @if(isset($blocks['values']))
                            <li style="margin-bottom: 10px; padding-left: 20px; position: relative;">
                                <strong style="color: #072C49;">{{ $blocks['values']->title }} :</strong>
                                <p class="mt-2">{{ $blocks['values']->body }}</p>
                            </li>
                            @endif
                            @if(isset($blocks['strategy_map']))
                            <li style="margin-bottom: 10px; padding-left: 20px; position: relative;">
                                <strong class="mt-2" style="color: #072C49;">{{ $blocks['strategy_map']->title }} :</strong>
                                <p class="mt-2">{{ $blocks['strategy_map']->body }}</p>

                                @if(isset($strategyAxes) && count($strategyAxes))
                                <ul class="mt-3" style="list-style-type: disc; margin-right: 20px; font-size: 14px;">
                                    @foreach($strategyAxes as $axis)
                                    <li class="@if(!$loop->first) mt-3 @endif">
                                        <strong style="color: #072C49;">{{ $axis->title }}</strong>
                                        <p class="mt-1">{{ $axis->body }}</p>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </li>
                            @endif
                        </ul>
                    </div>

                    <hr>

                    <div id="tab_2" class="anchor-section is-warning-light">
                        <h2 class="title is-4">المؤسسين</h2>
                        <ul style="list-style-type: disc; margin-right: 20px; font-size: 14px;">
                            @foreach($founders as $founder)
                            <li class="@if(!$loop->first) mt-3 @endif">
                                <strong style="color: #072C49;">{{ $founder->name }}@if($founder->is_deceased) رحمه الله @endif</strong>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <hr>

                    <div id="tab_3" class="anchor-section is-success-light">
                        <h2 class="title is-4">أعضاء مجلس الإدارة</h2>
                        <div class="members-grid">
                            @foreach($board as $member)
                            <div class="member-card">
                                @if($member->photo)
                                    <img class="member-photo" src="{{ asset($member->photo) }}" alt="{{ $member->name }}">
                                @else
                                    <div class="member-photo member-photo--placeholder">{{ mb_substr($member->name, 0, 1) }}</div>
                                @endif
                                <div class="member-name">{{ $member->name }}</div>
                                @if($member->position)
                                <div class="member-position">{{ $member->position }}</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <hr>

                    <div id="tab_4" class="anchor-section is-success-light">
                        <h2 class="title is-4">فريق العمل</h2>
                        <div class="members-grid">
                            @foreach($team as $member)
                            <div class="member-card">
                                @if($member->photo)
                                    <img class="member-photo" src="{{ asset($member->photo) }}" alt="{{ $member->name }}">
                                @else
                                    <div class="member-photo member-photo--placeholder">{{ mb_substr($member->name, 0, 1) }}</div>
                                @endif
                                <div class="member-name">{{ $member->name }}</div>
                                @if($member->position)
                                <div class="member-position">{{ $member->position }}</div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <hr>

                    <div id="tab_5" class="anchor-section is-success-light">
                        <h2 class="title is-4">أبرز البرامج و المشاريع</h2>
                        <div class="grid">
                            @foreach($programs as $program)
                            <div class="card">
                                <h3>{{ $program->name }}</h3>
                                @if($program->description)
                                <p>{{ $program->description }}</p>
                                @endif
                                @if(!empty($program->stats) && count($program->stats))
                                <div class="stats">
                                    @foreach($program->stats as $stat)
                                    <span class="stat-item">{{ $stat['value'] }} {{ $stat['label'] }}</span>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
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
