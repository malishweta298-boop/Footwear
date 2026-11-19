
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | ZAPCODEX Footwear</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --zap-navy: #102542;
            --zap-sapphire: #1E3A5F;
            --zap-champagne: #D8C3A5;
            --zap-ivory: #FAF8F5;
            --zap-brass: #C79C5A;
            --zap-card: #FFFFFF;
            --zap-text: #102542;
            --zap-muted: rgba(16, 37, 66, 0.62);
            --zap-border: rgba(216, 195, 165, 0.65);
            --zap-brass-soft: rgba(199, 156, 90, 0.16);
            --zap-sapphire-soft: rgba(30, 58, 95, 0.09);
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
            background: var(--zap-ivory) !important;
            color: var(--zap-text);
        }

        /* Header */
        .app-header.zap-header {
            background: var(--zap-card) !important;
            border-bottom: 1px solid var(--zap-border);
            box-shadow: none;
        }

        .zap-header .nav-link {
            color: var(--zap-navy);
        }

        .zap-header a.nav-link:hover {
            color: var(--zap-sapphire);
        }

        .zap-header a.nav-link:focus-visible {
            outline: 2px solid var(--zap-brass);
            outline-offset: 2px;
            border-radius: 6px;
        }

        .zap-header-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: 5px 12px;
            border-radius: 20px;
            background: var(--zap-sapphire-soft);
            color: var(--zap-sapphire) !important;
            font-size: 12px;
            font-weight: 600;
        }

        .zap-header-badge i {
            color: var(--zap-brass);
            font-size: 8px;
        }

        .zap-user-name {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .zap-logout-btn {
            background: var(--zap-navy);
            color: var(--zap-champagne);
            border: 1px solid var(--zap-navy);
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .zap-logout-btn:hover {
            background: var(--zap-sapphire);
            color: #fff;
            border-color: var(--zap-sapphire);
        }

        .zap-logout-btn:focus-visible {
            outline: 2px solid var(--zap-brass);
            outline-offset: 3px;
        }

        /* Page heading */
        .zap-page-heading {
            font-size: 25px;
            font-weight: 700;
            color: var(--zap-navy);
        }

        /* Sidebar */
        .app-sidebar.zap-sidebar {
            background: linear-gradient(
                180deg,
                var(--zap-navy) 0%,
                var(--zap-sapphire) 100%
            ) !important;
            border-right: 1px solid rgba(216, 195, 165, 0.10);
            box-shadow: none !important;
        }

        .zap-sidebar .sidebar-brand {
            height: auto;
            padding: 20px 20px 18px;
            background: transparent !important;
            border-bottom: 1px solid rgba(216, 195, 165, 0.18) !important;
        }

        .zap-sidebar .brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 !important;
            text-decoration: none;
        }

        .zap-brand-mark {
            width: 42px;
            height: 42px;
            flex: none;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--zap-brass);
            color: var(--zap-navy);
            font-size: 20px;
            font-weight: 700;
        }

        .zap-brand-copy {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .zap-brand-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .2em;
            color: var(--zap-ivory);
        }

        .zap-brand-tag {
            margin-top: 3px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .3em;
            color: var(--zap-brass);
        }

        /* Sidebar section headers */
        .zap-sidebar .nav-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 22px 8px;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .2em;
            color: var(--zap-champagne);
            background: transparent;
        }

        .zap-sidebar .nav-header::after {
            content: "";
            flex: 1;
            border-top: 1px solid rgba(216, 195, 165, 0.2);
        }

        /* Sidebar links */
        .zap-sidebar .sidebar-menu > .nav-item > .nav-link {
            display: flex;
            align-items: center;
            margin: 3px 12px;
            padding: 8px 10px;
            border-radius: 10px;
            color: rgba(250, 248, 245, 0.84);
            font-size: 13.5px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease;
        }

        .zap-sidebar .sidebar-menu .nav-link p {
            margin: 0;
            font-size: 13.5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .zap-sidebar .sidebar-menu .nav-icon {
            width: 34px !important;
            height: 34px;
            margin: 0 12px 0 0 !important;
            flex: none;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: rgba(216, 195, 165, 0.10);
            color: var(--zap-brass);
            font-size: 13px;
            transition: background .2s ease, color .2s ease;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:hover {
            background: rgba(216, 195, 165, 0.10);
            color: var(--zap-ivory);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:hover .nav-icon {
            background: rgba(199, 156, 90, 0.28);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link:focus-visible {
            outline: 2px solid var(--zap-brass);
            outline-offset: 1px;
        }

        /* Active sidebar link */
        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active {
            background: var(--zap-brass) !important;
            color: var(--zap-navy) !important;
            font-weight: 700;
            box-shadow: 0 8px 18px -10px rgba(0, 0, 0, 0.6);
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active p {
            font-weight: 700;
        }

        .zap-sidebar .sidebar-menu > .nav-item > .nav-link.active .nav-icon {
            background: rgba(16, 37, 66, 0.16);
            color: var(--zap-navy);
        }

        .zap-sidebar .sidebar-wrapper {
            padding-bottom: 20px;
            scrollbar-width: thin;
            scrollbar-color: rgba(216, 195, 165, 0.3) transparent;
        }

        /* Footer */
        .app-footer {
            background: var(--zap-card) !important;
            border-top: 1px solid var(--zap-border);
            color: var(--zap-muted);
            font-size: 13px;
        }

        .app-footer strong {
            color: var(--zap-navy);
        }

        @media (max-width: 576px) {
            .zap-header-badge {
                display: none;
            }

            .zap-user-name {
                font-size: 12px;
            }

            .zap-logout-btn {
                padding: 6px 10px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .zap-sidebar .sidebar-menu .nav-link,
            .zap-sidebar .sidebar-menu .nav-icon,
            .zap-logout-btn {
                transition: none;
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
                        <i class="fas fa-circle"></i>
                        ZAPCODEX Footwear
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
                        <form action="{{ route('logout') }}"
                              method="POST"
                              class="m-0">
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
                <span class="zap-brand-mark">Z</span>

                <span class="zap-brand-copy">
                    <span class="zap-brand-name">ZAPCODEX</span>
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
                    
<!-- Branch Management -->
<li class="nav-item {{ request()->routeIs('branches.*') || request()->is('inventory/*') || request()->is('reports/*') ? 'menu-open' : '' }}">
    <a href="#"
       class="nav-link {{ request()->routeIs('branches.*') || request()->is('inventory/*') || request()->is('reports/*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-store"></i>
        <p>
            Branch Management
            <i class="right fas fa-angle-left"></i>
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

        <li class="nav-item">
            <a href="{{ url('/inventory/stock') }}"
               class="nav-link {{ request()->is('inventory/stock') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Branch-wise Stock</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('/inventory/stock-movements') }}"
               class="nav-link {{ request()->is('inventory/stock-movements') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Stock Movements</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('/inventory/transfers') }}"
               class="nav-link {{ request()->is('inventory/transfers*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Stock Transfers</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('/reports/sales') }}"
               class="nav-link {{ request()->is('reports/sales*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Branch-wise Sales</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('/reports/expenses') }}"
               class="nav-link {{ request()->is('reports/expenses*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Branch-wise Expenses</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ url('/reports/branches') }}"
               class="nav-link {{ request()->is('reports/branches*') ? 'active' : '' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>Branch Reports Dashboard</p>
            </a>
        </li>

    </ul>
</li>


                    <!-- Product Management -->
                 
<!-- Product Management -->
<li class="nav-item {{ request()->routeIs('products.*') ? 'menu-open' : '' }}">
    <a href="#"
       class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shoe-prints"></i>
        <p>
            Product Management
            <i class="right fas fa-angle-left"></i>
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

    </ul>
</li>


                    <!-- Categories and Brands -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Categories & Brands</p>
                        </a>
                    </li>

                    <!-- Barcode Management -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-barcode"></i>
                            <p>Barcode Management</p>
                        </a>
                    </li>

                    <li class="nav-header">BUSINESS OPERATIONS</li>

                    <!-- Retail POS -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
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
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-cart-shopping"></i>
                            <p>Purchase Management</p>
                        </a>
                    </li>

                    <!-- Inventory Management -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-boxes-stacked"></i>
                            <p>Inventory Management</p>
                        </a>
                    </li>

                    <li class="nav-header">REPORTS & SETTINGS</li>

                    <!-- Reports -->
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Reports & Analytics</p>
                        </a>
                    </li>

                    <!-- System Settings -->
                    <li class="nav-item">
                        <a href="{{ route('settings.company.edit') }}"
                           class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-gear"></i>
                            <p>
                                System Settings
                                <i class="right fas fa-angle-left"></i>
                            </p>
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
            ZAPCODEX Footwear.
        </strong>
        All rights reserved.
    </footer>

</div>

</body>
</html>
