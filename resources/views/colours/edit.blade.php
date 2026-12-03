
@extends('layouts.admin')

@section('title', 'Edit Colour')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('colours.index') }}" class="text-decoration-none">
            <i class="fas fa-arrow-left me-1"></i> Back to Colour Management
        </a>
        <h3 class="fw-bold mt-2 mb-1">Edit Colour</h3>
        <p class="text-muted mb-0">Update your footwear colour information.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Colour Information</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('colours.update', $colour) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Colour Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="colour_name"
                               class="form-control @error('colour_name') is-invalid @enderror"
                               value="{{ old('colour_name', $colour->colour_name) }}" required>
                        @error('colour_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Colour Code <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="colour_code"
                               class="form-control @error('colour_code') is-invalid @enderror"
                               value="{{ old('colour_code', $colour->colour_code) }}" required>
                        @error('colour_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">HEX Colour</label>
                        <div class="input-group">
                            <input type="color" id="hex_picker"
                                   class="form-control form-control-color"
                                   value="{{ old('hex_code', $colour->hex_code ?: '#000000') }}"
                                   title="Choose colour">
                            <input type="text" name="hex_code" id="hex_code"
                                   class="form-control @error('hex_code') is-invalid @enderror"
                                   value="{{ old('hex_code', $colour->hex_code) }}"
                                   placeholder="#000000">
                            @error('hex_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">Choose a colour or enter its HEX code.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', $colour->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $colour->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('colours.index') }}" class="btn btn-light border">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Colour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const picker = document.getElementById('hex_picker');
    const input = document.getElementById('hex_code');

    picker.addEventListener('input', function () {
        input.value = picker.value.toUpperCase();
    });

    input.addEventListener('input', function () {
        if (/^#[0-9A-Fa-f]{6}$/.test(input.value)) {
            picker.value = input.value;
        }
    });
});
</script>
@endsection
