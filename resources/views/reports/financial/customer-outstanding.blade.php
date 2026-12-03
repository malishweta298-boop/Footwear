
@extends('layouts.admin')

@section('title', 'Customer Outstanding')

@section('content')
@php
    $company = auth()->user()->company ?? null;
    $currency = $company->currency_symbol ?? '₹';
    $companyName = $company->name ?? 'ZAPCODEX FOOTWEAR';

    $money = fn ($value) => $currency . ' ' . number_format((float) $value, 2);

    $periodFrom = $fromDate
        ? \Illuminate\Support\Carbon::parse($fromDate)->format('d M Y')
        : 'Beginning';

    $periodTo = $toDate
        ? \Illuminate\Support\Carbon::parse($toDate)->format('d M Y')
        : 'Till Date';

    $branchName = $selectedBranchId
        ? ($branches->firstWhere('id', $selectedBranchId)?->branch_name ?? 'Selected Branch')
        : 'All Branches';

    $customerName = $selectedCustomerId
        ? ($customersList->firstWhere('id', $selectedCustomerId)?->customer_name ?? 'Selected Customer')
        : 'All Customers';

    $reportNo = 'COR-' . now()->format('Ymd-His');
    $today = now()->startOfDay();
@endphp

<div class="customer-outstanding-report">

    <div class="report-header">
        <div>
            <div class="report-eyebrow">
                <span class="eyebrow-dot"></span>
                CUSTOMER MANAGEMENT / FINANCIAL REPORTS
            </div>
            <h2>Customer Outstanding</h2>
            <p>Track customer balances, pending invoices and outstanding receivables.</p>
        </div>

        <button type="button" class="print-button" onclick="window.print()">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>

    <section class="report-panel filter-panel">
        <div class="panel-heading">
            <div>
                <span class="panel-kicker">REPORT CONTROLS</span>
                <h3>Filter Report</h3>
            </div>
            <span class="panel-icon"><i class="fas fa-sliders-h"></i></span>
        </div>

        <form method="GET" action="{{ route('reports.financial.customer-outstanding') }}">
            <div class="filter-grid">
                <div class="filter-field">
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ $fromDate }}">
                </div>

                <div class="filter-field">
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ $toDate }}">
                </div>

                <div class="filter-field">
                    <label>Branch</label>
                    <select name="branch_id" {{ auth()->user()->branch_id ? 'disabled' : '' }}>
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected((string) $selectedBranchId === (string) $branch->id)>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                    @if(auth()->user()->branch_id)
                        <input type="hidden" name="branch_id" value="{{ $selectedBranchId }}">
                    @endif
                </div>

                <div class="filter-field">
                    <label>Customer</label>
                    <select name="customer_id">
                        <option value="">All Customers</option>
                        @foreach($customersList as $customer)
                            <option value="{{ $customer->id }}"
                                @selected((string) $selectedCustomerId === (string) $customer->id)>
                                {{ $customer->customer_name }}
                                @if($customer->customer_code)
                                    ({{ $customer->customer_code }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Customer Type</label>
                    <select name="customer_type">
                        <option value="">All Types</option>
                        <option value="retail" @selected($customerType === 'retail')>Retail</option>
                        <option value="wholesale" @selected($customerType === 'wholesale')>Wholesale</option>
                    </select>
                </div>

                <div class="filter-field">
                    <label>Search</label>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Customer, code, phone or invoice">
                </div>
            </div>

            <div class="filter-actions">
                <button type="submit" class="apply-button">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
                <a href="{{ route('reports.financial.customer-outstanding') }}" class="reset-button">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </form>
    </section>

    <section class="summary-grid">
        <div class="summary-card">
            <span class="summary-icon pink"><i class="fas fa-users"></i></span>
            <div>
                <small>Customers</small>
                <strong>{{ number_format($summary->customer_count ?? 0) }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <span class="summary-icon blue"><i class="fas fa-file-invoice"></i></span>
            <div>
                <small>Completed Invoices</small>
                <strong>{{ number_format($summary->invoice_count ?? 0) }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <span class="summary-icon purple"><i class="fas fa-wallet"></i></span>
            <div>
                <small>Opening Balance</small>
                <strong>{{ $money($summary->opening_balance ?? 0) }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <span class="summary-icon green"><i class="fas fa-hand-holding-dollar"></i></span>
            <div>
                <small>Sales Outstanding</small>
                <strong>{{ $money($summary->sales_outstanding ?? 0) }}</strong>
            </div>
        </div>

        <div class="summary-card total-card">
            <span class="summary-icon orange"><i class="fas fa-chart-line"></i></span>
            <div>
                <small>Total Outstanding</small>
                <strong>{{ $money($summary->total_outstanding ?? 0) }}</strong>
            </div>
        </div>
    </section>

    <section class="report-panel">
        <div class="section-heading">
            <div>
                <span class="panel-kicker">CUSTOMER ACCOUNT SUMMARY</span>
                <h3>Customer-wise Outstanding</h3>
                <p>Opening balances and completed sales within the selected period.</p>
            </div>
            <span class="record-count">{{ $customers->total() }} Customers</span>
        </div>

        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th class="text-end">Invoices</th>
                        <th class="text-end">Sales</th>
                        <th class="text-end">Received</th>
                        <th class="text-end">Opening Balance</th>
                        <th class="text-end">Outstanding</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $index => $customer)
                        @php
                            $customerOutstanding =
                                (float) $customer->opening_balance +
                                (float) $customer->sales_outstanding;
                        @endphp
                        <tr>
                            <td>{{ $customers->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $customer->customer_name }}</strong>
                                <small>{{ $customer->customer_code ?: 'No customer code' }}</small>
                            </td>
                            <td>{{ $customer->phone ?: '—' }}</td>
                            <td class="text-end">{{ number_format($customer->invoice_count) }}</td>
                            <td class="text-end">{{ $money($customer->total_sales) }}</td>
                            <td class="text-end">{{ $money($customer->total_received) }}</td>
                            <td class="text-end">{{ $money($customer->opening_balance) }}</td>
                            <td class="text-end amount-pending">{{ $money($customerOutstanding) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-cell">
                                <i class="fas fa-folder-open"></i>
                                <strong>No customer records found</strong>
                                <span>Try changing the selected filters.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($customers->count())
                    <tfoot>
                        <tr>
                            <th colspan="4">Page Total</th>
                            <th class="text-end">{{ $money($customers->getCollection()->sum('total_sales')) }}</th>
                            <th class="text-end">{{ $money($customers->getCollection()->sum('total_received')) }}</th>
                            <th class="text-end">{{ $money($customers->getCollection()->sum('opening_balance')) }}</th>
                            <th class="text-end">
                                {{ $money($customers->getCollection()->sum(fn ($c) => (float) $c->opening_balance + (float) $c->sales_outstanding)) }}
                            </th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="pagination-wrap">{{ $customers->links() }}</div>
    </section>

    <section class="report-panel invoice-panel">
        <div class="section-heading">
            <div>
                <span class="panel-kicker">PENDING RECEIVABLES</span>
                <h3>Invoice-wise Pending Details</h3>
                <p>Only completed invoices with a remaining balance are listed here.</p>
            </div>
            <span class="record-count">{{ number_format($invoiceSummary->pending_invoice_count ?? 0) }} Pending Invoices</span>
        </div>

        <div class="invoice-summary">
            <div>
                <small>Invoice Value</small>
                <strong>{{ $money($invoiceSummary->pending_invoice_sales ?? 0) }}</strong>
            </div>
            <div>
                <small>Received Against These Invoices</small>
                <strong>{{ $money($invoiceSummary->pending_invoice_received ?? 0) }}</strong>
            </div>
            <div>
                <small>Pending Invoice Balance</small>
                <strong class="amount-pending">{{ $money($invoiceSummary->invoice_outstanding ?? 0) }}</strong>
            </div>
        </div>

        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice No.</th>
                        <th>Sale Date</th>
                        <th>Due Date</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th class="text-end">Invoice Total</th>
                        <th class="text-end">Received</th>
                        <th class="text-end">Pending</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingInvoices as $index => $invoice)
                        @php
                            $dueDate = $invoice->due_date
                                ? \Illuminate\Support\Carbon::parse($invoice->due_date)->startOfDay()
                                : null;

                            $isOverdue = $dueDate && $dueDate->lt($today);
                        @endphp
                        <tr>
                            <td>{{ $pendingInvoices->firstItem() + $index }}</td>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ \Illuminate\Support\Carbon::parse($invoice->sale_date)->format('d M Y') }}</td>
                            <td>{{ $dueDate ? $dueDate->format('d M Y') : 'Not set' }}</td>
                            <td>
                                <strong>{{ $invoice->customer_name }}</strong>
                                <small>{{ $invoice->customer_code ?: $invoice->phone }}</small>
                            </td>
                            <td>{{ $invoice->branch_name ?: '—' }}</td>
                            <td class="text-end">{{ $money($invoice->grand_total) }}</td>
                            <td class="text-end">{{ $money($invoice->paid_amount) }}</td>
                            <td class="text-end amount-pending">{{ $money($invoice->balance_amount) }}</td>
                            <td>
                                @if(!$dueDate)
                                    <span class="status-pill unset">No Due Date</span>
                                @elseif($isOverdue)
                                    <span class="status-pill overdue">Overdue</span>
                                @else
                                    <span class="status-pill pending">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-cell">
                                <i class="fas fa-circle-check"></i>
                                <strong>No pending invoices</strong>
                                <span>There are no completed invoices with an outstanding balance for these filters.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $pendingInvoices->links() }}</div>
    </section>

    <div class="report-footer">
        <span>{{ $companyName }}</span>
        <span>Report No: {{ $reportNo }}</span>
        <span>Generated: {{ now()->format('d M Y, h:i A') }}</span>
    </div>
</div>

<style>
.customer-outstanding-report {
    --ink: #35445b;
    --muted: #8492a6;
    --line: #e8edf4;
    --paper: #ffffff;
    --soft: #f7f9fd;
    --pink: #fff0f5;
    --sky: #edf7ff;
    --lavender: #f3f0ff;
    --mint: #edfaf5;
    --peach: #fff5eb;
    color: var(--ink);
    padding-bottom: 28px;
    font-family: 'DM Sans', sans-serif;
}
.customer-outstanding-report .report-header,
.customer-outstanding-report .section-heading,
.customer-outstanding-report .panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
}
.customer-outstanding-report .report-header { margin-bottom: 22px; }
.customer-outstanding-report .report-eyebrow,
.customer-outstanding-report .panel-kicker {
    color: #8b98aa;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}
.customer-outstanding-report .eyebrow-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #e9a9c3;
    margin-right: 6px;
}
.customer-outstanding-report .report-header h2 {
    margin: 7px 0 4px;
    font-size: 25px;
    font-weight: 800;
    color: #35445b;
}
.customer-outstanding-report .report-header p,
.customer-outstanding-report .section-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 12px;
}
.customer-outstanding-report .print-button,
.customer-outstanding-report .apply-button,
.customer-outstanding-report .reset-button {
    border: 0;
    border-radius: 9px;
    padding: 10px 16px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.customer-outstanding-report .print-button {
    color: #526b89;
    background: #edf5ff;
    border: 1px solid #dceafb;
}
.customer-outstanding-report .report-panel {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 5px 18px rgba(50, 70, 100, .035);
}
.customer-outstanding-report .panel-heading { margin-bottom: 18px; }
.customer-outstanding-report .panel-heading h3,
.customer-outstanding-report .section-heading h3 {
    margin: 4px 0 0;
    font-size: 16px;
    font-weight: 800;
    color: #394b63;
}
.customer-outstanding-report .panel-icon {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    background: var(--sky);
    color: #75a8d5;
}
.customer-outstanding-report .filter-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}
.customer-outstanding-report .filter-field label {
    display: block;
    margin-bottom: 6px;
    color: #718096;
    font-size: 11px;
    font-weight: 700;
}
.customer-outstanding-report .filter-field input,
.customer-outstanding-report .filter-field select {
    width: 100%;
    height: 40px;
    padding: 0 11px;
    border: 1px solid #e3eaf2;
    border-radius: 8px;
    background: #fbfcff;
    color: #526176;
    font-size: 12px;
    outline: none;
}
.customer-outstanding-report .filter-field input:focus,
.customer-outstanding-report .filter-field select:focus {
    border-color: #a9c9e8;
    box-shadow: 0 0 0 3px rgba(169, 201, 232, .18);
}
.customer-outstanding-report .filter-actions {
    display: flex;
    gap: 9px;
    margin-top: 16px;
}
.customer-outstanding-report .apply-button {
    background: #e7f3ff;
    color: #527da8;
}
.customer-outstanding-report .reset-button {
    background: #f5f6fa;
    color: #78869a;
}
.customer-outstanding-report .summary-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}
.customer-outstanding-report .summary-card {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 15px 13px;
    min-width: 0;
    border: 1px solid var(--line);
    border-radius: 13px;
    background: #fff;
}
.customer-outstanding-report .summary-icon {
    flex: 0 0 36px;
    height: 36px;
    border-radius: 11px;
    display: grid;
    place-items: center;
}
.customer-outstanding-report .summary-icon.pink { background: var(--pink); color: #d88cab; }
.customer-outstanding-report .summary-icon.blue { background: var(--sky); color: #78a9d2; }
.customer-outstanding-report .summary-icon.purple { background: var(--lavender); color: #9a8bd1; }
.customer-outstanding-report .summary-icon.green { background: var(--mint); color: #72b69a; }
.customer-outstanding-report .summary-icon.orange { background: var(--peach); color: #d69b68; }
.customer-outstanding-report .summary-card small,
.customer-outstanding-report .invoice-summary small {
    display: block;
    color: #8b98aa;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 4px;
}
.customer-outstanding-report .summary-card strong {
    display: block;
    color: #3e5068;
    font-size: 14px;
    font-weight: 800;
    overflow-wrap: anywhere;
}
.customer-outstanding-report .total-card {
    background: #fffaf4;
    border-color: #f6e7d7;
}
.customer-outstanding-report .record-count {
    background: #f1f6fc;
    color: #7993af;
    border-radius: 20px;
    padding: 7px 11px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}
.customer-outstanding-report .table-wrap {
    overflow-x: auto;
    margin-top: 17px;
}
.customer-outstanding-report .report-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}
.customer-outstanding-report .report-table th {
    padding: 12px 10px;
    background: #f5f8fc;
    color: #78879b;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .35px;
    white-space: nowrap;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}
.customer-outstanding-report .report-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #edf0f5;
    color: #637187;
    font-size: 11px;
    vertical-align: middle;
}
.customer-outstanding-report .report-table td strong {
    display: block;
    color: #465970;
    font-size: 11px;
    font-weight: 800;
}
.customer-outstanding-report .report-table td small {
    display: block;
    color: #9aa5b4;
    font-size: 10px;
    margin-top: 3px;
}
.customer-outstanding-report .text-end { text-align: right; }
.customer-outstanding-report .amount-pending {
    color: #c47d83 !important;
    font-weight: 800;
    white-space: nowrap;
}
.customer-outstanding-report .report-table tfoot th {
    background: #f8fafd;
    color: #566981;
    text-transform: none;
    font-size: 11px;
}
.customer-outstanding-report .empty-cell {
    text-align: center;
    padding: 35px 12px !important;
    color: #9aa6b5 !important;
}
.customer-outstanding-report .empty-cell i {
    display: block;
    font-size: 23px;
    color: #a8c7e4;
    margin-bottom: 9px;
}
.customer-outstanding-report .empty-cell strong,
.customer-outstanding-report .empty-cell span {
    display: block;
}
.customer-outstanding-report .empty-cell span {
    margin-top: 4px;
    font-size: 10px;
}
.customer-outstanding-report .pagination-wrap {
    margin-top: 15px;
}
.customer-outstanding-report .pagination-wrap nav {
    display: flex;
    justify-content: flex-end;
}
.customer-outstanding-report .invoice-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 17px;
}
.customer-outstanding-report .invoice-summary > div {
    background: #f8fafd;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    padding: 12px 14px;
}
.customer-outstanding-report .invoice-summary strong {
    color: #52657d;
    font-size: 14px;
}
.customer-outstanding-report .status-pill {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 8px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}
.customer-outstanding-report .status-pill.overdue { color: #bd777e; background: #fff0f1; }
.customer-outstanding-report .status-pill.pending { color: #b28b53; background: #fff7e9; }
.customer-outstanding-report .status-pill.unset { color: #8794a5; background: #f0f3f7; }
.customer-outstanding-report .report-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    color: #9aa5b4;
    font-size: 10px;
    padding: 5px 2px;
}

@media (max-width: 1100px) {
    .customer-outstanding-report .summary-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 700px) {
    .customer-outstanding-report .filter-grid { grid-template-columns: repeat(2, 1fr); }
    .customer-outstanding-report .summary-grid { grid-template-columns: repeat(2, 1fr); }
    .customer-outstanding-report .report-header { align-items: flex-start; }
    .customer-outstanding-report .invoice-summary { grid-template-columns: 1fr; }
}
@media (max-width: 480px) {
    .customer-outstanding-report .filter-grid { grid-template-columns: 1fr; }
    .customer-outstanding-report .summary-grid { grid-template-columns: 1fr; }
    .customer-outstanding-report .report-panel { padding: 14px; }
}

@media print {
    @page { size: landscape; margin: 12mm; }

    body { background: #fff !important; }
    .customer-outstanding-report {
        padding: 0;
        color: #26364b;
        font-family: Arial, sans-serif;
    }
    .customer-outstanding-report .report-header { margin-bottom: 12px; }
    .customer-outstanding-report .report-header h2 { font-size: 20px; }
    .customer-outstanding-report .report-header p { font-size: 10px; }
    .customer-outstanding-report .print-button,
    .customer-outstanding-report .filter-panel,
    .customer-outstanding-report .summary-grid,
    .customer-outstanding-report .pagination-wrap {
        display: none !important;
    }
    .customer-outstanding-report .report-panel {
        border: 0;
        box-shadow: none;
        border-radius: 0;
        padding: 0;
        margin: 0 0 18px;
        break-inside: avoid;
    }
    .customer-outstanding-report .section-heading h3 { font-size: 13px; }
    .customer-outstanding-report .section-heading p { font-size: 9px; }
    .customer-outstanding-report .record-count { display: none; }
    .customer-outstanding-report .table-wrap { overflow: visible; }
    .customer-outstanding-report .report-table {
        min-width: 0;
        width: 100%;
        table-layout: auto;
    }
    .customer-outstanding-report .report-table th,
    .customer-outstanding-report .report-table td {
        padding: 6px 5px;
        font-size: 8px;
        color: #34445a !important;
        border: 1px solid #dfe5ec;
    }
    .customer-outstanding-report .report-table th {
        background: #edf3f9 !important;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
    .customer-outstanding-report .report-table td strong { font-size: 8px; }
    .customer-outstanding-report .report-table td small { font-size: 7px; }
    .customer-outstanding-report .invoice-summary {
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
        margin: 10px 0;
    }
    .customer-outstanding-report .invoice-summary > div {
        padding: 7px;
        border: 1px solid #dfe5ec;
    }
    .customer-outstanding-report .invoice-summary small { font-size: 8px; }
    .customer-outstanding-report .invoice-summary strong { font-size: 10px; }
    .customer-outstanding-report .report-footer {
        border-top: 1px solid #dfe5ec;
        padding-top: 8px;
        margin-top: 12px;
        font-size: 8px;
    }
}
</style>
@endsection
