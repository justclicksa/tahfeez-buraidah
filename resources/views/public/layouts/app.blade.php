<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- تثبيت المظهر النهاري: يمنع الوضع الليلي للجوال من قلب ألوان الموقع --}}
    <meta name="color-scheme" content="only light">
    <meta name="supported-color-schemes" content="light">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="{{ asset('Hover-master/css/hover-min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/OwlCarousel2-2.3.4/dist/assets/owl.theme.default.min.css') }}">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}?v=20260721d">
    <link rel="stylesheet" href="{{ asset('assets/css/all.css') }}?v=20260721d">
    <link rel="stylesheet" href="{{ asset('assets/css/services.css') }}?v=20260721d">
    <link rel="stylesheet" href="{{ asset('assets/css/media-center.css') }}?v=20260721d">
    @stack('styles')

    {{-- ===== مظهر الموقع القابل للتحكم (ألوان + خطوط + خلفية) من لوحة الإعدادات ===== --}}
    @php
        $__googleFonts = [];
        $__resolveFont = function ($v) use (&$__googleFonts) {
            $v = trim((string) $v);
            if ($v === '') { return '"SFProAR", Helvetica, sans-serif'; }
            if (\Illuminate\Support\Str::startsWith($v, 'google:')) {
                $name = substr($v, 7);
                $__googleFonts[$name] = true;
                return '"' . $name . '", sans-serif';
            }
            return $v;
        };
        $__fontBody = $__resolveFont(setting('font_body'));
        $__fontHeading = $__resolveFont(setting('font_heading'));
    @endphp
    @if (setting('favicon'))
        <link rel="icon" href="{{ asset(setting('favicon')) }}">
    @endif
    @foreach (array_keys($__googleFonts) as $__gf)
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ urlencode($__gf) }}:wght@400;500;700&display=swap">
    @endforeach
    <style>
        :root{
            --primary: {{ setting('color_primary') ?: '#007497' }};
            --secondary: {{ setting('color_secondary') ?: '#005f7a' }};
            --accent-cyan: {{ setting('color_accent') ?: '#9DDAE5' }};
            --cream: {{ setting('color_cream') ?: '#ECE6DD' }};
            --tan: {{ setting('color_tan') ?: '#e0b49c' }};
            --button-bg: {{ setting('color_button_bg') ?: '#007497' }};
            --button-text: {{ setting('color_button_text') ?: '#ffffff' }};
            --footer-bg: {{ setting('color_footer_bg') ?: '#9DDAE5' }};
            --font-body: {!! $__fontBody !!};
            --font-heading: {!! $__fontHeading !!};
            @if (setting('bg_page_color')) --bg-page: {{ setting('bg_page_color') }}; @endif
        }
        @if (setting('bg_page_image'))
        body { background-image: url('{{ asset(setting('bg_page_image')) }}'); background-size: cover; background-position: center; background-attachment: fixed; }
        @endif
    </style>
    <title>@yield('title', setting('site_name', 'تحفيظ بريدة'))</title>
</head>
<body>
    @include('public.partials.alert-bar')

    @include('public.partials.nav')

    @yield('content')

    @include('public.partials.footer')

    <a id="scrollToTopBtn" href="#" class="button is-info is-large is-rounded hvr-push">
        <span class="icon"><i class="fas fa-chevron-up"></i></span>
    </a>

    {{-- عارض المستندات (PDF / صور) داخل الموقع --}}
    <div id="docModal" class="doc-modal">
        <div class="doc-modal-box">
            <div class="doc-modal-head">
                <span id="docModalTitle" class="doc-modal-title"></span>
                <span class="doc-modal-actions">
                    <a id="docModalDownload" href="#" target="_blank" download class="button is-small is-light">
                        <span class="icon is-small"><i class="fas fa-download"></i></span>
                        <span>تنزيل</span>
                    </a>
                    <button type="button" class="button is-small" onclick="closeDoc()">
                        <span class="icon is-small"><i class="fas fa-xmark"></i></span>
                        <span>إغلاق</span>
                    </button>
                </span>
            </div>
            <div id="docModalBody" class="doc-modal-body"></div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('assets/OwlCarousel2-2.3.4/dist/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
        // عارض المستندات داخل الموقع (PDF عبر iframe، الصور مباشرة)
        function closeDoc() {
            document.getElementById('docModal').classList.remove('is-open');
            document.getElementById('docModalBody').innerHTML = '';
            document.body.style.overflow = '';
        }
        $(document).on('click', '.doc-view-btn', function () {
            var url = $(this).data('doc-url');
            var type = $(this).data('doc-type');
            var title = $(this).data('doc-title') || '';
            $('#docModalTitle').text(title);
            $('#docModalDownload').attr('href', url);
            var body = (type === 'pdf')
                ? '<iframe src="' + url + '"></iframe>'
                : '<img src="' + url + '" alt="">';
            $('#docModalBody').html(body);
            $('#docModal').addClass('is-open');
            document.body.style.overflow = 'hidden';
        });
        $(document).on('click', '#docModal', function (e) {
            if (e.target.id === 'docModal') closeDoc();
        });
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') closeDoc();
        });
    </script>
    @stack('scripts')
</body>
</html>
