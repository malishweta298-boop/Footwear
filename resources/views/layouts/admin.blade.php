<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | {{ $company?->name ?? 'ZAPCODEX Footwear' }}</title>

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
            --zap-border: rgba(141, 178, 218, .35);
            --zap-soft-shadow: 0 8px 28px rgba(18, 41, 74, .06);
            --zap-head: 'Outfit', system-ui, sans-serif;
            --zap-body: 'DM Sans', system-ui, sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body,
        .app-main {
            background: var(--zap-mist) !important;
            color: var(--zap-text);
            font-family: var(--zap-body);
        }

        body {
            min-width: 320px;
        }

        a {
            transition: color .2s ease, background .2s ease;
        }

        button,
        input,
        select,
        textarea {
            font-family: var(--zap-body);
        }

        /* =========================
           HEADER
        ========================= */

        .app-header.zap-header {
            min-height: 68px;
            background: #fff !important;
            border-bottom: 1px solid var(--zap-border);
            box-shadow: 0 5px 22px rgba(18, 41, 74, .045);
            padding: 0 12px;
            z-index: 1035;
        }

        .zap-header .container-fluid {
            min-height: 68px;
        }

        .zap-header .nav-link {
            color: var(--zap-navy-2);
        }

        .zap-header .nav-link:hover {
            color: var(--zap-blue);
        }

        .zap-header .nav-link:focus-visible,
        .zap-header button:focus-visible {
            outline: 2px solid var(--zap-blue);
            outline-offset: 3px;
        }

        .zap-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            max-width: 280px;
            padding: 7px 14px !important;
            border: 1px solid var(--zap-border);
            border-radius: 30px;
            background: var(--zap-mist);
            color: var(--zap-royal) !important;
            font-size: 12px;
            font-weight: 700;
        }

        .zap-header-company {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .zap-header-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            overflow: hidden;
            border-radius: 50%;
            background: #fff;
        }

        .zap-header-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            border-radius: 50%;
        }

        .zap-header-status {
            width: 7px;
            height: 7px;
            flex: none;
            border-radius: 50%;
            background: #4FB286;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .app-sidebar.zap-sidebar {
            background:
                radial-gradient(circle at 105% -5%, rgba(185, 208, 234, .25), transparent 42%),
                radial-gradient(circle at -15% 105%, rgba(141, 178, 218, .18), transparent 45%),
                linear-gradient(180deg, #1B406C 0%, #24507F 55%, #2B5E92 100%) !important;
            border-right: 0;
            box-shadow: 8px 0 30px -22px rgba(18, 41, 74, .8) !important;
        }

        .zap-sidebar .sidebar-brand {
            min-height: 86px;
            height: auto;
            padding: 17px 18px;
            background: transparent !important;
            border-bottom: 1px solid rgba(185, 208, 234, .2) !important;
        }

        .zap-sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 0 !important;
            text-decoration: none;
        }

        .zap-brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            min-width: 52px;
            overflow: hidden;
            padding: 0;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .25);
        }

        .zap-brand-logo img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: none;
            object-fit: cover;
            object-position: center;
            transform: scale(1.5);
            border-radius: 50%;
        }

        .zap-brand-mark {
            display: grid;
            place-items: center;
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(145deg, #fff, var(--zap-sky-md));
            color: var(--zap-royal);
            font-family: var(--zap-head);
            font-size: 24px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
        }

        .zap-brand-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }

        .zap-brand-name {
            overflow-wrap: anywhere;
            color: #fff;
            font-family: var(--zap-head);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .045em;
        }

        .zap-brand-tag {
            margin-top: 4px;
            color: var(--zap-sky-md);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .32em;
        }

        .zap-sidebar .sidebar-wrapper {
            padding: 8px 0 24px;
            scrollbar-width: thin;
            scrollbar-color: rgba(185, 208, 234, .4) transparent;
        }

        .zap-sidebar .sidebar-menu {
            padding-bottom: 12px;
        }

        .zap-sidebar .nav-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 22px 8px;
            color: var(--zap-sky-md);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .17em;
            white-space: nowrap;
        }

        .zap-sidebar .nav-header::after {
            content: "";
            flex: 1;
            border-top: 1px solid rgba(185, 208, 234, .24);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link,
        .zap-sidebar .sidebar-menu > .nav-link {
            display: flex;
            align-items: center;
            min-height: 46px;
            margin: 3px 11px;
            padding: 6px 10px;
            border-radius: 12px;
            color: rgba(255, 255, 255, .9);
            font-size: 13px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .zap-sidebar .sidebar-menu .nav-link p {
            min-width: 0;
            margin: 0;
            overflow: hidden;
            color: inherit;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .zap-sidebar .sidebar-menu .nav-link p .right {
            color: var(--zap-sky-md);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link .nav-icon,
        .zap-sidebar .sidebar-menu > .nav-link .nav-icon {
            display: grid;
            place-items: center;
            flex: 0 0 34px;
            width: 34px !important;
            height: 34px;
            margin: 0 11px 0 0 !important;
            border-radius: 10px;
            background: rgba(255, 255, 255, .12);
            color: var(--zap-sky-md);
            font-size: 13px;
            transition: background .2s ease, color .2s ease;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:hover,
        .zap-sidebar .sidebar-menu > .nav-link:hover {
            background: rgba(255, 255, 255, .13);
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

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active,
        .zap-sidebar .sidebar-menu > .nav-link.active {
            background: #fff !important;
            color: var(--zap-navy) !important;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .15);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active .nav-icon,
        .zap-sidebar .sidebar-menu > .nav-link.active .nav-icon {
            background: var(--zap-sky-lt);
            color: var(--zap-royal);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active p .right {
            color: var(--zap-blue);
        }

        /* Staff & Role parent remains neutral */
        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link,
        .zap-sidebar .sidebar-menu > .staff-role-menu.menu-open > .nav-link,
        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link.active {
            background: transparent !important;
            color: rgba(255, 255, 255, .9) !important;
            font-weight: 500 !important;
            box-shadow: none !important;
        }

        .zap-sidebar .sidebar-menu > .staff-role-menu > .nav-link .nav-icon {
            background: rgba(255, 255, 255, .12) !important;
            color: var(--zap-sky-md) !important;
        }

        .zap-sidebar .sidebar-menu .nav-treeview {
            margin: 2px 12px 8px 29px;
            padding: 4px 0 4px 12px;
            border-left: 1px solid rgba(185, 208, 234, .28);
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link {
            display: flex;
            align-items: center;
            min-height: 35px;
            margin: 2px 0;
            padding: 6px 10px;
            border-radius: 9px;
            background: transparent;
            color: rgba(255, 255, 255, .8);
            font-size: 12px;
            font-weight: 500;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link p {
            font-size: 12px;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link .nav-icon {
            display: inline-block;
            flex: none;
            width: auto !important;
            height: auto;
            margin: 0 10px 0 0 !important;
            background: transparent;
            color: var(--zap-sky-md);
            font-size: 7px;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link.active {
            background: rgba(255, 255, 255, .2) !important;
            color: #fff !important;
            font-weight: 700;
        }

        .zap-sidebar .sidebar-menu .nav-treeview .nav-link.active .nav-icon {
            color: #fff;
        }

        /* =========================
           PAGE CONTENT
        ========================= */

        .app-main {
            min-height: calc(100vh - 120px);
        }

        .app-content-header {
            padding: 22px 0 12px;
        }

        .zap-page-heading {
            margin: 0;
            color: var(--zap-navy);
            font-family: var(--zap-head);
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .app-content {
            padding-bottom: 28px;
        }

        /* =========================
           FOOTER
        ========================= */

        .app-footer {
            padding: 15px 20px;
            background: #fff !important;
            border-top: 1px solid var(--zap-border);
            color: var(--zap-muted);
            font-size: 12px;
        }

        .app-footer strong {
            color: var(--zap-navy-2);
            font-weight: 700;
        }

        /* =========================
           LOGOUT BUTTON
        ========================= */

        .zap-logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 17px;
            border: 0;
            border-radius: 30px;
            background: linear-gradient(145deg, var(--zap-blue), var(--zap-royal));
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 7px 16px rgba(36, 80, 127, .2);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .zap-logout-btn:hover {
            transform: translateY(-1px);
            color: #fff;
            box-shadow: 0 10px 20px rgba(36, 80, 127, .27);
        }

        /* =========================
           PROFILE DROPDOWN
        ========================= */

        .zap-profile-menu {
            position: relative;
        }

        .zap-profile-menu summary {
            list-style: none;
            cursor: pointer;
        }

        .zap-profile-menu summary::-webkit-details-marker {
            display: none;
        }

        .zap-profile-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid var(--zap-border);
            border-radius: 30px;
            background: var(--zap-mist);
            color: var(--zap-navy);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .zap-profile-trigger:hover {
            background: var(--zap-sky-lt);
        }

        .zap-profile-trigger > i:first-child {
            color: var(--zap-blue);
            font-size: 16px;
        }

        .zap-profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 1050;
            width: 290px;
            max-width: calc(100vw - 24px);
            padding: 17px;
            border: 1px solid var(--zap-border);
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 12px 32px rgba(18, 41, 74, .15);
        }

        .zap-profile-heading {
            margin-bottom: 10px;
            color: var(--zap-navy);
            font-family: var(--zap-head);
            font-size: 15px;
            font-weight: 700;
        }

        .zap-profile-row {
            padding: 9px 0;
            border-bottom: 1px solid var(--zap-mist);
        }

        .zap-profile-label {
            display: block;
            margin-bottom: 3px;
            color: var(--zap-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .zap-profile-value {
            display: block;
            overflow-wrap: anywhere;
            color: var(--zap-navy-2);
            font-size: 12px;
            font-weight: 600;
        }

        .zap-profile-status {
            color: #198754;
        }

        /* =========================
           NOTIFICATIONS
        ========================= */

        .notification-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .notification-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid var(--zap-sky-lt);
            border-radius: 50%;
            background: var(--zap-mist);
            color: var(--zap-royal);
            font-size: 15px;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .notification-link:hover {
            background: var(--zap-sky-lt);
            color: var(--zap-navy);
        }

        .notification-count {
            position: absolute;
            top: -4px;
            right: -5px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border: 2px solid #fff;
            border-radius: 20px;
            background: #DC3545;
            color: #fff;
            font-size: 9px;
            font-weight: 800;
        }

        .notification-count[hidden],
        .notification-dropdown[hidden] {
            display: none !important;
        }

        .notification-dropdown {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 1050;
            width: 350px;
            max-width: calc(100vw - 24px);
            overflow: hidden;
            border: 1px solid var(--zap-sky-lt);
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 14px 36px rgba(18, 41, 74, .16);
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 16px;
            border-bottom: 1px solid var(--zap-mist);
        }

        .notification-header strong {
            display: block;
            color: var(--zap-navy);
            font-size: 13px;
            font-weight: 800;
        }

        .notification-header span {
            display: block;
            margin-top: 3px;
            color: var(--zap-muted);
            font-size: 10px;
        }

        .notification-header button {
            padding: 5px 7px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: var(--zap-blue);
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .notification-header button:hover {
            background: var(--zap-mist);
        }

        .notification-list {
            max-height: 360px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            border-bottom: 1px solid #F0F4F8;
        }

        .notification-item:last-child {
            border-bottom: 0;
        }

        .notification-item.unread {
            background: #F4F8FD;
        }

        .notification-item-dot {
            flex: 0 0 8px;
            width: 8px;
            height: 8px;
            margin-top: 5px;
            border-radius: 50%;
            background: var(--zap-blue);
        }

        .notification-item.read .notification-item-dot {
            background: var(--zap-sky-lt);
        }

        .notification-item-content {
            flex: 1;
            min-width: 0;
        }

        .notification-item-content strong {
            display: block;
            color: var(--zap-navy-2);
            font-size: 11px;
            font-weight: 700;
        }

        .notification-item-content p {
            margin: 4px 0;
            color: #64748B;
            font-size: 11px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .notification-item-content small {
            color: #94A3B8;
            font-size: 9px;
        }

        .notification-read-button {
            padding: 3px;
            border: 0;
            background: transparent;
            color: var(--zap-blue);
            font-size: 9px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .notification-loading,
        .notification-empty {
            padding: 28px 16px;
            color: var(--zap-muted);
            font-size: 11px;
            text-align: center;
        }

        /* =========================
           GLOBAL PAGE LOADER
        ========================= */

        #zap-page-loader {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 999999;
            width: 100%;
            height: 3px;
            pointer-events: none;
            opacity: 0;
            transition: opacity .2s ease;
        }

        #zap-page-loader.active {
            opacity: 1;
        }

        #zap-page-loader .zap-loader-bar {
            width: 0;
            height: 100%;
            border-radius: 0 5px 5px 0;
            background: linear-gradient(90deg, var(--zap-royal), var(--zap-sky), var(--zap-blue));
            box-shadow: 0 0 10px rgba(63, 115, 173, .4);
        }

        #zap-page-loader.active .zap-loader-bar {
            width: 85%;
            animation: zap-loader-progress 1.5s ease-in-out infinite;
        }

        @keyframes zap-loader-progress {
            0% { width: 10%; margin-left: 0; }
            50% { width: 65%; margin-left: 20%; }
            100% { width: 10%; margin-left: 90%; }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 768px) {
            .app-header.zap-header {
                padding: 0 5px;
            }

            .zap-header-badge {
                max-width: 170px;
                padding: 5px 9px !important;
                font-size: 10px;
            }

            .zap-page-heading {
                font-size: 21px;
            }
        }

        @media (max-width: 576px) {
            .zap-header-badge {
                display: none;
            }

            .zap-brand-logo,
            .zap-brand-mark {
                flex-basis: 32px;
                width: 32px;
                height: 32px;
                min-width: 32px;
                font-size: 17px;
            }

            .zap-brand-name {
                font-size: 12px;
            }

            .zap-brand-tag {
                font-size: 8px;
            }

            .zap-profile-trigger {
                gap: 5px;
                padding: 8px 10px;
                font-size: 11px;
            }

            .zap-logout-btn {
                padding: 7px 10px;
                font-size: 10px;
            }

            .notification-link {
                width: 36px;
                height: 36px;
            }

            .notification-dropdown {
                position: fixed;
                top: 65px;
                right: 12px;
                width: 340px;
            }

            .zap-profile-dropdown {
                position: fixed;
                top: 65px;
                right: 12px;
            }

            .app-content-header {
                padding-top: 17px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

    <div id="zap-page-loader" aria-hidden="true">
        <div class="zap-loader-bar"></div>
    </div>

    <div class="app-wrapper">

        {{-- =========================
             HEADER
        ========================== --}}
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

                <ul class="navbar-nav ms-auto align-items-center gap-2">

                    {{-- Company identity --}}
                    <li class="nav-item">
                        <span class="nav-link zap-header-badge">
                            @if($company?->logo)
                                <span class="zap-header-logo">
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                         alt=""
                                         aria-hidden="true">
                                </span>
                            @else
                                <span class="zap-header-status"></span>
                            @endif

                            <span class="zap-header-company">
                                {{ $company?->name ?? 'ZAPCODEX Footwear' }}
                            </span>
                        </span>
                    </li>

                    {{-- Notifications --}}
                    <li class="nav-item">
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
                                    <div class="notification-loading">
                                        Loading notifications...
                                    </div>
                                </div>
                            </div>

                        </div>
                    </li>

                    @auth
                        @php
                            $profileUser = auth()->user();
                            $profileUser->loadMissing('roles');

                            $profileRoles = $profileUser->roles
                                ->pluck('role_name')
                                ->unique()
                                ->implode(', ');
                        @endphp

                        {{-- Admin profile --}}
                        <li class="nav-item">
                            <details class="zap-profile-menu">
                                <summary class="zap-profile-trigger">
                                    <i class="fas fa-user-circle"></i>
                                    <span>Admin</span>
                                    <i class="fas fa-chevron-down" style="font-size: 9px;"></i>
                                </summary>

                                <div class="zap-profile-dropdown">
                                    <div class="zap-profile-heading">
                                        Company Admin Profile
                                    </div>

                                    <div class="zap-profile-row">
                                        <span class="zap-profile-label">Account ID</span>
                                        <span class="zap-profile-value">
                                            #{{ $profileUser->id }}
                                        </span>
                                    </div>

                                    <div class="zap-profile-row">
                                        <span class="zap-profile-label">Name</span>
                                        <span class="zap-profile-value">
                                            {{ $profileUser->name }}
                                        </span>
                                    </div>

                                    <div class="zap-profile-row">
                                        <span class="zap-profile-label">Email</span>
                                        <span class="zap-profile-value">
                                            {{ $profileUser->email }}
                                        </span>
                                    </div>

                                    <div class="zap-profile-row">
                                        <span class="zap-profile-label">Role</span>
                                        <span class="zap-profile-value">
                                            {{ $profileRoles ?: 'No role assigned' }}
                                        </span>
                                    </div>

                                    <div class="zap-profile-row" style="border-bottom: none;">
                                        <span class="zap-profile-label">Status</span>
                                        <span class="zap-profile-value zap-profile-status">
                                            {{ $profileUser->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </details>
                        </li>

                        {{-- Logout --}}
                        <li class="nav-item ms-1">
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

        {{-- =========================
             SIDEBAR
        ========================== --}}
        <aside class="app-sidebar zap-sidebar shadow" data-bs-theme="dark">

            {{-- Company logo and name --}}
            <div class="sidebar-brand">
                <a href="{{ route('dashboard') }}" class="brand-link">

                    @if($company?->logo)
                        <span class="zap-brand-logo">
                            <img src="{{ asset('storage/' . $company->logo) }}"
                                 alt="{{ $company->name }} Logo">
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

                        {{-- DASHBOARD --}}
                        @if($user && $user->hasPermission('DASHBOARD_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}"
                                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-tachometer-alt"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>
                        @endif

                        {{-- MASTER MANAGEMENT --}}
                        @if($user && $user->hasAnyPermission([
                            'BRANCHES_VIEW',
                            'PRODUCTS_VIEW',
                            'PRODUCTS_CREATE',
                            'PRODUCTS_EDIT',
                            'PRODUCTS_DELETE'
                        ]))
                            <li class="nav-header">MASTER MANAGEMENT</li>
                        @endif

                        {{-- BRANCH MANAGEMENT --}}
                        @if($user && $user->hasPermission('BRANCHES_VIEW'))
                            <li class="nav-item {{ request()->routeIs('branches.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                   class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-store"></i>
                                    <p>
                                        Branch Management
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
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
                                        <a href="{{ route('branches.index') }}"
                                           class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Invoice Series (Select Branch)</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        {{-- PRODUCT MANAGEMENT --}}
                        @if($user && $user->hasAnyPermission([
                            'PRODUCTS_VIEW',
                            'PRODUCTS_CREATE',
                            'PRODUCTS_EDIT',
                            'PRODUCTS_DELETE'
                        ]))
                            <li class="nav-item {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                   class="nav-link {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-shoe-prints"></i>
                                    <p>
                                        Product Management
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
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
                                    <p>
                                        GST Management
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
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

                        {{-- CATEGORIES, BRANDS AND UNITS --}}
                        @if($user && $user->hasAnyPermission(['PRODUCTS_VIEW', 'PRODUCTS_CREATE']))
                            <li class="nav-item {{ request()->routeIs('categories.*', 'brands.*', 'units.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                   class="nav-link {{ request()->routeIs('categories.*', 'brands.*', 'units.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-tags"></i>
                                    <p>
                                        Categories, Brands & Units
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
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
                        @if($user && $user->hasAnyPermission([
                            'RETAIL_POS_VIEW',
                            'WHOLESALE_SALES_VIEW',
                            'PURCHASES_VIEW',
                            'SUPPLIERS_VIEW',
                            'CUSTOMERS_VIEW'
                        ]))
                            <li class="nav-header">BUSINESS OPERATIONS</li>
                        @endif

                        {{-- RETAIL POS --}}
                        @if($user && $user->hasPermission('RETAIL_POS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('retail-pos.index') }}"
                                   class="nav-link {{ request()->routeIs('retail-pos.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-cash-register"></i>
                                    <p>Retail POS Billing</p>
                                </a>
                            </li>
                        @endif

                        {{-- WHOLESALE BILLING --}}
                        @if($user && $user->hasPermission('WHOLESALE_SALES_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('wholesale-sales.index') }}"
                                   class="nav-link {{ request()->routeIs('wholesale-sales.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-file-invoice-dollar"></i>
                                    <p>Wholesale Billing</p>
                                </a>
                            </li>
                        @endif

                        {{-- PURCHASE --}}
                        @if($user && $user->hasPermission('PURCHASES_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('purchases.index') }}"
                                   class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-cart-shopping"></i>
                                    <p>Purchase</p>
                                </a>
                            </li>
                        @endif

                        {{-- SUPPLIERS --}}
                        @if($user && $user->hasPermission('SUPPLIERS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('suppliers.index') }}"
                                   class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-truck-field"></i>
                                    <p>Suppliers</p>
                                </a>
                            </li>
                        @endif

                        {{-- CUSTOMERS --}}
                        @if($user && $user->hasPermission('CUSTOMERS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('customers.index') }}"
                                   class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>Customer Management</p>
                                </a>
                            </li>
                        @endif

                        {{-- EXPENSES --}}
                        @if($user && $user->hasPermission('EXPENSES_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('expenses.index') }}"
                                   class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-wallet"></i>
                                    <p>Expense Management</p>
                                </a>
                            </li>
                        @endif

                        {{-- SALES HISTORY --}}
                        @if($user && $user->hasAnyPermission(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW']))
                            <li class="nav-item">
                                <a href="{{ route('sales.index') }}"
                                   class="nav-link {{ request()->routeIs('sales.index') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-file-invoice"></i>
                                    <p>Sales History</p>
                                </a>
                            </li>
                        @endif

                        {{-- INVENTORY MANAGEMENT --}}
                        @if($user && $user->hasAnyPermission(['INVENTORY_VIEW', 'TRANSFER_STOCK']))
                            <li class="nav-item {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                   class="nav-link {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-boxes-stacked"></i>
                                    <p>
                                        Inventory Management
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
                                </a>

                                <ul class="nav nav-treeview">
                                    @if($user->hasPermission('INVENTORY_VIEW'))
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

                                    @if($user->hasPermission('TRANSFER_STOCK'))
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

                        {{-- REPORTS AND SETTINGS --}}
                        @if($user && (
                            $user->hasPermission('REPORTS_VIEW') ||
                            $user->hasAnyPermission(['COMPANY_SETTINGS_VIEW', 'COMPANY_SETTINGS_EDIT'])
                        ))
                            <li class="nav-header">REPORTS & SETTINGS</li>
                        @endif

                        {{-- REPORTS --}}
                        @if($user && $user->hasPermission('REPORTS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('reports.index') }}"
                                   class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-chart-pie"></i>
                                    <p>Reports</p>
                                </a>
                            </li>
                        @endif

                        {{-- STAFF AND ROLE MANAGEMENT --}}
                        @if($user && $user->hasAnyPermission([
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

                                    @if($user->hasAnyPermission(['USER_MANAGEMENT_VIEW', 'USER_MANAGEMENT_CREATE']))
                                        <li class="nav-item">
                                            <a href="{{ route('staff.index') }}"
                                               class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                                                <i class="far fa-circle nav-icon"></i>
                                                <p>User Management</p>
                                            </a>
                                        </li>
                                    @endif

                                    @if($user->hasAnyPermission([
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

                                    @if($user->hasPermission('ACTIVITY_LOGS_VIEW'))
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

                        {{-- ACTIVITY LOGS --}}
                        @if($user && $user->hasPermission('ACTIVITY_LOGS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('activity-logs.index') }}"
                                   class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-history"></i>
                                    <p>Activity Logs</p>
                                </a>
                            </li>
                        @endif

                        {{-- SESSION MANAGEMENT --}}
                        @if($user && $user->hasPermission('ACTIVITY_LOGS_VIEW'))
                            <li class="nav-item">
                                <a href="{{ route('session-management.index') }}"
                                   class="nav-link {{ request()->routeIs('session-management.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-desktop"></i>
                                    <p>Session Management</p>
                                </a>
                            </li>
                        @endif

                        {{-- SYSTEM SETTINGS --}}
                        @if($user && $user->hasAnyPermission([
                            'COMPANY_SETTINGS_VIEW',
                            'COMPANY_SETTINGS_EDIT',
                            'BACKUP_MANAGEMENT_VIEW'
                        ]))
                            <li class="nav-item {{ request()->routeIs('settings.*', 'backups.*') ? 'menu-open' : '' }}">
                                <a href="#"
                                   class="nav-link {{ request()->routeIs('settings.*', 'backups.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-gear"></i>
                                    <p>
                                        System Settings
                                        <i class="right fas fa-angle-right"></i>
                                    </p>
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

                        {{-- HELP AND SUPPORT --}}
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

        {{-- =========================
             MAIN CONTENT
        ========================== --}}
        <main class="app-main">

            @hasSection('page-title')
                <div class="app-content-header">
                    <div class="container-fluid">
                        <h3 class="zap-page-heading">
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

        {{-- =========================
             FOOTER
        ========================== --}}
        <footer class="app-footer">
            <strong>
                Copyright &copy; {{ date('Y') }}
                {{ $company?->name ?? 'ZAPCODEX Footwear' }}.
            </strong>
            All rights reserved.
        </footer>

    </div>

    {{-- =========================
         PAGE LOADER SCRIPT
    ========================== --}}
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

            document.addEventListener('submit', function (event) {
                if (!event.defaultPrevented) {
                    showLoader();
                }
            });

            window.addEventListener('pageshow', hideLoader);
            window.addEventListener('focus', hideLoader);
        });
    </script>

    {{-- =========================
         NOTIFICATION SCRIPT
    ========================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('notificationWrapper');
            const trigger = document.getElementById('notificationTrigger');
            const dropdown = document.getElementById('notificationDropdown');
            const countBadge = document.getElementById('notificationCount');
            const subtitle = document.getElementById('notificationSubtitle');
            const list = document.getElementById('notificationList');
            const markAllButton = document.getElementById('markAllNotificationsRead');

            if (!wrapper || !trigger || !dropdown || !countBadge || !list || !markAllButton) {
                return;
            }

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
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load notifications.');
                    }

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

                    if (!response.ok) {
                        throw new Error('Unable to update notification.');
                    }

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

                    if (!response.ok) {
                        throw new Error('Unable to update notifications.');
                    }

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

                if (isOpening) {
                    loadNotifications();
                }
            });

            markAllButton.addEventListener('click', markAllAsRead);

            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target)) {
                    dropdown.hidden = true;
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });

            loadNotifications();

            // Refresh notification count every 30 seconds.
            window.setInterval(loadNotifications, 30000);
        });
    </script>

</body>
</html>