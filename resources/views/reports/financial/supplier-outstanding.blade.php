
@extends('layouts.admin')

@section('title', 'Supplier Outstanding Report')

@section('content')

@php
    $money = fn ($value) => ((float) $value < 0 ? '-' : '') . '₹' . number_format(abs((float) $value), 2);

    $company = auth()->user()->company ?? null;
    $companyName = $company->company_name ?? $company->name ?? config('app.name', 'ZAPCODEX');
    $companyLogo = $company && $company->logo
        ? asset('storage/' . $company->logo)
        : null;

    $reportDate = \Carbon\Carbon::parse($asOfDate)->format('d M Y');
    $generatedAt = now()->format('d M Y, h:i A');

    $totalPayable = (float) ($summary['payable'] ?? 0);
    $totalReceivable = (float) ($summary['receivable'] ?? 0);
    $netOutstanding = (float) ($summary['net_outstanding'] ?? 0);

    $branchName = $selectedBranchId
        ? optional($branches->firstWhere('id', $selectedBranchId))->branch_name ?? 'Selected Branch'
        : 'All Branches';

    $supplierName = $selectedSupplierId
        ? optional($suppliersList->firstWhere('id', $selectedSupplierId))->supplier_name ?? 'Selected Supplier'
        : 'All Suppliers';
@endphp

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
.zap-ui .nowrap { white-space:nowrap; }

.zap-ui .zap-toolbar-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:14px;
    padding:18px 24px;
    margin-bottom:1.3rem;
    border-radius:24px;
    background:#fff;
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
}

.zap-ui .zap-page-title {
    margin:0;
    font-family:var(--f-head);
    font-size:1.4rem;
    font-weight:700;
    color:var(--navy);
    letter-spacing:-.01em;
}

.zap-ui .zap-page-sub {
    margin:3px 0 0;
    font-size:13px;
    color:var(--muted);
}

.zap-ui .zap-actions {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.zap-ui .zap-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:10px 20px;
    border:0;
    border-radius:999px;
    font:700 13px var(--f-body);
    cursor:pointer;
    white-space:nowrap;
    transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
}

.zap-ui .zap-btn:hover { transform:translateY(-2px); }

.zap-ui .zap-btn:focus-visible {
    outline:2px solid var(--royal);
    outline-offset:3px;
}

.zap-ui .zap-btn.is-primary {
    background:linear-gradient(145deg,var(--blue),var(--royal));
    color:#fff;
    box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
}

.zap-ui .zap-btn.is-primary:hover { color:#fff; }

.zap-ui .zap-btn.is-soft {
    background:var(--sky-lt);
    color:var(--royal);
}

.zap-ui .zap-btn.is-soft:hover {
    background:var(--royal);
    color:#fff;
}

.zap-ui .zap-card {
    margin-bottom:1.3rem;
    border-radius:24px;
    background:#fff;
    overflow:hidden;
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
}

.zap-ui .zap-card-head {
    display:flex;
    align-items:center;
    gap:10px;
    padding:14px 24px;
    background:linear-gradient(145deg,var(--navy-2),var(--navy));
    color:#fff;
    font-family:var(--f-head);
    font-size:.95rem;
    font-weight:600;
    letter-spacing:.01em;
}

.zap-ui .zap-card-head.is-split {
    justify-content:space-between;
    flex-wrap:wrap;
}

.zap-ui .zap-asof {
    padding:3px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.14);
    font-family:var(--f-body);
    font-size:12px;
    font-weight:600;
}

.zap-ui .zap-card-body { padding:22px 24px 8px; }

.zap-ui .zap-card-foot {
    padding:14px 24px;
    border-top:1px solid var(--line);
    background:var(--mist);
}

.zap-ui .zap-label {
    display:block;
    margin-bottom:6px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:var(--royal);
}

