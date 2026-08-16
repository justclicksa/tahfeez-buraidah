@extends('public.layouts.app')

@section('title', 'الأخبار')

@section('content')

    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('media.center') }}">المركز الإعلامي</a></li>
                        <li class="is-active"><a href="#" aria-current="page">الأخبار</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الأخبار</h1>
        </div>
    </div>

    <div style="padding: 48px;" class="columns is-multiline">
        @foreach($news as $item)
        <div class="column is-4-desktop">
            <div class="service-card">
                <div class="card-header">
                    <figure class="image">
                        @if($item->image)
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" />
                        @else
                        <div class="news-img-placeholder"><i class="fa-regular fa-newspaper"></i></div>
                        @endif
                    </figure>
                </div>

                <h3 class="card-title">{{ $item->title }}</h3>

                <p class="card-description">
                    {{ $item->excerpt }}
                </p>

                @if($item->published_at)
                <div class="tag gray news-card-tag">
                    <i class="fa-regular fa-calendar ml-1"></i>
                    <span style="font-size: 12px; line-height: 14.4px;">{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d F Y') }}</span>
                </div>
                @endif

                <button onclick="window.location.href='{{ route('news.show', $item->slug) }}'" class="details-button">اقرأ المزيد</button>
            </div>
        </div>
        @endforeach
    </div>

    <div style="padding: 0 48px 48px 48px;" class="columns">
        <div class="column">
            {{ $news->links() }}
        </div>
    </div>

@endsection
