
@extends('layouts.admin')

@section('title', 'Inventory Stock Summary')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-report {
        --navy:#12294A;
        --navy2:#17375C;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --mist:#EEF4FB;
        --line:#DCE5EF;
        --muted:#71839A;
        --green:#247A57;
        --green-bg:#EAF5EF;
        --amber:#A56B12;
        --amber-bg:#FFF4DF;
        --red:#B74747;
        --red-bg:#FCECEC;
        font-family:'DM Sans',sans-serif;
        color:var(--navy2);
    }

    .zap-report * {
        box-sizing:border-box;
    }

    /* SCREEN HEADER */

    .zap-report .report-hero {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:18px;
        padding:25px 28px;
        margin-bottom:22px;
        border-radius:22px;
        background:linear-gradient(120deg,#EAF2FB,#C9DDF1);
    }

    .zap-report .hero-left {
        display:flex;
        align-items:center;
        gap:16px;
    }

    .zap-report .hero-icon {
        width:58px;
        height:58px;
        display:grid;
        place-items:center;
        background:#fff;
        border-radius:17px;
        color:var(--blue);
        font-size:23px;
    }

    .zap-report .eyebrow {
        margin:0 0 5px;
        color:var(--blue);
        font-size:10px;
        font-weight:800;
        letter-spacing:2px;
        text-transform:uppercase;
    }

    .zap-report .hero-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:27px;
        font-weight:800;
    }

    .zap-report .hero-subtitle {
        margin:4px 0 0;
        color:#536D8B;
        font-size:12px;
    }

    .zap-report .action-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 19px;
        border:0;
        border-radius:30px;
        background:var(--navy2);
        color:white;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        cursor:pointer;
    }

    .zap-report .action-btn:hover {
        background:var(--blue);
        color:#fff;
    }

    /* SCREEN KPI CARDS */

    .zap-report .kpi-grid {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px;
        margin-bottom:22px;
    }

    .zap-report .kpi-card {
        padding:18px;
        border:1px solid var(--line);
        border-radius:17px;
        background:#fff;
        box-shadow:0 8px 24px -22px rgba(18,41,74,.5);
    }

    .zap-report .kpi-label {
        color:var(--muted);
        font-size:11px;
        font-weight:700;
    }

    .zap-report .kpi-value {
        margin-top:8px;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:24px;
        font-weight:800;
    }

    .zap-report .kpi-note {
        margin-top:4px;
        color:var(--muted);
        font-size:10px;
    }

    /* FILTERS AND CONTENT */

    .zap-report .panel {
        margin-bottom:20px;
        overflow:hidden;
        border:1px solid var(--line);
        border-radius:18px;
        background:#fff;
        box-shadow:0 8px 25px -22px rgba(18,41,74,.5);
    }

    .zap-report .panel-heading {
        padding:16px 20px;
        border-bottom:1px solid var(--line);
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:15px;
        font-weight:800;
    }

    .zap-report .panel-body {
        padding:20px;
    }

    .zap-report .filter-grid {
        display:grid;
        grid-template-columns:1fr 1fr auto;
        align-items:end;
        gap:14px;
    }

    .zap-report .form-label {
        display:block;
        margin-bottom:7px;
        color:var(--navy2);
        font-size:11px;
        font-weight:800;
    }

    .zap-report .form-select {
        width:100%;
        min-height:42px;
        padding:9px 12px;
        border:1px solid var(--line);
        border-radius:10px;
        background:var(--mist);
        color:var(--navy2);
        font-size:12px;
    }

    .zap-report .table-scroll {
        overflow-x:auto;
    }

    .zap-report table {
        width:100%;
        border-collapse:collapse;
    }

    .zap-report .inventory-table {
        min-width:1100px;
    }

    .zap-report .inventory-table thead th {
        padding:13px 12px;
        background:var(--mist);
        color:#5B708B;
        font-size:10px;
        font-weight:800;
        text-align:left;
        text-transform:uppercase;
        letter-spacing:.5px;
        border-bottom:1px solid var(--line);
    }

    .zap-report .inventory-table tbody td {
        padding:13px 12px;
        border-bottom:1px solid #EDF1F6;
        color:var(--navy2);
        font-size:11px;
        vertical-align:middle;
    }

    .zap-report .inventory-table tbody tr:last-child td {
        border-bottom:0;
    }

    .zap-report .product-name {
        color:var(--navy);
        font-weight:800;
    }

    .zap-report .secondary {
        margin-top:3px;
        color:var(--muted);
        font-size:10px;
    }

    .zap-report .number {
        font-weight:700;
        font-variant-numeric:tabular-nums;
    }

    .zap-report .status {
        display:inline-block;
        padding:5px 9px;
        border-radius:20px;
        font-size:9px;
        font-weight:800;
        white-space:nowrap;
    }

    .zap-report .status-ok {
        color:var(--green);
        background:var(--green-bg);
    }

    .zap-report .status-low {
        color:var(--amber);
        background:var(--amber-bg);
    }

    .zap-report .status-out {
        color:var(--red);
        background:var(--red-bg);
    }

    .zap-report .empty-state {
        padding:45px 20px;
        color:var(--muted);
        text-align:center;
    }

    .zap-report .pagination {
        margin:0;
    }

    .zap-report .pagination .page-link {
        color:var(--blue);
    }

    .zap-report .pagination .active .page-link {
        background:var(--navy2);
        border-color:var(--navy2);
        color:white;
    }

    /* PRINT DOCUMENT */

    .print-document {
        display:none;
    }

    /* RESPONSIVE */

    @media(max-width:900px) {
        .zap-report .kpi-grid {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:600px) {
        .zap-report .kpi-grid,
        .zap-report .filter-grid {
            grid-template-columns:1fr;
        }

        .zap-report .report-hero {
            padding:20px;
        }

        .zap-report .hero-title {
            font-size:22px;
        }
    }

    /* PROFESSIONAL PRINT DOCUMENT */

    @page {
        size:A4 landscape;
        margin:12mm 10mm 15mm 10mm;
    }

    @media print {

        html, body {
            width:100%;
            margin:0 !important;
            padding:0 !important;
            background:#fff !important;
            color:#172B45 !important;
            font-family:'DM Sans',Arial,sans-serif !important;
            -webkit-print-color-adjust:exact !important;
            print-color-adjust:exact !important;
        }

        body * {
            visibility:hidden !important;
        }

        .print-document,
        .print-document * {
            visibility:visible !important;
        }

        .print-document {
            display:block !important;
            position:absolute;
            left:0;
            top:0;
            width:100%;
            background:#fff !important;
            color:#172B45 !important;
        }

        .zap-report .no-print,
        .zap-report .report-hero,
        .zap-report .kpi-grid,
        .zap-report .panel,
        .zap-report .pagination,
        .zap-report .screen-only {
            display:none !important;
        }

        .print-topline {
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding-bottom:12px;
            border-bottom:3px solid #17375C;
        }

        .print-brand {
            color:#17375C;
            font-family:'Outfit',Arial,sans-serif;
            font-size:22px;
            font-weight:800;
            letter-spacing:1.5px;
        }

        .print-brand-sub {
            margin-top:3px;
            color:#71839A;
            font-size:8px;
            font-weight:700;
            letter-spacing:2px;
            text-transform:uppercase;
        }

        .print-document-tag {
            padding:7px 12px;
            border:1px solid #DCE5EF;
            border-radius:4px;
            color:#345A83;
            font-size:9px;
            font-weight:800;
            letter-spacing:1px;
            text-transform:uppercase;
        }

        .print-title-area {
            padding:15px 0 12px;
        }

        .print-title {
            margin:0;
            color:#12294A;
            font-family:'Outfit',Arial,sans-serif;
            font-size:21px;
            font-weight:800;
        }

        .print-description {
            margin:4px 0 0;
            color:#687B91;
            font-size:9px;
        }

        .print-meta-grid {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:0;
            margin:10px 0 15px;
            border:1px solid #DCE5EF;
            background:#F7F9FC;
        }

        .print-meta-cell {
            min-height:42px;
            padding:8px 11px;
            border-right:1px solid #DCE5EF;
        }

        .print-meta-cell:last-child {
            border-right:0;
        }

        .print-meta-label {
            display:block;
            margin-bottom:4px;
            color:#71839A;
            font-size:7px;
            font-weight:800;
            letter-spacing:.7px;
            text-transform:uppercase;
        }

        .print-meta-value {
            color:#17375C;
            font-size:9px;
            font-weight:700;
        }

        .print-section-heading {
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin:14px 0 7px;
            padding-bottom:6px;
            border-bottom:1px solid #B9D0EA;
            color:#17375C;
            font-family:'Outfit',Arial,sans-serif;
            font-size:11px;
            font-weight:800;
            letter-spacing:.5px;
            text-transform:uppercase;
        }

        /* SUMMARY GRID TABLE - NO PRINT STAT CARDS */

        .print-summary-table {
            width:100%;
            margin-bottom:15px;
            border:1px solid #DCE5EF;
            border-collapse:collapse;
            table-layout:fixed;
        }

        .print-summary-table th {
            padding:8px 5px;
            border:1px solid #DCE5EF;
            background:#EAF1F8 !important;
            color:#536D8B;
            font-size:7px;
            font-weight:800;
            text-align:center;
            text-transform:uppercase;
        }

        .print-summary-table td {
            padding:10px 5px;
            border:1px solid #DCE5EF;
            color:#12294A;
            font-family:'Outfit',Arial,sans-serif;
            font-size:13px;
            font-weight:800;
            text-align:center;
        }

        .print-summary-table .summary-value {
            color:#17375C;
        }

        .print-summary-table .summary-warning {
            color:#A56B12;
        }

        .print-summary-table .summary-danger {
            color:#B74747;
        }

        /* PRINT INVENTORY TABLE */

        .print-inventory-table {
            width:100%;
            border:1px solid #DCE5EF;
            border-collapse:collapse;
            table-layout:auto;
        }

        .print-inventory-table thead {
            display:table-header-group;
        }

        .print-inventory-table tr {
            page-break-inside:avoid;
        }

        .print-inventory-table th {
            padding:8px 6px;
            border:1px solid #DCE5EF;
            background:#EAF1F8 !important;
            color:#425D7B;
            font-size:7px;
            font-weight:800;
            text-align:left;
            text-transform:uppercase;
            letter-spacing:.3px;
        }

        .print-inventory-table td {
            padding:7px 6px;
            border:1px solid #E2E8F0;
            color:#263D57;
            font-size:8px;
            vertical-align:middle;
        }

        .print-inventory-table tbody tr:nth-child(even) {
            background:#F8FAFC !important;
        }

        .print-inventory-table .product-cell {
            color:#12294A;
            font-weight:800;
        }

        .print-inventory-table .sub-cell {
            display:block;
            margin-top:2px;
            color:#71839A;
            font-size:7px;
        }

        .print-inventory-table .num {
            text-align:right;
            font-variant-numeric:tabular-nums;
        }

        .print-status {
            display:inline-block;
            padding:4px 6px;
            border:1px solid #DCE5EF;
            border-radius:3px;
            font-size:7px;
            font-weight:800;
            white-space:nowrap;
        }

        .print-status.ok {
            color:#247A57;
            background:#EAF5EF !important;
        }

        .print-status.low {
            color:#A56B12;
            background:#FFF4DF !important;
        }

        .print-status.out {
            color:#B74747;
            background:#FCECEC !important;
        }

        .print-note {
            margin-top:10px;
            padding:9px 11px;
            border-left:3px solid #8DB2DA;
            background:#F4F7FB !important;
            color:#5E7188;
            font-size:8px;
            line-height:1.6;
        }

        .print-footer {
            display:flex;
            justify-content:space-between;
            gap:20px;
            margin-top:16px;
            padding-top:8px;
            border-top:1px solid #DCE5EF;
            color:#71839A;
            font-size:7px;
        }

        .print-empty {
            padding:22px;
            border:1px solid #DCE5EF;
            color:#71839A;
            font-size:10px;
            text-align:center;
        }

        a {
            color:inherit !important;
            text-decoration:none !important;
        }
    }
</style>

<div class="zap-report">

    {{-- SCREEN HEADER --}}
    <div class="report-hero">
        <div class="hero-left">
            <div class="hero-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>

            <div>
                <p class="eyebrow">Reports & Analytics / Inventory</p>
                <h1 class="hero-title">Stock Summary</h1>
                <p class="hero-subtitle">
                    Inventory position, stock availability and valuation.
                </p>
            </div>
        </div>

        <button type="button" class="action-btn no-print" onclick="window.print()">
            <i class="fas fa-print"></i>
            Print Professional Report
        </button>
    </div>

    {{-- SCREEN KPI CARDS --}}
    <div class="kpi-grid screen-only">

        <div class="kpi-card">
            <div class="kpi-label">Product Variants</div>
            <div class="kpi-value">{{ number_format($summary->variant_count ?? 0) }}</div>
            <div class="kpi-note">Stock records</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Physical Stock</div>
            <div class="kpi-value">{{ number_format((float) ($summary->physical_quantity ?? 0), 3) }}</div>
            <div class="kpi-note">Recorded quantity</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Available Stock</div>
            <div class="kpi-value">{{ number_format((float) ($summary->available_quantity ?? 0), 3) }}</div>
            <div class="kpi-note">After reservations</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Stock Valuation</div>
            <div class="kpi-value">₹{{ number_format((float) ($summary->stock_value ?? 0), 2) }}</div>
            <div class="kpi-note">Batch weighted average cost</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Low Stock</div>
            <div class="kpi-value">{{ number_format($summary->low_stock_count ?? 0) }}</div>
            <div class="kpi-note">Below minimum level</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Out of Stock</div>
            <div class="kpi-value">{{ number_format($summary->out_of_stock_count ?? 0) }}</div>
            <div class="kpi-note">No available quantity</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Reserved Quantity</div>
            <div class="kpi-value">{{ number_format((float) ($summary->reserved_quantity ?? 0), 3) }}</div>
            <div class="kpi-note">Reserved inventory</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-label">Missing Batch Cost</div>
            <div class="kpi-value">{{ number_format($summary->unvalued_count ?? 0) }}</div>
            <div class="kpi-note">Variants without batch cost</div>
        </div>

    </div>

    {{-- SCREEN FILTER --}}
    <div class="panel no-print">

        <div class="panel-heading">
            <i class="fas fa-filter me-2"></i> Inventory Filters
        </div>

        <div class="panel-body">
            <form method="GET" action="{{ route('reports.inventory.stock-summary') }}">

                <div class="filter-grid">

                    <div>
                        <label class="form-label">Branch</label>

                        <select name="branch_id" class="form-select"
                            {{ auth()->user()->branch_id ? 'disabled' : '' }}>

                            @if(!auth()->user()->branch_id)
                                <option value="">All Branches</option>
                            @endif

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string) $selectedBranchId === (string) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach

                        </select>

                        @if(auth()->user()->branch_id)
                            <input type="hidden" name="branch_id"
                                value="{{ auth()->user()->branch_id }}">
                        @endif
                    </div>

                    <div>
                        <label class="form-label">Stock Status</label>

                        <select name="stock_status" class="form-select">
                            <option value="all" {{ $stockStatus === 'all' ? 'selected' : '' }}>
                                All Stock
                            </option>

                            <option value="low" {{ $stockStatus === 'low' ? 'selected' : '' }}>
                                Low Stock
                            </option>

                            <option value="out" {{ $stockStatus === 'out' ? 'selected' : '' }}>
                                Out of Stock
                            </option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="action-btn">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- SCREEN INVENTORY TABLE --}}
    <div class="panel no-print">

        <div class="panel-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>
                <i class="fas fa-table me-2"></i> Inventory Details
            </span>

            <span class="text-muted small">
                {{ $stockItems->total() }} records
            </span>
        </div>

        <div class="table-scroll">
            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU / Barcode</th>
                        <th>Brand</th>
                        <th>Size</th>
                        <th>Colour</th>
                        <th>Branch</th>
                        <th>Physical</th>
                        <th>Reserved</th>
                        <th>Available</th>
                        <th>Minimum</th>
                        <th>WAC</th>
                        <th>Stock Value</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stockItems as $item)

                        @php
                            $available = (float) $item->available_quantity;

                            $status = $available <= 0
                                ? 'out'
                                : ($available <= (float) $item->minimum_stock ? 'low' : 'ok');
                        @endphp

                        <tr>
                            <td>
                                <div class="product-name">{{ $item->product_name }}</div>
                                <div class="secondary">{{ $item->product_code }}</div>
                            </td>

                            <td>
                                {{ $item->sku }}
                                <div class="secondary">{{ $item->barcode }}</div>
                            </td>

                            <td>{{ $item->brand_name ?? '—' }}</td>
                            <td>{{ $item->size_name ?? '—' }}</td>
                            <td>{{ $item->colour_name ?? '—' }}</td>
                            <td>{{ $item->branch_name }}</td>

                            <td class="number">{{ number_format((float) $item->quantity, 3) }}</td>
                            <td class="number">{{ number_format((float) $item->reserved_quantity, 3) }}</td>
                            <td class="number">{{ number_format($available, 3) }}</td>
                            <td class="number">{{ number_format((float) $item->minimum_stock, 3) }}</td>

                            <td>
                                {{ $item->average_cost !== null
                                    ? '₹'.number_format((float) $item->average_cost, 2)
                                    : 'Unavailable' }}
                            </td>

                            <td>
                                {{ $item->stock_value !== null
                                    ? '₹'.number_format((float) $item->stock_value, 2)
                                    : 'Unavailable' }}
                            </td>

                            <td>
                                @if($status === 'out')
                                    <span class="status status-out">Out of Stock</span>
                                @elseif($status === 'low')
                                    <span class="status status-low">Low Stock</span>
                                @else
                                    <span class="status status-ok">Healthy</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="13">
                                <div class="empty-state">
                                    <i class="fas fa-box-open fa-2x mb-2"></i>
                                    <div>No inventory records found.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($stockItems->hasPages())
            <div class="p-3">
                {{ $stockItems->links() }}
            </div>
        @endif

    </div>

    {{-- PRINT DOCUMENT --}}
    <section class="print-document">

        <div class="print-topline">
            <div>
                <div class="print-brand">ZAPCODEX</div>
                <div class="print-brand-sub">Footwear Management System</div>
            </div>

            <div class="print-document-tag">
                Inventory Management Report
            </div>
        </div>

        <div class="print-title-area">
            <h1 class="print-title">Stock Summary Report</h1>

            <p class="print-description">
                Consolidated inventory statement showing physical stock,
                reserved stock, available quantity and estimated stock valuation.
            </p>
        </div>

        {{-- REPORT INFORMATION --}}
        <div class="print-meta-grid">

            <div class="print-meta-cell">
                <span class="print-meta-label">Report Date</span>
                <span class="print-meta-value">{{ now()->format('d M Y') }}</span>
            </div>

            <div class="print-meta-cell">
                <span class="print-meta-label">Generated At</span>
                <span class="print-meta-value">{{ now()->format('h:i A') }}</span>
            </div>

            <div class="print-meta-cell">
                <span class="print-meta-label">Branch</span>

                <span class="print-meta-value">
                    @if($selectedBranchId)
                        {{ optional($branches->firstWhere('id', (int) $selectedBranchId))->branch_name ?? 'Selected Branch' }}
                    @else
                        All Accessible Branches
                    @endif
                </span>
            </div>

            <div class="print-meta-cell">
                <span class="print-meta-label">Stock Filter</span>

                <span class="print-meta-value">
                    {{ $stockStatus === 'low' ? 'Low Stock' : ($stockStatus === 'out' ? 'Out of Stock' : 'All Stock') }}
                </span>
            </div>

        </div>

        {{-- SUMMARY GRID TABLE --}}
        <div class="print-section-heading">
            <span>01. Inventory Overview</span>
            <span>Stock Position</span>
        </div>

        <table class="print-summary-table">

            <thead>
                <tr>
                    <th>Product Variants</th>
                    <th>Physical Quantity</th>
                    <th>Reserved Quantity</th>
                    <th>Available Quantity</th>
                    <th>Low Stock Variants</th>
                    <th>Out of Stock Variants</th>
                    <th>Stock Valuation (₹)</th>
                    <th>Missing Cost Records</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td class="summary-value">
                        {{ number_format($summary->variant_count ?? 0) }}
                    </td>

                    <td class="summary-value">
                        {{ number_format((float) ($summary->physical_quantity ?? 0), 3) }}
                    </td>

                    <td class="summary-value">
                        {{ number_format((float) ($summary->reserved_quantity ?? 0), 3) }}
                    </td>

                    <td class="summary-value">
                        {{ number_format((float) ($summary->available_quantity ?? 0), 3) }}
                    </td>

                    <td class="summary-warning">
                        {{ number_format($summary->low_stock_count ?? 0) }}
                    </td>

                    <td class="summary-danger">
                        {{ number_format($summary->out_of_stock_count ?? 0) }}
                    </td>

                    <td class="summary-value">
                        ₹{{ number_format((float) ($summary->stock_value ?? 0), 2) }}
                    </td>

                    <td class="summary-warning">
                        {{ number_format($summary->unvalued_count ?? 0) }}
                    </td>
                </tr>
            </tbody>

        </table>

        {{-- COMPLETE INVENTORY REGISTER --}}
        <div class="print-section-heading">
            <span>02. Detailed Inventory Register</span>
            <span>{{ $printStockItems->count() }} Records</span>
        </div>

        @if($printStockItems->count())

            <table class="print-inventory-table">

                <thead>
                    <tr>
                        <th style="width:19%">Product / Code</th>
                        <th style="width:12%">SKU / Barcode</th>
                        <th style="width:10%">Brand</th>
                        <th style="width:7%">Size</th>
                        <th style="width:8%">Colour</th>
                        <th style="width:11%">Branch</th>
                        <th>Physical</th>
                        <th>Reserved</th>
                        <th>Available</th>
                        <th>Minimum</th>
                        <th>WAC (₹)</th>
                        <th>Value (₹)</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($printStockItems as $item)

                        @php
                            $available = (float) $item->available_quantity;

                            $status = $available <= 0
                                ? 'out'
                                : ($available <= (float) $item->minimum_stock ? 'low' : 'ok');
                        @endphp

                        <tr>
                            <td>
                                <span class="product-cell">{{ $item->product_name }}</span>
                                <span class="sub-cell">{{ $item->product_code }}</span>
                            </td>

                            <td>
                                {{ $item->sku }}
                                <span class="sub-cell">{{ $item->barcode }}</span>
                            </td>

                            <td>{{ $item->brand_name ?? '—' }}</td>
                            <td>{{ $item->size_name ?? '—' }}</td>
                            <td>{{ $item->colour_name ?? '—' }}</td>
                            <td>{{ $item->branch_name }}</td>

                            <td class="num">{{ number_format((float) $item->quantity, 3) }}</td>
                            <td class="num">{{ number_format((float) $item->reserved_quantity, 3) }}</td>
                            <td class="num">{{ number_format($available, 3) }}</td>
                            <td class="num">{{ number_format((float) $item->minimum_stock, 3) }}</td>

                            <td class="num">
                                {{ $item->average_cost !== null
                                    ? number_format((float) $item->average_cost, 2)
                                    : '—' }}
                            </td>

                            <td class="num">
                                {{ $item->stock_value !== null
                                    ? number_format((float) $item->stock_value, 2)
                                    : '—' }}
                            </td>

                            <td>
                                @if($status === 'out')
                                    <span class="print-status out">OUT OF STOCK</span>
                                @elseif($status === 'low')
                                    <span class="print-status low">LOW STOCK</span>
                                @else
                                    <span class="print-status ok">HEALTHY</span>
                                @endif
                            </td>
                        </tr>

                    @endforeach
                </tbody>

            </table>

        @else
            <div class="print-empty">
                No inventory records are available for the selected filters.
            </div>
        @endif

        {{-- REPORT NOTES --}}
        <div class="print-note">
            <strong>Valuation methodology:</strong>
            Stock value is calculated using physical quantity multiplied by the
            weighted average unit cost from active stock batches. Variants without
            active batch cost information are excluded from the valuation total
            and displayed with unavailable cost values.

            <br>

            <strong>Stock classification:</strong>
            Out of Stock = available quantity at or below zero.
            Low Stock = available quantity above zero and at or below the
            configured minimum stock level.
        </div>

        {{-- REPORT FOOTER --}}
        <div class="print-footer">
            <span>ZAPCODEX | Footwear Management System</span>
            <span>Confidential Business Report</span>
            <span>Generated {{ now()->format('d M Y, h:i A') }}</span>
        </div>

    </section>

</div>

@endsection
