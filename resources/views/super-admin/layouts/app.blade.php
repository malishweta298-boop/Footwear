
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $platformSettings = \App\Models\PlatformSetting::pluck('setting_value', 'setting_key');

        $platformName = $platformSettings['platform_name'] ?? 'ZAPCODEX';
        $platformLogo = $platformSettings['platform_logo'] ?? null;
        $platformLogoUrl = $platformLogo ? asset('storage/' . $platformLogo) : null;

        $saUser = auth('super_admin')->user();

        $saName = $saUser->name ?? 'Super Admin';
        $saEmail = $saUser->email ?? '';
        $saId = $saUser->id ?? null;
        $saStatus = $saUser->is_active ?? false;
        $saLastLogin = $saUser->last_login_at ?? null;
        $saCreatedAt = $saUser->created_at ?? null;

        $saInitials = collect(preg_split('/\s+/', trim($saName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <title>@yield('title', 'Super Admin') | {{ $platformName }}</title>

    @if($platformLogoUrl)
        <link rel="icon" type="image/png" sizes="32x32" href="{{ $platformLogoUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy:#12294A;
            --navy-2:#17375C;
            --royal:#24507F;
            --blue:#3F73AD;
            --sky:#8DB2DA;
            --sky-md:#B9D0EA;
            --sky-lt:#DCE8F4;
            --mist:#EEF4FB;
            --muted:#5F7592;
            --line:rgba(141,178,218,.35);
            --ok:#2E8B63;
            --bad:#C0524F;
            --warn:#9A6A12;
            --f-head:'Outfit',system-ui,sans-serif;
            --f-body:'DM Sans',system-ui,sans-serif;
            --sidebar-w:268px;
        }

        * {
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html {
            scroll-behavior:smooth;
        }

        body {
            font-family:var(--f-body);
            background:var(--mist);
            color:var(--navy-2);
            -webkit-font-smoothing:antialiased;
        }

        a {
            text-decoration:none;
        }

        /* SIDEBAR */

        .sidebar {
            position:fixed;
            top:0;
            left:0;
            z-index:50;
            width:var(--sidebar-w);
            height:100vh;
            display:flex;
            flex-direction:column;
            padding:22px 16px 18px;
            background:#255267;
            color:#fff;
            overflow-y:auto;
            scrollbar-width:thin;
            scrollbar-color:rgba(255,255,255,.2) transparent;
            transition:transform .28s ease;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:13px;
            padding:6px 8px 22px;
            margin-bottom:6px;
            border-bottom:1px solid rgba(255,255,255,.12);
        }

        .brand-logo {
            width:48px;
            height:48px;
            flex:none;
            border-radius:16px;
            object-fit:cover;
            background:var(--blue);
            display:grid;
            place-items:center;
            font-family:var(--f-head);
            font-size:21px;
            font-weight:800;
            color:#fff;
            box-shadow:0 10px 20px -12px rgba(0,0,0,.6);
        }

        .brand-name {
            font-family:var(--f-head);
            font-size:18px;
            font-weight:800;
            letter-spacing:-.01em;
            overflow-wrap:anywhere;
            line-height:1.1;
        }

        .brand small {
            display:block;
            margin-top:4px;
            color:var(--sky-md);
            font-size:9.5px;
            font-weight:700;
            letter-spacing:.16em;
        }

        .menu-title {
            margin:24px 10px 9px;
            color:var(--sky);
            font-size:10px;
            font-weight:700;
            letter-spacing:.16em;
            text-transform:uppercase;
        }

        .nav-link {
            position:relative;
            display:flex;
            align-items:center;
            gap:13px;
            padding:11px 13px;
            margin-bottom:4px;
            border-radius:14px;
            color:var(--sky-lt);
            font-size:13.5px;
            font-weight:500;
            transition:background .2s ease,color .2s ease,transform .2s ease;
        }

        .nav-link:hover {
            background:rgba(63,115,173,.3);
            color:#fff;
            transform:translateX(2px);
        }

        .nav-link.active {
            margin-right:-16px;
            padding-right:26px;
            border-radius:999px 0 0 999px;
            background:#CFE6F4;
            color:#16374F;
            font-weight:600;
            box-shadow:none;
        }

        .nav-link.active::before,
        .nav-link.active::after {
            content:"";
            position:absolute;
            right:0;
            width:16px;
            height:16px;
            pointer-events:none;
        }

        .nav-link.active::before {
            top:-16px;
            background:radial-gradient(circle at 0 0,#255267 16px,#CFE6F4 16px);
        }

        .nav-link.active::after {
            bottom:-16px;
            background:radial-gradient(circle at 0 100%,#255267 16px,#CFE6F4 16px);
        }

        .nav-link.active:has(+ .billing-submenu.show)::after {
            display:none;
        }

        .nav-link.active .billing-chevron {
            color:#16374F;
        }

        .nav-link:focus-visible {
            outline:2px solid var(--sky);
            outline-offset:2px;
        }

        .nav-icon {
            width:22px;
            height:auto;
            flex:none;
            display:inline-grid;
            place-items:center;
            border-radius:0;
            background:transparent;
            font-size:14px;
        }

        .nav-link.active .nav-icon {
            background:transparent;
        }

        .nav-text {
            flex:1;
            min-width:0;
        }

        .nav-soon {
            padding:2px 8px;
            border-radius:999px;
            background:rgba(255,255,255,.12);
            color:var(--sky-md);
            font-size:9px;
            font-weight:700;
            letter-spacing:.08em;
            text-transform:uppercase;
        }

        .nav-link.is-soon {
            cursor:default;
            opacity:.72;
        }

        .nav-link.is-soon:hover {
            transform:none;
            background:rgba(255,255,255,.06);
        }

        .sidebar-foot {
            margin-top:auto;
            padding-top:20px;
        }

        .sidebar-user {
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px;
            margin-bottom:12px;
            border-radius:16px;
            background:rgba(255,255,255,.08);
        }

        .sidebar-user .avatar {
            width:38px;
            height:38px;
            font-size:13px;
            background:var(--sky-lt);
            color:var(--navy-2);
        }

        .sidebar-user strong {
            display:block;
            font-size:13px;
            line-height:1.2;
            overflow-wrap:anywhere;
        }

        .sidebar-user span {
            font-size:11px;
            color:var(--sky-md);
        }

        .logout-form {
            margin:0;
        }

        .logout-button {
            width:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            padding:11px 14px;
            border:1px solid rgba(255,255,255,.18);
            border-radius:999px;
            background:transparent;
            color:#fff;
            font:700 13px var(--f-body);
            cursor:pointer;
            transition:background .2s ease,border-color .2s ease;
        }

        .logout-button:hover {
            background:var(--bad);
            border-color:var(--bad);
        }

        /* MAIN LAYOUT */

        .main {
            margin-left:var(--sidebar-w);
            min-height:100vh;
            display:flex;
            flex-direction:column;
            min-width:0;
        }

        /* TOP HEADER */

        .topbar {
            position:sticky;
            top:0;
            z-index:30;
            display:flex;
            flex-direction:row;
            align-items:center;
            justify-content:space-between;
            gap:24px;
            width:100%;
            min-height:88px;
            padding:16px 34px;
            background:rgba(238,244,251,.96);
            backdrop-filter:blur(10px);
            -webkit-backdrop-filter:blur(10px);
            border-bottom:1px solid var(--line);
        }

        .topbar-left {
            display:flex;
            flex:1 1 auto;
            align-items:center;
            gap:14px;
            min-width:0;
        }

        .topbar-left > div {
            min-width:0;
        }

        .menu-toggle {
            display:none;
            width:42px;
            height:42px;
            flex:none;
            place-items:center;
            border:0;
            border-radius:14px;
            background:#fff;
            color:var(--royal);
            font-size:16px;
            cursor:pointer;
            box-shadow:0 10px 20px -14px rgba(18,41,74,.6);
        }

        .topbar h1 {
            font-family:var(--f-head);
            font-size:1.45rem;
            font-weight:700;
            letter-spacing:-.02em;
            color:var(--navy);
            line-height:1.15;
        }

        .topbar p {
            margin-top:3px;
            font-size:12.5px;
            color:var(--muted);
        }

        .topbar-right {
            position:relative;
            display:flex !important;
            flex:0 0 auto;
            flex-direction:row !important;
            flex-wrap:nowrap;
            align-items:center;
            justify-content:flex-end;
            gap:12px;
            width:auto;
            white-space:nowrap;
        }

        .notification-link {
            position:relative;
            width:42px;
            height:42px;
            flex:0 0 42px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            border-radius:13px;
            background:#fff;
            color:var(--royal);
            font-size:17px;
            border:1px solid var(--line);
            box-shadow:0 10px 20px -16px rgba(18,41,74,.6);
            transition:background .2s ease,color .2s ease,transform .2s ease;
        }

        .notification-link:hover {
            background:var(--navy);
            color:#fff;
            transform:translateY(-1px);
        }

        .date-chip {
            display:inline-flex;
            flex:0 0 auto;
            align-items:center;
            justify-content:center;
            gap:9px;
            min-height:42px;
            padding:9px 16px;
            border-radius:999px;
            background:#fff;
            color:var(--royal);
            font-size:12.5px;
            font-weight:700;
            box-shadow:0 10px 20px -16px rgba(18,41,74,.6);
        }

        .date-chip i {
            color:var(--blue);
        }

        .admin-info {
            display:flex;
            flex:0 0 auto;
            flex-direction:row;
            align-items:center;
            gap:11px;
            padding:6px 16px 6px 6px;
            border-radius:999px;
            background:#fff;
            color:var(--navy);
            box-shadow:0 10px 20px -16px rgba(18,41,74,.6);
        }

        .avatar {
            width:36px;
            height:36px;
            flex:none;
            border-radius:50%;
            display:grid;
            place-items:center;
            background:linear-gradient(145deg,var(--sky),var(--blue));
            color:#fff;
            font-family:var(--f-head);
            font-size:13px;
            font-weight:700;
        }

        .admin-info strong {
            display:block;
            font-size:13px;
            color:var(--navy);
            line-height:1.2;
        }

        .admin-info span {
            font-size:11px;
            color:var(--muted);
        }

        /* PROFILE BUTTON */

        .profile-trigger {
            appearance:none;
            -webkit-appearance:none;
            border:0;
            font-family:var(--f-body);
            cursor:pointer;
            position:relative;
            z-index:31;
            text-align:left;
        }

        .profile-trigger:hover {
            background:var(--sky-lt);
        }

        .profile-trigger:focus-visible {
            outline:2px solid var(--blue);
            outline-offset:3px;
        }

        .profile-trigger-details {
            display:flex;
            flex-direction:column;
            text-align:left;
        }

        .profile-chevron {
            font-size:11px;
            color:var(--muted);
            margin-left:5px;
            transition:transform .2s ease;
        }

        .profile-trigger[aria-expanded="true"] .profile-chevron {
            transform:rotate(180deg);
        }

        /* PROFILE DROPDOWN */

        .profile-dropdown {
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            width:310px;
            max-width:calc(100vw - 24px);
            background:#fff;
            border:1px solid var(--line);
            border-radius:14px;
            box-shadow:0 15px 40px rgba(18,41,74,.18);
            z-index:100;
            overflow:hidden;
            white-space:normal;
        }

        .profile-dropdown[hidden] {
            display:none !important;
        }

        .profile-dropdown-header {
            padding:18px;
            background:var(--mist);
            display:flex;
            flex-direction:column;
            gap:5px;
        }

        .profile-dropdown-header strong {
            color:var(--navy);
            font-size:15px;
        }

        .profile-dropdown-header span {
            color:var(--muted);
            font-size:12px;
            overflow-wrap:anywhere;
        }

        .profile-dropdown-body {
            padding:8px 18px;
        }

        .profile-detail {
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:12px;
            padding:12px 0;
            border-bottom:1px solid #edf1f6;
        }

        .profile-detail span {
            color:var(--muted);
            font-size:12px;
        }

        .profile-detail strong {
            color:var(--navy);
            font-size:12px;
            text-align:right;
        }

        .profile-detail .status-active {
            color:#15803d;
        }

        .profile-detail .status-inactive {
            color:#dc2626;
        }

        .profile-dropdown-footer {
            padding:12px 18px;
            border-top:1px solid #edf1f6;
        }

        .profile-dropdown-footer form {
            margin:0;
        }

        .profile-logout-btn {
            width:100%;
            display:flex;
            align-items:center;
            gap:10px;
            padding:11px 13px;
            border:0;
            border-radius:8px;
            background:#fff1f1;
            color:#dc2626;
            font-family:var(--f-body);
            font-weight:700;
            text-align:left;
            cursor:pointer;
        }

        .profile-logout-btn:hover {
            background:#fee2e2;
        }

        /* CONTENT AND FOOTER */

        .content {
            width:100%;
            padding:26px 34px 10px;
            flex:1;
            min-width:0;
        }

        .footer {
            padding:22px 34px 26px;
            color:var(--muted);
            font-size:12px;
            text-align:center;
        }

        .sidebar-overlay {
            display:none;
            position:fixed;
            inset:0;
            z-index:40;
            background:rgba(18,41,74,.5);
            backdrop-filter:blur(2px);
        }

        /* BILLING SUBMENU */

        .billing-menu {
            margin-bottom:4px;
        }

        .billing-chevron {
            margin-left:auto;
            font-size:10px;
            color:#B9D0EA;
        }

        .billing-menu > .nav-link.active .billing-chevron {
            transform:rotate(180deg);
        }

        .billing-submenu {
            display:none;
            margin:3px 0 8px 52px;
            padding-left:12px;
            border-left:1px solid rgba(185,208,234,.28);
        }

        .billing-submenu.show {
            display:block;
        }

        .billing-sub-link {
            display:flex;
            align-items:center;
            gap:10px;
            min-height:35px;
            padding:8px 10px;
            margin-bottom:3px;
            border-radius:7px;
            color:#B9D0EA;
            font-size:11.5px;
            text-decoration:none;
        }

        .billing-sub-link i {
            width:15px;
            text-align:center;
        }

        .billing-sub-link:hover,
        .billing-sub-link.active {
            background:rgba(141,178,218,.18);
            color:#fff;
        }

        .billing-sub-link small {
            margin-left:auto;
            font-size:8px;
        }

        .billing-sub-link.is-coming-soon {
            opacity:.65;
            cursor:default;
        }

        /* RESPONSIVE */

        @media (max-width:1200px) {
            .topbar {
                padding:14px 22px;
                gap:14px;
            }

            .topbar-right {
                gap:8px;
            }

            .date-chip {
                padding:9px 12px;
            }

            .admin-info {
                padding-right:12px;
            }
        }

        @media (max-width:991.98px) {
            .sidebar {
                transform:translateX(-100%);
                box-shadow:0 0 40px rgba(0,0,0,.35);
            }

            body.nav-open .sidebar {
                transform:translateX(0);
            }

            body.nav-open .sidebar-overlay {
                display:block;
            }

            .main {
                margin-left:0;
            }

            .menu-toggle {
                display:grid;
            }

            .topbar {
                padding:14px 18px;
            }

            .content {
                padding:20px 18px 6px;
            }

            .footer {
                padding:18px;
            }

            .date-chip {
                display:none;
            }
        }

        @media (max-width:575.98px) {
            .topbar {
                gap:8px;
                padding:12px;
            }

            .topbar h1 {
                font-size:1.05rem;
            }

            .topbar p {
                display:none;
            }

            .topbar-right {
                gap:7px;
            }

            .admin-info {
                padding:4px;
            }

            .admin-info > div:not(.avatar) {
                display:none;
            }

            .notification-link {
                width:38px;
                height:38px;
                flex-basis:38px;
            }

            .menu-toggle {
                width:38px;
                height:38px;
            }
        }

        @media (prefers-reduced-motion:reduce) {
            .sidebar,
            .nav-link,
            .logout-button,
            .notification-link {
                transition:none;
            }

            .nav-link:hover,
            .notification-link:hover {
                transform:none;
            }

            html {
                scroll-behavior:auto;
            }
        }
    
/* ==========================================
   SUPER ADMIN NOTIFICATION POPUP
========================================== */

.notification-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
}

.notification-count {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: #dc3545;
    color: #fff;
    border: 2px solid #fff;
    font-size: 10px;
    font-weight: 700;
    line-height: 1;
}

.notification-count[hidden],
.notification-dropdown[hidden] {
    display: none !important;
}

.notification-dropdown {
    position: absolute;
    top: calc(100% + 13px);
    right: 0;
    width: 370px;
    max-width: calc(100vw - 30px);
    background: #fff;
    border: 1px solid #dce8f4;
    border-radius: 15px;
    box-shadow: 0 16px 45px rgba(18, 41, 74, .18);
    z-index: 2000;
    overflow: hidden;
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 18px;
    background: #f4f8fd;
    border-bottom: 1px solid #dce8f4;
}

.notification-header strong {
    display: block;
    color: #12294a;
    font-size: 15px;
    font-weight: 700;
}

.notification-header span {
    display: block;
    margin-top: 4px;
    color: #718096;
    font-size: 11px;
}

.notification-header button {
    border: 0;
    background: transparent;
    color: #3f73ad;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.notification-header button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.notification-list {
    max-height: 390px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 15px 17px;
    border-bottom: 1px solid #edf2f8;
}

.notification-item:last-child {
    border-bottom: 0;
}

.notification-item.is-unread {
    background: #f7faff;
}

.notification-item-dot {
    width: 9px;
    height: 9px;
    flex: 0 0 9px;
    margin-top: 5px;
    border-radius: 50%;
    background: #3f73ad;
}

.notification-item.is-read .notification-item-dot {
    background: #cbd5e1;
}

.notification-item-content {
    flex: 1;
    min-width: 0;
}

.notification-item-content strong {
    display: block;
    color: #17375c;
    font-size: 13px;
    font-weight: 700;
}

.notification-item-content p {
    margin: 5px 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.notification-item-content small {
    color: #94a3b8;
    font-size: 10px;
}

.notification-read-button {
    padding: 5px 7px;
    border: 1px solid #dce8f4;
    border-radius: 6px;
    background: #fff;
    color: #3f73ad;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.notification-read-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.notification-loading,
.notification-empty {
    padding: 30px 18px;
    color: #718096;
    text-align: center;
    font-size: 12px;
}

@media (max-width: 480px) {
    .notification-dropdown {
        position: fixed;
        top: 75px;
        right: 12px;
        width: calc(100vw - 24px);
        max-width: none;
    }
}

</style>

    @stack('styles')
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="brand">

        @if($platformLogoUrl)
            <img src="{{ $platformLogoUrl }}" alt="Platform Logo" class="brand-logo">
        @else
            <div class="brand-logo">
                {{ mb_strtoupper(mb_substr($platformName, 0, 1)) }}
            </div>
        @endif

        <div>
            <div class="brand-name">{{ $platformName }}</div>
            <small>SUPER ADMIN PANEL</small>
        </div>

    </div>

    <div class="menu-title">Main Menu</div>

    <a href="{{ route('super-admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-gauge-high"></i></span>
        <span class="nav-text">Dashboard</span>
    </a>

    <a href="{{ route('super-admin.companies.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.companies.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-building"></i></span>
        <span class="nav-text">Company Management</span>
    </a>


    {{-- SUBSCRIPTION MANAGEMENT --}}

    <div class="menu-title">Subscription Management</div>

    <a href="{{ route('super-admin.subscriptions.dashboard') }}"
       class="nav-link {{ request()->routeIs('super-admin.subscriptions.dashboard') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
        <span class="nav-text">Overview</span>
    </a>

    {{-- SUBSCRIPTION CONFIGURATION --}}

    <div class="menu-title">Configuration</div>

    <a href="{{ route('super-admin.subscriptions.plans.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.subscriptions.plans.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-box-open"></i></span>
        <span class="nav-text">Subscription Plans</span>
    </a>

    <a href="{{ route('super-admin.subscriptions.features.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.subscriptions.features.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-sliders"></i></span>
        <span class="nav-text">Plan Features</span>
    </a>

    {{-- SUBSCRIPTION OPERATIONS --}}

    <div class="menu-title">Operations</div>

    <a href="{{ route('super-admin.subscriptions.records.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.subscriptions.records.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-file-contract"></i></span>
        <span class="nav-text">Company Subscriptions</span>
    </a>

    <a href="{{ route('super-admin.subscriptions.renewals.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.subscriptions.renewals.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-calendar-check"></i></span>
        <span class="nav-text">Renewals & Expiry</span>
    </a>

    {{-- FINANCIAL MANAGEMENT --}}

    <div class="menu-title">Financial Management</div>

    @php
        $billingMenuActive = request()->routeIs('super-admin.billing.payments.*');
    @endphp

    <div class="billing-menu">

        <a href="{{ route('super-admin.billing.payments.index') }}"
           class="nav-link {{ $billingMenuActive ? 'active' : '' }}">

            <span class="nav-icon">
                <i class="fas fa-money-bill-transfer"></i>
            </span>

            <span class="nav-text">Payment Management</span>

            <i class="fas fa-chevron-down billing-chevron"></i>
        </a>

        <div class="billing-submenu {{ $billingMenuActive ? 'show' : '' }}">

            <a href="{{ route('super-admin.billing.payments.index') }}"
               class="billing-sub-link {{ request()->routeIs('super-admin.billing.payments.index') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i>
                <span>All Payments</span>
            </a>

            <a href="{{ route('super-admin.billing.payments.pending') }}"
               class="billing-sub-link {{ request()->routeIs('super-admin.billing.payments.pending') ? 'active' : '' }}">
                <i class="fas fa-clock"></i>
                <span>Pending Payments</span>
            </a>

            <a href="{{ route('super-admin.billing.payments.history') }}"
               class="billing-sub-link {{ request()->routeIs('super-admin.billing.payments.history') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span>Payment History</span>
            </a>

        </div>

    </div>


    <div class="menu-title">Infrastructure</div>

    <a href="{{ route('super-admin.system-monitoring.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.system-monitoring.*') ? 'active' : '' }}">
        <span class="nav-icon">
            <i class="fas fa-chart-line"></i>
        </span>
        <span class="nav-text">System Monitoring</span>
    </a>

   
<a href="{{ route('super-admin.backups.index') }}"
   class="nav-link {{ request()->routeIs('super-admin.backups.*') ? 'active' : '' }}">
    <span class="nav-icon">
        <i class="fas fa-database"></i>
    </span>
    <span class="nav-text">Backup &amp; Recovery</span>
</a>


    <div class="menu-title">System Control</div>

    <a href="{{ route('super-admin.settings.index') }}"
       class="nav-link {{ request()->routeIs('super-admin.settings.*') ? 'active' : '' }}">
        <span class="nav-icon"><i class="fas fa-gear"></i></span>
        <span class="nav-text">System Settings</span>
    </a>

    
<a href="{{ route('super-admin.audit-logs.index') }}"
   class="nav-link {{ request()->routeIs('super-admin.audit-logs.*') ? 'active' : '' }}">
    <span class="nav-icon"><i class="fas fa-clipboard-list"></i></span>
    <span class="nav-text">Audit Logs</span>
</a>

{{-- SUPER ADMIN USER GUIDE --}}

<div class="menu-title">Help & Support</div>

<a href="{{ asset('documents/super-admin-user-guide.pdf') }}"
   class="nav-link"
   target="_blank"
   rel="noopener noreferrer">
    <span class="nav-icon">
        <i class="fas fa-book-open"></i>
    </span>
    <span class="nav-text">Super Admin User Guide</span>
</a>

<div class="sidebar-foot">

        <div class="sidebar-user">
            <div class="avatar">{{ $saInitials ?: 'SA' }}</div>

            <div>
                <strong>{{ $saName }}</strong>
                <span>Super Administrator</span>
            </div>
        </div>

        <form method="POST"
              action="{{ route('super-admin.logout') }}"
              class="logout-form">

            @csrf

            <button type="submit" class="logout-button">
                <i class="fas fa-arrow-right-from-bracket"></i>
                Logout
            </button>

        </form>

    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="main">

    <header class="topbar">

        <div class="topbar-left">

            <button type="button"
                    class="menu-toggle"
                    id="menuToggle"
                    aria-label="Open menu"
                    aria-controls="sidebar">

                <i class="fas fa-bars"></i>

            </button>

            <div>
                <h1>@yield('page-heading', 'Super Admin Dashboard')</h1>
                <p>@yield('page-description', 'Central platform management and overview.')</p>
            </div>

        </div>

        <div class="topbar-right">

            {{-- SUPER ADMIN NOTIFICATION POPUP --}}

<div class="notification-wrapper" id="notificationWrapper">

    <button type="button"
            class="notification-link"
            id="notificationTrigger"
            title="Notifications"
            aria-label="Open notifications"
            aria-expanded="false"
            aria-controls="notificationDropdown">

        <i class="fas fa-bell"></i>
        <span class="notification-count" id="notificationCount" hidden>0</span>

    </button>

    <div class="notification-dropdown" id="notificationDropdown" hidden>

        <div class="notification-header">
            <div>
                <strong>Notifications</strong>
                <span id="notificationSubtitle">Your latest updates</span>
            </div>

            <button type="button" id="markAllNotificationsRead">
                Mark all read
            </button>
        </div>

        <div class="notification-list" id="notificationList">
            <div class="notification-loading">Loading notifications...</div>
        </div>

    </div>

</div>

            {{-- CURRENT DATE --}}

            <span class="date-chip">
                <i class="fas fa-calendar-day"></i>
                {{ now()->format('D, d M Y') }}
            </span>

            {{-- SUPER ADMIN PROFILE BUTTON --}}

            <button type="button"
                    class="admin-info profile-trigger"
                    id="profileTrigger"
                    aria-expanded="false"
                    aria-controls="profileDropdown">

                <div class="avatar">
                    {{ $saInitials ?: 'SA' }}
                </div>

                <div class="profile-trigger-details">
                    <strong>{{ $saName }}</strong>
                    <span>Super Admin</span>
                </div>

                <i class="fas fa-chevron-down profile-chevron"></i>

            </button>

            {{-- PROFILE DROPDOWN --}}

            <div class="profile-dropdown"
                 id="profileDropdown"
                 hidden>

                <div class="profile-dropdown-header">
                    <strong>{{ $saName }}</strong>
                    <span>{{ $saEmail }}</span>
                </div>

                <div class="profile-dropdown-body">

                    <div class="profile-detail">
                        <span>Account ID</span>
                        <strong>#{{ $saId ?? 'â€”' }}</strong>
                    </div>

                    <div class="profile-detail">
                        <span>Account Status</span>

                        <strong class="{{ $saStatus ? 'status-active' : 'status-inactive' }}">
                            {{ $saStatus ? 'Active' : 'Inactive' }}
                        </strong>
                    </div>

                    <div class="profile-detail">
                        <span>Last Login</span>

                        <strong>
                            {{ $saLastLogin ? $saLastLogin->format('d M Y, h:i A') : 'Never logged in' }}
                        </strong>
                    </div>

                    <div class="profile-detail">
                        <span>Account Created</span>

                        <strong>
                            {{ $saCreatedAt ? $saCreatedAt->format('d M Y') : 'â€”' }}
                        </strong>
                    </div>

                </div>

                <div class="profile-dropdown-footer">

                    <form method="POST"
                          action="{{ route('super-admin.logout') }}">

                        @csrf

                        <button type="submit" class="profile-logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </header>

    <div class="content">
        @yield('content')
    </div>

    <div class="footer">
        Â© {{ date('Y') }} {{ $platformName }}. Super Admin Control Panel.
    </div>

</main>

<script>
(function () {

    const body = document.body;

    /* MOBILE SIDEBAR */

    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeNav() {
        body.classList.remove('nav-open');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            body.classList.toggle('nav-open');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', closeNav);
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) {
            closeNav();
        }
    });

    /* SUPER ADMIN PROFILE DROPDOWN */

    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    function closeProfileDropdown() {
        if (!profileTrigger || !profileDropdown) {
            return;
        }

        profileDropdown.hidden = true;
        profileTrigger.setAttribute('aria-expanded', 'false');
    }

    if (profileTrigger && profileDropdown) {

        profileTrigger.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            const isOpening = profileDropdown.hidden;

            profileDropdown.hidden = !isOpening;

            profileTrigger.setAttribute(
                'aria-expanded',
                isOpening ? 'true' : 'false'
            );

        });

        profileDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function () {
            closeProfileDropdown();
        });

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeProfileDropdown();
                closeNav();
            }

        });

    }


    /* SUPER ADMIN NOTIFICATIONS */

    const notificationTrigger = document.getElementById('notificationTrigger');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationList = document.getElementById('notificationList');
    const notificationCount = document.getElementById('notificationCount');
    const notificationSubtitle = document.getElementById('notificationSubtitle');
    const markAllButton = document.getElementById('markAllNotificationsRead');

    const notificationUrl = @json(route('super-admin.notifications.index'));
    const markAllUrl = @json(route('super-admin.notifications.read-all'));
    const markReadUrl = @json(url('/super-admin/notifications'));

    function closeNotificationDropdown() {
        if (!notificationTrigger || !notificationDropdown) return;

        notificationDropdown.hidden = true;
        notificationTrigger.setAttribute('aria-expanded', 'false');
    }

    function updateUnreadCount(count) {
        const total = Number(count) || 0;

        if (notificationCount) {
            notificationCount.textContent = total > 99 ? '99+' : total;
            notificationCount.hidden = total === 0;
        }

        if (notificationSubtitle) {
            notificationSubtitle.textContent =
                total === 1 ? '1 unread notification' : total + ' unread notifications';
        }
    }

    function escapeNotificationText(value) {
        const element = document.createElement('div');
        element.textContent = value || '';
        return element.innerHTML;
    }

    function renderNotifications(data) {
        updateUnreadCount(data.unread_count);

        if (!notificationList) return;

        const notifications = data.notifications || [];

        if (!notifications.length) {
            notificationList.innerHTML =
                '<div class="notification-empty">No notifications yet.</div>';
            return;
        }

        notificationList.innerHTML = notifications.map(function (item) {
            const title = escapeNotificationText(item.title);
            const message = escapeNotificationText(item.message);
            const createdAt = escapeNotificationText(item.created_at);

            return `
                <div class="notification-item ${item.is_read ? 'is-read' : 'is-unread'}"
                     data-notification-id="${escapeNotificationText(item.id)}">

                    <div class="notification-item-dot"></div>

                    <div class="notification-item-content">
                        <strong>${title}</strong>
                        <p>${message}</p>
                        <small>${createdAt}</small>
                    </div>

                    ${item.is_read ? '' : '<button type="button" class="notification-read-button">Mark read</button>'}

                </div>
            `;
        }).join('');
    }

    async function loadNotifications() {
        if (!notificationList) return;

        notificationList.innerHTML =
            '<div class="notification-loading">Loading notifications...</div>';

        try {
            const response = await fetch(notificationUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('Unable to load notifications.');

            const data = await response.json();
            renderNotifications(data);

        } catch (error) {
            notificationList.innerHTML =
                '<div class="notification-empty">Could not load notifications. Please try again.</div>';
        }
    }

    if (notificationTrigger && notificationDropdown) {

        notificationTrigger.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const opening = notificationDropdown.hidden;

            closeProfileDropdown();

            notificationDropdown.hidden = !opening;
            notificationTrigger.setAttribute('aria-expanded', opening ? 'true' : 'false');

            if (opening) loadNotifications();
        });

        notificationDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', closeNotificationDropdown);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeNotificationDropdown();
        });
    }

    if (notificationList) {
        notificationList.addEventListener('click', async function (event) {

            const button = event.target.closest('.notification-read-button');
            if (!button) return;

            const item = button.closest('[data-notification-id]');
            if (!item) return;

            button.disabled = true;

            try {
                const response = await fetch(
                    markReadUrl + '/' + encodeURIComponent(item.dataset.notificationId) + '/read',
                    {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }
                );

                if (!response.ok) throw new Error('Unable to mark notification as read.');

                const result = await response.json();
                item.remove();
                updateUnreadCount(result.unread_count);

                if (!notificationList.querySelector('.notification-item')) {
                    notificationList.innerHTML =
                        '<div class="notification-empty">No unread notifications.</div>';
                }

            } catch (error) {
                button.disabled = false;
                alert('Could not update notification. Please try again.');
            }
        });
    }

    if (markAllButton) {
        markAllButton.addEventListener('click', async function () {

            markAllButton.disabled = true;

            try {
                const response = await fetch(markAllUrl, {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (!response.ok) throw new Error('Unable to mark notifications as read.');

                const result = await response.json();
                updateUnreadCount(result.unread_count);

                if (notificationList) {
                    notificationList.innerHTML =
                        '<div class="notification-empty">All notifications marked as read.</div>';
                }

            } catch (error) {
                alert('Could not update notifications. Please try again.');
            } finally {
                markAllButton.disabled = false;
            }
        });
    }

    loadNotifications();

})();
</script>

@stack('scripts')

</body>
</html>



