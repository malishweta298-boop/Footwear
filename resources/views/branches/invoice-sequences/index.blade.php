
@extends('layouts.admin')

@section('title', 'Branch Invoice Series')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Branch Invoice Series</h3>
            <p class="text-muted mb-0">
                Manage invoice numbering for {{ $branch->branch_name }}
                ({{ $branch->branch_code }})
            </p>
        </div>

        <a href="{{ route('branches.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Branches
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Invoice Series --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-plus-circle me-2"></i>
                Add New Invoice Series
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('branches.invoice-sequences.store', $branch->id) }}"
                  method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Document Type *</label>
                        <select name="document_type" class="form-select" required>
                            <option value="">Select Document</option>

                            <option value="retail_sale" {{ old('document_type') == 'retail_sale' ? 'selected' : '' }}>
                                Retail Sale
                            </option>

                            <option value="wholesale_sale" {{ old('document_type') == 'wholesale_sale' ? 'selected' : '' }}>
                                Wholesale Sale
                            </option>

                            <option value="purchase" {{ old('document_type') == 'purchase' ? 'selected' : '' }}>
                                Purchase
                            </option>

                            <option value="sales_return" {{ old('document_type') == 'sales_return' ? 'selected' : '' }}>
                                Sales Return
                            </option>

                            <option value="purchase_return" {{ old('document_type') == 'purchase_return' ? 'selected' : '' }}>
                                Purchase Return
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Invoice Prefix *</label>
                        <input type="text"
                               name="prefix"
                               class="form-control"
                               value="{{ old('prefix') }}"
                               placeholder="MAIN-INV"
                               maxlength="50"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Financial Year *</label>
                        <input type="text"
                               name="financial_year"
                               class="form-control"
                               value="{{ old('financial_year', '2026-2027') }}"
                               placeholder="2026-2027"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Number Padding *</label>
                        <input type="number"
                               name="number_padding"
                               class="form-control"
                               value="{{ old('number_padding', 4) }}"
                               min="1"
                               max="10"
                               required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Invoice Series
                </button>
            </form>
        </div>
    </div>

    {{-- Existing Invoice Series --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-file-invoice me-2"></i>
                Existing Invoice Series
            </h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Document Type</th>
                        <th>Prefix</th>
                        <th>Financial Year</th>
                        <th>Last Number</th>
                        <th>Next Number Preview</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($invoiceSequences as $sequence)

                        <tr>
                            <td>{{ $invoiceSequences->firstItem() + $loop->index }}</td>

                            <td>
                                {{ ucwords(str_replace('_', ' ', $sequence->document_type)) }}
                            </td>

                            <td>{{ $sequence->prefix ?? '-' }}</td>

                            <td>{{ $sequence->financial_year }}</td>

                            <td>{{ $sequence->last_number }}</td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $sequence->prefix }}-{{ str_pad($sequence->last_number + 1, $sequence->number_padding, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                {{-- Edit --}}
                                <a href="{{ route('branches.invoice-sequences.edit', [$branch->id, $sequence->id]) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('branches.invoice-sequences.destroy', [$branch->id, $sequence->id]) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this invoice series?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No invoice series configured for this branch.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="mt-3">
                {{ $invoiceSequences->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