.zap-ui .zap-input {
    width:100%;
    height:42px;
    padding:0 16px;
    border:1px solid var(--sky-md);
    border-radius:999px;
    background:var(--mist);
    color:var(--navy);
    font:500 13px var(--f-body);
    transition:border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.zap-ui .zap-input:focus {
    outline:0;
    background:#fff;
    border-color:var(--blue);
    box-shadow:0 0 0 3px rgba(63,115,173,.18);
}

.zap-ui .zap-stat {
    height:100%;
    display:flex;
    align-items:center;
    gap:14px;
    padding:18px 20px;
    border-radius:24px;
    background:#fff;
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    transition:transform .25s ease, box-shadow .25s ease;
}

.zap-ui .zap-stat:hover {
    transform:translateY(-3px);
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 22px 40px -22px rgba(18,41,74,.6);
}

.zap-ui .zap-icon {
    flex:0 0 auto;
    width:48px;
    height:48px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    font-size:1.1rem;
    color:#fff;
}

.zap-ui .zap-icon.is-blue {
    background:linear-gradient(145deg,var(--blue),var(--royal));
    box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
}

.zap-ui .zap-icon.is-green {
    background:linear-gradient(145deg,#3FAE82,var(--ok));
    box-shadow:0 12px 22px -14px rgba(46,139,99,.9);
}

.zap-ui .zap-icon.is-sky {
    background:linear-gradient(145deg,var(--sky),var(--blue));
    box-shadow:0 12px 22px -14px rgba(63,115,173,.9);
}

.zap-ui .zap-icon.is-navy {
    background:linear-gradient(145deg,var(--royal),var(--navy));
    box-shadow:0 12px 22px -14px rgba(18,41,74,.9);
}

.zap-ui .zap-stat-label {
    font-size:12px;
    font-weight:600;
    color:var(--muted);
}

.zap-ui .zap-stat-value {
    margin-top:2px;
    font-family:var(--f-head);
    font-size:1.3rem;
    font-weight:700;
    color:var(--navy);
    letter-spacing:-.01em;
}

.zap-ui .zap-stat-value.is-ok { color:var(--ok); }
.zap-ui .zap-stat-value.is-royal { color:var(--royal); }

.zap-ui .zap-table-wrap { overflow-x:auto; }

.zap-ui .zap-table {
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

.zap-ui .zap-table thead th {
    padding:13px 16px;
    background:var(--sky-lt);
    color:var(--navy);
    font-size:11px;
    font-weight:800;
    letter-spacing:.08em;
    text-transform:uppercase;
    white-space:nowrap;
    border-bottom:1px solid var(--sky-md);
}

.zap-ui .zap-table tbody td {
    padding:13px 16px;
    vertical-align:middle;
    border-bottom:1px solid var(--line);
    color:var(--navy-2);
}

.zap-ui .zap-table tbody tr:nth-child(even) td { background:#F7FAFD; }
.zap-ui .zap-table tbody tr:hover td { background:var(--mist); }

.zap-ui .zap-empty {
    padding:40px 16px !important;
    text-align:center;
    color:var(--muted) !important;
}

.zap-ui .zap-empty i {
    display:block;
    margin-bottom:8px;
    font-size:1.6rem;
    color:var(--sky);
}

.zap-ui .zap-badge {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 12px;
    border-radius:999px;
    font-size:11.5px;
    font-weight:700;
    white-space:nowrap;
}

.zap-ui .zap-badge.has-dot::before {
    content:"";
    width:6px;
    height:6px;
    border-radius:50%;
    background:currentColor;
}

.zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
.zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
.zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

.zap-ui .pagination { margin:0; gap:4px; flex-wrap:wrap; }

.zap-ui .page-link {
    border:0;
    border-radius:999px !important;
    background:var(--sky-lt);
    color:var(--royal);
    font-size:12.5px;
    font-weight:700;
}

.zap-ui .page-link:hover { background:var(--royal); color:#fff; }

.zap-ui .page-item.active .page-link {
    background:linear-gradient(145deg,var(--blue),var(--royal));
    color:#fff;
}

.zap-ui .page-item.disabled .page-link {
    background:var(--mist);
    color:var(--muted);
}

/* PRINT-ONLY REPORT CONTENT */
.zap-ui .zap-print-only {
    display:none;
}

.zap-ui .zap-print-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:25px;
    padding:0 0 18px;
    border-bottom:4px solid var(--navy-2);
}

.zap-ui .zap-print-company {
    display:flex;
    align-items:center;
    gap:15px;
}

.zap-ui .zap-print-logo {
    max-width:75px;
    max-height:65px;
    object-fit:contain;
}

.zap-ui .zap-print-logo-fallback {
    width:58px;
    height:58px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:var(--navy-2);
    color:#fff;
    font:800 30px var(--f-head);
}

.zap-ui .zap-print-company h2 {
    margin:0;
    color:var(--navy);
    font:800 23px var(--f-head);
}

.zap-ui .zap-print-company p {
    margin:4px 0 0;
    color:var(--muted);
    font-size:11px;
}

.zap-ui .zap-print-title {
    text-align:right;
}

.zap-ui .zap-print-title span {
    color:var(--blue);
    font-size:9px;
    font-weight:800;
    letter-spacing:2px;
}

.zap-ui .zap-print-title h1 {
    margin:5px 0;
    color:var(--navy);
    font:800 19px var(--f-head);
}

.zap-ui .zap-print-title p {
    margin:0;
    color:var(--muted);
    font-size:11px;
}

.zap-ui .zap-print-meta {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    margin:17px 0 22px;
    border:1px solid var(--sky-md);
    border-radius:8px;
    overflow:hidden;
}

.zap-ui .zap-print-meta-item {
    padding:11px 13px;
    background:#F7FAFD;
    border-right:1px solid var(--sky-md);
}

.zap-ui .zap-print-meta-item:last-child {
    border-right:0;
}

.zap-ui .zap-print-meta-item span {
    display:block;
    margin-bottom:5px;
    color:var(--muted);
    font-size:9px;
    font-weight:800;
    letter-spacing:.7px;
    text-transform:uppercase;
}

.zap-ui .zap-print-meta-item strong {
    color:var(--navy);
    font-size:11px;
    font-weight:800;
}

.zap-ui .zap-print-section-title {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    margin:0 0 10px;
}

.zap-ui .zap-print-section-title h3 {
    margin:0;
    color:var(--navy);
    font:700 15px var(--f-head);
}

.zap-ui .zap-print-section-title p {
    margin:3px 0 0;
    color:var(--muted);
    font-size:10px;
}

.zap-ui .zap-print-record-count {
    padding:5px 11px;
    border:1px solid var(--sky-md);
    border-radius:20px;
    color:var(--royal);
    font-size:10px;
    font-weight:800;
}

.zap-ui .zap-print-summary {
    margin-top:20px;
    border:1px solid var(--sky-md);
    border-radius:8px;
    overflow:hidden;
}

.zap-ui .zap-print-summary-heading {
    padding:11px 14px;
    background:var(--navy-2);
    color:#fff;
    font:700 13px var(--f-head);
}

.zap-ui .zap-print-summary-table {
    width:100%;
    border-collapse:collapse;
}

.zap-ui .zap-print-summary-table th,
.zap-ui .zap-print-summary-table td {
    padding:10px 13px;
    border:1px solid var(--sky-lt);
    font-size:10px;
}

.zap-ui .zap-print-summary-table th {
    width:25%;
    background:#F4F8FC;
    color:var(--muted);
    text-align:left;
    font-weight:700;
}

.zap-ui .zap-print-summary-table td {
    color:var(--navy);
    text-align:right;
    font-weight:800;
    white-space:nowrap;
}

.zap-ui .zap-print-footer {
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:25px;
    margin-top:32px;
    padding-top:14px;
    border-top:1px solid var(--sky-md);
}

.zap-ui .zap-print-generated strong {
    color:var(--navy);
    font-size:10px;
}

.zap-ui .zap-print-generated p {
    margin:4px 0 0;
    color:var(--muted);
    font-size:9px;
}

.zap-ui .zap-print-signature {
    width:190px;
    text-align:center;
}

.zap-ui .zap-print-signature div {
    height:35px;
    margin-bottom:6px;
    border-bottom:1px solid var(--muted);
}

.zap-ui .zap-print-signature strong {
    color:var(--navy);
    font-size:10px;
}

.zap-ui .zap-print-bottom {
    display:flex;
    justify-content:space-between;
    margin-top:18px;
    padding-top:8px;
    border-top:3px solid var(--navy-2);
    color:var(--muted);
    font-size:9px;
}

@media (max-width:700px) {
    .zap-ui .zap-actions { width:100%; }
    .zap-ui .zap-actions .zap-btn { flex:1; }
}

@media (prefers-reduced-motion:reduce) {
    .zap-ui .zap-btn,
    .zap-ui .zap-stat,
    .zap-ui .zap-input { transition:none; }

    .zap-ui .zap-btn:hover,
    .zap-ui .zap-stat:hover { transform:none; }
}

/* PROFESSIONAL A4 LANDSCAPE PRINT */
@media print {
    @page {
        size:A4 landscape;
        margin:11mm;
    }

    html, body {
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
        color:var(--navy) !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .no-print,
    .zap-toolbar-card,
    .zap-card.no-print,
    .zap-stat,
    .main-sidebar,
    .main-header,
    .main-footer,
    .content-header,
    .control-sidebar,
    .pagination {
        display:none !important;
    }

    .content-wrapper,
    .content,
    .container-fluid,
    .zap-ui {
        width:100% !important;
        max-width:100% !important;
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
    }

    /* Show the dedicated print letterhead and report information. */
    .zap-ui .zap-print-only {
        display:block !important;
    }

    .zap-ui .zap-card {
        margin:0 !important;
        overflow:visible !important;
        border:0 !important;
        border-radius:0 !important;
        box-shadow:none !important;
        background:#fff !important;
    }

    .zap-ui .zap-card-head {
        display:none !important;
    }

    .zap-ui .zap-table-wrap {
        overflow:visible !important;
    }

    .zap-ui .zap-table {
        width:100% !important;
        border-collapse:collapse !important;
        font-size:9px !important;
    }

    .zap-ui .zap-table thead {
        display:table-header-group;
    }

    .zap-ui .zap-table thead th {
        padding:9px 7px !important;
        background:var(--navy-2) !important;
        color:#fff !important;
        border:1px solid var(--navy-2) !important;
        font-size:8px !important;
        letter-spacing:.04em !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-table tbody td {
        padding:9px 7px !important;
        color:var(--navy-2) !important;
        border:1px solid #DCE5EF !important;
        font-size:9px !important;
    }

    .zap-ui .zap-table tbody tr:nth-child(even) td {
        background:#F5F8FC !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-table tbody tr {
        page-break-inside:avoid;
        break-inside:avoid;
    }

    .zap-ui .zap-badge {
        border:1px solid var(--sky-md) !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-print-header,
    .zap-ui .zap-print-meta,
    .zap-ui .zap-print-section-title,
    .zap-ui .zap-print-summary,
    .zap-ui .zap-print-footer {
        break-inside:avoid;
    }

    .zap-ui .zap-print-meta-item {
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-print-summary-heading {
        background:var(--navy-2) !important;
        color:#fff !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-print-summary-table th {
        background:#F4F8FC !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    .zap-ui .zap-card-foot {
        display:none !important;
    }

    a {
        color:inherit !important;
        text-decoration:none !important;
    }
}
</style>

<div class="container-fluid zap-ui">

    {{-- SCREEN HEADER --}}
    <div class="zap-toolbar-card no-print">
        <div>
            <h3 class="zap-page-title">Supplier Outstanding Report</h3>
            <p class="zap-page-sub">Supplier-wise payable and receivable balances</p>
        </div>

        <div class="zap-actions">
            <a href="{{ route('reports.financial.index') }}" class="zap-btn is-soft">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            <button type="button" class="zap-btn is-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="zap-card no-print">
        <div class="zap-card-head">
            <i class="fas fa-filter"></i> Report Filters
        </div>

        <div class="zap-card-body">
            <form method="GET" action="{{ route('reports.financial.supplier-outstanding') }}">
                <div class="row">

                    @if(!$branches->isEmpty())
                        <div class="col-md-3 mb-3">
                            <label class="zap-label">Branch</label>
                            <select name="branch_id" class="zap-input">
                                <option value="">All Available Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ (string) $selectedBranchId === (string) $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-md-3 mb-3">
                        <label class="zap-label">Supplier</label>
                        <select name="supplier_id" class="zap-input">
                            <option value="">All Suppliers</option>
                            @foreach($suppliersList as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ (string) $selectedSupplierId === (string) $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="zap-label">As of Date</label>
                        <input type="date" name="as_of_date" class="zap-input"
                               value="{{ $asOfDate }}">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="zap-label">Search</label>
                        <input type="text" name="search" class="zap-input"
                               value="{{ $search }}" placeholder="Name, code, phone">
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end" style="gap:8px;">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>

                        <a href="{{ route('reports.financial.supplier-outstanding') }}"
                           class="zap-btn is-soft">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- SCREEN-ONLY SUMMARY CARDS --}}
    <div class="row no-print">

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="zap-stat">
                <div class="zap-icon is-blue"><i class="fas fa-truck"></i></div>
                <div>
                    <div class="zap-stat-label">Suppliers with Balance</div>
                    <div class="zap-stat-value">
                        {{ number_format($summary['supplier_count']) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="zap-stat">
                <div class="zap-icon is-green"><i class="fas fa-arrow-up"></i></div>
                <div>
                    <div class="zap-stat-label">Payable to Suppliers</div>
                    <div class="zap-stat-value is-ok">
                        {{ $money($summary['payable']) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="zap-stat">
                <div class="zap-icon is-sky"><i class="fas fa-arrow-down"></i></div>
                <div>
                    <div class="zap-stat-label">Receivable from Suppliers</div>
                    <div class="zap-stat-value is-royal">
                        {{ $money($summary['receivable']) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="zap-stat">
                <div class="zap-icon is-navy"><i class="fas fa-balance-scale"></i></div>
                <div>
                    <div class="zap-stat-label">Net Outstanding</div>
                    <div class="zap-stat-value">
                        {{ $money($summary['net_outstanding']) }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- REPORT DOCUMENT --}}
    <div class="zap-card">

        {{-- PRINT LETTERHEAD --}}
        <div class="zap-print-only">

            <div class="zap-print-header">
                <div class="zap-print-company">
                    @if($companyLogo)
                        <img src="{{ $companyLogo }}" class="zap-print-logo" alt="Company Logo">
                    @else
                        <div class="zap-print-logo-fallback">Z</div>
                    @endif

                    <div>
                        <h2>{{ $companyName }}</h2>
                        <p>Footwear Management System</p>
                    </div>
                </div>

                <div class="zap-print-title">
                    <span>FINANCIAL STATEMENT</span>
                    <h1>SUPPLIER OUTSTANDING REPORT</h1>
                    <p>Outstanding position as of {{ $reportDate }}</p>
                </div>
            </div>

            {{-- REPORT INFORMATION GRID --}}
            <div class="zap-print-meta">
                <div class="zap-print-meta-item">
                    <span>Report Name</span>
                    <strong>Supplier Outstanding</strong>
                </div>

                <div class="zap-print-meta-item">
                    <span>Report Date</span>
                    <strong>{{ $reportDate }}</strong>
                </div>

                <div class="zap-print-meta-item">
                    <span>Branch</span>
                    <strong>{{ $branchName }}</strong>
                </div>

                <div class="zap-print-meta-item">
                    <span>Supplier</span>
                    <strong>{{ $supplierName }}</strong>
                </div>
            </div>

            <div class="zap-print-section-title">
                <div>
                    <h3>Supplier Balance Register</h3>
                    <p>Supplier-wise outstanding balances from ledger transactions</p>
                </div>

                <span class="zap-print-record-count">
                    {{ $suppliers->total() }} Suppliers
                </span>
            </div>

        </div>

        {{-- DETAILS TABLE --}}
        <div class="zap-table-wrap">
            <table class="zap-table">
                <thead>
                    <tr>
                        <th style="width:55px;">#</th>
                        <th>Supplier Code</th>
                        <th>Supplier Name</th>
                        <th>Phone</th>
                        <th class="text-right">Total Debit (₹)</th>
                        <th class="text-right">Total Credit (₹)</th>
                        <th class="text-right">Outstanding (₹)</th>
                        <th class="text-center">Balance Type</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $index => $supplier)
                        <tr>
                            <td>{{ $suppliers->firstItem() + $index }}</td>
                            <td>{{ $supplier->supplier_code ?: '—' }}</td>
                            <td><strong>{{ $supplier->supplier_name }}</strong></td>
                            <td>{{ $supplier->phone ?: '—' }}</td>

                            <td class="text-right nowrap">
                                {{ $money($supplier->total_debit) }}
                            </td>

                            <td class="text-right nowrap">
                                {{ $money($supplier->total_credit) }}
                            </td>

                            <td class="text-right nowrap">
                                <strong>{{ $money(abs((float) $supplier->outstanding)) }}</strong>
                            </td>

                            <td class="text-center">
                                @if($supplier->outstanding > 0)
                                    <span class="zap-badge has-dot is-active">Payable</span>
                                @elseif($supplier->outstanding < 0)
                                    <span class="zap-badge has-dot is-info">Receivable</span>
                                @else
                                    <span class="zap-badge has-dot is-muted">Settled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="zap-empty">
                                <i class="fas fa-inbox"></i>
                                No outstanding supplier balances found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PRINT-ONLY CONSOLIDATED SUMMARY TABLE --}}
        <div class="zap-print-only">
            <div class="zap-print-summary">
                <div class="zap-print-summary-heading">
                    Outstanding Position Summary
                </div>

                <table class="zap-print-summary-table">
                    <tbody>
                        <tr>
                            <th>Suppliers With Outstanding</th>
                            <td>{{ number_format($summary['supplier_count']) }}</td>

                            <th>Total Payable to Suppliers</th>
                            <td>{{ $money($totalPayable) }}</td>
                        </tr>

                        <tr>
                            <th>Total Receivable from Suppliers</th>
                            <td>{{ $money($totalReceivable) }}</td>

                            <th>Net Outstanding</th>
                            <td>{{ $money(abs($netOutstanding)) }}</td>
                        </tr>

                        <tr>
                            <th>Net Balance Position</th>
                            <td colspan="3" style="text-align:left;">
                                {{ $netOutstanding >= 0 ? 'Net Payable to Suppliers' : 'Net Receivable from Suppliers' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- REPORT FOOTER --}}
            <div class="zap-print-footer">
                <div class="zap-print-generated">
                    <strong>Report Information</strong>
                    <p>Generated on {{ $generatedAt }}</p>
                    <p>{{ $companyName }} | Computer generated report</p>
                </div>

                <div class="zap-print-signature">
                    <div></div>
                    <strong>Authorised Signatory</strong>
                </div>
            </div>

            <div class="zap-print-bottom">
                <span>{{ $companyName }} | Supplier Outstanding Report</span>
                <span>End of Report</span>
            </div>
        </div>

        {{-- SCREEN PAGINATION --}}
        @if($suppliers->hasPages())
            <div class="zap-card-foot no-print">
                {{ $suppliers->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
