<footer class="kf" id="contact">
    <div class="kf-main">
        <div class="kf-main__pattern" aria-hidden="true"></div>

        <div class="kfs-container">
            <div class="kf-grid">
                <div class="kf-col kf-col--brand">
                    <a href="{{ url('/') }}" class="kf-brand">
                        <img src="{{ asset('brand/kfs-governorate.png') }}" alt="شعار محافظة كفر الشيخ" width="64" height="64">
                        <span>
                            <strong>{{ config('app.name', 'ديواني') }}</strong>
                            <small>محافظة كفر الشيخ</small>
                        </span>
                    </a>
                    <p class="kf-about">
                        بوابة إلكترونية موحدة تجمع الأرشيف الإلكتروني، وإدارة الاجتماعات، ومتابعة التكليفات
                        في منظومة واحدة، بهوية رسمية وبنية صلاحيات دقيقة.
                    </p>
                    <div class="kf-badges">
                        <span><x-kfs.icon name="shield" :size="15" /> اتصال آمن</span>
                        <span><x-kfs.icon name="layers" :size="15" /> ٣ أنظمة متكاملة</span>
                    </div>
                </div>

                <nav class="kf-col" aria-label="الأنظمة">
                    <h5>الأنظمة</h5>
                    <ul class="kf-systems">
                        <li>
                            <a href="{{ url('/#systems') }}">
                                <span class="kf-systems__icon"><x-kfs.icon name="archive" :size="18" /></span>
                                الأرشيف الإلكتروني
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#systems') }}">
                                <span class="kf-systems__icon"><x-kfs.icon name="calendar" :size="18" /></span>
                                إدارة الاجتماعات
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#systems') }}">
                                <span class="kf-systems__icon"><x-kfs.icon name="tasks" :size="18" /></span>
                                التكليفات والمتابعة
                            </a>
                        </li>
                    </ul>
                </nav>

                <nav class="kf-col" aria-label="روابط سريعة">
                    <h5>روابط سريعة</h5>
                    <ul class="kf-links">
                        <li><a href="{{ url('/#features') }}">المزايا</a></li>
                        <li><a href="{{ url('/#how') }}">كيف تعمل المنظومة</a></li>
                        <li><a href="{{ route('login') }}">الدخول الموحّد</a></li>
                        <li><a href="{{ route('register') }}">طلب حساب</a></li>
                        <li><a href="{{ route('password.request') }}">استعادة كلمة المرور</a></li>
                    </ul>
                </nav>

                <div class="kf-col">
                    <h5>تواصل معنا</h5>
                    <ul class="kf-contact">
                        <li>
                            <span class="kf-contact__icon"><x-kfs.icon name="mail" :size="17" /></span>
                            <a href="mailto:info@kfs.gov.eg">info@kfs.gov.eg</a>
                        </li>
                        <li>
                            <span class="kf-contact__icon"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.25 3.75h3l1.5 4.5-2.25 1.5a11.25 11.25 0 0 0 6.75 6.75l1.5-2.25 4.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5A16.5 16.5 0 0 1 3.75 5.25a1.5 1.5 0 0 1 1.5-1.5Z"/></svg></span>
                            <a href="tel:+20473320000" dir="ltr">+20 47 332 0000</a>
                        </li>
                        <li>
                            <span class="kf-contact__icon"><x-kfs.icon name="building" :size="17" /></span>
                            <span>ديوان عام المحافظة — كفر الشيخ</span>
                        </li>
                        <li>
                            <span class="kf-contact__icon"><x-kfs.icon name="clock" :size="17" /></span>
                            <span>الأحد إلى الخميس، ٩ ص — ٣ م</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="kf-bottom">
                <span>© {{ date('Y') }} محافظة كفر الشيخ — جميع الحقوق محفوظة.</span>
                <span class="kf-bottom__flag" aria-hidden="true"><i></i><i></i><i></i></span>
                <span>ديواني · الإصدار ١.٠</span>
                <a href="#main" class="kf-top" aria-label="العودة إلى أعلى الصفحة">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19.5V5.25M6 11.25l6-6 6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</footer>
