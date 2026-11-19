@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

@php
    $zapNow   = now('Asia/Kolkata');
    $zapHour  = (int) $zapNow->format('G');
    $greeting = $zapHour < 12 ? 'Good morning' : ($zapHour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<style>
    /* ============================================================
       ZAPCODEX Dashboard · Sapphire Lounge palette
       #102542 midnight navy · #1E3A5F sapphire · #D8C3A5 champagne
       #FAF8F5 ivory · #C79C5A brass
       ============================================================ */
    .zap-dashboard {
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
        --zap-hero-line: rgba(216, 195, 165, 0.20);
        color: var(--zap-text);
    }

    /* ---------- Hero ---------- */
    .zap-dashboard .zap-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        border-radius: 16px;
        background: linear-gradient(125deg, var(--zap-navy) 0%, var(--zap-navy) 45%, var(--zap-sapphire) 100%);
        color: var(--zap-ivory);
        box-shadow: 0 20px 36px -24px rgba(16, 37, 66, 0.8);
    }

    .zap-dashboard .zap-hero::before,
    .zap-dashboard .zap-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        border: 1px solid rgba(199, 156, 90, 0.34);
    }

    .zap-dashboard .zap-hero::before { width: 340px; height: 340px; right: -90px; top: -170px; }
    .zap-dashboard .zap-hero::after  { width: 210px; height: 210px; right: 90px;  top: -120px; }

    .zap-dashboard .zap-hero-mark {
        position: absolute;
        right: 34px;
        bottom: 96px;
        font-size: 96px;
        line-height: 1;
        color: rgba(216, 195, 165, 0.07);
        pointer-events: none;
    }

    .zap-dashboard .zap-hero-top {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 28px 32px 22px;
    }

    .zap-dashboard .zap-hero-eyebrow {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .24em;
        text-transform: uppercase;
        color: var(--zap-brass);
    }

    .zap-dashboard .zap-hero-eyebrow::before {
        content: "";
        width: 30px;
        border-top: 2px solid var(--zap-brass);
    }

    .zap-dashboard .zap-hero-title {
        margin: 0 0 6px;
        font-size: clamp(1.5rem, 2.5vw, 2.05rem);
        font-weight: 700;
        line-height: 1.2;
        color: var(--zap-ivory);
    }

    .zap-dashboard .zap-hero-title span { color: var(--zap-champagne); font-weight: 500; }

    .zap-dashboard .zap-hero-sub {
        margin: 0 0 16px;
        max-width: 560px;
        font-size: 14px;
        line-height: 1.55;
        color: rgba(250, 248, 245, 0.74);
    }

    .zap-dashboard .zap-hero-links { display: flex; flex-wrap: wrap; gap: 10px; }

    .zap-dashboard .zap-hero-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border: 1px solid rgba(199, 156, 90, 0.7);
        border-radius: 999px;
        color: var(--zap-ivory);
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }

    .zap-dashboard .zap-hero-link i { color: var(--zap-brass); transition: color .2s ease; }

    .zap-dashboard .zap-hero-link:hover,
    .zap-dashboard .zap-hero-link:focus-visible {
        background: var(--zap-brass);
        color: var(--zap-navy);
        text-decoration: none;
        outline: none;
    }

    .zap-dashboard .zap-hero-link:hover i,
    .zap-dashboard .zap-hero-link:focus-visible i { color: var(--zap-navy); }

    .zap-dashboard .zap-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border: 1px solid rgba(216, 195, 165, 0.38);
        border-radius: 999px;
        background: rgba(250, 248, 245, 0.07);
        color: var(--zap-champagne);
        font-size: 12.5px;
        font-weight: 500;
        letter-spacing: .03em;
    }

    .zap-dashboard .zap-date-pill i { color: var(--zap-brass); }

    /* Hero metric strip */
    .zap-dashboard .zap-hero-strip {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        border-top: 1px solid var(--zap-hero-line);
        background: rgba(30, 58, 95, 0.45);
    }

    .zap-dashboard .zap-hero-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 22px;
        border-left: 1px solid var(--zap-hero-line);
    }

    .zap-dashboard .zap-hero-stat:first-child { border-left: 0; }

    .zap-dashboard .zap-hero-stat-icon {
        width: 36px;
        height: 36px;
        flex: none;
        display: grid;
        place-items: center;
        border-radius: 9px;
        background: rgba(199, 156, 90, 0.24);
        color: var(--zap-champagne);
        font-size: 14px;
    }

    .zap-dashboard .zap-hero-stat-label {
        display: block;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: rgba(216, 195, 165, 0.78);
    }

    .zap-dashboard .zap-hero-stat-value {
        display: block;
        margin-top: 2px;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.2;
        color: var(--zap-ivory);
    }

    /* ---------- KPI cards ---------- */
    .zap-dashboard .stat-card {
        position: relative;
        overflow: hidden;
        height: 100%;
        padding: 20px;
        background: var(--zap-card);
        border: 1px solid var(--zap-border);
        border-radius: 12px;
        transition: 0.2s ease;
    }

    .zap-dashboard .stat-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 3px;
        background: var(--zap-brass);
    }

    .zap-dashboard .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(16, 37, 66, 0.14);
    }

    .zap-dashboard .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--zap-sapphire-soft);
        color: var(--zap-sapphire);
        font-size: 21px;
    }

    .zap-dashboard .stat-label {
        margin-bottom: 8px;
        font-size: 13px;
        color: var(--zap-muted);
    }

    .zap-dashboard .stat-value {
        margin-bottom: 0;
        font-size: 23px;
        font-weight: 700;
        color: var(--zap-navy);
    }

    /* Featured card */
    .zap-dashboard .stat-card.is-featured {
        background: linear-gradient(135deg, var(--zap-sapphire) 0%, var(--zap-navy) 100%);
        border-color: var(--zap-navy);
    }

    .zap-dashboard .stat-card.is-featured .stat-label { color: rgba(250, 248, 245, 0.75); }
    .zap-dashboard .stat-card.is-featured .stat-value { color: var(--zap-ivory); }
    .zap-dashboard .stat-card.is-featured .stat-icon {
        background: rgba(199, 156, 90, 0.22);
        color: var(--zap-brass);
    }

    /* Attention icon (low stock) */
    .zap-dashboard .stat-card .stat-icon.is-alert {
        background: var(--zap-brass-soft);
        color: var(--zap-brass);
    }

    /* ---------- Panels ---------- */
    .zap-dashboard .dashboard-card {
        height: 100%;
        overflow: hidden;
        background: var(--zap-card);
        border: 1px solid var(--zap-border);
        border-radius: 12px;
    }

    .zap-dashboard .dashboard-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px 20px;
        border-bottom: 1px solid var(--zap-border);
    }

    .zap-dashboard .dashboard-card-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--zap-navy);
    }

    .zap-dashboard .head-icon { color: var(--zap-brass); }

    .zap-dashboard .gold-label {
        padding: 5px 10px;
        border-radius: 20px;
        background: var(--zap-brass-soft);
        color: var(--zap-navy);
        font-size: 11px;
        font-weight: 600;
    }

    .zap-dashboard .zap-anchor { scroll-margin-top: 90px; }

    /* ---------- Tables ---------- */
    .zap-dashboard .table {
        --bs-table-bg: transparent;
        --bs-table-hover-bg: rgba(199, 156, 90, 0.12);
        margin-bottom: 0;
        font-size: 13px;
    }

    .zap-dashboard .table thead th {
        background: var(--zap-ivory);
        color: var(--zap-navy);
        font-weight: 600;
        border-bottom: 1px solid var(--zap-border);
        white-space: nowrap;
    }

    .zap-dashboard .table td {
        vertical-align: middle;
        color: var(--zap-text);
        border-color: var(--zap-border);
    }

    .zap-dashboard .table td.fw-bold { color: var(--zap-sapphire); }

    .zap-dashboard .empty-message {
        padding: 25px;
        text-align: center;
        color: var(--zap-muted);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .zap-dashboard .zap-hero-strip { grid-template-columns: repeat(3, 1fr); }
        .zap-dashboard .zap-hero-stat { border-left: 1px solid var(--zap-hero-line); }
        .zap-dashboard .zap-hero-stat:nth-child(3n+1) { border-left: 0; }
        .zap-dashboard .zap-hero-stat:nth-child(n+4) { border-top: 1px solid var(--zap-hero-line); }
        .zap-dashboard .zap-hero-mark { display: none; }
    }

    @media (max-width: 575.98px) {
        .zap-dashboard .zap-hero-top { padding: 22px 20px 18px; }
        .zap-dashboard .zap-hero-strip { grid-template-columns: repeat(2, 1fr); }
        .zap-dashboard .zap-hero-stat { padding: 14px 16px; }
        .zap-dashboard .zap-hero-stat:nth-child(3n+1) { border-left: 1px solid var(--zap-hero-line); }
        .zap-dashboard .zap-hero-stat:nth-child(odd) { border-left: 0; }
        .zap-dashboard .zap-hero-stat:nth-child(n+3) { border-top: 1px solid var(--zap-hero-line); }
        .zap-dashboard .stat-value { font-size: 20px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .zap-dashboard .stat-card,
        .zap-dashboard .zap-hero-link { transition: none; }
        .zap-dashboard .stat-card:hover { transform: none; }
    }
</style>

<div class="container-fluid zap-dashboard">

    {{-- Hero --}}
    <section class="zap-hero">
        <i class="fas fa-shoe-prints zap-hero-mark"></i>

        <div class="zap-hero-top">
            <div>
                <p class="zap-hero-eyebrow">ZAPCODEX Footwear Management</p>
                <h3 class="zap-hero-title">
                    {{ $greeting }}@auth<span>, {{ auth()->user()->name }}</span>@endauth
                </h3>
                <p class="zap-hero-sub">
                    Welcome to ZAPCODEX Footwear Management Software. Here is your business at a glance.
                </p>

                <div class="zap-hero-links">
                    <a href="#recent-sales" class="zap-hero-link">
                        <i class="fas fa-receipt"></i> Recent Sales
                    </a>
                    <a href="#recent-purchases" class="zap-hero-link">
                        <i class="fas fa-truck-loading"></i> Recent Purchases
                    </a>
                </div>
            </div>

            <span class="zap-date-pill">
                <i class="fas fa-calendar-alt"></i>
                {{ $zapNow->format('l, d M Y') }}
            </span>
        </div>

        <div class="zap-hero-strip">
            <div class="zap-hero-stat">
                <span class="zap-hero-stat-icon"><i class="fas fa-shoe-prints"></i></span>
                <div>
                    <span class="zap-hero-stat-label">Products</span>
                    <span class="zap-hero-stat-value">{{ number_format($totalProducts) }}</span>
                </div>
            </div>

            <div class="zap-hero-stat">
                <span class="zap-hero-stat-icon"><i class="fas fa-users"></i></span>
                <div>
                    <span class="zap-hero-stat-label">Customers</span>
                    <span class="zap-hero-stat-value">{{ number_format($totalCustomers) }}</span>
                </div>
            </div>

            <div class="zap-hero-stat">
                <span class="zap-hero-stat-icon"><i class="fas fa-truck"></i></span>
                <div>
                    <span class="zap-hero-stat-label">Suppliers</span>
                    <span class="zap-hero-stat-value">{{ number_format($totalSuppliers) }}</span>
                </div>
            </div>

            <div class="zap-hero-stat">
                <span class="zap-hero-stat-icon"><i class="fas fa-store"></i></span>
                <div>
                    <span class="zap-hero-stat-label">Branches</span>
                    <span class="zap-hero-stat-value">{{ number_format($totalBranches) }}</span>
                </div>
            </div>

            <div class="zap-hero-stat">
                <span class="zap-hero-stat-icon"><i class="fas fa-warehouse"></i></span>
                <div>
                    <span class="zap-hero-stat-label">Stock Qty</span>
                    <span class="zap-hero-stat-value">{{ number_format($totalStock, 3) }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Key Performance Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card is-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Today's Sales</p>
                        <h4 class="stat-value">
                            ₹{{ number_format($todaySales, 2) }}
                        </h4>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Sales</p>
                        <h4 class="stat-value">
                            ₹{{ number_format($totalSales, 2) }}
                        </h4>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Purchases</p>
                        <h4 class="stat-value">
                            ₹{{ number_format($totalPurchases, 2) }}
                        </h4>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Low Stock Items</p>
                        <h4 class="stat-value">
                            {{ number_format($lowStockProducts) }}
                        </h4>
                    </div>
                    <div class="stat-icon is-alert">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Transactions --}}
    <div class="row g-3 mb-4">

        {{-- Recent Sales --}}
        <div class="col-xl-6 zap-anchor" id="recent-sales">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5>
                        <i class="fas fa-receipt me-2 head-icon"></i>
                        Recent Sales
                    </h5>
                    <span class="gold-label">Latest 5</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice No.</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentSales as $sale)
                                <tr>
                                    <td>{{ $sale->invoice_number }}</td>
                                    <td>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</td>
                                    <td>{{ $sale->sale_date ? \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') : '-' }}</td>
                                    <td class="fw-bold">
                                        ₹{{ number_format($sale->grand_total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-message">
                                        No sales records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Purchases --}}
        <div class="col-xl-6 zap-anchor" id="recent-purchases">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h5>
                        <i class="fas fa-truck-loading me-2 head-icon"></i>
                        Recent Purchases
                    </h5>
                    <span class="gold-label">Latest 5</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Purchase No.</th>
                                <th>Supplier</th>
                                <th>Date</th>
                                <th>Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentPurchases as $purchase)
                                <tr>
                                    <td>{{ $purchase->purchase_number }}</td>
                                    <td>{{ $purchase->supplier->supplier_name ?? '-' }}</td>
                                    <td>{{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') : '-' }}</td>
                                    <td class="fw-bold">
                                        ₹{{ number_format($purchase->grand_total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-message">
                                        No purchase records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection