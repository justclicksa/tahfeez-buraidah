<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'المسح الأمني — تحفيظ بريدة')</title>
    <meta name="description" content="استمارة المعلومات الشخصية للمسح الأمني — الجمعية الخيرية لتحفيظ القرآن الكريم ببريدة.">

    {{-- ضبط الوضع قبل الطلاء لتفادي الوميض --}}
    <script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light');document.documentElement.setAttribute('data-theme',t);}catch(e){}</script>

    {{-- أصول الاستبيان المُجمّعة (منقولة من نظام tahfeedh-survey، بلا Vite) --}}
    <link rel="stylesheet" href="{{ asset('build/assets/app-p-nOpckK.css') }}">
    <script type="module" src="{{ asset('build/assets/app-foEOBOLa.js') }}?v=20260723-admin-once"></script>
    @stack('head')
</head>
<body>

<header class="app-header">
    <div class="inner">
        <div class="brand">
            <div class="logo">
                <img src="{{ asset('assets/logos/logo-mark-navy.svg') }}" alt="شعار تحفيظ بريدة">
            </div>
            <div class="titles">
                <h1>@yield('brand-title', 'المسح الأمني')</h1>
                <p>@yield('brand-sub', 'الجمعية الخيرية لتحفيظ القرآن الكريم ببريدة')</p>
            </div>
        </div>
        <div class="header-actions">
            @yield('header-actions')
            <button class="icon-btn" id="themeBtn" title="الوضع الليلي / النهاري" aria-label="تبديل الوضع">
                <svg id="themeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            </button>
        </div>
    </div>
</header>

@yield('content')

{{-- نافذة التأكيد (مشتركة) --}}
<div class="modal-back" id="confirmModal">
    <div class="modal" style="max-width:460px">
        <div class="modal-head"><h3 id="confirmTitle">تأكيد</h3></div>
        <div class="modal-body">
            <p id="confirmMsg" class="t-body" style="text-align:center;margin:6px 0">هل أنت متأكد؟</p>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" id="confirmNo" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg> لا</button>
            <button class="btn btn-primary" id="confirmYes" type="button"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12l5 5L20 7"/></svg> نعم</button>
        </div>
    </div>
</div>

{{-- تكبير الصور (مشترك) --}}
<div class="img-lightbox" id="imgLightbox"><img id="imgLightboxImg" alt="صورة مكبّرة"></div>

{{-- حاوية طباعة الأدمن + التنبيهات --}}
<div id="adminPrintHost"></div>
<div id="toasts"></div>

@stack('scripts')
</body>
</html>
