<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — {{ setting('site_name', 'تحفيظ بريدة') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #007497 0%, #005f7a 55%, #0c3a49 100%);
            position: relative;
            overflow: hidden;
        }
        /* زخارف خلفية ناعمة */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }
        body::before { width: 460px; height: 460px; top: -160px; left: -120px; }
        body::after { width: 380px; height: 380px; bottom: -140px; right: -100px; background: rgba(157, 218, 229, 0.12); }

        .login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            padding: 40px 34px;
            text-align: center;
        }
        .login-logo {
            width: 96px;
            height: 96px;
            object-fit: contain;
            margin: 0 auto 14px;
            display: block;
        }
        .login-title { color: #0c3a49; font-size: 22px; font-weight: 800; }
        .login-sub { color: #6b7c8e; font-size: 13px; margin-top: 6px; margin-bottom: 26px; }

        .field { text-align: right; margin-bottom: 18px; }
        .field label { display: block; color: #1f2d3d; font-weight: 700; font-size: 14px; margin-bottom: 7px; }
        .input-wrap { position: relative; }
        .input-wrap i {
            position: absolute; top: 50%; right: 14px; transform: translateY(-50%);
            color: #9aa7b4; font-size: 15px;
        }
        .field input[type=email], .field input[type=password] {
            width: 100%;
            padding: 12px 42px 12px 14px;
            border: 1.5px solid #e3e8ee;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus {
            outline: none;
            border-color: #007497;
            box-shadow: 0 0 0 3px rgba(0, 116, 151, 0.12);
        }
        .row-between { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
        .remember { display: flex; align-items: center; gap: 8px; color: #6b7c8e; font-size: 13px; cursor: pointer; }
        .forgot { color: #007497; font-size: 13px; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #007497, #005f7a);
            color: #fff;
            font-family: inherit;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: transform .15s, box-shadow .2s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 116, 151, 0.35); }

        .alert-box {
            background: #fdecef; color: #c0344d; border: 1px solid #f5c2cd;
            border-radius: 10px; padding: 10px 14px; font-size: 13px; text-align: right;
            margin-bottom: 18px;
        }
        .alert-box ul { margin: 0; padding-inline-start: 18px; }
        .status-box {
            background: #e9f7ee; color: #1aa779; border: 1px solid #b9e6cd;
            border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 18px;
        }
        .login-foot { margin-top: 24px; color: #9aa7b4; font-size: 12px; }
        .login-foot a { color: #007497; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <img class="login-logo" src="{{ asset_url(setting('logo'), 'assets/img/logo.png') }}" alt="{{ setting('site_name', 'تحفيظ بريدة') }}">
        <h1 class="login-title">لوحة التحكم</h1>
        <p class="login-sub">{{ setting('site_name', 'تحفيظ بريدة') }}</p>

        @if (session('status'))
            <div class="status-box">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">البريد الإلكتروني</label>
                <div class="input-wrap">
                    <i class="fa-regular fa-envelope"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@tahfeez.sa" dir="ltr" style="text-align:left;">
                </div>
            </div>

            <div class="field">
                <label for="password">كلمة المرور</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-lock"></i>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                </div>
            </div>

            <div class="row-between">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    <span>تذكّرني</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="forgot" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> تسجيل الدخول
            </button>
        </form>

        <div class="login-foot">
            <a href="{{ url('/') }}"><i class="fa-solid fa-globe"></i> العودة إلى الموقع</a>
        </div>
    </div>
</body>
</html>
