
@extends('super-admin.layouts.app')

@section('title', 'Subscription Management')
@section('page-heading', 'Subscription Management')
@section('page-description', 'Manage company subscriptions, plans, renewals and payments.')

@section('content')

@php
    $currencySymbol = '₹';

    $expiryState = function ($date) {
        if (!$date) return null;

        if ($date->lt(now()->startOfDay())) return 'expired';

        return $date->lte(now()->addDays(30)) ? 'soon' : null;
    };
@endphp

<style>
    .sub-dashboard {
        --navy:#12294A;
        --navy2:#17375C;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --light:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#71839B;
        --line:#E5ECF4;
        --green:#27845C;
        --green-bg:#E7F5ED;
        --amber:#9A6A12;
        --amber-bg:#FFF4DF;
        --red:#BD514E;
        --red-bg:#FCECEB;

        color:var(--navy2);
        font-family:'DM Sans',sans-serif;
    }

    .sub-dashboard * {
        box-sizing:border-box;
    }

    .sub-dashboard a {
        text-decoration:none;
    }

    /* PAGE HEADER */
    .sub-dashboard .sd-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:18px;
        flex-wrap:wrap;
        padding:23px 25px;
        margin-bottom:20px;
        border:1px solid #D9E6F3;
        border-radius:16px;
        background:linear-gradient(115deg,#EEF4FB,#DCE8F4);
    }

    .sub-dashboard .sd-heading {
        display:flex;
        align-items:center;
        gap:15px;
    }

    .sub-dashboard .sd-heading-icon {
        width:49px;
        height:49px;
        display:grid;
        place-items:center;
        border-radius:13px;
        background:#fff;
        color:var(--blue);
        font-size:20px;
        flex:none;
    }

    .sub-dashboard .sd-eyebrow {
        margin:0 0 4px;
        color:var(--blue);
        font-size:10px;
        font-weight:800;
        letter-spacing:1.4px;
        text-transform:uppercase;
    }

    .sub-dashboard .sd-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:23px;
        font-weight:700;
    }

    .sub-dashboard .sd-description {
        margin:4px 0 0;
        color:#5F7592;
        font-size:12px;
    }

    .sub-dashboard .sd-date {
        color:var(--navy2);
        font-size:12px;
        font-weight:700;
        background:#fff;
        border:1px solid #DCE8F4;
        border-radius:9px;
        padding:10px 13px;
    }

    /* KPI CARDS */
    .sub-dashboard .sd-kpis {
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:14px;
        margin-bottom:18px;
    }

    .sub-dashboard .sd-kpi {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:10px;
        min-width:0;
        padding:18px;
        background:#fff;
        border:1px solid var(--line);
        border-radius:14px;
        box-shadow:0 2px 8px rgba(18,41,74,.035);
        transition:all .25s ease;
    }

    .sub-dashboard .sd-kpi:hover {
        transform:translateY(-4px);
        border-color:#B9D0EA;
        box-shadow:0 10px 24px rgba(18,41,74,.09);
    }

    .sub-dashboard .sd-kpi-label {
        margin:0 0 7px;
        color:var(--muted);
        font-size:10px;
        font-weight:800;
        letter-spacing:.55px;
        text-transform:uppercase;
    }

    .sub-dashboard .sd-kpi-value {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:27px;
        font-weight:700;
        line-height:1.15;
    }

    .sub-dashboard .sd-kpi-note {
        display:block;
        margin-top:5px;
        color:var(--muted);
        font-size:10.5px;
    }

    .sub-dashboard .sd-kpi-icon {
        width:43px;
        height:43px;
        display:grid;
        place-items:center;
        flex:none;
        border-radius:12px;
        background:var(--mist);
        color:var(--blue);
        font-size:17px;
        transition:transform .25s ease;
    }

    .sub-dashboard .sd-kpi:hover .sd-kpi-icon {
        transform:scale(1.09);
    }

    .sub-dashboard .sd-kpi-icon.green {
        background:var(--green-bg);
        color:var(--green);
    }

    .sub-dashboard .sd-kpi-icon.amber {
        background:var(--amber-bg);
        color:var(--amber);
    }

    .sub-dashboard .sd-kpi-icon.red {
        background:var(--red-bg);
        color:var(--red);
    }

    /* FINANCIAL SUMMARY */
    .sub-dashboard .sd-finance {
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:0;
        margin-bottom:20px;
        padding:16px 20px;
        background:#fff;
        border:1px solid var(--line);
        border-radius:14px;
        box-shadow:0 2px 8px rgba(18,41,74,.025);
    }

    .sub-dashboard .sd-finance-item {
        padding:2px 20px;
        border-right:1px solid var(--line);
    }

    .sub-dashboard .sd-finance-item:first-child {
        padding-left:0;
    }

    .sub-dashboard .sd-finance-item:last-child {
        border-right:0;
    }

    .sub-dashboard .sd-finance-label {
        color:var(--muted);
        font-size:10px;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .sub-dashboard .sd-finance-value {
        display:block;
        margin-top:5px;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:20px;
        font-weight:700;
    }

    /* DATA TABLE CARDS */
    .sub-dashboard .sd-card {
        margin-bottom:18px;
        overflow:hidden;
        background:#fff;
        border:1px solid var(--line);
        border-radius:15px;
        box-shadow:0 2px 8px rgba(18,41,74,.025);
        transition:all .25s ease;
    }

    .sub-dashboard .sd-card:hover {
        transform:translateY(-3px);
        border-color:#C5D8EC;
        box-shadow:0 10px 25px rgba(18,41,74,.075);
    }

    .sub-dashboard .sd-card-head {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
        padding:17px 20px;
        border-bottom:1px solid var(--line);
    }

    .sub-dashboard .sd-card-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:16px;
        font-weight:700;
    }

    .sub-dashboard .sd-card-description {
        margin:4px 0 0;
        color:var(--muted);
        font-size:11px;
    }

    .sub-dashboard .sd-count {
        padding:6px 11px;
        border-radius:20px;
        background:var(--mist);
        color:var(--blue);
        font-size:10px;
        font-weight:800;
    }

    /* TABLES */
    .sub-dashboard .sd-table-wrap {
        width:100%;
        overflow-x:auto;
    }

    .sub-dashboard table {
        width:100%;
        min-width:760px;
        border-collapse:collapse;
    }

    .sub-dashboard th {
        padding:12px 17px;
        background:#F7F9FC;
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:10px;
        font-weight:800;
        letter-spacing:.55px;
        text-align:left;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .sub-dashboard td {
        padding:14px 17px;
        border-bottom:1px solid #EDF1F6;
        color:var(--navy2);
        font-size:12px;
        vertical-align:middle;
        white-space:nowrap;
    }

    .sub-dashboard tbody tr:last-child td {
        border-bottom:0;
    }

    .sub-dashboard tbody tr td {
        transition:background-color .18s ease;
    }

    .sub-dashboard tbody tr:hover td {
        background:#F3F7FC;
    }

    .sub-dashboard .sd-company {
        display:block;
        color:var(--navy);
        font-weight:700;
    }

    .sub-dashboard .sd-caption {
        display:block;
        margin-top:4px;
        color:var(--muted);
        font-size:10px;
    }

    .sub-dashboard .sd-amount {
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-weight:700;
    }

    /* STATUS BADGES */
    .sub-dashboard .sd-status {
        display:inline-flex;
        align-items:center;
        padding:5px 9px;
        border-radius:20px;
        background:var(--mist);
        color:var(--blue);
        font-size:10px;
        font-weight:800;
        text-transform:capitalize;
    }

    .sub-dashboard .sd-status.active,
    .sub-dashboard .sd-status.completed,
    .sub-dashboard .sd-status.paid {
        background:var(--green-bg);
        color:var(--green);
    }

    .sub-dashboard .sd-status.expired,
    .sub-dashboard .sd-status.failed {
        background:var(--red-bg);
        color:var(--red);
    }

    .sub-dashboard .sd-status.suspended,
    .sub-dashboard .sd-status.pending,
    .sub-dashboard .sd-status.overdue,
    .sub-dashboard .sd-status.soon {
        background:var(--amber-bg);
        color:var(--amber);
    }

    .sub-dashboard .sd-status.cancelled,
    .sub-dashboard .sd-status.refunded {
        background:#F0EBF8;
        color:#7658A7;
    }

    /* EMPTY STATE */
    .sub-dashboard .sd-empty {
        padding:35px 15px!important;
        text-align:center;
        white-space:normal;
    }

    .sub-dashboard .sd-empty i {
        display:block;
        margin-bottom:9px;
        color:var(--sky);
        font-size:25px;
    }

    .sub-dashboard .sd-empty strong {
        display:block;
        color:var(--navy);
        font-size:13px;
    }

    .sub-dashboard .sd-empty span {
        display:block;
        margin-top:5px;
        color:var(--muted);
        font-size:11px;
    }

    /* FOOTER */
    .sub-dashboard .sd-footer {
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:10px;
        padding:0 2px 12px;
        color:var(--muted);
        font-size:10px;
    }

    .sub-dashboard .sd-footer a {
        color:var(--blue);
        font-weight:700;
    }

    /* RESPONSIVE */
    @media(max-width:1050px) {
        .sub-dashboard .sd-kpis {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:600px) {
        .sub-dashboard .sd-header {
            padding:17px;
        }

        .sub-dashboard .sd-title {
            font-size:20px;
        }

        .sub-dashboard .sd-kpis {
            gap:9px;
        }

        .sub-dashboard .sd-kpi {
            padding:13px;
        }

        .sub-dashboard .sd-kpi-value {
            font-size:22px;
        }

        .sub-dashboard .sd-kpi-icon {
            width:35px;
            height:35px;
        }

        .sub-dashboard .sd-finance {
            padding:13px;
        }

        .sub-dashboard .sd-finance-item {
            padding:2px 9px;
        }

        .sub-dashboard .sd-finance-value {
            font-size:15px;
        }
    }

    /* ACCESSIBILITY */
    @media(prefers-reduced-motion:reduce) {
        .sub-dashboard *,
        .sub-dashboard *::before,
        .sub-dashboard *::after {
            transition:none !important;
            animation:none !important;
        }

        .sub-dashboard .sd-kpi:hover,
        .sub-dashboard .sd-card:hover {
            transform:none;
        }
    }
</style>

<div class="sub-dashboard">

    {{-- PAGE HEADER --}}
    <section class="sd-header">
        <div class="sd-heading">
            <div class="sd-heading-icon">
                <i class="fas fa-file-contract"></i>
            </div>

            <div>
                <p class="sd-eyebrow">ZAPCODEX / PLATFORM MANAGEMENT</p>
                <h2 class="sd-title">Subscription Management</h2>
                <p class="sd-description">
                    Manage company plans, subscription status and billing activity.
                </p>
            </div>
        </div>

        <div class="sd-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->format('d M Y') }}
        </div>
    </section>

    {{-- SUBSCRIPTION OVERVIEW --}}
    <section class="sd-kpis">

        <div class="sd-kpi">
            <div>
                <p class="sd-kpi-label">Total Subscriptions</p>
                <h3 class="sd-kpi-value">
                    {{ number_format($totalSubscriptions) }}
                </h3>
                <span class="sd-kpi-note">All subscription records</span>
            </div>
            <span class="sd-kpi-icon">
                <i class="fas fa-file-contract"></i>
            </span>
        </div>

        <div class="sd-kpi">
            <div>
                <p class="sd-kpi-label">Active Subscriptions</p>
                <h3 class="sd-kpi-value">
                    {{ number_format($activeSubscriptions) }}
                </h3>
                <span class="sd-kpi-note">Currently active</span>
            </div>
            <span class="sd-kpi-icon green">
                <i class="fas fa-circle-check"></i>
            </span>
        </div>

        <div class="sd-kpi">
            <div>
                <p class="sd-kpi-label">Expiring in 30 Days</p>
                <h3 class="sd-kpi-value">
                    {{ number_format($expiringInThirtyDays) }}
                </h3>
                <span class="sd-kpi-note">Upcoming renewals</span>
            </div>
            <span class="sd-kpi-icon amber">
                <i class="fas fa-hourglass-half"></i>
            </span>
        </div>

        <div class="sd-kpi">
            <div>
                <p class="sd-kpi-label">Expired Subscriptions</p>
                <h3 class="sd-kpi-value">
                    {{ number_format($expiredSubscriptions) }}
                </h3>
                <span class="sd-kpi-note">Require attention</span>
            </div>
            <span class="sd-kpi-icon red">
                <i class="fas fa-calendar-xmark"></i>
            </span>
        </div>

    </section>

    {{-- FINANCIAL SUMMARY --}}
    <section class="sd-finance">

        <div class="sd-finance-item">
            <span class="sd-finance-label">Total Revenue Collected</span>
            <strong class="sd-finance-value">
                {{ $currencySymbol }}{{ number_format($totalRevenue, 2) }}
            </strong>
        </div>

        <div class="sd-finance-item">
            <span class="sd-finance-label">Revenue This Month</span>
            <strong class="sd-finance-value">
                {{ $currencySymbol }}{{ number_format($monthlyRevenue, 2) }}
            </strong>
        </div>

        <div class="sd-finance-item">
            <span class="sd-finance-label">Overdue Payments</span>
            <strong class="sd-finance-value">
                {{ number_format($overduePayments) }}
            </strong>
        </div>

    </section>

    {{-- RECENT SUBSCRIPTIONS --}}
    <section class="sd-card">

        <div class="sd-card-head">
            <div>
                <h3 class="sd-card-title">Recent Subscriptions</h3>
                <p class="sd-card-description">
                    Latest subscription assignments across registered companies.
                </p>
            </div>

            <span class="sd-count">Latest 8 records</span>
        </div>

        <div class="sd-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Plan</th>
                        <th>Billing Cycle</th>
                        <th>Amount</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentSubscriptions as $subscription)
                        @php
                            $expiry = $expiryState($subscription->expiry_date);
                            $paymentStatus = $subscription->payment_status ?? 'pending';
                            $subscriptionStatus = $subscription->status ?? 'unknown';
                        @endphp

                        <tr>
                            <td>
                                <span class="sd-company">
                                    {{ $subscription->company->company_name ?? 'N/A' }}
                                </span>
                                <span class="sd-caption">
                                    Company ID: {{ $subscription->central_company_id }}
                                </span>
                            </td>

                            <td>
                                {{ $subscription->plan->plan_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst($subscription->billing_cycle ?? 'N/A') }}
                            </td>

                            <td>
                                <span class="sd-amount">
                                    {{ $currencySymbol }}{{ number_format($subscription->subscription_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                {{ $subscription->start_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $subscription->expiry_date?->format('d M Y') ?? 'N/A' }}

                                @if($expiry === 'soon')
                                    <span class="sd-caption">
                                        {{ $subscription->expiry_date->diffForHumans() }}
                                    </span>
                                @elseif($expiry === 'expired')
                                    <span class="sd-caption">
                                        {{ $subscription->expiry_date->diffForHumans() }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="sd-status {{ $paymentStatus }}">
                                    {{ str_replace('_', ' ', $paymentStatus) }}
                                </span>
                            </td>

                            <td>
                                <span class="sd-status {{ $subscriptionStatus }}">
                                    {{ str_replace('_', ' ', $subscriptionStatus) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="sd-empty">
                                <i class="fas fa-file-contract"></i>
                                <strong>No Subscription Records Found</strong>
                                <span>
                                    Subscription records will appear here after plans are assigned.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    {{-- RECENT PAYMENTS --}}
    <section class="sd-card">

        <div class="sd-card-head">
            <div>
                <h3 class="sd-card-title">Recent Payment Activity</h3>
                <p class="sd-card-description">
                    Latest recorded subscription payment transactions.
                </p>
            </div>

            <span class="sd-count">Latest 5 transactions</span>
        </div>

        <div class="sd-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Payment Reference</th>
                        <th>Company</th>
                        <th>Payment Date</th>
                        <th>Payment Method</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentPayments as $payment)
                        @php
                            $paymentStatus = $payment->status ?? 'pending';
                        @endphp

                        <tr>
                            <td>
                                <strong>
                                    {{ $payment->payment_reference ?: 'N/A' }}
                                </strong>
                            </td>

                            <td>
                                <span class="sd-company">
                                    {{ $payment->subscription->company->company_name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'N/A')) }}
                            </td>

                            <td>
                                {{ $payment->transaction_id ?: '—' }}
                            </td>

                            <td>
                                <span class="sd-amount">
                                    {{ $currencySymbol }}{{ number_format($payment->amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="sd-status {{ $paymentStatus }}">
                                    {{ str_replace('_', ' ', $paymentStatus) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="sd-empty">
                                <i class="fas fa-receipt"></i>
                                <strong>No Payment Transactions Found</strong>
                                <span>
                                    Payment records will appear here when transactions are recorded.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    {{-- FOOTER --}}
    <div class="sd-footer">
        <span>
            <i class="fas fa-shield-halved"></i>
            ZAPCODEX Super Admin · Subscription Management
        </span>

        <a href="{{ route('super-admin.subscriptions.records.index') }}">
            View all subscriptions <i class="fas fa-arrow-right"></i>
        </a>
    </div>

</div>

@endsection
