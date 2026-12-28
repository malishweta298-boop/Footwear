@extends('layouts.admin')

@section('title', 'Create Purchase')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    .zap-ui .zap-page-head {
        display:flex; align-items:flex-end; justify-content:space-between;
        flex-wrap:wrap; gap:14px; margin-bottom:1.3rem;
    }

    .zap-ui .zap-back {
        display:inline-flex; align-items:center; gap:8px; padding:7px 16px;
        border-radius:999px; background:var(--sky-lt); color:var(--royal);
        font-size:12.5px; font-weight:700;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }

    .zap-ui .zap-back:hover {
        background:var(--royal); color:#fff; transform:translateX(-2px);
    }

    .zap-ui .zap-page-title {
        margin:16px 0 4px; font-family:var(--f-head); font-weight:700;
        letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub {
        margin:0; font-size:13.5px; color:var(--muted);
    }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn:focus-visible {
        outline:2px solid var(--royal); outline-offset:3px;
    }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover {
        color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1);
    }

    .zap-ui .zap-btn.is-ghost {
        background:var(--mist); color:var(--royal); border:1px solid var(--line);
    }

    .zap-ui .zap-btn.is-ghost:hover {
        background:var(--sky-lt); color:var(--royal);
    }

    .zap-ui .zap-btn.sm { padding:7px 16px; font-size:12.5px; }

    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center;
        border:1px solid transparent; border-radius:11px; font-size:13px;
        cursor:pointer; padding:0; transition:background .2s ease, color .2s ease, transform .2s ease;
    }

    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-icon-btn.is-delete {
        background:var(--bad-soft); color:var(--bad);
    }

    .zap-ui .zap-icon-btn.is-delete:hover {
        background:var(--bad); color:#fff;
    }

    .zap-ui .alert {
        border:0; border-radius:16px; font-weight:600;
    }

    .zap-ui .alert-danger {
        background:var(--bad-soft); color:var(--bad);
    }

    .zap-ui .alert ul { font-weight:500; }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 24px; background:#fff; border-bottom:1px solid var(--line);
    }

    .zap-ui .card-header h5 {
        margin:0; font-family:var(--f-head); font-size:1.12rem;
        font-weight:700; color:var(--navy);
        display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue);
        font-size:.9rem;
    }

    .zap-ui .card-body { padding:26px; }

    .zap-ui .zap-toolbar {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px;
    }

    .zap-ui .form-label {
        font-size:12.5px; font-weight:700; color:var(--navy-2);
        margin-bottom:6px;
    }

    .zap-ui .required { color:var(--bad); }

    .zap-ui .form-control,
    .zap-ui .form-select {
        min-height:42px; padding:10px 14px;
        border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }

    .zap-ui textarea.form-control { min-height:0; }

    .zap-ui .form-control::placeholder { color:#8CA0B8; }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .form-control[readonly] {
        background-color:#F4F7FB; color:var(--navy-2);
    }

    .zap-ui .zap-note {
        display:flex; align-items:flex-start; gap:10px;
        margin-top:16px; padding:12px 16px; border-radius:16px;
        background:var(--sky-lt); color:var(--royal);
        font-size:13px; line-height:1.5;
    }

    .zap-ui .zap-note i { margin-top:3px; color:var(--blue); }

    .zap-ui .zap-items-wrap {
        border:1px solid var(--line); border-radius:18px; overflow:hidden;
    }

    .zap-ui .table {
        --bs-table-bg:transparent; margin-bottom:0; color:var(--navy-2);
    }

    .zap-ui .table thead th {
        padding:13px 14px; background:var(--mist);
        border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em;
        text-transform:uppercase; white-space:nowrap;
    }

    .zap-ui .table td {
        padding:12px 14px; border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle; font-size:14px;
    }

    .zap-ui .table tbody tr:last-child td { border-bottom:0; }

    .zap-ui .table td .form-control,
    .zap-ui .table td .form-select {
        min-height:38px; padding:7px 12px; background-color:#fff;
    }

    .zap-ui .line-total {
        font-family:var(--f-head); font-weight:700;
        color:var(--navy); white-space:nowrap;
    }

    .zap-ui .hsn-display {
        font-weight:700; color:var(--royal); white-space:nowrap;
    }

    .zap-ui .zap-summary-row {
        display:flex; justify-content:space-between; gap:10px;
        padding:9px 0; border-bottom:1px dashed var(--line); font-size:14px;
    }

    .zap-ui .zap-summary-row span { color:var(--muted); }

    .zap-ui .zap-summary-row strong {
        color:var(--navy); font-weight:700;
    }

    .zap-ui .zap-grand {
        display:flex; align-items:center; justify-content:space-between;
        margin-top:16px; padding:14px 18px; border-radius:18px;
        background:linear-gradient(135deg,var(--navy),var(--royal)); color:#fff;
    }

    .zap-ui .zap-grand span {
        font-family:var(--f-head); font-weight:600; font-size:1rem; opacity:.92;
    }

    .zap-ui .zap-grand strong {
        font-family:var(--f-head); font-size:1.6rem;
        font-weight:800; color:#fff;
    }

    @media (max-width:575.98px) {
        .zap-ui .card-body { padding:20px 18px; }
        .zap-ui .card-header { padding:16px 18px; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn,
        .zap-ui .zap-back,
        .zap-ui .zap-icon-btn { transition:none; }

        .zap-ui .zap-btn:hover,
        .zap-ui .zap-back:hover,
        .zap-ui .zap-icon-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-purchase-form">

    {{-- PAGE HEADER --}}
    <div class="zap-page-head">
        <div>
            <a href="{{ route('purchases.index') }}" class="zap-back">
                <i class="fas fa-arrow-left"></i> Back to Purchases
            </a>

            <h2 class="zap-page-title">Create Purchase</h2>
            <p class="zap-page-sub">
                Record supplier purchases and incoming footwear stock.
            </p>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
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

    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
        @csrf

        {{-- PURCHASE INFORMATION --}}
        <div class="card">
            <div class="card-header">
                <h5>
                    <span class="zap-title-ico">
                        <i class="fas fa-file-invoice"></i>
                    </span>
                    Purchase Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            Branch <span class="required">*</span>
                        </label>

                        <select name="branch_id" class="form-select" required>
                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Supplier <span class="required">*</span>
                        </label>

                        <select name="supplier_id" class="form-select" required>
                            <option value="">Select Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_name }}
                                    ({{ $supplier->supplier_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Supplier Invoice Number</label>

                        <input type="text"
                               name="supplier_invoice_number"
                               class="form-control"
                               value="{{ old('supplier_invoice_number') }}"
                               placeholder="Enter supplier invoice number">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Purchase Date <span class="required">*</span>
                        </label>

                        <input type="date"
                               name="purchase_date"
                               class="form-control"
                               value="{{ old('purchase_date', now()->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Due Date</label>

                        <input type="date"
                               name="due_date"
                               class="form-control"
                               value="{{ old('due_date') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Other Charges (₹)</label>

                        <input type="number"
                               name="other_charges"
                               id="otherCharges"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('other_charges', 0) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- PURCHASE ITEMS --}}
        <div class="card">
            <div class="card-header">
                <div class="zap-toolbar">
                    <h5>
                        <span class="zap-title-ico">
                            <i class="fas fa-shoe-prints"></i>
                        </span>
                        Purchase Items
                    </h5>

                    <button type="button"
                            class="zap-btn is-primary sm"
                            id="addItem">
                        <i class="fas fa-plus"></i>
                        Add Product
                    </button>
                </div>
            </div>

            <div class="card-body">

                <div class="zap-items-wrap table-responsive">
                    <table class="table align-middle" id="itemsTable">
                        <thead>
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

                        <tbody id="purchaseItems"></tbody>
                    </table>
                </div>

                <div class="zap-note">
                    <i class="fas fa-circle-info"></i>
                    <span>
                        Select the exact size and colour variant for each purchased item.
                        HSN and GST are automatically filled from the selected product.
                        Stock will increase only when the purchase is received.
                    </span>
                </div>

            </div>
        </div>

        {{-- PURCHASE SUMMARY --}}
        <div class="row justify-content-end">
            <div class="col-md-6 col-lg-5 col-xl-4">

                <div class="card">
                    <div class="card-header">
                        <h5>
                            <span class="zap-title-ico">
                                <i class="fas fa-calculator"></i>
                            </span>
                            Purchase Summary
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="zap-summary-row">
                            <span>Subtotal</span>
                            <strong id="subtotalDisplay">₹0.00</strong>
                        </div>

                        <div class="zap-summary-row">
                            <span>Item Discounts</span>
                            <strong id="discountDisplay">₹0.00</strong>
                        </div>

                        <div class="zap-summary-row">
                            <span>Taxable Amount</span>
                            <strong id="taxableDisplay">₹0.00</strong>
                        </div>

                        <div class="zap-summary-row">
                            <span>GST Amount</span>
                            <strong id="gstDisplay">₹0.00</strong>
                        </div>

                        <div class="zap-summary-row" style="border-bottom:0;">
                            <span>Other Charges</span>
                            <strong id="chargesDisplay">₹0.00</strong>
                        </div>

                        <div class="zap-grand">
                            <span>Grand Total</span>
                            <strong id="grandTotalDisplay">₹0.00</strong>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- PURCHASE NOTES --}}
        <div class="card">
            <div class="card-header">
                <h5>
                    <span class="zap-title-ico">
                        <i class="fas fa-note-sticky"></i>
                    </span>
                    Purchase Notes
                </h5>
            </div>

            <div class="card-body">
                <textarea name="notes"
                          class="form-control"
                          rows="3"
                          placeholder="Enter additional purchase details...">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('purchases.index') }}" class="zap-btn is-ghost">
                Cancel
            </a>

            <button type="submit" class="zap-btn is-primary">
                <i class="fas fa-save"></i>
                Save Purchase
            </button>
        </div>

    </form>
