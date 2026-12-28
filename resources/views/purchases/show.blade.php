@extends('layouts.admin')

@section('title', 'Purchase Details')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A;
        --navy-2:#17375C;
        --royal:#24507F;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --sky-md:#B9D0EA;
        --sky-lt:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63;
        --ok-soft:#E1F3EA;
        --bad:#C0524F;
        --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif;
        --f-body:'DM Sans',system-ui,sans-serif;

        color:var(--navy-2);
        font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    .zap-page-head {
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        flex-wrap:wrap;
        gap:14px;
        margin-bottom:1.3rem;
    }

    .zap-back {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:7px 16px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:12.5px;
        font-weight:700;
    }

    .zap-back:hover {
        background:var(--royal);
        color:#fff;
    }

    .zap-page-title {
        margin:16px 0 4px;
        font-family:var(--f-head);
        font-weight:700;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
        letter-spacing:-.02em;
    }

    .zap-page-sub {
        margin:0;
        font-size:13.5px;
        color:var(--muted);
    }

    .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:9px 19px;
        border:0;
        border-radius:999px;
        font:700 13px var(--f-body);
        cursor:pointer;
        transition:.2s ease;
    }

    .zap-btn:hover { transform:translateY(-2px); }

    .zap-btn-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 10px 20px -14px rgba(36,80,127,.9);
    }

    .zap-btn-primary:hover { color:#fff; }

    .zap-btn-ghost {
        background:var(--mist);
        color:var(--royal);
        border:1px solid var(--line);
    }

    .zap-btn-ghost:hover {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-card {
        background:#fff;
        border:0;
        border-radius:24px;
        overflow:hidden;
        margin-bottom:20px;
        box-shadow:0 1px 0 rgba(18,41,74,.06),
                   0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-card-header {
        padding:17px 22px;
        background:#fff;
        border-bottom:1px solid var(--line);
        color:var(--navy);
        font-family:var(--f-head);
        font-size:15px;
        font-weight:700;
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    .zap-card-body { padding:23px; }

    .zap-title-ico {
        width:34px;
        height:34px;
        display:inline-grid;
        place-items:center;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
        margin-right:9px;
    }

    .purchase-label {
        color:var(--muted);
        font-size:11.5px;
        font-weight:700;
        text-transform:uppercase;
        letter-spacing:.06em;
        margin-bottom:5px;
    }

    .purchase-value {
        color:var(--navy-2);
        font-size:14px;
        font-weight:600;
        overflow-wrap:anywhere;
    }

    .zap-status {
        display:inline-flex;
        align-items:center;
        padding:7px 13px;
        border-radius:999px;
        font-size:11.5px;
        font-weight:700;
    }

    .zap-status-success {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-status-warning {
        background:#FFF3D9;
        color:#946200;
    }

    .zap-status-neutral {
        background:var(--mist);
        color:var(--royal);
    }

    .zap-status-danger {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-table-wrap {
        border:1px solid var(--line);
        border-radius:16px;
        overflow:hidden;
    }

    .zap-table {
        --bs-table-bg:transparent;
        margin-bottom:0;
        color:var(--navy-2);
    }

    .zap-table thead th {
        padding:13px 13px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:10.5px;
        font-weight:800;
        letter-spacing:.06em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-table td {
        padding:13px;
        vertical-align:middle;
        border-bottom:1px solid rgba(141,178,218,.22);
        font-size:13px;
    }

    .zap-table tbody tr:last-child td { border-bottom:0; }

    .zap-table tbody tr:hover { background:#FAFCFF; }

    .zap-hsn {
        display:inline-block;
        padding:5px 9px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:12px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-total-row {
        display:flex;
        justify-content:space-between;
        gap:15px;
        padding:9px 0;
        color:var(--muted);
        font-size:13.5px;
        border-bottom:1px dashed var(--line);
    }

    .zap-total-row strong { color:var(--navy-2); }

    .zap-grand-total {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        margin-top:15px;
        padding:15px 18px;
        border-radius:16px;
        background:linear-gradient(135deg,var(--navy),var(--royal));
        color:#fff;
        font-family:var(--f-head);
    }

    .zap-grand-total strong {
        color:#fff;
        font-size:21px;
        font-weight:800;
    }

    .zap-form-label {
        font-size:12px;
        font-weight:700;
        color:var(--navy-2);
        margin-bottom:6px;
    }

    .zap-form-control {
        min-height:42px;
        padding:9px 13px;
        border:1px solid var(--line);
        border-radius:11px;
        background:var(--mist);
        color:var(--navy-2);
        font-size:13px;
    }

    .zap-form-control:focus {
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.15);
    }

    .zap-alert {
        border:0;
        border-radius:15px;
        font-size:13px;
        font-weight:600;
    }

    .zap-alert-success {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-alert-danger {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-muted { color:var(--muted); }

    @media(max-width:575.98px) {
        .zap-card-body { padding:18px; }
        .zap-card-header { padding:15px 18px; }
    }

    @media(prefers-reduced-motion:reduce) {
        .zap-btn { transition:none; }
        .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- PAGE HEADER --}}
    <div class="zap-page-head">
        <div>
            <a href="{{ route('purchases.index') }}" class="zap-back">
                <i class="fas fa-arrow-left"></i>
                Back to Purchases
            </a>

            <h2 class="zap-page-title">Purchase Details</h2>
            <p class="zap-page-sub">
                View purchase information, HSN/GST details, received stock and supplier payments.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if($purchase->status === 'draft')
                <a href="{{ route('purchases.edit', $purchase->id) }}"
                   class="zap-btn zap-btn-primary">
                    <i class="fas fa-edit"></i>
                    Edit Purchase
                </a>
            @endif
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert zap-alert zap-alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert zap-alert zap-alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PURCHASE INFORMATION --}}
    <div class="zap-card">

        <div class="zap-card-header">
            <span>
                <span class="zap-title-ico">
                    <i class="fas fa-file-invoice"></i>
                </span>
                {{ $purchase->purchase_number }}
            </span>

            <div class="d-flex flex-wrap gap-2">

                @php
                    $purchaseStatusClass = match($purchase->status) {
                        'received' => 'zap-status-success',
                        'partially_received' => 'zap-status-warning',
                        'cancelled' => 'zap-status-danger',
                        default => 'zap-status-neutral',
                    };

                    $paymentStatusClass = match($purchase->payment_status) {
                        'paid' => 'zap-status-success',
                        'partial' => 'zap-status-warning',
                        default => 'zap-status-neutral',
                    };
                @endphp

                <span class="zap-status {{ $purchaseStatusClass }}">
                    {{ ucwords(str_replace('_', ' ', $purchase->status)) }}
                </span>

                <span class="zap-status {{ $paymentStatusClass }}">
                    {{ ucfirst($purchase->payment_status) }}
                </span>

            </div>
        </div>

        <div class="zap-card-body">
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="purchase-label">Supplier</div>
                    <div class="purchase-value">
                        {{ $purchase->supplier->supplier_name ?? '—' }}
                    </div>
                    <small class="zap-muted">
                        {{ $purchase->supplier->supplier_code ?? '' }}
                    </small>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Branch</div>
                    <div class="purchase-value">
                        {{ $purchase->branch->branch_name ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Purchase Date</div>
                    <div class="purchase-value">
                        {{ $purchase->purchase_date?->format('d M Y') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Due Date</div>
                    <div class="purchase-value">
                        {{ $purchase->due_date?->format('d M Y') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Supplier Invoice Number</div>
                    <div class="purchase-value">
                        {{ $purchase->supplier_invoice_number ?: '—' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Created By</div>
                    <div class="purchase-value">
                        {{ $purchase->createdBy->name ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Posted At</div>
                    <div class="purchase-value">
                        {{ $purchase->posted_at?->format('d M Y, h:i A') ?? 'Not posted' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="purchase-label">Posted By</div>
                    <div class="purchase-value">
                        {{ $purchase->postedBy->name ?? '—' }}
                    </div>
                </div>

            </div>

            @if($purchase->notes)
                <hr class="my-4">
                <div class="purchase-label">Purchase Notes</div>
                <div class="purchase-value">{{ $purchase->notes }}</div>
            @endif

        </div>
    </div>

    {{-- PURCHASE ITEMS --}}
    <div class="zap-card">

        <div class="zap-card-header">
            <span>
                <span class="zap-title-ico">
                    <i class="fas fa-shoe-prints"></i>
                </span>
                Purchase Items
            </span>

            <span class="zap-status zap-status-neutral">
                {{ $purchase->items->count() }} Items
            </span>
        </div>

        <div class="table-responsive">
            <table class="table zap-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Colour</th>
                        <th>HSN Code</th>
                        <th class="text-end">Ordered</th>
                        <th class="text-end">Received</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">GST %</th>
                        <th class="text-end">GST Amount</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchase->items as $index => $item)

                        @php
                            $gstAmount = (float) ($item->gst_amount ?? 0);
                            $hsnCode = $item->hsn_code
                                ?? $item->productVariant?->product?->hsnCode?->hsn_code;
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $item->productVariant->product->product_name ?? 'Product unavailable' }}
                            </td>

                            <td>
                                {{ $item->productVariant->sku ?? '—' }}
                            </td>

                            <td>
                                {{ $item->productVariant->size->size_name ?? '—' }}
                            </td>

                            <td>
                                {{ $item->productVariant->colour->colour_name ?? '—' }}
                            </td>

                            <td>
                                @if($hsnCode)
                                    <span class="zap-hsn">{{ $hsnCode }}</span>
                                @else
                                    <span class="zap-muted">—</span>
                                @endif
                            </td>

                            <td class="text-end">
                                {{ number_format($item->quantity, 3) }}
                            </td>

                            <td class="text-end">
                                {{ number_format($item->received_quantity, 3) }}
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($item->unit_price, 2) }}
                            </td>

                            <td class="text-end">
                                {{ number_format($item->discount_percentage, 2) }}%
                            </td>

                            <td class="text-end fw-semibold">
                                {{ number_format($item->gst_rate, 2) }}%
                            </td>

                            <td class="text-end">
                                ₹{{ number_format($gstAmount, 2) }}
                            </td>

                            <td class="text-end fw-bold">
                                ₹{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="13" class="text-center zap-muted py-4">
                                No purchase items found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- PURCHASE SUMMARY --}}
    <div class="row justify-content-end">
        <div class="col-lg-5 col-xl-4">

            <div class="zap-card">
                <div class="zap-card-header">
                    <span>
                        <span class="zap-title-ico">
                            <i class="fas fa-calculator"></i>
                        </span>
                        Purchase Summary
                    </span>
                </div>

                <div class="zap-card-body">

                    <div class="zap-total-row">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($purchase->subtotal, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>Discount</span>
                        <strong>₹{{ number_format($purchase->discount_amount, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>Taxable Amount</span>
                        <strong>₹{{ number_format($purchase->taxable_amount, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>CGST</span>
                        <strong>₹{{ number_format($purchase->cgst_amount, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>SGST</span>
                        <strong>₹{{ number_format($purchase->sgst_amount, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>IGST</span>
                        <strong>₹{{ number_format($purchase->igst_amount, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>Other Charges</span>
                        <strong>₹{{ number_format($purchase->other_charges, 2) }}</strong>
                    </div>

                    <div class="zap-total-row">
                        <span>Round Off</span>
                        <strong>₹{{ number_format($purchase->round_off, 2) }}</strong>
                    </div>

                    <div class="zap-grand-total">
                        <span>Grand Total</span>
                        <strong>₹{{ number_format($purchase->grand_total, 2) }}</strong>
                    </div>

                    <hr class="my-3">

                    <div class="zap-total-row">
                        <span>Paid Amount</span>
                        <strong class="text-success">
                            ₹{{ number_format($purchase->paid_amount, 2) }}
                        </strong>
                    </div>

                    <div class="zap-total-row border-0">
                        <span>Outstanding Balance</span>
                        <strong class="text-danger">
                            ₹{{ number_format($purchase->balance_amount, 2) }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- RECEIVE STOCK --}}
    @if(in_array($purchase->status, ['draft', 'partially_received']))

        <div class="zap-card">

            <div class="zap-card-header">
                <span>
                    <span class="zap-title-ico">
                        <i class="fas fa-box-open"></i>
                    </span>
                    Receive Stock
                </span>
            </div>

            <div class="zap-card-body">

                <p class="zap-muted mb-3">
                    Enter the quantity received now for each item.
                    You can receive items in multiple batches.
                </p>

                <form method="POST"
                      action="{{ route('purchases.receive', $purchase->id) }}">
                    @csrf

                    <div class="zap-table-wrap table-responsive">
                        <table class="table zap-table">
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
                                        $pending = max(
                                            0,
                                            (float) $item->quantity -
                                            (float) $item->received_quantity
                                        );
                                    @endphp

                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $item->productVariant->product->product_name ?? 'Product unavailable' }}
                                            </div>
                                            <small class="zap-muted">
                                                {{ $item->productVariant->sku ?? '' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ number_format($item->quantity, 3) }}
                                        </td>

                                        <td>
                                            {{ number_format($item->received_quantity, 3) }}
                                        </td>

                                        <td class="fw-bold">
                                            {{ number_format($pending, 3) }}
                                        </td>

                                        <td>
                                            <input type="number"
                                                   name="received[{{ $item->id }}]"
                                                   class="form-control zap-form-control"
                                                   min="0"
                                                   max="{{ $pending }}"
                                                   step="0.001"
                                                   value="0"
                                                   {{ $pending <= 0 ? 'disabled' : '' }}>
                                        </td>
                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="zap-btn zap-btn-primary mt-3">
                        <i class="fas fa-check-circle"></i>
                        Confirm Stock Received
                    </button>

                </form>
            </div>
        </div>

    @endif

    {{-- SUPPLIER PAYMENT --}}
    @if($purchase->status !== 'draft' && (float) $purchase->balance_amount > 0)

        <div class="zap-card">

            <div class="zap-card-header">
                <span>
                    <span class="zap-title-ico">
                        <i class="fas fa-wallet"></i>
                    </span>
                    Record Supplier Payment
                </span>
            </div>

            <div class="zap-card-body">

                <p class="zap-muted mb-3">
                    Outstanding balance:
                    <strong class="text-danger">
                        ₹{{ number_format($purchase->balance_amount, 2) }}
                    </strong>
                </p>

                <form method="POST"
                      action="{{ route('purchases.payment', $purchase->id) }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="zap-form-label">Payment Date *</label>

                            <input type="date"
                                   name="payment_date"
                                   class="form-control zap-form-control"
                                   value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="zap-form-label">Amount *</label>

                            <input type="number"
                                   name="amount"
                                   class="form-control zap-form-control"
                                   min="0.01"
                                   max="{{ $purchase->balance_amount }}"
                                   step="0.01"
                                   value="{{ old('amount') }}"
                                   placeholder="Enter amount"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="zap-form-label">Payment Method *</label>

                            <select name="payment_method"
                                    class="form-select zap-form-control"
                                    required>
                                <option value="">Select method</option>

                                @foreach([
                                    'cash' => 'Cash',
                                    'upi' => 'UPI',
                                    'bank_transfer' => 'Bank Transfer',
                                    'cheque' => 'Cheque',
                                    'card' => 'Card',
                                    'other' => 'Other'
                                ] as $value => $label)

                                    <option value="{{ $value }}"
                                        @selected(old('payment_method') === $value)>
                                        {{ $label }}
                                    </option>

                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="zap-form-label">Transaction Reference</label>

                            <input type="text"
                                   name="transaction_reference"
                                   class="form-control zap-form-control"
                                   maxlength="150"
                                   value="{{ old('transaction_reference') }}"
                                   placeholder="UTR / cheque number / reference">
                        </div>

                        <div class="col-md-6">
                            <label class="zap-form-label">Remarks</label>

                            <input type="text"
                                   name="remarks"
                                   class="form-control zap-form-control"
                                   value="{{ old('remarks') }}"
                                   placeholder="Optional remarks">
                        </div>

                    </div>

                    <button type="submit" class="zap-btn zap-btn-primary mt-4">
                        <i class="fas fa-credit-card"></i>
                        Record Payment
                    </button>

                </form>

            </div>
        </div>

    @endif

    {{-- PAYMENT HISTORY --}}
    <div class="zap-card">

        <div class="zap-card-header">
            <span>
                <span class="zap-title-ico">
                    <i class="fas fa-clock"></i>
                </span>
                Supplier Payment History
            </span>
        </div>

        <div class="table-responsive">
            <table class="table zap-table">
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
                            <td class="fw-semibold">
                                {{ $payment->payment_number }}
                            </td>

                            <td>
                                {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                            </td>

                            <td>
                                {{ $payment->transaction_reference ?: '—' }}
                            </td>

                            <td>
                                {{ $payment->createdBy->name ?? '—' }}
                            </td>

                            <td class="text-end fw-bold">
                                ₹{{ number_format($payment->amount, 2) }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center zap-muted py-4">
                                No supplier payments recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
