<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0e332b">
    <title>@yield('title') — {{ config('app.name') }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon/apple-touch-icon.png') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/kfs-royal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kfs-login.css') }}?v={{ filemtime(public_path('css/kfs-login.css')) }}">
</head>
<body class="kfs kl-body">
    @include('partials.gov-idbar')

    <div class="kl @yield('kl_modifier')">
        {{-- ===== اللوحة التعريفية ===== --}}
        <aside class="kl-hero" aria-label="عن البوابة">
            <div class="kl-hero__pattern" aria-hidden="true"></div>
            <div class="kl-hero__glow" aria-hidden="true"></div>

            <div class="kl-hero__top">
                <a href="{{ url('/') }}" class="kl-hero__brand">
                    <img src="{{ asset('brand/kfs-governorate.png') }}" alt="شعار محافظة كفر الشيخ" width="56" height="56">
                    <span>
                        <strong>{{ config('app.name', 'ديواني') }}</strong>
                        <small>محافظة كفر الشيخ · المنظومة الإدارية الموحدة</small>
                    </span>
                </a>
            </div>

            <div class="kl-hero__body">
                <span class="kl-hero__eyebrow"><i></i> @yield('hero_eyebrow')</span>
                <h2>@yield('hero_title')</h2>
                <p>@yield('hero_lead')</p>

                @yield('hero_extra')
            </div>

            <div class="kl-hero__foot">
                <span><x-kfs.icon name="shield" :size="16" /> اتصال آمن ومشفّر</span>
                <span>© {{ date('Y') }} محافظة كفر الشيخ</span>
            </div>
        </aside>

        {{-- ===== النموذج ===== --}}
        <main class="kl-main">
            <div class="kl-main__bar">
                <a href="{{ url('/') }}" class="kl-back">
                    <x-kfs.icon name="arrow-right" :size="16" />
                    الصفحة الرئيسية
                </a>
                @yield('bar_link')
            </div>

            <div class="kl-card">
                <div class="kl-card__seal" aria-hidden="true">
                    <img src="{{ asset('brand/kfs-governorate.png') }}" alt="" width="64" height="64">
                </div>

                <header class="kl-card__head">
                    <h1>@yield('card_title')</h1>
                    <p>@yield('card_lead')</p>
                </header>

                @if (session('status'))
                    <div class="kl-alert kl-alert--success" role="status">
                        <x-kfs.icon name="check-circle" :size="20" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="kl-alert kl-alert--error" role="alert">
                        <x-kfs.icon name="warning" :size="20" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="kl-alert kl-alert--error" role="alert">
                        <x-kfs.icon name="warning" :size="20" />
                        <div>
                            @foreach ($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>

            @yield('after_card')
        </main>
    </div>

    <script>
        (function () {
            // إظهار/إخفاء كلمات المرور
            document.querySelectorAll('[data-kl-toggle]').forEach(function (btn) {
                var input = document.getElementById(btn.getAttribute('data-kl-toggle'));
                btn.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    btn.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
                    input.focus();
                });
            });

            // تنبيه Caps Lock
            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                var caps = document.querySelector('[data-kl-caps="' + input.id + '"]');
                if (!caps) return;
                function check(e) { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); }
                input.addEventListener('keyup', check);
                input.addEventListener('keydown', check);
                input.addEventListener('blur', function () { caps.hidden = true; });
            });

            // حالة التحميل عند الإرسال
            document.querySelectorAll('form[data-kl-form]').forEach(function (form) {
                var btn = form.querySelector('.kl-submit');
                form.addEventListener('submit', function () {
                    btn.classList.add('is-loading');
                    btn.disabled = true;
                });
                window.addEventListener('pageshow', function () {
                    btn.classList.remove('is-loading');
                    btn.disabled = false;
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
