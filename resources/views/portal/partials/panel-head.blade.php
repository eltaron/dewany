<link rel="stylesheet" href="{{ asset('css/kfs-royal.css') }}">

<style>
    :root {
        --kfs-panel-green: #216455;
        --kfs-panel-green-dark: #123f35;
        --kfs-panel-gold: #b8954f;
    }

    /* لمسات الهوية الموحّدة داخل لوحات Filament */
    .fi-sidebar {
        background-image:
            linear-gradient(135deg, rgba(255, 255, 255, .035) 25%, transparent 25%, transparent 75%, rgba(255, 255, 255, .035) 75%),
            linear-gradient(45deg, rgba(255, 255, 255, .035) 25%, transparent 25%, transparent 75%, rgba(255, 255, 255, .035) 75%);
        background-size: 42px 42px;
        background-position: 0 0, 21px 21px;
    }

    .fi-sidebar-header {
        border-bottom: 1px solid rgba(184, 149, 79, .28);
    }

    .fi-logo {
        font-weight: 900;
        letter-spacing: -.2px;
    }

    .fi-topbar {
        border-bottom: 1px solid #e9e2d2;
    }

    .fi-ta-record:hover {
        background-color: #F6F7F2;
    }
</style>
