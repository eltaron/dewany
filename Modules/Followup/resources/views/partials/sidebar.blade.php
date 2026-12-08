@php
    $user = auth()->user();

    // مجموعة متابعة التكليفات
    $tasksLinks = [
        ['route' => 'tasks.create', 'active' => 'tasks.create', 'icon' => 'fa-plus', 'label' => 'تسجيل تكليف جديد', 'can' => 'tasks.create'],
        ['route' => 'tasks.index', 'active' => 'tasks.index', 'icon' => 'fa-list-check', 'label' => 'قائمة التكليفات', 'can' => 'tasks.view'],
        ['route' => 'tasks.dashboard', 'active' => 'tasks.dashboard', 'icon' => 'fa-chart-pie', 'label' => 'لوحة المتابعة', 'can' => 'tasks.view'],
        ['route' => 'task-sources.index', 'active' => 'task-sources.*', 'icon' => 'fa-share-nodes', 'label' => 'مصادر التكليف', 'can' => 'tasks.view'],
        ['route' => 'task-entities.index', 'active' => 'task-entities.*', 'icon' => 'fa-building', 'label' => 'جهات التعامل', 'can' => 'tasks.view'],
    ];

    // مجموعة الإدارة
    $adminLinks = [
        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'fa-users', 'label' => 'المستخدمون', 'can' => 'users.manage'],
        ['route' => 'admin.roles.index', 'active' => 'admin.roles.*', 'icon' => 'fa-user-shield', 'label' => 'الأدوار والصلاحيات', 'can' => 'roles.manage'],
        ['route' => 'admin.permissions.index', 'active' => 'admin.permissions.*', 'icon' => 'fa-key', 'label' => 'إدارة الصلاحيات', 'can' => 'roles.manage'],
        ['route' => 'admin.user-permissions.index', 'active' => 'admin.user-permissions.*', 'icon' => 'fa-user-lock', 'label' => 'صلاحيات مباشرة', 'can' => 'roles.manage'],
        ['route' => 'signature-officers.index', 'active' => 'signature-officers.*', 'icon' => 'fa-signature', 'label' => 'مسئولو التأشيرات', 'can' => 'followup.manage-settings'],
    ];

    $visible = fn (array $links) => array_values(array_filter(
        $links,
        fn ($l) => Route::has($l['route']) && $user?->can($l['can'])
    ));
    $tasksLinks = $visible($tasksLinks);
    $adminLinks = $visible($adminLinks);
@endphp

<aside id="sidebar"
    class="kfs-sb fixed top-0 bottom-0 right-0 w-72 z-50 overflow-y-auto
        transform translate-x-full lg:translate-x-0 transition-transform duration-300">
    <div class="kfs-sb__inner">

        {{-- الشعار --}}
        <div class="kfs-sb__brand">
            <img src="{{ asset('brand/kfs-governorate.png') }}" alt="شعار محافظة كفر الشيخ" class="kfs-sb__logo">
            <div class="kfs-sb__brand-text">
                <span class="kfs-sb__title">التكليفات والمتابعة</span>
                <span class="kfs-sb__sub">ديواني · محافظة كفر الشيخ</span>
            </div>
            <button id="close-sidebar" type="button" class="kfs-sb__close lg:hidden" aria-label="إغلاق القائمة">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- بطاقة المستخدم --}}
        @if ($user)
            <div class="kfs-sb__user">
                <span class="kfs-sb__avatar">{{ mb_substr($user->name, 0, 1) }}</span>
                <div class="kfs-sb__user-meta">
                    <span class="kfs-sb__user-name">{{ $user->name }}</span>
                    <span class="kfs-sb__user-role">{{ $user->job_title ?: $user->username }}</span>
                </div>
            </div>
        @endif

        <nav class="kfs-sb__nav">
            <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
                class="kfs-sb__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <span class="kfs-sb__icon"><i class="fas fa-house"></i></span>
                <span>الصفحة الرئيسية</span>
            </a>

            @if (count($tasksLinks))
                <span class="kfs-sb__section">متابعة التكليفات</span>
                @foreach ($tasksLinks as $link)
                    <a href="{{ route($link['route']) }}"
                        class="kfs-sb__link {{ request()->routeIs($link['active']) ? 'is-active' : '' }}">
                        <span class="kfs-sb__icon"><i class="fas {{ $link['icon'] }}"></i></span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            @endif

            @if (count($adminLinks))
                <span class="kfs-sb__section">الإدارة والإعدادات</span>
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}"
                        class="kfs-sb__link {{ request()->routeIs($link['active']) ? 'is-active' : '' }}">
                        <span class="kfs-sb__icon"><i class="fas {{ $link['icon'] }}"></i></span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            @endif
        </nav>

        <div class="kfs-sb__footer">
            <a href="{{ url('/portal') }}" class="kfs-sb__portal">
                <i class="fas fa-layer-group"></i>
                <span>العودة للبوابة الموحدة</span>
                <i class="fas fa-arrow-left kfs-sb__portal-arrow"></i>
            </a>
            <button type="button" onclick="openLogoutModal()" class="kfs-sb__logout">
                <i class="fas fa-arrow-right-from-bracket"></i>
                <span>تسجيل الخروج</span>
            </button>
        </div>
    </div>
</aside>
