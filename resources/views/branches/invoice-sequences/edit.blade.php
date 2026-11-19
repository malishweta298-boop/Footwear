
@extends('layouts.admin')

@section('title', 'Edit Invoice Series')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Edit Invoice Series</h3>
            <p class="text-muted mb-0">
                {{ $branch->branch_name }} ({{ $branch->branch_code }})
            </p>
        </div>

        <a href="{{ route('branches.invoice-sequences.index', $branch->id) }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Invoice Series Details</h5>
        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('branches.invoice-sequences.update', [$branch->id, $invoiceSequence->id]) }}">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Document Type</label>
                        <select name="document_type" class="form-control" required>
                            <option value="retail_sale" {{ old('document_type', $invoiceSequence->document_type) == 'retail_sale' ? 'selected' : '' }}>Retail Sale</option>
                            <option value="wholesale_sale" {{ old('document_type', $invoiceSequence->document_type) == 'wholesale_sale' ? 'selected' : '' }}>Wholesale Sale</option>
                            <option value="purchase" {{ old('document_type', $invoiceSequence->document_type) == 'purchase' ? 'selected' : '' }}>Purchase</option>
                            <option value="sales_return" {{ old('document_type', $invoiceSequence->document_type) == 'sales_return' ? 'selected' : '' }}>Sales Return</option>
                            <option value="purchase_return" {{ old('document_type', $invoiceSequence->document_type) == 'purchase_return' ? 'selected' : '' }}>Purchase Return</option>
                        </select>
                        @error('document_type')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prefix</label>
                        <input type="text"
                               name="prefix"
                               class="form-control"
                               value="{{ old('prefix', $invoiceSequence->prefix) }}"
                               required>
                        @error('prefix')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Financial Year</label>
                        <input type="text"
                               name="financial_year"
                               class="form-control"
                               value="{{ old('financial_year', $invoiceSequence->financial_year) }}"
                               required>
                        @error('financial_year')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Number Padding</label>
                        <input type="number"
                               name="number_padding"
                               class="form-control"
                               min="1"
                               max="10"
                               value="{{ old('number_padding', $invoiceSequence->number_padding) }}"
                               required>
                        @error('number_padding')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Used Number</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $invoiceSequence->last_number }}"
                               readonly>
                        <small class="text-muted">
                            This value is maintained automatically and cannot be edited here.
                        </small>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('branches.invoice-sequences.index', $branch->id) }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Invoice Series
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
