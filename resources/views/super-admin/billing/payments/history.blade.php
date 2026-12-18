
@extends('super-admin.layouts.app')

@section('title', 'Payment History')
@section('page-heading', 'Payment History')
@section('page-description', 'Review completed, failed and refunded subscription transactions.')

@section('content')

@php
    $currency = \App\Models\PlatformSetting::first()->currency_symbol ?? '₹';

    $formatAmount = function ($amount) use ($currency) {
        return $currency . ' ' . number_format((float) $amount, 2);
    };
@endphp

<style>
    .history-page {
        font-family: 'DM Sans', sans-serif;
        color: #12294A;
    }

    .history-hero {
        background: linear-gradient(115deg, #12294A, #24507F);
        color: #fff;
        border-radius: 12px;
        padding: 25px 28px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .history-hero h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .history-hero p {
        color: #DCE8F4;
        margin: 0;
        font-size: 13px;
    }

    .history-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #12294A;
        padding: 11px 17px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .history-btn:hover {
        background: #DCE8F4;
        color: #12294A;
    }

    .history-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .history-metric {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 10px;
        padding: 18px;
    }

    .history-metric-label {
        font-size: 11px;
        font-weight: 700;
        color: #71839A;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .history-metric-value {
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        font-weight: 700;
        margin-top: 9px;
        color: #12294A;
    }

    .history-panel {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 11px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .history-panel-header {
        padding: 18px 21px;
        border-bottom: 1px solid #E8EEF5;
    }

    .history-panel-header h5 {
        margin: 0;
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #12294A;
    }

    .history-panel-header p {
        margin: 5px 0 0;
        font-size: 11px;
        color: #71839A;
    }

    .history-filters {
        padding: 18px 21px;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
        gap: 11px;
        align-items: end;
    }

    .history-filters label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #52657D;
        margin-bottom: 6px;
    }

    .history-filters input,
    .history-filters select {
        width: 100%;
        height: 39px;
        border: 1px solid #DCE5EF;
        border-radius: 6px;
        padding: 0 10px;
        color: #12294A;
        font-size: 11px;
        background: #fff;
    }

    .filter-submit {
        height: 39px;
        border: 0;
        background: #17375C;
        color: #fff;
        padding: 0 17px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .filter-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 39px;
        padding: 0 12px;
        border: 1px solid #DCE5EF;
        border-radius: 6px;
        color: #52657D;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
    }

    .history-table-wrap {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .history-table thead th {
        background: #F3F7FC;
        color: #60738B;
        padding: 13px 15px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        text-align: left;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #EDF1F6;
        font-size: 11px;
        color: #344B65;
        vertical-align: middle;
    }

    .history-table tbody tr:hover {
        background: #FAFCFF;
    }

    .payment-reference {
        color: #17375C;
        font-weight: 700;
    }

    .company-name {
        color: #12294A;
        font-weight: 700;
    }

    .secondary-text {
        display: block;
        color: #8493A6;
        font-size: 10px;
        margin-top: 4px;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-completed {
        background: #E5F5EC;
        color: #247448;
    }

    .status-failed {
        background: #FCEBEC;
        color: #B33D45;
    }

    .status-refunded {
        background: #FFF3DF;
        color: #9A681B;
    }

    .empty-history {
        text-align: center;
        padding: 55px 20px;
        color: #8493A6;
    }

    .empty-history i {
        font-size: 30px;
        margin-bottom: 12px;
        color: #9CB4D0;
    }

    .empty-history h6 {
        color: #17375C;
        font-size: 14px;
        font-weight: 700;
    }

    .history-pagination {
        padding: 17px 21px;
        border-top: 1px solid #EDF1F6;
    }

    @media(max-width: 1100px) {
        .history-filters {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 768px) {
        .history-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .history-hero {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 480px) {
        .history-filters {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="history-page">

    {{-- Page Header --}}
    <div class="history-hero">
        <div>
            <h3>Payment Transaction History</h3>
            <p>Complete record of processed subscription payments and their final status.</p>
        </div>

        <a href="{{ route('super-admin.billing.payments.pending') }}" class="history-btn">
            <i class="fas fa-clock"></i>
            Pending Payments
        </a>
    </div>

    {{-- Summary --}}
    <div class="history-metrics">

        <div class="history-metric">
            <div class="history-metric-label">Completed Payments</div>
            <div class="history-metric-value">
                {{ number_format($completedPayments) }}
            </div>
        </div>

        <div class="history-metric">
            <div class="history-metric-label">Failed Payments</div>
            <div class="history-metric-value">
                {{ number_format($failedPayments) }}
            </div>
        </div>

        <div class="history-metric">
            <div class="history-metric-label">Refunded Payments</div>
            <div class="history-metric-value">
                {{ number_format($refundedPayments) }}
            </div>
        </div>

        <div class="history-metric">
            <div class="history-metric-label">Total Received</div>
            <div class="history-metric-value">
                {{ $formatAmount($totalReceived) }}
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="history-panel">

        <div class="history-panel-header">
            <h5>Transaction Filters</h5>
            <p>Search and filter historical payment records.</p>
        </div>

        <form method="GET" action="{{ route('super-admin.billing.payments.history') }}">
            <div class="history-filters">

                <div>
                    <label>Search</label>
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="Reference, company or transaction ID">
                </div>

                <div>
                    <label>Payment Status</label>
                    <select name="status">
                        <option value="">All Statuses</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                        <option value="refunded" @selected(request('status') === 'refunded')>Refunded</option>
                    </select>
                </div>

                <div>
                    <label>Payment Method</label>
                    <select name="payment_method">
                        <option value="">All Methods</option>
                        <option value="cash" @selected(request('payment_method') === 'cash')>Cash</option>
                        <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')>Bank Transfer</option>
                        <option value="upi" @selected(request('payment_method') === 'upi')>UPI</option>
                        <option value="cheque" @selected(request('payment_method') === 'cheque')>Cheque</option>
                        <option value="other" @selected(request('payment_method') === 'other')>Other</option>
                    </select>
                </div>

                <div>
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}">
                </div>

                <div>
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}">
                </div>

                <div style="display:flex; gap:7px;">
                    <button type="submit" class="filter-submit">
                        <i class="fas fa-filter"></i> Filter
                    </button>

                    <a href="{{ route('super-admin.billing.payments.history') }}"
                       class="filter-reset">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>

    {{-- History Table --}}
    <div class="history-panel">

        <div class="history-panel-header">
            <h5>Payment History Directory</h5>
            <p>Showing completed, failed and refunded transactions.</p>
        </div>

        <div class="history-table-wrap">

            <table class="history-table">
                <thead>
                    <tr>
                        <th>Payment Reference</th>
                        <th>Company / Plan</th>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>
                            <td>
                                <span class="payment-reference">
                                    {{ $payment->payment_reference }}
                                </span>
                            </td>

                            <td>
                                <span class="company-name">
                                    {{ $payment->subscription?->company?->company_name ?? 'Company unavailable' }}
                                </span>

                                <span class="secondary-text">
                                    {{ $payment->subscription?->plan?->plan_name ?? 'Plan unavailable' }}
                                </span>
                            </td>

                            <td>
                                {{ $payment->payment_date
                                    ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                <strong>{{ $formatAmount($payment->amount) }}</strong>
                            </td>

                            <td>
                                {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                            </td>

                            <td>
                                {{ $payment->transaction_id ?: '—' }}
                            </td>

                            <td>
                                <span class="history-status status-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-history">
                                    <i class="fas fa-receipt"></i>
                                    <h6>No Payment History Found</h6>
                                    <p>No completed, failed or refunded transactions match your filters.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        @if($payments->hasPages())
            <div class="history-pagination">
                {{ $payments->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
