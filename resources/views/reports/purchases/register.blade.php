@extends('layouts.admin')

@section('title', 'Purchase Register')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =====================================================
   SCREEN STYLES
===================================================== */
.purchase-report {
    --navy:#12294A;
    --blue:#3F73AD;
    --sky:#DCE8F4;
    --mist:#EEF4FB;
    --pink:#FCE7F3;
    --ink:#17375C;
    --muted:#71839B;
    --line:#E5ECF5;
    font-family:'DM Sans',sans-serif;
    color:var(--ink);
}
.purchase-report h2,
.purchase-report h5 { font-family:'Outfit',sans-serif; }

.purchase-report .report-hero {
    background:linear-gradient(120deg,#E4F1FF,#FCE7F3);
    border-radius:24px;
    padding:25px 28px;
    margin-bottom:22px;
}
.purchase-report .report-hero h2 { color:var(--navy); font-weight:800; margin:0 0 6px; }
.purchase-report .report-hero p  { margin:0; color:#61758F; }

.purchase-report .report-card {
    border:1px solid var(--line);
    border-radius:20px;
    background:#fff;
    padding:20px;
    height:100%;
    box-shadow:0 8px 24px rgba(23,55,92,.045);
}
.purchase-report .report-card small { color:var(--muted); font-weight:600; }
.purchase-report .report-card h4 {
    font-family:'Outfit',sans-serif;
    font-weight:800;
    color:var(--navy);
    margin:9px 0 0;
}

.purchase-report .panel {
    background:#fff;
    border:1px solid var(--line);
    border-radius:20px;
    margin-bottom:22px;
    overflow:hidden;
}
.purchase-report .panel-head {
    padding:18px 22px;
    border-bottom:1px solid var(--line);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}
.purchase-report .panel-head h5 { margin:0; color:var(--navy); font-weight:700; }
.purchase-report .panel-body { padding:22px; }

.purchase-report label {
    font-size:12px;
    font-weight:700;
    color:#61758F;
    margin-bottom:7px;
}
.purchase-report .form-control,
.purchase-report .form-select {
    border:1px solid #DCE5F0;
    border-radius:11px;
    min-height:42px;
    font-size:13px;
}
.purchase-report .btn-filter {
    background:var(--blue);
    color:#fff;
    border:0;
    border-radius:11px;
    padding:10px 19px;
    font-weight:700;
}
.purchase-report .btn-reset {
    background:var(--pink);
    color:#9D4776;
    border-radius:11px;
    padding:10px 19px;
    font-weight:700;
}
.purchase-report table { margin:0; white-space:nowrap; }
.purchase-report thead th {
    background:var(--mist);
    color:#536B88;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:.05em;
    padding:14px;
    border:0;
}
.purchase-report tbody td {
    padding:14px;
    font-size:13px;
    vertical-align:middle;
    border-color:#EDF1F6;
}
.purchase-report .amount { font-weight:700; color:var(--navy); }
.purchase-report .status {
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    background:#E5F4EC;
    color:#28744F;
    font-size:11px;
    font-weight:700;
}
.purchase-report .status.pending { background:#FFF1DB; color:#A56A16; }
.purchase-report .empty { padding:35px!important; text-align:center; color:var(--muted); }
.purchase-report .pagination { margin:18px 0 0; }

@media(max-width:767px) {
    .purchase-report .report-hero { padding:20px; }
    .purchase-report .panel-body { padding:15px; }
}

/* PRINT DOCUMENT - HIDDEN ON SCREEN */
.purchase-print { display:none; }

/* =====================================================
   PAGE SETUP (top level so margin boxes work)
===================================================== */
@page {
    size:A4 landscape;
    margin:10mm 10mm 15mm 10mm;

    @bottom-left {
        content:"Purchase Register";
        font-family:Arial,Helvetica,sans-serif;
        font-size:8px;
        color:#64748B;
    }
    @bottom-right {
        content:"Page " counter(page) " of " counter(pages);
        font-family:Arial,Helvetica,sans-serif;
        font-size:8px;
        color:#64748B;
    }
}

/* =====================================================
   PROFESSIONAL A4 LANDSCAPE PRINT
===================================================== */
@media print {

    html, body {
        width:100%;
        height:auto!important;
        min-width:0;
        margin:0!important;
        padding:0!important;
        background:#fff!important;
        overflow:visible!important;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    /* remove the on-screen page completely (no blank pages) */
    .purchase-report { display:none!important; }

    /* hide the rest of the admin layout */
    body * { visibility:hidden!important; }

    .purchase-print,
    .purchase-print * { visibility:visible!important; }

    .purchase-print {
        display:block!important;
        position:absolute!important;
        top:0!important;
        left:0!important;
        width:100%!important;
        margin:0!important;
        padding:0!important;
        background:#fff!important;
        color:#1E2B3C!important;
        font-family:Arial,Helvetica,sans-serif!important;
        font-size:9px!important;
        line-height:1.35;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    .purchase-print * { box-sizing:border-box; box-shadow:none!important; }

    .purchase-print table {
        width:100%!important;
        border-collapse:collapse!important;
        border-spacing:0;
    }

    /* ---------- LETTERHEAD ---------- */
    .purchase-print .letterhead > tbody > tr > td {
        border:0!important;
        padding:0!important;
        vertical-align:middle;
    }
    .purchase-print .brand { display:flex; align-items:center; gap:12px; }
    .purchase-print .brand-logo { width:58px; height:46px; object-fit:contain; }

    .purchase-print .company-name {
        font-size:22px;
        font-weight:800;
        letter-spacing:1px;
        color:#12294A!important;
        text-transform:uppercase;
        line-height:1.1;
    }
    .purchase-print .company-subtitle {
        font-size:8.5px;
        letter-spacing:2px;
        color:#5B6B80!important;
        margin-top:4px;
        text-transform:uppercase;
    }

    .purchase-print .meta-table { width:auto!important; margin-left:auto; }
    .purchase-print .meta-table td {
        border:1px solid #C9D6E5!important;
        padding:4px 9px!important;
        font-size:8.5px;
    }
    .purchase-print .meta-table td.k {
        background:#EAF1F9!important;
        color:#24507F!important;
        font-weight:bold;
        text-transform:uppercase;
        font-size:7.5px;
        letter-spacing:.4px;
    }
    .purchase-print .meta-table td.v { font-weight:bold; color:#12294A!important; }

    .purchase-print .header-rule {
        height:0;
        border-top:3px solid #12294A;
        border-bottom:1px solid #12294A;
        padding-top:2px;
        margin:10px 0 12px;
    }

    /* ---------- TITLE ---------- */
    .purchase-print .title-bar {
        background:#12294A!important;
        color:#fff!important;
        text-align:center;
        padding:7px 10px;
        font-size:14px;
        font-weight:800;
        letter-spacing:3px;
        text-transform:uppercase;
    }
    .purchase-print .title-sub {
        text-align:center;
        font-size:8.5px;
        color:#5B6B80!important;
        margin:6px 0 10px;
        font-style:italic;
    }

    /* ---------- FILTER GRID TABLE ---------- */
    .purchase-print .filter-table { margin-bottom:12px; }
    .purchase-print .filter-table td {
        border:1px solid #C9D6E5!important;
        padding:5px 9px!important;
        font-size:9px;
    }
    .purchase-print .filter-table td.k {
        width:11%;
        background:#EAF1F9!important;
        color:#24507F!important;
        font-weight:bold;
        text-transform:uppercase;
        font-size:7.5px;
        letter-spacing:.4px;
    }
    .purchase-print .filter-table td.v { width:14%; font-weight:bold; color:#12294A!important; }

    /* ---------- SECTION HEADING ---------- */
    .purchase-print .section { margin-bottom:12px; }
    .purchase-print .section.keep { break-inside:avoid; page-break-inside:avoid; }

    .purchase-print .section-heading {
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:10px;
        font-weight:bold;
        text-transform:uppercase;
        letter-spacing:1px;
        color:#12294A!important;
        background:#EAF1F9!important;
        border-left:4px solid #12294A;
        padding:4px 9px;
        margin-bottom:5px;
    }
    .purchase-print .section-heading .no {
        display:inline-block;
        min-width:16px;
        margin-right:6px;
        padding:1px 5px;
        background:#12294A!important;
        color:#fff!important;
        font-size:8px;
        text-align:center;
        border-radius:2px;
    }
    .purchase-print .section-heading span.count {
        font-size:8px;
        font-weight:normal;
        letter-spacing:0;
        text-transform:none;
        color:#5B6B80!important;
    }

    .purchase-print .two-col {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:12px;
        margin-bottom:12px;
        break-inside:avoid;
        page-break-inside:avoid;
    }
    .purchase-print .two-col .section { margin-bottom:0; }

    /* ---------- DATA GRID TABLE ---------- */
    .purchase-print .data-table thead { display:table-header-group; }
    .purchase-print .data-table tfoot { display:table-row-group; }

    .purchase-print .data-table th {
        background:#12294A!important;
        color:#fff!important;
        font-size:7.5px!important;
        font-weight:bold;
        text-transform:uppercase;
        letter-spacing:.4px;
        border:1px solid #12294A!important;
        border-right:1px solid #3B5B86!important;
        padding:7px 5px!important;
        text-align:left;
        vertical-align:middle;
    }
    .purchase-print .data-table th:last-child { border-right:1px solid #12294A!important; }

    .purchase-print .data-table td {
        border:1px solid #BFCCDD!important;
        padding:6px 5px!important;
        font-size:8.5px!important;
        color:#1E2B3C!important;
        vertical-align:middle;
    }
    .purchase-print .data-table tbody tr:nth-child(even) td { background:#F4F8FC!important; }

    .purchase-print .data-table .c   { text-align:center!important; }
    .purchase-print .data-table .r   { text-align:right!important; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .purchase-print .data-table .b   { font-weight:bold; color:#12294A!important; }
    .purchase-print .data-table .k   { font-weight:bold; color:#24507F!important; background:#EAF1F9!important; }
    .purchase-print .data-table .sup-code { display:block; font-size:7px; color:#6B7B90!important; margin-top:1px; }

    .purchase-print .data-table .tag {
        display:inline-block;
        font-size:7.5px;
        font-weight:bold;
        padding:2px 6px;
        border:1px solid #9FB4CC;
        border-radius:3px;
        color:#24507F!important;
        background:#EAF1F9!important;
    }
    .purchase-print .data-table .tag.paid    { border-color:#8CC5A6; color:#1F6B47!important; background:#E7F5EE!important; }
    .purchase-print .data-table .tag.unpaid  { border-color:#E3A9A9; color:#9B2C2C!important; background:#FBEAEA!important; }
    .purchase-print .data-table .tag.partial { border-color:#E6C48A; color:#8A5A12!important; background:#FFF3DC!important; }

    .purchase-print .data-table .sub-total td {
        background:#DCE8F4!important;
        font-weight:bold;
        color:#12294A!important;
        border-top:2px solid #12294A!important;
        font-size:8.5px!important;
    }
    .purchase-print .data-table .grand-total td {
        background:#12294A!important;
        color:#fff!important;
        font-weight:bold;
        border:1px solid #12294A!important;
        font-size:9px!important;
    }
    .purchase-print .data-table .empty-row td {
        padding:18px!important;
        text-align:center;
        color:#5B6B80!important;
        font-style:italic;
    }

    .purchase-print .data-table.mini th { padding:5px 5px!important; }
    .purchase-print .data-table.mini td { padding:5px!important; }

    /* ---------- SIGNATURES ---------- */
    .purchase-print .sign-table { margin-top:26px; }
    .purchase-print .sign-table td {
        border:0!important;
        width:33.33%;
        text-align:center;
        padding:0 30px!important;
        vertical-align:bottom;
    }
    .purchase-print .sign-table .line {
        border-top:1px solid #6B7B90;
        padding-top:5px;
        margin-top:28px;
        font-size:8.5px;
        font-weight:bold;
        color:#3C4C61!important;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .purchase-print .print-note {
        margin-top:14px;
        padding-top:6px;
        border-top:1px solid #C9D6E5;
        font-size:7.5px;
        color:#6B7B90!important;
        text-align:center;
    }

    .purchase-print tr,
    .purchase-print .letterhead,
    .purchase-print .filter-table,
    .purchase-print .sign-table {
        break-inside:avoid;
        page-break-inside:avoid;
    }
}
</style>

<div class="purchase-report">

    <!-- SCREEN HEADER -->
    <div class="report-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <div class="small fw-bold text-uppercase mb-2" style="letter-spacing:2px;color:#54769D">
                    Purchase Reports / Register
                </div>
                <h2><i class="fas fa-file-invoice me-2"></i>Purchase Register</h2>
                <p>Review purchase invoices, supplier details and payment balances.</p>
            </div>

            <div class="rounded-4 bg-white p-3">
                <i class="fas fa-receipt fa-2x" style="color:#6B91C1"></i>
            </div>
        </div>
    </div>

    <!-- SCREEN SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#F0F6FF">
                <small>Total Invoices</small>
                <h4>{{ number_format($summary['invoice_count'] ?? 0) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#FFF3F8">
                <small>Purchase Subtotal</small>
                <h4>â‚¹{{ number_format($summary['subtotal'] ?? 0, 2) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#F0FBF7">
                <small>Total Purchased</small>
                <h4>â‚¹{{ number_format($summary['purchase_total'] ?? 0, 2) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#FFF8EC">
                <small>Outstanding Balance</small>
                <h4>â‚¹{{ number_format($summary['balance_amount'] ?? 0, 2) }}</h4>
            </div>
        </div>
    </div>

    <!-- FILTER PANEL -->
    <div class="panel">
        <div class="panel-head">
            <h5><i class="fas fa-filter me-2"></i>Filter Purchases</h5>
        </div>

        <div class="panel-body">
            <form method="GET" action="{{ route('reports.purchases.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>

                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>

                    <div class="col-md-3">
                        <label>Supplier</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">All Suppliers</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    @selected((string)$selectedSupplierId === (string)$supplier->id)>
                                    {{ $supplier->supplier_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)$selectedBranchId === (string)$branch->id)>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2 flex-wrap">
                        <button class="btn-filter" type="submit">
                            <i class="fas fa-search me-1"></i> Apply Filters
                        </button>

                        <a href="{{ route('reports.purchases.index') }}" class="btn-reset">
                            <i class="fas fa-rotate-left me-1"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- SCREEN PURCHASE TABLE -->
    <div class="panel">

        <div class="panel-head">
            <h5><i class="fas fa-list me-2"></i>Purchase Invoices</h5>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill text-bg-light">
                    {{ $purchases->total() }} Records
                </span>

                <button type="button" onclick="window.print()"
                        class="btn btn-sm rounded-pill px-3"
                        style="background:#E4F1FF;color:#24507F;font-weight:700;">
                    <i class="fas fa-print me-1"></i> Print Report
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Purchase No.</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Grand Total</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Balance</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td class="fw-bold">{{ $purchase->purchase_number }}</td>
                            <td>{{ $purchase->purchase_date?->format('d M Y') }}</td>
                            <td>
                                <div class="fw-bold">{{ $purchase->supplier?->supplier_name ?? '—' }}</div>
                                <small class="text-muted">{{ $purchase->supplier?->supplier_code }}</small>
                            </td>
                            <td>{{ $purchase->branch?->branch_name ?? '—' }}</td>
                            <td>
                                <span class="status">
                                    {{ ucfirst(str_replace('_', ' ', $purchase->status)) }}
                                </span>
                            </td>
                            <td class="text-end">â‚¹{{ number_format((float)$purchase->subtotal, 2) }}</td>
                            <td class="text-end amount">â‚¹{{ number_format((float)$purchase->grand_total, 2) }}</td>
                            <td class="text-end">â‚¹{{ number_format((float)$purchase->paid_amount, 2) }}</td>
                            <td class="text-end amount">â‚¹{{ number_format((float)$purchase->balance_amount, 2) }}</td>
                            <td>
                                <span class="status {{ $purchase->payment_status !== 'paid' ? 'pending' : '' }}">
                                    {{ ucfirst($purchase->payment_status ?? 'unpaid') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('purchases.show', $purchase) }}"
                                   class="btn btn-sm btn-outline-primary rounded-pill">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                No purchase records found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-3 pb-3">
            {{ $purchases->withQueryString()->links() }}
        </div>
    </div>

</div>

<!-- =====================================================
     PRINT-ONLY PROFESSIONAL A4 REPORT (NO STAT CARDS)
===================================================== -->

@php
    $printCompany = auth()->user()->company ?? null;
    $companyName  = $printCompany?->name ?? 'ZAPCODEX FOOTWEAR';

    $periodFrom   = $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d M Y') : '—';
    $periodTo     = $toDate   ? \Carbon\Carbon::parse($toDate)->format('d M Y')   : '—';
    $supplierName = $suppliers->firstWhere('id', $selectedSupplierId)?->supplier_name ?? 'All Suppliers';
    $branchName   = $branches->firstWhere('id', $selectedBranchId)?->name ?? 'All Branches';
    $reportNo     = 'PR-' . now()->format('Ymd-His');
    $startSr      = method_exists($purchases, 'firstItem') ? ($purchases->firstItem() ?? 1) : 1;

    // Report-wide figures (from controller summary)
    $sumInvoices  = (int)   ($summary['invoice_count']  ?? 0);
    $sumSubtotal  = (float) ($summary['subtotal']       ?? 0);
    $sumTotal     = (float) ($summary['purchase_total'] ?? 0);
    $sumBalance   = (float) ($summary['balance_amount'] ?? 0);
    $sumPaid      = $sumTotal - $sumBalance;
    $sumDiscount  = $sumSubtotal - $sumTotal;
    $paidPercent  = $sumTotal > 0 ? ($sumPaid / $sumTotal) * 100 : 0;
    $avgInvoice   = $sumInvoices > 0 ? $sumTotal / $sumInvoices : 0;

    // Current-page analysis
    $pageRows = $purchases->getCollection();

    $statusSummary = $pageRows->groupBy(fn($p) => strtolower($p->payment_status ?? 'unpaid'))
        ->map(fn($g) => [
            'count'   => $g->count(),
            'total'   => (float) $g->sum('grand_total'),
            'balance' => (float) $g->sum('balance_amount'),
        ]);

    $supplierSummary = $pageRows->groupBy('supplier_id')
        ->map(fn($g) => [
            'name'    => $g->first()->supplier?->supplier_name ?? '—',
            'count'   => $g->count(),
            'total'   => (float) $g->sum('grand_total'),
            'paid'    => (float) $g->sum('paid_amount'),
            'balance' => (float) $g->sum('balance_amount'),
        ])
        ->sortByDesc('total')
        ->values();
@endphp

<div class="purchase-print">

    <!-- LETTERHEAD -->
    <table class="letterhead">
        <tr>
            <td style="width:60%;">
                <div class="brand">
                    @if($printCompany?->logo)
                        <img class="brand-logo"
                             src="{{ asset('storage/' . $printCompany->logo) }}"
                             alt="{{ $companyName }} Logo">
                    @endif
                    <div>
                        <div class="company-name">{{ $companyName }}</div>
                        <div class="company-subtitle">Footwear Management</div>
                    </div>
                </div>
            </td>

            <td style="width:40%;">
                <table class="meta-table">
                    <tr><td class="k">Report No.</td><td class="v">{{ $reportNo }}</td></tr>
                    <tr><td class="k">Department</td><td class="v">Purchase Management</td></tr>
                    <tr><td class="k">Generated On</td><td class="v">{{ now()->format('d M Y, h:i A') }}</td></tr>
                    <tr><td class="k">Generated By</td><td class="v">{{ auth()->user()?->name ?? 'System' }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="header-rule"></div>

    <!-- TITLE -->
    <div class="title-bar">Purchase Register</div>
    <div class="title-sub">Detailed statement of purchase invoices and supplier payments</div>

    <!-- FILTER DETAILS (GRID TABLE) -->
    <table class="filter-table">
        <tr>
            <td class="k">Period From</td>
            <td class="v">{{ $periodFrom }}</td>
            <td class="k">Period To</td>
            <td class="v">{{ $periodTo }}</td>
            <td class="k">Supplier</td>
            <td class="v">{{ $supplierName }}</td>
            <td class="k">Branch</td>
            <td class="v">{{ $branchName }}</td>
        </tr>
    </table>

    <!-- 1. REPORT SUMMARY (TABLE, NOT CARDS) -->
    <div class="section keep">
        <div class="section-heading">
            <span><span class="no">1</span>Report Summary</span>
            <span class="count">Based on all records matching the filters</span>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:22%">Particulars</th>
                    <th class="r" style="width:11%">Value</th>
                    <th style="width:22%">Particulars</th>
                    <th class="r" style="width:11%">Value</th>
                    <th style="width:22%">Particulars</th>
                    <th class="r" style="width:12%">Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="k">Total Invoices</td>
                    <td class="r b">{{ number_format($sumInvoices) }}</td>
                    <td class="k">Purchase Subtotal</td>
                    <td class="r b">â‚¹{{ number_format($sumSubtotal, 2) }}</td>
                    <td class="k">Total Purchased</td>
                    <td class="r b">â‚¹{{ number_format($sumTotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="k">Amount Paid</td>
                    <td class="r b">â‚¹{{ number_format($sumPaid, 2) }}</td>
                    <td class="k">Outstanding Balance</td>
                    <td class="r b">â‚¹{{ number_format($sumBalance, 2) }}</td>
                    <td class="k">Payment Completion</td>
                    <td class="r b">{{ number_format($paidPercent, 1) }}%</td>
                </tr>
                <tr>
                    <td class="k">Average Invoice Value</td>
                    <td class="r b">â‚¹{{ number_format($avgInvoice, 2) }}</td>
                    <td class="k">Records on This Page</td>
                    <td class="r b">{{ number_format($purchases->count()) }}</td>
                    <td class="k">Total Records</td>
                    <td class="r b">{{ number_format($purchases->total()) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- 2 & 3. PAGE ANALYSIS -->
    @if($purchases->count())
    <div class="two-col">

        <div class="section">
            <div class="section-heading">
                <span><span class="no">2</span>Payment Status</span>
                <span class="count">This page</span>
            </div>
            <table class="data-table mini">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th class="c">Invoices</th>
                        <th class="r">Total (â‚¹)</th>
                        <th class="r">Balance (â‚¹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statusSummary as $statusKey => $row)
                        <tr>
                            <td>
                                <span class="tag {{ in_array($statusKey, ['paid','unpaid','partial']) ? $statusKey : '' }}">
                                    {{ ucfirst($statusKey) }}
                                </span>
                            </td>
                            <td class="c">{{ number_format($row['count']) }}</td>
                            <td class="r">{{ number_format($row['total'], 2) }}</td>
                            <td class="r b">{{ number_format($row['balance'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="sub-total">
                        <td>Total</td>
                        <td class="c">{{ number_format($statusSummary->sum('count')) }}</td>
                        <td class="r">{{ number_format($statusSummary->sum('total'), 2) }}</td>
                        <td class="r">{{ number_format($statusSummary->sum('balance'), 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section">
            <div class="section-heading">
                <span><span class="no">3</span>Supplier Summary</span>
                <span class="count">This page</span>
            </div>
            <table class="data-table mini">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th class="c">Inv.</th>
                        <th class="r">Total (â‚¹)</th>
                        <th class="r">Paid (â‚¹)</th>
                        <th class="r">Balance (â‚¹)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplierSummary as $row)
                        <tr>
                            <td class="b">{{ $row['name'] }}</td>
                            <td class="c">{{ number_format($row['count']) }}</td>
                            <td class="r">{{ number_format($row['total'], 2) }}</td>
                            <td class="r">{{ number_format($row['paid'], 2) }}</td>
                            <td class="r b">{{ number_format($row['balance'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="sub-total">
                        <td>Total</td>
                        <td class="c">{{ number_format($supplierSummary->sum('count')) }}</td>
                        <td class="r">{{ number_format($supplierSummary->sum('total'), 2) }}</td>
                        <td class="r">{{ number_format($supplierSummary->sum('paid'), 2) }}</td>
                        <td class="r">{{ number_format($supplierSummary->sum('balance'), 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
    @endif

    <!-- 4. PURCHASE DETAILS -->
    <div class="section">
        <div class="section-heading">
            <span><span class="no">4</span>Purchase Invoice Details</span>
            <span class="count">Showing {{ $purchases->count() }} of {{ $purchases->total() }} record(s)</span>
        </div>

        <table class="data-table">
            <colgroup>
                <col style="width:3.5%">
                <col style="width:10%">
                <col style="width:7.5%">
                <col style="width:17%">
                <col style="width:11%">
                <col style="width:8%">
                <col style="width:8.5%">
                <col style="width:9%">
                <col style="width:8.5%">
                <col style="width:8.5%">
                <col style="width:8.5%">
            </colgroup>

            <thead>
                <tr>
                    <th class="c">Sr.</th>
                    <th>Purchase No.</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Branch</th>
                    <th class="c">Status</th>
                    <th class="r">Subtotal (â‚¹)</th>
                    <th class="r">Grand Total (â‚¹)</th>
                    <th class="r">Paid (â‚¹)</th>
                    <th class="r">Balance (â‚¹)</th>
                    <th class="c">Payment</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $printSubtotal = 0;
                    $printGrandTotal = 0;
                    $printPaid = 0;
                    $printBalance = 0;
                @endphp

                @forelse($purchases as $index => $purchase)
                    @php
                        $printSubtotal   += (float) $purchase->subtotal;
                        $printGrandTotal += (float) $purchase->grand_total;
                        $printPaid       += (float) $purchase->paid_amount;
                        $printBalance    += (float) $purchase->balance_amount;
                        $payStatus = strtolower($purchase->payment_status ?? 'unpaid');
                        $payClass  = in_array($payStatus, ['paid','unpaid','partial']) ? $payStatus : '';
                    @endphp

                    <tr>
                        <td class="c">{{ $startSr + $index }}</td>
                        <td class="b">{{ $purchase->purchase_number }}</td>
                        <td>{{ $purchase->purchase_date?->format('d-m-Y') }}</td>
                        <td>
                            {{ $purchase->supplier?->supplier_name ?? '—' }}
                            @if($purchase->supplier?->supplier_code)
                                <span class="sup-code">{{ $purchase->supplier->supplier_code }}</span>
                            @endif
                        </td>
                        <td>{{ $purchase->branch?->branch_name ?? '—' }}</td>
                        <td class="c">{{ ucfirst(str_replace('_', ' ', $purchase->status)) }}</td>
                        <td class="r">{{ number_format((float)$purchase->subtotal, 2) }}</td>
                        <td class="r b">{{ number_format((float)$purchase->grand_total, 2) }}</td>
                        <td class="r">{{ number_format((float)$purchase->paid_amount, 2) }}</td>
                        <td class="r b">{{ number_format((float)$purchase->balance_amount, 2) }}</td>
                        <td class="c"><span class="tag {{ $payClass }}">{{ ucfirst($payStatus) }}</span></td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="11">No purchase records found for the selected filters.</td>
                    </tr>
                @endforelse

                @if($purchases->count())
                    <tr class="sub-total">
                        <td colspan="6" class="r">PAGE TOTAL</td>
                        <td class="r">{{ number_format($printSubtotal, 2) }}</td>
                        <td class="r">{{ number_format($printGrandTotal, 2) }}</td>
                        <td class="r">{{ number_format($printPaid, 2) }}</td>
                        <td class="r">{{ number_format($printBalance, 2) }}</td>
                        <td></td>
                    </tr>

                    <tr class="grand-total">
                        <td colspan="6" class="r">
                            REPORT GRAND TOTAL ({{ number_format($sumInvoices) }} INVOICES)
                        </td>
                        <td class="r">{{ number_format($sumSubtotal, 2) }}</td>
                        <td class="r">{{ number_format($sumTotal, 2) }}</td>
                        <td class="r">{{ number_format($sumPaid, 2) }}</td>
                        <td class="r">{{ number_format($sumBalance, 2) }}</td>
                        <td></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- SIGNATURES -->
    <table class="sign-table">
        <tr>
            <td><div class="line">Prepared By</div></td>
            <td><div class="line">Checked By</div></td>
            <td><div class="line">Authorized Signature</div></td>
        </tr>
    </table>

    <div class="print-note">
        {{ $companyName }} | Purchase Register &nbsp;|&nbsp;
        This is a computer-generated report and does not require a physical signature unless stated.
    </div>

</div>

@endsection
