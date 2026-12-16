@extends('super-admin.layouts.app')

@section('title', 'Subscription Management')
@section('page-heading', 'Subscription Management')
@section('page-description', 'Centralized subscription, plan and billing administration.')

@section('content')

@php
    $subscriptionBase = max($totalSubscriptions, 1);

    $activePercent    = round(($activeSubscriptions / $subscriptionBase) * 100);
    $expiredPercent   = round(($expiredSubscriptions / $subscriptionBase) * 100);
    $suspendedPercent = round(($suspendedSubscriptions / $subscriptionBase) * 100);

    $otherSubscriptions = max(
        0,
        $totalSubscriptions - $activeSubscriptions - $expiredSubscriptions - $suspendedSubscriptions
    );

    $otherPercent = round(($otherSubscriptions / $subscriptionBase) * 100);

    $currencySymbol = '₹';

    /* Share of subscriptions that are active (shown on the hero) */
    $healthRate = $totalSubscriptions > 0 ? $activePercent : 0;

    /* Expiry warning helper: returns 'expired', 'soon' or null */
    $expiryState = function ($date) {
        if (!$date) {
            return null;
        }

        if ($date->isPast()) {
            return 'expired';
        }

        return $date->lte(now()->addDays(30)) ? 'soon' : null;
    };
@endphp

