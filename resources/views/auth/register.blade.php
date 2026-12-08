@extends('layouts.auth-split')

@section('title', 'طلب حساب جديد')
@section('kl_modifier', 'kl--wide')

@section('hero_eyebrow', 'حساب جديد')
@section('hero_title')انضم إلى<br><em>المنظومة الإدارية الموحدة</em>@endsection
@section('hero_lead', 'أنشئ حسابك الوظيفي، وسيتولى مدير البوابة مراجعته وتحديد الأنظمة التي يمكنك الدخول إليها.')

@section('hero_extra')
    <ol class="kl-steps">
        <li>
            <span class="kl-steps__num">١</span>
            <span><strong>أرسل طلبك</strong><small>بياناتك الوظيفية وكلمة مرور آمنة</small></span>
        </li>
        <li>
            <span class="kl-steps__num">٢</span>
            <span><strong>مراجعة الإدارة</strong><small>يتحقق مدير البوابة من بياناتك</small></span>
        </li>
        <li>
            <span class="kl-steps__num">٣</span>
            <span><strong>التفعيل والصلاحيات</strong><small>تُحدَّد الأنظمة المتاحة لحسابك وتبدأ العمل</small></span>
        </li>
    </ol>
@endsection

@section('bar_link')
    <a href="{{ route('login') }}" class="kl-back">
        لديّ حساب بالفعل
        <x-kfs.icon name="arrow-left" :size="16" />
    </a>
@endsection

@section('card_title', 'طلب حساب جديد')
@section('card_lead', 'أدخل بياناتك الوظيفية بدقة لتسريع المراجعة')

@section('content')
    <form method="POST" action="{{ route('register.store') }}" class="kl-form" data-kl-form novalidate>
        @csrf

        <div class="kl-section-label"><x-kfs.icon name="user" :size="16" /> البيانات الشخصية</div>

        <div class="kl-field">
            <label for="name">الاسم الكامل <span class="kl-req">*</span></label>
            <div class="kl-input @error('name') is-invalid @enderror">
                <span class="kl-input__icon"><x-kfs.icon name="user" :size="19" /></span>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       placeholder="الاسم كما هو في السجلات الرسمية" autocomplete="name" autofocus required>
            </div>
            @error('name') <span class="kl-field__error">{{ $message }}</span> @enderror
        </div>

        <div class="kl-field">
            <label for="email">البريد الإلكتروني <span class="kl-req">*</span></label>
            <div class="kl-input @error('email') is-invalid @enderror">
                <span class="kl-input__icon"><x-kfs.icon name="mail" :size="19" /></span>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       placeholder="name@kfs.gov.eg" autocomplete="email" dir="ltr" required>
            </div>
            @error('email') <span class="kl-field__error">{{ $message }}</span> @enderror
        </div>

        <div class="kl-grid-2">
            <div class="kl-field">
                <label for="job_title">المسمى الوظيفي</label>
                <div class="kl-input @error('job_title') is-invalid @enderror">
                    <span class="kl-input__icon"><x-kfs.icon name="building" :size="19" /></span>
                    <input id="job_title" name="job_title" type="text" value="{{ old('job_title') }}"
                           placeholder="مثال: أخصائي أرشيف" autocomplete="organization-title">
                </div>
                @error('job_title') <span class="kl-field__error">{{ $message }}</span> @enderror
            </div>

            <div class="kl-field">
                <label for="phone_number">رقم الهاتف</label>
                <div class="kl-input @error('phone_number') is-invalid @enderror">
                    <span class="kl-input__icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6.75" y="2.25" width="10.5" height="19.5" rx="2"/><path d="M10.5 18.75h3"/></svg></span>
                    <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}"
                           placeholder="01xxxxxxxxx" autocomplete="tel" inputmode="tel" dir="ltr">
                </div>
                @error('phone_number') <span class="kl-field__error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="kl-section-label"><x-kfs.icon name="lock" :size="16" /> أمان الحساب</div>

        <div class="kl-field">
            <label for="password">كلمة المرور <span class="kl-req">*</span></label>
            <div class="kl-input @error('password') is-invalid @enderror">
                <span class="kl-input__icon"><x-kfs.icon name="lock" :size="19" /></span>
                <input id="password" name="password" type="password"
                       placeholder="٨ أحرف على الأقل" autocomplete="new-password" required>
                @include('auth.partials.password-toggle', ['for' => 'password'])
            </div>
            <div class="kl-strength" id="kl-strength" data-level="0" aria-live="polite">
                <span class="kl-strength__bars"><i></i><i></i><i></i><i></i></span>
                <span class="kl-strength__text">قوة كلمة المرور</span>
            </div>
            <span class="kl-caps" data-kl-caps="password" hidden><x-kfs.icon name="warning" :size="14" /> زر Caps Lock مفعّل</span>
            @error('password') <span class="kl-field__error">{{ $message }}</span> @enderror
        </div>

        <div class="kl-field">
            <label for="password_confirmation">تأكيد كلمة المرور <span class="kl-req">*</span></label>
            <div class="kl-input" id="kl-confirm-wrap">
                <span class="kl-input__icon"><x-kfs.icon name="check-circle" :size="19" /></span>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       placeholder="أعد إدخال كلمة المرور" autocomplete="new-password" required>
                @include('auth.partials.password-toggle', ['for' => 'password_confirmation'])
            </div>
            <span class="kl-match" id="kl-match" hidden></span>
        </div>

        <button type="submit" class="kl-submit">
            <span class="kl-submit__label">إرسال طلب الحساب</span>
            <span class="kl-submit__spinner" aria-hidden="true"></span>
            <span class="kl-submit__arrow"><x-kfs.icon name="arrow-left" :size="18" /></span>
        </button>
    </form>

    <div class="kl-divider"><span>لديك حساب بالفعل؟</span></div>

    <a href="{{ route('login') }}" class="kl-register">
        <x-kfs.icon name="arrow-right" :size="18" />
        العودة إلى تسجيل الدخول
    </a>

    <p class="kl-note">
        <x-kfs.icon name="info" :size="16" />
        لن يمنحك إنشاء الحساب أي صلاحية تلقائياً. يُفعَّل الحساب وتُحدَّد الأنظمة المتاحة بعد المراجعة.
    </p>
