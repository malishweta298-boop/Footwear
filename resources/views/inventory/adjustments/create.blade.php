
@extends('layouts.admin')

@section('title', 'Create Stock Adjustment')
@section('page-title', 'Create Stock Adjustment')

@section('content')

<div class="container-fluid">

    <style>
        .adjustment-form-page {
            color: #102542;
        }

        .adjustment-form-card {
            background: #fff;
            border: 1px solid #e8e3da;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .adjustment-section-title {
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 18px;
            color: #102542;
        }

        .adjustment-form-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .adjustment-form-page .form-control,
        .adjustment-form-page .form-select {
            border-radius: 7px;
            min-height: 42px;
            border-color: #dce2e9;
        }

        .adjustment-form-page textarea.form-control {
            min-height: 85px;
        }

        .adjustment-table th {
            background: #f5f7fa;
            color: #475569;
            font-size: 12px;
            white-space: nowrap;
            padding: 12px;
        }

        .adjustment-table td {
            padding: 10px;
            vertical-align: middle;
        }

        .adjustment-table .form-control,
        .adjustment-table .form-select {
            min-width: 110px;
        }

        .adjustment-primary-btn {
            background: #102542;
            color: #fff;
            border-color: #102542;
        }

        .adjustment-primary-btn:hover {
            background: #1e3a5f;
            color: #fff;
        }

        .adjustment-help {
            color: #8490a0;
            font-size: 12px;
        }
    </style>

    <div class="adjustment-form-page">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h4 class="fw-bold mb-1">Create Stock Adjustment</h4>
                <p class="text-muted small mb-0">
                    Record physical stock quantities for a branch.
                </p>
            </div>

            <a href="{{ route('inventory.adjustments.index') }}"
               class="btn btn-outline-secondary mt-2">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Adjustments
            </a>

        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <div class="fw-bold mb-1">Please correct the following:</div>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($branches->isEmpty())
            <div class="alert alert-warning">
                No active branch is available for your account.
            </div>
        @elseif($variants->isEmpty())
            <div class="alert alert-warning">
                No active product variants are available. Add products and variants first.
            </div>
        @else

            <form action="{{ route('inventory.adjustments.store') }}"
                  method="POST">
                @csrf

                {{-- Basic Information --}}
                <div class="adjustment-form-card">

                    <h6 class="adjustment-section-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Adjustment Information
                    </h6>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Branch <span class="text-danger">*</span>
                            </label>

                            <select name="branch_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Branch</option>

                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                        ({{ $branch->branch_code }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Adjustment Date <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="adjustment_date"
                                   class="form-control"
                                   value="{{ old('adjustment_date', now()->toDateString()) }}"
                                   required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Adjustment Type</label>

                            <input type="text"
                                   class="form-control"
                                   value="Physical Stock Count"
                                   readonly>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                Reason <span class="text-danger">*</span>
                            </label>

                            <textarea name="reason"
                                      class="form-control"
                                      rows="2"
                                      maxlength="1000"
                                      placeholder="Enter the reason for stock adjustment..."
                                      required>{{ old('reason') }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Additional Remarks</label>

                            <textarea name="remarks"
                                      class="form-control"
                                      rows="2"
                                      maxlength="2000"
                                      placeholder="Optional remarks...">{{ old('remarks') }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- Product Quantities --}}
                <div class="adjustment-form-card">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                        <div>
                            <h6 class="adjustment-section-title mb-1">
                                <i class="fas fa-boxes me-2"></i>
                                Product Stock Details
                            </h6>

                            <div class="adjustment-help">
                                Select products and enter their physically counted quantities.
                            </div>
                        </div>

                        <button type="button"
                                class="btn btn-outline-primary btn-sm mt-2"
                                id="addAdjustmentRow">
                            <i class="fas fa-plus me-1"></i>
                            Add Product
                        </button>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-bordered adjustment-table"
                               id="adjustmentItemsTable">

                            <thead>
                                <tr>
                                    <th style="min-width:280px;">Product Variant</th>
                                    <th style="min-width:150px;">Counted Quantity</th>
                                    <th style="min-width:200px;">Remarks</th>
                                    <th style="width:65px;">Action</th>
                                </tr>
                            </thead>

                            <tbody id="adjustmentItemsBody">

                                @php
                                    $oldItems = old('items', [
                                        [
                                            'product_variant_id' => '',
                                            'counted_quantity' => '',
                                            'remarks' => '',
                                        ]
                                    ]);
                                @endphp

                                @foreach($oldItems as $index => $item)

                                    <tr>

                                        <td>
                                            <select name="items[{{ $index }}][product_variant_id]"
                                                    class="form-select variant-select"
                                                    required>

                                                <option value="">Select Product Variant</option>

                                                @foreach($variants as $variant)

                                                    <option value="{{ $variant->id }}"
                                                        {{ ($item['product_variant_id'] ?? '') == $variant->id ? 'selected' : '' }}>

                                                        {{ $variant->product?->product_name ?? 'Product' }}
                                                        | SKU: {{ $variant->sku }}
                                                        | Size: {{ $variant->size?->size_name ?? '-' }}
                                                        | Colour: {{ $variant->colour?->colour_name ?? '-' }}

                                                    </option>

                                                @endforeach

                                            </select>
                                        </td>

                                        <td>
                                            <input type="number"
                                                   name="items[{{ $index }}][counted_quantity]"
                                                   class="form-control"
                                                   min="0"
                                                   step="0.001"
                                                   value="{{ $item['counted_quantity'] ?? '' }}"
                                                   placeholder="0.000"
                                                   required>
                                        </td>

                                        <td>
                                            <input type="text"
                                                   name="items[{{ $index }}][remarks]"
                                                   class="form-control"
                                                   maxlength="1000"
                                                   value="{{ $item['remarks'] ?? '' }}"
                                                   placeholder="Optional remarks">
                                        </td>

                                        <td class="text-center">
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm remove-adjustment-row">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="d-flex justify-content-end gap-2 mb-4">

                    <a href="{{ route('inventory.adjustments.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn adjustment-primary-btn">
                        <i class="fas fa-save me-1"></i>
                        Save Adjustment
                    </button>

                </div>

            </form>

        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('adjustmentItemsBody');
    const addButton = document.getElementById('addAdjustmentRow');

    if (!tbody || !addButton) {
        return;
    }

    let rowIndex = {{ count(old('items', [['product_variant_id' => '', 'counted_quantity' => '', 'remarks' => '']])) }};

    const variantOptions = `
        <option value="">Select Product Variant</option>
        @foreach($variants as $variant)
            <option value="{{ $variant->id }}">
                {{ $variant->product?->product_name ?? 'Product' }}
                | SKU: {{ $variant->sku }}
                | Size: {{ $variant->size?->size_name ?? '-' }}
                | Colour: {{ $variant->colour?->colour_name ?? '-' }}
            </option>
        @endforeach
    `;

    addButton.addEventListener('click', function () {

        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_variant_id]"
                        class="form-select variant-select"
                        required>
                    ${variantOptions}
                </select>
            </td>

            <td>
                <input type="number"
                       name="items[${rowIndex}][counted_quantity]"
                       class="form-control"
                       min="0"
                       step="0.001"
                       placeholder="0.000"
                       required>
            </td>

            <td>
                <input type="text"
                       name="items[${rowIndex}][remarks]"
                       class="form-control"
                       maxlength="1000"
                       placeholder="Optional remarks">
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-outline-danger btn-sm remove-adjustment-row">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        rowIndex++;
    });

    tbody.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-adjustment-row');

        if (!removeButton) {
            return;
        }

        const rows = tbody.querySelectorAll('tr');

        if (rows.length <= 1) {
            alert('At least one product is required.');
            return;
        }

        removeButton.closest('tr').remove();
    });

});
</script>

@endsection
