@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.zx {
    --navy:#12294A;
    --text:#17375C;
    --accent:#3F73AD;
    --sky:#8DB2DA;
    --soft:#DCE8F4;      /* hero + stat card colour */
    --mist:#EEF4FB;
    --line:#E3ECF7;
    --muted:#5F7592;

    font-family:'DM Sans',sans-serif;
    color:var(--text);
    background:var(--mist);
    padding:0 1.25rem 1.25rem;   /* no top padding */
    border-radius:0 0 24px 24px;
}
.zx * { box-sizing:border-box; }
.zx h1, .zx h4, .zx h5, .zx p { margin:0; }
.zx h1, .zx h4, .zx h5, .zx .kpi-value { font-family:'Outfit',sans-serif; color:var(--navy); }

/* HERO */
.zx-hero {
    position:relative;
    overflow:hidden;
    display:grid;
    grid-template-columns:1.3fr 1fr;
    align-items:center;
    gap:1rem;
    min-height:200px;
    padding:1.5rem 2rem;
    border-radius:22px;
    background:linear-gradient(135deg,#DCE8F4,#BBD2EC);
}
.zx-hero::before {
    content:"";
    position:absolute;
    width:320px;
    height:320px;
    right:-90px;
    top:-120px;
    border-radius:50%;
    background:rgba(255,255,255,.4);
}
.zx-hero > * { position:relative; z-index:1; }
.zx-hero-meta { display:flex; flex-wrap:wrap; gap:.6rem; }
.zx-tag {
    display:inline-flex;
    align-items:center;
    gap:.4rem;
    background:rgba(255,255,255,.8);
    border-radius:30px;
    padding:.45rem .85rem;
    font-size:.72rem;
    font-weight:700;
}
.zx-hero h1 { font-size:2.1rem; line-height:1.15; margin:.8rem 0 .5rem; font-weight:500; }
.zx-hero h1 b { font-weight:800; }
.zx-hero p { color:#34527A; font-size:.88rem; max-width:430px; line-height:1.6; }
.zx-shoe-wrap { display:flex; justify-content:center; }
.zx-shoe {
    width:100%;
    max-width:260px;
    filter:drop-shadow(0 15px 12px rgba(18,41,74,.18));
    transform:rotate(-4deg);
}

/* SECTION TITLE */
.zx-section-title { margin:1.6rem 0 .9rem; }
.zx-section-title h4 { font-size:1.18rem; font-weight:800; }
.zx-section-title p { color:var(--muted); font-size:.8rem; margin-top:.2rem; }

/* STAT CARDS : one colour for all four */
.zx-kpis {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:1rem;
}
.zx-kpi {
    background:var(--soft);
    border:1px solid #CADCF0;
    border-radius:18px;
    padding:1.15rem 1.25rem;
    transition:transform .2s, box-shadow .2s;
}
.zx-kpi:hover { transform:translateY(-3px); box-shadow:0 10px 22px rgba(18,41,74,.1); }
.zx-kpi-top { display:flex; justify-content:space-between; align-items:center; gap:.75rem; }
.zx-kpi-label { font-size:.83rem; font-weight:700; }
.zx-kpi-icon {
    flex:0 0 42px;
    height:42px;
    border-radius:13px;
    display:grid;
    place-items:center;
    background:#fff;
    color:var(--accent);
    font-size:1.05rem;
}
.zx .kpi-value { font-size:1.75rem; font-weight:800; margin:.8rem 0 .2rem; overflow-wrap:anywhere; }
.zx-kpi-note { font-size:.73rem; color:#4C6789; }

/* PANELS */
.zx-panel {
    background:#fff;
    padding:1.3rem;
    border:1px solid var(--line);
    border-radius:20px;
    box-shadow:0 5px 22px rgba(18,41,74,.04);
    min-width:0;
}
.zx-panel-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:.75rem;
    margin-bottom:1rem;
}
.zx-panel-head h5 { font-size:1.08rem; font-weight:800; }
.zx-panel-head small { color:var(--muted); font-size:.78rem; }
.zx-chip {
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    background:var(--mist);
    padding:.45rem .85rem;
    border-radius:30px;
    font-size:.75rem;
    font-weight:700;
}

/* CHARTS */
.zx-analytics-grid {
    display:grid;
    grid-template-columns:minmax(0,2fr) minmax(0,1fr);
    gap:1.2rem;
}
.zx-wide { grid-column:1 / -1; }
.zx-chart { position:relative; height:280px; }
.zx-chart-empty {
    position:absolute;
    inset:0;
    display:grid;
    place-items:center;
    color:var(--muted);
    font-size:.82rem;
}

/* TABLES */
.zx-tables {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:1.2rem;
}
.zx-scroll { overflow-x:auto; }
.zx-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.zx-table th, .zx-table td { padding:.75rem .65rem; white-space:nowrap; text-align:left; }
.zx-table th { background:var(--mist); color:var(--muted); font-size:.72rem; font-weight:700; }
.zx-table th:first-child { border-radius:10px 0 0 10px; }
.zx-table th:last-child { border-radius:0 10px 10px 0; }
.zx-table td { border-bottom:1px solid var(--line); }
.zx-table tbody tr:last-child td { border-bottom:0; }
.zx-table tbody tr:hover td { background:#F7FAFE; }
.zx-table td:first-child { font-weight:700; }
.zx-table .zx-num { text-align:right; font-weight:700; }
.zx-pill {
    display:inline-block;
    padding:.25rem .65rem;
    border-radius:20px;
    background:var(--soft);
    color:var(--text);
    font-size:.7rem;
    font-weight:700;
}
.zx-table .zx-empty { text-align:center; color:var(--muted); font-weight:500; padding:1.5rem; }

/* RESPONSIVE */
@media(max-width:1280px) {
    .zx-tables { grid-template-columns:minmax(0,1fr); }
}
@media(max-width:1100px) {
    .zx-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .zx-analytics-grid { grid-template-columns:minmax(0,1fr); }
}
@media(max-width:800px) {
    .zx { padding:0 .8rem .8rem; }
    .zx-hero { grid-template-columns:1fr; padding:1.3rem; }
    .zx-hero h1 { font-size:1.75rem; }
    .zx-shoe { max-width:190px; }
}
@media(max-width:480px) {
    .zx-kpis { gap:.65rem; }
    .zx-kpi { padding:.85rem; }
    .zx .kpi-value { font-size:1.25rem; }
    .zx-kpi-label { font-size:.73rem; }
    .zx-kpi-icon { flex-basis:34px; height:34px; }
    .zx-chart { height:250px; }
}
@media(prefers-reduced-motion:reduce) {
    .zx-kpi { transition:none; }
    .zx-kpi:hover { transform:none; }
}


/* =====================================
   ZAPCODEX DASHBOARD SKELETON
===================================== */

.zx {
    position: relative;
}

.zx-skeleton {
    display: none;
}

.zx.zx-loading .zx-skeleton {
    display: block;
    position: absolute;
    inset: 0;
    z-index: 100;
    padding: 0;
    background: var(--mist);
}

.zx.zx-loading .zx-real-content {
    visibility: hidden;
}

.zx-skeleton-block {
    position: relative;
    overflow: hidden;
    background: #DCE8F4;
    border-radius: 9px;
}

.zx-skeleton-block::after {
    content: "";
    position: absolute;
    inset: 0;
    transform: translateX(-100%);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.7),
        transparent
    );
    animation: zx-shimmer 1.35s infinite;
}

@keyframes zx-shimmer {
    100% {
        transform: translateX(100%);
    }
}

.zx-skel-hero {
    height: 200px;
    border-radius: 22px;
    margin-bottom: 1.6rem;
}

.zx-skel-heading {
    height: 20px;
    width: 190px;
    margin-bottom: 12px;
}

.zx-skel-subheading {
    height: 12px;
    width: 260px;
    margin-bottom: 16px;
}

.zx-skel-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1rem;
    margin-bottom: 1.6rem;
}