@endsection

@push('scripts')
    <script>
        (function () {
            var pwd = document.getElementById('password');
            var confirm = document.getElementById('password_confirmation');
            var meter = document.getElementById('kl-strength');
            var meterText = meter.querySelector('.kl-strength__text');
            var match = document.getElementById('kl-match');
            var confirmWrap = document.getElementById('kl-confirm-wrap');
            var labels = ['قوة كلمة المرور', 'ضعيفة', 'متوسطة', 'جيدة', 'قوية'];

            function score(v) {
                if (!v) return 0;
                var s = 0;
                if (v.length >= 8) s++;
                if (v.length >= 12) s++;
                if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
                if (/\d/.test(v)) s++;
                if (/[^A-Za-z0-9]/.test(v)) s++;
                if (v.length < 8) return 1;
                return Math.max(1, Math.min(4, s));
            }

            function checkMatch() {
                if (!confirm.value) {
                    match.hidden = true;
                    confirmWrap.classList.remove('is-invalid', 'is-valid');
                    return;
                }
                var ok = confirm.value === pwd.value;
                match.hidden = false;
                match.className = 'kl-match ' + (ok ? 'is-ok' : 'is-bad');
                match.textContent = ok ? 'كلمتا المرور متطابقتان' : 'كلمتا المرور غير متطابقتين';
                confirmWrap.classList.toggle('is-valid', ok);
                confirmWrap.classList.toggle('is-invalid', !ok);
            }

            pwd.addEventListener('input', function () {
                var lvl = score(pwd.value);
                meter.setAttribute('data-level', lvl);
                meterText.textContent = labels[lvl];
                checkMatch();
            });
            confirm.addEventListener('input', checkMatch);
        })();
    </script>
@endpush
