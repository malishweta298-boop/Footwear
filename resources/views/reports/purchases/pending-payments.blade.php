
@extends('layouts.admin')

@section('title', 'Pending Supplier Payments')

@section('content')
@php
    $company = auth()->user()->company ?? null;
    $currency = $company->currency_symbol ?? '₹';
    $companyName = $company->name ?? 'ZAPCODEX FOOTWEAR';

    $periodFrom = request('from_date', $fromDate ?? null);
    $periodTo = request('to_date', $toDate ?? null);

    $periodFromLabel = $periodFrom
        ? \Illuminate\Support\Carbon::parse($periodFrom)->format('d M Y')
        : 'Beginning';

    $periodToLabel = $periodTo
        ? \Illuminate\Support\Carbon::parse($periodTo)->format('d M Y')
        : 'Till Date';

    $selectedSupplier = request('supplier_id', $selectedSupplierId ?? '');
    $selectedBranch = request('branch_id', $selectedBranchId ?? '');

    $supplierName = $selectedSupplier
        ? ($suppliers->firstWhere('id', $selectedSupplier)?->supplier_name ?? 'All Suppliers')
        : 'All Suppliers';

    $branchName = $selectedBranch
        ? ($branches->firstWhere('id', $selectedBranch)?->branch_name ?? 'All Branches')
        : 'All Branches';

    $pendingCount = (int) ($summary->pending_count ?? 0);
    $purchaseTotal = (float) ($summary->purchase_total ?? 0);
    $paidTotal = (float) ($summary->paid_amount ?? 0);
    $pendingTotal = (float) ($summary->pending_amount ?? 0);
    $overdueTotal = (float) ($overdueAmount ?? 0);
    $notDueTotal = max($pendingTotal - $overdueTotal, 0);

    $today = now()->startOfDay();

    $rows = $pendingPayments->getCollection()->map(function ($purchase) use ($today) {
        $dueDate = $purchase->due_date
            ? \Illuminate\Support\Carbon::parse($purchase->due_date)->startOfDay()
            : null;

        $purchase->_bucket = !$dueDate
            ? 'unset'
            : ($dueDate->lt($today) ? 'overdue' : 'pending');

        $purchase->_daysLate = $purchase->_bucket === 'overdue'
            ? (int) $dueDate->diffInDays($today)
            : null;

        return $purchase;
    });

    $pagePurchaseTotal = (float) $rows->sum('grand_total');
    $pagePaidTotal = (float) $rows->sum('paid_amount');
    $pagePendingTotal = (float) $rows->sum('balance_amount');

    $reportNo = 'PSP-' . now()->format('Ymd-His');
    $startSr = $pendingPayments->firstItem() ?? 1;
@endphp

