<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') — تحفيظ بريدة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}">
</head>
<body>
<div class="admin-wrap">
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    @include('admin.partials.sidebar')

    <div class="main">
        <div class="topbar">
            <button class="burger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <h1>@yield('title', 'لوحة التحكم')</h1>
            <div class="spacer"></div>
            <div class="user-menu">
                <span class="uname"><i class="fa-regular fa-user"></i> {{ auth()->user()->name }}</span>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-light btn-sm"><i class="fa-solid fa-globe"></i> الموقع</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm"><i class="fa-solid fa-right-from-bracket"></i> خروج</button>
                </form>
            </div>
        </div>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i> يرجى تصحيح الأخطاء التالية:
                    <ul style="margin:6px 0 0; padding-inline-start:18px;">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="{{ asset('assets/admin/admin.js') }}"></script>
@yield('scripts')
</body>
</html>
