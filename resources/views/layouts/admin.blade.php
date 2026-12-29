
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ $company?->name ?? 'ZAPCODEX Footwear' }}</title>

    {{-- Circular favicon image --}}
    @if($company?->logo)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $company->logo) }}">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $company->logo) }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --zap-navy: #12294A;
            --zap-navy-2: #17375C;
            --zap-royal: #24507F;
            --zap-blue: #3F73AD;
            --zap-sky: #8DB2DA;
            --zap-sky-md: #B9D0EA;
            --zap-sky-lt: #DCE8F4;
            --zap-mist: #EEF4FB;
            --zap-card: #FFFFFF;
            --zap-text: #17375C;
            --zap-muted: #5F7592;
            --zap-border: rgba(141, 178, 218, 0.35);
            --zap-sky-soft: rgba(141, 178, 218, 0.16);

            --zap-f-head: 'Outfit', system-ui, sans-serif;
            --zap-f-body: 'DM Sans', system-ui, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        body.bg-body-tertiary,
        .app-main {
            background: var(--zap-mist) !important;
            color: var(--zap-text);
            font-family: var(--zap-f-body);
        }

        /* Header */
        .app-header.zap-header {
            background: var(--zap-card) !important;
            border-bottom: 1px solid var(--zap-border);
            box-shadow: 0 8px 24px -22px rgba(18, 41, 74, .6);
        }

        .zap-header .nav-link {
            color: var(--zap-navy-2);
        }

        .zap-header a.nav-link:hover {
            color: var(--zap-blue);
        }

        .zap-header a.nav-link:focus-visible {
            outline: 2px solid var(--zap-blue);
            outline-offset: 2px;
            border-radius: 6px;
        }

        .zap-header-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--zap-sky-lt);
            color: var(--zap-royal) !important;
            font-size: 12px;
            font-weight: 600;
            max-width: 280px;
        }

        .zap-header-badge i {
            color: #4FB286;
            font-size: 8px;
            flex: none;
        }

        .zap-header-company {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .zap-user-name {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .zap-user-name i {
            color: var(--zap-blue);
        }

        .zap-logout-btn {
            background: linear-gradient(145deg, var(--zap-blue), var(--zap-royal));
            color: #fff;
            border: 0;
            border-radius: 999px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 8px 16px -10px rgba(36, 80, 127, .8);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .zap-logout-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 20px -10px rgba(36, 80, 127, .9);
        }

        .zap-logout-btn:focus-visible {
            outline: 2px solid var(--zap-sky);
            outline-offset: 3px;
        }

        /* Page heading */
        .zap-page-heading {
            font-family: var(--zap-f-head);
            font-size: 25px;
            font-weight: 700;
            color: var(--zap-navy);
        }

        /* Sidebar */
        .app-sidebar.zap-sidebar {
            background:
                radial-gradient(circle at 105% -5%, rgba(185, 208, 234, .30) 0, rgba(185, 208, 234, 0) 42%),
                radial-gradient(circle at -15% 105%, rgba(141, 178, 218, .22) 0, rgba(141, 178, 218, 0) 45%),
                linear-gradient(180deg, #1B406C 0%, #24507F 55%, #2B5E92 100%) !important;
            border-right: 0;
            box-shadow: 8px 0 30px -22px rgba(18, 41, 74, .8) !important;
        }

        .zap-sidebar .sidebar-brand {
            height: auto;
            padding: 22px 20px 18px;
            background: transparent !important;
            border-bottom: 1px solid rgba(185, 208, 234, .22) !important;
        }

        .zap-sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 !important;
            text-decoration: none;
            min-width: 0;
        }

        .zap-brand-mark {
            width: 44px;
            height: 44px;
            min-width: 44px;
            flex: none;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(145deg, #FFFFFF, var(--zap-sky-md));
            color: var(--zap-royal);
            font-family: var(--zap-f-head);
            font-size: 21px;
            font-weight: 800;
            box-shadow: 0 10px 20px -10px rgba(0, 0, 0, .5);
        }
/* SIDEBAR LOGO - BIGGER CIRCULAR SIZE */
.zap-brand-logo {
    width: 52px !important;
    height: 52px !important;
    min-width: 52px !important;
    max-width: 52px !important;
    min-height: 52px !important;
    flex: 0 0 52px !important;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;
    border-radius: 50% !important;
    background: #fff;
    padding: 0 !important;

    box-shadow: 0 5px 14px rgba(0, 0, 0, .25);
}

.zap-brand-logo img {
    width: 100% !important;
    height: 100% !important;
    max-width: none !important;
    max-height: none !important;

    object-fit: cover !important;
    object-position: center;
    transform: scale(1.5);

    border-radius: 50% !important;
}

        /* CIRCULAR HEADER LOGO - 32x32 */
        .zap-header-logo {
            width: 32px !important;
            height: 32px !important;
            min-width: 32px !important;
            min-height: 32px !important;
            flex: 0 0 32px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 50% !important;
            background: #FFFFFF;
            padding: 0 !important;
        }

        .zap-header-logo img {
            display: block;
            width: 100% !important;
            height: 100% !important;
            object-fit: cover;
            object-position: center;
            border-radius: 50% !important;
        }

        .zap-brand-copy {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            min-width: 0;
        }

        .zap-brand-name {
            font-family: var(--zap-f-head);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .08em;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .zap-brand-tag {
            margin-top: 3px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .32em;
            color: var(--zap-sky-md);
        }

        /* Section headers */
        .zap-sidebar .nav-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 22px 8px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .2em;
            color: var(--zap-sky-md);
            background: transparent;
        }

        .zap-sidebar .nav-header::after {
            content: "";
            flex: 1;
            border-top: 1px solid rgba(185, 208, 234, .25);
        }

        /* Top-level links */
        .zap-sidebar .sidebar-menu > .nav-item > .nav-link,
        .zap-sidebar .sidebar-menu > .nav-link {
            display: flex;
            align-items: center;
            margin: 3px 12px;
            padding: 8px 10px;
            border-radius: 14px;
            color: rgba(255, 255, 255, .88);
            font-size: 13.5px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .zap-sidebar .sidebar-menu .nav-link p {
            margin: 0;
            font-size: 13.5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .zap-sidebar .sidebar-menu .nav-link p .right {
            color: var(--zap-sky-md);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link .nav-icon,
        .zap-sidebar .sidebar-menu > .nav-link .nav-icon {
            width: 34px !important;
            height: 34px;
            margin: 0 12px 0 0 !important;
            flex: none;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(255, 255, 255, .12);
            color: var(--zap-sky-md);
            font-size: 13px;
            transition: background .2s ease, color .2s ease;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:hover,
        .zap-sidebar .sidebar-menu > .nav-link:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:hover .nav-icon,
        .zap-sidebar .sidebar-menu > .nav-link:hover .nav-icon {
            background: rgba(255, 255, 255, .22);
            color: #fff;
        }

        .zap-sidebar .sidebar-menu .nav-link:focus-visible {
            outline: 2px solid var(--zap-sky-md);
            outline-offset: 1px;
        }

        /* Active top-level link */
        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active,
        .zap-sidebar .sidebar-menu > .nav-link.active {
            background: #fff !important;
            color: var(--zap-navy) !important;
            font-weight: 700;
            box-shadow: 0 12px 22px -14px rgba(0, 0, 0, .55);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active p,
        .zap-sidebar .sidebar-menu > .nav-link.active p {
            font-weight: 700;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active .nav-icon,
        .zap-sidebar .sidebar-menu > .nav-link.active .nav-icon {
            background: var(--zap-sky-lt);
            color: var(--zap-royal);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active p .right {
            color: var(--zap-blue);
        }

        /* Keep Staff & Role Management parent unhighlighted */
        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link,
        .zap-sidebar .sidebar-menu > .staff-role-menu.menu-open > .nav-link,
        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link.active {
            background: transparent !important;
            color: rgba(255, 255, 255, .88) !important;
            font-weight: 500 !important;
            box-shadow: none !important;
        }

        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link .nav-icon {
            background: rgba(255, 255, 255, .12) !important;
            color: var(--zap-sky-md) !important;
        }

        /* Sub menu */
        .zap-sidebar .sidebar-menu .nav-treeview {
            margin: 2px 12px 8px 30px;
            padding: 4px 0 4px 12px;
            border-left: 1px solid rgba(185, 208, 234, .28);
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link {
            display: flex;
            align-items: center;
            margin: 2px 0;
            padding: 7px 10px;
            border-radius: 10px;
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
            font-weight: 500;
            background: transparent;
            transition: background .2s ease, color .2s ease;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link p {
            font-size: 13px;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link .nav-icon {
            width: auto !important;
            height: auto;
            margin: 0 10px 0 0 !important;
            background: transparent;
            color: var(--zap-sky-md);
            font-size: 7px;
            display: inline-block;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link:hover {
            background: rgba(255, 255, 255, .10);
            color: #fff;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link.active {
            background: rgba(255, 255, 255, .20) !important;
            color: #fff !important;
            font-weight: 700;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link.active .nav-icon {
            color: #fff;
        }

        .zap-sidebar .sidebar-wrapper {
            padding-bottom: 20px;
            scrollbar-width: thin;
            scrollbar-color: rgba(185, 208, 234, .4) transparent;
        }

        /* Footer */
        .app-footer {
            background: var(--zap-card) !important;
            border-top: 1px solid var(--zap-border);
            color: var(--zap-muted);
            font-size: 13px;
        }

        .app-footer strong {
            color: var(--zap-navy-2);
        }

        @media (max-width: 576px) {
            .zap-header-badge {
                display: none;
            }

            .zap-user-name {
                font-size: 12px;
            }

            /* Keep sidebar logo circular on mobile too */
            .zap-brand-logo {
                width: 32px !important;
                height: 32px !important;
                min-width: 32px !important;
                max-width: 32px !important;
                min-height: 32px !important;
                flex: 0 0 32px !important;
            }

            .zap-logout-btn {
                padding: 6px 12px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .zap-sidebar .sidebar-menu .nav-link,
            .zap-sidebar .sidebar-menu .nav-icon,
            .zap-logout-btn {
                transition: none;
            }

            .zap-logout-btn:hover {
                transform: none;
            }
        }


/* =====================================
   ZAPCODEX GLOBAL PAGE LOADER
===================================== */

#zap-page-loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    z-index: 999999;
    pointer-events: none;
    opacity: 0;
    transition: opacity .2s ease;
}

#zap-page-loader.active {
    opacity: 1;
}

#zap-page-loader .zap-loader-bar {
    height: 100%;
    width: 0;
    background: linear-gradient(
        90deg,
        #24507F,
        #8DB2DA,
        #3F73AD
    );
    border-radius: 0 5px 5px 0;
    box-shadow: 0 0 10px rgba(63, 115, 173, .45);
    transition: width .35s ease;
}

#zap-page-loader.active .zap-loader-bar {
    width: 85%;
    animation: zap-loader-progress 1.5s ease-in-out infinite;
}

@keyframes zap-loader-progress {
    0% {
        width: 10%;
        margin-left: 0;
    }
    50% {
        width: 65%;
        margin-left: 20%;
    }
    100% {
        width: 10%;
        margin-left: 90%;
    }
}

@media (prefers-reduced-motion: reduce) {
    #zap-page-loader,
    #zap-page-loader .zap-loader-bar {
        animation: none !important;
        transition: none !important;
    }
}


/* COMPANY ADMIN NOTIFICATION POPUP */
.notification-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.notification-link {
    position: relative;
    width: 40px;
    height: 40px;
    border: 1px solid #DCE8F4;
    border-radius: 50%;
    background: #EEF4FB;
    color: #24507F;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all .2s ease;
}

.notification-link:hover {
    background: #DCE8F4;
    color: #12294A;
}

.notification-count {
    position: absolute;
    top: -4px;
    right: -5px;
    min-width: 18px;
    height: 18px;
    padding: 0 4px;
    border-radius: 20px;
    background: #DC3545;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
}

.notification-count[hidden],
.notification-dropdown[hidden] {
    display: none !important;
}

.notification-dropdown {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    width: 350px;
    max-width: calc(100vw - 24px);
    background: #fff;
    border: 1px solid #DCE8F4;
    border-radius: 12px;
    box-shadow: 0 12px 35px rgba(18, 41, 74, .16);
    z-index: 1050;
    overflow: hidden;
}

.notification-header {
    padding: 15px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #EEF4FB;
}

.notification-header strong {
    display: block;
    color: #12294A;
    font-size: 14px;
    font-weight: 700;
}

.notification-header span {
    display: block;
    margin-top: 3px;
    color: #718096;
    font-size: 11px;
}

.notification-header button {
    border: 0;
    background: transparent;
    color: #3F73AD;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.notification-list {
    max-height: 360px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 13px 16px;
    border-bottom: 1px solid #F0F4F8;
}

.notification-item:last-child {
    border-bottom: 0;
}

.notification-item.unread {
    background: #F4F8FD;
}

.notification-item-dot {
    width: 8px;
    height: 8px;
    min-width: 8px;
    margin-top: 5px;
    border-radius: 50%;
    background: #3F73AD;
}

.notification-item.read .notification-item-dot {
    background: #DCE8F4;
}

.notification-item-content {
    flex: 1;
    min-width: 0;
}

.notification-item-content strong {
    display: block;
    color: #17375C;
    font-size: 12px;
    font-weight: 700;
}

.notification-item-content p {
    margin: 4px 0;
    color: #64748B;
    font-size: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.notification-item-content small {
    color: #94A3B8;
    font-size: 10px;
}

.notification-read-button {
    border: 0;
    background: transparent;
    color: #3F73AD;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    padding: 3px;
    white-space: nowrap;
}

.notification-loading,
.notification-empty {
    padding: 28px 16px;
    text-align: center;
    color: #718096;
    font-size: 12px;
}

@media (max-width: 576px) {
    .notification-dropdown {
        position: fixed;
        top: 65px;
        right: 12px;
        width: 340px;
    }

    .notification-link {
        width: 36px;
        height: 36px;
    }
}

    </style>
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!-- ZAPCODEX Global Page Loader -->
<div id="zap-page-loader" aria-hidden="true">
    <div class="zap-loader-bar"></div>
</div>

<div class="app-wrapper">

    <!-- Header -->
    <nav class="app-header zap-header navbar navbar-expand">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button"
                       aria-label="Toggle sidebar">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <span class="nav-link zap-header-badge">
                        @if($company?->logo)
                            <span class="zap-header-logo">
                                <img src="{{ asset('storage/' . $company->logo) }}"
                                     alt=""
                                     aria-hidden="true">
                            </span>
                        @else
                            <i class="fas fa-circle"></i>
                        @endif

                        <span class="zap-header-company">
                            {{ $company?->name ?? 'ZAPCODEX Footwear' }}
                        </span>
                    </span>
                </li>

                
                {{-- COMPANY ADMIN NOTIFICATION POPUP --}}
                <li class="nav-item">
                    <div class="notification-wrapper" id="notificationWrapper">
                        <button type="button" class="notification-link" id="notificationTrigger"
                                title="Notifications" aria-label="Open notifications"
                                aria-expanded="false" aria-controls="notificationDropdown">
                            <i class="fas fa-bell"></i>
                            <span class="notification-count" id="notificationCount" hidden>0</span>
                        </button>
                        <div class="notification-dropdown" id="notificationDropdown" hidden>
                            <div class="notification-header">
                                <div>
                                    <strong>Notifications</strong>
                                    <span id="notificationSubtitle">Your latest updates</span>
                                </div>
                                <button type="button" id="markAllNotificationsRead">Mark all read</button>
                            </div>
                            <div class="notification-list" id="notificationList">
                                <div class="notification-loading">Loading notifications...</div>
                            </div>
                        </div>
                    </div>
                </li>
@auth
                    <li class="nav-item">
                        <span class="nav-link zap-user-name">
                            <i class="fas fa-user-circle me-1"></i>
                            {{ auth()->user()->name }}
                        </span>
                    </li>

                    <li class="nav-item ms-2">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="zap-logout-btn">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar zap-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">

                @if($company?->logo)
                    <span class="zap-brand-logo">
                        <img
                            src="{{ asset('storage/' . $company->logo) }}"
                            alt="{{ $company->name }} Logo"
                        >
                    </span>
                @else
                    <span class="zap-brand-mark">Z</span>
                @endif

                <span class="zap-brand-copy">
                    <span class="zap-brand-name">
                        {{ $company?->name ?? 'ZAPCODEX' }}
                    </span>
                    <span class="zap-brand-tag">FOOTWEAR</span>
                </span>

            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                @php
                    $user = auth()->user();
$moduleAccess = app(\App\Services\SubscriptionModuleAccess::class);
                @endphp

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    {{-- Dashboard --}}
                    @if($user && true && $user->hasPermission('DASHBOARD_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                    @endif

                    {{-- MASTER MANAGEMENT --}}
                    @if($user && (true || true) && $user->hasAnyPermission(['BRANCHES_VIEW', 'PRODUCTS_VIEW', 'PRODUCTS_CREATE', 'PRODUCTS_EDIT', 'PRODUCTS_DELETE']))
                        <li class="nav-header">MASTER MANAGEMENT</li>
                    @endif

                    {{-- Branch Management --}}
                    @if($user && true && $user->hasPermission('BRANCHES_VIEW'))
                        <li class="nav-item {{ request()->routeIs('branches.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-store"></i>
                                <p>Branch Management <i class="right fas fa-angle-right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('branches.index') }}"
                                       class="nav-link {{ request()->routeIs('branches.index') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>All Branches</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('branches.index') }}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Invoice Series (Select Branch)</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    {{-- Product Management --}}
                    @if($user && true && $user->hasAnyPermission(['PRODUCTS_VIEW', 'PRODUCTS_CREATE', 'PRODUCTS_EDIT', 'PRODUCTS_DELETE']))
                        <li class="nav-item {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'menu-open' : '' }}">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-shoe-prints"></i>
                                <p>Product Management <i class="right fas fa-angle-right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                @if($user->hasPermission('PRODUCTS_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('products.index') }}"
                                           class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>All Products</p>
                                        </a>
                                    </li>
                                @endif

                                @if($user->hasPermission('PRODUCTS_CREATE'))
                                    <li class="nav-item">
                                        <a href="{{ route('products.create') }}"
                                           class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Add Products</p>
                                        </a>
                                    </li>
                                @endif

                                @if($user->hasPermission('PRODUCTS_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('sizes.index') }}"
                                           class="nav-link {{ request()->routeIs('sizes.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Size Management</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('colours.index') }}"
                                           class="nav-link {{ request()->routeIs('colours.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Colour Management</p>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif


                    {{-- GST MANAGEMENT --}}
@if($user && $user->hasPermission('PRODUCTS_VIEW'))
    <li class="nav-item {{ request()->routeIs('gst.hsn.*', 'gst.tax-configuration.*') ? 'menu-open' : '' }}">
        <a href="#"
           class="nav-link {{ request()->routeIs('gst.hsn.*', 'gst.tax-configuration.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-file-invoice-dollar"></i>
            <p>GST Management <i class="right fas fa-angle-right"></i></p>
        </a>

        <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="{{ route('gst.hsn.index') }}"
                   class="nav-link {{ request()->routeIs('gst.hsn.*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>HSN Master</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('gst.tax-configuration.index') }}"
                   class="nav-link {{ request()->routeIs('gst.tax-configuration.*') ? 'active' : '' }}">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Tax Configuration</p>
                </a>
            </li>
        </ul>
    </li>
@endif

                    {{-- Categories, Brands & Units --}}
                    @if($user && true && $user->hasAnyPermission(['PRODUCTS_VIEW', 'PRODUCTS_CREATE']))
                        <li class="nav-item {{ request()->routeIs('categories.*', 'brands.*', 'units.*') ? 'menu-open' : '' }}">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('categories.*', 'brands.*', 'units.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tags"></i>
                                <p>Categories, Brands & Units <i class="right fas fa-angle-right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                @if($user->hasPermission('PRODUCTS_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('categories.index') }}"
                                           class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>All Categories</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('brands.index') }}"
                                           class="nav-link {{ request()->routeIs('brands.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>All Brands</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('units.index') }}"
                                           class="nav-link {{ request()->routeIs('units.index', 'units.edit') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>All Units</p>
                                        </a>
                                    </li>
                                @endif

                                @if($user->hasPermission('PRODUCTS_CREATE'))
                                    <li class="nav-item">
                                        <a href="{{ route('categories.create') }}"
                                           class="nav-link {{ request()->routeIs('categories.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Add Category</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('brands.create') }}"
                                           class="nav-link {{ request()->routeIs('brands.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Add Brand</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('units.create') }}"
                                           class="nav-link {{ request()->routeIs('units.create') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Add Unit</p>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    {{-- BARCODE MANAGEMENT --}}
<li class="nav-item">
    <a href="{{ route('barcodes.index') }}"
       class="nav-link {{ request()->routeIs('barcodes.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-barcode"></i>
        <p>Barcode Management</p>
    </a>
</li>

                    {{-- BUSINESS OPERATIONS --}}
                    @if($user && (true || true || true || true) && $user->hasAnyPermission(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW', 'PURCHASES_VIEW', 'SUPPLIERS_VIEW', 'CUSTOMERS_VIEW']))
                        <li class="nav-header">BUSINESS OPERATIONS</li>
                    @endif

                    {{-- Retail POS Billing --}}
                    @if($user && true && $user->hasPermission('RETAIL_POS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('retail-pos.index') }}"
                               class="nav-link {{ request()->routeIs('retail-pos.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <p>Retail POS Billing</p>
                            </a>
                        </li>
                    @endif

                    {{-- Wholesale Billing --}}
                    @if($user && true && $user->hasPermission('WHOLESALE_SALES_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('wholesale-sales.index') }}"
                               class="nav-link {{ request()->routeIs('wholesale-sales.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-invoice-dollar"></i>
                                <p>Wholesale Billing</p>
                            </a>
                        </li>
                    @endif

                    {{-- Purchase --}}
                    @if($user && true && $user->hasPermission('PURCHASES_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('purchases.index') }}"
                               class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cart-shopping"></i>
                                <p>Purchase</p>
                            </a>
                        </li>
                    @endif

                    {{-- Suppliers --}}
                    @if($user && true && $user->hasPermission('SUPPLIERS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('suppliers.index') }}"
                               class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-truck-field"></i>
                                <p>Suppliers</p>
                            </a>
                        </li>
                    @endif

                    {{-- Customers --}}
                    @if($user && true && $user->hasPermission('CUSTOMERS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}"
                               class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Customer Management</p>
                            </a>
                        </li>
                    @endif

                    {{-- Expense Management --}}
                    @if($user && true && $user->hasPermission('EXPENSES_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('expenses.index') }}"
                               class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-wallet"></i>
                                <p>Expense Management</p>
                            </a>
                        </li>
                    @endif

                    {{-- Sales History --}}
                    @if($user && (true || true) && $user->hasAnyPermission(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW']))
                        <li class="nav-item">
                            <a href="{{ route('sales.index') }}"
                               class="nav-link {{ request()->routeIs('sales.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-invoice"></i>
                                <p>Sales History</p>
                            </a>
                        </li>
                    @endif

                    {{-- Inventory Management --}}
                    @if($user && (true || true) && $user->hasAnyPermission(['INVENTORY_VIEW', 'TRANSFER_STOCK']))
                        <li class="nav-item {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'menu-open' : '' }}">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-boxes-stacked"></i>
                                <p>Inventory Management <i class="right fas fa-angle-right"></i></p>
                            </a>

                            <ul class="nav nav-treeview">
                                @if(true && $user->hasPermission('INVENTORY_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('inventory.stock.index') }}"
                                           class="nav-link {{ request()->routeIs('inventory.stock.index') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Branch-wise Stock</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('inventory.stock-movements.index') }}"
                                           class="nav-link {{ request()->routeIs('inventory.stock-movements.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Stock History</p>
                                        </a>
                                    </li>
                                @endif

                                @if(true && $user->hasPermission('TRANSFER_STOCK'))
                                    <li class="nav-item">
                                        <a href="{{ route('inventory.transfers.index') }}"
                                           class="nav-link {{ request()->routeIs('inventory.transfers.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Stock Transfers</p>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    {{-- REPORTS & SETTINGS --}}
                    @if($user && ((true && $user->hasPermission('REPORTS_VIEW')) || $user->hasAnyPermission(['COMPANY_SETTINGS_VIEW', 'COMPANY_SETTINGS_EDIT'])))
                        <li class="nav-header">REPORTS & SETTINGS</li>
                    @endif

                    {{-- Reports --}}
                    @if($user && true && $user->hasPermission('REPORTS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('reports.index') }}"
                               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-pie"></i>
                                <p>Reports</p>
                            </a>
                        </li>
                    @endif

                    {{-- STAFF & ROLE MANAGEMENT --}}
                    @if($user && (true || true) && $user->hasAnyPermission([
                        'USER_MANAGEMENT_VIEW',
                        'USER_MANAGEMENT_CREATE',
                        'ROLES_PERMISSIONS_VIEW',
                        'ROLES_PERMISSIONS_CREATE',
                        'ROLES_PERMISSIONS_EDIT',
                        'ROLES_PERMISSIONS_DELETE',
                        'ROLES_PERMISSIONS_MANAGE_PERMISSIONS',
                        'ACTIVITY_LOGS_VIEW'
                    ]))
                        <li class="nav-item staff-role-menu {{ request()->routeIs('staff.*', 'roles.*', 'approval-requests.*') ? 'menu-open' : '' }}">

                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>
                                    Staff & Role Management
                                    <i class="right fas fa-angle-right"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                {{-- User Management --}}
                                @if(true && $user->hasAnyPermission(['USER_MANAGEMENT_VIEW', 'USER_MANAGEMENT_CREATE']))
                                    <li class="nav-item">
                                        <a href="{{ route('staff.index') }}"
                                           class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>User Management</p>
                                        </a>
                                    </li>
                                @endif

                                {{-- Roles & Permissions --}}
                                @if(true && $user->hasAnyPermission([
                                    'ROLES_PERMISSIONS_VIEW',
                                    'ROLES_PERMISSIONS_CREATE',
                                    'ROLES_PERMISSIONS_EDIT',
                                    'ROLES_PERMISSIONS_DELETE',
                                    'ROLES_PERMISSIONS_MANAGE_PERMISSIONS'
                                ]))
                                    <li class="nav-item">
                                        <a href="{{ route('roles.index') }}"
                                           class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Roles & Permissions</p>
                                        </a>
                                    </li>
                                @endif

                                {{-- Approval Requests --}}
                                @if(true && $user->hasPermission('ACTIVITY_LOGS_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('approval-requests.index') }}"
                                           class="nav-link {{ request()->routeIs('approval-requests.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Approval Requests</p>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </li>
                    @endif

                    {{-- Activity Logs --}}
                    @if($user && true && $user->hasPermission('ACTIVITY_LOGS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('activity-logs.index') }}"
                               class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-history"></i>
                                <p>Activity Logs</p>
                            </a>
                        </li>
                    @endif

                    {{-- Session Management --}}
                    @if($user && true && $user->hasPermission('ACTIVITY_LOGS_VIEW'))
                        <li class="nav-item">
                            <a href="{{ route('session-management.index') }}"
                               class="nav-link {{ request()->routeIs('session-management.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-desktop"></i>
                                <p>Session Management</p>
                            </a>
                        </li>
                    @endif

                    {{-- System Settings --}}
                    @if($user && $user->hasAnyPermission([
                        'COMPANY_SETTINGS_VIEW',
                        'COMPANY_SETTINGS_EDIT',
                        'BACKUP_MANAGEMENT_VIEW'
                    ]))
                        <li class="nav-item {{ request()->routeIs('settings.*', 'backups.*') ? 'menu-open' : '' }}">
                            <a href="#"
                               class="nav-link {{ request()->routeIs('settings.*', 'backups.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-gear"></i>
                                <p>System Settings <i class="right fas fa-angle-right"></i></p>
                            </a>

                            

                            <ul class="nav nav-treeview">
                                @if($user->hasAnyPermission(['COMPANY_SETTINGS_VIEW', 'COMPANY_SETTINGS_EDIT']))
                                    <li class="nav-item">
                                        <a href="{{ route('settings.company.edit') }}"
                                           class="nav-link {{ request()->routeIs('settings.company.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Company Profile</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('settings.security') }}"
                                           class="nav-link {{ request()->routeIs('settings.security') ? 'active' : '' }}">
                                            <i class="fas fa-shield-alt nav-icon"></i>
                                            <p>Security</p>
                                        </a>
                                    </li>
                                @endif

                                {{-- Backup Management --}}
                                @if($user->hasPermission('BACKUP_MANAGEMENT_VIEW'))
                                    <li class="nav-item">
                                        <a href="{{ route('backups.index') }}"
                                           class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Backup Management</p>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                                                </li>
                    @endif

                    {{-- USER GUIDE --}}
                    <li class="nav-header">HELP & SUPPORT</li>

                    <li class="nav-item">
                        <a href="{{ asset('documents/user-guide.pdf') }}"
                           class="nav-link"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="nav-icon fas fa-book-open"></i>
                            <p>User Guide</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">

        @hasSection('page-title')
            <div class="app-content-header">
                <div class="container-fluid">
                    <h3 class="zap-page-heading mb-0">
                        @yield('page-title')
                    </h3>
                </div>
            </div>
        @endif

        <div class="app-content pt-3">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>
            Copyright &copy; {{ date('Y') }}
            {{ $company?->name ?? 'ZAPCODEX Footwear' }}.
        </strong>
        All rights reserved.
    </footer>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const loader = document.getElementById('zap-page-loader');

    if (!loader) return;

    let isLoading = false;

    function showLoader() {
        if (isLoading) return;

        isLoading = true;
        loader.classList.add('active');
        loader.setAttribute('aria-hidden', 'false');
    }

    function hideLoader() {
        isLoading = false;
        loader.classList.remove('active');
        loader.setAttribute('aria-hidden', 'true');
    }

    // Internal page navigation
    document.addEventListener('click', function (event) {

        const link = event.target.closest('a');

        if (!link) return;

        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            event.metaKey ||
            link.target ||
            link.hasAttribute('download') ||
            link.getAttribute('href')?.startsWith('#') ||
            link.getAttribute('href')?.startsWith('javascript:')
        ) {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (
            url.origin !== window.location.origin ||
            url.href === window.location.href
        ) {
            return;
        }

        showLoader();
    });

    // Form submissions
    document.addEventListener('submit', function (event) {

        if (!event.defaultPrevented) {
            showLoader();
        }

    });

    // Hide loader after browser back/forward navigation
    window.addEventListener('pageshow', function () {
        hideLoader();
    });

    // Hide loader when returning to the page
    window.addEventListener('focus', function () {
        hideLoader();
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('notificationWrapper');
    const trigger = document.getElementById('notificationTrigger');
    const dropdown = document.getElementById('notificationDropdown');
    const countBadge = document.getElementById('notificationCount');
    const subtitle = document.getElementById('notificationSubtitle');
    const list = document.getElementById('notificationList');
    const markAllButton = document.getElementById('markAllNotificationsRead');

    if (!wrapper || !trigger || !dropdown || !countBadge || !list) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const indexUrl = @json(route('notifications.index'));
    const markAllUrl = @json(route('notifications.read-all'));
    const readUrl = @json(url('/notifications'));

    function updateCount(count) {
        const unread = Number(count) || 0;

        countBadge.textContent = unread > 99 ? '99+' : unread;
        countBadge.hidden = unread === 0;

        if (subtitle) {
            subtitle.textContent = unread > 0
                ? unread + ' unread notification' + (unread === 1 ? '' : 's')
                : 'You are all caught up';
        }

        markAllButton.disabled = unread === 0;
        markAllButton.style.opacity = unread === 0 ? '.5' : '1';
    }

    function createNotification(item) {
        const row = document.createElement('div');
        row.className = 'notification-item ' + (item.is_read ? 'read' : 'unread');

        const dot = document.createElement('span');
        dot.className = 'notification-item-dot';

        const content = document.createElement('div');
        content.className = 'notification-item-content';

        const title = document.createElement('strong');
        title.textContent = item.title || 'Notification';

        const message = document.createElement('p');
        message.textContent = item.message || '';

        const time = document.createElement('small');
        time.textContent = item.created_at || '';

        content.append(title, message, time);
        row.append(dot, content);

        if (!item.is_read) {
            const readButton = document.createElement('button');
            readButton.type = 'button';
            readButton.className = 'notification-read-button';
            readButton.textContent = 'Mark read';

            readButton.addEventListener('click', function () {
                markOneAsRead(item.id);
            });

            row.appendChild(readButton);
        }

        return row;
    }

    async function loadNotifications() {
        try {
            const response = await fetch(indexUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('Unable to load notifications.');

            const data = await response.json();

            updateCount(data.unread_count);

            list.replaceChildren();

            if (!data.notifications || data.notifications.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'notification-empty';
                empty.textContent = 'No notifications yet.';
                list.appendChild(empty);
                return;
            }

            data.notifications.forEach(function (item) {
                list.appendChild(createNotification(item));
            });

        } catch (error) {
            list.textContent = 'Unable to load notifications. Please try again.';
        }
    }

    async function markOneAsRead(id) {
        try {
            const response = await fetch(
                readUrl + '/' + encodeURIComponent(id) + '/read',
                {
                    method: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                }
            );

            if (!response.ok) throw new Error('Unable to update notification.');

            const data = await response.json();
            updateCount(data.unread_count);
            await loadNotifications();

        } catch (error) {
            alert('Unable to mark this notification as read.');
        }
    }

    async function markAllAsRead() {
        if (markAllButton.disabled) return;

        markAllButton.disabled = true;

        try {
            const response = await fetch(markAllUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            if (!response.ok) throw new Error('Unable to update notifications.');

            const data = await response.json();
            updateCount(data.unread_count);
            await loadNotifications();

        } catch (error) {
            alert('Unable to mark notifications as read.');
            markAllButton.disabled = false;
        }
    }

    trigger.addEventListener('click', function () {
        const isOpening = dropdown.hidden;

        dropdown.hidden = !isOpening;
        trigger.setAttribute('aria-expanded', String(isOpening));

        if (isOpening) loadNotifications();
    });

    markAllButton.addEventListener('click', markAllAsRead);

    document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
            dropdown.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }
    });

       loadNotifications();

    // Refresh notifications automatically every 30 seconds
    setInterval(loadNotifications, 30000);
});
</script>
</body>
</html>










