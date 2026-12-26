
@extends('super-admin.layouts.app')

@section('title', 'Renewals & Expiry')

@section('content')

<style>
    .src-page {
        font-family: 'DM Sans', sans-serif;
        color: #17375C;
    }

    .src-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .src-header {
        background: linear-gradient(115deg, #12294A 0%, #24507F 100%);
        border-radius: 15px;
        padding: 27px 30px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 22px;
    }

    .src-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .src-header p {
        color: #DCE8F4;
        font-size: 13px;
        margin: 0;
    }

    .src-header-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .src-header-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        background: #fff;
        color: #17375C;
    }

    .src-header-btn.secondary {
        background: rgba(255,255,255,.12);
        color: #fff;
        border: 1px solid rgba(255,255,255,.3);
    }

    /* SECTION TITLES */
    .src-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 25px 0 13px;
    }

    .src-section-heading h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: #17375C;
        margin: 0;
    }

    .src-section-heading p {
        color: #8292A7;
        font-size: 12px;
        margin: 4px 0 0;
    }

    /* KPI GRID */
    .src-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .src-kpi {
        background: #fff;
        border: 1px solid #DFE8F3;
        border-radius: 12px;
        padding: 18px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(18,41,74,.035);
        position: relative;
        overflow: hidden;
    }

    .src-kpi::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #3F73AD;
    }

    .src-kpi.warning::before {
        background: #D99A27;
    }

    .src-kpi.danger::before {
        background: #D9534F;
    }

    .src-kpi.success::before {
        background: #32966B;
    }

    .src-kpi-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .src-kpi-label {
        color: #71839A;
        font-size: 12px;
        font-weight: 600;
    }

    .src-kpi-icon {
        height: 34px;
        width: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAF2FB;
        color: #24507F;
        font-size: 15px;
        font-weight: 700;
    }

    .src-kpi.warning .src-kpi-icon {
        background: #FFF4DC;
        color: #A46D08;
    }

    .src-kpi.danger .src-kpi-icon {
        background: #FDECEC;
        color: #B42318;
    }

    .src-kpi.success .src-kpi-icon {
        background: #E8F5ED;
        color: #187344;
    }

    .src-kpi-value {
        font-family: 'Outfit', sans-serif;
        font-size: 29px;
        line-height: 1.2;
        font-weight: 700;
        color: #12294A;
        margin-top: 13px;
    }

    .src-kpi-note {
        font-size: 11px;
        color: #8292A7;
        margin-top: 5px;
    }

    /* PANELS */
    .src-panel {
        background: #fff;
        border: 1px solid #DFE8F3;
        border-radius: 13px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(18,41,74,.025);
    }

    .src-panel-header {
        padding: 17px 20px;
        border-bottom: 1px solid #E8EEF6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .src-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .src-panel-symbol {
        height: 36px;
        width: 36px;
        border-radius: 9px;
        background: #EAF2FB;
        color: #24507F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        font-weight: 700;
    }

    .src-panel-title h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: #17375C;
    }

    .src-panel-title p {
        font-size: 11px;
        color: #8292A7;
        margin: 3px 0 0;
    }

    /* FILTERS */
    .src-filter {
        border: 1px solid #DCE5F0;
        border-radius: 8px;
        padding: 9px 12px;
        color: #24507F;
        background: #fff;
        font-size: 12px;
        min-width: 135px;
        outline: none;
    }

    .src-filter:focus {
        border-color: #3F73AD;
    }

    /* TABLES */
    .src-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .src-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .src-table th {
        background: #F3F7FC;
        color: #637890;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .45px;
        font-weight: 700;
        padding: 13px 16px;
        text-align: left;
        white-space: nowrap;
    }

    .src-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #EDF1F6;
        font-size: 12px;
        color: #405B79;
        vertical-align: middle;
    }

    .src-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .src-table tbody tr:hover td {
        background: #FAFCFF;
    }

    .src-company {
        color: #17375C;
        font-weight: 700;
        font-size: 12px;
    }

    .src-subtext {
        color: #91A0B2;
        font-size: 10px;
        margin-top: 4px;
    }

    .src-amount {
        color: #17375C;
        font-weight: 700;
        white-space: nowrap;
    }

    /* STATUS */
    .src-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .src-status.upcoming {
        color: #946200;
        background: #FFF3D6;
    }

    .src-status.expired {
        color: #B42318;
        background: #FDEAEA;
    }

    .src-status.paid {
        color: #187344;
        background: #E8F5ED;
    }

    .src-status.pending {
        color: #946200;
        background: #FFF3D6;
    }

    .src-status.other {
        color: #536B85;
        background: #EDF2F7;
    }

    .src-days {
        font-weight: 700;
        white-space: nowrap;
        color: #187344;
    }

    .src-days.urgent {
        color: #B42318;
    }

    /* ACTIONS */
    .src-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #DCE8F4;
        border-radius: 7px;
        background: #F2F7FD;
        color: #24507F;
        padding: 7px 11px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .src-action:hover {
        background: #DCE8F4;
        color: #12294A;
    }

    /* EMPTY STATE */
    .src-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #8292A7 !important;
    }

    .src-empty strong {
        display: block;
        color: #526B86;
        margin-bottom: 5px;
    }

    /* PAGINATION */
    .src-pagination {
        padding: 14px 18px;
        border-top: 1px solid #EDF1F6;
    }

    .src-pagination nav p {
        font-size: 11px;
    }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .src-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .src-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 21px;
        }

        .src-kpi-grid {
            grid-template-columns: 1fr;
        }

        .src-section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .src-panel-header {
            align-items: flex-start;
        }
    }
