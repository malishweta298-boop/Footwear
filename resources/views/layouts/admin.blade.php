
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | {{ $company?->name ?? 'ZAPCODEX Footwear' }}</title>

    @if($company?->logo)
        <link rel="icon" href="{{ asset('storage/' . $company->logo) }}">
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

        .zap-brand-logo {
            width: 64px;
            height: 52px;
            min-width: 64px;
            max-width: 150px;
            flex: 0 1 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
            background: #FFFFFF;
            padding: 4px;
            box-shadow: 0 10px 20px -10px rgba(0, 0, 0, .35);
        }

        .zap-brand-logo img {
            display: block;
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            object-position: center;
        }

        .zap-header-logo {
            width: 22px;
            height: 22px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 5px;
            background: #FFFFFF;
            padding: 2px;
        }

        .zap-header-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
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

            .zap-brand-logo {
                width: 54px;
                min-width: 54px;
                max-width: 100px;
                height: 46px;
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
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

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

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MASTER MANAGEMENT</li>

                    <!-- Branch Management -->
<li class="nav-item {{ request()->routeIs('branches.*') ? 'menu-open' : '' }}">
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

                    <!-- Product Management -->
                    <li class="nav-item {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ request()->routeIs('products.*', 'sizes.*', 'colours.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shoe-prints"></i>
                            <p>
                                Product Management
                                  <i class="right fas fa-angle-right "></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('products.index') }}"
                                   class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Products</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('products.create') }}"
                                   class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Products</p>
                                </a>
                            </li>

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

                        </ul>
                    </li>

                    <!-- Categories, Brands & Units -->
                    <li class="nav-item {{ request()->routeIs('categories.*') || request()->routeIs('brands.*') || request()->routeIs('units.*') ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ request()->routeIs('categories.*') || request()->routeIs('brands.*') || request()->routeIs('units.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>
                                Categories, Brands & Units
                                  <i class="right fas fa-angle-right "></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('categories.index') }}"
                                   class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Categories</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('categories.create') }}"
                                   class="nav-link {{ request()->routeIs('categories.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Category</p>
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
                                <a href="{{ route('brands.create') }}"
                                   class="nav-link {{ request()->routeIs('brands.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Brand</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('units.index') }}"
                                   class="nav-link {{ request()->routeIs('units.index', 'units.edit') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>All Units</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('units.create') }}"
                                   class="nav-link {{ request()->routeIs('units.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add Unit</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <!-- Barcode Management -->
                    <li class="nav-item">
                        <a href="{{ route('barcodes.index') }}"
                           class="nav-link {{ request()->routeIs('barcodes.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-barcode"></i>
                            <p>Barcode Management</p>
                        </a>
                    </li>

                    <li class="nav-header">BUSINESS OPERATIONS</li>

                    <!-- Retail POS Billing -->
                    <li class="nav-item">
                        <a href="{{ route('retail-pos.index') }}"
                           class="nav-link {{ request()->routeIs('retail-pos.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>Retail POS Billing</p>
                        </a>
                    </li>

                    <!-- Wholesale Billing -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Wholesale Billing</p>
                        </a>
                    </li>

                    <!-- Purchase Management -->
                    <li class="nav-item">
                        <a href="{{ route('purchases.index') }}"
                           class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cart-shopping"></i>
                            <p>Purchase</p>
                        </a>
                    </li>

                    <!-- Supplier Management -->
                    <li class="nav-item">
                        <a href="{{ route('suppliers.index') }}"
                           class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-truck-field"></i>
                            <p>Suppliers</p>
                        </a>
                    </li>

                    <!-- Customer Management -->
                    <li class="nav-item">
                        <a href="{{ route('customers.index') }}"
                           class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Customer Management</p>
                        </a>
                    </li>

                    <!-- Sales History -->
                    <li class="nav-item">
                        <a href="{{ route('sales.index') }}"
                           class="nav-link {{ request()->routeIs('sales.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Sales History</p>
                        </a>
                    </li>

                    <!-- INVENTORY MANAGEMENT -->
<li class="nav-item has-treeview {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'menu-open' : '' }}">

    <a href="#"
       class="nav-link {{ request()->routeIs('inventory.stock.*', 'inventory.stock-movements.*', 'inventory.transfers.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-boxes-stacked"></i>
        <p>
            Inventory Management
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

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

        <li class="nav-item">
            <a href="{{ route('inventory.transfers.index') }}"
               class="nav-link {{ request()->routeIs('inventory.transfers.*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Stock Transfers</p>
            </a>
        </li>

    </ul>
