@extends('public.layouts.app')

@section('title', $video->title . ' — الإنتاج المرئي')

@push('styles')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($video->description ?: $video->title, 160) }}">
    @if (! $video->is_active)
        {{-- فيديو غير مُدرج: يُفتح بالرابط فقط ولا يُفهرس في محركات البحث --}}
        <meta name="robots" content="noindex, nofollow">
    @endif
    <style>
        .video-stage { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; background: #000; border-radius: 12px; }
        .video-stage iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
        .video-head { margin-top: 18px; }
        .video-head h2 { font-size: 1.3rem; font-weight: 800; color: #333; margin-bottom: 6px; }
        .video-cat { font-size: 0.78rem; color: var(--primary); background-color: #eef4f8;
                     background-color: color-mix(in srgb, var(--primary) 10%, transparent);
                     padding: 3px 10px; border-radius: 20px; }
        .video-desc { font-size: 0.95rem; color: #4a5560; line-height: 1.9; white-space: pre-line; margin-top: 12px; }
        .unlisted-note { background: #fff8e6; color: #8a6100; border-radius: 8px; padding: 10px 14px;
                         font-size: 0.85rem; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; margin-top: 14px; }
        .related-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,.05); color: inherit; display: block; }
        .related-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,.1); color: inherit; }
        .related-card img { width: 100%; aspect-ratio: 16/9; object-fit: cover; display: block; }
        .related-card span { display: block; padding: 10px 12px; font-size: 0.88rem; font-weight: 600; }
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
                        <li><a href="{{ route('videos') }}">الإنتاج المرئي</a></li>
                        <li class="is-active"><span aria-current="page">{{ $video->title }}</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">الإنتاج المرئي</h1>
        </div>
    </div>

    <section class="section">
        <div class="container" style="max-width: 900px;">

            @if (! $video->is_active)
                <div class="unlisted-note">
                    <i class="fa-solid fa-link" aria-hidden="true"></i>
                    هذا المقطع غير مُدرج في مكتبة الفيديو — يُشاهَد عبر الرابط المباشر فقط.
                </div>
            @endif

            @if ($video->embed_url)
                <div class="video-stage">
                    <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"></iframe>
                </div>
            @else
                <div class="notification is-warning">رابط الفيديو غير صالح.</div>
            @endif

            <div class="video-head">
                <h2>{{ $video->title }}</h2>
                @if ($video->category)
                    <span class="video-cat">{{ $video->category }}</span>
                @endif
                @if ($video->description)
                    <p class="video-desc">{{ $video->description }}</p>
                @endif
            </div>

            @if ($related->count())
                <div style="margin-top: 36px;">
                    <h2 class="section-title" style="text-align: right; margin-bottom: 0;">مقاطع أخرى</h2>
                    <div class="related-grid">
                        @foreach ($related as $r)
                            <a href="{{ route('videos.show', $r->id) }}" class="related-card">
                                <img src="{{ $r->auto_thumbnail }}" alt="{{ $r->title }}" loading="lazy">
                                <span>{{ $r->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>
@endsection
