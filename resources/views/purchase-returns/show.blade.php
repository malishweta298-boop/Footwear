
@extends('layouts.admin')

@section('title', 'Purchase Return Details')

@section('content')
<div class="container-fluid purchase-return-details">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">Purchase Return Details</h3>
            <p class="text-muted mb-0">{{ $return->return_number }}</p>
        </div>

        <a href="{{ route('purchase-returns.index') }}" class="btn btn-light border">
            <i class="fas fa-arrow-left me-1"></i> Back to Returns
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="info-card pink">
                <small>Return Number</small>
                <h5>{{ $return->return_number }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card sky">
                <small>Purchase Number</small>
                <h5>{{ $return->purchase->purchase_number ?? '—' }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card peach">
                <small>Return Date</small>
                <h5>{{ $return->return_date?->format('d-m-Y') }}</h5>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card mint">
                <small>Status</small>
                <h5 class="text-capitalize">{{ str_replace('_', ' ', $return->status) }}</h5>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header pink">
            <h5 class="mb-0">Supplier and Return Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">Supplier</small>
                    <div class="fw-semibold">{{ $return->supplier->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Branch</small>
                    <div class="fw-semibold">{{ $return->branch->branch_name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Return Type</small>
                    <div class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $return->return_type) }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Reason</small>
                    <div>{{ $return->reason ?: '—' }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Remarks</small>
                    <div>{{ $return->remarks ?: '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Created By</small>
                    <div>{{ $return->createdBy->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Processed By</small>
                    <div>{{ $return->processedBy->name ?? '—' }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Processed At</small>
                    <div>{{ $return->processed_at?->format('d-m-Y h:i A') ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header sky">
            <h5 class="mb-0">Returned Products</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Discount</th>
                            <th class="text-end">Taxable</th>
                            <th class="text-end">GST</th>
                            <th class="text-end">Total</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($return->items as $item)
                            @php
                                $variant = $item->productVariant;
                                $product = $variant?->product;
                                $gst = (float) $item->cgst_amount
                                    + (float) $item->sgst_amount
                                    + (float) $item->igst_amount;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $product->name ?? 'Product' }}</strong>
                                    <div class="small text-muted">
                                        {{ $variant?->size?->name ?? '' }}
                                        {{ $variant?->colour?->name ?? '' }}
                                    </div>
                                </td>
                                <td>{{ $variant->sku ?? '—' }}</td>
                                <td class="text-end">{{ number_format((float) $item->quantity, 3) }}</td>
                                <td class="text-end">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="text-end">₹{{ number_format((float) $item->discount_amount, 2) }}</td>
                                <td class="text-end">₹{{ number_format((float) $item->taxable_amount, 2) }}</td>
                                <td class="text-end">₹{{ number_format($gst, 2) }}</td>
                                <td class="text-end fw-semibold">₹{{ number_format((float) $item->total_amount, 2) }}</td>
                                <td>{{ $item->reason ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <div class="amount-summary">
                        <div><span>Subtotal</span><strong>₹{{ number_format((float) $return->subtotal, 2) }}</strong></div>
                        <div><span>Discount</span><strong>₹{{ number_format((float) $return->discount_amount, 2) }}</strong></div>
                        <div><span>CGST</span><strong>₹{{ number_format((float) $return->cgst_amount, 2) }}</strong></div>
                        <div><span>SGST</span><strong>₹{{ number_format((float) $return->sgst_amount, 2) }}</strong></div>
                        <div><span>IGST</span><strong>₹{{ number_format((float) $return->igst_amount, 2) }}</strong></div>
                        <div class="grand-total"><span>Total Return Amount</span><strong>₹{{ number_format((float) $return->total_amount, 2) }}</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($return->status === 'draft')
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="mb-1">Complete Purchase Return</h5>
                    <p class="text-muted mb-0">
                        Completing this return will deduct the returned quantities from branch stock.
                    </p>
                    <small class="text-muted">
                        This records the inventory movement. Supplier refund or credit-note accounting is not automatically settled here.
                    </small>
                </div>

                <form action="{{ route('purchase-returns.complete', $return) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to complete this purchase return and deduct stock?')">
                    @csrf
                    <button type="submit" class="btn btn-complete">
                        <i class="fas fa-check me-1"></i> Complete Return
                    </button>
                </form>
            </div>
        </div>
    @elseif($return->status === 'completed')
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            This return has been completed. The stock deduction has been recorded.
        </div>
    @endif

</div>

<style>
.purchase-return-details {
    --pink: #FCE4EC;
    --sky: #E1F3FA;
    --peach: #FFF1E6;
    --mint: #E8F5E9;
    color: #51464b;
}

.purchase-return-details .info-card {
    padding: 18px;
    border-radius: 12px;
    height: 100%;
}

.purchase-return-details .info-card small {
    color: #75666c;
}

.purchase-return-details .info-card h5 {
    margin: 7px 0 0;
    font-size: 16px;
}

.purchase-return-details .pink,
.purchase-return-details .info-card.pink {
    background: var(--pink);
}

.purchase-return-details .sky,
.purchase-return-details .info-card.sky {
    background: var(--sky);
}

.purchase-return-details .info-card.peach {
    background: var(--peach);
}

.purchase-return-details .info-card.mint {
    background: var(--mint);
}

.purchase-return-details .table thead th {
    background: var(--peach);
    white-space: nowrap;
    color: #66534a;
}

.purchase-return-details .amount-summary {
    background: #fffaf7;
    border: 1px solid #f3e8e1;
    border-radius: 12px;
    padding: 15px;
}

.purchase-return-details .amount-summary > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
}

.purchase-return-details .grand-total {
    border-top: 1px solid #e8d9d1;
    margin-top: 7px;
    padding-top: 13px !important;
    font-size: 17px;
    color: #754c5d;
}

.purchase-return-details .btn-complete {
    background: #E8F5E9;
    color: #47734b;
    border: 1px solid #cde5d0;
}

.purchase-return-details .btn-complete:hover {
    background: #d9eedc;
    color: #365e3a;
}
</style>
@endsection
