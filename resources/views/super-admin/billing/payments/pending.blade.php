
@extends('super-admin.layouts.app')

@section('title', 'Pending Payments')
@section('page-heading', 'Billing & Payments')
@section('page-description', 'Payment verification and transaction review centre.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::first()?->currency ?? 'INR';

    $symbol = match ($currency) {
        'INR' => '&#8377;',
        'USD' => '$',
        'EUR' => '&euro;',
        'GBP' => '&pound;',
        default => e($currency) . ' ',
    };

    $formatPrice = fn ($amount) =>
        $symbol . number_format((float) $amount, 2);

    $activeFilters = collect([
        request('search'),
        request('payment_method'),
        request('from_date'),
        request('to_date'),
    ])->filter()->count();
@endphp

<style>
    .pending-page {
        --navy: #12294A;
        --navy-light: #17375C;
        --blue: #24507F;
        --blue-mid: #3F73AD;
        --blue-soft: #EEF4FB;
        --border: #E1EAF4;
        --muted: #8293A9;
        --text: #405775;
        font-family: 'DM Sans', sans-serif;
        color: var(--navy);
    }

    .pending-page * {
        box-sizing: border-box;
    }

    /* PAGE HEADER */

    .pending-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        padding: 27px 29px;
        margin-bottom: 22px;
        color: #fff;
        background: linear-gradient(115deg, #12294A 0%, #17375C 62%, #24507F 100%);
        border-radius: 12px;
        box-shadow: 0 5px 16px rgba(18,41,74,.09);
    }

    .pending-hero::after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        right: 14%;
        top: -145px;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.025),
                    0 0 0 50px rgba(255,255,255,.02);
        pointer-events: none;
    }

    .hero-content,
    .hero-actions {
        position: relative;
        z-index: 1;
    }

    .hero-content {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .hero-icon {
        width: 49px;
        height: 49px;
        min-width: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 10px;
        font-size: 19px;
    }

    .hero-eyebrow {
        color: #B9D0EA;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.1px;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        line-height: 1.25;
        font-weight: 700;
        color: #fff;
        margin: 0 0 6px;
    }

    .hero-description {
        color: #DCE8F4;
        font-size: 12px;
        margin: 0;
        line-height: 1.6;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .18s ease;
    }

    .hero-btn-primary {
        color: #17375C !important;
        background: #fff;
        border: 1px solid #fff;
    }

    .hero-btn-primary:hover {
        background: #DCE8F4;
    }

    .hero-btn-secondary {
        color: #fff !important;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.32);
    }

    .hero-btn-secondary:hover {
        background: rgba(255,255,255,.15);
    }

    /* SUMMARY CARDS */

    .pending-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 21px;
    }

    .summary-card {
        position: relative;
        min-width: 0;
        padding: 18px 19px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .summary-card:hover {
        border-color: #C5D8EC;
        box-shadow: 0 5px 15px rgba(18,41,74,.045);
    }

    .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .summary-label {
        color: #71839A;
        font-size: 11px;
        font-weight: 600;
    }

    .summary-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #EEF4FB;
        color: #24507F;
        font-size: 14px;
    }

    .summary-icon.warning {
        background: #FFF4DF;
        color: #A27623;
    }

    .summary-icon.success {
        background: #EAF4EE;
        color: #32815D;
    }

    .summary-value {
        font-family: 'Outfit', sans-serif;
        color: var(--navy);
        font-size: 25px;
        line-height: 1.25;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .summary-note {
        color: #91A0B2;
        font-size: 10px;
        margin-top: 6px;
    }

    /* COMMON PANEL */

    .pending-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 19px;
        overflow: hidden;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 16px 19px;
        border-bottom: 1px solid #EAF0F6;
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .panel-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #EEF4FB;
        color: #24507F;
        border-radius: 8px;
        font-size: 13px;
    }

    .panel-title {
        color: var(--navy);
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .panel-description {
        color: var(--muted);
        font-size: 10px;
        margin: 4px 0 0;
    }

    .panel-body {
        padding: 19px;
    }

    .record-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        color: #24507F;
        background: #EEF4FB;
        border: 1px solid #DFEAF6;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-count {
        display: inline-flex;
        padding: 5px 9px;
        background: #EEF4FB;
        color: #24507F;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FILTERS */

    .filter-label {
        display: block;
        color: #526984;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .pending-page .form-control,
    .pending-page .form-select {
        width: 100%;
        min-height: 40px;
        padding: 8px 11px;
        color: #17375C;
        background: #fff;
        border: 1px solid #DCE5EF;
        border-radius: 7px;
        box-shadow: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
    }

    .pending-page .form-control::placeholder {
        color: #A0ADBC;
    }

    .pending-page .form-control:focus,
    .pending-page .form-select:focus {
        border-color: #3F73AD;
        box-shadow: 0 0 0 3px rgba(63,115,173,.10);
    }

    .filter-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 3px;
    }

    .filter-help {
        color: #91A0B2;
        font-size: 10px;
    }

    .filter-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-apply,
    .btn-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 37px;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        transition: .18s ease;
    }

    .btn-apply {
        background: #17375C;
        border: 1px solid #17375C;
        color: #fff !important;
    }

    .btn-apply:hover {
        background: #24507F;
    }

    .btn-clear {
        background: #fff;
        border: 1px solid #DCE5EF;
        color: #526984 !important;
    }

    .btn-clear:hover {
        background: #F5F8FC;
        border-color: #C6D6E7;
    }

    /* TABLE */

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .pending-table {
        width: 100%;
        min-width: 1130px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .pending-table thead th {
        padding: 13px 14px;
        color: #71839A;
        background: #F7FAFE;
        border-bottom: 1px solid #DFE8F2;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pending-table tbody td {
        padding: 15px 14px;
        color: #526984;
        background: #fff;
        border-bottom: 1px solid #EDF1F6;
        vertical-align: middle;
        font-size: 11px;
    }

    .pending-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .pending-table tbody tr:hover td {
        background: #FAFCFF;
    }

    .reference-text {
        color: #24507F;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .company-name {
        color: #12294A;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .company-plan {
        color: #91A0B2;
        font-size: 10px;
    }

    .date-text {
        color: #526984;
        font-size: 10px;
        white-space: nowrap;
    }

    .amount-text {
        color: #12294A;
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .method-badge {
        display: inline-flex;
        padding: 5px 8px;
        color: #24507F;
        background: #EEF4FB;
        border: 1px solid #E1EAF4;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-text {
        color: #637991;
        font-family: monospace;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .pending-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        color: #98701E;
        background: #FFF4DF;
        border: 1px solid #F3E3C2;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pending-status::before {
        content: '';
        width: 6px;
        height: 6px;
        background: currentColor;
        border-radius: 50%;
    }

    /* ACTIONS */

    .payment-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .payment-actions form {
        margin: 0;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 30px;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-family: 'DM Sans', sans-serif;
        font-size: 9px;
        font-weight: 800;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
    }

    .btn-verify {
        color: #28734F;
        background: #EAF4EE;
        border-color: #D1E7D9;
    }

    .btn-verify:hover {
        color: #205C3F;
        background: #DCEEE3;
    }

    .btn-reject {
        color: #B64B4B;
        background: #FBEDED;
        border-color: #F1D7D7;
    }

    .btn-reject:hover {
        color: #963A3A;
        background: #F6DEDE;
    }

    /* EMPTY STATE */

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-state-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        color: #32815D;
        background: #EAF4EE;
        border-radius: 12px;
        font-size: 20px;
    }

    .empty-state-title {
        color: #12294A;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .empty-state-description {
        max-width: 390px;
        margin: 0 auto;
        color: #8293A9;
        font-size: 11px;
        line-height: 1.7;
    }

    /* PAGINATION */

    .pending-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 13px 18px;
        background: #FAFCFF;
        border-top: 1px solid #EAF0F6;
    }

    .pending-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .pending-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .hero-actions {
            width: 100%;
        }

        .pending-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .pending-hero {
            padding: 20px;
        }

        .hero-title {
            font-size: 19px;
        }

        .hero-actions {
            flex-wrap: wrap;
        }

        .pending-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .panel-header,
        .panel-body {
            padding: 14px;
        }

        .filter-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .pending-pagination {
            justify-content: center;
        }
    }

    .history-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    min-height: 44px;
    background: #ffffff;
    color: #12294A !important;
    border: 1px solid #DCE8F4;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all .2s ease;
}

