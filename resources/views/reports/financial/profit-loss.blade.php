@extends('layouts.admin')

@section('title', 'Profit & Loss Report')

@section('content')

@php
    $money = fn ($value) => ((float) $value < 0 ? '-' : '') . '₹' . number_format(abs((float) $value), 2);

    $companyLogoUrl = !empty($companyLogo) ? asset('storage/' . $companyLogo) : null;
    $branchLabel = $selectedBranch->branch_name ?? 'All Branches';

    $fromLabel = \Carbon\Carbon::parse($fromDate)->format('d M Y');
    $toLabel = \Carbon\Carbon::parse($toDate)->format('d M Y');

    $isProfit = (float) $netProfit >= 0;
    $grossMargin = (float) $totalSales > 0 ? ((float) $grossProfit / (float) $totalSales) * 100 : 0;
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35); --grid:#9FB3C8;
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }
    .zap-ui .print-only { display:none; }

    /* ---------- Hero banner ---------- */
    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .zap-ui .zap-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zap-page-title { margin:0 0 3px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title, .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .zap-sec-kicker { display:block; margin-bottom:2px; font-family:var(--f-body); font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--blue); }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }

    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    .zap-ui .zap-filter { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; align-items:end; }
    .zap-ui .zap-filter-actions { display:flex; gap:8px; }

    /* ---------- Stat cards (screen only) ---------- */
    .zap-ui .zap-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; margin-bottom:1.3rem; }
    .zap-ui .zap-stat {
        display:flex; align-items:center; gap:14px; padding:18px 20px; border-radius:26px; background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
        transition:transform .25s ease, box-shadow .25s ease;
    }
    .zap-ui .zap-stat:hover { transform:translateY(-3px); }
    .zap-ui .zap-stat-ico {
        width:48px; height:48px; flex:none; display:grid; place-items:center; border-radius:16px; color:#fff; font-size:1.05rem;
        background:linear-gradient(145deg,var(--blue),var(--royal)); box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }
    .zap-ui .zap-stat-ico.is-ok { background:linear-gradient(145deg,#3FAE82,var(--ok)); box-shadow:0 12px 22px -14px rgba(46,139,99,.9); }
    .zap-ui .zap-stat-ico.is-bad { background:linear-gradient(145deg,#D9726F,var(--bad)); box-shadow:0 12px 22px -14px rgba(192,82,79,.9); }
    .zap-ui .zap-stat-ico.is-navy { background:linear-gradient(145deg,var(--royal),var(--navy)); }
    .zap-ui .zap-stat-label { font-size:12px; font-weight:600; color:var(--muted); }
    .zap-ui .zap-stat-value { margin-top:2px; font-family:var(--f-head); font-size:1.3rem; font-weight:700; color:var(--navy); letter-spacing:-.01em; }
    .zap-ui .zap-stat-value.is-ok { color:var(--ok); }
    .zap-ui .zap-stat-value.is-bad { color:var(--bad); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); width:100%; }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:14px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .table tfoot td { padding:14px 20px; background:var(--sky-lt); color:var(--navy); font-weight:800; font-size:13.5px; border-top:1px solid var(--line); }
    .zap-ui .table tr.net-row td { background:var(--navy); color:#fff; font-family:var(--f-head); font-size:14px; font-weight:700; border:0; }
    .zap-ui .table tr.grp td { background:var(--mist); font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; padding:10px 20px; }
    .zap-ui .table tr.sub-total td { background:var(--sky-lt); font-weight:800; }
    .zap-ui .zap-r { text-align:right !important; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .zap-ui .zap-c { text-align:center !important; }
    .zap-ui .zap-indent { padding-left:38px !important; }

    /* readable black text in body cells */
    .zap-ui .table tbody td,
    .zap-ui .table tbody td * { color:#000 !important; }
    .zap-ui .table tbody tr.grp td { color:var(--royal) !important; }
    .zap-ui .table tbody td.txt-in, .zap-ui .table tbody td.txt-in * { color:var(--ok) !important; font-weight:700; }
    .zap-ui .table tbody td.txt-out, .zap-ui .table tbody td.txt-out * { color:var(--bad) !important; font-weight:700; }
    .zap-ui .table tbody td.zap-note, .zap-ui .table tbody td.zap-note * { color:var(--muted) !important; }
    .zap-ui .table tbody td.zap-empty, .zap-ui .table tbody td.zap-empty * { color:var(--muted) !important; }

    .zap-ui .zap-empty { padding:30px 20px !important; text-align:center; font-style:italic; }
    .zap-ui .zap-footnote { margin:0 0 1.3rem; font-size:12px; color:var(--muted); }

    @media (max-width:575.98px) { .zap-ui .zap-hero { padding:1.2rem; } }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-stat, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-stat:hover { transform:none; }
    }

    /* =========================================================
       PRINT: SAME STYLE AS LOCKED A4 INVOICE
    ========================================================= */
    @media print {
        @page { size:A4 landscape; margin:10mm 10mm 14mm; }

        html, body, .wrapper, .content-wrapper, .content, .container-fluid {
            margin:0 !important; padding:0 !important; width:100% !important;
            background:#fff !important; min-height:0 !important;
            -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important;
        }

        .no-print, .main-sidebar, .main-header, .main-footer, .content-header { display:none !important; }

        .zap-ui, .zap-ui * { font-family:Arial,Helvetica,sans-serif !important; }
        .zap-ui { font-size:10px; line-height:1.4; color:#111; }

        .zap-ui .print-only { display:block; }
        .zap-ui table.print-only { display:table; }

        .zap-ui table.p-grid { width:100%; border-collapse:collapse; margin:0; }
        .zap-ui table.p-grid + table.p-grid { margin-top:-1px; }
        .zap-ui table.p-grid td { border:1px solid var(--grid); padding:6px 9px; font-size:10px; vertical-align:middle; color:#111; }
        .zap-ui table.p-grid td.k { width:11%; background:var(--mist) !important; color:var(--navy); font-weight:700; }
        .zap-ui table.p-grid td.ttl { background:var(--navy) !important; color:#fff; text-align:center; font-size:14px; font-weight:800; letter-spacing:.14em; }
        .zap-ui .lh-brand { display:flex; align-items:center; gap:12px; }
        .zap-ui .lh-brand img { max-width:70px; max-height:56px; object-fit:contain; }
        .zap-ui .lh-logo { width:46px; height:46px; display:grid; place-items:center; background:var(--navy) !important; color:#fff; font-size:24px; font-weight:800; }
        .zap-ui .lh-brand h1 { margin:0; font-size:19px; font-weight:800; color:var(--navy); }
        .zap-ui .lh-brand p { margin:2px 0 0; font-size:10px; font-weight:700; color:#111; }

        .zap-ui .card { margin:10px 0 0; border:0; border-radius:0; box-shadow:none !important; background:#fff !important; overflow:visible; }
        .zap-ui .card-header {
            padding:6px 9px; background:var(--mist) !important; border:1px solid var(--grid); border-bottom:0;
            break-after:avoid; page-break-after:avoid;
        }
        .zap-ui .card-title, .zap-ui .card-header h5 { font-size:10px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:var(--navy); }
        .zap-ui .zap-title-ico, .zap-ui .zap-count-pill, .zap-ui .zap-sec-kicker { display:none !important; }
        .zap-ui .table-responsive { overflow:visible !important; }

        .zap-ui .table { width:100%; border-collapse:collapse; font-size:10px; }
        .zap-ui .table thead { display:table-header-group; }
        .zap-ui .table tfoot { display:table-row-group; }
        .zap-ui .table tr { break-inside:avoid; page-break-inside:avoid; }

        .zap-ui .table thead th {
            padding:6px 9px; background:var(--navy) !important; color:#fff !important;
            border:1px solid var(--navy); font-size:9.5px; font-weight:700; letter-spacing:.05em;
            text-transform:uppercase; text-align:left;
        }
        .zap-ui .table thead th.zap-r { text-align:right !important; }
        .zap-ui .table thead th.zap-c { text-align:center !important; }

        .zap-ui .table td { padding:6px 9px; border:1px solid var(--grid); font-size:10px; font-weight:400; vertical-align:middle; }
        .zap-ui .zap-indent { padding-left:22px !important; }

        .zap-ui .table tbody td, .zap-ui .table tbody td * { color:#111 !important; }
        .zap-ui .table tbody td.txt-in, .zap-ui .table tbody td.txt-in * { color:#1F7A52 !important; }
        .zap-ui .table tbody td.txt-out, .zap-ui .table tbody td.txt-out * { color:#B0443F !important; }
        .zap-ui .table tbody tr.grp td { background:var(--mist) !important; color:var(--navy) !important; font-size:9px; font-weight:800; padding:5px 9px; }
        .zap-ui .table tbody tr.sub-total td { background:var(--sky-lt) !important; font-weight:800; }

        .zap-ui .table tfoot td { padding:6px 9px; background:var(--sky-lt) !important; color:var(--navy) !important; border:1px solid var(--grid); font-size:10px; font-weight:800; }
        .zap-ui .table tr.net-row td { background:var(--navy) !important; color:#fff !important; border-color:var(--navy); font-size:11px; font-weight:800; }

        .zap-ui .zap-empty { padding:14px 9px !important; }
        .zap-ui .zap-footnote { margin:6px 0 0; font-size:8.5px; color:#5B6E85; }

        .zap-ui .print-foot {
            position:fixed; left:0; right:0; bottom:0; display:flex !important; justify-content:space-between;
            padding-top:4px; border-top:2px solid var(--navy); background:#fff; font-size:8px; color:#5B6E85;
        }
        .zap-ui .print-foot strong { color:var(--navy); }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page header --}}
    <div class="zap-hero no-print">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-chart-line"></i></div>
            <div>
                <p class="zap-crumb">Financial Reports / Profitability</p>
                <h3 class="zap-page-title">Profit &amp; Loss Report</h3>
                <p class="zap-page-sub">Review sales revenue, product costs, expenses and business profitability.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('reports.financial.index') }}" class="zap-btn is-white">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <button type="button" class="zap-btn is-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card no-print">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-filter"></i></span> Report Filters
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('reports.financial.profit-loss') }}">
                <div class="zap-filter">

                    <div>
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>

                    <div>
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>

                    @if(!auth()->user()->branch_id)
                        <div>
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select form-control">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ (string) $branchId === (string) $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="zap-filter-actions">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>
                        <a href="{{ route('reports.financial.profit-loss') }}" class="zap-btn is-edit">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stat cards (screen only) --}}
    <div class="zap-stats no-print">

        <div class="zap-stat">
            <div class="zap-stat-ico"><i class="fas fa-shopping-bag"></i></div>
            <div>
                <div class="zap-stat-label">Net Sales (Excl. GST)</div>
                <div class="zap-stat-value">{{ $money($totalSales) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-bad"><i class="fas fa-boxes"></i></div>
            <div>
                <div class="zap-stat-label">Cost of Goods Sold</div>
                <div class="zap-stat-value is-bad">{{ $money($costOfGoodsSold) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-navy"><i class="fas fa-coins"></i></div>
            <div>
                <div class="zap-stat-label">Gross Profit</div>
                <div class="zap-stat-value {{ (float) $grossProfit >= 0 ? 'is-ok' : 'is-bad' }}">{{ $money($grossProfit) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico {{ $isProfit ? 'is-ok' : 'is-bad' }}">
                <i class="fas {{ $isProfit ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
            </div>
            <div>
                <div class="zap-stat-label">{{ $isProfit ? 'Net Profit' : 'Net Loss' }}</div>
                <div class="zap-stat-value {{ $isProfit ? 'is-ok' : 'is-bad' }}">{{ $money($netProfit) }}</div>
            </div>
        </div>

    </div>

    {{-- Print letterhead (grid) --}}
    <table class="p-grid print-only">
        <colgroup>
            <col style="width:58%"><col style="width:42%">
        </colgroup>
        <tr>
            <td>
                <div class="lh-brand">
                    @if($companyLogoUrl)
                        <img src="{{ $companyLogoUrl }}" alt="Company Logo">
                    @else
                        <div class="lh-logo">{{ strtoupper(mb_substr($companyName, 0, 1)) }}</div>
                    @endif
                    <div>
                        <h1>{{ $companyName }}</h1>
                        <p>Profit &amp; Loss Statement</p>
                    </div>
                </div>
            </td>
            <td class="ttl">PROFIT &amp; LOSS STATEMENT</td>
        </tr>
    </table>

    <table class="p-grid print-only">
        <tr>
            <td class="k">Report Period</td>
            <td>{{ $fromLabel }} to {{ $toLabel }}</td>
            <td class="k">Branch</td>
            <td>{{ $branchLabel }}</td>
            <td class="k">Generated</td>
            <td>{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    {{-- A. Statement --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-file-invoice-dollar"></i></span>
                    <span><span class="zap-sec-kicker">Section A · Statement</span>Profit &amp; Loss Statement</span>
                </h5>
                <span class="zap-count-pill">{{ $fromLabel }} – {{ $toLabel }}</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table align-middle mb-0">
                <colgroup>
                    <col style="width:75%"><col style="width:25%">
                </colgroup>
                <thead>
                    <tr>
                        <th>Particulars</th>
                        <th class="zap-r">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="grp"><td colspan="2">Revenue</td></tr>
                    <tr>
                        <td class="zap-indent">Net Sales Revenue (excluding GST)</td>
                        <td class="zap-r">{{ $money($totalSales) }}</td>
                    </tr>
                    <tr>
                        <td class="zap-indent zap-note">Sales Discounts (information only)</td>
                        <td class="zap-r zap-note">{{ $money($totalDiscount) }}</td>
                    </tr>
                    <tr class="sub-total">
                        <td>Total Net Sales Revenue</td>
                        <td class="zap-r">{{ $money($totalSales) }}</td>
                    </tr>

                    <tr class="grp"><td colspan="2">Cost of Goods Sold</td></tr>
                    <tr>
                        <td class="zap-indent">Cost of Products Sold</td>
                        <td class="zap-r txt-out">{{ $money($costOfGoodsSold) }}</td>
                    </tr>
                    <tr class="sub-total">
                        <td>Gross Profit</td>
                        <td class="zap-r">{{ $money($grossProfit) }}</td>
                    </tr>

                    <tr class="grp"><td colspan="2">Operating Expenses</td></tr>
                    @forelse($expenseDetails as $expense)
                        <tr>
                            <td class="zap-indent">{{ $expense->expense_title }}</td>
                            <td class="zap-r">{{ $money($expense->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="zap-empty">No approved expenses found for this period.</td>
                        </tr>
                    @endforelse
                    <tr class="sub-total">
                        <td>Total Operating Expenses</td>
                        <td class="zap-r">{{ $money($totalExpenses) }}</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr class="net-row">
                        <td>{{ $isProfit ? 'NET PROFIT' : 'NET LOSS' }}</td>
                        <td class="zap-r">{{ $money($netProfit) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- B. Profitability ratios --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-percent"></i></span>
                <span><span class="zap-sec-kicker">Section B · Ratios</span>Profitability Summary</span>
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="zap-c">Gross Profit Margin</th>
                        <th class="zap-c">Net Profit Margin</th>
                        <th class="zap-c">Total Expenses</th>
                        <th class="zap-c">Result</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="zap-c">{{ number_format($grossMargin, 2) }}%</td>
                        <td class="zap-c">{{ number_format($profitMargin, 2) }}%</td>
                        <td class="zap-c">{{ $money($totalExpenses) }}</td>
                        <td class="zap-c {{ $isProfit ? 'txt-in' : 'txt-out' }}">{{ $isProfit ? 'Profit' : 'Loss' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <p class="zap-footnote">
        This report uses recorded sale item costs and approved expenses. GST is excluded from sales revenue.
    </p>

    {{-- Print footer (every page) --}}
    <div class="print-foot print-only" style="display:none;">
        <div>
            <strong>{{ $companyName }}</strong>
            · Profit &amp; Loss Statement · {{ $fromLabel }} to {{ $toLabel }}
        </div>
        <div>Generated {{ now()->format('d M Y, h:i A') }} · ZAPCODEX</div>
    </div>

</div>

@endsection