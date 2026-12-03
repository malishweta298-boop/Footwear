
@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<style>
    .customer-page { color: #12294A; }
    .customer-heading { color: #12294A; font-weight: 800; }
    .customer-muted { color: #5F7592; }
    .customer-card {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 20px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(18,41,74,.05);
    }
    .customer-card h5 {
        color: #17375C;
        font-weight: 700;
        margin-bottom: 18px;
    }
    .detail-label {
        color: #5F7592;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .detail-value {
        color: #17375C;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    .summary-card {
        background: #EEF4FB;
        border: 1px solid #DCE8F4;
        border-radius: 16px;
        padding: 18px;
        height: 100%;
    }
    .summary-card small {
        display: block;
        color: #5F7592;
        font-weight: 600;
        margin-bottom: 7px;
    }
    .summary-card strong {
        color: #17375C;
        font-size: 21px;
    }
    .customer-table th {
        color: #5F7592;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .customer-table td { color: #17375C; vertical-align: middle; }
    .btn-customer {
        background: #24507F;
        color: #fff;
        border: 0;
        border-radius: 25px;
        padding: 9px 20px;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-customer:hover { background: #17375C; color: #fff; }
    .btn-back {
        border: 1px solid #DCE8F4;
        color: #24507F;
        border-radius: 25px;
        padding: 9px 20px;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-back:hover { background: #EEF4FB; color: #17375C; }
    .status-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        background: #EEF4FB;
        color: #24507F;
        font-size: 12px;
        font-weight: 700;
    }
</style>

@php
    $currency = fn ($amount) => '₹' . number_format((float) $amount, 2);
@endphp

<div class="customer-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="customer-heading mb-1">Customer Details</h3>
            <p class="customer-muted mb-0">
                Customer profile, sales, payments and account ledger.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('customers.index') }}" class="btn-back">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <a href="{{ route('customers.edit', $customer->id) }}" class="btn-customer">
                <i class="fas fa-edit me-1"></i> Edit Customer
            </a>
        </div>
    </div>

    <div class="customer-card">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <h4 class="customer-heading mb-1">{{ $customer->customer_name }}</h4>
                <div class="customer-muted">
                    {{ $customer->customer_code }}
                    <span class="mx-2">|</span>
                    {{ ucfirst($customer->customer_type ?? 'N/A') }} Customer
                </div>
            </div>

            <span class="status-badge">
                {{ $customer->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="detail-label">Phone</div>
                <div class="detail-value">{{ $customer->phone ?: '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="detail-label">Alternate Phone</div>
                <div class="detail-value">{{ $customer->alternate_phone ?: '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="detail-label">Email</div>
                <div class="detail-value">{{ $customer->email ?: '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="detail-label">GSTIN</div>
                <div class="detail-value">{{ $customer->gst_number ?: '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="detail-label">PAN Number</div>
                <div class="detail-value">{{ $customer->pan_number ?: '—' }}</div>
            </div>
            <div class="col-md-4">
                <div class="detail-label">City / State / Pincode</div>
                <div class="detail-value">
                    {{ collect([$customer->city, $customer->state, $customer->pincode])->filter()->implode(', ') ?: '—' }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-2">
        <div class="col-md-4">
            <div class="summary-card">
                <small>Credit Limit</small>
                <strong>{{ $currency($customer->credit_limit) }}</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card">
                <small>Opening Balance</small>
                <strong>{{ $currency($customer->opening_balance) }}</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card">
                <small>Total Sales</small>
                <strong>{{ $currency($customer->sales->sum('grand_total')) }}</strong>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <h5><i class="fas fa-map-marker-alt me-2"></i>Address Information</h5>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="detail-label">Billing Address</div>
                <div class="detail-value">
                    {{ $customer->billing_address ?: 'Not provided' }}
                </div>
            </div>
            <div class="col-md-6">
                <div class="detail-label">Shipping Address</div>
                <div class="detail-value">
                    {{ $customer->shipping_address ?: 'Not provided' }}
                </div>
            </div>
        </div>
    </div>

    <div class="customer-card">
        <h5><i class="fas fa-file-invoice me-2"></i>Sales History</h5>

        <div class="table-responsive">
            <table class="table customer-table align-middle">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Date</th>
                        <th>Sale Type</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->sales as $sale)
                        <tr>
                            <td class="fw-semibold">{{ $sale->invoice_number }}</td>
                            <td>{{ $sale->sale_date ? \Illuminate\Support\Carbon::parse($sale->sale_date)->format('d M Y') : '—' }}</td>
                            <td>{{ ucfirst($sale->sale_type ?? '—') }}</td>
                            <td>{{ $currency($sale->grand_total) }}</td>
                            <td>{{ $currency($sale->paid_amount) }}</td>
                            <td>{{ $currency($sale->balance_amount) }}</td>
                            <td><span class="status-badge">{{ ucfirst($sale->payment_status ?? $sale->status ?? '—') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center customer-muted py-4">
                                No sales records found for this customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="customer-card">
        <h5><i class="fas fa-money-bill-wave me-2"></i>Payment History</h5>

        <div class="table-responsive">
            <table class="table customer-table align-middle">
                <thead>
                    <tr>
                        <th>Payment Number</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->payment_number }}</td>
                            <td>{{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d M Y') : '—' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</td>
                            <td>{{ $payment->transaction_reference ?: '—' }}</td>
                            <td>{{ $currency($payment->amount) }}</td>
                            <td><span class="status-badge">{{ ucfirst($payment->status ?? '—') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center customer-muted py-4">
                                No payment records found for this customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="customer-card">
        <h5><i class="fas fa-book me-2"></i>Customer Ledger</h5>

        <div class="table-responsive">
            <table class="table customer-table align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th>Debit</th>
                        <th>Credit</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->ledgerEntries as $entry)
                        <tr>
                            <td>{{ $entry->transaction_date ? \Illuminate\Support\Carbon::parse($entry->transaction_date)->format('d M Y') : '—' }}</td>
                            <td>{{ $entry->description ?: '—' }}</td>
                            <td>{{ class_basename($entry->reference_type ?? '') ?: '—' }} {{ $entry->reference_id }}</td>
                            <td>{{ $currency($entry->debit_amount) }}</td>
                            <td>{{ $currency($entry->credit_amount) }}</td>
                            <td class="fw-semibold">{{ $currency($entry->balance) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center customer-muted py-4">
                                No ledger entries found for this customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($customer->notes)
        <div class="customer-card">
            <h5><i class="fas fa-sticky-note me-2"></i>Notes</h5>
            <p class="mb-0">{{ $customer->notes }}</p>
        </div>
    @endif
</div>
@endsection