.zx-skel-kpi {
    height: 125px;
    border-radius: 18px;
}

.zx-skel-charts {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.2rem;
    margin-bottom: 1.6rem;
}

.zx-skel-chart {
    height: 340px;
    border-radius: 20px;
}

.zx-skel-chart-wide {
    grid-column: 1 / -1;
    height: 300px;
}

.zx-skel-tables {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.2rem;
}

.zx-skel-table {
    height: 290px;
    border-radius: 20px;
}

@media(max-width:1100px) {
    .zx-skel-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .zx-skel-charts {
        grid-template-columns: 1fr;
    }

    .zx-skel-chart-wide {
        grid-column: auto;
    }
}

@media(max-width:800px) {
    .zx-skel-tables {
        grid-template-columns: 1fr;
    }

    .zx-skel-hero {
        height: 240px;
    }
}

@media(max-width:480px) {
    .zx-skel-kpis {
        gap: .65rem;
    }

    .zx-skel-kpi {
        height: 110px;
    }
}

@media(prefers-reduced-motion:reduce) {
    .zx-skeleton-block::after {
        animation: none;
    }
}

</style>

<div class="zx">


<!-- DASHBOARD SKELETON -->
<div class="zx-skeleton" aria-hidden="true">

    <div class="zx-skeleton-block zx-skel-hero"></div>

    <div class="zx-skeleton-block zx-skel-heading"></div>
    <div class="zx-skeleton-block zx-skel-subheading"></div>

    <div class="zx-skel-kpis">
        <div class="zx-skeleton-block zx-skel-kpi"></div>
        <div class="zx-skeleton-block zx-skel-kpi"></div>
        <div class="zx-skeleton-block zx-skel-kpi"></div>
        <div class="zx-skeleton-block zx-skel-kpi"></div>
    </div>

    <div class="zx-skeleton-block zx-skel-heading"></div>
    <div class="zx-skeleton-block zx-skel-subheading"></div>

    <div class="zx-skel-charts">
        <div class="zx-skeleton-block zx-skel-chart"></div>
        <div class="zx-skeleton-block zx-skel-chart"></div>
        <div class="zx-skeleton-block zx-skel-chart zx-skel-chart-wide"></div>
    </div>

    <div class="zx-skeleton-block zx-skel-heading"></div>
    <div class="zx-skeleton-block zx-skel-subheading"></div>

    <div class="zx-skel-tables">
        <div class="zx-skeleton-block zx-skel-table"></div>
        <div class="zx-skeleton-block zx-skel-table"></div>
    </div>

