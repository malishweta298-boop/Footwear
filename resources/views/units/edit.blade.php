@extends('layouts.admin')

@section('title', 'Edit Unit')

@section('content')
<style>
    .unit-form-page {
        --navy: #102542;
        --sapphire: #1E3A5F;
        --brass: #C79C5A;
        color: var(--navy);
    }

    .unit-form-page .page-heading {
        background: linear-gradient(120deg, #102542, #1E3A5F);
        color: white;
        padding: 25px 28px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .unit-form-page .content-card {
        background: white;
        border: 1px solid #e9e4dc;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 3px 14px rgba(16,37,66,.04);
        max-width: 850px;
    }

    .unit-form-page .form-label {
        font-weight: 600;
        color: var(--sapphire);
    }

    .unit-form-page .form-control,
    .unit-form-page .form-select {
        border-radius: 8px;
        padding: 10px 12px;
    }

    .unit-form-page .btn-sapphire {
        background: var(--sapphire);
        color: white;
        border-color: var(--sapphire);
    }

    .unit-form-page .btn-sapphire:hover {
        background: var(--navy);
        color: white;
    }
</style>

<div class="container-fluid unit-form-page">

    <div class="page-heading">
        <div class="small mb-2">PRODUCT MANAGEMENT / UNITS / EDIT</div>
        <h3 class="fw-bold mb-1">
            <i class="fas fa-edit me-2"></i>Edit Unit
        </h3>
        <p class="mb-0 text-light">Update the selected measurement unit.</p>
    </div>

    <div class="content-card">

        <form action="{{ route('units.update', $unit) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Unit Name <span class="text-danger">*</span></label>
                    <input type="text"
                           name="unit_name"
                           class="form-control @error('unit_name') is-invalid @enderror"
                           value="{{ old('unit_name', $unit->unit_name) }}"
                           required>
                    @error('unit_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Unit Code <span class="text-danger">*</span></label>
                    <input type="text"
                           name="unit_code"
                           class="form-control @error('unit_code') is-invalid @enderror"
                           value="{{ old('unit_code', $unit->unit_code) }}"
                           required>
                    @error('unit_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Symbol <span class="text-danger">*</span></label>
                    <input type="text"
                           name="symbol"
                           class="form-control @error('symbol') is-invalid @enderror"
                           value="{{ old('symbol', $unit->symbol) }}"
                           required>
                    @error('symbol')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required>
                        <option value="1" {{ old('is_active', (string) (int) $unit->is_active) === '1' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ old('is_active', (string) (int) $unit->is_active) === '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('units.index') }}" class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-sapphire px-4">
                    <i class="fas fa-save me-1"></i> Update Unit
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
