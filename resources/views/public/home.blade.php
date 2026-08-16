@extends('public.layouts.app')

@section('title', 'الرئيسية')

@section('content')

        @if(!empty($programBadge))
            <a class="program-badge-float" href="{{ $programBadge->link ?: '#' }}"
               @if($programBadge->link) target="_blank" @endif
               title="{{ $programBadge->title }}">
                <img src="{{ asset($programBadge->image) }}" alt="{{ $programBadge->title }}">
            </a>
        @endif

        <div class="columns" style="margin-bottom:0;">
            <div id="main-carousel" class="owl-carousel">

                @foreach($sliders as $slider)
                <div class="main-carousel-item">
                    @if($slider->video)
                    <video class="main-carousel-media" src="{{ asset($slider->video) }}" autoplay muted loop playsinline
                           @if($slider->image) poster="{{ asset($slider->image) }}" @endif></video>
                    @elseif($slider->image)
                    <img class="main-carousel-media" src="{{ asset($slider->image) }}" alt="{{ $slider->title }}">
                    @endif
                    <div class="main-carousel-text-overlay">
                        @if($slider->title)
                        <h2>{{ $slider->title }}</h2>
                        @endif
                        @if($slider->subtitle)
                        <p>{{ $slider->subtitle }}</p>
                        @endif
                        @if($slider->button_text && $slider->button_url)
                        <a href="{{ $slider->button_url }}" class="button is-info">{{ $slider->button_text }}</a>
                        @endif
                    </div>
                </div>
                @endforeach

            </div>
        </div>

        <div class="brand-divider"></div>

        <section class="saudi-real-estate-metrics">
            <h2 data-aos="fade-up" data-aos-duration="2000" class="section-title">
                {{ setting('home_stats_title') }}
            </h2>

            <ul data-aos="fade-up" data-aos-duration="2000" class="metrics-list">
                @foreach($statistics as $statistic)
                <li class="metric-item">
                    <div class="metric-icon-box">
                        @if($statistic->icon)
                        <img src="{{ asset($statistic->icon) }}" alt="{{ $statistic->label }}">
                        @endif
                    </div>
                    <div class="metric-value" data-count>{{ $statistic->value }}</div>
                    <div class="metric-label">{{ $statistic->label }}</div>
                </li>
                @endforeach
            </ul>

        </section>


        <div class="p-6 prize-sec columns is-flex-direction-column">
            <h2 class="section-title">
                {{ setting('home_news_title') }}
            </h2>

            <div id="news-carousel" class="owl-carousel owl-theme">
                @foreach($news as $n)
                <div class="item">
                    <a href="{{ route('news.show', $n->slug) }}">
                        @if($n->image)
                        <img src="{{ asset($n->image) }}" alt="{{ $n->title }}">
                        @else
                        <div class="news-img-placeholder"><i class="fa-regular fa-newspaper"></i></div>
                        @endif
                        <div class="text-overlay">
                            <h2>{{ $n->title }}</h2>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

        </div>

        <section class="p-6 columns is-flex-direction-column prize-sec bg-pantone-light">
            <h2 class="column section-title">
                {{ setting('home_awards_title') }}
            </h2>

            <ul class="prize-list column">
                @foreach($awards as $award)
                <li class="prize-item">
                    <div class="prize-box">
                        @if($award->image)
                        <img src="{{ asset($award->image) }}" alt="">
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>

        </section>

        <div class="p-6 columns is-flex-direction-column prize-sec">
            <h2 class="section-title">
                {{ setting('home_partners_title') }}
            </h2>

            <div id="partners-carousel" class="owl-carousel owl-theme">
                @foreach($partners as $partner)
                <div class="item">
                    @if($partner->logo)
                    <img src="{{ asset($partner->logo) }}" alt="">
                    @endif
                </div>
                @endforeach
            </div>

        </div>

@endsection

