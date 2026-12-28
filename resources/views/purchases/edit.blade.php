@extends('layouts.admin')

@section('title', 'Edit Purchase')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="mb-1">Edit Purchase</h3>
            <p class="text-muted mb-0">
                Update draft purchase: {{ $purchase->purchase_number }}
            </p>
        </div>
        <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Purchase
        </a>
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

    <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" id="purchaseForm">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Purchase Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Branch <span class="text-danger">*</span></label>
                        <select name="branch_id" class="form-select" required>
                            <option value="">Select Branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ old('branch_id', $purchase->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id', $purchase->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_name }} ({{ $supplier->supplier_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Supplier Invoice Number</label>
                        <input type="text" name="supplier_invoice_number"
                               class="form-control"
                               value="{{ old('supplier_invoice_number', $purchase->supplier_invoice_number) }}"
                               placeholder="Enter supplier invoice number">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" name="purchase_date" class="form-control"
                               value="{{ old('purchase_date', $purchase->purchase_date?->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control"
                               value="{{ old('due_date', $purchase->due_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Other Charges (₹)</label>
                        <input type="number" name="other_charges" id="otherCharges"
                               class="form-control" min="0" step="0.01"
                               value="{{ old('other_charges', $purchase->other_charges ?? 0) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Round Off (₹)</label>
                        <input type="number" name="round_off" id="roundOff"
                               class="form-control" step="0.01"
                               value="{{ old('round_off', $purchase->round_off ?? 0) }}">
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0"><i class="fas fa-shoe-prints me-2"></i>Purchase Items</h5>
                <button type="button" class="btn btn-primary btn-sm" id="addItem">
                    <i class="fas fa-plus me-1"></i> Add Product
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:260px;">Product Variant</th>
                                <th style="min-width:110px;">HSN Code</th>
                                <th style="min-width:100px;">Quantity</th>
                                <th style="min-width:125px;">Unit Price (₹)</th>
                                <th style="min-width:110px;">Discount %</th>
                                <th style="min-width:100px;">GST %</th>
                                <th style="min-width:130px;">Line Total (₹)</th>
                                <th style="width:65px;">Remove</th>
                            </tr>
                        </thead>

                        <tbody id="purchaseItems">
                            @foreach($purchase->items as $item)
                                @php
                                    $selectedProduct = $item->productVariant?->product;
                                    $selectedHsn = $selectedProduct?->hsnCode;
                                    $selectedGst = $selectedHsn?->taxRate?->tax_percentage ?? $item->gst_rate ?? 0;
                                @endphp

                                <tr>
                                    <td>
                                        <select name="items[{{ $loop->index }}][product_variant_id]"
                                                class="form-select variant-select" required>
                                            <option value="">Select Product Variant</option>

                                            @foreach($products as $product)
                                                @foreach($product->variants as $variant)
                                                    @if($variant->is_active || $variant->id == $item->product_variant_id)
                                                        <option value="{{ $variant->id }}"
                                                            data-price="{{ $variant->purchase_price ?? $product->default_purchase_price }}"
                                                            data-hsn="{{ $product->hsnCode?->hsn_code ?? '' }}"
                                                            data-gst="{{ $product->hsnCode?->taxRate?->tax_percentage ?? $product->gst_rate ?? 0 }}"
                                                            {{ $variant->id == $item->product_variant_id ? 'selected' : '' }}>
                                                            {{ $product->product_name }}
                                                            | {{ $variant->size->size_name ?? 'No Size' }}
                                                            | {{ $variant->colour->colour_name ?? 'No Colour' }}
                                                            | SKU: {{ $variant->sku }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                        </select>
                                    </td>

                                    <td>
                                        <span class="hsn-display fw-semibold">
                                            {{ $item->hsn_code ?? $selectedHsn?->hsn_code ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <input type="number" name="items[{{ $loop->index }}][quantity]"
                                               class="form-control quantity-input"
                                               min="0.001" step="0.001"
                                               value="{{ old('items.'.$loop->index.'.quantity', $item->quantity) }}"
                                               required>
                                    </td>

                                    <td>
                                        <input type="number" name="items[{{ $loop->index }}][unit_price]"
                                               class="form-control price-input"
                                               min="0" step="0.01"
                                               value="{{ old('items.'.$loop->index.'.unit_price', $item->unit_price) }}"
                                               required>
                                    </td>

                                    <td>
                                        <input type="number" name="items[{{ $loop->index }}][discount_percentage]"
                                               class="form-control discount-input"
                                               min="0" max="100" step="0.01"
                                               value="{{ old('items.'.$loop->index.'.discount_percentage', $item->discount_percentage ?? 0) }}">
                                    </td>

                                    <td>
                                        <input type="number" name="items[{{ $loop->index }}][gst_rate]"
                                               class="form-control gst-input"
                                               min="0" max="100" step="0.01"
                                               value="{{ old('items.'.$loop->index.'.gst_rate', $selectedGst) }}"
                                               readonly>
                                    </td>

                                    <td class="line-total fw-bold">₹0.00</td>

                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger remove-row">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mb-0">
                    HSN and GST are fetched from the selected product's HSN configuration.
                    Stock will not change when editing a draft. Stock increases only after receiving the purchase.
                </p>
            </div>
        </div>

        <div class="row justify-content-end mb-4">
            <div class="col-md-5 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Purchase Summary</h5>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong id="subtotalDisplay">₹0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Item Discounts</span>
                            <strong id="discountDisplay">₹0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Taxable Amount</span>
                            <strong id="taxableDisplay">₹0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>GST Amount</span>
                            <strong id="gstDisplay">₹0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Other Charges</span>
                            <strong id="chargesDisplay">₹0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Round Off</span>
                            <strong id="roundOffDisplay">₹0.00</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Grand Total</strong>
                            <h4 class="mb-0 text-primary" id="grandTotalDisplay">₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <label class="form-label">Purchase Notes</label>
                <textarea name="notes" class="form-control" rows="3"
                          placeholder="Enter additional purchase details...">{{ old('notes', $purchase->notes) }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-1"></i> Update Purchase
            </button>
        </div>

    </form>
</div>

<template id="variantOptions">
    <option value="">Select Product Variant</option>

    @foreach($products as $product)
        @foreach($product->variants as $variant)
            @if($variant->is_active)
                <option value="{{ $variant->id }}"
                    data-price="{{ $variant->purchase_price ?? $product->default_purchase_price }}"
                    data-hsn="{{ $product->hsnCode?->hsn_code ?? '' }}"
                    data-gst="{{ $product->hsnCode?->taxRate?->tax_percentage ?? $product->gst_rate ?? 0 }}">
                    {{ $product->product_name }}
                    | {{ $variant->size->size_name ?? 'No Size' }}
                    | {{ $variant->colour->colour_name ?? 'No Colour' }}
                    | SKU: {{ $variant->sku }}
                </option>
            @endif
        @endforeach
    @endforeach
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('purchaseItems');
    const template = document.getElementById('variantOptions');
    const addButton = document.getElementById('addItem');

    let rowIndex = {{ $purchase->items->count() }};

    function money(value) {
        return '₹' + Number(value || 0).toFixed(2);
    }

    function addRow() {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_variant_id]"
                        class="form-select variant-select" required>
                    ${template.innerHTML}
                </select>
            </td>

            <td>
                <span class="hsn-display fw-semibold">—</span>
            </td>

            <td>
                <input type="number" name="items[${rowIndex}][quantity]"
                       class="form-control quantity-input"
                       min="0.001" step="0.001" value="1" required>
            </td>

            <td>
                <input type="number" name="items[${rowIndex}][unit_price]"
                       class="form-control price-input"
                       min="0" step="0.01" value="0" required>
            </td>

            <td>
                <input type="number" name="items[${rowIndex}][discount_percentage]"
                       class="form-control discount-input"
                       min="0" max="100" step="0.01" value="0">
            </td>

            <td>
                <input type="number" name="items[${rowIndex}][gst_rate]"
                       class="form-control gst-input"
                       min="0" max="100" step="0.01" value="0" readonly>
            </td>

            <td class="line-total fw-bold">₹0.00</td>

            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        rowIndex++;

        calculateTotals();
    }

    function calculateTotals() {

        let subtotal = 0;
        let discounts = 0;
        let taxable = 0;
        let gstTotal = 0;

        tbody.querySelectorAll('tr').forEach(row => {

            const quantity = Number(row.querySelector('.quantity-input').value) || 0;
            const price = Number(row.querySelector('.price-input').value) || 0;
            const discountRate = Number(row.querySelector('.discount-input').value) || 0;
            const gstRate = Number(row.querySelector('.gst-input').value) || 0;

            const gross = quantity * price;
            const discount = gross * discountRate / 100;
            const taxableAmount = gross - discount;
            const gst = taxableAmount * gstRate / 100;
            const lineTotal = taxableAmount + gst;

            subtotal += gross;
            discounts += discount;
            taxable += taxableAmount;
            gstTotal += gst;

            row.querySelector('.line-total').textContent = money(lineTotal);
        });

        const charges = Number(document.getElementById('otherCharges').value) || 0;
        const roundOff = Number(document.getElementById('roundOff').value) || 0;

        const grandTotal = taxable + gstTotal + charges + roundOff;

        document.getElementById('subtotalDisplay').textContent = money(subtotal);
        document.getElementById('discountDisplay').textContent = money(discounts);
        document.getElementById('taxableDisplay').textContent = money(taxable);
        document.getElementById('gstDisplay').textContent = money(gstTotal);
        document.getElementById('chargesDisplay').textContent = money(charges);
        document.getElementById('roundOffDisplay').textContent = money(roundOff);
        document.getElementById('grandTotalDisplay').textContent = money(grandTotal);
    }

    addButton.addEventListener('click', addRow);

    tbody.addEventListener('change', function (event) {

        if (event.target.classList.contains('variant-select')) {

            const option = event.target.selectedOptions[0];
            const row = event.target.closest('tr');

            if (option && option.value) {

                row.querySelector('.price-input').value = option.dataset.price || 0;
                row.querySelector('.gst-input').value = option.dataset.gst || 0;
                row.querySelector('.hsn-display').textContent = option.dataset.hsn || '—';

            } else {

                row.querySelector('.price-input').value = 0;
                row.querySelector('.gst-input').value = 0;
                row.querySelector('.hsn-display').textContent = '—';
            }

            calculateTotals();
        }
    });

    tbody.addEventListener('input', function (event) {
        if (event.target.matches('input')) {
            calculateTotals();
        }
    });

    tbody.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-row');

        if (button) {
            button.closest('tr').remove();
            calculateTotals();
        }
    });

    document.getElementById('otherCharges').addEventListener('input', calculateTotals);
    document.getElementById('roundOff').addEventListener('input', calculateTotals);

    document.getElementById('purchaseForm').addEventListener('submit', function (event) {

        if (tbody.querySelectorAll('tr').length === 0) {
            event.preventDefault();
            alert('Please add at least one purchase item.');
        }
    });

    calculateTotals();
});
</script>
@endsection
