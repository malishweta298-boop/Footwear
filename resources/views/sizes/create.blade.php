@extends('layouts.admin')

@section('title', 'Add Size')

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

    /* ---------- Plain page header (no hero) ---------- */
    .zap-ui .zap-page-head { margin-bottom:1.3rem; }
    .zap-ui .zap-back {
        display:inline-flex; align-items:center; gap:8px; padding:7px 16px; border-radius:999px;
        background:var(--sky-lt); color:var(--royal); font-size:12.5px; font-weight:700;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }
    .zap-ui .zap-back:hover { background:var(--royal); color:#fff; transform:translateX(-2px); }
    .zap-ui .zap-page-title { margin:16px 0 4px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:var(--muted); }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-ghost { background:var(--mist); color:var(--royal); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; max-width:850px;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:26px; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .required { color:var(--bad); }
    .zap-ui .form-control, .zap-ui .form-select {
        min-height:42px; padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .form-control.is-invalid, .zap-ui .form-select.is-invalid { border-color:var(--bad); background-color:var(--bad-soft); }
    .zap-ui .form-control.is-invalid:focus, .zap-ui .form-select.is-invalid:focus { border-color:var(--bad); box-shadow:0 0 0 .2rem rgba(192,82,79,.18); }
    .zap-ui .invalid-feedback { margin-top:6px; font-size:12px; font-weight:600; color:var(--bad); }
    .zap-ui .zap-divider { margin:26px 0 20px; border:0; border-top:1px solid var(--line); opacity:1; }

    @media (max-width:575.98px) {
        .zap-ui .card-body { padding:20px 18px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-back { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-back:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-size-form">

    {{-- Page header --}}
    <div class="zap-page-head">
        <a href="{{ route('sizes.index') }}" class="zap-back">
            <i class="fas fa-arrow-left"></i> Back to Size Management
        </a>

        <h2 class="zap-page-title">Add New Size</h2>
        <p class="zap-page-sub">Create a footwear size for your product variants.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-ruler"></i></span>
                Size Information
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('sizes.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">Size Name <span class="required">*</span></label>
                        <input type="text" name="size_name"
                               class="form-control @error('size_name') is-invalid @enderror"
                               value="{{ old('size_name') }}"
                               placeholder="Example: 7, 40, 25 CM" required>
                        @error('size_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Size Code <span class="required">*</span></label>
                        <input type="text" name="size_code"
                               class="form-control @error('size_code') is-invalid @enderror"
                               value="{{ old('size_code') }}"
                               placeholder="Example: UK7, EU40" required>
                        @error('size_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Size System <span class="required">*</span></label>
                        <input type="text" name="size_system"
                               class="form-control @error('size_system') is-invalid @enderror"
                               value="{{ old('size_system') }}"
                               placeholder="Example: UK, US, EU, CM" required>
                        @error('size_system')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" step="0.01" min="0"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', 0) }}"
                               placeholder="Example: 1">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status <span class="required">*</span></label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <hr class="zap-divider">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('sizes.index') }}" class="zap-btn is-ghost">Cancel</a>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Save Size
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection