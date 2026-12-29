@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

@php
    $user = auth()->user();
    $can = fn (array $permissions) => $user && $user->hasAnyPermission($permissions);

    // Indian digit grouping (₹12,34,567.00), matching the chart tooltips
    $inr = function ($value) {
        $value = round((float) $value, 2);
        [$whole, $paise] = explode('.', number_format(abs($value), 2, '.', ''));
        if (strlen($whole) > 3) {
            $whole = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($whole, 0, -3)) . ',' . substr($whole, -3);
        }
        return ($value < 0 ? '-' : '') . '₹' . $whole . '.' . $paise;
    };

    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    $sixMonthSales = collect(data_get($revenueChart ?? [], 'sales', []))->sum();
    $sixMonthPurchases = collect(data_get($revenueChart ?? [], 'purchases', []))->sum();

    $monthLabels = collect(data_get($revenueChart ?? [], 'labels', []))->values();
    $monthSales = collect(data_get($revenueChart ?? [], 'sales', []))->values();
    $monthPurchases = collect(data_get($revenueChart ?? [], 'purchases', []))->values();

    $weekSales = collect(data_get($salesChart ?? [], 'sales', []));
    $weekPurchases = collect(data_get($salesChart ?? [], 'purchases', []));

    $splitLabels = collect(data_get($salesBreakdownChart ?? [], 'labels', []))->values();
    $splitData = collect(data_get($salesBreakdownChart ?? [], 'data', []))->values();
    $splitTotal = (float) $splitData->sum();
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.zx {
    --navy:#12294A; --text:#17375C; --accent:#3F73AD; --sky:#8DB2DA;
    --soft:#DCE8F4; --mist:#EEF4FB; --line:#E3ECF7; --muted:#5F7592;
    position:relative;
    font-family:'DM Sans',sans-serif;
    color:var(--text);
    background:var(--mist);
    padding:0 .5rem 1.5rem;
    line-height:1.5;
}
.zx * { box-sizing:border-box; }
.zx h1, .zx h2, .zx p, .zx dl, .zx dd { margin:0; }
.zx h1, .zx h2, .zx .zx-figure { font-family:'Outfit',sans-serif; color:var(--navy); }
.zx-stack { display:flex; flex-direction:column; gap:1.1rem; }

/* HEADER BANNER */
.zx-head { position:relative; overflow:hidden; padding:1.75rem 2rem; border-radius:18px; background:linear-gradient(135deg,#DCE8F4,#BBD2EC); }
.zx-head::before { content:""; position:absolute; width:320px; height:320px; right:-90px; top:-150px; border-radius:50%; background:rgba(255,255,255,.4); }
.zx-head > * { position:relative; }
.zx-tags { display:flex; flex-wrap:wrap; gap:.6rem; }
.zx-tag { display:inline-flex; align-items:center; gap:.4rem; background:rgba(255,255,255,.8); border-radius:30px; padding:.4rem .85rem; font-size:.72rem; font-weight:700; }
.zx-head h1 { font-size:2rem; font-weight:500; line-height:1.2; margin:.8rem 0 .4rem; }
.zx-head h1 b { font-weight:800; }
.zx-head p { color:#34527A; font-size:.86rem; max-width:480px; }
.zx-actions { display:flex; flex-wrap:wrap; gap:.6rem; }
.zx-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
    min-height:38px; padding:.5rem .95rem;
    background:#fff; border:1px solid #CADCF0; border-radius:9px;
    color:var(--navy); font-size:.79rem; font-weight:700; text-decoration:none;
}
.zx-btn:hover { background:var(--soft); color:var(--navy); }
.zx-btn-primary { background:var(--navy); border-color:var(--navy); color:#fff; }
.zx-btn-primary:hover { background:#24507F; color:#fff; }

/* CARD BASE */
.zx-card { background:#fff; border:1px solid var(--line); border-radius:14px; box-shadow:0 1px 3px rgba(18,41,74,.05); min-width:0; }
.zx-card-head { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.6rem; padding:1rem 1.25rem; border-bottom:1px solid var(--line); }
.zx-card-head h2 { font-size:.98rem; font-weight:700; }
.zx-card-head p { color:var(--muted); font-size:.74rem; }
.zx-card-body { padding:1.1rem 1.25rem; }
.zx-link { display:inline-flex; align-items:center; gap:.35rem; color:var(--accent); font-size:.75rem; font-weight:700; text-decoration:none; }
.zx-link:hover { color:var(--navy); }
.zx-btn:focus-visible, .zx-link:focus-visible, .zx-tab:focus-visible { outline:2px solid var(--accent); outline-offset:2px; }

/* KPI STRIP */
.zx-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1.1rem; }
.zx-kpi { display:flex; flex-direction:column; padding:1.1rem 1.2rem .9rem; border-top:3px solid var(--accent); }
.zx-kpi-top { display:flex; justify-content:space-between; align-items:center; gap:.75rem; }
.zx-label { color:var(--muted); font-size:.72rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
.zx-icon { flex:0 0 36px; height:36px; display:grid; place-items:center; border-radius:9px; background:var(--soft); color:var(--accent); }
.zx-kpi .zx-figure { font-size:1.7rem; font-weight:700; margin:.55rem 0 .1rem; overflow-wrap:anywhere; }
.zx-note { color:var(--muted); font-size:.74rem; }
.zx-kpi-foot { margin-top:auto; padding-top:.7rem; border-top:1px solid var(--line); min-height:2.1rem; }
.zx-kpi .zx-note { margin-bottom:.8rem; }

/* ROWS */
.zx-row { display:grid; grid-template-columns:minmax(0,2fr) minmax(0,1fr); gap:1.1rem; }
.zx-chart { position:relative; height:290px; }
.zx-empty-box { display:grid; place-items:center; min-height:200px; color:var(--muted); font-size:.82rem; }

/* SUMMARY LISTS */
.zx-list > div { display:flex; justify-content:space-between; align-items:center; gap:1rem; padding:.7rem 0; border-bottom:1px solid var(--line); font-size:.8rem; }
.zx-list > div:last-child { border-bottom:0; }
.zx-list dt { display:flex; align-items:center; gap:.5rem; color:var(--muted); font-weight:600; }
.zx-list dd { font-weight:700; color:var(--navy); text-align:right; }
.zx-dot { width:9px; height:9px; border-radius:50%; background:var(--accent); }
.zx-dot-alt { background:var(--sky); }
.zx-donut { position:relative; height:180px; margin-bottom:.6rem; }
.zx-highlight { background:var(--mist); border-radius:10px; padding:.85rem 1rem; margin-bottom:.4rem; }
.zx-highlight .zx-figure { display:block; font-size:1.45rem; font-weight:700; }
.zx-alert { display:flex; align-items:center; gap:.8rem; margin:0 1.25rem 1.1rem; padding:.8rem .95rem; background:var(--soft); border-radius:10px; font-size:.78rem; font-weight:600; }
.zx-alert i { color:var(--navy); }
.zx-alert .zx-link { margin-left:auto; white-space:nowrap; }

/* TRANSACTIONS */
.zx-tabs { display:flex; gap:.25rem; padding:.25rem; background:var(--mist); border-radius:10px; }
.zx-tab { border:0; background:transparent; padding:.4rem .95rem; border-radius:8px; color:var(--muted); font:700 .76rem 'DM Sans',sans-serif; cursor:pointer; }
.zx-tab[aria-selected="true"] { background:#fff; color:var(--navy); box-shadow:0 1px 3px rgba(18,41,74,.12); }
.zx-scroll { overflow-x:auto; }
.zx-table { width:100%; border-collapse:collapse; font-size:.81rem; }
.zx-table th, .zx-table td { padding:.75rem 1.25rem; white-space:nowrap; text-align:left; border-bottom:1px solid var(--line); }
.zx-table th { background:#F7FAFE; color:var(--muted); font-size:.68rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
.zx-table tbody tr:last-child td { border-bottom:0; }
.zx-table tbody tr:hover td { background:#F8FBFE; }
.zx-table td:first-child { font-weight:700; color:var(--navy); }
.zx-table .zx-num { text-align:right; font-weight:700; font-variant-numeric:tabular-nums; }
.zx-table .zx-empty { text-align:center; color:var(--muted); font-weight:500; padding:2rem; }
.zx-pill { display:inline-block; padding:.2rem .6rem; border-radius:6px; background:var(--soft); font-size:.68rem; font-weight:700; }
.zx-card-foot { padding:.75rem 1.25rem; border-top:1px solid var(--line); text-align:right; }

.zx [hidden] { display:none !important; }

/* RESPONSIVE */
@media(max-width:1100px) {
    .zx-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .zx-row { grid-template-columns:minmax(0,1fr); }
}
@media(max-width:560px) {
    .zx { padding:0 0 1rem; }
    .zx-kpis { grid-template-columns:minmax(0,1fr); }
    .zx-head { padding:1.25rem; }
    .zx-head h1 { font-size:1.6rem; }
    .zx-btn { flex:1 1 40%; }
    .zx-chart { height:250px; }
    .zx-table th, .zx-table td { padding:.65rem .8rem; }
}

/* SKELETON */
.zx-skeleton { display:none; }
.zx.zx-loading .zx-skeleton { display:flex; position:absolute; inset:0; z-index:100; padding:0 .5rem; overflow:hidden; background:var(--mist); }
.zx.zx-loading .zx-real-content { visibility:hidden; }
.zx-sk { position:relative; overflow:hidden; border-radius:14px; background:var(--soft); }
.zx-sk::after { content:""; position:absolute; inset:0; transform:translateX(-100%); background:linear-gradient(90deg,transparent,rgba(255,255,255,.72),transparent); animation:zx-shimmer 1.4s infinite; }
@keyframes zx-shimmer { 100% { transform:translateX(100%); } }
@media(prefers-reduced-motion:reduce) { .zx-sk::after { animation:none; } }
</style>

<div class="zx">

    <div class="zx-skeleton zx-stack" aria-hidden="true">
        <div class="zx-sk" style="height:200px;flex:none"></div>
        <div class="zx-sk" style="height:38px;width:60%;flex:none"></div>
        <div class="zx-kpis">
            <div class="zx-sk" style="height:170px"></div>
            <div class="zx-sk" style="height:170px"></div>
            <div class="zx-sk" style="height:170px"></div>
            <div class="zx-sk" style="height:170px"></div>
        </div>
        <div class="zx-row">
            <div class="zx-sk" style="height:370px"></div>
            <div class="zx-sk" style="height:370px"></div>
        </div>
        <div class="zx-row">
            <div class="zx-sk" style="height:370px"></div>
            <div class="zx-sk" style="height:370px"></div>
        </div>
    </div>

    <div class="zx-real-content zx-stack">

        {{-- HEADER BANNER --}}
        <header class="zx-head">
            <div>
                <div class="zx-tags">
                    <span class="zx-tag"><i class="fas fa-store" aria-hidden="true"></i> MAIN BRANCH OVERVIEW</span>
                    <span class="zx-tag"><i class="far fa-calendar-alt" aria-hidden="true"></i> {{ now()->format('d M Y') }}</span>
                </div>
                <h1>Made for <b>Better Business.</b></h1>
                <p>Welcome to your Main Branch dashboard. Monitor daily sales, product availability, inventory and business transactions in one place.</p>
            </div>
        </header>

        {{-- QUICK ACTIONS (below the header) --}}
            @if($can(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW', 'PURCHASES_VIEW', 'INVENTORY_VIEW']))
                <nav class="zx-actions" aria-label="Quick actions">
                    @if($can(['RETAIL_POS_VIEW']))
                        <a class="zx-btn zx-btn-primary" href="{{ route('retail-pos.index') }}">
                            <i class="fas fa-cash-register" aria-hidden="true"></i> Retail POS
                        </a>
                    @endif

                    @if($can(['WHOLESALE_SALES_VIEW']))
                        <a class="zx-btn" href="{{ route('wholesale-sales.index') }}">
                            <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i> Wholesale Billing
                        </a>
                    @endif

                    @if($can(['PURCHASES_VIEW']))
                        <a class="zx-btn" href="{{ route('purchases.index') }}">
                            <i class="fas fa-truck" aria-hidden="true"></i> Purchases
                        </a>
                    @endif

                    @if($can(['INVENTORY_VIEW']))
                        <a class="zx-btn" href="{{ route('inventory.stock.index') }}">
                            <i class="fas fa-boxes" aria-hidden="true"></i> Branch Stock
                        </a>
                    @endif
                </nav>
            @endif

        {{-- KEY METRICS --}}
        <section class="zx-kpis" aria-label="Key metrics">
            <article class="zx-card zx-kpi">
                <div class="zx-kpi-top">
                    <span class="zx-label">Today's sales</span>
                    <span class="zx-icon"><i class="fas fa-shopping-cart" aria-hidden="true"></i></span>
                </div>
                <div class="zx-figure">{{ $inr($todaySales ?? 0) }}</div>
                <p class="zx-note">Posted today</p>
                <div class="zx-kpi-foot">
                    @if($can(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW']))
                        <a class="zx-link" href="{{ route('sales.index') }}">View sales <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
            </article>
            <article class="zx-card zx-kpi">
                <div class="zx-kpi-top">
                    <span class="zx-label">Total products</span>
                    <span class="zx-icon"><i class="fas fa-box" aria-hidden="true"></i></span>
                </div>
                <div class="zx-figure">{{ number_format($totalProducts ?? 0) }}</div>
                <p class="zx-note">Active master products</p>
                <div class="zx-kpi-foot">
                    @if($can(['PRODUCTS_VIEW']))
                        <a class="zx-link" href="{{ route('products.index') }}">View products <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
            </article>
            <article class="zx-card zx-kpi">
                <div class="zx-kpi-top">
                    <span class="zx-label">Stock quantity</span>
                    <span class="zx-icon"><i class="fas fa-boxes" aria-hidden="true"></i></span>
                </div>
                <div class="zx-figure">{{ number_format($totalStock ?? 0) }}</div>
                <p class="zx-note">Available in Main Branch</p>
                <div class="zx-kpi-foot">
                    @if($can(['INVENTORY_VIEW']))
                        <a class="zx-link" href="{{ route('inventory.stock.index') }}">View stock <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
            </article>
            <article class="zx-card zx-kpi">
                <div class="zx-kpi-top">
                    <span class="zx-label">Low stock</span>
                    <span class="zx-icon"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i></span>
                </div>
                <div class="zx-figure">{{ number_format($lowStockProducts ?? 0) }}</div>
                <p class="zx-note">Products needing attention</p>
                <div class="zx-kpi-foot">
                    @if($can(['INVENTORY_VIEW']))
                        <a class="zx-link" href="{{ route('inventory.stock.index') }}">Review stock <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </div>
            </article>
        </section>

        {{-- MONTHLY PERFORMANCE --}}
        <section class="zx-row">
            <article class="zx-card">
                <div class="zx-card-head">
                    <div>
                        <h2>Revenue overview</h2>
                        <p>Monthly sales and purchases, last 6 months</p>
                    </div>
                </div>
                <div class="zx-card-body">
                    <div class="zx-chart"><canvas id="zxRevenueChart" aria-label="Monthly sales and purchases" role="img"></canvas></div>
                </div>
            </article>

            <article class="zx-card">
                <div class="zx-card-head">
                    <div>
                        <h2>Performance summary</h2>
                        <p>Totals for the last 6 months</p>
                    </div>
                </div>
                <div class="zx-card-body">
                    <div class="zx-highlight">
                        <span class="zx-label">Total sales</span>
                        <span class="zx-figure">{{ $inr($sixMonthSales) }}</span>
                    </div>
                    <dl class="zx-list">
                        <div><dt>Total purchases</dt><dd>{{ $inr($sixMonthPurchases) }}</dd></div>
                        <div><dt>Sales minus purchases</dt><dd>{{ $inr($sixMonthSales - $sixMonthPurchases) }}</dd></div>
                        @if($monthSales->isNotEmpty())
                            <div><dt>Sales in {{ $monthLabels->last() }}</dt><dd>{{ $inr($monthSales->last()) }}</dd></div>
                            <div><dt>Purchases in {{ $monthLabels->last() }}</dt><dd>{{ $inr($monthPurchases->last()) }}</dd></div>
                        @endif
                    </dl>
                </div>
            </article>
        </section>

        {{-- WEEKLY ACTIVITY AND SALES MIX --}}
        <section class="zx-row">
            <article class="zx-card">
                <div class="zx-card-head">
                    <div>
                        <h2>Daily activity</h2>
                        <p>Posted sales and purchases, last 7 days</p>
                    </div>
                    <p>Sales <strong>{{ $inr($weekSales->sum()) }}</strong> &nbsp;|&nbsp; Purchases <strong>{{ $inr($weekPurchases->sum()) }}</strong></p>
                </div>
                <div class="zx-card-body">
                    @if($weekSales->sum() > 0 || $weekPurchases->sum() > 0)
                        <div class="zx-chart"><canvas id="zxSalesChart" aria-label="Daily sales and purchases" role="img"></canvas></div>
                    @else
                        <div class="zx-empty-box">No posted sales or purchases in the last 7 days.</div>
                    @endif
                </div>
            </article>

            <article class="zx-card">
                <div class="zx-card-head">
                    <div>
                        <h2>Sales mix</h2>
                        <p>Retail vs wholesale revenue</p>
                    </div>
                </div>
                <div class="zx-card-body">
                    @if($splitTotal > 0)
                        <div class="zx-donut"><canvas id="zxBreakdownChart" aria-label="Retail and wholesale share" role="img"></canvas></div>
                        <dl class="zx-list">
                            @foreach($splitLabels as $index => $label)
                                <div>
                                    <dt><span class="zx-dot {{ $index ? 'zx-dot-alt' : '' }}"></span>{{ $label }}</dt>
                                    <dd>{{ $inr($splitData[$index] ?? 0) }} &middot; {{ number_format((($splitData[$index] ?? 0) / $splitTotal) * 100, 1) }}%</dd>
                                </div>
                            @endforeach
                        </dl>
                    @else
                        <div class="zx-empty-box">No sales data yet.</div>
                    @endif
                </div>
            </article>
        </section>

        {{-- RECENT TRANSACTIONS --}}
        <section class="zx-card">
            <div class="zx-card-head">
                <div>
                    <h2>Recent transactions</h2>
                    <p>Latest five posted entries</p>
                </div>
                <div class="zx-tabs" role="tablist" aria-label="Transaction type">
                    <button type="button" class="zx-tab" role="tab" id="zx-tab-sales" aria-controls="zx-panel-sales" aria-selected="true">Sales</button>
                    <button type="button" class="zx-tab" role="tab" id="zx-tab-purchases" aria-controls="zx-panel-purchases" aria-selected="false">Purchases</button>
                </div>
            </div>

            <div class="zx-scroll" id="zx-panel-sales" role="tabpanel" aria-labelledby="zx-tab-sales">
                <table class="zx-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="zx-num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales ?? [] as $sale)
                            <tr>
                                <td>{{ $sale->invoice_number ?? 'N/A' }}</td>
                                <td>{{ $sale->customer?->customer_name ?? 'Walk-in Customer' }}</td>
                                <td>{{ $sale->sale_date ? \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d M Y') : 'N/A' }}</td>
                                <td><span class="zx-pill">Posted</span></td>
                                <td class="zx-num">{{ $inr($sale->grand_total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">No Main Branch sales records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="zx-scroll" id="zx-panel-purchases" role="tabpanel" aria-labelledby="zx-tab-purchases" hidden>
                <table class="zx-table">
                    <thead>
                        <tr>
                            <th>Purchase</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="zx-num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPurchases ?? [] as $purchase)
                            <tr>
                                <td>{{ $purchase->purchase_number ?? 'N/A' }}</td>
                                <td>{{ $purchase->supplier?->supplier_name ?? 'N/A' }}</td>
                                <td>{{ $purchase->purchase_date ? \Illuminate\Support\Carbon::parse($purchase->purchase_date)->format('d M Y') : 'N/A' }}</td>
                                <td><span class="zx-pill">Posted</span></td>
                                <td class="zx-num">{{ $inr($purchase->grand_total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="zx-empty">No Main Branch purchase records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="zx-card-foot">
                @if($can(['RETAIL_POS_VIEW', 'WHOLESALE_SALES_VIEW']))
                    <a class="zx-link" data-zx-for="sales" href="{{ route('sales.index') }}">View all sales <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                @endif
                @if($can(['PURCHASES_VIEW']))
                    <a class="zx-link" data-zx-for="purchases" href="{{ route('purchases.index') }}" hidden>View all purchases <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                @endif
            </div>
        </section>

    </div>{{-- /.zx-real-content --}}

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
                        backgroundColor: 'rgba(63,115,173,.08)',
                        fill: true,
                        cubicInterpolationMode: 'monotone',
                        borderWidth: 2.5,
                        pointRadius: 2.5,
                        pointHoverRadius: 5,
                        pointBackgroundColor: navy,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5
                    },
                    {
                        label: secondLabel,
                        data: secondData || [],
                        borderColor: sky,
                        backgroundColor: 'transparent',
                        cubicInterpolationMode: 'monotone',
                        borderWidth: 2.5,
                        borderDash: [6, 5],
                        pointRadius: 2.5,
                        pointHoverRadius: 5,
                        pointBackgroundColor: sky,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5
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
                        position: 'top',
                        align: 'end',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            color: muted,
                            padding: 18,
                            boxWidth: 7,
                            boxHeight: 7,
                            font: {
                                family: 'DM Sans',
                                size: 11,
                                weight: '600'
                            }
                        }
                    },

                    tooltip: {
                        backgroundColor: '#17375C',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: {
                            family: 'Outfit',
                            size: 12,
                            weight: '700'
                        },
                        bodyFont: {
                            family: 'DM Sans',
                            size: 12
                        },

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
                            color: muted,
                            font: {
                                family: 'DM Sans',
                                size: 11
                            }
                        }
                    },

                    y: {
                        beginAtZero: true,

                        grid: {
                            color: 'rgba(141,178,218,.18)'
                        },

                        ticks: {
                            color: muted,
                            maxTicksLimit: 5,

                            font: {
                                family: 'DM Sans',
                                size: 11
                            },

                            callback: function(value) {
                                return '₹' + new Intl.NumberFormat('en-IN', {
                                    notation: 'compact',
                                    maximumFractionDigits: 1
                                }).format(value);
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

    if (breakdownCanvas) {
        new Chart(breakdownCanvas, {
            type: 'doughnut',

            data: {
                labels: breakdownData.labels || [],

                datasets: [{
                    data: breakdownData.data || [],
                    backgroundColor: [navy, sky],
                    borderWidth: 4,
                    borderColor: '#fff',
                    hoverOffset: 6,
                    spacing: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#17375C',
                        padding: 12,
                        cornerRadius: 8,

                        bodyFont: {
                            family: 'DM Sans',
                            size: 12
                        },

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

/* RECENT TRANSACTION TABS */
(function () {
    const tabs = document.querySelectorAll('.zx-tab');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (other) {
                const active = other === tab;
                const name = other.id.replace('zx-tab-', '');

                other.setAttribute('aria-selected', String(active));
                document.getElementById('zx-panel-' + name).hidden = !active;

                const link = document.querySelector('[data-zx-for="' + name + '"]');
                if (link) link.hidden = !active;
            });
        });
    });
})();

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

    window.addEventListener('load', function () {
        setTimeout(finishDashboardLoading, 300);
    });

    setTimeout(finishDashboardLoading, 5000);
})();
</script>

@endsection