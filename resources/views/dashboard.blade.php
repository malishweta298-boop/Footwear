
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&family=Caveat:wght@600;700&display=swap" rel="stylesheet">

<style>
    .zx {
        --navy: #12294A;
        --navy-2: #17375C;
        --royal: #24507F;
        --blue: #3F73AD;
        --sky: #8DB2DA;
        --sky-md: #B9D0EA;
        --sky-lt: #DCE8F4;
        --mist: #EEF4FB;
        --white: #FFFFFF;
        --muted: #5F7592;

        --f-head: 'Outfit', system-ui, sans-serif;
        --f-body: 'DM Sans', system-ui, sans-serif;
        --f-script: 'Caveat', cursive;

        font-family: var(--f-body);
        color: var(--navy-2);
        background: var(--mist);
        padding: 1.5rem;
        border-radius: 26px;
    }

    .zx h1, .zx h2, .zx h3, .zx h5, .zx p {
        margin: 0;
    }

    .zx h1, .zx h2, .zx h5, .zx .val {
        font-family: var(--f-head);
    }

    /* HEADER */
    .zx-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.3rem;
    }

    .zx-brand {
        display: flex;
        align-items: center;
        gap: .8rem;
        min-width: 0;
    }

    .zx-brand-logo {
        width: auto;
        min-width: 50px;
        max-width: 180px;
        height: 58px;
        flex: 0 0 auto;
        border-radius: 12px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
        color: var(--blue);
        font-size: 1.2rem;
        overflow: hidden;
        box-shadow: 0 8px 18px -12px rgba(18,41,74,.45);
    }

    .zx-brand-logo img {
        display: block;
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: center;
        padding: 0;
        background: transparent;
        border-radius: 8px;
    }

    .zx-brand h5 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--navy);
        letter-spacing: -.01em;
        line-height: 1.1;
        overflow-wrap: anywhere;
    }

    .zx-brand small {
        color: var(--muted);
        font-size: .8rem;
        font-weight: 500;
    }

    .zx-header-right {
        display: flex;
        align-items: center;
        gap: .7rem;
        flex-wrap: wrap;
    }

    .zx-chip {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: #fff;
        border-radius: 999px;
        padding: .5rem 1rem;
        font-size: .84rem;
        font-weight: 600;
        color: var(--navy-2);
        box-shadow: 0 6px 18px -12px rgba(18,41,74,.5);
    }

    .zx-chip i { color: var(--blue); }

    .zx-chip.dark {
        background: var(--navy);
        color: #fff;
    }

    .zx-chip.dark i { color: var(--sky); }

    .zx-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4FB286;
        box-shadow: 0 0 0 4px rgba(79,178,134,.25);
    }

    /* HERO */
    .zx-hero {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        align-items: center;
        gap: .8rem;
        min-height: 200px;
        padding: 1.2rem 1.8rem;
        margin-bottom: 1.2rem;
        border-radius: 26px;
        background: linear-gradient(135deg, #DCE8F4 0%, #A9C5E6 100%);
    }

    .zx-hero .arch {
        position: absolute;
        right: -80px;
        top: -90px;
        width: 320px;
        height: 320px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.85), rgba(255,255,255,.25));
    }

    .zx-hero .arch2 {
        position: absolute;
        left: -50px;
        bottom: -80px;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(255,255,255,.35);
    }

    .zx-hero .step {
        position: absolute;
        right: -16px;
        bottom: -8px;
        width: 210px;
        height: 66px;
        background: rgba(255,255,255,.55);
        border-radius: 28px 0 0 0;
    }

    .zx-hero > * {
        position: relative;
        z-index: 2;
    }

    .zx-hero .arch,
    .zx-hero .arch2,
    .zx-hero .step {
        z-index: 1;
    }

    .zx-tag {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        font-size: .72rem;
        font-weight: 700;
        color: var(--navy-2);
        background: rgba(255,255,255,.8);
        padding: .25rem .7rem;
        border-radius: 999px;
    }

    .zx-hero h1 {
        font-size: clamp(1.6rem, 2.6vw, 2.2rem);
        line-height: 1.05;
        font-weight: 500;
        letter-spacing: -.03em;
        color: var(--navy);
        margin: .55rem 0 .15rem;
    }

    .zx-hero h1 b {
        display: block;
        font-weight: 800;
    }

    .zx-swoosh {
        width: 170px;
        height: 12px;
        display: block;
        margin-bottom: .55rem;
    }

    .zx-hero p.lead {
        color: #34527A;
        font-size: .88rem;
        line-height: 1.45;
        max-width: 360px;
    }

    .zx-shoe-wrap {
        display: grid;
        place-items: center;
    }

    .zx-shoe {
        width: 100%;
        max-width: 280px;
        filter: drop-shadow(0 18px 14px rgba(18,41,74,.28));
        transform: rotate(-4deg);
    }

    .zx-swatches {
        position: absolute;
        right: 1.2rem;
        bottom: .9rem;
        display: flex;
        align-items: center;
        gap: .4rem;
        z-index: 3;
    }

    .zx-swatches em {
        font-style: normal;
        font-size: .68rem;
        font-weight: 700;
        color: var(--navy-2);
        margin-right: .3rem;
    }

    .zx-swatches i {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }

    /* STAT CARDS */
    .zx-kpis {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.2rem;
        margin-bottom: 1.4rem;
    }

    .zx-kpi {
        position: relative;
        overflow: hidden;
        padding: 1.5rem;
        border-radius: 28px;
        min-height: 170px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .zx-kpi:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 32px -16px rgba(18,41,74,.5);
    }

    .zx-kpi::before,
    .zx-kpi::after {
        content: "";
        position: absolute;
        border-radius: 50%;
    }

    .zx-kpi::before {
        width: 150px;
        height: 150px;
        right: -45px;
        top: -55px;
        background: rgba(255,255,255,.5);
    }

    .zx-kpi::after {
        width: 90px;
        height: 90px;
        right: 28px;
        bottom: -48px;
        background: rgba(255,255,255,.28);
    }

    .zx-kpi > * {
        position: relative;
        z-index: 1;
    }

    .zx-kpi .ico {
        width: 52px;
        height: 52px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        font-size: 1.2rem;
        background: #fff;
        color: var(--blue);
        box-shadow: 0 8px 16px -10px rgba(0,0,0,.35);
    }

    .zx-kpi .lbl {
        font-size: .9rem;
        font-weight: 600;
        opacity: .85;
        margin-top: 1.2rem;
    }

    .zx-kpi .val {
        font-size: 1.9rem;
        font-weight: 700;
        letter-spacing: -.03em;
        line-height: 1.1;
        margin-top: .15rem;
    }

    .k-1, .k-2, .k-3, .k-4 {
        background: linear-gradient(145deg, #CFE0F2, #8DB2DA);
        color: var(--navy-2);
    }

    /* PANELS */
    .zx-panel {
        background: #fff;
        border-radius: 28px;
        padding: 1.6rem;
        margin-bottom: 1.4rem;
        box-shadow: 0 1px 0 rgba(18,41,74,.06), 0 10px 30px -22px rgba(18,41,74,.5);
    }

    .zx-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .zx-panel-head h5 {
        font-weight: 700;
        font-size: 1.2rem;
        color: var(--navy);
        letter-spacing: -.01em;
    }

    .zx-panel-head small {
        color: var(--muted);
        font-weight: 500;
    }

    .zx-seg {
        display: inline-flex;
        background: var(--sky-lt);
        padding: 4px;
        border-radius: 999px;
    }

    .zx-seg button {
        border: 0;
        background: transparent;
        cursor: pointer;
        padding: .4rem 1.05rem;
        border-radius: 999px;
        font: 600 .8rem var(--f-body);
        color: var(--navy-2);
        transition: background .2s, color .2s;
    }

    .zx-seg button.on {
        background: var(--navy);
        color: #fff;
    }

    .zx-seg button:focus-visible {
        outline: 2px solid var(--blue);
        outline-offset: 2px;
    }

    .zx-legend {
        display: flex;
        gap: 1.2rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: .6rem;
    }

    .zx-legend i {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: .4rem;
    }

    .zx-chart {
        position: relative;
        height: 340px;
    }

    /* TABLES */
    .zx-tables {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
    }

    .zx-tables .zx-panel {
        margin-bottom: 0;
    }

    .zx-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 .45rem;
        font-size: .88rem;
    }

    .zx-table th {
        color: var(--muted);
        font-weight: 600;
        font-size: .78rem;
        padding: 0 .8rem .2rem;
        border: 0;
    }

    .zx-table td {
        background: var(--mist);
        padding: .75rem .8rem;
        border: 0;
        vertical-align: middle;
    }

    .zx-table td:first-child {
        border-radius: 14px 0 0 14px;
        font-weight: 700;
        color: var(--navy);
    }

    .zx-table td:last-child {
        border-radius: 0 14px 14px 0;
    }

    .zx-pill {
        display: inline-block;
        padding: .22rem .75rem;
        border-radius: 999px;
        font-size: .74rem;
        font-weight: 700;
        background: var(--sky-lt);
        color: var(--royal);
    }

    .zx-pill.dark {
        background: var(--navy);
        color: #fff;
    }

    .zx-empty {
        text-align: center;
        color: var(--muted);
        padding: 1.6rem 0 !important;
        border-radius: 14px !important;
    }

    .zx-scroll {
        overflow-x: auto;
    }

    /* RESPONSIVE */
    @media (max-width: 1199px) {
        .zx-kpis {
            grid-template-columns: repeat(2, 1fr);
        }

        .zx-tables {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 991px) {
        .zx-hero {
            grid-template-columns: 1fr;
            padding: 1.3rem;
        }

        .zx-shoe {
            max-width: 220px;
        }

        .zx-swatches {
            position: static;
            margin-top: .5rem;
            justify-content: center;
        }
    }

    @media (max-width: 575px) {
        .zx-brand-logo {
            max-width: 120px;
            height: 48px;
        }

        .zx {
            padding: 1rem;
        }

        .zx-kpis {
            gap: .8rem;
        }

        .zx-kpi {
            padding: 1.1rem;
            min-height: 150px;
        }

        .zx-kpi .val {
            font-size: 1.35rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .zx-kpi {
            transition: none;
        }

        .zx-kpi:hover {
            transform: none;
        }
    }
</style>

<div class="zx">

    {{-- DASHBOARD HEADER --}}
    <header class="zx-header">

        <div class="zx-brand">

            <div class="zx-brand-logo">
                @if($company?->logo)
                    <img
                        src="{{ asset('storage/' . $company->logo) }}"
                        alt="{{ $company->name }} Logo"
                    >
                @else
                    <i class="fas fa-shoe-prints"></i>
                @endif
            </div>

            <div>
                <h5>{{ $company?->name ?? 'ZAPCODEX' }}</h5>
                <small>Footwear Management Software</small>
            </div>

        </div>

        <div class="zx-header-right">
            <span class="zx-chip">
                <span class="zx-dot"></span>
                Store is live
            </span>

            <span class="zx-chip">
                <i class="far fa-calendar-alt"></i>
                {{ now()->format('l, d M Y') }}
            </span>

            <span class="zx-chip dark">
                <i class="fas fa-user-circle"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>

    </header>

    {{-- HERO SECTION --}}
    <section class="zx-hero">

        <span class="arch"></span>
        <span class="arch2"></span>
        <span class="step"></span>

        <div>
            <span class="zx-tag">
                <i class="fas fa-shoe-prints"></i>
                Every step feels better
            </span>

            <h1>
                Made for
                <b>Better Days</b>
            </h1>

            <svg class="zx-swoosh" viewBox="0 0 250 18" fill="none" aria-hidden="true">
                <path d="M2 12C50 4 110 3 160 8c30 3 60 3 88-3"
                      stroke="#12294A"
                      stroke-width="3"
                      stroke-linecap="round"/>
            </svg>

            <p class="lead">
                Lightweight control for your everyday footwear business.
                Sales, stock and suppliers, all in one calm place.
            </p>
        </div>

        {{-- SNEAKER ILLUSTRATION --}}
        <div class="zx-shoe-wrap">

            <svg class="zx-shoe"
                 viewBox="0 0 480 280"
                 fill="none"
                 aria-label="Sneaker illustration"
                 role="img">

                <path d="M28 196C26 170 44 160 70 158L410 138C450 136 462 166 452 190C442 214 408 222 372 224L80 236C46 238 30 222 28 196Z"
                      fill="#FFFFFF"/>

                <path d="M34 206C60 214 120 216 200 213C290 210 380 206 452 188C450 206 424 220 380 224L84 236C52 238 36 224 34 206Z"
                      fill="#D5E3F3"/>

                <path d="M60 186l330-18"
                      stroke="#C3D5EA"
                      stroke-width="3"
                      stroke-linecap="round"/>

                <path d="M62 160L72 84C74 62 92 52 112 58L150 70C190 96 226 104 270 112C336 124 410 138 440 160L414 150 300 154 62 164Z"
                      fill="#8DB2DA"
                      stroke="#6C97C6"
                      stroke-width="2"/>

                <path d="M170 108C220 118 300 130 360 140L398 152 190 158C170 140 160 122 170 108Z"
                      fill="#F4F8FD"/>

                <path d="M366 142C400 148 430 154 441 162L416 156 372 158Z"
                      fill="#3F73AD"/>

                <path d="M62 160L72 84C74 66 88 58 100 60L118 66C112 100 112 140 118 162L62 166Z"
                      fill="#3F73AD"/>

                <path d="M72 84c-3-24 8-38 22-36l18 6"
                      stroke="#3F73AD"
                      stroke-width="10"
                      stroke-linecap="round"/>

                <path d="M118 66L150 70C158 80 164 90 172 100L136 96Z"
                      fill="#FFFFFF"/>

                <g stroke="#FFFFFF" stroke-width="6" stroke-linecap="round">
                    <path d="M170 84l32 12"/>
                    <path d="M190 96l32 12"/>
                    <path d="M212 108l32 12"/>
                    <path d="M236 118l30 10"/>
                </g>

                <path d="M258 150c0-12 8-20 24-22 0 14-8 22-24 22z"
                      fill="#12294A"/>

                <path d="M120 70c30 6 56 20 80 40"
                      stroke="#fff"
                      stroke-opacity=".4"
                      stroke-width="3"
                      stroke-linecap="round"/>

            </svg>

        </div>

        <div class="zx-swatches" aria-hidden="true">
            <em>Same comfort</em>
            <i style="background:#E6EFF9"></i>
            <i style="background:#B9D0EA"></i>
            <i style="background:#8DB2DA"></i>
            <i style="background:#3F73AD"></i>
            <i style="background:#12294A"></i>
        </div>

    </section>

    {{-- FOUR STAT CARDS --}}
    <section class="zx-kpis">

        <div class="zx-kpi k-1">
            <div class="ico">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div>
                <div class="lbl">Today's Sales</div>
                <div class="val">₹{{ number_format($todaySales, 2) }}</div>
            </div>
        </div>

        <div class="zx-kpi k-2">
            <div class="ico">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <div class="lbl">Total Sales</div>
                <div class="val">₹{{ number_format($totalSales, 2) }}</div>
            </div>
        </div>

        <div class="zx-kpi k-3">
            <div class="ico">
                <i class="fas fa-truck-loading"></i>
            </div>
            <div>
                <div class="lbl">Total Purchases</div>
                <div class="val">₹{{ number_format($totalPurchases, 2) }}</div>
            </div>
        </div>

        <div class="zx-kpi k-4">
            <div class="ico">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <div class="lbl">Low Stock Items</div>
                <div class="val">{{ $lowStockProducts }}</div>
            </div>
        </div>

    </section>

    {{-- SALES OVERVIEW --}}
    <section class="zx-panel">

        <div class="zx-panel-head">

            <div>
                <h5>Sales Overview</h5>
                <small>Sales compared with purchases</small>
            </div>

            <div class="zx-seg" role="group" aria-label="Chart range">
                <button type="button" class="on" data-range="week">7 Days</button>
                <button type="button" data-range="month">30 Days</button>
                <button type="button" data-range="year">12 Months</button>
            </div>

        </div>

        <div class="zx-legend">
            <span>
                <i style="background:#24507F"></i>
                Sales
            </span>

            <span>
                <i style="background:#8DB2DA"></i>
                Purchases
            </span>
        </div>

        <div class="zx-chart">
            <canvas id="zxSalesChart"
                    aria-label="Sales overview chart"
                    role="img"></canvas>
        </div>

    </section>

    {{-- RECENT SALES AND PURCHASES --}}
    <section class="zx-tables">

        {{-- RECENT SALES --}}
        <div class="zx-panel">

            <div class="zx-panel-head">
                <h5>
                    <i class="fas fa-receipt me-2"></i>
                    Recent Sales
                </h5>
            </div>

            <div class="zx-scroll">
                <table class="zx-table">

                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentSales as $sale)
                            <tr>
                                <td>{{ $sale->invoice_number }}</td>

                                <td>
                                    {{ $sale->customer?->customer_name ?? 'Walk-in Customer' }}
                                </td>

                                <td>
                                    {{ $sale->sale_date?->format('d-m-Y') }}
                                </td>

                                <td>
                                    ₹{{ number_format($sale->grand_total, 2) }}
                                </td>

                                <td>
                                    <span class="zx-pill">Posted</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">
                                    No sales records available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- RECENT PURCHASES --}}
        <div class="zx-panel">

            <div class="zx-panel-head">
                <h5>
                    <i class="fas fa-truck me-2"></i>
                    Recent Purchases
                </h5>
            </div>

            <div class="zx-scroll">
                <table class="zx-table">

                    <thead>
                        <tr>
                            <th>Purchase</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentPurchases as $purchase)
                            <tr>
                                <td>{{ $purchase->purchase_number }}</td>

                                <td>
                                    {{ $purchase->supplier?->supplier_name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $purchase->purchase_date?->format('d-m-Y') }}
                                </td>

                                <td>
                                    ₹{{ number_format($purchase->grand_total, 2) }}
                                </td>

                                <td>
                                    <span class="zx-pill dark">Posted</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">
                                    No purchase records available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </section>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    (function () {

        // Controller provides week, month and year chart data.
        const chartData = @json($salesChart ?? []);

        const empty = {
            labels: [],
            sales: [],
            purchases: []
        };

        const get = (key) => chartData[key] || empty;

        const canvas = document.getElementById('zxSalesChart');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const ctx = canvas.getContext('2d');

        const grad = ctx.createLinearGradient(0, 0, 0, 340);

        grad.addColorStop(0, 'rgba(63, 115, 173, .32)');
        grad.addColorStop(1, 'rgba(141, 178, 218, 0)');

        const font = {
            family: 'DM Sans',
            weight: 600
        };

        const chart = new Chart(ctx, {
            type: 'line',

            data: {
                labels: get('week').labels,

                datasets: [
                    {
                        label: 'Sales',
                        data: get('week').sales,
                        borderColor: '#24507F',
                        backgroundColor: grad,
                        fill: true,
                        tension: .42,
                        borderWidth: 3,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#24507F',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3
                    },
                    {
                        label: 'Purchases',
                        data: get('week').purchases,
                        borderColor: '#8DB2DA',
                        backgroundColor: 'transparent',
                        borderDash: [6, 6],
                        tension: .42,
                        borderWidth: 3,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#8DB2DA',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#12294A',
                        titleColor: '#B9D0EA',
                        bodyColor: '#fff',
                        padding: 12,
                        cornerRadius: 12,
                        boxPadding: 6,

                        callbacks: {
                            label: (c) =>
                                ' ' + c.dataset.label + ': ₹' +
                                Number(c.parsed.y).toLocaleString('en-IN', {
                                    minimumFractionDigits: 2
                                })
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#5F7592',
                            font
                        }
                    },

                    y: {
                        beginAtZero: true,

                        border: {
                            display: false
                        },

                        grid: {
                            color: 'rgba(141,178,218,.3)',
                            borderDash: [4, 4]
                        },

                        ticks: {
                            color: '#5F7592',
                            font,

                            callback: (value) =>
                                '₹' + (
                                    value >= 1000
                                        ? (value / 1000) + 'k'
                                        : value
                                )
                        }
                    }
                }
            }
        });

        // Chart range buttons
        document.querySelectorAll('.zx-seg button').forEach((btn) => {

            btn.addEventListener('click', () => {

                document.querySelectorAll('.zx-seg button').forEach((button) => {
                    button.classList.remove('on');
                });

                btn.classList.add('on');

                const data = get(btn.dataset.range);

                chart.data.labels = data.labels;
                chart.data.datasets[0].data = data.sales;
                chart.data.datasets[1].data = data.purchases;

                chart.update();
            });

        });

    })();
</script>

@endsection
