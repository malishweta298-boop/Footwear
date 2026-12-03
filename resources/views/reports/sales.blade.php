@extends('layouts.admin')

@section('title', 'Sales Analytics')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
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
        --ok-soft:#E1F3EA;
        --bad:#C0524F;
        --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif;
        --f-body:'DM Sans',system-ui,sans-serif;

        color:var(--navy-2);
        font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    /* ================= SCREEN UI ================= */

    .zap-ui .zap-hero {
        position:relative;
        overflow:hidden;
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:16px;
        padding:1.4rem 1.8rem;
        margin-bottom:1.3rem;
        border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:"";
        position:absolute;
        right:-70px;
        top:-120px;
        width:320px;
        height:320px;
        border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:"";
        position:absolute;
        left:42%;
        bottom:-130px;
        width:210px;
        height:210px;
        border-radius:50%;
        background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * { position:relative; z-index:1; }

    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }

    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none;
        display:grid; place-items:center;
        border-radius:20px; background:#fff;
        color:var(--blue); font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700;
        letter-spacing:.18em; text-transform:uppercase; color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700;
        font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; transition:.2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
        margin-bottom:22px;
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title {
        margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700;
        color:var(--navy); display:flex; align-items:center; gap:10px;
    }
    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }
    .zap-ui .card-body { padding:24px; }

    .zap-ui .period-tabs {
        display:flex; flex-wrap:wrap; gap:7px; padding:5px;
        background:var(--mist); border-radius:999px;
    }
    .zap-ui .period-btn {
        border:0; border-radius:999px; padding:8px 18px; background:transparent;
        color:var(--muted); font-size:12.5px; font-weight:700; cursor:pointer; transition:.2s ease;
    }
    .zap-ui .period-btn.active {
        background:var(--royal); color:#fff; box-shadow:0 5px 12px -7px rgba(18,41,74,.7);
    }

    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2); font-size:13px;
    }
    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        border-color:var(--blue); background:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .kpi-grid {
        display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:22px;
    }
    .zap-ui .kpi-card {
        position:relative; overflow:hidden; padding:20px;
        border:1px solid var(--line); border-radius:22px; background:#fff;
        box-shadow:0 10px 25px -22px rgba(18,41,74,.5);
    }
    .zap-ui .kpi-card::after {
        content:""; position:absolute; right:-25px; bottom:-35px;
        width:105px; height:105px; border-radius:50%;
        background:var(--kpi-soft,var(--mist)); opacity:.8;
    }
    .zap-ui .kpi-top {
        position:relative; z-index:1; display:flex; align-items:center;
        justify-content:space-between; gap:8px; margin-bottom:15px;
    }
    .zap-ui .kpi-label { color:var(--muted); font-size:12px; font-weight:700; }
    .zap-ui .kpi-icon {
        width:40px; height:40px; display:grid; place-items:center; border-radius:13px;
        background:var(--kpi-soft,var(--mist)); color:var(--kpi-color,var(--blue)); font-size:16px;
    }
    .zap-ui .kpi-value {
        position:relative; z-index:1; font-family:var(--f-head);
        font-size:clamp(1.25rem,2vw,1.8rem); font-weight:800; color:var(--navy);
        overflow-wrap:anywhere;
    }
    .zap-ui .kpi-note { position:relative; z-index:1; margin-top:5px; color:var(--muted); font-size:11px; }

    .zap-ui .trend-item {
        display:grid; grid-template-columns:75px 1fr 115px;
        align-items:center; gap:12px; margin-bottom:17px;
    }
    .zap-ui .trend-label { color:var(--muted); font-size:12px; font-weight:700; }
    .zap-ui .trend-track { height:12px; overflow:hidden; border-radius:999px; background:var(--mist); }
    .zap-ui .trend-fill {
        height:100%; min-width:2px; border-radius:999px;
        background:linear-gradient(90deg,var(--sky),var(--royal));
    }
    .zap-ui .trend-value { text-align:right; color:var(--navy); font-size:12px; font-weight:700; }

    .zap-ui .summary-row {
        display:flex; justify-content:space-between; align-items:center; gap:12px;
        padding:12px 0; border-bottom:1px solid var(--line); font-size:13px;
    }
    .zap-ui .summary-row:last-child { border-bottom:0; }
    .zap-ui .summary-label { color:var(--muted); font-weight:600; }
    .zap-ui .summary-value { color:var(--navy); font-weight:700; text-align:right; }
    .zap-ui .summary-total { margin-top:10px; padding:14px; border-radius:13px; background:var(--mist); }

    .zap-ui .zap-badge {
        display:inline-flex; align-items:center; gap:6px; padding:5px 12px;
        border-radius:999px; font-size:11px; font-weight:700; white-space:nowrap;
    }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    .zap-ui .table {
        --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2);
    }
    .zap-ui .table thead th {
        padding:14px 16px; background:var(--mist); border-bottom:1px solid var(--line);
        color:var(--muted); font-size:10.5px; font-weight:700; letter-spacing:.07em;
        text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td {
        padding:14px 16px; border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle; font-size:12.5px;
    }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table .strong { color:var(--navy); font-weight:700; }
    .zap-ui .table-responsive { border-radius:0 0 20px 20px; }
    .zap-ui .zap-empty { padding:35px 20px !important; text-align:center; color:var(--muted); }

    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }

    .zap-ui .alert { border:0; border-radius:15px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }

    @media(max-width:991px) {
        .zap-ui .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media(max-width:575px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .kpi-grid { grid-template-columns:1fr; }
        .zap-ui .trend-item { grid-template-columns:55px 1fr 90px; gap:7px; }
    }

    /* ================= PRINT DOCUMENT (hidden on screen) ================= */

    .print-doc { display:none; }

    @page {
        size: A4 portrait;
        margin: 12mm 11mm 16mm;

        @bottom-left {
            content: "{{ addslashes($company?->name ?? 'Happy Feets') }} - Sales Report";
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7pt;
            color: #5F7592;
        }
        @bottom-right {
            content: "Page " counter(page) " of " counter(pages);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7pt;
            color: #5F7592;
        }
    }

    @media print {
        html, body {
            background:#fff !important;
            color:#1d2d43 !important;
            font-family:Arial, Helvetica, sans-serif !important;
            font-size:9pt !important;
            -webkit-print-color-adjust:exact !important;
            print-color-adjust:exact !important;
        }

        /* Hide the whole admin layout, show only the print document */
        body * { visibility:hidden !important; }

        .sales-report .screen-only { display:none !important; }

        .print-doc,
        .print-doc * { visibility:visible !important; }

        .print-doc {
            display:block !important;
            position:absolute !important;
            top:0; left:0;
            width:100% !important;
            margin:0 !important;
            padding:0 !important;
            background:#fff !important;
            color:#1d2d43;
            line-height:1.35;
        }

        /* ---------- Letterhead ---------- */
        .pd-head {
            display:grid;
            grid-template-columns:1fr auto;
            align-items:center;
            gap:14px;
            padding-bottom:10px;
            border-bottom:3px solid #12294A;
        }
        .pd-brand { display:flex; align-items:center; gap:12px; }
        .pd-logo { width:60px; height:46px; object-fit:contain; }
        .pd-company {
            margin:0; font-size:18pt; font-weight:800; color:#12294A;
            line-height:1.1; letter-spacing:.3px;
        }
        .pd-tagline {
            margin:3px 0 0; font-size:7.5pt; color:#5F7592;
            letter-spacing:1.4px; text-transform:uppercase;
        }
        .pd-title-box { text-align:right; }
        .pd-title {
            margin:0; font-size:15pt; font-weight:800; color:#17375C; letter-spacing:1.5px;
        }
        .pd-subtitle { margin:3px 0 0; font-size:7.5pt; color:#5F7592; }

        .pd-accent {
            height:3px; margin:2px 0 10px;
            background:linear-gradient(90deg,#3F73AD,#B9D0EA);
        }

        /* ---------- Meta grid table ---------- */
        .pd-meta {
            width:100%; border-collapse:collapse; margin-bottom:12px;
            border:1px solid #B9D0EA;
        }
        .pd-meta th, .pd-meta td {
            padding:5px 8px; border:1px solid #D3E1F0; font-size:8pt; text-align:left;
        }
        .pd-meta th {
            width:15%; background:#EEF4FB; color:#17375C;
            font-size:7pt; text-transform:uppercase; letter-spacing:.5px;
        }
        .pd-meta td { width:18.33%; font-weight:700; color:#12294A; }

        /* ---------- Section headings ---------- */
        .pd-section { margin-bottom:12px; break-inside:avoid; page-break-inside:avoid; }
        .pd-section.allow-break { break-inside:auto; page-break-inside:auto; }

        .pd-h {
            display:flex; align-items:center; gap:7px;
            margin:0 0 5px; padding:5px 9px;
            background:#17375C; color:#fff !important;
            font-size:8.5pt; font-weight:700; letter-spacing:.8px; text-transform:uppercase;
        }
        .pd-h span.no {
            display:inline-block; min-width:16px; padding:1px 5px;
            background:#fff; color:#17375C !important;
            font-size:7.5pt; font-weight:800; text-align:center; border-radius:2px;
        }

        .pd-two {
            display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:12px;
        }
        .pd-two .pd-section { margin-bottom:0; }

        /* ---------- Tables ---------- */
        .pd-table {
            width:100%; border-collapse:collapse; table-layout:auto;
            border:1px solid #B9D0EA; font-size:8pt;
        }
        .pd-table thead { display:table-header-group; }
        .pd-table tfoot { display:table-footer-group; }
        .pd-table tr { break-inside:avoid; page-break-inside:avoid; }

        .pd-table th {
            padding:6px 7px; background:#DCE8F4; color:#12294A;
            border:1px solid #B9D0EA; font-size:7.3pt; font-weight:800;
            text-transform:uppercase; letter-spacing:.3px; text-align:left;
        }
        .pd-table td {
            padding:5px 7px; border:1px solid #DCE5EF; color:#263D58; vertical-align:middle;
        }
        .pd-table tbody tr:nth-child(even) td { background:#F7FAFD; }

        .pd-table .num { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
        .pd-table .ctr { text-align:center; }
        .pd-table .b { font-weight:700; color:#12294A; }

        .pd-table tfoot td, .pd-table tr.total td {
            background:#EEF4FB !important; border-top:2px solid #17375C;
            font-weight:800; color:#12294A;
        }
        .pd-table tr.highlight td {
            background:#E1ECF8 !important; border-top:2px solid #17375C;
            font-weight:800; color:#12294A; font-size:8.5pt;
        }
        .pd-table .empty { padding:10px; text-align:center; color:#5F7592; font-style:italic; }

        .pd-bar {
            display:block; height:6px; background:#EEF4FB;
            border:1px solid #D3E1F0; border-radius:2px; overflow:hidden;
        }
        .pd-bar i { display:block; height:100%; background:#3F73AD; }

        .pd-type {
            display:inline-block; padding:1px 6px; border:1px solid #B9D0EA;
            background:#F3F7FB; color:#24507F; font-size:7pt; font-weight:700; border-radius:2px;
        }

        /* ---------- Footer / sign-off ---------- */
        .pd-sign {
            width:100%; margin-top:26px; border-collapse:collapse;
            break-inside:avoid; page-break-inside:avoid;
        }
        .pd-sign td {
            width:33.33%; padding:0 14px; text-align:center;
            font-size:7.5pt; color:#52677F; vertical-align:bottom;
        }
        .pd-sign .line {
            display:block; margin-bottom:4px; padding-top:30px;
            border-bottom:1px solid #17375C;
        }
        .pd-note {
            margin-top:12px; padding-top:6px; border-top:1px solid #D3E1F0;
            text-align:center; font-size:7pt; color:#5F7592;
        }
    }

    @media screen {
        .sales-report .zap-hero-actions {
            display:flex !important; align-items:center; justify-content:flex-end;
        }
    }
</style>

@php
    $reportCompany  = $company?->name ?? 'Happy Feets';
    $branchLabel    = $selectedBranchId
        ? optional($branches->firstWhere('id', $selectedBranchId))->branch_name
        : 'All Branches';
    $grossSales     = (float) $summary->gross_sales;
    $returnedAmount = (float) $returnSummary->returned_amount;
    $netSales       = $grossSales - $returnedAmount;
    $collected      = (float) $summary->collected_amount;
    $collectionRate = $grossSales > 0 ? ($collected / $grossSales) * 100 : 0;
    $invoiceCount   = (int) $summary->invoice_count;
    $avgInvoice     = $invoiceCount > 0 ? $grossSales / $invoiceCount : 0;
    $trendMax       = max((float) $salesTrend->max('total_sales'), 1);
    $trendSum       = max((float) $salesTrend->sum('total_sales'), 1);
    $typeSum        = max((float) $typeSummary->sum('total'), 1);
    $paySum         = max((float) $paymentSummary->sum('total'), 1);
@endphp

<div class="container-fluid zap-ui sales-report">

    {{-- ===================== SCREEN VERSION ===================== --}}

    {{-- Page Header --}}
    <div class="zap-hero screen-only">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-chart-line"></i>
            </div>

            <div>
                <p class="zap-crumb">Business Intelligence</p>
                <h3 class="zap-page-title">Sales Analytics</h3>
                <p class="zap-page-sub">
                    Monitor sales performance, collections and business growth
                </p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <button type="button" onclick="window.print()" class="zap-btn is-white">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card screen-only">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico">
                    <i class="fas fa-sliders-h"></i>
                </span>
                Report Filters
            </h5>
        </div>

        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="fw-bold" style="color:var(--navy);">
                        Select Report Period
                    </div>
                    <small style="color:var(--muted);">
                        View sales by day, week or month
                    </small>
                </div>

                <div class="period-tabs">
                    @foreach(['daily'=>'Daily','weekly'=>'Weekly','monthly'=>'Monthly'] as $key => $label)
                        <button
                            type="button"
                            onclick="document.getElementById('reportPeriod').value='{{ $key }}'; document.getElementById('salesReportFilter').requestSubmit();"
                            class="period-btn {{ $period === $key ? 'active' : '' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('reports.sales.index') }}" method="GET" id="salesReportFilter">
                <input type="hidden" id="reportPeriod" name="period" value="{{ $period }}">

                <div class="row g-3 align-items-end">

                    @if(auth()->user()->branch_id === null)
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ (string)$selectedBranchId === (string)$branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Sale Type</label>
                        <select name="sale_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="retail" {{ request('sale_type') === 'retail' ? 'selected' : '' }}>Retail</option>
                            <option value="wholesale" {{ request('sale_type') === 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                        </select>
                    </div>

                    <div class="col-lg-1 col-md-6">
                        <button type="submit" class="zap-btn is-primary w-100">
                            <i class="fas fa-filter"></i>
                            Apply
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- KPI Cards (screen only) --}}
    <div class="kpi-grid screen-only">

        <div class="kpi-card" style="--kpi-soft:#DCE8F4;--kpi-color:#24507F;">
            <div class="kpi-top">
                <span class="kpi-label">Total Sales</span>
                <span class="kpi-icon"><i class="fas fa-wallet"></i></span>
            </div>
            <div class="kpi-value">₹{{ number_format((float)$summary->gross_sales, 2) }}</div>
            <div class="kpi-note">Completed sales value</div>
        </div>

        <div class="kpi-card" style="--kpi-soft:#E1F3EA;--kpi-color:#2E8B63;">
            <div class="kpi-top">
                <span class="kpi-label">Total Invoices</span>
                <span class="kpi-icon"><i class="fas fa-file-invoice"></i></span>
            </div>
            <div class="kpi-value">{{ number_format((int)$summary->invoice_count) }}</div>
            <div class="kpi-note">Completed invoices</div>
        </div>

        <div class="kpi-card" style="--kpi-soft:#EEF4FB;--kpi-color:#3F73AD;">
            <div class="kpi-top">
                <span class="kpi-label">Amount Collected</span>
                <span class="kpi-icon"><i class="fas fa-money-bill-wave"></i></span>
            </div>
            <div class="kpi-value">₹{{ number_format((float)$summary->collected_amount, 2) }}</div>
            <div class="kpi-note">Payments received</div>
        </div>

        <div class="kpi-card" style="--kpi-soft:#FBE6E5;--kpi-color:#C0524F;">
            <div class="kpi-top">
                <span class="kpi-label">Units Sold</span>
                <span class="kpi-icon"><i class="fas fa-boxes"></i></span>
            </div>
            <div class="kpi-value">{{ number_format((float)$unitsSold) }}</div>
            <div class="kpi-note">Total item quantity sold</div>
        </div>

    </div>

    {{-- Sales Trend (screen) --}}
    <div class="card screen-only">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-chart-bar"></i></span>
                Sales Trend
            </h5>
        </div>

        <div class="card-body">
            @forelse($salesTrend as $trend)
                @php
                    $barWidth = ((float)$trend->total_sales / $trendMax) * 100;
                @endphp

                <div class="trend-item">
                    <div class="trend-label">{{ $trend->period_label }}</div>

                    <div class="trend-track">
                        <div class="trend-fill" style="width:{{ $barWidth }}%;"></div>
                    </div>

                    <div class="trend-value">₹{{ number_format((float)$trend->total_sales, 2) }}</div>
                </div>
            @empty
                <div class="zap-empty">
                    <i class="fas fa-chart-line fa-2x mb-2"></i>
                    <div>No sales trend data available for this period.</div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Breakdowns (screen) --}}
    <div class="row g-3 screen-only">

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="zap-title-ico"><i class="fas fa-calculator"></i></span>
                        Sales Breakdown
                    </h5>
                </div>

                <div class="card-body">
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">₹{{ number_format((float)$summary->subtotal, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Discounts</span>
                        <span class="summary-value">₹{{ number_format((float)$summary->discount_amount, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Gross Sales</span>
                        <span class="summary-value">₹{{ number_format((float)$summary->gross_sales, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Returned Amount</span>
                        <span class="summary-value">₹{{ number_format((float)$returnSummary->returned_amount, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Outstanding</span>
                        <span class="summary-value">₹{{ number_format((float)$summary->outstanding_amount, 2) }}</span>
                    </div>

                    <div class="summary-total">
                        <div class="summary-row">
                            <span class="summary-label">Net Sales After Returns</span>
                            <span class="summary-value">₹{{ number_format($netSales, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="zap-title-ico"><i class="fas fa-credit-card"></i></span>
                        Payment Collection
                    </h5>
                </div>

                <div class="card-body">
                    @forelse($paymentSummary as $payment)
                        <div class="summary-row">
                            <span class="summary-label">
                                {{ strtoupper(str_replace('_', ' ', $payment->payment_method ?: 'Other')) }}
                            </span>
                            <span class="summary-value">₹{{ number_format((float)$payment->total, 2) }}</span>
                        </div>
                    @empty
                        <div class="zap-empty">No payment records available.</div>
                    @endforelse

                    <div class="summary-total">
                        <div class="summary-row">
                            <span class="summary-label">Total Collected</span>
                            <span class="summary-value">₹{{ number_format((float)$summary->collected_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="zap-title-ico"><i class="fas fa-tags"></i></span>
                        Retail & Wholesale
                    </h5>
                </div>

                <div class="card-body">
                    @forelse($typeSummary as $type)
                        <div class="summary-row">
                            <span class="summary-label">{{ ucfirst($type->sale_type ?: 'Other') }}</span>
                            <span class="summary-value">
                                {{ number_format((int)$type->sales_count) }} invoices
                                &nbsp;|&nbsp;
                                ₹{{ number_format((float)$type->total, 2) }}
                            </span>
                        </div>
                    @empty
                        <div class="zap-empty">No sales type records available.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="zap-title-ico"><i class="fas fa-undo"></i></span>
                        Sales Returns
                    </h5>
                </div>

                <div class="card-body">
                    <div class="summary-row">
                        <span class="summary-label">Total Returns</span>
                        <span class="summary-value">{{ number_format((int)$returnSummary->return_count) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Returned Amount</span>
                        <span class="summary-value">₹{{ number_format((float)$returnSummary->returned_amount, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Refund Amount</span>
                        <span class="summary-value">₹{{ number_format((float)$returnSummary->refund_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Detailed Sales Register (screen) --}}
    <div class="card screen-only">

        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title">
                    <span class="zap-title-ico"><i class="fas fa-list-alt"></i></span>
                    Detailed Sales Register
                </h5>

                <span class="zap-badge is-info">
                    {{ number_format($sales->total()) }} Records
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice Number</th>
                        <th>Date</th>
                        <th>Branch</th>
                        <th>Customer</th>
                        <th>Sale Type</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Balance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>{{ $sales->firstItem() + $loop->index }}</td>
                            <td class="strong">{{ $sale->invoice_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}</td>
                            <td>{{ $sale->branch->branch_name ?? '-' }}</td>
                            <td>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</td>
                            <td>
                                <span class="zap-badge is-info">{{ ucfirst($sale->sale_type ?: 'Other') }}</span>
                            </td>
                            <td class="text-end strong">₹{{ number_format((float)$sale->grand_total, 2) }}</td>
                            <td class="text-end">₹{{ number_format((float)$sale->paid_amount, 2) }}</td>
                            <td class="text-end">₹{{ number_format((float)$sale->balance_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-receipt fa-2x mb-2"></i>
                                <div>No completed sales found for the selected filters.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="zap-table-foot">
                {{ $sales->links() }}
            </div>
        @endif

    </div>


    {{-- ===================== PRINT VERSION (no stat cards, tables only) ===================== --}}
    <div class="print-doc">

        {{-- Letterhead --}}
        <div class="pd-head">
            <div class="pd-brand">
                @if($company?->logo)
                    <img class="pd-logo"
                         src="{{ asset('storage/' . $company->logo) }}"
                         alt="{{ $reportCompany }} Logo">
                @endif
                <div>
                    <p class="pd-company">{{ $reportCompany }}</p>
                    <p class="pd-tagline">Footwear Management</p>
                </div>
            </div>

            <div class="pd-title-box">
                <p class="pd-title">SALES REPORT</p>
                <p class="pd-subtitle">Sales performance &amp; transaction statement</p>
            </div>
        </div>
        <div class="pd-accent"></div>

        {{-- Report details --}}
        <table class="pd-meta">
            <tr>
                <th>Report Period</th>
                <td>{{ ucfirst($period) }}</td>
                <th>From Date</th>
                <td>{{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}</td>
                <th>To Date</th>
                <td>{{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Branch</th>
                <td>{{ $branchLabel }}</td>
                <th>Sale Type</th>
                <td>{{ ucfirst(request('sale_type') ?: 'All Types') }}</td>
                <th>Generated On</th>
                <td>{{ now()->format('d M Y, h:i A') }}</td>
            </tr>
        </table>

        {{-- 1. Performance Summary --}}
        <div class="pd-section">
            <div class="pd-h"><span class="no">1</span> Performance Summary</div>
            <table class="pd-table">
                <thead>
                    <tr>
                        <th style="width:32%">Metric</th>
                        <th class="num" style="width:18%">Value</th>
                        <th style="width:32%">Metric</th>
                        <th class="num" style="width:18%">Value</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="b">Total Sales (Gross)</td>
                        <td class="num b">₹{{ number_format($grossSales, 2) }}</td>
                        <td class="b">Total Invoices</td>
                        <td class="num b">{{ number_format($invoiceCount) }}</td>
                    </tr>
                    <tr>
                        <td class="b">Amount Collected</td>
                        <td class="num b">₹{{ number_format($collected, 2) }}</td>
                        <td class="b">Units Sold</td>
                        <td class="num b">{{ number_format((float)$unitsSold) }}</td>
                    </tr>
                    <tr>
                        <td class="b">Outstanding Balance</td>
                        <td class="num b">₹{{ number_format((float)$summary->outstanding_amount, 2) }}</td>
                        <td class="b">Average Invoice Value</td>
                        <td class="num b">₹{{ number_format($avgInvoice, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="b">Net Sales After Returns</td>
                        <td class="num b">₹{{ number_format($netSales, 2) }}</td>
                        <td class="b">Collection Rate</td>
                        <td class="num b">{{ number_format($collectionRate, 1) }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- 2 & 3. Breakdown + Payment --}}
        <div class="pd-two">
            <div class="pd-section">
                <div class="pd-h"><span class="no">2</span> Sales Breakdown</div>
                <table class="pd-table">
                    <thead>
                        <tr>
                            <th>Particulars</th>
                            <th class="num">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Subtotal</td>
                            <td class="num">{{ number_format((float)$summary->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Less: Discounts</td>
                            <td class="num">{{ number_format((float)$summary->discount_amount, 2) }}</td>
                        </tr>
                        <tr class="total">
                            <td>Gross Sales</td>
                            <td class="num">{{ number_format($grossSales, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Less: Returned Amount</td>
                            <td class="num">{{ number_format($returnedAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Outstanding</td>
                            <td class="num">{{ number_format((float)$summary->outstanding_amount, 2) }}</td>
                        </tr>
                        <tr class="highlight">
                            <td>Net Sales After Returns</td>
                            <td class="num">{{ number_format($netSales, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pd-section">
                <div class="pd-h"><span class="no">3</span> Payment Collection</div>
                <table class="pd-table">
                    <thead>
                        <tr>
                            <th>Payment Method</th>
                            <th class="num">Amount (₹)</th>
                            <th class="num">Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentSummary as $payment)
                            <tr>
                                <td>{{ strtoupper(str_replace('_', ' ', $payment->payment_method ?: 'Other')) }}</td>
                                <td class="num">{{ number_format((float)$payment->total, 2) }}</td>
                                <td class="num">{{ number_format(((float)$payment->total / $paySum) * 100, 1) }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">No payment records available.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total Collected</td>
                            <td class="num">{{ number_format($collected, 2) }}</td>
                            <td class="num">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- 4 & 5. Sale type + Returns --}}
        <div class="pd-two">
            <div class="pd-section">
                <div class="pd-h"><span class="no">4</span> Retail &amp; Wholesale</div>
                <table class="pd-table">
                    <thead>
                        <tr>
                            <th>Sale Type</th>
                            <th class="num">Invoices</th>
                            <th class="num">Amount (₹)</th>
                            <th class="num">Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($typeSummary as $type)
                            <tr>
                                <td>{{ ucfirst($type->sale_type ?: 'Other') }}</td>
                                <td class="num">{{ number_format((int)$type->sales_count) }}</td>
                                <td class="num">{{ number_format((float)$type->total, 2) }}</td>
                                <td class="num">{{ number_format(((float)$type->total / $typeSum) * 100, 1) }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty">No sales type records available.</td></tr>
                        @endforelse
                    </tbody>
                    @if($typeSummary->count())
                        <tfoot>
                            <tr>
                                <td>Total</td>
                                <td class="num">{{ number_format((int)$typeSummary->sum('sales_count')) }}</td>
                                <td class="num">{{ number_format((float)$typeSummary->sum('total'), 2) }}</td>
                                <td class="num">100%</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <div class="pd-section">
                <div class="pd-h"><span class="no">5</span> Sales Returns</div>
                <table class="pd-table">
                    <thead>
                        <tr>
                            <th>Particulars</th>
                            <th class="num">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Returns (count)</td>
                            <td class="num">{{ number_format((int)$returnSummary->return_count) }}</td>
                        </tr>
                        <tr>
                            <td>Returned Amount (₹)</td>
                            <td class="num">{{ number_format($returnedAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Refund Amount (₹)</td>
                            <td class="num">{{ number_format((float)$returnSummary->refund_amount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 6. Sales Trend --}}
        <div class="pd-section">
            <div class="pd-h"><span class="no">6</span> Sales Trend ({{ ucfirst($period) }})</div>
            <table class="pd-table">
                <thead>
                    <tr>
                        <th style="width:8%" class="ctr">#</th>
                        <th style="width:22%">Period</th>
                        <th class="num" style="width:22%">Total Sales (₹)</th>
                        <th class="num" style="width:12%">Share</th>
                        <th>Performance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesTrend as $trend)
                        <tr>
                            <td class="ctr">{{ $loop->iteration }}</td>
                            <td class="b">{{ $trend->period_label }}</td>
                            <td class="num">{{ number_format((float)$trend->total_sales, 2) }}</td>
                            <td class="num">{{ number_format(((float)$trend->total_sales / $trendSum) * 100, 1) }}%</td>
                            <td>
                                <span class="pd-bar">
                                    <i style="width:{{ ((float)$trend->total_sales / $trendMax) * 100 }}%"></i>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No sales trend data available for this period.</td></tr>
                    @endforelse
                </tbody>
                @if($salesTrend->count())
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            <td class="num">{{ number_format((float)$salesTrend->sum('total_sales'), 2) }}</td>
                            <td class="num">100%</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        {{-- 7. Detailed Sales Register --}}
        <div class="pd-section allow-break">
            <div class="pd-h">
                <span class="no">7</span> Detailed Sales Register
                <span style="margin-left:auto;font-weight:600;letter-spacing:.3px;">
                    {{ number_format($sales->total()) }} Records
                </span>
            </div>
            <table class="pd-table">
                <thead>
                    <tr>
                        <th class="ctr" style="width:4%">#</th>
                        <th style="width:15%">Invoice No.</th>
                        <th style="width:10%">Date</th>
                        <th style="width:12%">Branch</th>
                        <th>Customer</th>
                        <th class="ctr" style="width:9%">Type</th>
                        <th class="num" style="width:12%">Total (₹)</th>
                        <th class="num" style="width:11%">Paid (₹)</th>
                        <th class="num" style="width:11%">Balance (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td class="ctr">{{ $sales->firstItem() + $loop->index }}</td>
                            <td class="b">{{ $sale->invoice_number }}</td>
                            <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}</td>
                            <td>{{ $sale->branch->branch_name ?? '-' }}</td>
                            <td>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</td>
                            <td class="ctr"><span class="pd-type">{{ ucfirst($sale->sale_type ?: 'Other') }}</span></td>
                            <td class="num b">{{ number_format((float)$sale->grand_total, 2) }}</td>
                            <td class="num">{{ number_format((float)$sale->paid_amount, 2) }}</td>
                            <td class="num">{{ number_format((float)$sale->balance_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">No completed sales found for the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if($sales->count())
                    <tfoot>
                        <tr>
                            <td colspan="6" class="num">Page Total</td>
                            <td class="num">{{ number_format((float)$sales->sum('grand_total'), 2) }}</td>
                            <td class="num">{{ number_format((float)$sales->sum('paid_amount'), 2) }}</td>
                            <td class="num">{{ number_format((float)$sales->sum('balance_amount'), 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        {{-- Sign-off --}}
        <table class="pd-sign">
            <tr>
                <td><span class="line"></span>Prepared By</td>
                <td><span class="line"></span>Checked By</td>
                <td><span class="line"></span>Authorized Signatory</td>
            </tr>
        </table>

        <div class="pd-note">
            This is a system generated report from {{ $reportCompany }} &bull;
            Generated on {{ now()->format('d M Y, h:i A') }}
        </div>

    </div>

</div>

@endsection