.history-action-btn:hover {
    background: #DCE8F4;
    color: #12294A !important;
    border-color: #B9D0EA;
    text-decoration: none !important;
}

.history-action-btn i {
    font-size: 13px;
}
</style>

<div class="pending-page">

    {{-- PAGE HEADER --}}
    <section class="pending-hero">

        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>

            <div>
                <div class="hero-eyebrow">
                    Financial Management / Billing & Payments
                </div>

                <h2 class="hero-title">Pending Payment Verification</h2>

                <p class="hero-description">
                    Review incoming subscription payments and manage verification decisions.
                </p>
            </div>
        </div>

        <div class="hero-actions">

            <a href="{{ route('super-admin.billing.payments.index') }}"
               class="hero-btn hero-btn-secondary">
                <i class="fas fa-receipt"></i>
                All Payments
            </a>

            <a href="{{ route('super-admin.billing.payments.create') }}"
               class="hero-btn hero-btn-primary">
                <i class="fas fa-plus"></i>
                Record Payment
            </a>


     <a href="{{ route('super-admin.billing.payments.history') }}"
   class="history-action-btn">
    <i class="fas fa-history"></i>
    <span>View Payment History</span>
</a>

        </div>

    </section>

    {{-- FINANCIAL OVERVIEW --}}
    <section class="pending-summary">

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Pending Transactions</span>
                <div class="summary-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <h3 class="summary-value">
                {{ number_format($pendingPayments) }}
            </h3>

            <div class="summary-note">
                Transactions awaiting verification
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Total Pending Amount</span>
                <div class="summary-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>

            <h3 class="summary-value">
                {!! $formatPrice($pendingAmount) !!}
            </h3>

            <div class="summary-note">
                Combined value of all pending payments
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <span class="summary-label">Matching Records</span>
                <div class="summary-icon success">
                    <i class="fas fa-list-alt"></i>
                </div>
            </div>

            <h3 class="summary-value">
                {{ number_format($payments->total()) }}
            </h3>

            <div class="summary-note">
                Records matching the current filters
            </div>
        </div>

    </section>

    {{-- SEARCH AND FILTER --}}
    <section class="pending-panel">

        <div class="panel-header">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div>
                    <h5 class="panel-title">Search & Filter</h5>
                    <p class="panel-description">
                        Locate transactions using payment references, company or payment dates.
                    </p>
                </div>
            </div>

            @if ($activeFilters > 0)
                <span class="filter-count">
                    {{ $activeFilters }} Active
                    {{ \Illuminate\Support\Str::plural('Filter', $activeFilters) }}
                </span>
            @endif

        </div>

        <div class="panel-body">

            <form method="GET"
                  action="{{ route('super-admin.billing.payments.pending') }}">

                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-3">
                        <label class="filter-label">Search Transactions</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Payment reference, transaction ID or company"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="filter-label">Payment Method</label>

                        <select name="payment_method" class="form-select">
                            <option value="">All Payment Methods</option>

                            @foreach (['cash', 'bank_transfer', 'upi', 'cheque', 'other'] as $method)
                                <option value="{{ $method }}"
                                    @selected(request('payment_method') === $method)>
                                    {{ ucwords(str_replace('_', ' ', $method)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3">
                        <label class="filter-label">From Date</label>

                        <input type="date"
                               name="from_date"
                               class="form-control"
                               value="{{ request('from_date') }}">
                    </div>

                    <div class="col-lg-2 col-md-6 mb-3">
                        <label class="filter-label">To Date</label>

                        <input type="date"
                               name="to_date"
                               class="form-control"
                               value="{{ request('to_date') }}">
                    </div>

                </div>

                <div class="filter-footer">

                    <span class="filter-help">
                        <i class="fas fa-info-circle mr-1"></i>
                        Only pending transactions are displayed here.
                    </span>

                    <div class="filter-buttons">

                        <a href="{{ route('super-admin.billing.payments.pending') }}"
                           class="btn-clear">
                            <i class="fas fa-redo-alt"></i>
                            Reset
                        </a>

                        <button type="submit" class="btn-apply">
                            <i class="fas fa-search"></i>
                            Apply Filters
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </section>

    {{-- PAYMENT DIRECTORY --}}
    <section class="pending-panel">

        <div class="panel-header">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>

                <div>
                    <h5 class="panel-title">Pending Payment Directory</h5>
                    <p class="panel-description">
                        Review transaction details before approving or rejecting a payment.
                    </p>
                </div>
            </div>

            <span class="record-count">
                {{ number_format($payments->total()) }}
                {{ \Illuminate\Support\Str::plural('Record', $payments->total()) }}
            </span>

        </div>

        <div class="table-scroll">

            <table class="table pending-table">

                <thead>
                    <tr>
                        <th>Payment Reference</th>
                        <th>Company / Plan</th>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($payments as $payment)

                        <tr>

                            <td>
                                <span class="reference-text">
                                    {{ $payment->payment_reference ?: 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <div class="company-name">
                                    {{ $payment->subscription?->company?->company_name ?? 'N/A' }}
                                </div>

                                <div class="company-plan">
                                    {{ $payment->subscription?->plan?->plan_name ?? 'No plan assigned' }}
                                </div>
                            </td>

                            <td>
                                <span class="date-text">
                                    {{ $payment->payment_date?->format('d M Y') ?? 'Not provided' }}
                                </span>
                            </td>

                            <td>
                                <span class="amount-text">
                                    {!! $formatPrice($payment->amount) !!}
                                </span>
                            </td>

                            <td>
                                <span class="method-badge">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method ?? 'other')) }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-text">
                                    {{ $payment->transaction_id ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="pending-status">Pending</span>
                            </td>

                            <td>

                                <div class="payment-actions">

                                    <form method="POST"
                                          action="{{ route('super-admin.billing.payments.verify', $payment->id) }}"
                                          onsubmit="return confirm('Confirm that this payment has been received and verified before marking it completed?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-verify">
                                            <i class="fas fa-check"></i>
                                            Verify
                                        </button>

                                    </form>

                                    <form method="POST"
                                          action="{{ route('super-admin.billing.payments.reject', $payment->id) }}"
                                          onsubmit="return confirm('Are you sure you want to reject this payment?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-reject">
                                            <i class="fas fa-times"></i>
                                            Reject
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">

                                <div class="empty-state-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                                <h5 class="empty-state-title">
                                    No Pending Payments
                                </h5>

                                <p class="empty-state-description">
                                    All recorded payments have been processed, or no transactions
                                    match the selected filters. New pending payments will appear here
                                    automatically.
                                </p>

                                <div class="mt-3">
                                    <a href="{{ route('super-admin.billing.payments.index') }}"
                                       class="btn-apply">
                                        <i class="fas fa-receipt"></i>
                                        View All Payments
                                    </a>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($payments->hasPages())
            <div class="pending-pagination">
                {{ $payments->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
