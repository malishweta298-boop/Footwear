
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

<style>
    .subscription-page {
        --navy: #12294A;
        --navy-2: #193B63;
        --blue: #24507F;
        --accent: #5E8FC5;
        --light: #EEF4FB;
        --border: #E2EAF3;
        --muted: #75859B;
        --text: #263F5D;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .subscription-page * { box-sizing: border-box; }

    .subscription-hero {
        position: relative;
        overflow: hidden;
        padding: 30px 32px;
        margin-bottom: 23px;
        border-radius: 17px;
        color: #fff;
        background: linear-gradient(115deg, #12294A, #193B63 58%, #24507F);
        box-shadow: 0 8px 24px rgba(18,41,74,.10);
    }

    .subscription-hero::before,
    .subscription-hero::after {
        content: '';
        position: absolute;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .subscription-hero::before {
        width: 280px;
        height: 280px;
        right: 7%;
        top: -190px;
    }

    .subscription-hero::after {
        width: 200px;
        height: 200px;
        right: 18%;
        bottom: -160px;
    }

    .subscription-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .subscription-eyebrow {
        color: #BDD5EF;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .subscription-hero h2 {
        color: #fff;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .subscription-hero p {
        color: #D5E3F3;
        font-size: 13px;
        margin: 0;
        max-width: 620px;
    }

    .subscription-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 19px;
        background: #fff;
        color: var(--navy) !important;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s ease;
    }

    .subscription-primary-btn:hover {
        background: #EAF2FC;
        transform: translateY(-2px);
    }

    .subscription-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 25px 0 14px;
    }

    .subscription-section-heading h5 {
        margin: 0;
        color: var(--navy);
        font-size: 15px;
        font-weight: 800;
    }

    .subscription-section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .subscription-metrics {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .subscription-metric {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 17px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(18,41,74,.035);
    }

    .metric-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }

    .metric-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
    }

    .metric-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--light);
        color: var(--blue);
        border-radius: 9px;
        font-size: 14px;
    }

    .metric-value {
        color: var(--navy);
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
    }

    .metric-note {
        color: var(--muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .subscription-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(18,41,74,.035);
        overflow: hidden;
    }

    .subscription-panel-header {
        padding: 19px 21px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .subscription-panel-header h5 {
        margin: 0;
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .subscription-panel-header p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .subscription-count {
        padding: 6px 11px;
        background: var(--light);
        color: var(--blue);
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .subscription-toolbar {
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .subscription-search {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 360px;
    }

    .subscription-search i {
        position: absolute;
        left: 12px;
        top: 12px;
        color: #8B9BB0;
        font-size: 12px;
    }

    .subscription-search input,
    .subscription-filter {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        outline: none;
        color: var(--text);
        background: #fff;
        font-size: 11px;
    }

    .subscription-search input { padding-left: 34px; }

    .subscription-search input:focus,
    .subscription-filter:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.10);
    }

    .subscription-filter-group {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .subscription-filter {
        width: 155px;
        cursor: pointer;
    }

    .subscription-table-wrap { overflow-x: auto; }

    .subscription-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .subscription-table thead th {
        padding: 13px 15px;
        background: #F5F8FC;
        color: #71839B;
        text-align: left;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .subscription-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #EDF1F6;
        vertical-align: middle;
        font-size: 11px;
    }

    .subscription-table tbody tr:hover { background: #FAFCFF; }
    .subscription-table tbody tr:last-child td { border-bottom: 0; }

    .company-name {
        color: var(--navy);
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .company-code,
    .table-muted {
        color: var(--muted);
        font-size: 10px;
    }

    .plan-name {
        color: var(--blue);
        font-size: 11px;
        font-weight: 800;
    }

    .billing-cycle {
        display: inline-block;
        padding: 5px 8px;
        background: #F0F5FB;
        color: var(--blue);
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .subscription-amount {
        color: var(--navy);
        font-weight: 800;
        white-space: nowrap;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-transform: capitalize;
    }

    .status-pill::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-active, .payment-paid {
        color: #23764D;
        background: #E8F6EE;
    }

    .status-expired, .payment-overdue {
        color: #B34A43;
        background: #FCEDEC;
    }

    .status-suspended, .payment-pending {
        color: #A36B16;
        background: #FFF5E3;
    }

    .status-cancelled, .payment-failed {
        color: #68778B;
        background: #EEF1F5;
    }

    .payment-partially_paid {
        color: #315F9B;
        background: #EAF2FC;
    }

    .payment-refunded {
        color: #7152A0;
        background: #F1ECFA;
    }

    .subscription-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .subscription-action {
        width: 29px;
        height: 29px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: 7px;
        color: var(--blue);
        background: #fff;
        text-decoration: none !important;
        font-size: 11px;
        cursor: pointer;
    }

    .subscription-action:hover {
        background: var(--light);
        color: var(--navy);
    }

    .subscription-action.delete { color: #B34A43; }

    .subscription-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .subscription-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--light);
        color: var(--blue);
        font-size: 22px;
    }

    .subscription-empty h5 {
        color: var(--navy);
        font-size: 14px;
        font-weight: 800;
    }

    .subscription-empty p {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 17px;
    }

    .subscription-pagination {
        padding: 15px 20px;
        border-top: 1px solid var(--border);
    }

    .subscription-pagination nav { display: flex; justify-content: flex-end; }

    .subscription-pagination p {
        color: var(--muted);
        font-size: 11px;
    }

    .subscription-pagination svg { width: 16px; }

    .subscription-alert {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 9px;
        font-size: 12px;
    }

    .subscription-alert.success {
        background: #E8F6EE;
        color: #23764D;
    }

    .subscription-alert.error {
        background: #FCEDEC;
        color: #B34A43;
    }

    @media(max-width: 1100px) {
        .subscription-metrics { grid-template-columns: repeat(3, 1fr); }
    }

    @media(max-width: 700px) {
        .subscription-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .subscription-metrics { grid-template-columns: repeat(2, 1fr); }
        .subscription-toolbar { align-items: stretch; }
        .subscription-search { max-width: none; }
        .subscription-filter-group { width: 100%; }
        .subscription-filter { flex: 1; }
    }

    @media(max-width: 420px) {
        .subscription-metrics { grid-template-columns: 1fr; }
    }
</style>

<div class="subscription-page">

    @if(session('success'))
        <div class="subscription-alert success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="subscription-alert error">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- HERO --}}
    <div class="subscription-hero">
        <div class="subscription-hero-content">
            <div>
                <div class="subscription-eyebrow">
                    <i class="fas fa-layer-group"></i>
                    PLATFORM ADMINISTRATION / SUBSCRIPTIONS
                </div>

                <h2>Company Subscription Directory</h2>

                <p>
                    Control subscription assignments, monitor billing obligations
                    and manage the lifecycle of every registered company.
                </p>
            </div>

            <a href="{{ route('super-admin.subscriptions.records.create') }}"
               class="subscription-primary-btn">
                <i class="fas fa-plus"></i>
                Assign Subscription
            </a>
        </div>
    </div>

    {{-- OVERVIEW --}}
    <div class="subscription-section-heading">
        <div>
            <h5>Subscription Portfolio</h5>
            <p>A consolidated overview of the platform's subscription accounts.</p>
        </div>
    </div>

    <div class="subscription-metrics">

        <div class="subscription-metric">
            <div class="metric-top">
                <span class="metric-label">Total Subscriptions</span>
                <span class="metric-icon"><i class="fas fa-layer-group"></i></span>
            </div>
            <div class="metric-value">{{ number_format($totalSubscriptions) }}</div>
            <div class="metric-note">All recorded subscriptions</div>
        </div>

        <div class="subscription-metric">
            <div class="metric-top">
                <span class="metric-label">Active Subscriptions</span>
                <span class="metric-icon"><i class="fas fa-check-circle"></i></span>
            </div>
            <div class="metric-value">{{ number_format($activeSubscriptions) }}</div>
            <div class="metric-note">Currently active accounts</div>
        </div>

        <div class="subscription-metric">
            <div class="metric-top">
                <span class="metric-label">Expired Subscriptions</span>
                <span class="metric-icon"><i class="fas fa-calendar-times"></i></span>
            </div>
            <div class="metric-value">{{ number_format($expiredSubscriptions) }}</div>
            <div class="metric-note">Subscriptions past expiry</div>
        </div>

        <div class="subscription-metric">
            <div class="metric-top">
                <span class="metric-label">Suspended</span>
                <span class="metric-icon"><i class="fas fa-pause-circle"></i></span>
            </div>
            <div class="metric-value">{{ number_format($suspendedSubscriptions) }}</div>
            <div class="metric-note">Temporarily suspended accounts</div>
        </div>

        <div class="subscription-metric">
            <div class="metric-top">
                <span class="metric-label">Payment Follow-up</span>
                <span class="metric-icon"><i class="fas fa-wallet"></i></span>
            </div>
            <div class="metric-value">{{ number_format($pendingPayments) }}</div>
            <div class="metric-note">Pending, partial or overdue</div>
        </div>

    </div>

    {{-- DIRECTORY --}}
    <div class="subscription-section-heading">
        <div>
            <h5>Subscription Directory</h5>
            <p>Review company assignments and manage individual subscription records.</p>
        </div>
    </div>

    <div class="subscription-panel">

        <div class="subscription-panel-header">
            <div>
                <h5>All Company Subscriptions</h5>
                <p>Central subscription register and account administration.</p>
            </div>

            <span class="subscription-count">
                {{ $subscriptions->total() }} RECORDS
            </span>
        </div>

        <div class="subscription-toolbar">

            <div class="subscription-search">
                <i class="fas fa-search"></i>
                <input type="text" id="subscriptionSearch"
                       placeholder="Search company, code or plan...">
            </div>

            <div class="subscription-filter-group">
                <select id="subscriptionStatusFilter" class="subscription-filter">
                    <option value="">All Subscription Status</option>
                    <option value="active">Active</option>
                    <option value="expired">Expired</option>
                    <option value="suspended">Suspended</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <select id="paymentStatusFilter" class="subscription-filter">
                    <option value="">All Payment Status</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="partially_paid">Partially Paid</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>

        </div>

        <div class="subscription-table-wrap">

            <table class="subscription-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Subscription Plan</th>
                        <th>Billing Cycle</th>
                        <th>Amount</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Payment Status</th>
                        <th>Subscription Status</th>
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
                                <div class="company-name">
                                    {{ $subscription->company->company_name ?? 'Company unavailable' }}
                                </div>
                                <div class="company-code">
                                    {{ $subscription->company->company_code ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <div class="plan-name">
                                    {{ $subscription->plan->plan_name ?? 'Plan unavailable' }}
                                </div>
                                <div class="table-muted">
                                    {{ $subscription->plan->plan_code ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <span class="billing-cycle">
                                    {{ str_replace('_', ' ', $subscription->billing_cycle) }}
                                </span>
                            </td>

                            <td>
                                <span class="subscription-amount">
                                    {{ $formatPrice($subscription->subscription_amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $subscription->start_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                {{ $subscription->expiry_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                <span class="status-pill payment-{{ $subscription->payment_status }}">
                                    {{ str_replace('_', ' ', $subscription->payment_status) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-pill status-{{ $subscription->status }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="subscription-actions">

                                    <a href="{{ route('super-admin.subscriptions.records.show', $subscription) }}"
                                       class="subscription-action"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('super-admin.subscriptions.records.edit', $subscription) }}"
                                       class="subscription-action"
                                       title="Edit Subscription">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form action="{{ route('super-admin.subscriptions.records.destroy', $subscription) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this subscription?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="subscription-action delete"
                                                title="Delete Subscription">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="subscription-empty">
                                    <div class="subscription-empty-icon">
                                        <i class="fas fa-layer-group"></i>
                                    </div>
                                    <h5>No Subscriptions Assigned Yet</h5>
                                    <p>
                                        Start by assigning a subscription plan
                                        to one of your registered companies.
                                    </p>
                                    <a href="{{ route('super-admin.subscriptions.records.create') }}"
                                       class="subscription-primary-btn"
                                       style="background:#12294A;color:#fff !important;">
                                        <i class="fas fa-plus"></i>
                                        Assign First Subscription
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="subscriptionNoResults" style="display:none;">
                        <td colspan="9">
                            <div class="subscription-empty">
                                <div class="subscription-empty-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <h5>No Matching Subscriptions</h5>
                                <p>Try changing your search or filter criteria.</p>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>

        @if($subscriptions->hasPages())
            <div class="subscription-pagination">
                {{ $subscriptions->links() }}
            </div>
        @endif

    </div>

</div>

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
            const matchesSearch = row.dataset.search.includes(term);
            const matchesStatus = !status || row.dataset.status === status;
            const matchesPayment = !payment || row.dataset.payment === payment;

            const show = matchesSearch && matchesStatus && matchesPayment;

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

@endsection
