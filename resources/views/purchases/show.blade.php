
@extends('layouts.admin')

@section('title', 'Purchase Details')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Purchase Details</h3>
            <p class="text-muted mb-0">View purchase, receive stock and record supplier payments.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('purchases.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if($purchase->status === 'draft')
                <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-primary rounded-pill px-3">
                    <i class="bi bi-pencil me-1"></i> Edit Purchase
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <style>
        .purchase-card {
            background: #fff;
            border: 1px solid #DCE8F4;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(18,41,74,.05);
            margin-bottom: 22px;
        }
        .purchase-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #E8EFF7;
            color: #12294A;
            font-weight: 700;
        }
        .purchase-card-body {
            padding: 22px;
        }
        .purchase-label {
            color: #5F7592;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }
        .purchase-value {
            color: #17375C;
            font-weight: 600;
        }
        .purchase-table th {
            background: #EEF4FB;
            color: #17375C;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .purchase-table td, .purchase-table th {
            padding: 13px 12px;
            vertical-align: middle;
        }
        .purchase-input {
            border: 1px solid #DCE8F4;
            border-radius: 10px;
            padding: 10px 12px;
        }
        .purchase-input:focus {
            border-color: #3F73AD;
            box-shadow: 0 0 0 3px rgba(63,115,173,.12);
        }
        .purchase-total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 7px 0;
            color: #5F7592;
        }
        .purchase-total-row strong {
            color: #17375C;
        }
        .purchase-grand-total {
            border-top: 1px solid #DCE8F4;
            margin-top: 8px;
            padding-top: 14px;
            font-size: 19px;
            color: #12294A;
        }
        .purchase-section-title {
            color: #12294A;
            font-weight: 700;
            margin-bottom: 18px;
        }
    </style>

    {{-- Purchase information --}}
    <div class="purchase-card">
        <div class="purchase-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-receipt me-2"></i>{{ $purchase->purchase_number }}</span>

            <div class="d-flex gap-2">
                <span class="badge bg-{{ $purchase->status === 'received' ? 'success' : ($purchase->status === 'partially_received' ? 'warning text-dark' : 'secondary') }} rounded-pill px-3 py-2">
                    {{ ucwords(str_replace('_', ' ', $purchase->status)) }}
                </span>
                <span class="badge bg-{{ $purchase->payment_status === 'paid' ? 'success' : ($purchase->payment_status === 'partial' ? 'warning text-dark' : 'secondary') }} rounded-pill px-3 py-2">
                    {{ ucfirst($purchase->payment_status) }}
                </span>
            </div>
        </div>

        <div class="purchase-card-body">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="purchase-label">Supplier</div>
                    <div class="purchase-value">{{ $purchase->supplier->supplier_name ?? '—' }}</div>
                    <small class="text-muted">{{ $purchase->supplier->supplier_code ?? '' }}</small>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Branch</div>
                    <div class="purchase-value">{{ $purchase->branch->branch_name ?? '—' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Purchase Date</div>
                    <div class="purchase-value">{{ $purchase->purchase_date?->format('d M Y') ?? '—' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Due Date</div>
                    <div class="purchase-value">{{ $purchase->due_date?->format('d M Y') ?? '—' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Supplier Invoice Number</div>
                    <div class="purchase-value">{{ $purchase->supplier_invoice_number ?: '—' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Created By</div>
                    <div class="purchase-value">{{ $purchase->createdBy->name ?? '—' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Posted At</div>
                    <div class="purchase-value">{{ $purchase->posted_at?->format('d M Y, h:i A') ?? 'Not posted' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Posted By</div>
                    <div class="purchase-value">{{ $purchase->postedBy->name ?? '—' }}</div>
                </div>
            </div>

            @if($purchase->notes)
                <hr class="my-4">
                <div class="purchase-label">Notes</div>
                <div class="purchase-value">{{ $purchase->notes }}</div>
            @endif
        </div>
    </div>

    {{-- Purchase items --}}
    <div class="purchase-card">
        <div class="purchase-card-header">
            <i class="bi bi-box-seam me-2"></i>Purchase Items
        </div>

        <div class="table-responsive">
            <table class="table purchase-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Colour</th>
                        <th class="text-end">Ordered</th>
                        <th class="text-end">Received</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">GST</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchase->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                {{ $item->productVariant->product->product_name ?? 'Product unavailable' }}
                            </td>
                            <td>{{ $item->productVariant->sku ?? '—' }}</td>
                            <td>{{ $item->productVariant->size->size_name ?? '—' }}</td>
                            <td>{{ $item->productVariant->colour->colour_name ?? '—' }}</td>
                            <td class="text-end">{{ number_format($item->quantity, 3) }}</td>
                            <td class="text-end">{{ number_format($item->received_quantity, 3) }}</td>
                            <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->discount_percentage, 2) }}%</td>
                            <td class="text-end">{{ number_format($item->gst_rate, 2) }}%</td>
                            <td class="text-end fw-semibold">₹{{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No purchase items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Purchase summary --}}
    <div class="row justify-content-end">
        <div class="col-lg-5">
            <div class="purchase-card">
                <div class="purchase-card-header">Purchase Summary</div>
                <div class="purchase-card-body">
                    <div class="purchase-total-row">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($purchase->subtotal, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>Discount</span>
                        <strong>₹{{ number_format($purchase->discount_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>Taxable Amount</span>
                        <strong>₹{{ number_format($purchase->taxable_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>CGST</span>
                        <strong>₹{{ number_format($purchase->cgst_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>SGST</span>
                        <strong>₹{{ number_format($purchase->sgst_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>IGST</span>
                        <strong>₹{{ number_format($purchase->igst_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>Other Charges</span>
                        <strong>₹{{ number_format($purchase->other_charges, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>Round Off</span>
                        <strong>₹{{ number_format($purchase->round_off, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row purchase-grand-total">
                        <strong>Grand Total</strong>
                        <strong>₹{{ number_format($purchase->grand_total, 2) }}</strong>
                    </div>
                    <hr>
                    <div class="purchase-total-row">
                        <span>Paid Amount</span>
                        <strong class="text-success">₹{{ number_format($purchase->paid_amount, 2) }}</strong>
                    </div>
                    <div class="purchase-total-row">
                        <span>Outstanding Balance</span>
                        <strong class="text-danger">₹{{ number_format($purchase->balance_amount, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Receive stock --}}
    @if(in_array($purchase->status, ['draft', 'partially_received']))
        <div class="purchase-card">
            <div class="purchase-card-header">
                <i class="bi bi-box-arrow-in-down me-2"></i>Receive Stock
            </div>

            <div class="purchase-card-body">
                <p class="text-muted mb-3">Enter the quantity received now for each item. You can receive items in multiple batches.</p>

                <form method="POST" action="{{ route('purchases.receive', $purchase->id) }}">
                    @csrf

                    <div class="table-responsive">
                        <table class="table purchase-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Ordered</th>
                                    <th>Already Received</th>
                                    <th>Pending</th>
                                    <th style="width:180px;">Receive Now</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchase->items as $item)
                                    @php
                                        $pending = max(0, (float) $item->quantity - (float) $item->received_quantity);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->productVariant->product->product_name ?? 'Product unavailable' }}</div>
                                            <small class="text-muted">{{ $item->productVariant->sku ?? '' }}</small>
                                        </td>
                                        <td>{{ number_format($item->quantity, 3) }}</td>
                                        <td>{{ number_format($item->received_quantity, 3) }}</td>
                                        <td class="fw-semibold">{{ number_format($pending, 3) }}</td>
                                        <td>
                                            <input
                                                type="number"
                                                name="received[{{ $item->id }}]"
                                                class="form-control purchase-input"
                                                min="0"
                                                max="{{ $pending }}"
                                                step="0.001"
                                                value="0"
                                                {{ $pending <= 0 ? 'disabled' : '' }}
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check-circle me-1"></i> Confirm Stock Received
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Supplier payment --}}
    @if($purchase->status !== 'draft' && (float) $purchase->balance_amount > 0)
        <div class="purchase-card">
            <div class="purchase-card-header">
                <i class="bi bi-wallet2 me-2"></i>Record Supplier Payment
            </div>

            <div class="purchase-card-body">
                <p class="text-muted">
                    Outstanding balance:
                    <strong class="text-danger">₹{{ number_format($purchase->balance_amount, 2) }}</strong>
                </p>

                <form method="POST" action="{{ route('purchases.payment', $purchase->id) }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control purchase-input"
                                   value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Amount *</label>
                            <input type="number" name="amount" class="form-control purchase-input"
                                   min="0.01" max="{{ $purchase->balance_amount }}" step="0.01"
                                   value="{{ old('amount') }}" placeholder="Enter amount" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Payment Method *</label>
                            <select name="payment_method" class="form-select purchase-input" required>
                                <option value="">Select method</option>
                                @foreach(['cash' => 'Cash', 'upi' => 'UPI', 'bank_transfer' => 'Bank Transfer', 'cheque' => 'Cheque', 'card' => 'Card', 'other' => 'Other'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('payment_method') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Transaction Reference</label>
                            <input type="text" name="transaction_reference" class="form-control purchase-input"
                                   maxlength="150" value="{{ old('transaction_reference') }}"
                                   placeholder="UTR / cheque number / reference">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Remarks</label>
                            <input type="text" name="remarks" class="form-control purchase-input"
                                   value="{{ old('remarks') }}" placeholder="Optional remarks">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4 mt-4">
                        <i class="bi bi-credit-card me-1"></i> Record Payment
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Payment history --}}
    <div class="purchase-card">
        <div class="purchase-card-header">
            <i class="bi bi-clock-history me-2"></i>Supplier Payment History
        </div>

        <div class="table-responsive">
            <table class="table purchase-table mb-0">
                <thead>
                    <tr>
                        <th>Payment Number</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Transaction Reference</th>
                        <th>Recorded By</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchase->payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->payment_number }}</td>
                            <td>{{ $payment->payment_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->transaction_reference ?: '—' }}</td>
                            <td>{{ $payment->createdBy->name ?? '—' }}</td>
                            <td class="text-end fw-semibold">₹{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No supplier payments recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