<div class="pending-report">

    {{-- PAGE HEADING --}}
    <div class="report-header">
        <div class="heading-content">
            <div class="report-eyebrow">
                <span class="eyebrow-dot"></span>
                PURCHASE MANAGEMENT / FINANCIAL REPORTS
            </div>

            <h2>Pending Supplier Payments</h2>

            <p>
                Monitor outstanding purchase balances, payment dues and supplier obligations.
            </p>
        </div>

        <button type="button" class="print-button" onclick="window.print()">
            <i class="fas fa-print"></i>
            Print Report
        </button>
    </div>

    {{-- FILTER PANEL --}}
    <section class="report-panel filter-panel">
        <div class="panel-heading">
            <div>
                <span class="panel-kicker">REPORT CONTROLS</span>
                <h3>Filter Report</h3>
            </div>
            <span class="panel-icon">
                <i class="fas fa-sliders-h"></i>
            </span>
        </div>

        <form method="GET"
              action="{{ route('reports.purchases.pending-payments') }}">

            <div class="filter-grid">

                <div class="filter-field">
                    <label for="from_date">From Date</label>
                    <input
                        type="date"
                        id="from_date"
                        name="from_date"
                        value="{{ request('from_date', $fromDate ?? '') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="to_date">To Date</label>
                    <input
                        type="date"
                        id="to_date"
                        name="to_date"
                        value="{{ request('to_date', $toDate ?? '') }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="supplier_id">Supplier</label>
                    <select id="supplier_id" name="supplier_id">
                        <option value="">All Suppliers</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ (string)request('supplier_id', $selectedSupplierId ?? '') === (string)$supplier->id ? 'selected' : '' }}>
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="branch_id">Branch</label>
                    <select id="branch_id" name="branch_id">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ (string)request('branch_id', $selectedBranchId ?? '') === (string)$branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="apply-button">
                        <i class="fas fa-filter"></i>
                        Apply Filters
                    </button>

                    <a href="{{ route('reports.purchases.pending-payments') }}"
                       class="reset-button">
                        <i class="fas fa-undo"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    {{-- REPORT OVERVIEW: TABLE FORMAT, NOT CARDS --}}
    <section class="report-panel overview-panel">
        <div class="panel-heading">
            <div>
                <span class="panel-kicker">FINANCIAL OVERVIEW</span>
                <h3>Outstanding Payment Summary</h3>
            </div>
            <span class="record-label">
                {{ number_format($pendingCount) }} Pending Records
            </span>
        </div>

        <div class="overview-table-wrap">
            <table class="overview-table">
                <thead>
                    <tr>
                        <th>Pending Purchases</th>
                        <th>Total Purchase Amount</th>
                        <th>Amount Paid</th>
                        <th>Outstanding Amount</th>
                        <th>Overdue Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ number_format($pendingCount) }}</td>
                        <td>{{ $currency }}{{ number_format($purchaseTotal, 2) }}</td>
                        <td class="paid-amount">
                            {{ $currency }}{{ number_format($paidTotal, 2) }}
                        </td>
                        <td class="outstanding-amount">
                            {{ $currency }}{{ number_format($pendingTotal, 2) }}
                        </td>
                        <td class="overdue-amount">
                            {{ $currency }}{{ number_format($overdueTotal, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- PURCHASE DETAILS --}}
    <section class="report-panel details-panel">

        <div class="panel-heading details-heading">
            <div>
                <span class="panel-kicker">TRANSACTION REGISTER</span>
                <h3>Outstanding Purchase Details</h3>
                <p>Purchase records arranged by payment due date.</p>
            </div>

            <span class="record-label">
                {{ number_format($pendingPayments->total()) }} Records
            </span>
        </div>

        <div class="table-scroll">
            <table class="pending-table">
                <thead>
                    <tr>
                        <th class="center">Sr.</th>
                        <th>Purchase No.</th>
                        <th>Purchase Date</th>
                        <th>Supplier</th>
                        <th>Branch</th>
                        <th>Due Date</th>
                        <th class="right">Purchase Total</th>
                        <th class="right">Paid Amount</th>
                        <th class="right">Pending Amount</th>
                        <th class="center">Payment Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rows as $index => $purchase)
                        <tr>
                            <td class="center">
                                {{ $startSr + $index }}
                            </td>

                            <td class="purchase-number">
                                {{ $purchase->purchase_number ?? '—' }}
                            </td>

                            <td>
                                {{ $purchase->purchase_date
                                    ? \Illuminate\Support\Carbon::parse($purchase->purchase_date)->format('d-m-Y')
                                    : '—' }}
                            </td>

                            <td class="supplier-name">
                                {{ $purchase->supplier->supplier_name ?? '—' }}
                            </td>

                            <td>
                                {{ $purchase->branch->branch_name ?? '—' }}
                            </td>

                            <td>
                                {{ $purchase->due_date
                                    ? \Illuminate\Support\Carbon::parse($purchase->due_date)->format('d-m-Y')
                                    : 'Not Set' }}
                            </td>

                            <td class="right amount-cell">
                                {{ $currency }}{{ number_format((float)$purchase->grand_total, 2) }}
                            </td>

                            <td class="right amount-cell paid-amount">
                                {{ $currency }}{{ number_format((float)$purchase->paid_amount, 2) }}
                            </td>

                            <td class="right amount-cell outstanding-amount">
                                {{ $currency }}{{ number_format((float)$purchase->balance_amount, 2) }}
                            </td>

                            <td class="center">
                                @if($purchase->_bucket === 'overdue')
                                    <span class="status-badge overdue-badge">
                                        Overdue
                                    </span>
                                @elseif($purchase->_bucket === 'pending')
                                    <span class="status-badge pending-badge">
                                        Pending
                                    </span>
                                @else
                                    <span class="status-badge unset-badge">
                                        Not Set
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                <i class="fas fa-file-circle-check"></i>
                                <strong>No pending supplier payments found</strong>
                                <span>Try adjusting the selected filters or date range.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($rows->count())
                    <tfoot>
                        <tr>
                            <td colspan="6" class="right">CURRENT PAGE TOTAL</td>
                            <td class="right">
                                {{ $currency }}{{ number_format($pagePurchaseTotal, 2) }}
                            </td>
                            <td class="right">
                                {{ $currency }}{{ number_format($pagePaidTotal, 2) }}
                            </td>
                            <td class="right">
                                {{ $currency }}{{ number_format($pagePendingTotal, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @if($pendingPayments->hasPages())
            <div class="pagination-area">
                {{ $pendingPayments->links() }}
            </div>
        @endif

        <div class="table-footer-note">
            <span>
                <i class="fas fa-info-circle"></i>
                Outstanding balances are based on the purchase records matching the selected filters.
            </span>
            <span>
                Showing {{ $pendingPayments->firstItem() ?? 0 }}–{{ $pendingPayments->lastItem() ?? 0 }}
                of {{ $pendingPayments->total() }} records
            </span>
        </div>

    </section>
</div>

{{-- ==========================================================
     PROFESSIONAL PRINT DOCUMENT
     No dashboard cards or static summary cards in print.
========================================================== --}}

<div class="pending-print">

    {{-- COMPANY LETTERHEAD --}}
    <table class="print-letterhead">
        <tr>
            <td class="company-cell">
                <div class="print-brand">
                    @if(!empty($company?->logo))
                        <img
                            src="{{ asset('storage/' . $company->logo) }}"
                            alt="{{ $companyName }}"
                            class="print-logo"
                        >
                    @endif

                    <div>
                        <div class="print-company-name">{{ $companyName }}</div>
                        <div class="print-company-subtitle">
                            FOOTWEAR MANAGEMENT SYSTEM
                        </div>
                    </div>
                </div>
            </td>

            <td class="company-meta-cell">
                <table class="print-meta">
                    <tr>
                        <td>Report Number</td>
                        <td>{{ $reportNo }}</td>
                    </tr>
                    <tr>
                        <td>Generated On</td>
                        <td>{{ now()->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <td>Generated By</td>
                        <td>{{ auth()->user()?->name ?? 'System' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="print-divider"></div>

    {{-- REPORT TITLE --}}
    <div class="print-title">
        <h1>Pending Supplier Payments</h1>
        <p>Statement of Outstanding Supplier Balances</p>
    </div>

    {{-- REPORT FILTER INFORMATION --}}
    <table class="print-filter-grid">
        <tr>
            <td class="filter-label">Period From</td>
            <td>{{ $periodFromLabel }}</td>

            <td class="filter-label">Period To</td>
            <td>{{ $periodToLabel }}</td>
        </tr>
        <tr>
            <td class="filter-label">Supplier</td>
            <td>{{ $supplierName }}</td>

            <td class="filter-label">Branch</td>
            <td>{{ $branchName }}</td>
        </tr>
    </table>

    {{-- FINANCIAL SUMMARY AS A FORMAL TABLE --}}
    <div class="print-section">
        <div class="print-section-title">
            Financial Summary
        </div>

        <table class="print-summary-table">
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th class="print-right">Amount / Count</th>
                    <th>Particulars</th>
                    <th class="print-right">Amount / Count</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Pending Purchases</td>
                    <td class="print-right">{{ number_format($pendingCount) }}</td>
                    <td>Total Purchase Amount</td>
                    <td class="print-right">
                        {{ $currency }}{{ number_format($purchaseTotal, 2) }}
                    </td>
                </tr>
                <tr>
                    <td>Amount Paid</td>
                    <td class="print-right">
                        {{ $currency }}{{ number_format($paidTotal, 2) }}
                    </td>
                    <td>Outstanding Amount</td>
                    <td class="print-right">
                        {{ $currency }}{{ number_format($pendingTotal, 2) }}
                    </td>
                </tr>
                <tr>
                    <td>Overdue Amount</td>
                    <td class="print-right print-danger">
                        {{ $currency }}{{ number_format($overdueTotal, 2) }}
                    </td>
                    <td>Not Yet Due</td>
                    <td class="print-right">
                        {{ $currency }}{{ number_format($notDueTotal, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- DETAILED REGISTER --}}
    <div class="print-section">
        <div class="print-section-title">
            Outstanding Purchase Register
        </div>

        <table class="print-detail-table">
            <thead>
                <tr>
                    <th class="print-center">Sr.</th>
                    <th>Purchase No.</th>
                    <th>Purchase Date</th>
                    <th>Supplier</th>
                    <th>Branch</th>
                    <th>Due Date</th>
                    <th class="print-right">Purchase Total</th>
                    <th class="print-right">Paid</th>
                    <th class="print-right">Pending</th>
                    <th class="print-center">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rows as $index => $purchase)
                    <tr>
                        <td class="print-center">{{ $startSr + $index }}</td>

                        <td class="print-bold">
                            {{ $purchase->purchase_number ?? '—' }}
                        </td>

                        <td>
                            {{ $purchase->purchase_date
                                ? \Illuminate\Support\Carbon::parse($purchase->purchase_date)->format('d-m-Y')
                                : '—' }}
                        </td>

                        <td>{{ $purchase->supplier->supplier_name ?? '—' }}</td>

                        <td>{{ $purchase->branch->branch_name ?? '—' }}</td>

                        <td>
                            {{ $purchase->due_date
                                ? \Illuminate\Support\Carbon::parse($purchase->due_date)->format('d-m-Y')
                                : 'Not Set' }}
                        </td>

                        <td class="print-right">
                            {{ number_format((float)$purchase->grand_total, 2) }}
                        </td>

                        <td class="print-right">
                            {{ number_format((float)$purchase->paid_amount, 2) }}
                        </td>

                        <td class="print-right print-bold">
                            {{ number_format((float)$purchase->balance_amount, 2) }}
                        </td>

                        <td class="print-center">
                            @if($purchase->_bucket === 'overdue')
                                <span class="print-status print-status-overdue">Overdue</span>
                            @elseif($purchase->_bucket === 'pending')
                                <span class="print-status print-status-pending">Pending</span>
                            @else
                                <span class="print-status print-status-unset">Not Set</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="print-empty">
                            No pending supplier payments found for the selected filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if($rows->count())
                <tfoot>
                    <tr>
                        <td colspan="6" class="print-right">CURRENT PAGE TOTAL</td>
                        <td class="print-right">{{ number_format($pagePurchaseTotal, 2) }}</td>
                        <td class="print-right">{{ number_format($pagePaidTotal, 2) }}</td>
                        <td class="print-right">{{ number_format($pagePendingTotal, 2) }}</td>
                        <td></td>
                    </tr>
                    <tr class="print-grand-total">
                        <td colspan="6" class="print-right">
                            REPORT GRAND TOTAL
                        </td>
                        <td class="print-right">{{ number_format($purchaseTotal, 2) }}</td>
                        <td class="print-right">{{ number_format($paidTotal, 2) }}</td>
                        <td class="print-right">{{ number_format($pendingTotal, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    {{-- SIGNATURES --}}
    <table class="print-signatures">
        <tr>
            <td><div class="signature-line">Prepared By</div></td>
            <td><div class="signature-line">Checked By</div></td>
            <td><div class="signature-line">Authorized Signature</div></td>
        </tr>
    </table>

    <div class="print-footer">
        {{ $companyName }} &nbsp; | &nbsp;
        Pending Supplier Payments &nbsp; | &nbsp;
        Computer-generated financial report
    </div>
</div>

<style>
/* =========================================================
   PASTEL BABY PINK + SKY BLUE THEME
========================================================= */

.pending-report {
    --pink: #fff0f5;
    --pink-soft: #fff7fa;
    --pink-border: #f1d7e2;
    --pink-accent: #d58ba8;

    --sky: #edf7ff;
    --sky-soft: #f7fbff;
    --sky-border: #d8eafa;
    --sky-accent: #78add2;

    --ink: #42536b;
    --muted: #8997a9;
    --line: #e9eef4;
    --white: #ffffff;

    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
}

.pending-report *,
.pending-print * {
    box-sizing: border-box;
}

/* PAGE HEADER */

.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 23px;
}

.report-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #a47d94;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
}

.eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--pink-accent);
}

.heading-content h2 {
    margin: 9px 0 5px;
    color: #52647c;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.heading-content p {
    margin: 0;
    color: var(--muted);
    font-size: 12px;
}

.print-button {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 17px;
    border: 1px solid #d5e8f7;
    border-radius: 9px;
    background: var(--sky);
    color: #608db3;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.print-button:hover {
    background: #e1f1fd;
    border-color: #b9d9ef;
}

/* PANELS */

.report-panel {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 13px;
    margin-bottom: 18px;
    padding: 19px;
    box-shadow: 0 3px 13px rgba(83, 108, 137, .035);
}

.panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 17px;
}

.panel-kicker {
    display: block;
    margin-bottom: 5px;
    color: #b1859b;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.2px;
}

.panel-heading h3 {
    margin: 0;
    color: #52647c;
    font-size: 16px;
    font-weight: 800;
}

.panel-heading p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 11px;
}

.panel-icon {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: var(--pink-soft);
    color: #c78ba5;
}

/* FILTER GRID */

.filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
    gap: 13px;
    align-items: end;
}

.filter-field label {
    display: block;
    margin-bottom: 7px;
    color: #687990;
    font-size: 11px;
    font-weight: 800;
}

.filter-field input,
.filter-field select {
    width: 100%;
    height: 40px;
    padding: 0 10px;
    border: 1px solid #e2eaf1;
    border-radius: 8px;
    outline: none;
    background: #fcfdff;
    color: #53647a;
    font-family: inherit;
    font-size: 11px;
    transition: .2s ease;
}

.filter-field input:focus,
.filter-field select:focus {
    border-color: #a8cce7;
    box-shadow: 0 0 0 3px rgba(133, 186, 222, .12);
}

.filter-actions {
    display: flex;
    gap: 7px;
}

.apply-button,
.reset-button {
    display: inline-flex;
    height: 40px;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 13px;
    border-radius: 8px;
    border: 1px solid transparent;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
}

.apply-button {
    background: #e9f5ff;
    border-color: #d4e9f8;
    color: #608eb5;
}

.apply-button:hover {
    background: #dff0fd;
}

.reset-button {
    background: var(--pink-soft);
    border-color: var(--pink-border);
    color: #b47d96;
}

.reset-button:hover {
    background: var(--pink);
}

/* RECORD LABEL */

.record-label {
    display: inline-flex;
    align-items: center;
    padding: 7px 11px;
    border: 1px solid var(--sky-border);
    border-radius: 6px;
    background: var(--sky-soft);
    color: #6a96ba;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* OVERVIEW TABLE */

.overview-table-wrap,
.table-scroll {
    width: 100%;
    overflow-x: auto;
}

.overview-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.overview-table th {
    padding: 11px 13px;
    border: 1px solid #e6edf4;
    background: #f5faff;
    color: #71869e;
    text-align: left;
    font-size: 10px;
    font-weight: 800;
}

.overview-table td {
    padding: 14px 13px;
    border: 1px solid #e6edf4;
    color: #52647c;
    font-size: 14px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.paid-amount {
    color: #76a997 !important;
}

.outstanding-amount {
    color: #bd829b !important;
}

.overdue-amount {
    color: #c77d83 !important;
}

/* MAIN TABLE */

.pending-table {
    width: 100%;
    min-width: 1100px;
    border-collapse: separate;
    border-spacing: 0;
}

.pending-table thead th {
    padding: 13px 10px;
    border-top: 1px solid #e5edf5;
    border-bottom: 1px solid #dce9f4;
    background: #edf7ff;
    color: #6885a2;
    text-align: left;
    white-space: nowrap;
    font-size: 10px;
    font-weight: 800;
}

.pending-table thead th:first-child {
    border-left: 1px solid #e5edf5;
    border-radius: 7px 0 0 0;
}

.pending-table thead th:last-child {
    border-right: 1px solid #e5edf5;
    border-radius: 0 7px 0 0;
}

.pending-table tbody td {
    padding: 13px 10px;
    border-bottom: 1px solid #edf0f5;
    color: #64748a;
    font-size: 11px;
    white-space: nowrap;
}

.pending-table tbody tr:nth-child(even) {
    background: #fffafd;
}

.pending-table tbody tr:hover {
    background: #f5faff;
}

.pending-table .center {
    text-align: center;
}

.pending-table .right {
    text-align: right;
}

.purchase-number {
    color: #739fc2 !important;
    font-weight: 800;
}

.supplier-name {
    color: #61748b !important;
    font-weight: 700;
}

.amount-cell {
    font-variant-numeric: tabular-nums;
}

.pending-table tfoot td {
    padding: 12px 10px;
    border-top: 2px solid #dce9f4;
    background: #f1f8ff;
    color: #607d9c;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.status-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 800;
}

.overdue-badge {
    background: #fff0f1;
    color: #c37b83;
    border: 1px solid #f1d8dc;
}

.pending-badge {
    background: #fff6e9;
    color: #b28d56;
    border: 1px solid #f2e5c9;
}

.unset-badge {
    background: #f1f4f7;
    color: #8995a5;
    border: 1px solid #e3e8ed;
}

/* EMPTY STATE */

.empty-state {
    padding: 48px 15px !important;
    text-align: center !important;
    white-space: normal !important;
}

.empty-state i {
    display: block;
    margin-bottom: 12px;
    color: #91b7d4;
    font-size: 25px;
}

.empty-state strong,
.empty-state span {
    display: block;
}

.empty-state strong {
    margin-bottom: 5px;
    color: #63758b;
    font-size: 13px;
}

.empty-state span {
    color: #9aa6b5;
    font-size: 11px;
}

/* PAGINATION + FOOTER */

.pagination-area {
    padding-top: 17px;
}

.table-footer-note {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid #edf0f4;
    color: #97a2b0;
    font-size: 10px;
}

.table-footer-note i {
    color: #8bb6d7;
    margin-right: 4px;
}

/* RESPONSIVE */

@media(max-width: 1200px) {
    .filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-actions {
        grid-column: 1 / -1;
    }
}

@media(max-width: 650px) {
    .report-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-grid {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        grid-column: auto;
    }

    .table-footer-note {
        flex-direction: column;
    }

    .report-panel {
        padding: 13px;
    }
}

/* =========================================================
   PRINT DOCUMENT - HIDDEN ON SCREEN
========================================================= */

.pending-print {
    display: none;
}

/* =========================================================
   PROFESSIONAL A4 LANDSCAPE PRINT
========================================================= */

@page {
    size: A4 landscape;
    margin: 10mm 9mm 13mm;
}

@media print {

    html,
    body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        background: #fff !important;
        overflow: visible !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    .pending-report {
        display: none !important;
    }

    body * {
        visibility: hidden !important;
    }

    .pending-print,
    .pending-print * {
        visibility: visible !important;
    }

    .pending-print {
        display: block !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        color: #45546a !important;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 9px !important;
        line-height: 1.35;
    }

    .pending-print table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    /* LETTERHEAD */

    .print-letterhead > tbody > tr > td {
        padding: 0 !important;
        border: 0 !important;
        vertical-align: middle;
    }

    .company-cell {
        width: 58%;
    }

    .company-meta-cell {
        width: 42%;
    }

    .print-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .print-logo {
        width: 55px;
        height: 45px;
        object-fit: contain;
    }

    .print-company-name {
        color: #b47d98 !important;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .print-company-subtitle {
        margin-top: 4px;
        color: #7a9bb6 !important;
        font-size: 8px;
        letter-spacing: 2px;
    }

    .print-meta {
        width: 100% !important;
        margin-left: auto;
    }

    .print-meta td {
        padding: 4px 7px !important;
        border: 1px solid #e5dce5 !important;
        font-size: 8px;
    }

    .print-meta td:first-child {
        width: 40%;
        background: #fff1f6 !important;
        color: #a77d95 !important;
        font-weight: bold;
    }

    .print-meta td:last-child {
        color: #52647c !important;
        font-weight: bold;
    }

    .print-divider {
        height: 3px;
        margin: 10px 0 12px;
        border-top: 2px solid #b9d9ee;
        border-bottom: 1px solid #f0dce6;
    }

    /* TITLE */

    .print-title {
        margin-bottom: 12px;
        text-align: center;
    }

    .print-title h1 {
        margin: 0;
        color: #9e7890 !important;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .print-title p {
        margin: 5px 0 0;
        color: #7e9ab4 !important;
        font-size: 9px;
        font-style: italic;
    }

    /* FILTER INFORMATION GRID */

    .print-filter-grid {
        margin-bottom: 12px;
    }

    .print-filter-grid td {
        padding: 6px 9px !important;
        border: 1px solid #e3eaf0 !important;
        font-size: 8.5px;
    }

    .print-filter-grid .filter-label {
        width: 14%;
        background: #edf7ff !important;
        color: #7294b2 !important;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 7.5px;
    }

    /* SECTION TITLES */

    .print-section {
        margin-bottom: 13px;
    }

    .print-section-title {
        margin-bottom: 6px;
        padding: 6px 9px;
        border-left: 4px solid #d69bb2;
        background: #fff1f6 !important;
        color: #9f7790 !important;
        font-size: 9px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* SUMMARY TABLE */

    .print-summary-table th {
        padding: 7px 8px !important;
        border: 1px solid #cfe2f1 !important;
        background: #eaf5fd !important;
        color: #6789a8 !important;
        text-align: left;
        font-size: 7.5px;
        text-transform: uppercase;
    }

    .print-summary-table td {
        padding: 7px 8px !important;
        border: 1px solid #e5eaf0 !important;
        color: #596b80 !important;
        font-size: 8.5px;
    }

    .print-summary-table td:nth-child(odd) {
        background: #fff8fb !important;
        font-weight: bold;
    }

    .print-right {
        text-align: right !important;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .print-danger {
        color: #bd747e !important;
        font-weight: bold;
    }

    /* DETAIL TABLE */

    .print-detail-table {
        table-layout: auto;
    }

    .print-detail-table thead {
        display: table-header-group;
    }

    .print-detail-table th {
        padding: 7px 5px !important;
        border: 1px solid #c9deed !important;
        background: #eaf5fd !important;
        color: #6385a3 !important;
        text-align: left;
        font-size: 7px !important;
        font-weight: bold;
        text-transform: uppercase;
        vertical-align: middle;
    }

    .print-detail-table td {
        padding: 6px 5px !important;
        border: 1px solid #e4eaf0 !important;
        color: #53647a !important;
        font-size: 7.5px !important;
        vertical-align: middle;
    }

    .print-detail-table tbody tr:nth-child(even) td {
        background: #f8fbfe !important;
    }

    .print-center {
        text-align: center !important;
    }

    .print-bold {
        font-weight: bold !important;
        color: #a47c95 !important;
    }

    .print-status {
        display: inline-block;
        padding: 2px 5px;
        border-radius: 3px;
        font-size: 6.5px;
        font-weight: bold;
        white-space: nowrap;
    }

    .print-status-overdue {
        background: #fff0f1 !important;
        color: #bd747e !important;
        border: 1px solid #efd3d8;
    }

    .print-status-pending {
        background: #fff6e9 !important;
        color: #a88753 !important;
        border: 1px solid #efdfc3;
    }

    .print-status-unset {
        background: #f0f3f6 !important;
        color: #7d8998 !important;
        border: 1px solid #dce2e8;
    }

    .print-empty {
        padding: 20px !important;
        text-align: center;
        font-style: italic;
    }

    .print-detail-table tfoot td {
        padding: 7px 5px !important;
        border: 1px solid #cbddec !important;
        background: #edf7ff !important;
        color: #6886a2 !important;
        font-weight: bold;
        font-size: 7.5px !important;
    }

    .print-detail-table tfoot .print-grand-total td {
        background: #fff0f5 !important;
        border-color: #e8d2dd !important;
        color: #9f7890 !important;
        font-weight: bold;
    }

    /* SIGNATURE AREA */

    .print-signatures {
        margin-top: 28px;
    }

    .print-signatures td {
        width: 33.33%;
        padding: 0 25px !important;
        border: 0 !important;
        text-align: center;
        vertical-align: bottom;
    }

    .signature-line {
        margin-top: 27px;
        padding-top: 6px;
        border-top: 1px solid #aab8c6;
        color: #718196 !important;
        font-size: 8px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* DOCUMENT FOOTER */

    .print-footer {
        margin-top: 13px;
        padding-top: 7px;
        border-top: 1px solid #e4eaf0;
        color: #8997a7 !important;
        text-align: center;
        font-size: 7px;
    }

    .pending-print tr,
    .pending-print .print-letterhead,
    .pending-print .print-filter-grid,
    .pending-print .print-signatures {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .print-section-title {
        break-after: avoid;
        page-break-after: avoid;
    }
}
</style>
@endsection