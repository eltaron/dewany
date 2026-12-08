@extends('layouts.auth-split')

@section('title', 'تسجيل الدخول')

@section('hero_eyebrow', 'الدخول الموحّد')
@section('hero_title')حساب واحد<br><em>لكل أنظمتك الإدارية</em>@endsection
@section('hero_lead', 'سجّل الدخول مرة واحدة للوصول إلى الأنظمة المصرّح لك بها. تُدار الصلاحيات مركزياً من إدارة البوابة.')

@section('hero_extra')
    <ul class="kl-systems">
        <li>
            <span class="kl-systems__icon"><x-kfs.icon name="archive" :size="22" /></span>
            <span><strong>الأرشيف الإلكتروني</strong><small>حفظ وفهرسة المستندات</small></span>
        </li>
        <li>
            <span class="kl-systems__icon"><x-kfs.icon name="calendar" :size="22" /></span>
            <span><strong>الاجتماعات</strong><small>الجداول والمحاضر والقرارات</small></span>
        </li>
        <li>
            <span class="kl-systems__icon"><x-kfs.icon name="tasks" :size="22" /></span>
            <span><strong>المتابعة والتكليفات</strong><small>توزيع المهام ومتابعة التنفيذ</small></span>
        </li>
    </ul>
@endsection

@section('bar_link')
    <a href="{{ route('register') }}" class="kl-back">
        طلب حساب جديد
        <x-kfs.icon name="arrow-left" :size="16" />
    </a>
@endsection

@section('card_title', 'تسجيل الدخول')
@section('card_lead', 'أهلاً بعودتك، أدخل بيانات حسابك للمتابعة')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="kl-form" data-kl-form novalidate>
        @csrf

        <div class="kl-field">
            <label for="login">البريد الإلكتروني أو اسم المستخدم</label>
            <div class="kl-input @error('login') is-invalid @enderror">
                <span class="kl-input__icon"><x-kfs.icon name="user" :size="19" /></span>
                <input id="login" name="login" type="text" value="{{ old('login') }}"
                       placeholder="name@kfs.gov.eg" autocomplete="username" dir="auto" autofocus required>
            </div>
            @error('login') <span class="kl-field__error">{{ $message }}</span> @enderror
        </div>

        <div class="kl-field">
            <div class="kl-field__label-row">
                <label for="password">كلمة المرور</label>
                <a href="{{ route('password.request') }}" class="kl-link">نسيت كلمة المرور؟</a>
            </div>
            <div class="kl-input @error('password') is-invalid @enderror">
                <span class="kl-input__icon"><x-kfs.icon name="lock" :size="19" /></span>
                <input id="password" name="password" type="password" placeholder="••••••••"
                       autocomplete="current-password" required>
                @include('auth.partials.password-toggle', ['for' => 'password'])
            </div>
            <span class="kl-caps" data-kl-caps="password" hidden><x-kfs.icon name="warning" :size="14" /> زر Caps Lock مفعّل</span>
            @error('password') <span class="kl-field__error">{{ $message }}</span> @enderror
        </div>

        <label class="kl-check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span class="kl-check__box" aria-hidden="true"><x-kfs.icon name="check" :size="14" :stroke="2.4" /></span>
            <span>تذكّرني على هذا الجهاز</span>
        </label>

        <button type="submit" class="kl-submit">
            <span class="kl-submit__label">دخول إلى البوابة</span>
            <span class="kl-submit__spinner" aria-hidden="true"></span>
            <span class="kl-submit__arrow"><x-kfs.icon name="arrow-left" :size="18" /></span>
        </button>
    </form>

    <div class="kl-divider"><span>ليس لديك حساب؟</span></div>

    <a href="{{ route('register') }}" class="kl-register">
        <x-kfs.icon name="user" :size="18" />
        اطلب حساباً جديداً
    </a>

    <p class="kl-note">
        <x-kfs.icon name="info" :size="16" />
        تُفعّل الحسابات الجديدة بعد مراجعة مدير البوابة وتحديد الأنظمة المسموح بها.
    </p>
@endsection

@section('after_card')
    @if (\App\Http\Controllers\Auth\QuickLoginController::enabled())
        <details class="kl-quick">
            <summary>
                <span><x-kfs.icon name="key" :size="16" /> دخول سريع بحسابات الاختبار</span>
                <span class="kl-quick__badge">بيئة التطوير فقط</span>
            </summary>

            <div class="kl-quick__body">
                @foreach (\App\Http\Controllers\Auth\QuickLoginController::ACCOUNTS as $group => $accounts)
                    <div class="kl-quick__group">
                        <span class="kl-quick__label">{{ $group }}</span>
                        <div class="kl-quick__grid">
                            @foreach ($accounts as $username => $label)
                                <form method="POST" action="{{ route('login.quick', $username) }}">
                                    @csrf
                                    <button type="submit" class="kl-quick__btn" title="{{ $username }}">
                                        <strong>{{ $label }}</strong>
                                        <small>{{ $username }}</small>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </details>
    @endif
@endsection
