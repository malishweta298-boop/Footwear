@extends('super-admin.layouts.app')

@section('title', 'Subscription Details')
@section('page-heading', 'Subscription Details')
@section('page-description', 'View company subscription, billing activity and subscription history.')

@section('content')

<style>
    .sub-detail {
        --primary: #255267;
        --dark: #1C4152;
        --secondary: #2E6178;
        --accent: #CFE6F4;
        --soft: #EEF6FB;
        --text: #16374F;
        --muted: #5B7586;
        --line: #DBE8F0;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .sub-detail * {
        box-sizing: border-box;
    }

    /* Hero */
    .detail-hero {
        background: linear-gradient(120deg, #1C4152 0%, #255267 55%, #2E6178 100%);
        color: #fff;
        border-radius: 17px;
        padding: 27px 30px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        position: relative;
        overflow: hidden;
    }

    .detail-hero::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: 150px;
        top: -110px;
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .detail-hero h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 7px;
        letter-spacing: -.3px;
    }

    .detail-hero p {
        color: #DCECF5;
        font-size: 12.5px;
        margin: 0;
    }

    .detail-reference {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        background: rgba(255,255,255,.11);
        border: 1px solid rgba(255,255,255,.16);
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        margin-top: 15px;
    }

    .hero-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .hero-btn {
        border-radius: 9px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .2s;
    }

    .hero-btn-light {
        background: #fff;
        color: var(--primary) !important;
        border: 1px solid #fff;
    }

    .hero-btn-light:hover {
        background: var(--soft);
    }

    .hero-btn-outline {
        border: 1px solid rgba(255,255,255,.4);
        color: #fff !important;
        background: rgba(255,255,255,.05);
    }

    .hero-btn-outline:hover {
        background: rgba(255,255,255,.13);
    }

    /* Metric cards */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .detail-metric {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 13px;
        padding: 17px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(28,65,82,.035);
        transition: border-color .2s, transform .2s;
    }

    .detail-metric:hover {
        border-color: #BBD5E4;
        transform: translateY(-2px);
    }

    .metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 13px;
    }

    .metric-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .metric-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .metric-value {
        color: var(--text);
        font-family: 'Outfit', sans-serif;
        font-size: 17px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }

    /* Detail cards */
    .detail-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 14px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(28,65,82,.025);
    }

    .detail-card-header {
        padding: 17px 21px;
        border-bottom: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #FCFEFF;
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .header-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .detail-card-header h5 {
        margin: 0;
        font-family: 'Outfit', sans-serif;
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
    }

    .detail-card-header p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .detail-card-body {
        padding: 23px;
    }

    .record-count {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--soft);
        color: var(--primary);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 700;
    }

    /* Information grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px 20px;
    }

    .info-item {
        min-width: 0;
    }

    .info-item span {
        display: block;
        font-size: 10.5px;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: 7px;
    }

    .info-item strong {
        display: block;
        color: var(--text);
        font-size: 12.5px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    /* Status badges */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-active,
    .status-paid,
    .status-completed {
        background: #E8F5EE;
        color: #247352;
        border: 1px solid #D3EADB;
    }

    .status-pending,
    .status-partially_paid {
        background: #FFF5DF;
        color: #966500;
        border: 1px solid #F3E5BB;
    }

    .status-expired,
    .status-cancelled,
    .status-failed {
        background: #FCEDEC;
        color: #B5423F;
        border: 1px solid #F1D7D5;
    }

    .status-suspended,
    .status-overdue,
    .status-refunded {
        background: #EEF1F5;
        color: #5B6675;
        border: 1px solid #DFE4EB;
    }

    /* Tables */
    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .detail-table th {
        background: #F2F7FA;
        color: var(--muted);
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .35px;
        font-weight: 700;
        padding: 13px 15px;
        white-space: nowrap;
        border-bottom: 1px solid var(--line);
    }

    .detail-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #EDF2F5;
        font-size: 11.5px;
        color: #345268;
        vertical-align: middle;
        line-height: 1.5;
    }

    .detail-table tbody tr:hover {
        background: #FAFCFE;
    }

    .detail-table tr:last-child td {
        border-bottom: 0;
    }

    .table-primary-text {
        color: var(--text);
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 34px 15px;
        color: var(--muted);
        font-size: 11.5px;
    }

    .empty-state i {
        display: block;
        font-size: 25px;
        color: #91B2C5;
        margin-bottom: 11px;
    }

    /* Remarks */
    .remarks-box {
        background: #F5FAFD;
        border: 1px solid var(--line);
        border-radius: 11px;
        padding: 16px;
        color: #456276;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .text-muted-small {
        color: var(--muted);
        font-size: 10.5px;
        font-weight: 600;
    }

    /* Responsive */
    @media(max-width: 991px) {
        .detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 575px) {
        .detail-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px 19px;
        }

        .hero-actions {
            width: 100%;
        }

        .hero-btn {
            flex: 1;
        }

        .detail-grid {
            gap: 10px;
        }

        .detail-metric {
            padding: 13px;
        }

        .metric-value {
            font-size: 14px;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .detail-card-header {
            padding: 14px 15px;
        }

        .detail-card-body {
            padding: 17px;
        }

        .record-count {
            font-size: 9px;
            padding: 5px 8px;
        }
    }
</style>

@php
    $subscriptionStatus = $record->status;
    $paymentStatus = $record->payment_status;

    $currency = fn ($amount) => '₹' . number_format((float) $amount, 2);

    $statusClass = fn ($status) => 'status-' . strtolower($status);
@endphp

<div class="sub-detail">

    {{-- Subscription Hero --}}
    <div class="detail-hero">

        <div class="hero-content">
            <h2>Subscription Overview</h2>
            <p>Complete subscription profile and account activity for this company.</p>

            <div class="detail-reference">
                <i class="fas fa-hashtag"></i>
                Subscription #{{ $record->id }}
            </div>
        </div>

        <div class="hero-actions">

            <a href="{{ route('super-admin.subscriptions.records.index') }}"
               class="hero-btn hero-btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('super-admin.subscriptions.records.edit', $record->id) }}"
               class="hero-btn hero-btn-light">
                <i class="fas fa-edit"></i>
                Edit Subscription
            </a>

        </div>
    </div>

    {{-- Summary Metrics --}}
    <div class="detail-grid">

        <div class="detail-metric">
            <div class="metric-top">
                <div class="metric-label">Company</div>
                <div class="metric-icon">
                    <i class="fas fa-building"></i>
                </div>
            </div>
            <div class="metric-value">
                {{ $record->company->company_name ?? 'N/A' }}
            </div>
        </div>

        <div class="detail-metric">
            <div class="metric-top">
                <div class="metric-label">Subscription Plan</div>
                <div class="metric-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
            <div class="metric-value">
                {{ $record->plan->plan_name ?? 'N/A' }}
            </div>
        </div>

        <div class="detail-metric">
            <div class="metric-top">
                <div class="metric-label">Subscription Amount</div>
                <div class="metric-icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
            </div>
            <div class="metric-value">
                {{ $currency($record->subscription_amount) }}
            </div>
        </div>

        <div class="detail-metric">
            <div class="metric-top">
                <div class="metric-label">Expiry Date</div>
                <div class="metric-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="metric-value">
                {{ $record->expiry_date?->format('d M Y') ?? 'N/A' }}
            </div>
        </div>

    </div>

    {{-- Company Information --}}
    <div class="detail-card">

        <div class="detail-card-header">

            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div>
                    <h5>Company Information</h5>
                    <p>Registered company details associated with this subscription.</p>
                </div>
            </div>

        </div>

        <div class="detail-card-body">

            <div class="info-grid">

                <div class="info-item">
                    <span>Company Name</span>
                    <strong>{{ $record->company->company_name ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Company Code</span>
                    <strong>{{ $record->company->company_code ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Contact Person</span>
                    <strong>{{ $record->company->contact_person ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Email Address</span>
                    <strong>{{ $record->company->email ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Phone Number</span>
                    <strong>{{ $record->company->phone ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Company Status</span>
                    <strong>{{ ucfirst($record->company->status ?? 'N/A') }}</strong>
                </div>

            </div>

        </div>
    </div>

    {{-- Subscription & Billing Details --}}
    <div class="detail-card">

        <div class="detail-card-header">

            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-file-contract"></i>
                </div>

                <div>
                    <h5>Subscription & Billing Details</h5>
                    <p>Commercial terms and subscription validity information.</p>
                </div>
            </div>

        </div>

        <div class="detail-card-body">

            <div class="info-grid">

                <div class="info-item">
                    <span>Plan Name</span>
                    <strong>{{ $record->plan->plan_name ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Plan Code</span>
                    <strong>{{ $record->plan->plan_code ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Billing Cycle</span>
                    <strong>{{ ucfirst($record->billing_cycle) }}</strong>
                </div>

                <div class="info-item">
                    <span>Subscription Amount</span>
                    <strong>{{ $currency($record->subscription_amount) }}</strong>
                </div>

                <div class="info-item">
                    <span>Start Date</span>
                    <strong>{{ $record->start_date?->format('d M Y') ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Expiry Date</span>
                    <strong>{{ $record->expiry_date?->format('d M Y') ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Subscription Status</span>
                    <strong>
                        <span class="status-pill {{ $statusClass($subscriptionStatus) }}">
                            {{ str_replace('_', ' ', $subscriptionStatus) }}
                        </span>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Payment Status</span>
                    <strong>
                        <span class="status-pill {{ $statusClass($paymentStatus) }}">
                            {{ str_replace('_', ' ', $paymentStatus) }}
                        </span>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Created On</span>
                    <strong>{{ $record->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <span>Last Updated</span>
                    <strong>{{ $record->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                </div>

            </div>

        </div>
    </div>

    {{-- Internal Remarks --}}
    @if($record->remarks)

        <div class="detail-card">

            <div class="detail-card-header">

                <div class="header-title">
                    <div class="header-icon">
                        <i class="fas fa-sticky-note"></i>
                    </div>

                    <div>
                        <h5>Internal Remarks</h5>
                        <p>Notes recorded for this subscription.</p>
                    </div>
                </div>

            </div>

            <div class="detail-card-body">
                <div class="remarks-box">{{ $record->remarks }}</div>
            </div>

        </div>

    @endif

    {{-- Payment Records --}}
    <div class="detail-card">

        <div class="detail-card-header">

            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-money-check-alt"></i>
                </div>

                <div>
                    <h5>Payment Records</h5>
                    <p>Payments linked to this company subscription.</p>
                </div>
            </div>

            <span class="record-count">
                {{ $record->payments->count() }} Records
            </span>

        </div>

        <div class="table-responsive">

            <table class="detail-table">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($record->payments as $payment)

                        <tr>
                            <td>
                                <span class="table-primary-text">
                                    {{ $payment->payment_reference }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                <span class="table-primary-text">
                                    {{ $currency($payment->amount) }}
                                </span>
                            </td>

                            <td>
                                {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                            </td>

                            <td>
                                {{ $payment->transaction_id ?: '—' }}
                            </td>

                            <td>
                                <span class="status-pill {{ $statusClass($payment->status) }}">
                                    {{ str_replace('_', ' ', $payment->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-receipt"></i>
                                    No payment records have been added to this subscription yet.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Subscription History --}}
    <div class="detail-card">

        <div class="detail-card-header">

            <div class="header-title">
                <div class="header-icon">
                    <i class="fas fa-history"></i>
                </div>

                <div>
                    <h5>Subscription History</h5>
                    <p>Historical plan assignments and subscription changes.</p>
                </div>
            </div>

            <span class="record-count">
                {{ $record->history->count() }} Events
            </span>

        </div>

        <div class="table-responsive">

            <table class="detail-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Previous Plan</th>
                        <th>New Plan</th>
                        <th>Amount</th>
                        <th>Remarks</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($record->history as $history)

                        <tr>
                            <td>
                                {{ $history->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </td>

                            <td>
                                <span class="status-pill status-active">
                                    {{ ucfirst($history->action) }}
                                </span>
                            </td>

                            <td>
                                {{ $history->previousPlan->plan_name ?? '—' }}
                            </td>

                            <td>
                                {{ $history->newPlan->plan_name ?? '—' }}
                            </td>

                            <td>
                                <span class="table-primary-text">
                                    {{ $currency($history->amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $history->remarks ?: '—' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-history"></i>
                                    No subscription history is available yet.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection
