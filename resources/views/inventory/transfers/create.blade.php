 @extends('layouts.admin')

@section('title', 'Create Stock Transfer')
@section('page-title', 'Create Stock Transfer')

@section('content')
<div class="container-fluid">

    <style>
        .transfer-form {
            color: #102542;
        }

        .transfer-form .form-card {
            background: #fff;
            border: 1px solid #e8e3d9;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .transfer-form .section-title {
            color: #102542;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 18px;
        }

        .transfer-form label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .transfer-form .form-control,
        .transfer-form .form-select {
            border-radius: 7px;
            min-height: 42px;
        }

        .transfer-form .btn-primary-custom {
            background: #102542;
            color: #fff;
            border: 0;
            border-radius: 7px;
            padding: 10px 20px;
        }

        .transfer-form .btn-primary-custom:hover {
            background: #1e3a5f;
            color: #fff;
        }

        .transfer-form .btn-outline-custom {
            border: 1px solid #c79c5a;
            color: #102542;
            border-radius: 7px;
            padding: 8px 14px;
            background: #fff;
        }

        .transfer-form .table th {
            background: #f7f6f0;
            color: #102542;
            font-size: 12px;
            white-space: nowrap;
        }

        .transfer-form .table td {
            vertical-align: middle;
        }
    </style>

    <div class="transfer-form">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="mb-1 fw-bold">New Stock Transfer</h4>
                <p class="text-muted mb-0">Request products from one branch to another.</p>
            </div>

            <a href="{{ route('inventory.transfers.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Transfers
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($branches->isEmpty())
            <div class="alert alert-warning">
                No active source branch is available for your account.
            </div>
        @elseif($destinationBranches->isEmpty())
            <div class="alert alert-warning">
                No other active destination branch is available.
            </div>
        @elseif($variants->isEmpty())
            <div class="alert alert-warning">
                No active product variants are available. Create products and variants before requesting stock.
            </div>
        @else

            <form method="POST" action="{{ route('inventory.transfers.store') }}">
                @csrf

                <div class="form-card">
                    <h6 class="section-title">
                        <i class="fas fa-code-branch me-2"></i>Transfer Information
                    </h6>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label for="from_branch_id">Source Branch <span class="text-danger">*</span></label>

                            <select name="from_branch_id" id="from_branch_id"
                                    class="form-select @error('from_branch_id') is-invalid @enderror"
                                    required>
                                <option value="">Select Source Branch</option>

                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('from_branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }} ({{ $branch->branch_code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('from_branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="to_branch_id">Destination Branch <span class="text-danger">*</span></label>

                            <select name="to_branch_id" id="to_branch_id"
                                    class="form-select @error('to_branch_id') is-invalid @enderror"
                                    required>
                                <option value="">Select Destination Branch</option>

                                @foreach($destinationBranches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ old('to_branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }} ({{ $branch->branch_code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('to_branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="transfer_date">Transfer Date <span class="text-danger">*</span></label>

                            <input type="date" name="transfer_date" id="transfer_date"
                                   class="form-control @error('transfer_date') is-invalid @enderror"
                                   value="{{ old('transfer_date', date('Y-m-d')) }}"
                                   required>

                            @error('transfer_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="remarks">Transfer Remarks</label>
                            <textarea name="remarks" id="remarks" rows="3"
                                      class="form-control"
                                      placeholder="Enter transfer reason or additional notes">{{ old('remarks') }}</textarea>
                        </div>

                    </div>
                </div>

                <div class="form-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h6 class="section-title mb-0">
                            <i class="fas fa-boxes me-2"></i>Products to Transfer
                        </h6>

                        <button type="button" class="btn-outline-custom" id="addItem">
                            <i class="fas fa-plus me-1"></i> Add Product
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="itemsTable">
                            <thead>
                                <tr>
                                    <th style="min-width:280px;">Product Variant</th>
                                    <th style="min-width:140px;">Requested Quantity</th>
                                    <th style="min-width:200px;">Remarks</th>
                                    <th style="width:70px;">Action</th>
                                </tr>
                            </thead>

                            <tbody id="itemsBody">
                                @php
                                    $oldItems = old('items', [
                                        ['product_variant_id' => '', 'requested_quantity' => '', 'remarks' => '']
                                    ]);
                                @endphp

                                @foreach($oldItems as $index => $oldItem)
                                    <tr>
                                        <td>
                                            <select name="items[{{ $index }}][product_variant_id]"
                                                    class="form-select" required>
                                                <option value="">Select Product</option>

                                                @foreach($variants as $variant)
                                                    <option value="{{ $variant->id }}"
                                                        {{ ($oldItem['product_variant_id'] ?? '') == $variant->id ? 'selected' : '' }}>
                                                        {{ $variant->product->product_name ?? 'Product' }}
                                                        - {{ $variant->sku }}
                                                        - {{ $variant->size->size_name ?? '' }}
                                                        - {{ $variant->colour->colour_name ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td>
                                            <input type="number"
                                                   name="items[{{ $index }}][requested_quantity]"
                                                   class="form-control"
                                                   min="0.001" step="0.001"
                                                   value="{{ $oldItem['requested_quantity'] ?? '' }}"
                                                   placeholder="Quantity" required>
                                        </td>

                                        <td>
                                            <input type="text"
                                                   name="items[{{ $index }}][remarks]"
                                                   class="form-control"
                                                   value="{{ $oldItem['remarks'] ?? '' }}"
                                                   placeholder="Optional remarks">
                                        </td>

                                        <td class="text-center">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <small class="text-muted">
                        Requested quantities are saved as a draft. Stock is not reduced until dispatch.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">
                    <a href="{{ route('inventory.transfers.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-save me-1"></i> Save Transfer Request
                    </button>
                </div>

            </form>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const itemsBody = document.getElementById('itemsBody');
    const addButton = document.getElementById('addItem');

    if (!itemsBody || !addButton) {
        return;
    }

    let rowIndex = {{ count($oldItems ?? []) }};

    const productOptions = @json(
        $variants->map(function ($variant) {
            return [
                'id' => $variant->id,
                'label' => ($variant->product->product_name ?? 'Product')
                    . ' - ' . $variant->sku
                    . ' - ' . ($variant->size->size_name ?? '')
                    . ' - ' . ($variant->colour->colour_name ?? ''),
            ];
        })->values()
    );

    addButton.addEventListener('click', function () {
        const row = document.createElement('tr');

        const productCell = document.createElement('td');
        const productSelect = document.createElement('select');
        productSelect.className = 'form-select';
        productSelect.name = `items[${rowIndex}][product_variant_id]`;
        productSelect.required = true;

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Select Product';
        productSelect.appendChild(placeholder);

        productOptions.forEach(function (product) {
            const option = document.createElement('option');
            option.value = product.id;
            option.textContent = product.label;
            productSelect.appendChild(option);
        });

        productCell.appendChild(productSelect);

        const quantityCell = document.createElement('td');
        const quantityInput = document.createElement('input');
        quantityInput.type = 'number';
        quantityInput.name = `items[${rowIndex}][requested_quantity]`;
        quantityInput.className = 'form-control';
        quantityInput.min = '0.001';
        quantityInput.step = '0.001';
        quantityInput.placeholder = 'Quantity';
        quantityInput.required = true;
        quantityCell.appendChild(quantityInput);

        const remarksCell = document.createElement('td');
        const remarksInput = document.createElement('input');
        remarksInput.type = 'text';
        remarksInput.name = `items[${rowIndex}][remarks]`;
        remarksInput.className = 'form-control';
        remarksInput.placeholder = 'Optional remarks';
        remarksCell.appendChild(remarksInput);

        const actionCell = document.createElement('td');
        actionCell.className = 'text-center';

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn btn-sm btn-outline-danger remove-item';
        removeButton.innerHTML = '<i class="fas fa-trash"></i>';
        actionCell.appendChild(removeButton);

        row.appendChild(productCell);
        row.appendChild(quantityCell);
        row.appendChild(remarksCell);
        row.appendChild(actionCell);

        itemsBody.appendChild(row);
        rowIndex++;
    });

    itemsBody.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (!button) {
            return;
        }

        const rows = itemsBody.querySelectorAll('tr');

        if (rows.length > 1) {
            button.closest('tr').remove();
        } else {
            alert('At least one product row is required.');
        }
    });
});
</script>
@endsection