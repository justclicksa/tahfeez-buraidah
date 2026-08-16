@extends('public.layouts.app')

@section('title', 'تفاصيل الخبر')

@push('styles')
    @if (! $item->is_published)
        {{-- خبر غير مُدرج: يُفتح بالرابط فقط ولا يُفهرس في محركات البحث --}}
        <meta name="robots" content="noindex, nofollow">
    @endif
@endpush

@section('content')

    @if (! $item->is_published)
        <div class="notification is-warning" style="margin: 0 48px;">
            <i class="fa-solid fa-link" aria-hidden="true"></i>
            هذا الخبر غير مُدرج في قائمة الأخبار — يُطالَع عبر الرابط المباشر فقط.
        </div>
    @endif

    <div class="columns title-section-container">
        <div class="column is-flex is-flex-direction-column is-justify-content-center">
            <div class="breadcrumb-container">
                <nav class="breadcrumb" aria-label="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('media.center') }}">المركز الإعلامي</a></li>
                        <li><a href="{{ route('news.index') }}">الأخبار</a></li>
                        <li class="is-active"><a href="#" aria-current="page">{{ $item->title }}</a></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">{{ $item->title }}</h1>
            <p class="subtitle is-6 has-text-grey">
                @if($item->published_at)
                    <span class="icon-text">
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <span>{{ $item->published_at->format('Y/m/d') }}</span>
                    </span>
                @endif
                <span class="icon-text" style="margin-right: 1rem;">
                    <span class="icon"><i class="fas fa-eye"></i></span>
                    <span>{{ $item->views }}</span>
                </span>
            </p>
        </div>
    </div>

    @if($item->image)
        <div style="height: 400px;" class="columns">
            <div class="column">
                <div class="is-flex is-justify-content-center">
                    <img style="height: 400px;" src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                </div>
            </div>
        </div>
    @endif

    <div style="padding-bottom: 48px;" class="columns">
        <div class="container">
            <div class="column">
                <div class="content mt-2">
                    <div class="content">
                        @if($item->excerpt)
                            <p style="text-align: right; direction: rtl; unicode-bidi: embed; font-size: 16px; line-height: 19.2px; font-weight: bold;">
                                <span style="font-size: 16px; line-height: 19.2px;">{{ $item->excerpt }}</span>
                            </p>
                        @endif
                        <div style="text-align: right; direction: rtl; unicode-bidi: embed; font-size: 16px; line-height: 1.9;">
                            {!! $item->body !!}
                        </div>

                        @php
                            $shareUrl = route('news.show', $item->slug);
                            $shareText = $item->title;
                        @endphp
                        <div class="news-share">
                            <span class="news-share-label"><i class="fa-solid fa-share-nodes"></i> شارك الخبر</span>
                            <div class="news-share-btns">
                                <a class="share-btn share-wa" target="_blank" rel="noopener"
                                   href="https://wa.me/?text={{ urlencode($shareText . ' - ' . $shareUrl) }}" aria-label="واتساب" title="واتساب">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <a class="share-btn share-x" target="_blank" rel="noopener"
                                   href="https://twitter.com/intent/tweet?text={{ urlencode($shareText) }}&url={{ urlencode($shareUrl) }}" aria-label="إكس" title="إكس (تويتر)">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                                <a class="share-btn share-tg" target="_blank" rel="noopener"
                                   href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}" aria-label="تليجرام" title="تليجرام">
                                    <i class="fa-brands fa-telegram"></i>
                                </a>
                                <button type="button" class="share-btn share-copy" onclick="copyNewsLink(this)" data-url="{{ $shareUrl }}" aria-label="نسخ الرابط" title="نسخ الرابط">
                                    <i class="fa-solid fa-link"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($related && count($related))
        <div class="container" style="padding: 0 24px 56px;">
            <h2 class="more-news-title">المزيد من الأخبار</h2>
            <div class="more-news-grid">
                @foreach($related as $r)
                    <a href="{{ route('news.show', $r->slug) }}" class="more-news-card">
                        <div class="more-news-thumb">
                            @if($r->image)
                                <img src="{{ asset($r->image) }}" alt="{{ $r->title }}" loading="lazy">
                            @else
                                <div class="news-img-placeholder"><i class="fa-regular fa-newspaper"></i></div>
                            @endif
                        </div>
                        <div class="more-news-body">
                            @if($r->published_at)
                                <span class="more-news-date"><i class="fa-regular fa-calendar"></i> {{ $r->published_at->format('Y/m/d') }}</span>
                            @endif
                            <h3 class="more-news-heading">{{ $r->title }}</h3>
                            @if($r->excerpt)
                                <p class="more-news-excerpt">{{ \Illuminate\Support\Str::limit($r->excerpt, 90) }}</p>
                            @endif
                            <span class="more-news-link">اقرأ المزيد <i class="fa-solid fa-arrow-left"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

@endsection

@push('scripts')
<script>
    function copyNewsLink(btn) {
        var url = btn.getAttribute('data-url');
        var done = function () {
            var icon = btn.querySelector('i');
            var old = icon.className;
            icon.className = 'fa-solid fa-check';
            btn.classList.add('is-copied');
            setTimeout(function () { icon.className = old; btn.classList.remove('is-copied'); }, 1800);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(done).catch(function () { window.prompt('انسخ الرابط:', url); });
        } else {
            window.prompt('انسخ الرابط:', url);
        }
    }
</script>
@endpush
