
@extends('layouts.admin')

@section('title', 'Supplier Details')

@section('content')
@php
    $ledgerBalance = (float) ($supplier->ledger->last()->balance ?? 0);

    $ledgerBalanceLabel = $ledgerBalance > 0
        ? 'Payable to Supplier (Dr)'
        : ($ledgerBalance < 0 ? 'Receivable from Supplier (Cr)' : 'Settled');

    $ledgerBalanceAmount = abs($ledgerBalance);
@endphp

<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#12294A;">Supplier Details</h3>
            <p class="text-muted mb-0">View supplier information, purchases, payments and ledger.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-primary rounded-pill px-3">
                <i class="fas fa-edit me-2"></i>Edit Supplier
            </a>
        </div>
    </div>

    <style>
        .supplier-detail-card {
            background:#fff;
            border:1px solid #DCE8F4;
            border-radius:18px;
            box-shadow:0 5px 20px rgba(18,41,74,.05);
            margin-bottom:22px;
            overflow:hidden;
        }
        .supplier-detail-header {
            padding:16px 21px;
            background:#F7FAFE;
            border-bottom:1px solid #DCE8F4;
            color:#12294A;
            font-weight:700;
        }
        .supplier-detail-body { padding:22px; }
        .detail-label {
            color:#5F7592;
            font-size:12px;
            font-weight:600;
            margin-bottom:5px;
        }
        .detail-value {
            color:#17375C;
            font-weight:600;
            overflow-wrap:anywhere;
        }
        .detail-item { margin-bottom:18px; }
        .summary-card {
            border:1px solid #DCE8F4;
            border-radius:16px;
            padding:18px;
            background:#F7FAFE;
            height:100%;
        }
        .summary-label { color:#5F7592; font-size:12px; font-weight:600; }
        .summary-value { color:#12294A; font-size:22px; font-weight:800; margin-top:5px; }
        .supplier-table th {
            background:#F7FAFE;
            color:#17375C;
            font-size:12px;
            white-space:nowrap;
        }
        .supplier-table td { vertical-align:middle; color:#294665; }
    </style>

    {{-- Supplier Summary --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="summary-card">
                <div class="summary-label">Total Purchases</div>
                <div class="summary-value">{{ $supplier->purchases->count() }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="summary-card">
                <div class="summary-label">Total Purchase Value</div>
                <div class="summary-value">₹{{ number_format($supplier->purchases->sum('grand_total'), 2) }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="summary-card">
                <div class="summary-label">Total Payments Recorded</div>
                <div class="summary-value">₹{{ number_format($supplier->payments->sum('amount'), 2) }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="summary-card">
                <div class="summary-label">Current Ledger Balance</div>
                <div class="summary-value">₹{{ number_format($ledgerBalanceAmount, 2) }}</div>
                <small class="text-muted">{{ $ledgerBalanceLabel }}</small>
            </div>
        </div>
    </div>

    {{-- Basic Details --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header">
            <i class="fas fa-building me-2"></i>Supplier Information
        </div>

        <div class="supplier-detail-body">
            <div class="row">
                <div class="col-md-4 detail-item">
                    <div class="detail-label">Supplier Code</div>
                    <div class="detail-value">{{ $supplier->supplier_code }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Supplier Name</div>
                    <div class="detail-value">{{ $supplier->supplier_name }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Contact Person</div>
                    <div class="detail-value">{{ $supplier->contact_person ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $supplier->email ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value">{{ $supplier->phone ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Alternate Phone</div>
                    <div class="detail-value">{{ $supplier->alternate_phone ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">GSTIN</div>
                    <div class="detail-value">{{ $supplier->gst_number ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">PAN Number</div>
                    <div class="detail-value">{{ $supplier->pan_number ?: 'N/A' }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Status</div>
                    <div>
                        @if($supplier->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Address --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header">
            <i class="fas fa-location-dot me-2"></i>Address Details
        </div>

        <div class="supplier-detail-body">
            <div class="row">
                <div class="col-md-6 detail-item">
                    <div class="detail-label">Address</div>
                    <div class="detail-value">{{ $supplier->address ?: 'N/A' }}</div>
                </div>

                <div class="col-md-2 detail-item">
                    <div class="detail-label">City</div>
                    <div class="detail-value">{{ $supplier->city ?: 'N/A' }}</div>
                </div>

                <div class="col-md-2 detail-item">
                    <div class="detail-label">State</div>
                    <div class="detail-value">{{ $supplier->state ?: 'N/A' }}</div>
                </div>

                <div class="col-md-2 detail-item">
                    <div class="detail-label">PIN Code</div>
                    <div class="detail-value">{{ $supplier->pincode ?: 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Opening Balance --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header">
            <i class="fas fa-wallet me-2"></i>Opening Balance
        </div>

        <div class="supplier-detail-body">
            <div class="row">
                <div class="col-md-4 detail-item">
                    <div class="detail-label">Amount</div>
                    <div class="detail-value">₹{{ number_format($supplier->opening_balance, 2) }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Balance Type</div>
                    <div class="detail-value">{{ ucfirst($supplier->opening_balance_type) }}</div>
                </div>

                <div class="col-md-4 detail-item">
                    <div class="detail-label">Notes</div>
                    <div class="detail-value">{{ $supplier->notes ?: 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Supplier Ledger --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="fas fa-book me-2"></i>Supplier Ledger</span>
            <span class="badge bg-primary">
                {{ $supplier->ledger->count() }} Transactions
            </span>
        </div>

        <div class="table-responsive">
            <table class="table supplier-table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Description</th>
                        <th class="text-end">Debit (Dr)</th>
                        <th class="text-end">Credit (Cr)</th>
                        <th class="text-end">Running Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplier->ledger as $entry)
                        @php
                            $referenceLabel = match ($entry->reference_type) {
                                'opening_balance' => 'Opening Balance',
                                \App\Models\Purchase::class => 'Purchase',
                                \App\Models\SupplierPayment::class => 'Payment',
                                \App\Models\PurchaseReturn::class => 'Purchase Return',
                                default => class_basename($entry->reference_type ?? 'Manual Entry'),
                            };

                            $entryBalance = (float) $entry->balance;
                        @endphp

                        <tr>
                            <td>
                                {{ $entry->transaction_date
                                    ? \Carbon\Carbon::parse($entry->transaction_date)->format('d M Y')
                                    : 'N/A' }}
                            </td>
                            <td class="fw-semibold">{{ $referenceLabel }}</td>
                            <td>{{ $entry->description ?: 'N/A' }}</td>
                            <td class="text-end">
                                ₹{{ number_format($entry->debit_amount, 2) }}
                            </td>
                            <td class="text-end">
                                ₹{{ number_format($entry->credit_amount, 2) }}
                            </td>
                            <td class="text-end fw-bold">
                                ₹{{ number_format(abs($entryBalance), 2) }}
                                @if($entryBalance > 0)
                                    <span class="badge bg-warning text-dark">Dr</span>
                                @elseif($entryBalance < 0)
                                    <span class="badge bg-info text-dark">Cr</span>
                                @else
                                    <span class="badge bg-success">Settled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No ledger transactions recorded for this supplier.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Purchase History --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header">
            <i class="fas fa-cart-shopping me-2"></i>Purchase History
        </div>

        <div class="table-responsive">
            <table class="table supplier-table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Purchase No.</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplier->purchases->sortByDesc('purchase_date') as $purchase)
                        <tr>
                            <td class="fw-semibold">{{ $purchase->purchase_number }}</td>
                            <td>{{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('d M Y') : 'N/A' }}</td>
                            <td>₹{{ number_format($purchase->grand_total, 2) }}</td>
                            <td>₹{{ number_format($purchase->paid_amount, 2) }}</td>
                            <td>₹{{ number_format($purchase->balance_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $purchase->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No purchases recorded for this supplier.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Payment History --}}
    <div class="supplier-detail-card">
        <div class="supplier-detail-header">
            <i class="fas fa-money-bill-wave me-2"></i>Payment History
        </div>

        <div class="table-responsive">
            <table class="table supplier-table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Payment No.</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplier->payments->sortByDesc('payment_date') as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->payment_number ?: 'N/A' }}</td>
                            <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : 'N/A' }}</td>
                            <td>₹{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->transaction_reference ?: 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No payments recorded for this supplier.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
