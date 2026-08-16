@extends('public.layouts.app')

@section('title', 'مركز الصور')

@push('styles')
    <meta name="description" content="مركز الصور — الألبومات والمواضيع المصوّرة لجمعية تحفيظ القرآن الكريم بمحافظة بريدة.">
    <link rel="stylesheet" href="{{ asset('assets/css/photos.css') }}?v=20260804">
@endpush

@section('content')
    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('media.center') }}">المركز الإعلامي</a></li>
                        <li class="is-active"><span aria-current="page">مركز الصور</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">مركز الصور</h1>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="mb-6">
                <h2 class="section-title">المكتبة المصوّرة</h2>
            </div>

            @if ($albums->isEmpty())
                <div class="albums-empty">
                    <i class="fa-solid fa-images" aria-hidden="true"></i>
                    <p class="albums-empty-title">لا توجد مواضيع مصوّرة منشورة حالياً</p>
                    <a href="{{ route('media.center') }}" class="details-button">العودة للمركز الإعلامي</a>
                </div>
            @else
                <div class="columns is-multiline">
                    @foreach ($albums as $album)
                        <div class="column is-4-desktop is-6-tablet">
                            <a href="{{ route('photos.album', $album->id) }}" class="album-card">
                                <div class="album-thumbnail">
                                    @if ($album->cover_image)
                                        <img src="{{ asset($album->cover_image) }}" alt="{{ $album->title }}" loading="lazy">
                                    @else
                                        <div class="album-thumb-placeholder">
                                            <i class="fa-solid fa-images" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                    <span class="album-overlay">
                                        <span class="album-overlay-btn">
                                            <i class="fa-solid fa-expand" aria-hidden="true"></i> تصفّح الصور
                                        </span>
                                    </span>
                                </div>

                                <div class="album-body">
                                    <h3 class="album-title">{{ $album->title }}</h3>

                                    <div class="album-meta">
                                        @if ($album->category)
                                            <span class="album-tag">{{ $album->category }}</span>
                                        @endif
                                        @if ($album->event_date)
                                            <span class="album-date">
                                                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                                {{ $album->event_date->format('Y-m-d') }}
                                            </span>
                                        @endif
                                        @if ($album->source_type === 'upload' && $album->photos_count)
                                            <span class="album-date">
                                                <i class="fa-regular fa-image" aria-hidden="true"></i>
                                                {{ $album->photos_count }} صورة
                                            </span>
                                        @endif
                                    </div>

                                    @if ($album->description)
                                        <p class="album-description">{{ $album->description }}</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