</div>
<div class="zx-real-content">
</div>

    {{-- HERO --}}
    <section class="zx-hero">
        <div>
            <div class="zx-hero-meta">
                <span class="zx-tag"><i class="fas fa-shoe-prints"></i> MAIN BRANCH OVERVIEW</span>
                <span class="zx-tag"><i class="far fa-calendar-alt"></i> {{ now()->format('d M Y') }}</span>
            </div>
            <h1>Made for <b>Better Business.</b></h1>
            <p>
                Welcome to your Main Branch dashboard.
                Monitor daily sales, product availability,
                inventory and business transactions in one place.
            </p>
        </div>
        <div class="zx-shoe-wrap">
            <svg class="zx-shoe" viewBox="0 0 480 280" fill="none" role="img" aria-label="Sneaker illustration">

                <path d="M28 196C26 170 44 160 70 158L410 138C450 136 462 166 452 190C442 214 408 222 372 224L80 236C46 238 30 222 28 196Z" fill="#fff"/>

                <path d="M34 206C60 214 120 216 200 213C290 210 380 206 452 188C450 206 424 220 380 224L84 236C52 238 36 224 34 206Z" fill="#D5E3F3"/>

                <path d="M62 160L72 84C74 62 92 52 112 58L150 70C190 96 226 104 270 112C336 124 410 138 440 160L300 154 62 164Z" fill="#8DB2DA" stroke="#6C97C6" stroke-width="2"/>

                <path d="M170 108C220 118 300 130 360 140L398 152 190 158C170 140 160 122 170 108Z" fill="#F4F8FD"/>

                <path d="M62 160L72 84C74 66 88 58 100 60L118 66C112 100 112 140 118 162L62 166Z" fill="#3F73AD"/>

                <g stroke="#fff" stroke-width="6" stroke-linecap="round">
                    <path d="M170 84l32 12"/>
                    <path d="M190 96l32 12"/>
                    <path d="M212 108l32 12"/>
                    <path d="M236 118l30 10"/>
                </g>

            </svg>
        </div>
    </section>

    {{-- STAT CARDS --}}
    <div class="zx-section-title">
        <h4>Main Branch Overview</h4>
        <p>Live business and inventory statistics</p>
    </div>

    <section class="zx-kpis">
        <div class="zx-kpi">
            <div class="zx-kpi-top">
                <span class="zx-kpi-label">Today's Sales</span>
                <span class="zx-kpi-icon"><i class="fas fa-shopping-cart"></i></span>
            </div>
            <div class="kpi-value">₹{{ number_format((float)($todaySales ?? 0), 2) }}</div>
            <div class="zx-kpi-note">Main Branch posted sales today</div>
        </div>

        <div class="zx-kpi">
            <div class="zx-kpi-top">
                <span class="zx-kpi-label">Total Products</span>
                <span class="zx-kpi-icon"><i class="fas fa-box"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($totalProducts ?? 0) }}</div>
            <div class="zx-kpi-note">Active company master products</div>
        </div>

        <div class="zx-kpi">
            <div class="zx-kpi-top">
                <span class="zx-kpi-label">Total Stock Quantity</span>
                <span class="zx-kpi-icon"><i class="fas fa-boxes"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($totalStock ?? 0) }}</div>
            <div class="zx-kpi-note">Main Branch available stock</div>
        </div>

        <div class="zx-kpi">
            <div class="zx-kpi-top">
                <span class="zx-kpi-label">Low Stock Products</span>
                <span class="zx-kpi-icon"><i class="fas fa-exclamation-triangle"></i></span>
            </div>
            <div class="kpi-value">{{ number_format($lowStockProducts ?? 0) }}</div>
            <div class="zx-kpi-note">Products needing attention</div>
        </div>
    </section>

    {{-- ANALYTICS --}}
    <div class="zx-section-title">
        <h4>Business Analytics</h4>
        <p>Revenue and sales performance</p>
    </div>

    <section class="zx-analytics-grid">
        <div class="zx-panel">
            <div class="zx-panel-head">
                <div>
                    <h5>Revenue Overview</h5>
                    <small>Monthly sales vs purchases · Last 6 months</small>
                </div>
                <span class="zx-chip"><i class="fas fa-chart-line"></i> Revenue</span>
            </div>
            <div class="zx-chart">
                <canvas id="zxRevenueChart"></canvas>
            </div>
        </div>

        <div class="zx-panel">
            <div class="zx-panel-head">
                <div>
                    <h5>Sales Breakdown</h5>
                    <small>Retail vs wholesale revenue</small>
                </div>
                <span class="zx-chip"><i class="fas fa-chart-pie"></i> Sales Type</span>
            </div>
            <div class="zx-chart">
                <canvas id="zxBreakdownChart"></canvas>
            </div>
        </div>

        <div class="zx-panel zx-wide">
            <div class="zx-panel-head">
                <div>
                    <h5>Sales &amp; Purchases</h5>
                    <small>Daily posted transactions · Last 7 days</small>
                </div>
                <span class="zx-chip"><i class="fas fa-calendar-week"></i> Last 7 Days</span>
            </div>
            <div class="zx-chart">
                <canvas id="zxSalesChart"></canvas>
            </div>
        </div>
    </section>

    {{-- RECENT TRANSACTIONS --}}
    <div class="zx-section-title">
        <h4>Recent Transactions</h4>
        <p>Latest posted Main Branch sales and purchases</p>
    </div>

    <section class="zx-tables">
        <div class="zx-panel">
            <div class="zx-panel-head">
                <div>
                    <h5><i class="fas fa-receipt me-2"></i>Recent Sales</h5>
                    <small>Latest five posted Main Branch sales</small>
                </div>
            </div>
            <div class="zx-scroll">
                <table class="zx-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th class="zx-num">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales ?? [] as $sale)
                            <tr>
                                <td>{{ $sale->invoice_number ?? 'N/A' }}</td>
                                <td>{{ $sale->customer?->customer_name ?? 'Walk-in Customer' }}</td>
                                <td>{{ $sale->sale_date ? \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d-m-Y') : 'N/A' }}</td>
                                <td class="zx-num">₹{{ number_format((float)$sale->grand_total, 2) }}</td>
                                <td><span class="zx-pill">Posted</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">No Main Branch sales records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="zx-panel">
            <div class="zx-panel-head">
                <div>
                    <h5><i class="fas fa-truck me-2"></i>Recent Purchases</h5>
                    <small>Latest five posted Main Branch purchases</small>
                </div>
            </div>
            <div class="zx-scroll">
                <table class="zx-table">
                    <thead>
                        <tr>
                            <th>Purchase</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th class="zx-num">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPurchases ?? [] as $purchase)
                            <tr>
                                <td>{{ $purchase->purchase_number ?? 'N/A' }}</td>
                                <td>{{ $purchase->supplier?->supplier_name ?? 'N/A' }}</td>
                                <td>{{ $purchase->purchase_date ? \Illuminate\Support\Carbon::parse($purchase->purchase_date)->format('d-m-Y') : 'N/A' }}</td>
                                <td class="zx-num">₹{{ number_format((float)$purchase->grand_total, 2) }}</td>
                                <td><span class="zx-pill">Posted</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">No Main Branch purchase records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>

{{-- CHART JS --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        return;
    }

    const salesData = @json($salesChart ?? []);
    const revenueData = @json($revenueChart ?? []);
    const breakdownData = @json($salesBreakdownChart ?? []);

    const navy = '#3F73AD';
    const sky = '#8DB2DA';
    const muted = '#5F7592';

    function money(value) {
        return '₹' + Number(value || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function createLineChart(
        id,
        labels,
        firstLabel,
        firstData,
        secondLabel,
        secondData
    ) {

        const canvas = document.getElementById(id);

        if (!canvas) {
            return;
        }

        new Chart(canvas, {

            type: 'line',

            data: {
                labels: labels || [],

                datasets: [

                    {
                        label: firstLabel,
                        data: firstData || [],
                        borderColor: navy,
                        backgroundColor: 'rgba(63,115,173,.15)',
                        fill: true,
                        tension: .4,
                        borderWidth: 3,
                        pointRadius: 3,
                        pointHoverRadius: 6
                    },

                    {
                        label: secondLabel,
                        data: secondData || [],
                        borderColor: sky,
                        backgroundColor: 'transparent',
                        tension: .4,
                        borderWidth: 3,
                        borderDash: [6, 5],
                        pointRadius: 3,
                        pointHoverRadius: 6
                    }

                ]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {

                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            color: muted,
                            padding: 18
                        }
                    },

                    tooltip: {

                        backgroundColor: '#17375C',

                        callbacks: {

                            label: function(context) {
                                return context.dataset.label + ': ' +
                                    money(context.parsed.y);
                            }

                        }
                    }

                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: muted
                        }
                    },

                    y: {

                        beginAtZero: true,

                        grid: {
                            color: 'rgba(141,178,218,.2)'
                        },

                        ticks: {

                            color: muted,

                            callback: function(value) {
                                return '₹' +
                                    Number(value).toLocaleString('en-IN');
                            }

                        }

                    }

                }

            }

        });

    }

    // REVENUE OVERVIEW

    createLineChart(
        'zxRevenueChart',
        revenueData.labels,
        'Sales',
        revenueData.sales,
        'Purchases',
        revenueData.purchases
    );

    // LAST 7 DAYS SALES AND PURCHASES

    createLineChart(
        'zxSalesChart',
        salesData.labels,
        'Sales',
        salesData.sales,
        'Purchases',
        salesData.purchases
    );

    // RETAIL VS WHOLESALE

    const breakdownCanvas = document.getElementById('zxBreakdownChart');

    const hasBreakdown = (breakdownData.data || []).some(function (v) {
        return Number(v) > 0;
    });

    if (breakdownCanvas && !hasBreakdown) {
        breakdownCanvas.parentNode.innerHTML =
            '<div class="zx-chart-empty">No sales data yet.</div>';
    } else if (breakdownCanvas) {

        new Chart(breakdownCanvas, {

            type: 'doughnut',

            data: {

                labels: breakdownData.labels || [],

                datasets: [{

                    data: breakdownData.data || [],

                    backgroundColor: [
                        navy,
                        sky
                    ],

                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 8

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18,
                            color: muted
                        }

                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {
                                return context.label + ': ' +
                                    money(context.parsed);
                            }

                        }

                    }

                }

            }

        });

    }

});

/* =====================================
   DASHBOARD SKELETON CONTROL
===================================== */

(function () {

    const dashboard = document.querySelector('.zx');

    if (!dashboard) return;

    dashboard.classList.add('zx-loading');

    let finished = false;

    function finishDashboardLoading() {

        if (finished) return;

        finished = true;

        dashboard.classList.remove('zx-loading');

    }

    // Hide skeleton after page resources finish loading
    window.addEventListener('load', function () {
        setTimeout(finishDashboardLoading, 300);
    });

    // Safety fallback if an external resource is slow
    setTimeout(finishDashboardLoading, 5000);

})();

</script>


@endsection