
@extends('layouts.admin')

@section('title', 'Supplier-wise Purchase Report')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =====================================================
   SUPPLIER-WISE PURCHASE REPORT
===================================================== */
.supplier-report {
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

.supplier-report h2,
.supplier-report h5 {
    font-family:'Outfit',sans-serif;
}

.supplier-report .report-hero {
    background:linear-gradient(120deg,#E4F1FF,#FCE7F3);
    border-radius:24px;
    padding:25px 28px;
    margin-bottom:22px;
}

.supplier-report .report-hero h2 {
    color:var(--navy);
    font-weight:800;
    margin:0 0 6px;
}

.supplier-report .report-hero p {
    margin:0;
    color:#61758F;
}

.supplier-report .report-card {
    border:1px solid var(--line);
    border-radius:20px;
    background:#fff;
    padding:20px;
    height:100%;
    box-shadow:0 8px 24px rgba(23,55,92,.045);
}

.supplier-report .report-card small {
    color:var(--muted);
    font-weight:600;
}

.supplier-report .report-card h4 {
    font-family:'Outfit',sans-serif;
    font-weight:800;
    color:var(--navy);
    margin:9px 0 0;
}

.supplier-report .panel {
    background:#fff;
    border:1px solid var(--line);
    border-radius:20px;
    margin-bottom:22px;
    overflow:hidden;
}

.supplier-report .panel-head {
    padding:18px 22px;
    border-bottom:1px solid var(--line);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.supplier-report .panel-head h5 {
    margin:0;
    color:var(--navy);
    font-weight:700;
}

.supplier-report .panel-body {
    padding:22px;
}

.supplier-report label {
    font-size:12px;
    font-weight:700;
    color:#61758F;
    margin-bottom:7px;
}

.supplier-report .form-control,
.supplier-report .form-select {
    border:1px solid #DCE5F0;
    border-radius:11px;
    min-height:42px;
    font-size:13px;
}

.supplier-report .btn-filter {
    background:var(--blue);
    color:#fff;
    border:0;
    border-radius:11px;
    padding:10px 19px;
    font-weight:700;
}

.supplier-report .btn-reset {
    background:var(--pink);
    color:#9D4776;
    border-radius:11px;
    padding:10px 19px;
    font-weight:700;
    text-decoration:none;
}

.supplier-report table {
    margin:0;
    white-space:nowrap;
}

.supplier-report thead th {
    background:var(--mist);
    color:#536B88;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:.05em;
    padding:14px;
    border:0;
}

.supplier-report tbody td {
    padding:14px;
    font-size:13px;
    vertical-align:middle;
    border-color:#EDF1F6;
}

.supplier-report .amount {
    font-weight:700;
    color:var(--navy);
}

.supplier-report .supplier-code {
    display:block;
    font-size:11px;
    color:var(--muted);
    margin-top:3px;
}

.supplier-report .status {
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    background:#E5F4EC;
    color:#28744F;
    font-size:11px;
    font-weight:700;
}

.supplier-report .status.pending {
    background:#FFF1DB;
    color:#A56A16;
}

.supplier-report .empty {
    padding:35px!important;
    text-align:center;
    color:var(--muted);
}

.supplier-report .pagination {
    margin:18px 0 0;
}

.supplier-print {
    display:none;
}

@page {
    size:A4 landscape;
    margin:10mm 10mm 15mm 10mm;

    @bottom-left {
        content:"Supplier-wise Purchase Report";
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
   A4 LANDSCAPE PRINT
===================================================== */
@media print {

    html, body {
        width:100%;
        height:auto!important;
        margin:0!important;
        padding:0!important;
        background:#fff!important;
        overflow:visible!important;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

    .supplier-report {
        display:none!important;
    }

    body * {
        visibility:hidden!important;
    }

    .supplier-print,
    .supplier-print * {
        visibility:visible!important;
    }

    .supplier-print {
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

    .supplier-print * {
        box-sizing:border-box;
        box-shadow:none!important;
    }

    .supplier-print table {
        width:100%!important;
        border-collapse:collapse!important;
    }

    /* LETTERHEAD */
    .supplier-print .letterhead td {
        border:0!important;
        padding:0!important;
        vertical-align:middle;
    }

    .supplier-print .brand {
        display:flex;
        align-items:center;
        gap:12px;
    }

    .supplier-print .brand-logo {
        width:58px;
        height:46px;
        object-fit:contain;
    }

    .supplier-print .company-name {
        font-size:22px;
        font-weight:800;
        letter-spacing:1px;
        color:#12294A!important;
        text-transform:uppercase;
        line-height:1.1;
    }

    .supplier-print .company-subtitle {
        font-size:8.5px;
        letter-spacing:2px;
        color:#5B6B80!important;
        margin-top:4px;
        text-transform:uppercase;
    }

    .supplier-print .meta-table {
        width:auto!important;
        margin-left:auto;
    }

    .supplier-print .meta-table td {
        border:1px solid #C9D6E5!important;
        padding:4px 9px!important;
        font-size:8.5px;
    }

    .supplier-print .meta-table td.k {
        background:#EAF1F9!important;
        color:#24507F!important;
        font-weight:bold;
        text-transform:uppercase;
        font-size:7.5px;
    }

    .supplier-print .meta-table td.v {
        font-weight:bold;
        color:#12294A!important;
    }

    .supplier-print .header-rule {
        border-top:3px solid #12294A;
        border-bottom:1px solid #12294A;
        padding-top:2px;
        margin:10px 0 12px;
    }

    /* REPORT TITLE */
    .supplier-print .title-bar {
        background:#12294A!important;
        color:#fff!important;
        text-align:center;
        padding:7px 10px;
        font-size:14px;
        font-weight:800;
        letter-spacing:3px;
        text-transform:uppercase;
    }

    .supplier-print .title-sub {
        text-align:center;
        font-size:8.5px;
        color:#5B6B80!important;
        margin:6px 0 10px;
        font-style:italic;
    }

    /* FILTER DETAILS */
    .supplier-print .filter-table {
        margin-bottom:12px;
    }

    .supplier-print .filter-table td {
        border:1px solid #C9D6E5!important;
        padding:5px 9px!important;
        font-size:9px;
    }

    .supplier-print .filter-table td.k {
        background:#EAF1F9!important;
        color:#24507F!important;
        font-weight:bold;
        text-transform:uppercase;
        font-size:7.5px;
    }

    .supplier-print .filter-table td.v {
        font-weight:bold;
        color:#12294A!important;
    }

    /* SECTION */
    .supplier-print .section {
        margin-bottom:12px;
    }

    .supplier-print .section-heading {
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

    .supplier-print .section-heading .no {
        display:inline-block;
        min-width:16px;
        margin-right:6px;
        padding:1px 5px;
        background:#12294A!important;
        color:#fff!important;
        font-size:8px;
        text-align:center;
    }

    .supplier-print .section-heading .count {
        font-size:8px;
        font-weight:normal;
        letter-spacing:0;
        text-transform:none;
        color:#5B6B80!important;
    }

    /* DATA TABLE */
    .supplier-print .data-table thead {
        display:table-header-group;
    }

    .supplier-print .data-table th {
        background:#12294A!important;
        color:#fff!important;
        font-size:7.5px!important;
        font-weight:bold;
        text-transform:uppercase;
        letter-spacing:.4px;
        border:1px solid #12294A!important;
        padding:7px 5px!important;
        text-align:left;
    }

    .supplier-print .data-table td {
        border:1px solid #BFCCDD!important;
        padding:7px 5px!important;
        font-size:8.5px!important;
        color:#1E2B3C!important;
        vertical-align:middle;
    }

    .supplier-print .data-table tbody tr:nth-child(even) td {
        background:#F4F8FC!important;
    }

    .supplier-print .data-table .c {
        text-align:center!important;
    }

    .supplier-print .data-table .r {
        text-align:right!important;
        font-variant-numeric:tabular-nums;
        white-space:nowrap;
    }

    .supplier-print .data-table .b {
        font-weight:bold;
        color:#12294A!important;
    }

    .supplier-print .data-table .k {
        font-weight:bold;
        color:#24507F!important;
        background:#EAF1F9!important;
    }

    .supplier-print .data-table .sup-code {
        display:block;
        font-size:7px;
        color:#6B7B90!important;
        margin-top:1px;
    }

    .supplier-print .data-table .sub-total td {
        background:#DCE8F4!important;
        font-weight:bold;
        color:#12294A!important;
        border-top:2px solid #12294A!important;
    }

    .supplier-print .data-table .grand-total td {
        background:#12294A!important;
        color:#fff!important;
        font-weight:bold;
        border:1px solid #12294A!important;
    }

    .supplier-print .data-table .empty-row td {
        padding:18px!important;
        text-align:center;
        color:#5B6B80!important;
        font-style:italic;
    }

    .supplier-print .sign-table {
        margin-top:26px;
    }

    .supplier-print .sign-table td {
        border:0!important;
        width:33.33%;
        text-align:center;
        padding:0 30px!important;
        vertical-align:bottom;
    }

    .supplier-print .sign-table .line {
        border-top:1px solid #6B7B90;
        padding-top:5px;
        margin-top:28px;
        font-size:8.5px;
        font-weight:bold;
        color:#3C4C61!important;
        text-transform:uppercase;
    }

    .supplier-print .print-note {
        margin-top:14px;
        padding-top:6px;
        border-top:1px solid #C9D6E5;
        font-size:7.5px;
        color:#6B7B90!important;
        text-align:center;
    }

    .supplier-print tr,
    .supplier-print .letterhead,
    .supplier-print .filter-table,
    .supplier-print .sign-table {
        break-inside:avoid;
        page-break-inside:avoid;
    }
}

@media(max-width:767px) {
    .supplier-report .report-hero {
        padding:20px;
    }

    .supplier-report .panel-body {
        padding:15px;
    }
}
</style>

@php
    /*
     * Controller summary is a stdClass returned by first().
     * Use object properties rather than array access.
     */
    $totalInvoices = (int) ($summary->invoice_count ?? 0);
    $totalPurchase = (float) ($summary->purchase_total ?? 0);
    $totalPaid = (float) ($summary->paid_amount ?? 0);
    $totalBalance = (float) ($summary->balance_amount ?? 0);

    $supplierCount = $supplierPurchases->total();

    $company = auth()->user()->company ?? null;
    $companyName = $company?->name ?? 'ZAPCODEX FOOTWEAR';

    $periodFrom = $fromDate
        ? \Carbon\Carbon::parse($fromDate)->format('d M Y')
        : '—';

    $periodTo = $toDate
        ? \Carbon\Carbon::parse($toDate)->format('d M Y')
        : '—';

    $selectedSupplierName = $suppliers
        ->firstWhere('id', $selectedSupplierId)?->supplier_name
        ?? 'All Suppliers';

    $selectedBranchName = $branches
        ->firstWhere('id', $selectedBranchId)?->name
        ?? 'All Branches';

    $reportNo = 'SWR-' . now()->format('Ymd-His');

    $startSr = $supplierPurchases->firstItem() ?? 1;

    $pageTotalInvoices = (int) $supplierPurchases->getCollection()->sum('invoice_count');
    $pagePurchaseTotal = (float) $supplierPurchases->getCollection()->sum('purchase_total');
    $pagePaidTotal = (float) $supplierPurchases->getCollection()->sum('paid_amount');
    $pageBalanceTotal = (float) $supplierPurchases->getCollection()->sum('balance_amount');
@endphp

<div class="supplier-report">

    <!-- REPORT HEADER -->
    <div class="report-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <div class="small fw-bold text-uppercase mb-2"
                     style="letter-spacing:2px;color:#54769D">
                    Purchase Reports / Supplier-wise
                </div>

                <h2>
                    <i class="fas fa-truck me-2"></i>
                    Supplier-wise Purchase Report
                </h2>

                <p>
                    Analyse supplier purchases, invoice counts and outstanding payment balances.
                </p>
            </div>

            <div class="rounded-4 bg-white p-3">
                <i class="fas fa-chart-pie fa-2x" style="color:#6B91C1"></i>
            </div>
        </div>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#F0F6FF">
                <small>Total Suppliers</small>
                <h4>{{ number_format($supplierCount) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#FFF3F8">
                <small>Total Invoices</small>
                <h4>{{ number_format($totalInvoices) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#F0FBF7">
                <small>Total Purchased</small>
                <h4>₹{{ number_format($totalPurchase, 2) }}</h4>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="report-card" style="background:#FFF8EC">
                <small>Outstanding Balance</small>
                <h4>₹{{ number_format($totalBalance, 2) }}</h4>
            </div>
        </div>

    </div>

    <!-- FILTER PANEL -->
    <div class="panel">

        <div class="panel-head">
            <h5>
                <i class="fas fa-filter me-2"></i>
                Filter Supplier Purchases
            </h5>
        </div>

        <div class="panel-body">

            <form method="GET"
                  action="{{ route('reports.purchases.supplier-wise') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ $fromDate }}">
                    </div>

                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ $toDate }}">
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
                            <i class="fas fa-search me-1"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('reports.purchases.supplier-wise') }}"
                           class="btn-reset">
                            <i class="fas fa-rotate-left me-1"></i>
                            Reset
                        </a>

                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- SUPPLIER-WISE TABLE -->
    <div class="panel">

        <div class="panel-head">

            <h5>
                <i class="fas fa-list me-2"></i>
                Supplier Purchase Summary
            </h5>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <span class="badge rounded-pill text-bg-light">
                    {{ $supplierPurchases->total() }} Suppliers
                </span>

                <button type="button"
                        onclick="window.print()"
                        class="btn btn-sm rounded-pill px-3"
                        style="background:#E4F1FF;color:#24507F;font-weight:700;">
                    <i class="fas fa-print me-1"></i>
                    Print Report
                </button>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Supplier</th>
                        <th>Supplier Code</th>
                        <th>Phone</th>
                        <th class="text-center">Invoices</th>
                        <th class="text-end">Purchase Total</th>
                        <th class="text-end">Paid Amount</th>
                        <th class="text-end">Outstanding</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($supplierPurchases as $index => $supplier)

                        <tr>

                            <td class="fw-bold">
                                {{ $startSr + $index }}
                            </td>

                            <td>
                                <div class="fw-bold">
                                    {{ $supplier->supplier_name }}
                                </div>
                            </td>

                            <td>
                                <span class="supplier-code">
                                    {{ $supplier->supplier_code ?: '—' }}
                                </span>
                            </td>

                            <td>
                                {{ $supplier->phone ?: '—' }}
                            </td>

                            <td class="text-center">
                                <span class="badge rounded-pill"
                                      style="background:#E4F1FF;color:#24507F;">
                                    {{ number_format($supplier->invoice_count) }}
                                </span>
                            </td>

                            <td class="text-end amount">
                                ₹{{ number_format((float)$supplier->purchase_total, 2) }}
                            </td>

                            <td class="text-end">
                                ₹{{ number_format((float)$supplier->paid_amount, 2) }}
                            </td>

                            <td class="text-end amount">
                                <span class="status {{ (float)$supplier->balance_amount > 0 ? 'pending' : '' }}">
                                    ₹{{ number_format((float)$supplier->balance_amount, 2) }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                No supplier purchase records found for the selected filters.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-3 pb-3">
            {{ $supplierPurchases->withQueryString()->links() }}
        </div>

    </div>

</div>

<!-- =====================================================
     PRINT-ONLY A4 REPORT
===================================================== -->

<div class="supplier-print">

    <!-- LETTERHEAD -->
    <table class="letterhead">

        <tr>

            <td style="width:60%;">

                <div class="brand">

                    @if($company?->logo)
                        <img class="brand-logo"
                             src="{{ asset('storage/' . $company->logo) }}"
                             alt="{{ $companyName }} Logo">
                    @endif

                    <div>
                        <div class="company-name">
                            {{ $companyName }}
                        </div>

                        <div class="company-subtitle">
                            Footwear Management
                        </div>
                    </div>

                </div>

            </td>

            <td style="width:40%;">

                <table class="meta-table">

                    <tr>
                        <td class="k">Report No.</td>
                        <td class="v">{{ $reportNo }}</td>
                    </tr>

                    <tr>
                        <td class="k">Department</td>
                        <td class="v">Purchase Management</td>
                    </tr>

                    <tr>
                        <td class="k">Generated On</td>
                        <td class="v">{{ now()->format('d M Y, h:i A') }}</td>
                    </tr>

                    <tr>
                        <td class="k">Generated By</td>
                        <td class="v">{{ auth()->user()?->name ?? 'System' }}</td>
                    </tr>

                </table>

            </td>

        </tr>

    </table>

    <div class="header-rule"></div>

    <!-- TITLE -->
    <div class="title-bar">
        Supplier-wise Purchase Report
    </div>

    <div class="title-sub">
        Supplier-wise statement of purchase invoices and payment balances
    </div>

    <!-- FILTER DETAILS -->
    <table class="filter-table">

        <tr>
            <td class="k">Period From</td>
            <td class="v">{{ $periodFrom }}</td>

            <td class="k">Period To</td>
            <td class="v">{{ $periodTo }}</td>

            <td class="k">Supplier</td>
            <td class="v">{{ $selectedSupplierName }}</td>

            <td class="k">Branch</td>
            <td class="v">{{ $selectedBranchName }}</td>
        </tr>

    </table>

    <!-- REPORT SUMMARY -->
    <div class="section">

        <div class="section-heading">
            <span>
                <span class="no">1</span>
                Report Summary
            </span>

            <span class="count">
                All records matching the selected filters
            </span>
        </div>

        <table class="data-table">

            <thead>
                <tr>
                    <th>Particulars</th>
                    <th class="r">Value</th>
                    <th>Particulars</th>
                    <th class="r">Value</th>
                    <th>Particulars</th>
                    <th class="r">Value</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td class="k">Total Suppliers</td>
                    <td class="r b">{{ number_format($supplierCount) }}</td>

                    <td class="k">Total Invoices</td>
                    <td class="r b">{{ number_format($totalInvoices) }}</td>

                    <td class="k">Total Purchased</td>
                    <td class="r b">₹{{ number_format($totalPurchase, 2) }}</td>
                </tr>

                <tr>
                    <td class="k">Amount Paid</td>
                    <td class="r b">₹{{ number_format($totalPaid, 2) }}</td>

                    <td class="k">Outstanding Balance</td>
                    <td class="r b">₹{{ number_format($totalBalance, 2) }}</td>

                    <td class="k">Payment Completion</td>
                    <td class="r b">
                        {{ $totalPurchase > 0 ? number_format(($totalPaid / $totalPurchase) * 100, 1) : '0.0' }}%
                    </td>
                </tr>

                <tr>
                    <td class="k">Suppliers on This Page</td>
                    <td class="r b">{{ number_format($supplierPurchases->count()) }}</td>

                    <td class="k">Invoices on This Page</td>
                    <td class="r b">{{ number_format($pageTotalInvoices) }}</td>

                    <td class="k">Total Supplier Records</td>
                    <td class="r b">{{ number_format($supplierCount) }}</td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- SUPPLIER DETAILS -->
    <div class="section">

        <div class="section-heading">

            <span>
                <span class="no">2</span>
                Supplier-wise Purchase Details
            </span>

            <span class="count">
                Showing {{ $supplierPurchases->count() }}
                of {{ $supplierPurchases->total() }} supplier(s)
            </span>

        </div>

        <table class="data-table">

            <colgroup>
                <col style="width:5%">
                <col style="width:21%">
                <col style="width:12%">
                <col style="width:14%">
                <col style="width:10%">
                <col style="width:14%">
                <col style="width:12%">
                <col style="width:12%">
            </colgroup>

            <thead>
                <tr>
                    <th class="c">Sr.</th>
                    <th>Supplier Name</th>
                    <th>Supplier Code</th>
                    <th>Phone</th>
                    <th class="c">Invoices</th>
                    <th class="r">Purchase Total (₹)</th>
                    <th class="r">Paid (₹)</th>
                    <th class="r">Balance (₹)</th>
                </tr>
            </thead>

            <tbody>

                @forelse($supplierPurchases as $index => $supplier)

                    <tr>

                        <td class="c">
                            {{ $startSr + $index }}
                        </td>

                        <td class="b">
                            {{ $supplier->supplier_name }}
                        </td>

                        <td>
                            {{ $supplier->supplier_code ?: '—' }}
                        </td>

                        <td>
                            {{ $supplier->phone ?: '—' }}
                        </td>

                        <td class="c">
                            {{ number_format($supplier->invoice_count) }}
                        </td>

                        <td class="r b">
                            {{ number_format((float)$supplier->purchase_total, 2) }}
                        </td>

                        <td class="r">
                            {{ number_format((float)$supplier->paid_amount, 2) }}
                        </td>

                        <td class="r b">
                            {{ number_format((float)$supplier->balance_amount, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr class="empty-row">
                        <td colspan="8">
                            No supplier purchase records found.
                        </td>
                    </tr>

                @endforelse

                @if($supplierPurchases->count())

                    <tr class="sub-total">

                        <td colspan="4" class="r">
                            PAGE TOTAL
                        </td>

                        <td class="c">
                            {{ number_format($pageTotalInvoices) }}
                        </td>

                        <td class="r">
                            {{ number_format($pagePurchaseTotal, 2) }}
                        </td>

                        <td class="r">
                            {{ number_format($pagePaidTotal, 2) }}
                        </td>

                        <td class="r">
                            {{ number_format($pageBalanceTotal, 2) }}
                        </td>

                    </tr>

                    <tr class="grand-total">

                        <td colspan="4" class="r">
                            REPORT GRAND TOTAL
                        </td>

                        <td class="c">
                            {{ number_format($totalInvoices) }}
                        </td>

                        <td class="r">
                            {{ number_format($totalPurchase, 2) }}
                        </td>

                        <td class="r">
                            {{ number_format($totalPaid, 2) }}
                        </td>

                        <td class="r">
                            {{ number_format($totalBalance, 2) }}
                        </td>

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
        {{ $companyName }} | Supplier-wise Purchase Report |
        This is a computer-generated report and does not require a physical signature unless stated.
    </div>

</div>

@endsection
