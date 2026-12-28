@extends('super-admin.layouts.app')

@section('title', 'All Subscriptions')
@section('page-heading', 'Subscription Management')
@section('page-description', 'Manage company subscriptions, plan assignments, billing cycles and subscription lifecycle.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::where('setting_key', 'default_currency')->value('setting_value') ?? 'INR';

    $symbol = match ($currency) {
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        default => $currency . ' ',
    };

    $formatPrice = fn ($amount) => $symbol . number_format((float) $amount, 2);
@endphp

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — ALL SUBSCRIPTIONS
   Compact layout · single colour #255267
========================================================= */
.sub {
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
    --shadow: 0 8px 22px -16px rgba(37, 82, 103, 0.3);

    display: grid;
    gap: 14px;
    min-width: 0;
    color: var(--text);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.sub *,
.sub *::before,
.sub *::after { box-sizing: border-box; }

.sub a { text-decoration: none; }

/* ---------- HEADER (compact) ---------- */
.sub-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px 18px;
    border-radius: 14px;
    background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
    color: #fff;
    box-shadow: var(--shadow);
}

.sub-head h2 {
    margin: 0 0 2px;
    font: 700 18px/1.2 'Outfit', system-ui, sans-serif;
    letter-spacing: -0.02em;
}

.sub-head p {
    margin: 0;
    font-size: 12px;
    color: rgba(255, 255, 255, 0.75);
}

.sub-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 36px;
    padding: 0 14px;
    border-radius: 9px;
    font: 700 12.5px 'DM Sans', system-ui, sans-serif;
    cursor: pointer;
    transition: background 0.2s ease;
}

.sub-btn.primary {
    background: #fff;
    border: 1px solid #fff;
    color: var(--side);
}

.sub-btn.primary:hover {
    background: var(--pill);
    color: var(--side-dark);
}

/* ---------- ALERTS ---------- */
.sub-alert {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 600;
}

.sub-alert.success { background: #E4F3EC; color: var(--ok); }
.sub-alert.error   { background: #FBEAE9; color: var(--bad); }

/* ---------- METRICS (compact, same colour) ---------- */
.sub-metrics {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
}

.sub-metric {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.sub-metric-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    flex: none;
    border-radius: 9px;
    background: var(--pill);
    color: var(--side);
    font-size: 13px;
}

.sub-metric-label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: var(--muted);
}

.sub-metric-value {
    display: block;
    margin-top: 1px;
    font: 700 18px/1.15 'Outfit', system-ui, sans-serif;
    color: var(--side);
}

/* ---------- CARD ---------- */
.sub-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: var(--shadow);
}

.sub-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.sub-card-head h3 {
    margin: 0;
    font: 700 13.5px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--text);
}

.sub-card-head p {
    margin: 2px 0 0;
    font-size: 11px;
    color: var(--muted);
}

.sub-count {
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--pill);
    color: var(--side);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* ---------- TOOLBAR ---------- */
.sub-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.sub-search {
    position: relative;
    flex: 1;
    min-width: 200px;
    max-width: 320px;
}

.sub-search i {
    position: absolute;
    left: 11px;
    top: 11px;
    color: var(--muted);
    font-size: 12px;
}

.sub-search input,
.sub-filter {
    height: 36px;
    border: 1px solid var(--line);
    border-radius: 9px;
    background: #fff;
    color: var(--text);
    font-size: 12.5px;
    outline: none;
}

.sub-search input {
    width: 100%;
    padding: 0 12px 0 32px;
}

.sub-search input:focus,
.sub-filter:focus {
    border-color: var(--side);
    box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.1);
}

.sub-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.sub-filter {
    width: 150px;
    padding: 0 10px;
    cursor: pointer;
}

/* ---------- TABLE (scrollable horizontally only) ---------- */
.sub-scroll {
    overflow-x: auto;
    max-height: none; /* page itself is short; table scrolls sideways if needed */
}

.sub-table {
    width: 100%;
    min-width: 980px;
    border-collapse: collapse;
    font-size: 12.5px;
}

.sub-table th {
    padding: 10px 14px;
    background: var(--side);
    color: #fff;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.sub-table td {
    padding: 11px 14px;
    border-bottom: 1px solid var(--line);
    color: var(--muted);
    vertical-align: middle;
}

.sub-table tbody tr:hover { background: var(--soft); }
.sub-table tbody tr:last-child td { border-bottom: 0; }

.sub-company {
    color: var(--text);
    font-weight: 700;
    font-size: 12.5px;
}

