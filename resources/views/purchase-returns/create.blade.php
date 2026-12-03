
@extends('layouts.admin')

@section('title', 'Create Purchase Return')

@section('content')
@php
    $purchaseData = $purchases->map(function ($purchase) {
        return [
            'id' => $purchase->id,
            'items' => $purchase->items->map(function ($item) {
                $variant = $item->productVariant;

                return [
                    'id' => $item->id,
                    'product' => $variant->product->name ?? 'Product',
                    'sku' => $variant->sku ?? '',
                    'size' => $variant->size->name ?? '',
                    'colour' => $variant->colour->name ?? '',
                    'received' => (float) $item->received_quantity,
                ];
            })->values()->all(),
        ];
    })->values()->all();
@endphp

<div class="container-fluid purchase-return-form">

    <div class="mb-4">
        <h3 class="mb-1">Create Purchase Return</h3>
        <p class="text-muted mb-0">
            Select a received purchase and enter the products being returned.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct these errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchase-returns.store') }}"
          method="POST"
          id="returnForm">
        @csrf

        {{-- Return Details --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header return-pink">
                <h5 class="mb-0">Return Details</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Select Purchase <span class="text-danger">*</span>
                        </label>

                        <select name="purchase_id"
                                id="purchase_id"
                                class="form-select"
                                required>
                            <option value="">Choose Purchase</option>

                            @foreach($purchases as $purchase)
                                <option value="{{ $purchase->id }}"
                                    {{ (string) old('purchase_id') === (string) $purchase->id ? 'selected' : '' }}>
                                    {{ $purchase->purchase_number }}
                                    — {{ $purchase->supplier->name ?? 'Supplier' }}
                                    — {{ $purchase->branch->branch_name ?? 'Branch' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Return Date <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="return_date"
                               class="form-control"
                               value="{{ old('return_date', now()->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            Return Type <span class="text-danger">*</span>
                        </label>

                        <select name="return_type"
                                class="form-select"
                                required>
                            <option value="credit_note"
                                {{ old('return_type', 'credit_note') === 'credit_note' ? 'selected' : '' }}>
                                Credit Note
                            </option>

                            <option value="refund"
                                {{ old('return_type') === 'refund' ? 'selected' : '' }}>
                                Refund
                            </option>

                            <option value="replacement"
                                {{ old('return_type') === 'replacement' ? 'selected' : '' }}>
                                Replacement
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Return Reason</label>

                        <input type="text"
                               name="reason"
                               class="form-control"
                               value="{{ old('reason') }}"
                               placeholder="Enter reason for return">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Remarks</label>

                        <input type="text"
                               name="remarks"
                               class="form-control"
                               value="{{ old('remarks') }}"
                               placeholder="Additional remarks">
                    </div>

                </div>
            </div>
        </div>

        {{-- Products to Return --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header return-sky d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Products to Return</h5>
                <span class="small">Choose purchase items below</span>
            </div>

            <div class="card-body">

                <div id="purchaseMessage"
                     class="text-muted text-center py-4">
                    Please select a purchase to load its products.
                </div>

                <div class="table-responsive"
                     id="itemsWrapper"
                     style="display:none;">

                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Received Qty</th>
                                <th>Previously Returned</th>
                                <th>Return Qty</th>
                                <th>Reason</th>
                            </tr>
                        </thead>

                        <tbody id="purchaseItems"></tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('purchase-returns.index') }}"
               class="btn btn-light border">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-return"
                    id="saveButton"
                    disabled>
                <i class="fas fa-save me-1"></i>
                Save Return Draft
            </button>
        </div>

    </form>
</div>

<script>
const purchases = @json($purchaseData);

const purchaseSelect = document.getElementById('purchase_id');
const purchaseItems = document.getElementById('purchaseItems');
const itemsWrapper = document.getElementById('itemsWrapper');
const purchaseMessage = document.getElementById('purchaseMessage');
const saveButton = document.getElementById('saveButton');

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function loadPurchaseItems(purchaseId) {
    purchaseItems.innerHTML = '';
    itemsWrapper.style.display = 'none';
    saveButton.disabled = true;

    const purchase = purchases.find(
        item => String(item.id) === String(purchaseId)
    );

    if (!purchase || !purchase.items.length) {
        purchaseMessage.textContent = purchaseId
            ? 'No received purchase items are available.'
            : 'Please select a purchase to load its products.';

        purchaseMessage.style.display = 'block';
        return;
    }

    purchaseMessage.style.display = 'none';
    itemsWrapper.style.display = 'block';

    purchase.items.forEach(item => {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <strong>${escapeHtml(item.product)}</strong>
                <br>
                <small class="text-muted">
                    ${escapeHtml(item.sku)}
                    ${item.size ? ' | ' + escapeHtml(item.size) : ''}
                    ${item.colour ? ' | ' + escapeHtml(item.colour) : ''}
                </small>

                <input type="hidden"
                       name="items[${item.id}][purchase_item_id]"
                       value="${item.id}">
            </td>

            <td>${Number(item.received).toFixed(3)}</td>

            <td class="text-muted">
                Calculated on save
            </td>

            <td>
                <input type="number"
                       name="items[${item.id}][quantity]"
                       class="form-control return-quantity"
                       min="0"
                       max="${Number(item.received)}"
                       step="0.001"
                       value="0"
                       style="min-width:110px">
            </td>

            <td>
                <input type="text"
                       name="items[${item.id}][reason]"
                       class="form-control"
                       placeholder="Optional reason">
            </td>
        `;

        purchaseItems.appendChild(row);
    });

    saveButton.disabled = false;
}

purchaseSelect.addEventListener('change', function () {
    loadPurchaseItems(this.value);
});

document.getElementById('returnForm').addEventListener('submit', function (event) {
    const quantities = [
        ...document.querySelectorAll('.return-quantity')
    ];

    let hasQuantity = false;
    let invalidQuantity = false;

    quantities.forEach(input => {
        const quantity = Number(input.value);
        const maximum = Number(input.max);

        if (quantity > 0) {
            hasQuantity = true;
        }

        if (!Number.isFinite(quantity) || quantity < 0 || quantity > maximum) {
            invalidQuantity = true;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });

    if (!hasQuantity || invalidQuantity) {
        event.preventDefault();

        if (!hasQuantity) {
            alert('Please enter a return quantity for at least one product.');
        } else {
            alert('Please enter valid return quantities within the received quantity.');
        }
    }
});

// Restore selected purchase after validation errors.
if (purchaseSelect.value) {
    loadPurchaseItems(purchaseSelect.value);
}
</script>

<style>
.purchase-return-form {
    --pink: #FCE4EC;
    --sky: #E1F3FA;
    --peach: #FFF1E6;
    color: #51464b;
}

.purchase-return-form .return-pink {
    background: var(--pink);
    color: #754c5d;
}

.purchase-return-form .return-sky {
    background: var(--sky);
    color: #496675;
}

.purchase-return-form .return-sky .small {
    color: #607b87;
}

.purchase-return-form .table thead th {
    background: var(--peach);
    color: #66534a;
    white-space: nowrap;
}

.purchase-return-form .btn-return {
    background: #F8D7E2;
    color: #754c5d;
    border: 1px solid #efc4d2;
}

.purchase-return-form .btn-return:hover {
    background: #f4c6d5;
    color: #684153;
}

.purchase-return-form .form-control:focus,
.purchase-return-form .form-select:focus {
    border-color: #e8b6c8;
    box-shadow: 0 0 0 .2rem rgba(248, 215, 226, .4);
}
</style>
@endsection