</li>

                    <li class="nav-header">REPORTS & SETTINGS</li>

                   
<!-- REPORTS -->
<li class="nav-item has-treeview {{ request()->routeIs('reports.*') ? 'menu-open' : '' }}">

    <a href="#" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-chart-pie"></i>
        <p>
            Reports
               <i class="right fas fa-angle-right "></i>
        </p>
    </a>

    <ul class="nav nav-treeview">

        <!-- SALES REPORTS -->
        <li class="nav-item">
            <a href="{{ route('reports.sales.index') }}"
               class="nav-link {{ request()->routeIs('reports.sales.*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Sales Reports</p>
            </a>
        </li>

       
        <!-- INVENTORY REPORTS -->
        <li class="nav-item has-treeview {{ request()->routeIs('reports.expenses.*', 'reports.branches.*', 'reports.inventory.*') ? 'menu-open' : '' }}">

            <a href="#"
               class="nav-link {{ request()->routeIs('reports.expenses.*', 'reports.branches.*', 'reports.inventory.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-boxes-stacked"></i>
                <p>
                    Inventory Reports
                    <i class="right fas fa-angle-right"></i>
                </p>
            </a>

            <ul class="nav nav-treeview">

                <!-- EXPENSE REPORTS -->
                <li class="nav-item">
                    <a href="{{ route('reports.expenses.index') }}"
                       class="nav-link {{ request()->routeIs('reports.expenses.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Expense Reports</p>
                    </a>
                </li>

                <!-- BRANCH REPORTS -->
                <li class="nav-item">
                    <a href="{{ route('reports.branches.index') }}"
                       class="nav-link {{ request()->routeIs('reports.branches.*') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Branch Reports Dashboard</p>
                    </a>
                </li>

                <!-- STOCK DISTRIBUTION -->
                <li class="nav-item">
                    <a href="{{ route('reports.inventory.stock-distribution') }}"
                       class="nav-link {{ request()->routeIs('reports.inventory.stock-distribution') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Stock Distribution</p>
                    </a>
                </li>

<!-- STOCK EXCEPTIONS -->
<li class="nav-item">
    <a href="{{ route('reports.inventory.stock-exceptions') }}"
       class="nav-link {{ request()->routeIs('reports.inventory.stock-exceptions') ? 'active' : '' }}">
        <i class="fas fa-exclamation-triangle nav-icon"></i>
        <p>Stock Exceptions</p>
    </a>
</li>


            </ul>
        </li>


        <!-- PURCHASE REPORTS -->
        <li class="nav-item has-treeview
            {{ request()->routeIs('reports.purchases.*') ? 'menu-open' : '' }}">

            <a href="#"
               class="nav-link {{ request()->routeIs('reports.purchases.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-shopping-cart"></i>
                <p>
                    Purchase Reports
                <i class="right fas fa-angle-right "></i>
                </p>
            </a>

            <ul class="nav nav-treeview">

                <!-- PURCHASE REGISTER -->
                <li class="nav-item">
                    <a href="{{ route('reports.purchases.index') }}"
                       class="nav-link {{ request()->routeIs('reports.purchases.index') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Purchase Register</p>
                    </a>
                </li>

                <!-- SUPPLIER-WISE PURCHASE -->
                <li class="nav-item">
                    <a href="{{ route('reports.purchases.supplier-wise') }}"
                       class="nav-link {{ request()->routeIs('reports.purchases.supplier-wise') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Supplier-wise Purchase</p>
                    </a>
                </li>

                <!-- PURCHASE RETURNS -->
                <li class="nav-item">
                    <a href="{{ route('reports.purchases.returns') }}"
                       class="nav-link {{ request()->routeIs('reports.purchases.returns') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Purchase Return Report</p>
                    </a>
                </li>

                <!-- PENDING SUPPLIER PAYMENTS -->
                <li class="nav-item">
                    <a href="{{ route('reports.purchases.pending-payments') }}"
                       class="nav-link {{ request()->routeIs('reports.purchases.pending-payments') ? 'active' : '' }}">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Pending Supplier Payments</p>
                    </a>
                </li>

            </ul>
        </li>

    </ul>
</li>


                    <!-- System Settings -->
                    <li class="nav-item {{ request()->routeIs('settings.*') ? 'menu-open' : '' }}">
                        <a href="#"
                           class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-gear"></i>
                            <p>
                                System Settings
                                   <i class="right fas fa-angle-right "></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('settings.company.edit') }}"
                                   class="nav-link {{ request()->routeIs('settings.company.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Company Profile</p>
                                </a>
                            </li>
                        </ul>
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

</body>
</html>