</div>

{{-- PRODUCT VARIANT OPTIONS --}}
<template id="variantOptions">
    <option value="">Select Product Variant</option>

    @foreach($products as $product)
        @foreach($product->variants as $variant)
            @if($variant->is_active)
                <option value="{{ $variant->id }}"
                        data-price="{{ $variant->purchase_price ?? $product->default_purchase_price ?? 0 }}"
                        data-hsn="{{ $product->hsnCode?->hsn_code ?? '' }}"
                        data-gst="{{ $product->hsnCode?->taxRate?->tax_percentage ?? 0 }}">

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
    const otherChargesInput = document.getElementById('otherCharges');
    const purchaseForm = document.getElementById('purchaseForm');

    let rowIndex = 0;

    function money(value) {
        return '₹' + Number(value || 0).toFixed(2);
    }

    function addRow() {

        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_variant_id]"
                        class="form-select variant-select"
                        required>
                    ${template.innerHTML}
                </select>
            </td>

            <td class="hsn-display">—</td>

            <td>
                <input type="number"
                       name="items[${rowIndex}][quantity]"
                       class="form-control quantity-input"
                       min="0.001"
                       step="0.001"
                       value="1"
                       required>
            </td>

            <td>
                <input type="number"
                       name="items[${rowIndex}][unit_price]"
                       class="form-control price-input"
                       min="0"
                       step="0.01"
                       value="0"
                       required>
            </td>

            <td>
                <input type="number"
                       name="items[${rowIndex}][discount_percentage]"
                       class="form-control discount-input"
                       min="0"
                       max="100"
                       step="0.01"
                       value="0">
            </td>

            <td>
                <input type="number"
                       name="items[${rowIndex}][gst_rate]"
                       class="form-control gst-input"
                       min="0"
                       max="100"
                       step="0.01"
                       value="0"
                       readonly
                       required>
            </td>

            <td class="line-total">₹0.00</td>

            <td class="text-center">
                <button type="button"
                        class="zap-icon-btn is-delete remove-row"
                        title="Remove item"
                        aria-label="Remove item">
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

        tbody.querySelectorAll('tr').forEach(function (row) {

            const quantity = Number(
                row.querySelector('.quantity-input').value
            ) || 0;

            const price = Number(
                row.querySelector('.price-input').value
            ) || 0;

            const discountRate = Number(
                row.querySelector('.discount-input').value
            ) || 0;

            const gstRate = Number(
                row.querySelector('.gst-input').value
            ) || 0;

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

        const charges = Number(otherChargesInput.value) || 0;

        const grandTotal = taxable + gstTotal + charges;

        document.getElementById('subtotalDisplay').textContent =
            money(subtotal);

        document.getElementById('discountDisplay').textContent =
            money(discounts);

        document.getElementById('taxableDisplay').textContent =
            money(taxable);

        document.getElementById('gstDisplay').textContent =
            money(gstTotal);

        document.getElementById('chargesDisplay').textContent =
            money(charges);

        document.getElementById('grandTotalDisplay').textContent =
            money(grandTotal);
    }

    // ADD PRODUCT ROW
    addButton.addEventListener('click', addRow);

    // AUTO-FILL HSN, GST AND PURCHASE PRICE
    tbody.addEventListener('change', function (event) {

        if (!event.target.classList.contains('variant-select')) {
            return;
        }

        const select = event.target;
        const option = select.selectedOptions[0];
        const row = select.closest('tr');

        if (!row) {
            return;
        }

        if (option && option.value) {

            const price = Number(option.dataset.price) || 0;
            const gst = Number(option.dataset.gst) || 0;
            const hsn = option.dataset.hsn || '';

            row.querySelector('.price-input').value = price.toFixed(2);
            row.querySelector('.gst-input').value = gst;
            row.querySelector('.hsn-display').textContent = hsn || '—';

        } else {

            row.querySelector('.price-input').value = '0';
            row.querySelector('.gst-input').value = '0';
            row.querySelector('.hsn-display').textContent = '—';

        }

        calculateTotals();
    });

    // RECALCULATE WHEN QUANTITY, PRICE OR DISCOUNT CHANGES
    tbody.addEventListener('input', function (event) {

        if (
            event.target.matches('.quantity-input') ||
            event.target.matches('.price-input') ||
            event.target.matches('.discount-input')
        ) {
            calculateTotals();
        }
    });

    // REMOVE PRODUCT ROW
    tbody.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-row');

        if (!button) {
            return;
        }

        button.closest('tr').remove();

        calculateTotals();
    });

    // OTHER CHARGES
    otherChargesInput.addEventListener('input', calculateTotals);

    // FORM VALIDATION
    purchaseForm.addEventListener('submit', function (event) {

        const rows = tbody.querySelectorAll('tr');

        if (rows.length === 0) {
            event.preventDefault();
            alert('Please add at least one purchase item.');
            return;
        }

        let valid = true;

        rows.forEach(function (row) {

            const variant = row.querySelector('.variant-select').value;
            const quantity = Number(row.querySelector('.quantity-input').value);
            const price = Number(row.querySelector('.price-input').value);
            const discount = Number(row.querySelector('.discount-input').value);

            if (
                !variant ||
                quantity <= 0 ||
                price < 0 ||
                discount < 0 ||
                discount > 100
            ) {
                valid = false;
            }
        });

        if (!valid) {
            event.preventDefault();
            alert('Please select valid product variants and enter valid item values.');
        }
    });

    // START WITH ONE EMPTY ITEM ROW
    addRow();

});
</script>

@endsection
