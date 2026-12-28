@extends('super-admin.layouts.app')

@section('title', 'Renewals & Expiry')
@section('page-heading', 'Renewals & Expiry')
@section('page-description', 'Renewal monitoring, expiry tracking and subscription continuity management.')

@section('content')

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — RENEWALS & EXPIRY
   Professional structure · single colour #255267
========================================================= */
.src {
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
    gap: 20px;
    min-width: 0;
    color: var(--text);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.src *,
.src *::before,
.src *::after { box-sizing: border-box; }

.src a { text-decoration: none; }

/* ---------- HEADER ---------- */
.src-head {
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

.src-head h2 {
    margin: 0 0 4px;
    font: 700 22px/1.2 'Outfit', system-ui, sans-serif;
    letter-spacing: -0.02em;
}

.src-head p {
    margin: 0;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.78);
}

.src-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.src-btn {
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

.src-btn.primary {
    background: #fff;
    border: 1px solid #fff;
    color: var(--side);
}

.src-btn.primary:hover {
    background: var(--pill);
    border-color: var(--pill);
    color: var(--side-dark);
}

.src-btn.ghost {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff;
}

.src-btn.ghost:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

/* ---------- SECTION ---------- */
.src-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.src-section-head h4 {
    margin: 0;
    font: 700 15px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--side);
}

.src-section-head p {
    margin: 3px 0 0;
    font-size: 12px;
    color: var(--muted);
}

/* ---------- KPI (same colour on all cards) ---------- */
.src-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.src-kpi {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 16px 18px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: var(--shadow);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.src-kpi:hover {
    border-color: #B8D4E0;
    box-shadow: 0 12px 24px -14px rgba(37, 82, 103, 0.28);
}

.src-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.src-kpi-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
}

.src-kpi-icon {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--pill);
    color: var(--side);
    font-size: 14px;
}

.src-kpi-value {
    font: 700 26px/1.15 'Outfit', system-ui, sans-serif;
    color: var(--side);
    letter-spacing: -0.02em;
}

.src-kpi-note {
    font-size: 11px;
    color: var(--muted);
}

/* ---------- CARD ---------- */
.src-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);
}

.src-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 15px 18px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.src-card-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.src-card-symbol {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--pill);
    color: var(--side);
    font-size: 15px;
}

.src-card-title h4 {
    margin: 0;
    font: 700 14.5px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--text);
}

.src-card-title p {
    margin: 3px 0 0;
    font-size: 12px;
    color: var(--muted);
}

.src-filter {
    min-height: 40px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--side);
    font-size: 13px;
    font-weight: 600;
    outline: none;
}

.src-filter:focus {
    border-color: var(--side);
    box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
}

/* ---------- TABLE ---------- */
.src-scroll {
    overflow-x: auto;
}

.src-table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
    font-size: 13px;
}