<style>
    .sx {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --warn:#9A6A12; --warn-soft:#FFF1D6; --violet:#6B4FA3; --violet-soft:#EEE8F8;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .sx *, .sx *::before, .sx *::after { box-sizing:border-box; }
    .sx a { text-decoration:none; }

    /* ---------- Hero ---------- */
    .sx .sx-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:18px; padding:1.6rem 2rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .sx .sx-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:330px; height:330px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .sx .sx-hero::after {
        content:""; position:absolute; left:42%; bottom:-140px; width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .sx .sx-hero > * { position:relative; z-index:1; }
    .sx .sx-hero-main { display:flex; align-items:center; gap:18px; }
    .sx .sx-hero-ico {
        width:62px; height:62px; flex:none; display:grid; place-items:center; border-radius:21px;
        background:#fff; color:var(--blue); font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .sx .sx-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .sx .sx-hero-title { margin:0 0 4px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .sx .sx-hero-sub { margin:0; max-width:540px; font-size:13.5px; color:#34527A; }
    .sx .sx-hero-side { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .sx .sx-chip { display:inline-flex; align-items:center; gap:9px; padding:10px 18px; border-radius:999px; background:#fff; color:var(--royal); font-size:12.5px; font-weight:700; box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .sx .sx-chip i { color:var(--blue); }

    /* ---------- Cards / panels ---------- */
    .sx .sx-card {
        background:#fff; border-radius:26px; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .sx .sx-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:18px 24px; border-bottom:1px solid var(--line); }
    .sx .sx-title { margin:0; display:flex; align-items:center; gap:10px; font-family:var(--f-head); font-size:1.1rem; font-weight:700; color:var(--navy); }
    .sx .sx-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .sx .sx-sub { display:block; margin-top:2px; font-family:var(--f-body); font-size:12.5px; font-weight:500; color:var(--muted); }
    .sx .sx-body { padding:22px 24px; }
    .sx .sx-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; letter-spacing:.02em; }
    .sx .sx-section { margin-bottom:1.3rem; }

    /* ---------- KPI ---------- */
    .sx .sx-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:1.3rem; }
    .sx .sx-kpi .sx-body { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding:20px 22px; }
    .sx .sx-kpi-label { margin:0 0 6px; font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); }
    .sx .sx-kpi-value { margin:0 0 6px; font-family:var(--f-head); font-size:1.7rem; font-weight:700; letter-spacing:-.01em; color:var(--navy); line-height:1.1; overflow-wrap:anywhere; }
    .sx .sx-kpi-note { font-size:12.5px; color:var(--muted); }
    .sx .sx-kpi-ico { width:44px; height:44px; flex:none; display:grid; place-items:center; border-radius:15px; background:var(--sky-lt); color:var(--blue); font-size:1.05rem; }
    .sx .sx-kpi-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .sx .sx-kpi-ico.is-warn { background:var(--warn-soft); color:var(--warn); }
    .sx .sx-kpi-ico.is-violet { background:var(--violet-soft); color:var(--violet); }

    /* ---------- Rows ---------- */
    .sx .sx-row { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1.35fr); gap:16px; }

    /* Health list */
    .sx .sx-health { list-style:none; margin:0; padding:0; }
    .sx .sx-health li { display:flex; align-items:center; gap:14px; padding:14px 0; border-bottom:1px dashed var(--line); }
    .sx .sx-health li:first-child { padding-top:0; }
    .sx .sx-health li:last-child { border-bottom:0; padding-bottom:0; }
    .sx .sx-health-ico { width:40px; height:40px; flex:none; display:grid; place-items:center; border-radius:14px; background:var(--sky-lt); color:var(--blue); }
    .sx .sx-health-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .sx .sx-health-ico.is-bad { background:var(--bad-soft); color:var(--bad); }
    .sx .sx-health-ico.is-warn { background:var(--warn-soft); color:var(--warn); }
    .sx .sx-health-text { flex:1; font-size:13.5px; font-weight:500; color:var(--muted); }
    .sx .sx-health-num { font-family:var(--f-head); font-size:1.3rem; font-weight:700; color:var(--navy); }

    /* Distribution */
    .sx .sx-stack { display:flex; height:14px; border-radius:999px; background:var(--mist); overflow:hidden; gap:2px; }
    .sx .sx-stack span { display:block; height:100%; }
    .sx .sx-stack .s-active { background:linear-gradient(90deg,var(--sky),var(--blue)); }
    .sx .sx-stack .s-expired { background:#D98A88; }
    .sx .sx-stack .s-suspended { background:#E3B766; }
    .sx .sx-stack .s-other { background:#B9C7D8; }

    .sx .sx-dist { margin-top:22px; }
    .sx .sx-dist-row { margin-bottom:18px; }
    .sx .sx-dist-row:last-child { margin-bottom:0; }
    .sx .sx-dist-info { display:flex; align-items:center; justify-content:space-between; margin-bottom:8px; font-size:13px; }
    .sx .sx-dist-label { display:flex; align-items:center; gap:9px; font-weight:600; color:var(--navy-2); }
    .sx .sx-dot { width:10px; height:10px; border-radius:50%; background:var(--blue); }
    .sx .sx-dot.d-expired { background:#D98A88; }
    .sx .sx-dot.d-suspended { background:#E3B766; }
    .sx .sx-dot.d-other { background:#B9C7D8; }
    .sx .sx-dist-value { font-weight:700; color:var(--navy); }
    .sx .sx-bar { height:8px; border-radius:999px; background:var(--mist); overflow:hidden; }
    .sx .sx-bar i { display:block; height:100%; border-radius:999px; background:linear-gradient(90deg,var(--sky),var(--blue)); }
    .sx .sx-bar i.is-expired { background:#D98A88; }
    .sx .sx-bar i.is-suspended { background:#E3B766; }
    .sx .sx-bar i.is-other { background:#B9C7D8; }
    .sx .sx-dist-foot { display:flex; justify-content:space-between; align-items:center; margin-top:20px; padding-top:16px; border-top:1px solid var(--line); font-size:13px; color:var(--muted); }
    .sx .sx-dist-foot strong { font-family:var(--f-head); font-size:1.05rem; color:var(--navy); }

    /* ---------- Tables ---------- */
    .sx .sx-wrap { overflow-x:auto; }
    .sx table.sx-table { width:100%; border-collapse:collapse; min-width:780px; }
    .sx .sx-table thead th {
        padding:14px 22px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap; text-align:left;
    }
    .sx .sx-table td { padding:15px 22px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; color:var(--navy-2); white-space:nowrap; }
    .sx .sx-table tbody tr:last-child td { border-bottom:0; }
    .sx .sx-table tbody tr:hover td { background:var(--mist); color:var(--navy-2); }
    .sx .sx-strong { display:block; font-weight:700; color:var(--navy); line-height:1.3; }
    .sx .sx-caption { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
    .sx .sx-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }
    .sx .sx-plan { display:inline-flex; align-items:center; gap:8px; font-weight:700; color:var(--royal); }
    .sx .sx-plan i { color:var(--sky); font-size:12px; }
    .sx .sx-amount { font-family:var(--f-head); font-weight:600; color:var(--navy); }
    .sx .sx-expiry-note { display:block; margin-top:3px; font-size:11.5px; font-weight:700; }
    .sx .sx-expiry-note.is-soon { color:var(--warn); }
    .sx .sx-expiry-note.is-expired { color:var(--bad); }

    /* Status badges */
    .sx .sx-status { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; text-transform:capitalize; white-space:nowrap; }
    .sx .sx-status::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .sx .sx-status.active, .sx .sx-status.completed, .sx .sx-status.paid { background:var(--ok-soft); color:var(--ok); }
    .sx .sx-status.expired, .sx .sx-status.failed { background:var(--bad-soft); color:var(--bad); }
    .sx .sx-status.suspended, .sx .sx-status.pending, .sx .sx-status.partial { background:var(--warn-soft); color:var(--warn); }
    .sx .sx-status.cancelled, .sx .sx-status.refunded { background:var(--violet-soft); color:var(--violet); }

    /* Empty */
    .sx .sx-empty { padding:46px 20px !important; text-align:center; white-space:normal !important; }
    .sx .sx-empty i { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .sx .sx-empty h6 { margin:0 0 4px; font-family:var(--f-head); font-size:1.05rem; font-weight:700; color:var(--navy); }
    .sx .sx-empty p { margin:0; font-size:13px; color:var(--muted); }

    .sx .sx-foot { padding:6px 4px 18px; font-size:12px; color:var(--muted); }

    /* ---------- Responsive ---------- */
    @media (max-width:1199.98px) {
        .sx .sx-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .sx .sx-row { grid-template-columns:1fr; }
    }
    @media (max-width:575.98px) {
        .sx .sx-hero { padding:1.2rem; }
        .sx .sx-kpis { grid-template-columns:1fr; }
    }
</style>

<div class="sx">

    {{-- ===================== HERO ===================== --}}
    <section class="sx-hero">
        <div class="sx-hero-main">
            <div class="sx-hero-ico"><i class="fas fa-credit-card"></i></div>
            <div>
                <p class="sx-crumb">ZAPCODEX Platform Control</p>
                <h2 class="sx-hero-title">Subscription Control Center</h2>
                <p class="sx-hero-sub">
                    Manage company subscriptions, plan allocation, billing performance and payment operations.
                </p>
            </div>
        </div>

        <div class="sx-hero-side">
            <span class="sx-chip"><i class="fas fa-heart-pulse"></i> {{ $healthRate }}% active</span>
            <span class="sx-chip"><i class="far fa-calendar-alt"></i> {{ now()->format('d F Y') }}</span>
        </div>
    </section>

    {{-- ===================== KPI CARDS ===================== --}}
    <section class="sx-kpis">

        <div class="sx-card sx-kpi">
            <div class="sx-body">
                <div>
                    <p class="sx-kpi-label">Subscription Plans</p>
                    <h3 class="sx-kpi-value">{{ number_format($totalPlans) }}</h3>
                    <span class="sx-kpi-note">{{ $activePlans }} currently active plans</span>
                </div>
                <span class="sx-kpi-ico"><i class="fas fa-layer-group"></i></span>
            </div>
        </div>

        <div class="sx-card sx-kpi">
            <div class="sx-body">
                <div>
                    <p class="sx-kpi-label">Registered Companies</p>
                    <h3 class="sx-kpi-value">{{ number_format($totalCompanies) }}</h3>
                    <span class="sx-kpi-note">Total companies on platform</span>
                </div>
                <span class="sx-kpi-ico is-violet"><i class="fas fa-building"></i></span>
            </div>
        </div>

        <div class="sx-card sx-kpi">
            <div class="sx-body">
                <div>
                    <p class="sx-kpi-label">Active Subscriptions</p>
                    <h3 class="sx-kpi-value">{{ number_format($activeSubscriptions) }}</h3>
                    <span class="sx-kpi-note">Out of {{ number_format($totalSubscriptions) }} total subscriptions</span>
                </div>
                <span class="sx-kpi-ico is-ok"><i class="fas fa-circle-check"></i></span>
            </div>
        </div>

        <div class="sx-card sx-kpi">
            <div class="sx-body">
                <div>
                    <p class="sx-kpi-label">Collected Revenue</p>
                    <h3 class="sx-kpi-value">{{ $currencySymbol }}{{ number_format($totalRevenue, 2) }}</h3>
                    <span class="sx-kpi-note">{{ $completedPayments }} completed transactions</span>
                </div>
                <span class="sx-kpi-ico is-warn"><i class="fas fa-wallet"></i></span>
            </div>
        </div>

    </section>

    {{-- ===================== HEALTH + DISTRIBUTION ===================== --}}
    <section class="sx-row sx-section">

        <div class="sx-card">
            <div class="sx-head">
                <h3 class="sx-title">
                    <span class="sx-title-ico"><i class="fas fa-heart-pulse"></i></span>
                    <span>
                        Operational Summary
                        <span class="sx-sub">Subscription and payment status</span>
                    </span>
                </h3>
                <span class="sx-pill">Live counts</span>
            </div>

            <div class="sx-body">
                <ul class="sx-health">
                    <li>
                        <span class="sx-health-ico is-ok"><i class="fas fa-circle-check"></i></span>
                        <span class="sx-health-text">Active Subscriptions</span>
                        <span class="sx-health-num">{{ $activeSubscriptions }}</span>
                    </li>
                    <li>
                        <span class="sx-health-ico is-bad"><i class="fas fa-calendar-xmark"></i></span>
                        <span class="sx-health-text">Expired Subscriptions</span>
                        <span class="sx-health-num">{{ $expiredSubscriptions }}</span>
                    </li>
                    <li>
                        <span class="sx-health-ico is-warn"><i class="fas fa-circle-pause"></i></span>
                        <span class="sx-health-text">Suspended Subscriptions</span>
                        <span class="sx-health-num">{{ $suspendedSubscriptions }}</span>
                    </li>
                    <li>
                        <span class="sx-health-ico"><i class="fas fa-clock"></i></span>
                        <span class="sx-health-text">Pending Payments</span>
                        <span class="sx-health-num">{{ $pendingPayments }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="sx-card">
            <div class="sx-head">
                <h3 class="sx-title">
                    <span class="sx-title-ico"><i class="fas fa-chart-pie"></i></span>
                    <span>
                        Subscription Distribution
                        <span class="sx-sub">Breakdown by current subscription status</span>
                    </span>
                </h3>
                <span class="sx-pill">{{ $totalSubscriptions }} total</span>
            </div>

            <div class="sx-body">

                {{-- Segmented overview bar --}}
                <div class="sx-stack" role="img" aria-label="Subscription status distribution">
                    @if($totalSubscriptions > 0)
                        @if($activeSubscriptions > 0)<span class="s-active" style="flex:{{ $activeSubscriptions }};" title="Active: {{ $activeSubscriptions }}"></span>@endif
                        @if($expiredSubscriptions > 0)<span class="s-expired" style="flex:{{ $expiredSubscriptions }};" title="Expired: {{ $expiredSubscriptions }}"></span>@endif
                        @if($suspendedSubscriptions > 0)<span class="s-suspended" style="flex:{{ $suspendedSubscriptions }};" title="Suspended: {{ $suspendedSubscriptions }}"></span>@endif
                        @if($otherSubscriptions > 0)<span class="s-other" style="flex:{{ $otherSubscriptions }};" title="Other: {{ $otherSubscriptions }}"></span>@endif
                    @endif
                </div>

                <div class="sx-dist">

                    <div class="sx-dist-row">
                        <div class="sx-dist-info">
                            <span class="sx-dist-label"><span class="sx-dot"></span> Active</span>
                            <span class="sx-dist-value">{{ $activeSubscriptions }} ({{ $activePercent }}%)</span>
                        </div>
                        <div class="sx-bar"><i style="width:{{ $activePercent }}%"></i></div>
                    </div>

                    <div class="sx-dist-row">
                        <div class="sx-dist-info">
                            <span class="sx-dist-label"><span class="sx-dot d-expired"></span> Expired</span>
                            <span class="sx-dist-value">{{ $expiredSubscriptions }} ({{ $expiredPercent }}%)</span>
                        </div>
                        <div class="sx-bar"><i class="is-expired" style="width:{{ $expiredPercent }}%"></i></div>
                    </div>

                    <div class="sx-dist-row">
                        <div class="sx-dist-info">
                            <span class="sx-dist-label"><span class="sx-dot d-suspended"></span> Suspended</span>
                            <span class="sx-dist-value">{{ $suspendedSubscriptions }} ({{ $suspendedPercent }}%)</span>
                        </div>
                        <div class="sx-bar"><i class="is-suspended" style="width:{{ $suspendedPercent }}%"></i></div>
                    </div>

                    <div class="sx-dist-row">
                        <div class="sx-dist-info">
                            <span class="sx-dist-label"><span class="sx-dot d-other"></span> Other</span>
                            <span class="sx-dist-value">{{ $otherSubscriptions }} ({{ $otherPercent }}%)</span>
                        </div>
                        <div class="sx-bar"><i class="is-other" style="width:{{ $otherPercent }}%"></i></div>
                    </div>

                </div>

                <div class="sx-dist-foot">
                    <span>Completed Payments</span>
                    <strong>{{ $completedPayments }}</strong>
                </div>

            </div>
        </div>

    </section>

    {{-- ===================== RECENT SUBSCRIPTIONS ===================== --}}
    <section class="sx-card sx-section">
        <div class="sx-head">
            <h3 class="sx-title">
                <span class="sx-title-ico"><i class="fas fa-file-contract"></i></span>
                <span>
                    Recent Subscriptions
                    <span class="sx-sub">Latest subscription assignments across registered companies</span>
                </span>
            </h3>
            <span class="sx-pill">Last 8 records</span>
        </div>

        <div class="sx-wrap">
            <table class="sx-table">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Subscription Plan</th>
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

                        @php $expiry = $expiryState($subscription->expiry_date); @endphp

                        <tr>
                            <td>
                                <span class="sx-strong">{{ $subscription->company->company_name ?? 'N/A' }}</span>
                                <span class="sx-caption">Company ID: {{ $subscription->central_company_id }}</span>
                            </td>

                            <td>
                                <span class="sx-plan">
                                    <i class="fas fa-layer-group"></i>
                                    {{ $subscription->plan->plan_name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>{{ ucfirst($subscription->billing_cycle) }}</td>

                            <td>
                                <span class="sx-amount">
                                    {{ $currencySymbol }}{{ number_format($subscription->subscription_amount, 2) }}
                                </span>
                            </td>

                            <td>{{ $subscription->start_date?->format('d M Y') ?? 'N/A' }}</td>

                            <td>
                                {{ $subscription->expiry_date?->format('d M Y') ?? 'N/A' }}

                                @if($expiry === 'soon')
                                    <span class="sx-expiry-note is-soon">
                                        <i class="fas fa-hourglass-half"></i>
                                        Expires {{ $subscription->expiry_date->diffForHumans() }}
                                    </span>
                                @elseif($expiry === 'expired')
                                    <span class="sx-expiry-note is-expired">
                                        <i class="fas fa-circle-exclamation"></i>
                                        Expired {{ $subscription->expiry_date->diffForHumans() }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="sx-status {{ $subscription->payment_status }}">
                                    {{ str_replace('_', ' ', $subscription->payment_status) }}
                                </span>
                            </td>

                            <td>
                                <span class="sx-status {{ $subscription->status }}">
                                    {{ $subscription->status }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="sx-empty">
                                <i class="fas fa-file-contract"></i>
                                <h6>No Subscription Records Found</h6>
                                <p>Subscription records will appear here after plans are assigned to companies.</p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===================== RECENT PAYMENTS ===================== --}}
    <section class="sx-card sx-section">
        <div class="sx-head">
            <h3 class="sx-title">
                <span class="sx-title-ico"><i class="fas fa-receipt"></i></span>
                <span>
                    Billing &amp; Payment Activity
                    <span class="sx-sub">Latest payment transactions recorded on the platform</span>
                </span>
            </h3>
            <span class="sx-pill">Last 5 transactions</span>
        </div>

        <div class="sx-wrap">
            <table class="sx-table">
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
                        <tr>
                            <td><span class="sx-code">{{ $payment->payment_reference }}</span></td>

                            <td>
                                <span class="sx-strong">{{ $payment->subscription->company->company_name ?? 'N/A' }}</span>
                            </td>

                            <td>{{ $payment->payment_date?->format('d M Y') ?? 'N/A' }}</td>

                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>

                            <td>{{ $payment->transaction_id ?: '—' }}</td>

                            <td>
                                <span class="sx-amount">
                                    {{ $currencySymbol }}{{ number_format($payment->amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="sx-status {{ $payment->status }}">
                                    {{ $payment->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="sx-empty">
                                <i class="fas fa-receipt"></i>
                                <h6>No Payment Transactions Found</h6>
                                <p>Payment records will appear here when transactions are recorded.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="sx-foot">
        <i class="fas fa-shield-halved"></i>
        ZAPCODEX Super Admin &nbsp;·&nbsp; Subscription Management
    </div>

</div>

@endsection