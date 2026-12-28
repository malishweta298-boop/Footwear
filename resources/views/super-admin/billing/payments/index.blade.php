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

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — PAYMENT RECORDS
   Professional structure · single colour #255267
========================================================= */
.bill {
    --side: #255267;
    --side-dark: #1C4152;
    --side-soft: #2E6178;
    --pill: #CFE6F4;
    --soft: #EEF6FB;
    --text: #16374F;
    --muted: #5B7586;
    --line: #DBE8F0;
    --ok: #247352;
    --bad: #B5423F;
    --warn: #9A6A12;
    --shadow: 0 10px 28px -18px rgba(37, 82, 103, 0.35);

    display: grid;
    gap: 18px;
    min-width: 0;
    color: var(--text);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.bill *,
.bill *::before,
.bill *::after { box-sizing: border-box; }

.bill a { text-decoration: none; }

/* ---------- HEADER ---------- */
.bill-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 24px;
    border-radius: 16px;
    background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
    color: #fff;
    box-shadow: var(--shadow);
}

.bill-head h2 {
    margin: 0;
    font: 700 22px/1.2 'Outfit', system-ui, sans-serif;
    letter-spacing: -0.02em;
}

.bill-head p {
    margin: 5px 0 0;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.78);
}

.bill-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 10px;
    font: 700 13px 'DM Sans', system-ui, sans-serif;
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.bill-btn.primary {
    background: #fff;
    border: 1px solid #fff;
    color: var(--side);
}

.bill-btn.primary:hover {
    background: var(--pill);
    border-color: var(--pill);
    color: var(--side-dark);
}

.bill-btn.ghost {
    background: #fff;
    border: 1px solid var(--line);
    color: var(--side);
}

.bill-btn.ghost:hover {
    background: var(--soft);
    color: var(--side-dark);
}

.bill-btn.apply {
    background: var(--side);
    border: 1px solid var(--side);
    color: #fff;
}

.bill-btn.apply:hover {
    background: var(--side-dark);
    border-color: var(--side-dark);
    color: #fff;
}

/* ---------- METRICS (same colour on all cards) ---------- */
.bill-metrics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.bill-metric {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: var(--shadow);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.bill-metric:hover {
    border-color: #B8D4E0;
    box-shadow: 0 12px 24px -14px rgba(37, 82, 103, 0.28);
}

.bill-metric-icon {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    flex: none;
    border-radius: 11px;
    background: var(--pill);
    color: var(--side);
    font-size: 16px;
}

.bill-metric-body { min-width: 0; }

.bill-metric-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
}

.bill-metric-value {
    display: block;
    margin-top: 2px;
    font: 700 22px/1.15 'Outfit', system-ui, sans-serif;
    color: var(--side);
    letter-spacing: -0.02em;
    overflow-wrap: anywhere;
}

.bill-metric-note {
    display: block;
    margin-top: 3px;
    font-size: 11px;
    color: var(--muted);
}

/* ---------- CARD / PANEL ---------- */
.bill-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);
}

.bill-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.bill-card-head h3 {
    margin: 0;
    font: 700 14.5px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--text);
}

.bill-card-head p {
    margin: 3px 0 0;
    font-size: 12px;
    color: var(--muted);
}

.bill-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--pill);
    color: var(--side);
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

.bill-card-body {
    padding: 18px;
}

/* ---------- FILTERS ---------- */
.bill-filters {
    display: grid;
    grid-template-columns: 1.4fr 0.9fr 0.9fr 0.9fr 0.9fr;
    gap: 12px;
    align-items: end;
}

.bill-field {
    display: grid;
    gap: 5px;
}

.bill-field label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted);
    letter-spacing: 0.02em;
}

.bill-field input,
.bill-field select {
    width: 100%;
    min-height: 40px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--text);
    font: 400 13px 'DM Sans', system-ui, sans-serif;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.bill-field input:focus,
.bill-field select:focus {
    border-color: var(--side);
    box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
    outline: none;
}

.bill-filter-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 14px;
}

/* ---------- TABLE ---------- */
.bill-scroll {
    overflow-x: auto;
}

.bill-table {
    width: 100%;
    min-width: 1080px;
    border-collapse: collapse;
    font-size: 13px;
}

.bill-table th {
    padding: 13px 16px;
    background: var(--side);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.bill-table td {
    padding: 14px 16px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
    color: var(--muted);
}

.bill-table tbody tr {
    transition: background 0.15s ease;
}

.bill-table tbody tr:hover {
    background: var(--soft);
}

.bill-table tbody tr:last-child td {
    border-bottom: 0;
}

.bill-ref {
    color: var(--side);
    font-size: 12px;
    font-weight: 700;
    font-family: ui-monospace, 'SF Mono', Consolas, monospace;
    white-space: nowrap;
}

.bill-company {
    color: var(--text);
    font-weight: 700;
    font-size: 13px;
}

.bill-plan {
    margin-top: 2px;
    font-size: 11.5px;
    color: var(--muted);
}

.bill-amount {
    color: var(--text);
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.bill-method {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 7px;
    background: var(--soft);
    color: var(--side);
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
}

.bill-txn {
    font-family: ui-monospace, 'SF Mono', Consolas, monospace;
    font-size: 12px;
    color: var(--muted);
    overflow-wrap: anywhere;
}

.bill-date {
    color: var(--text);
    white-space: nowrap;
}

/* Status */
.bill-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    text-transform: capitalize;
}

.bill-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.bill-status.completed { background: #E4F3EC; color: var(--ok); }
.bill-status.pending   { background: #FFF4E1; color: var(--warn); }
.bill-status.failed    { background: #FBEAE9; color: var(--bad); }
.bill-status.refunded  { background: var(--pill); color: var(--side); }
.bill-status.default   { background: var(--soft); color: var(--muted); }

/* Actions */
.bill-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.bill-act {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 8px;
    border: 1px solid transparent;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s ease;
}

.bill-act.verify {
    background: #E4F3EC;
    border-color: #B7DFC9;
    color: var(--ok);
}

.bill-act.verify:hover { background: #D4ECDF; }

.bill-act.reject {
    background: #FBEAE9;
    border-color: #F0C5C3;
    color: var(--bad);
}

.bill-act.reject:hover { background: #F5DADA; }

.bill-done {
    color: var(--muted);
    font-size: 11.5px;
    font-weight: 600;
}

/* Empty */
.bill-empty {
    padding: 48px 20px !important;
    text-align: center;
    color: var(--muted);
}

.bill-empty i {
    display: block;
    margin-bottom: 10px;
    font-size: 28px;
    color: var(--side);
    opacity: 0.35;
}

.bill-empty strong {
    display: block;
    margin-bottom: 6px;
    color: var(--text);
    font-size: 15px;
}

.bill-empty p {
    margin: 0 auto 14px;
    max-width: 340px;
    font-size: 13px;
    line-height: 1.5;
}

/* Footer / pagination */
.bill-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 13px 18px;
    border-top: 1px solid var(--line);
    background: #F8FBFD;
    font-size: 12.5px;
    color: var(--muted);
}

.bill-foot strong {
    color: var(--side);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
    .bill-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .bill-filters { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 700px) {
    .bill-head { padding: 18px; border-radius: 14px; }
    .bill-head h2 { font-size: 19px; }
    .bill-metrics { grid-template-columns: 1fr; }
    .bill-filters { grid-template-columns: 1fr; }
    .bill-card-body { padding: 14px; }
}
</style>
@endpush

<div class="bill">

    {{-- HEADER --}}
    <header class="bill-head">
        <div>
            <h2>Subscription Payment Records</h2>
            <p>Monitor company transactions, verify pending payments, and track collected revenue.</p>
        </div>
        <a href="{{ route('super-admin.billing.payments.create') }}" class="bill-btn primary">
            <i class="fas fa-plus"></i> Record Payment
        </a>
    </header>

    {{-- METRICS — all same colour --}}
    <section class="bill-metrics" aria-label="Payment summary">
        <div class="bill-metric">
            <span class="bill-metric-icon"><i class="fas fa-receipt"></i></span>
            <div class="bill-metric-body">
                <span class="bill-metric-label">Total Records</span>
                <strong class="bill-metric-value">{{ number_format($totalPayments) }}</strong>
                <span class="bill-metric-note">All recorded transactions</span>
            </div>
        </div>

        <div class="bill-metric">
            <span class="bill-metric-icon"><i class="fas fa-clock"></i></span>
            <div class="bill-metric-body">
                <span class="bill-metric-label">Pending</span>
                <strong class="bill-metric-value">{{ number_format($pendingPayments) }}</strong>
                <span class="bill-metric-note">Awaiting verification</span>
            </div>
        </div>

        <div class="bill-metric">
            <span class="bill-metric-icon"><i class="fas fa-circle-check"></i></span>
            <div class="bill-metric-body">
                <span class="bill-metric-label">Completed</span>
                <strong class="bill-metric-value">{{ number_format($completedPayments) }}</strong>
                <span class="bill-metric-note">Successfully verified</span>
            </div>
        </div>

        <div class="bill-metric">
            <span class="bill-metric-icon"><i class="fas fa-wallet"></i></span>
            <div class="bill-metric-body">
                <span class="bill-metric-label">Amount Received</span>
                <strong class="bill-metric-value">{!! $formatPrice($totalReceived) !!}</strong>
                <span class="bill-metric-note">From completed payments</span>
            </div>
        </div>
    </section>

    {{-- FILTERS --}}
    <section class="bill-card">
        <div class="bill-card-head">
            <div>
                <h3>Search &amp; Filter</h3>
                <p>Find transactions by reference, company, status, method, or date.</p>
            </div>
            @if ($activeFilters > 0)
                <span class="bill-badge">
                    {{ $activeFilters }} active {{ \Illuminate\Support\Str::plural('filter', $activeFilters) }}
                </span>
            @endif
        </div>

        <div class="bill-card-body">
            <form method="GET" action="{{ route('super-admin.billing.payments.index') }}">
                <div class="bill-filters">
                    <div class="bill-field">
                        <label for="search">Search</label>
                        <input type="text"
                               id="search"
                               name="search"
                               placeholder="Reference, transaction ID, or company"
                               value="{{ request('search') }}">
                    </div>

                    <div class="bill-field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="">All statuses</option>
                            @foreach (['pending', 'completed', 'failed', 'refunded'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bill-field">
                        <label for="payment_method">Method</label>
                        <select id="payment_method" name="payment_method">
                            <option value="">All methods</option>
                            @foreach (['cash', 'bank_transfer', 'upi', 'cheque', 'other'] as $method)
                                <option value="{{ $method }}" @selected(request('payment_method') === $method)>
                                    {{ ucwords(str_replace('_', ' ', $method)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="bill-field">
                        <label for="from_date">From</label>
                        <input type="date" id="from_date" name="from_date" value="{{ request('from_date') }}">
                    </div>

                    <div class="bill-field">
                        <label for="to_date">To</label>
                        <input type="date" id="to_date" name="to_date" value="{{ request('to_date') }}">
                    </div>
                </div>

                <div class="bill-filter-actions">
                    <button type="submit" class="bill-btn apply">
                        <i class="fas fa-search"></i> Apply filters
                    </button>
                    <a href="{{ route('super-admin.billing.payments.index') }}" class="bill-btn ghost">
                        <i class="fas fa-rotate-left"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </section>

    {{-- DIRECTORY --}}
    <section class="bill-card">
        <div class="bill-card-head">
            <div>
                <h3>Payment Directory</h3>
                <p>Review transactions and process pending verification.</p>
            </div>
            <span class="bill-badge">
                {{ number_format($payments->total()) }}
                {{ \Illuminate\Support\Str::plural('record', $payments->total()) }}
            </span>
        </div>

        <div class="bill-scroll" role="region" aria-label="Payment records" tabindex="0">
            <table class="bill-table">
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
                                'completed' => 'completed',
                                'pending'   => 'pending',
                                'failed'    => 'failed',
                                'refunded'  => 'refunded',
                                default     => 'default',
                            };
                        @endphp
                        <tr>
                            <td>
                                <span class="bill-ref">{{ $payment->payment_reference ?: 'N/A' }}</span>
                            </td>
                            <td>
                                <div class="bill-company">
                                    {{ $payment->subscription?->company?->company_name ?? 'N/A' }}
                                </div>
                                <div class="bill-plan">
                                    {{ $payment->subscription?->plan?->plan_name ?? 'No plan' }}
                                </div>
                            </td>
                            <td>
                                <span class="bill-date">
                                    {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="bill-amount">{!! $formatPrice($payment->amount) !!}</span>
                            </td>
                            <td>
                                <span class="bill-method">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method ?? 'other')) }}
                                </span>
                            </td>
                            <td>
                                <span class="bill-txn">{{ $payment->transaction_id ?: '—' }}</span>
                            </td>
                            <td>
                                <span class="bill-status {{ $statusClass }}">
                                    {{ ucfirst($payment->status ?? 'unknown') }}
                                </span>
                            </td>
                            <td>
                                @if ($payment->status === 'pending')
                                    <div class="bill-actions">
                                        <form method="POST"
                                              action="{{ route('super-admin.billing.payments.verify', $payment->id) }}"
                                              onsubmit="return confirm('Verify this payment and mark it as completed?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bill-act verify">
                                                <i class="fas fa-check"></i> Verify
                                            </button>
                                        </form>
                                        <form method="POST"
                                              action="{{ route('super-admin.billing.payments.reject', $payment->id) }}"
                                              onsubmit="return confirm('Reject this payment?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bill-act reject">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="bill-done">
                                        <i class="fas fa-lock"></i> Processed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="bill-empty">
                                <i class="fas fa-receipt"></i>
                                <strong>No payment records found</strong>
                                <p>
                                    No transactions match your current filters.
                                    Record a subscription payment to start tracking collections.
                                </p>
                                <a href="{{ route('super-admin.billing.payments.create') }}" class="bill-btn apply">
                                    <i class="fas fa-plus"></i> Record Payment
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="bill-foot">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif
    </section>

</div>

@endsection