.src-table th {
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

.src-table td {
    padding: 14px 16px;
    border-bottom: 1px solid var(--line);
    color: var(--muted);
    vertical-align: middle;
}

.src-table tbody tr {
    transition: background 0.15s ease;
}

.src-table tbody tr:hover {
    background: var(--soft);
}

.src-table tbody tr:last-child td {
    border-bottom: 0;
}

.src-company {
    color: var(--text);
    font-weight: 700;
    font-size: 13px;
}

.src-subtext {
    margin-top: 3px;
    font-size: 11.5px;
    color: var(--muted);
}

.src-amount {
    color: var(--text);
    font-weight: 700;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

/* Status */
.src-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.src-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.src-status.paid    { background: #E4F3EC; color: var(--ok); }
.src-status.pending { background: #FFF4E1; color: var(--warn); }
.src-status.expired { background: #FBEAE9; color: var(--bad); }
.src-status.other   { background: var(--soft); color: var(--muted); }

.src-days {
    font-weight: 700;
    white-space: nowrap;
    color: var(--ok);
}

.src-days.urgent {
    color: var(--bad);
}

/* Action */
.src-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 12px;
    border: 1px solid #C5DCE3;
    border-radius: 8px;
    background: var(--soft);
    color: var(--side);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    transition: background 0.15s ease, color 0.15s ease;
}

.src-action:hover {
    background: var(--pill);
    color: var(--side-dark);
}

/* Empty */
.src-empty {
    padding: 40px 20px !important;
    text-align: center;
    color: var(--muted);
}

.src-empty strong {
    display: block;
    margin-bottom: 5px;
    color: var(--text);
    font-size: 14px;
}

/* Pagination */
.src-pagination {
    padding: 14px 18px;
    border-top: 1px solid var(--line);
    background: #F8FBFD;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
    .src-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .src-head {
        padding: 18px;
        border-radius: 14px;
    }
    .src-head h2 { font-size: 19px; }
    .src-kpis { grid-template-columns: 1fr; }
    .src-card-head { align-items: flex-start; }
}
</style>
@endpush

<div class="src">

    {{-- HEADER --}}
    <header class="src-head">
        <div>
            <h2>Subscription Lifecycle Management</h2>
            <p>Renewal monitoring, expiry tracking and subscription continuity management.</p>
        </div>
        <div class="src-actions">
            <a href="{{ route('super-admin.subscriptions.records.index') }}" class="src-btn primary">
                <i class="fas fa-file-contract"></i> All Subscriptions
            </a>
            <a href="{{ route('super-admin.billing.payments.index') }}" class="src-btn ghost">
                <i class="fas fa-money-bill-transfer"></i> Billing &amp; Payments
            </a>
        </div>
    </header>

    {{-- KPI OVERVIEW — all same colour --}}
    <section>
        <div class="src-section-head" style="margin-bottom:12px;">
            <div>
                <h4>Renewal Overview</h4>
                <p>Current subscription lifecycle summary</p>
            </div>
        </div>

        <div class="src-kpis">
            <div class="src-kpi">
                <div class="src-kpi-top">
                    <span class="src-kpi-label">Total Renewals</span>
                    <span class="src-kpi-icon"><i class="fas fa-rotate"></i></span>
                </div>
                <div class="src-kpi-value">{{ number_format($totalRenewals) }}</div>
                <div class="src-kpi-note">Recorded renewal transactions</div>
            </div>

            <div class="src-kpi">
                <div class="src-kpi-top">
                    <span class="src-kpi-label">Upcoming Renewals</span>
                    <span class="src-kpi-icon"><i class="fas fa-clock"></i></span>
                </div>
                <div class="src-kpi-value">{{ number_format($upcomingRenewalsCount) }}</div>
                <div class="src-kpi-note">Expiring within selected period</div>
            </div>

            <div class="src-kpi">
                <div class="src-kpi-top">
                    <span class="src-kpi-label">Expired Subscriptions</span>
                    <span class="src-kpi-icon"><i class="fas fa-circle-exclamation"></i></span>
                </div>
                <div class="src-kpi-value">{{ number_format($expiredSubscriptionsCount) }}</div>
                <div class="src-kpi-note">Subscriptions requiring attention</div>
            </div>

            <div class="src-kpi">
                <div class="src-kpi-top">
                    <span class="src-kpi-label">Overdue Payments</span>
                    <span class="src-kpi-icon"><i class="fas fa-indian-rupee-sign"></i></span>
                </div>
                <div class="src-kpi-value">{{ number_format($overduePaymentsCount) }}</div>
                <div class="src-kpi-note">Marked with overdue payment</div>
            </div>
        </div>
    </section>

    {{-- UPCOMING RENEWALS --}}
    <section>
        <div class="src-section-head" style="margin-bottom:12px;">
            <div>
                <h4>Renewal Monitoring</h4>
                <p>Track companies approaching their subscription expiry dates.</p>
            </div>
        </div>

        <div class="src-card">
            <div class="src-card-head">
                <div class="src-card-title">
                    <div class="src-card-symbol"><i class="fas fa-rotate"></i></div>
                    <div>
                        <h4>Upcoming Renewal Pipeline</h4>
                        <p>Active subscriptions requiring renewal monitoring</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('super-admin.subscriptions.renewals.index') }}">
                    <select name="days" class="src-filter" onchange="this.form.submit()">
                        <option value="7" {{ $days == 7 ? 'selected' : '' }}>Next 7 Days</option>
                        <option value="15" {{ $days == 15 ? 'selected' : '' }}>Next 15 Days</option>
                        <option value="30" {{ $days == 30 ? 'selected' : '' }}>Next 30 Days</option>
                    </select>
                </form>
            </div>

            <div class="src-scroll">
                <table class="src-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Subscription Plan</th>
                            <th>Billing Cycle</th>
                            <th>Expiry Date</th>
                            <th>Days Remaining</th>
                            <th>Subscription Amount</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingRenewals as $subscription)
                            @php
                                $remainingDays = now()->startOfDay()
                                    ->diffInDays($subscription->expiry_date, false);
                            @endphp
                            <tr>
                                <td>
                                    <div class="src-company">
                                        {{ $subscription->company->company_name ?? 'Unavailable' }}
                                    </div>
                                    <div class="src-subtext">Subscription #{{ $subscription->id }}</div>
                                </td>
                                <td>{{ $subscription->plan->plan_name ?? 'Unavailable' }}</td>
                                <td>{{ ucfirst($subscription->billing_cycle) }}</td>
                                <td>{{ $subscription->expiry_date->format('d M Y') }}</td>
                                <td>
                                    <span class="src-days {{ $remainingDays <= 7 ? 'urgent' : '' }}">
                                        {{ $remainingDays == 0 ? 'Today' : $remainingDays . ' days' }}
                                    </span>
                                </td>
                                <td class="src-amount">
                                    ₹{{ number_format((float) $subscription->subscription_amount, 2) }}
                                </td>
                                <td>
                                    @php
                                        $paymentClass = $subscription->payment_status === 'paid'
                                            ? 'paid'
                                            : ($subscription->payment_status === 'pending' ? 'pending' : 'other');
                                    @endphp
                                    <span class="src-status {{ $paymentClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $subscription->payment_status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('super-admin.subscriptions.records.edit', $subscription->id) }}"
                                       class="src-action">
                                        <i class="fas fa-pen"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="src-empty">
                                    <strong>No Upcoming Renewals</strong>
                                    No active subscriptions are expiring in this selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($upcomingRenewals->hasPages())
                <div class="src-pagination">
                    {{ $upcomingRenewals->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- EXPIRED SUBSCRIPTIONS --}}
    <section>
        <div class="src-section-head" style="margin-bottom:12px;">
            <div>
                <h4>Expiry Management</h4>
                <p>Review subscriptions that have passed their expiry date.</p>
            </div>
        </div>

        <div class="src-card">
            <div class="src-card-head">
                <div class="src-card-title">
                    <div class="src-card-symbol"><i class="fas fa-circle-exclamation"></i></div>
                    <div>
                        <h4>Expired Subscription Register</h4>
                        <p>Review expired accounts and manage subscription records.</p>
                    </div>
                </div>
            </div>

            <div class="src-scroll">
                <table class="src-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Current Plan</th>
                            <th>Billing Cycle</th>
                            <th>Expiry Date</th>
                            <th>Subscription Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expiredSubscriptions as $subscription)
                            <tr>
                                <td>
                                    <div class="src-company">
                                        {{ $subscription->company->company_name ?? 'Unavailable' }}
                                    </div>
                                    <div class="src-subtext">Subscription #{{ $subscription->id }}</div>
                                </td>
                                <td>{{ $subscription->plan->plan_name ?? 'Unavailable' }}</td>
                                <td>{{ ucfirst($subscription->billing_cycle) }}</td>
                                <td>{{ $subscription->expiry_date->format('d M Y') }}</td>
                                <td class="src-amount">
                                    ₹{{ number_format((float) $subscription->subscription_amount, 2) }}
                                </td>
                                <td><span class="src-status expired">Expired</span></td>
                                <td>
                                    <a href="{{ route('super-admin.subscriptions.records.edit', $subscription->id) }}"
                                       class="src-action">
                                        <i class="fas fa-pen"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="src-empty">
                                    <strong>No Expired Subscriptions</strong>
                                    There are currently no expired subscription records.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expiredSubscriptions->hasPages())
                <div class="src-pagination">
                    {{ $expiredSubscriptions->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- RENEWAL HISTORY --}}
    <section>
        <div class="src-section-head" style="margin-bottom:12px;">
            <div>
                <h4>Subscription Activity</h4>
                <p>Historical record of completed subscription renewals.</p>
            </div>
        </div>

        <div class="src-card">
            <div class="src-card-head">
                <div class="src-card-title">
                    <div class="src-card-symbol"><i class="fas fa-clock-rotate-left"></i></div>
                    <div>
                        <h4>Renewal History</h4>
                        <p>Previously recorded renewal transactions</p>
                    </div>
                </div>
            </div>

            <div class="src-scroll">
                <table class="src-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Previous Plan</th>
                            <th>New Plan</th>
                            <th>Previous Expiry</th>
                            <th>New Expiry</th>
                            <th>Renewal Amount</th>
                            <th>Recorded On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($renewalHistory as $history)
                            <tr>
                                <td>
                                    <div class="src-company">
                                        {{ $history->company->company_name ?? 'Unavailable' }}
                                    </div>
                                </td>
                                <td>{{ $history->previousPlan->plan_name ?? '—' }}</td>
                                <td>{{ $history->newPlan->plan_name ?? '—' }}</td>
                                <td>
                                    {{ $history->previous_expiry_date
                                        ? $history->previous_expiry_date->format('d M Y')
                                        : '—' }}
                                </td>
                                <td>
                                    {{ $history->new_expiry_date
                                        ? $history->new_expiry_date->format('d M Y')
                                        : '—' }}
                                </td>
                                <td class="src-amount">
                                    ₹{{ number_format((float) $history->amount, 2) }}
                                </td>
                                <td>{{ $history->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="src-empty">
                                    <strong>No Renewal Activity Yet</strong>
                                    Renewal history will appear here when subscription renewals are recorded.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($renewalHistory->hasPages())
                <div class="src-pagination">
                    {{ $renewalHistory->links() }}
                </div>
            @endif
        </div>
    </section>

</div>

@endsection