
@extends('layouts.admin')

@section('title', 'Edit Size')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('sizes.index') }}" class="text-decoration-none">
            <i class="fas fa-arrow-left me-1"></i> Back to Size Management
        </a>
        <h3 class="fw-bold mt-2 mb-1">Edit Size</h3>
        <p class="text-muted mb-0">Update footwear size information.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Size Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('sizes.update', $size) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Size Name <span class="text-danger">*</span></label>
                        <input type="text" name="size_name"
                               class="form-control @error('size_name') is-invalid @enderror"
                               value="{{ old('size_name', $size->size_name) }}" required>
                        @error('size_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Size Code <span class="text-danger">*</span></label>
                        <input type="text" name="size_code"
                               class="form-control @error('size_code') is-invalid @enderror"
                               value="{{ old('size_code', $size->size_code) }}" required>
                        @error('size_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Size System <span class="text-danger">*</span></label>
                        <input type="text" name="size_system"
                               class="form-control @error('size_system') is-invalid @enderror"
                               value="{{ old('size_system', $size->size_system) }}" required>
                        @error('size_system')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" step="0.01" min="0"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $size->sort_order) }}">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', $size->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $size->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('sizes.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Size
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