.sub-code {
    margin-top: 2px;
    font-size: 11px;
    color: var(--muted);
}

.sub-plan {
    color: var(--side);
    font-weight: 700;
    font-size: 12.5px;
}

.sub-cycle {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 6px;
    background: var(--soft);
    color: var(--side);
    font-size: 10.5px;
    font-weight: 700;
    text-transform: capitalize;
}

.sub-amount {
    color: var(--text);
    font-weight: 700;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

/* Status pills */
.sub-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    white-space: nowrap;
    text-transform: capitalize;
}

.sub-status::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
}

.sub-status.active,
.sub-status.paid { background: #E4F3EC; color: var(--ok); }

.sub-status.expired,
.sub-status.overdue { background: #FBEAE9; color: var(--bad); }

.sub-status.suspended,
.sub-status.pending { background: #FFF4E1; color: var(--warn); }

.sub-status.cancelled,
.sub-status.failed { background: var(--soft); color: var(--muted); }

.sub-status.partially_paid { background: var(--pill); color: var(--side); }
.sub-status.refunded { background: #F1ECFA; color: #7152A0; }

/* Actions */
.sub-actions {
    display: flex;
    align-items: center;
    gap: 5px;
}

.sub-act {
    width: 28px;
    height: 28px;
    display: inline-grid;
    place-items: center;
    border: 1px solid var(--line);
    border-radius: 7px;
    background: #fff;
    color: var(--side);
    font-size: 11px;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
}

.sub-act:hover {
    background: var(--side);
    border-color: var(--side);
    color: #fff;
}

.sub-act.delete { color: var(--bad); }
.sub-act.delete:hover {
    background: var(--bad);
    border-color: var(--bad);
    color: #fff;
}

/* Empty */
.sub-empty {
    text-align: center;
    padding: 36px 16px;
    color: var(--muted);
}

.sub-empty i {
    display: block;
    margin-bottom: 8px;
    font-size: 24px;
    color: var(--side);
    opacity: 0.35;
}

.sub-empty strong {
    display: block;
    margin-bottom: 4px;
    color: var(--text);
    font-size: 14px;
}

/* Pagination */
.sub-pagination {
    padding: 10px 14px;
    border-top: 1px solid var(--line);
    background: #F8FBFD;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
    .sub-metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

@media (max-width: 700px) {
    .sub-head { padding: 14px; }
    .sub-head h2 { font-size: 16px; }
    .sub-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .sub-search { max-width: none; }
    .sub-filter { flex: 1; min-width: 120px; }
}

@media (max-width: 420px) {
    .sub-metrics { grid-template-columns: 1fr; }
}
</style>
@endpush

<div class="sub">

    @if(session('success'))
        <div class="sub-alert success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="sub-alert error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <header class="sub-head">
        <div>
            <h2>Company Subscription Directory</h2>
            <p>Control assignments, billing obligations and subscription lifecycle.</p>
        </div>
        <a href="{{ route('super-admin.subscriptions.records.create') }}" class="sub-btn primary">
            <i class="fas fa-plus"></i> Assign Subscription
        </a>
    </header>

    {{-- METRICS (compact) --}}
    <section class="sub-metrics" aria-label="Subscription summary">
        <div class="sub-metric">
            <span class="sub-metric-icon"><i class="fas fa-layer-group"></i></span>
            <div>
                <span class="sub-metric-label">Total</span>
                <strong class="sub-metric-value">{{ number_format($totalSubscriptions) }}</strong>
            </div>
        </div>
        <div class="sub-metric">
            <span class="sub-metric-icon"><i class="fas fa-circle-check"></i></span>
            <div>
                <span class="sub-metric-label">Active</span>
                <strong class="sub-metric-value">{{ number_format($activeSubscriptions) }}</strong>
            </div>
        </div>
        <div class="sub-metric">
            <span class="sub-metric-icon"><i class="fas fa-calendar-xmark"></i></span>
            <div>
                <span class="sub-metric-label">Expired</span>
                <strong class="sub-metric-value">{{ number_format($expiredSubscriptions) }}</strong>
            </div>
        </div>
        <div class="sub-metric">
            <span class="sub-metric-icon"><i class="fas fa-pause"></i></span>
            <div>
                <span class="sub-metric-label">Suspended</span>
                <strong class="sub-metric-value">{{ number_format($suspendedSubscriptions) }}</strong>
            </div>
        </div>
        <div class="sub-metric">
            <span class="sub-metric-icon"><i class="fas fa-wallet"></i></span>
            <div>
                <span class="sub-metric-label">Payment Follow-up</span>
                <strong class="sub-metric-value">{{ number_format($pendingPayments) }}</strong>
            </div>
        </div>
    </section>

    {{-- DIRECTORY --}}
    <section class="sub-card">
        <div class="sub-card-head">
            <div>
                <h3>All Company Subscriptions</h3>
                <p>Central subscription register and account administration.</p>
            </div>
            <span class="sub-count">{{ $subscriptions->total() }} records</span>
        </div>

        <div class="sub-toolbar">
            <div class="sub-search">
                <i class="fas fa-search"></i>
                <input type="text" id="subscriptionSearch" placeholder="Search company, code or plan...">
            </div>
            <div class="sub-filters">
                <select id="subscriptionStatusFilter" class="sub-filter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="expired">Expired</option>
                    <option value="suspended">Suspended</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <select id="paymentStatusFilter" class="sub-filter">
                    <option value="">All Payments</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="partially_paid">Partially Paid</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>
        </div>

        <div class="sub-scroll">
            <table class="sub-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Plan</th>
                        <th>Billing</th>
                        <th>Amount</th>
                        <th>Start</th>
                        <th>Expiry</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="subscriptionTableBody">
                    @forelse($subscriptions as $subscription)
                        <tr class="subscription-row"
                            data-search="{{ strtolower(($subscription->company->company_name ?? '') . ' ' . ($subscription->company->company_code ?? '') . ' ' . ($subscription->plan->plan_name ?? '')) }}"
                            data-status="{{ $subscription->status }}"
                            data-payment="{{ $subscription->payment_status }}">
                            <td>
                                <div class="sub-company">{{ $subscription->company->company_name ?? 'Unavailable' }}</div>
                                <div class="sub-code">{{ $subscription->company->company_code ?? '—' }}</div>
                            </td>
                            <td>
                                <div class="sub-plan">{{ $subscription->plan->plan_name ?? 'Unavailable' }}</div>
                                <div class="sub-code">{{ $subscription->plan->plan_code ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="sub-cycle">{{ str_replace('_', ' ', $subscription->billing_cycle) }}</span>
                            </td>
                            <td>
                                <span class="sub-amount">{{ $formatPrice($subscription->subscription_amount) }}</span>
                            </td>
                            <td>{{ $subscription->start_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $subscription->expiry_date?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <span class="sub-status {{ $subscription->payment_status }}">
                                    {{ str_replace('_', ' ', $subscription->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="sub-status {{ $subscription->status }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="sub-actions">
                                    <a href="{{ route('super-admin.subscriptions.records.show', $subscription) }}"
                                       class="sub-act" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('super-admin.subscriptions.records.edit', $subscription) }}"
                                       class="sub-act" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('super-admin.subscriptions.records.destroy', $subscription) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this subscription?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="sub-act delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="sub-empty">
                                    <i class="fas fa-layer-group"></i>
                                    <strong>No Subscriptions Assigned Yet</strong>
                                    <p>Assign a plan to a registered company to get started.</p>
                                    <a href="{{ route('super-admin.subscriptions.records.create') }}"
                                       class="sub-btn primary"
                                       style="margin-top:10px;background:var(--side);color:#fff;border-color:var(--side);">
                                        <i class="fas fa-plus"></i> Assign First Subscription
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="subscriptionNoResults" style="display:none;">
                        <td colspan="9">
                            <div class="sub-empty">
                                <i class="fas fa-search"></i>
                                <strong>No Matching Subscriptions</strong>
                                <p>Try changing your search or filters.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($subscriptions->hasPages())
            <div class="sub-pagination">
                {{ $subscriptions->links() }}
            </div>
        @endif
    </section>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('subscriptionSearch');
    const statusFilter = document.getElementById('subscriptionStatusFilter');
    const paymentFilter = document.getElementById('paymentStatusFilter');
    const rows = document.querySelectorAll('.subscription-row');
    const noResults = document.getElementById('subscriptionNoResults');

    function filterSubscriptions() {
        const term = search.value.toLowerCase().trim();
        const status = statusFilter.value;
        const payment = paymentFilter.value;
        let visible = 0;

        rows.forEach(row => {
            const show = row.dataset.search.includes(term)
                && (!status || row.dataset.status === status)
                && (!payment || row.dataset.payment === payment);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        noResults.style.display = visible === 0 && rows.length > 0 ? '' : 'none';
    }

    search.addEventListener('input', filterSubscriptions);
    statusFilter.addEventListener('change', filterSubscriptions);
    paymentFilter.addEventListener('change', filterSubscriptions);
});
</script>
@endpush

@endsection