
@extends('super-admin.layouts.app')

@section('title', 'Subscription Details')
@section('page-heading', 'Subscription Details')
@section('page-description', 'View company subscription, billing activity and subscription history.')

@section('content')

<style>
    .sub-detail {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --border: #E2EAF3;
        --muted: #73839A;
        color: var(--navy);
    }

    .detail-hero {
        background: linear-gradient(115deg, #12294A, #24507F);
        color: #fff;
        border-radius: 16px;
        padding: 27px 30px;
        margin-bottom: 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
    }

    .detail-hero h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .detail-hero p {
        color: #DCE8F4;
        font-size: 13px;
        margin: 0;
    }

    .detail-reference {
        display: inline-flex;
        gap: 7px;
        align-items: center;
        background: rgba(255,255,255,.13);
        padding: 7px 11px;
        border-radius: 7px;
        font-size: 11px;
        margin-top: 13px;
    }

    .hero-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .hero-btn {
        border-radius: 9px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .hero-btn-light {
        background: #fff;
        color: var(--navy) !important;
    }

    .hero-btn-outline {
        border: 1px solid rgba(255,255,255,.4);
        color: #fff !important;
        background: transparent;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .detail-metric {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 17px;
    }

    .metric-label {
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .metric-value {
        color: var(--navy);
        font-size: 17px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .metric-icon {
        float: right;
        width: 33px;
        height: 33px;
        border-radius: 9px;
        background: #EEF4FB;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        margin-bottom: 21px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .header-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .header-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #EEF4FB;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .detail-card-header h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
    }

    .detail-card-header p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .detail-card-body {
        padding: 22px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 23px 20px;
    }

    .info-item span {
        display: block;
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .info-item strong {
        display: block;
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .status-active, .status-paid, .status-completed {
        background: #E6F5EC;
        color: #23804A;
    }

    .status-pending, .status-partially_paid {
        background: #FFF4D9;
        color: #A56B00;
    }

    .status-expired, .status-cancelled, .status-failed {
        background: #FCEAEA;
        color: #B64040;
    }

    .status-suspended, .status-overdue, .status-refunded {
        background: #EEF0F5;
        color: #5D6676;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }

    .detail-table th {
        background: #F6F9FC;
        color: #61758D;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 800;
        padding: 13px 15px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .detail-table td {
        padding: 14px 15px;
        border-bottom: 1px solid #EDF1F6;
        font-size: 12px;
        color: #344B68;
        vertical-align: middle;
    }

    .detail-table tr:last-child td {
        border-bottom: 0;
    }

    .empty-state {
        text-align: center;
        padding: 32px 15px;
        color: var(--muted);
        font-size: 12px;
    }

    .empty-state i {
        display: block;
        font-size: 24px;
        color: #A9BDD3;
        margin-bottom: 10px;
    }

    .remarks-box {
        background: #F7FAFE;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 15px;
        color: #526982;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .text-muted-small {
        color: var(--muted);
        font-size: 11px;
    }

    @media(max-width: 991px) {
        .detail-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 575px) {
        .detail-hero {
            flex-direction: column;
            align-items: flex-start;
        }

        .detail-grid {
            grid-template-columns: 1fr 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .detail-card-body {
            padding: 16px;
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

    <div class="detail-hero">
        <div>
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
                <i class="fas fa-arrow-left"></i> Back
            </a>

            <a href="{{ route('super-admin.subscriptions.records.edit', $record->id) }}"
               class="hero-btn hero-btn-light">
                <i class="fas fa-edit"></i> Edit Subscription
            </a>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-metric">
            <div class="metric-icon"><i class="fas fa-building"></i></div>
            <div class="metric-label">Company</div>
            <div class="metric-value">{{ $record->company->company_name ?? 'N/A' }}</div>
        </div>

        <div class="detail-metric">
            <div class="metric-icon"><i class="fas fa-layer-group"></i></div>
            <div class="metric-label">Subscription Plan</div>
            <div class="metric-value">{{ $record->plan->plan_name ?? 'N/A' }}</div>
        </div>

        <div class="detail-metric">
            <div class="metric-icon"><i class="fas fa-rupee-sign"></i></div>
            <div class="metric-label">Subscription Amount</div>
            <div class="metric-value">{{ $currency($record->subscription_amount) }}</div>
        </div>

        <div class="detail-metric">
            <div class="metric-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="metric-label">Expiry Date</div>
            <div class="metric-value">{{ $record->expiry_date?->format('d M Y') ?? 'N/A' }}</div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-card-header">
            <div class="header-title">
                <div class="header-icon"><i class="fas fa-building"></i></div>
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

    <div class="detail-card">
        <div class="detail-card-header">
            <div class="header-title">
                <div class="header-icon"><i class="fas fa-file-contract"></i></div>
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

    @if($record->remarks)
        <div class="detail-card">
            <div class="detail-card-header">
                <div class="header-title">
                    <div class="header-icon"><i class="fas fa-sticky-note"></i></div>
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

    <div class="detail-card">
        <div class="detail-card-header">
            <div class="header-title">
                <div class="header-icon"><i class="fas fa-money-check-alt"></i></div>
                <div>
                    <h5>Payment Records</h5>
                    <p>Payments linked to this company subscription.</p>
                </div>
            </div>
            <span class="text-muted-small">{{ $record->payments->count() }} Records</span>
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
                            <td><strong>{{ $payment->payment_reference }}</strong></td>
                            <td>{{ $payment->payment_date?->format('d M Y') ?? '—' }}</td>
                            <td><strong>{{ $currency($payment->amount) }}</strong></td>
                            <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->transaction_id ?: '—' }}</td>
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

    <div class="detail-card">
        <div class="detail-card-header">
            <div class="header-title">
                <div class="header-icon"><i class="fas fa-history"></i></div>
                <div>
                    <h5>Subscription History</h5>
                    <p>Historical plan assignments and subscription changes.</p>
                </div>
            </div>
            <span class="text-muted-small">{{ $record->history->count() }} Events</span>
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
                            <td>{{ $history->created_at?->format('d M Y, h:i A') ?? '—' }}</td>
                            <td>
                                <span class="status-pill status-active">
                                    {{ ucfirst($history->action) }}
                                </span>
                            </td>
                            <td>{{ $history->previousPlan->plan_name ?? '—' }}</td>
                            <td>{{ $history->newPlan->plan_name ?? '—' }}</td>
                            <td>{{ $currency($history->amount) }}</td>
                            <td>{{ $history->remarks ?: '—' }}</td>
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