</style>

<div class="src-page">

    {{-- PAGE HEADER --}}
    <div class="src-header">
        <div>
            <h2>Subscription Lifecycle Management</h2>
            <p>Renewal monitoring, expiry tracking and subscription continuity management.</p>
        </div>

        <div class="src-header-actions">
            <a href="{{ route('super-admin.subscriptions.records.index') }}"
               class="src-header-btn">
                All Subscriptions
            </a>

            <a href="{{ route('super-admin.billing.payments.index') }}"
               class="src-header-btn secondary">
                Billing & Payments
            </a>
        </div>
    </div>

    {{-- OVERVIEW --}}
    <div class="src-section-heading">
        <div>
            <h4>Renewal Overview</h4>
            <p>Current subscription lifecycle summary</p>
        </div>
    </div>

    <div class="src-kpi-grid">

        <div class="src-kpi">
            <div class="src-kpi-top">
                <span class="src-kpi-label">Total Renewals</span>
                <span class="src-kpi-icon">↻</span>
            </div>
            <div class="src-kpi-value">{{ number_format($totalRenewals) }}</div>
            <div class="src-kpi-note">Recorded renewal transactions</div>
        </div>

        <div class="src-kpi warning">
            <div class="src-kpi-top">
                <span class="src-kpi-label">Upcoming Renewals</span>
                <span class="src-kpi-icon">◷</span>
            </div>
            <div class="src-kpi-value">{{ number_format($upcomingRenewalsCount) }}</div>
            <div class="src-kpi-note">Active subscriptions expiring within 30 days</div>
        </div>

        <div class="src-kpi danger">
            <div class="src-kpi-top">
                <span class="src-kpi-label">Expired Subscriptions</span>
                <span class="src-kpi-icon">!</span>
            </div>
            <div class="src-kpi-value">{{ number_format($expiredSubscriptionsCount) }}</div>
            <div class="src-kpi-note">Subscriptions requiring attention</div>
        </div>

        <div class="src-kpi success">
            <div class="src-kpi-top">
                <span class="src-kpi-label">Overdue Payments</span>
                <span class="src-kpi-icon">₹</span>
            </div>
            <div class="src-kpi-value">{{ number_format($overduePaymentsCount) }}</div>
            <div class="src-kpi-note">Subscriptions marked with overdue payment</div>
        </div>

    </div>

    {{-- UPCOMING RENEWALS --}}
    <div class="src-section-heading">
        <div>
            <h4>Renewal Monitoring</h4>
            <p>Track companies approaching their subscription expiry dates.</p>
        </div>
    </div>

    <div class="src-panel">

        <div class="src-panel-header">
            <div class="src-panel-title">
                <div class="src-panel-symbol">↻</div>
                <div>
                    <h4>Upcoming Renewal Pipeline</h4>
                    <p>Active subscriptions requiring renewal monitoring</p>
                </div>
            </div>

            <form method="GET"
                  action="{{ route('super-admin.subscriptions.renewals.index') }}">

                <select name="days"
                        class="src-filter"
                        onchange="this.form.submit()">

                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>
                        Next 7 Days
                    </option>

                    <option value="15" {{ $days == 15 ? 'selected' : '' }}>
                        Next 15 Days
                    </option>

                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>
                        Next 30 Days
                    </option>

                </select>
            </form>
        </div>

        <div class="src-table-wrap">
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
                                <div class="src-subtext">
                                    Subscription #{{ $subscription->id }}
                                </div>
                            </td>

                            <td>
                                {{ $subscription->plan->plan_name ?? 'Unavailable' }}
                            </td>

                            <td>
                                {{ ucfirst($subscription->billing_cycle) }}
                            </td>

                            <td>
                                {{ $subscription->expiry_date->format('d M Y') }}
                            </td>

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
                                        : ($subscription->payment_status === 'pending'
                                            ? 'pending' : 'other');
                                @endphp

                                <span class="src-status {{ $paymentClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $subscription->payment_status)) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('super-admin.subscriptions.records.edit', $subscription->id) }}"
                                   class="src-action">
                                    Manage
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

    {{-- EXPIRED SUBSCRIPTIONS --}}
    <div class="src-section-heading">
        <div>
            <h4>Expiry Management</h4>
            <p>Review subscriptions that have passed their expiry date.</p>
        </div>
    </div>

    <div class="src-panel">

        <div class="src-panel-header">
            <div class="src-panel-title">
                <div class="src-panel-symbol"
                     style="background:#FDECEC;color:#B42318;">
                    !
                </div>

                <div>
                    <h4>Expired Subscription Register</h4>
                    <p>Review expired accounts and manage subscription records.</p>
                </div>
            </div>
        </div>

        <div class="src-table-wrap">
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
                                <div class="src-subtext">
                                    Subscription #{{ $subscription->id }}
                                </div>
                            </td>

                            <td>
                                {{ $subscription->plan->plan_name ?? 'Unavailable' }}
                            </td>

                            <td>
                                {{ ucfirst($subscription->billing_cycle) }}
                            </td>

                            <td>
                                {{ $subscription->expiry_date->format('d M Y') }}
                            </td>

                            <td class="src-amount">
                                ₹{{ number_format((float) $subscription->subscription_amount, 2) }}
                            </td>

                            <td>
                                <span class="src-status expired">Expired</span>
                            </td>

                            <td>
                                <a href="{{ route('super-admin.subscriptions.records.edit', $subscription->id) }}"
                                   class="src-action">
                                    Manage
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

    {{-- RENEWAL HISTORY --}}
    <div class="src-section-heading">
        <div>
            <h4>Subscription Activity</h4>
            <p>Historical record of completed subscription renewals.</p>
        </div>
    </div>

    <div class="src-panel">

        <div class="src-panel-header">
            <div class="src-panel-title">
                <div class="src-panel-symbol">◷</div>
                <div>
                    <h4>Renewal History</h4>
                    <p>Previously recorded renewal transactions</p>
                </div>
            </div>
        </div>

        <div class="src-table-wrap">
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

                            <td>
                                {{ $history->previousPlan->plan_name ?? '—' }}
                            </td>

                            <td>
                                {{ $history->newPlan->plan_name ?? '—' }}
                            </td>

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

                            <td>
                                {{ $history->created_at->format('d M Y, h:i A') }}
                            </td>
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

</div>

@endsection
