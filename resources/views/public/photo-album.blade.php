@extends('public.layouts.app')

@section('title', $album->title . ' — مركز الصور')

@push('styles')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($album->description ?: $album->title, 160) }}">
    @if (! $album->is_active)
        {{-- موضوع غير مُدرج: يُفتح بالرابط فقط ولا يُفهرس في محركات البحث --}}
        <meta name="robots" content="noindex, nofollow">
    @endif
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
                        <li><a href="{{ route('photos') }}">مركز الصور</a></li>
                        <li class="is-active"><span aria-current="page">{{ $album->title }}</span></li>
                    </ul>
                </nav>
            </div>
            <h1 style="margin-top: 1rem;" class="title is-3">{{ $album->title }}</h1>
        </div>
    </div>

    <section class="section">
        <div class="container">

            @if ($album->description || $album->event_date || $album->category)
                <div class="album-head">
                    <div>
                        @if ($album->description)
                            <p class="album-head-desc">{{ $album->description }}</p>
                        @endif
                        <div class="album-meta">
                            @if ($album->category)<span class="album-tag">{{ $album->category }}</span>@endif
                            @if ($album->event_date)
                                <span class="album-date">
                                    <i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $album->event_date->format('Y-m-d') }}
                                </span>
                            @endif
                            @if (count($images))
                                <span class="album-date"><i class="fa-regular fa-image" aria-hidden="true"></i> {{ count($images) }} صورة</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if (count($images))
                {{-- شبكة الصور: تُفتح داخل الموقع في عارض منبثق --}}
                <div class="photo-grid" id="photoGrid">
                    @foreach ($images as $i => $img)
                        <button type="button" class="photo-cell" data-index="{{ $i }}"
                                aria-label="عرض الصورة {{ $i + 1 }} من {{ count($images) }}">
                            <img src="{{ $img['thumb'] }}" alt="{{ $img['caption'] ?: 'صورة ' . ($i + 1) }}"
                                 loading="lazy" referrerpolicy="no-referrer">
                            <span class="photo-cell-zoom"><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i></span>
                        </button>
                    @endforeach
                </div>

                {{-- العارض المنبثق داخل الموقع --}}
                <div class="photo-viewer" id="photoViewer" role="dialog" aria-modal="true" aria-label="عارض الصور" hidden>
                    <button type="button" class="pv-close" id="pvClose" aria-label="إغلاق">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="pv-nav pv-prev" id="pvPrev" aria-label="السابق">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="pv-nav pv-next" id="pvNext" aria-label="التالي">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>

                    <figure class="pv-stage">
                        <div class="pv-spinner" id="pvSpinner" aria-hidden="true"></div>
                        <img id="pvImage" src="" alt="" referrerpolicy="no-referrer">
                        <figcaption class="pv-caption">
                            <span id="pvCaption"></span>
                            <span class="pv-counter" id="pvCounter"></span>
                        </figcaption>
                    </figure>
                </div>

            @elseif ($fallbackEmbed)
                {{-- بديل: مجلد Drive معروض داخل إطار — يظهر فقط إذا لم يُضبط مفتاح Google Drive API --}}
                <div class="album-notice">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    يُعرض المجلد بالوضع المبسّط. لتفعيل العرض الكامل داخل الموقع، أضف مفتاح Google Drive API من إعدادات الموقع.
                </div>
                <div class="drive-embed">
                    <iframe src="{{ $fallbackEmbed }}" title="{{ $album->title }}" loading="lazy"></iframe>
                </div>

            @else
                <div class="albums-empty">
                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                    <p class="albums-empty-title">لا توجد صور في هذا الموضوع بعد</p>
                    <a href="{{ route('photos') }}" class="details-button">العودة لمركز الصور</a>
                </div>
            @endif

        </div>
    </section>
@endsection

@if (count($images))
@push('scripts')
<script>
    (function () {
        var images = @json($images, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        var viewer = document.getElementById('photoViewer');
        var imgEl = document.getElementById('pvImage');
        var capEl = document.getElementById('pvCaption');
        var cntEl = document.getElementById('pvCounter');
        var spinner = document.getElementById('pvSpinner');
        var current = 0;
        var lastFocus = null;

        function show(i) {
            current = (i + images.length) % images.length;
            var item = images[current];
            spinner.style.display = 'block';
            imgEl.style.visibility = 'hidden';
            imgEl.src = item.full;
            imgEl.alt = item.caption || ('صورة ' + (current + 1));
            capEl.textContent = item.caption || '';
            cntEl.textContent = (current + 1) + ' / ' + images.length;
        }

        imgEl.addEventListener('load', function () {
            spinner.style.display = 'none';
            imgEl.style.visibility = 'visible';
        });
        imgEl.addEventListener('error', function () {
            spinner.style.display = 'none';
            imgEl.style.visibility = 'visible';
        });

        function open(i) {
            lastFocus = document.activeElement;
            show(i);
            viewer.hidden = false;
            document.body.style.overflow = 'hidden';
            document.getElementById('pvClose').focus();
        }

        function close() {
            viewer.hidden = true;
            imgEl.src = '';
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        }

        document.getElementById('photoGrid').addEventListener('click', function (e) {
            var cell = e.target.closest('.photo-cell');
            if (cell) open(parseInt(cell.dataset.index, 10));
        });

        document.getElementById('pvClose').addEventListener('click', close);
        document.getElementById('pvPrev').addEventListener('click', function () { show(current - 1); });
        document.getElementById('pvNext').addEventListener('click', function () { show(current + 1); });

        // النقر على الخلفية يغلق العارض
        viewer.addEventListener('click', function (e) {
            if (e.target === viewer) close();
        });

        // لوحة المفاتيح (الاتجاهات معكوسة لأن الواجهة عربية RTL)
        document.addEventListener('keydown', function (e) {
            if (viewer.hidden) return;
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowLeft') show(current + 1);
            else if (e.key === 'ArrowRight') show(current - 1);
        });

        // السحب بالإصبع على الجوال
        var startX = null;
        viewer.addEventListener('touchstart', function (e) { startX = e.changedTouches[0].clientX; }, { passive: true });
        viewer.addEventListener('touchend', function (e) {
            if (startX === null) return;
            var delta = e.changedTouches[0].clientX - startX;
            if (Math.abs(delta) > 50) show(current + (delta > 0 ? -1 : 1));
            startX = null;
        }, { passive: true });
    })();
</script>
@endpush
@endif
