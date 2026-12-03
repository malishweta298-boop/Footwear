
@extends('layouts.admin')

@section('title', 'Stock Exceptions')

@section('content')
@php
    $activeTab = $activeTab ?? request('view', 'low');
    $activeTab = in_array($activeTab, ['low', 'out', 'damaged']) ? $activeTab : 'low';

    $lowStockItems = $lowStockItems ?? collect();
    $outOfStockItems = $outOfStockItems ?? collect();
    $exceptionItems = $activeTab === 'out' ? $outOfStockItems : $lowStockItems;

    $selectedBranch = $branches->firstWhere('id', $selectedBranchId);
    $branchLabel = $selectedBranch->branch_name ?? 'All Branches';

    $tabLabels = [
        'low' => 'Low Stock',
        'out' => 'Out of Stock',
        'damaged' => 'Damaged Stock',
    ];

    $reportTitle = $tabLabels[$activeTab] . ' Report';
    $generatedAt = now()->format('d M Y, h:i A');
@endphp

<style>
    .exception-page {
        --navy: #12294A;
        --blue: #24507F;
        --mid-blue: #3F73AD;
        --sky: #8DB2DA;
        --pale: #DCE8F4;
        --mist: #EEF4FB;
        --ink: #243B55;
        --muted: #718096;
        color: var(--ink);
        font-family: 'DM Sans', sans-serif;
    }

    .exception-hero {
        background: linear-gradient(120deg, #ffffff, #EEF4FB);
        border: 1px solid #DCE8F4;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .exception-hero h2 {
        color: var(--navy);
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .exception-hero p {
        color: var(--muted);
        margin: 0;
    }

    .exception-btn {
        border: 0;
        border-radius: 9px;
        padding: 10px 17px;
        font-weight: 600;
        background: var(--navy);
        color: #fff;
    }

    .exception-btn:hover {
        background: var(--blue);
        color: #fff;
    }

    .exception-filter,
    .exception-panel {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 15px;
        padding: 19px;
        margin-bottom: 20px;
    }

    .exception-filter label {
        display: block;
        color: var(--navy);
        font-weight: 700;
        margin-bottom: 7px;
    }

    .exception-filter select {
        border: 1px solid #C8D9EB;
        border-radius: 9px;
        min-height: 42px;
        width: 100%;
        padding: 8px 12px;
        color: var(--ink);
        background: #fff;
    }

    .exception-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .exception-stat {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 14px;
        padding: 18px;
    }

    .exception-stat span {
        display: block;
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 7px;
    }

    .exception-stat strong {
        color: var(--navy);
        font-family: 'Outfit', sans-serif;
        font-size: 27px;
    }

    .exception-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        border-bottom: 1px solid #DCE8F4;
        padding-bottom: 14px;
        margin-bottom: 18px;
    }

    .exception-tab {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 9px;
        background: #EEF4FB;
        color: #45617F;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #DCE8F4;
    }

    .exception-tab.active {
        background: #24507F;
        color: #fff;
        border-color: #24507F;
    }

    .exception-table-wrap {
        overflow-x: auto;
    }

    .exception-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .exception-table th {
        background: #EEF4FB;
        color: #17375C;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 11px;
        border: 1px solid #DCE8F4;
        text-align: left;
        white-space: nowrap;
    }

    .exception-table td {
        padding: 12px 11px;
        border: 1px solid #E3EAF2;
        font-size: 13px;
        color: #334B65;
        vertical-align: middle;
    }

    .exception-table tbody tr:nth-child(even) {
        background: #F8FAFD;
    }

    .exception-table .number {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .exception-empty {
        text-align: center;
        padding: 42px 20px;
        color: var(--muted);
        background: #F8FAFD;
        border: 1px dashed #B9D0EA;
        border-radius: 12px;
    }

    .exception-empty strong {
        display: block;
        color: var(--navy);
        font-size: 16px;
        margin-bottom: 7px;
    }

    .exception-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #FFF1D9;
        color: #95611B;
    }

    .exception-status.out {
        background: #FDE8E8;
        color: #A43B3B;
    }

    .print-masthead,
    .print-info,
    .print-summary,
    .print-footer {
        display: none;
    }

    @media(max-width: 767px) {
        .exception-stats {
            grid-template-columns: 1fr;
        }

        .exception-hero {
            padding: 19px;
        }
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            background: #fff !important;
            color: #172B43 !important;
            font-family: Arial, sans-serif !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body * {
            visibility: hidden !important;
        }

        .exception-print-area,
        .exception-print-area * {
            visibility: visible !important;
        }

        .exception-print-area {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            background: #fff !important;
        }

        .exception-hero,
        .exception-filter,
        .exception-stats,
        .exception-tabs,
        .no-print {
            display: none !important;
        }

        .exception-panel {
            border: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .print-masthead {
            display: block !important;
            text-align: center;
            border-bottom: 2px solid #24507F;
            padding-bottom: 13px;
            margin-bottom: 15px;
        }

        .print-masthead h1 {
            font-size: 23px;
            color: #12294A;
            letter-spacing: 2px;
            margin: 0 0 4px;
            font-weight: 800;
        }

        .print-masthead h2 {
            font-size: 17px;
            color: #24507F;
            margin: 0 0 5px;
        }

        .print-masthead p {
            margin: 0;
            font-size: 10px;
            color: #64748B;
        }

        .print-info {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr);
            border: 1px solid #CBD8E7;
            margin-bottom: 13px;
        }

        .print-info div {
            padding: 9px 11px;
            border-right: 1px solid #CBD8E7;
            font-size: 10px;
        }

        .print-info div:last-child {
            border-right: 0;
        }

        .print-info strong {
            display: block;
            color: #24507F;
            text-transform: uppercase;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .print-summary {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr);
            border: 1px solid #CBD8E7;
            margin-bottom: 15px;
        }

        .print-summary div {
            padding: 9px 11px;
            border-right: 1px solid #CBD8E7;
            font-size: 10px;
        }

        .print-summary div:last-child {
            border-right: 0;
        }

        .print-summary strong {
            display: block;
            font-size: 16px;
            color: #12294A;
            margin-top: 3px;
        }

        .exception-table {
            min-width: 0 !important;
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .exception-table th {
            background: #DCE8F4 !important;
            color: #12294A !important;
            border: 1px solid #9FB5CC !important;
            font-size: 9px !important;
            padding: 8px 6px !important;
        }

        .exception-table td {
            border: 1px solid #CBD5E1 !important;
            color: #243B55 !important;
            font-size: 9px !important;
            padding: 7px 6px !important;
        }

        .exception-table tbody tr:nth-child(even) {
            background: #F3F7FB !important;
        }

        .exception-empty {
            border: 1px solid #CBD8E7 !important;
            padding: 22px !important;
        }

        .print-footer {
            display: block !important;
            border-top: 1px solid #CBD8E7;
            padding-top: 8px;
            margin-top: 18px;
            color: #64748B;
            font-size: 9px;
            text-align: center;
        }

        .exception-table tr {
            page-break-inside: avoid;
        }
    }
</style>

<div class="exception-page">
    <div class="exception-hero d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-exclamation-triangle me-2"></i>Stock Exceptions</h2>
            <p>Identify low stock, unavailable inventory and stock tracking exceptions.</p>
        </div>

        <button type="button" class="exception-btn no-print" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Print Report
        </button>
    </div>

    <form method="GET" action="{{ route('reports.inventory.stock-exceptions') }}"
          class="exception-filter no-print">
        <input type="hidden" name="view" value="{{ $activeTab }}">

        <div class="row align-items-end g-3">
            <div class="col-md-5">
                <label for="branch_id">Select Branch</label>
                <select name="branch_id" id="branch_id"
                    onchange="this.form.submit()"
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
                    <input type="hidden" name="branch_id" value="{{ $selectedBranchId }}">
                @endif
            </div>

            <div class="col-md-4">
                <div class="small text-muted">
                    Report scope:
                    <strong class="text-dark">{{ $branchLabel }}</strong>
                </div>
            </div>

            <div class="col-md-3 text-md-end">
                <a href="{{ route('reports.inventory.stock-exceptions', ['view' => $activeTab]) }}"
                   class="btn btn-outline-secondary btn-sm">
                    Reset Filter
                </a>
            </div>
        </div>
    </form>

    <div class="exception-stats no-print">
        <div class="exception-stat">
            <span><i class="bi bi-exclamation-circle me-1"></i>Low Stock Items</span>
            <strong>{{ number_format($totals->low_stock_count ?? 0) }}</strong>
        </div>

        <div class="exception-stat">
            <span><i class="bi bi-box2 me-1"></i>Out of Stock Items</span>
            <strong>{{ number_format($totals->out_of_stock_count ?? 0) }}</strong>
        </div>

        <div class="exception-stat">
            <span><i class="bi bi-tools me-1"></i>Damaged Stock Records</span>
            <strong>Not tracked</strong>
        </div>
    </div>

    <div class="exception-print-area">
        <div class="print-masthead">
            <h1>ZAPCODEX</h1>
            <h2>{{ $reportTitle }}</h2>
            <p>Inventory Management System</p>
        </div>

        <div class="print-info">
            <div>
                <strong>Report Name</strong>
                {{ $reportTitle }}
            </div>
            <div>
                <strong>Branch</strong>
                {{ $branchLabel }}
            </div>
            <div>
                <strong>Generated On</strong>
                {{ $generatedAt }}
            </div>
        </div>

        <div class="print-summary">
            <div>
                Low Stock Items
                <strong>{{ number_format($totals->low_stock_count ?? 0) }}</strong>
            </div>
            <div>
                Out of Stock Items
                <strong>{{ number_format($totals->out_of_stock_count ?? 0) }}</strong>
            </div>
            <div>
                Damaged Stock
                <strong>Not tracked</strong>
            </div>
        </div>

        <div class="exception-panel">
            <div class="exception-tabs no-print">
                <a class="exception-tab {{ $activeTab === 'low' ? 'active' : '' }}"
                   href="{{ route('reports.inventory.stock-exceptions', ['branch_id' => $selectedBranchId, 'view' => 'low']) }}">
                    <i class="bi bi-exclamation-circle me-1"></i>Low Stock
                    ({{ $totals->low_stock_count ?? 0 }})
                </a>

                <a class="exception-tab {{ $activeTab === 'out' ? 'active' : '' }}"
                   href="{{ route('reports.inventory.stock-exceptions', ['branch_id' => $selectedBranchId, 'view' => 'out']) }}">
                    <i class="bi bi-box2 me-1"></i>Out of Stock
                    ({{ $totals->out_of_stock_count ?? 0 }})
                </a>

                <a class="exception-tab {{ $activeTab === 'damaged' ? 'active' : '' }}"
                   href="{{ route('reports.inventory.stock-exceptions', ['branch_id' => $selectedBranchId, 'view' => 'damaged']) }}">
                    <i class="bi bi-tools me-1"></i>Damaged Stock
                </a>
            </div>

            @if($activeTab === 'damaged')
                <div class="exception-empty">
                    <i class="bi bi-info-circle fs-2 d-block mb-3"></i>
                    <strong>Damaged Stock Tracking Is Not Configured</strong>
                    This system does not currently maintain a separate damaged-stock record.
                    No damaged-stock quantities are shown to avoid displaying inaccurate information.
                </div>
            @elseif($exceptionItems->isEmpty())
                <div class="exception-empty">
                    <i class="bi bi-check-circle fs-2 d-block mb-3"></i>
                    <strong>No {{ strtolower($tabLabels[$activeTab]) }} Items Found</strong>
                    There are no matching inventory records for the selected branch.
                </div>
            @else
                <div class="exception-table-wrap">
                    <table class="exception-table">
                        <thead>
                            <tr>
                                <th style="width:45px;">#</th>
                                <th>Branch</th>
                                <th>Product</th>
                                <th>Product Code</th>
                                <th>SKU</th>
                                <th>Size</th>
                                <th>Colour</th>
                                <th class="number">Physical Qty</th>
                                <th class="number">Reserved Qty</th>
                                <th class="number">Available Qty</th>
                                <th class="number">Minimum Qty</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($exceptionItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->branch_name }}</td>
                                    <td><strong>{{ $item->product_name }}</strong></td>
                                    <td>{{ $item->product_code ?: '—' }}</td>
                                    <td>{{ $item->sku ?: '—' }}</td>
                                    <td>{{ $item->size_name ?: '—' }}</td>
                                    <td>{{ $item->colour_name ?: '—' }}</td>
                                    <td class="number">{{ number_format((float) $item->quantity, 3) }}</td>
                                    <td class="number">{{ number_format((float) $item->reserved_quantity, 3) }}</td>
                                    <td class="number">
                                        <strong>{{ number_format((float) $item->available_quantity, 3) }}</strong>
                                    </td>
                                    <td class="number">{{ number_format((float) $item->minimum_stock, 3) }}</td>
                                    <td>
                                        @if($activeTab === 'out')
                                            <span class="exception-status out">Out of Stock</span>
                                        @else
                                            <span class="exception-status">Low Stock</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="print-footer">
            ZAPCODEX Inventory Management System · {{ $reportTitle }} · Generated {{ $generatedAt }}
        </div>
    </div>
</div>
@endsection
