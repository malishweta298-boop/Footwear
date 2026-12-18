@extends('super-admin.layouts.app')

@section('title', 'Payment Records')
@section('page-heading', 'Billing & Payments')
@section('page-description', 'Manage subscription transactions, payment verification and collection records.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::first()->currency ?? 'INR';

    $symbol = match ($currency) {
        'INR' => '&#8377;',
        'USD' => '$',
        'EUR' => '&euro;',
        'GBP' => '&pound;',
        default => e($currency) . ' ',
    };

    $formatPrice = fn ($amount) => $symbol . number_format((float) $amount, 2);

    $activeFilters = collect([
        request('search'),
        request('status'),
        request('payment_method'),
        request('from_date'),
        request('to_date'),
    ])->filter()->count();
@endphp

<style>
    .bill-page {
        font-family: 'DM Sans', sans-serif;
        color: #0f172a;
    }

    .bill-page * { box-sizing: border-box; }

    /* ── Header ── */
    .bill-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1d4ed8 100%);
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        color: #fff;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14);
    }

    .bill-header::before {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        border: 28px solid rgba(255,255,255,0.04);
        border-radius: 50%;
        right: -50px;
        top: -90px;
    }

    .bill-header-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .bill-header .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #93c5fd;
        margin-bottom: 8px;
    }

    .bill-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 6px;
        letter-spacing: -0.02em;
    }

    .bill-header p {
        margin: 0;
        font-size: 13px;
        color: #cbd5e1;
        max-width: 440px;
        line-height: 1.5;
    }

    .btn-record {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #0f172a !important;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .btn-record:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.16);
        color: #0f172a !important;
    }

    /* ── Metrics ── */
    .bill-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .bill-metric {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
    }

    .bill-metric:hover {
        border-color: #93c5fd;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
        transform: translateY(-2px);
    }

    .bill-metric-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .bill-metric-icon.total     { background: #f1f5f9; color: #475569; }
    .bill-metric-icon.pending   { background: #fffbeb; color: #b45309; }
    .bill-metric-icon.completed { background: #ecfdf5; color: #047857; }
    .bill-metric-icon.revenue   { background: #eff6ff; color: #1d4ed8; }

    .bill-metric-body { min-width: 0; }

    .bill-metric-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }

    .bill-metric-value {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.03em;
        line-height: 1.15;
        overflow-wrap: anywhere;
    }

    .bill-metric-note {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* ── Panel ── */
    .bill-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .bill-panel-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .bill-panel-title {
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .bill-panel-subtitle {
        font-size: 11px;
        color: #94a3b8;
        margin: 2px 0 0;
    }

    .bill-panel-body {
        padding: 20px;
    }

    /* ── Filters ── */
    .filter-label {
        display: block;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 6px;
        letter-spacing: 0.02em;
    }

    .bill-page .form-control,
    .bill-page .form-select {
        width: 100%;
        min-height: 42px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #334155;
        font-size: 13px;
        padding: 8px 12px;
        background: #fff;
        box-shadow: none;
    }

    .bill-page .form-control:focus,
    .bill-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .bill-page .form-control::placeholder {
        color: #94a3b8;
    }

    .btn-apply {
        background: #0f172a;
        border: 1px solid #0f172a;
        color: #fff !important;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 12px;
        font-weight: 700;
        min-height: 42px;
        white-space: nowrap;
        transition: background 0.15s;
    }

    .btn-apply:hover {
        background: #1e3a5f;
        border-color: #1e3a5f;
        color: #fff !important;
    }

    .btn-reset {
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #475569 !important;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 600;
        min-height: 42px;
        white-space: nowrap;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        transition: background 0.15s;
    }

    .btn-reset:hover {
        background: #f8fafc;
        color: #0f172a !important;
    }

    .filter-badge,
    .records-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ── Table ── */
    .bill-table {
        width: 100%;
        min-width: 1100px;
        margin: 0;
        border-collapse: collapse;
    }

    .bill-table thead th {
        background: #f8fafc;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 16px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .bill-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #475569;
        font-size: 13px;
    }

    .bill-table tbody tr:last-child td { border-bottom: 0; }
    .bill-table tbody tr:hover { background: #f8fafc; }

    .ref-text {
        color: #1e40af;
        font-size: 12px;
        font-weight: 700;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        white-space: nowrap;
    }

    .company-name {
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
    }

    .company-plan {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 2px;
    }

    .amount-text {
        color: #0f172a;
        font-weight: 700;
        font-size: 13px;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .method-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .txn-text {
        color: #64748b;
        font-size: 12px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        overflow-wrap: anywhere;
    }

    .date-text {
        color: #334155;
        font-size: 13px;
        white-space: nowrap;
    }

    /* Status */
    .pay-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        letter-spacing: 0.02em;
        text-transform: capitalize;
    }

    .pay-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .status-completed { background: #ecfdf5; color: #047857; }
    .status-pending   { background: #fffbeb; color: #b45309; }
    .status-failed    { background: #fef2f2; color: #b91c1c; }
    .status-refunded  { background: #eef2ff; color: #4338ca; }
    .status-default   { background: #f1f5f9; color: #475569; }

    /* Actions */
    .pay-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-act {
        border: 1px solid transparent;
        border-radius: 7px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.15s;
    }

    .btn-verify {
        color: #047857;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .btn-verify:hover { background: #d1fae5; }

    .btn-reject {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .btn-reject:hover { background: #fee2e2; }

    .act-done {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
    }

    /* Empty */
    .bill-empty {
        padding: 56px 24px !important;
        text-align: center;
    }

    .empty-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 16px;
        background: #f1f5f9;
        color: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 22px;
    }

    .bill-empty h6 {
        color: #0f172a;
        font-weight: 700;
        font-size: 15px;
        margin-bottom: 6px;
    }

    .bill-empty p {
        color: #94a3b8;
        font-size: 13px;
        margin: 0 auto 16px;
        max-width: 340px;
        line-height: 1.5;
    }

    /* Pagination */
    .bill-pagination {
        padding: 14px 20px;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .bill-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .bill-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .bill-header { padding: 22px; }
        .bill-header h2 { font-size: 20px; }
        .bill-header-inner { flex-direction: column; align-items: flex-start; }
        .bill-metrics { grid-template-columns: 1fr; }
        .bill-panel-header, .bill-panel-body { padding: 16px; }
    }
</style>

<div class="bill-page">

    {{-- Header --}}
    <div class="bill-header">
        <div class="bill-header-inner">
            <div>
                <div class="eyebrow">
                    <i class="fas fa-university" style="font-size: 10px;"></i>
                    Billing &amp; Collections
                </div>
                <h2>Subscription Payment Records</h2>
                <p>Monitor company transactions, verify pending payments, and track collected revenue.</p>
            </div>

            <a href="{{ route('super-admin.billing.payments.create') }}" class="btn-record">
                <i class="fas fa-plus"></i>
                Record Payment
            </a>
        </div>
    </div>

    {{-- Metrics --}}
    <div class="bill-metrics">
        <div class="bill-metric">
            <div class="bill-metric-icon total">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="bill-metric-body">
                <div class="bill-metric-label">Total Records</div>
                <div class="bill-metric-value">{{ number_format($totalPayments) }}</div>
                <div class="bill-metric-note">All recorded transactions</div>
            </div>
        </div>

        <div class="bill-metric">
            <div class="bill-metric-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="bill-metric-body">
                <div class="bill-metric-label">Pending</div>
                <div class="bill-metric-value">{{ number_format($pendingPayments) }}</div>
                <div class="bill-metric-note">Awaiting verification</div>
            </div>
        </div>

        <div class="bill-metric">
            <div class="bill-metric-icon completed">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="bill-metric-body">
                <div class="bill-metric-label">Completed</div>
                <div class="bill-metric-value">{{ number_format($completedPayments) }}</div>
                <div class="bill-metric-note">Successfully verified</div>
            </div>
        </div>

        <div class="bill-metric">
            <div class="bill-metric-icon revenue">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="bill-metric-body">
                <div class="bill-metric-label">Amount Received</div>
                <div class="bill-metric-value">{!! $formatPrice($totalReceived) !!}</div>
                <div class="bill-metric-note">From completed payments</div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bill-panel">
        <div class="bill-panel-header">
            <div>
                <h5 class="bill-panel-title">Search &amp; Filter</h5>
                <p class="bill-panel-subtitle">Find transactions by reference, company, status, method, or date.</p>
            </div>
            @if ($activeFilters > 0)
                <span class="filter-badge">
                    {{ $activeFilters }} active {{ \Illuminate\Support\Str::plural('filter', $activeFilters) }}
                </span>
            @endif
        </div>

        <div class="bill-panel-body">
            <form method="GET" action="{{ route('super-admin.billing.payments.index') }}">
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <label class="filter-label">Search</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Reference, transaction ID, or company"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            @foreach (['pending', 'completed', 'failed', 'refunded'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All methods</option>
                            @foreach (['cash', 'bank_transfer', 'upi', 'cheque', 'other'] as $method)
                                <option value="{{ $method }}" @selected(request('payment_method') === $method)>
                                    {{ ucwords(str_replace('_', ' ', $method)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">From</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="filter-label">To</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 pt-1">
                        <button type="submit" class="btn btn-apply">
                            <i class="fas fa-search me-1"></i> Apply filters
                        </button>
                        <a href="{{ route('super-admin.billing.payments.index') }}" class="btn-reset">
                            <i class="fas fa-redo-alt me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Directory --}}
    <div class="bill-panel">
        <div class="bill-panel-header">
            <div>
                <h5 class="bill-panel-title">Payment directory</h5>
                <p class="bill-panel-subtitle">Review transactions and process pending verification.</p>
            </div>
            <span class="records-badge">
                {{ number_format($payments->total()) }}
                {{ \Illuminate\Support\Str::plural('record', $payments->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table bill-table mb-0">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Company / Plan</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            $statusClass = match ($payment->status) {
                                'completed' => 'status-completed',
                                'pending'   => 'status-pending',
                                'failed'    => 'status-failed',
                                'refunded'  => 'status-refunded',
                                default     => 'status-default',
                            };
                        @endphp
                        <tr>
                            <td>
                                <span class="ref-text">{{ $payment->payment_reference ?: 'N/A' }}</span>
                            </td>
                            <td>
                                <div class="company-name">
                                    {{ $payment->subscription?->company?->company_name ?? 'N/A' }}
                                </div>
                                <div class="company-plan">
                                    {{ $payment->subscription?->plan?->plan_name ?? 'No plan' }}
                                </div>
                            </td>
                            <td>
                                <span class="date-text">
                                    {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="amount-text">{!! $formatPrice($payment->amount) !!}</span>
                            </td>
                            <td>
                                <span class="method-badge">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method ?? 'other')) }}
                                </span>
                            </td>
                            <td>
                                <span class="txn-text">{{ $payment->transaction_id ?: '—' }}</span>
                            </td>
                            <td>
                                <span class="pay-status {{ $statusClass }}">
                                    {{ ucfirst($payment->status ?? 'unknown') }}
                                </span>
                            </td>
                            <td>
                                @if ($payment->status === 'pending')
                                    <div class="pay-actions">
                                        <form method="POST"
                                              action="{{ route('super-admin.billing.payments.verify', $payment->id) }}"
                                              onsubmit="return confirm('Verify this payment and mark it as completed?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-act btn-verify">
                                                <i class="fas fa-check me-1"></i> Verify
                                            </button>
                                        </form>
                                        <form method="POST"
                                              action="{{ route('super-admin.billing.payments.reject', $payment->id) }}"
                                              onsubmit="return confirm('Reject this payment?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-act btn-reject">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="act-done">
                                        <i class="fas fa-lock me-1"></i> Processed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="bill-empty">
                                <div class="empty-icon"><i class="fas fa-receipt"></i></div>
                                <h6>No payment records found</h6>
                                <p>
                                    No transactions match your current filters.
                                    Record a subscription payment to start tracking collections.
                                </p>
                                <a href="{{ route('super-admin.billing.payments.create') }}" class="btn btn-apply">
                                    <i class="fas fa-plus me-1"></i> Record Payment
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="bill-pagination">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>

@endsection