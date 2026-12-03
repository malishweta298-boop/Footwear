@extends('layouts.admin')

@section('title', 'Add Colour')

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
    .zap-ui .help-text { display:block; margin-top:6px; font-size:12px; color:var(--muted); }
    .zap-ui .zap-divider { margin:26px 0 20px; border:0; border-top:1px solid var(--line); opacity:1; }

    /* Colour picker + HEX input */
    .zap-ui .input-group { flex-wrap:nowrap; }
    .zap-ui .input-group > .form-control { border-radius:0; }
    .zap-ui .input-group > .form-control-color {
        flex:0 0 58px; width:58px; max-width:58px; padding:6px; cursor:pointer;
        border-radius:12px 0 0 12px; background-color:#fff;
    }
    .zap-ui .input-group > .form-control-color::-webkit-color-swatch-wrapper { padding:0; }
    .zap-ui .input-group > .form-control-color::-webkit-color-swatch { border:0; border-radius:8px; }
    .zap-ui .input-group > .form-control-color::-moz-color-swatch { border:0; border-radius:8px; }
    .zap-ui .input-group > .form-control:not(.form-control-color) { border-radius:0 12px 12px 0; margin-left:-1px; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; letter-spacing:.04em; }

    @media (max-width:575.98px) {
        .zap-ui .card-body { padding:20px 18px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-back { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-back:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-colour-form">

    {{-- Page header --}}
    <div class="zap-page-head">
        <a href="{{ route('colours.index') }}" class="zap-back">
            <i class="fas fa-arrow-left"></i> Back to Colour Management
        </a>

        <h2 class="zap-page-title">Add New Colour</h2>
        <p class="zap-page-sub">Create a colour for your footwear product variants.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-palette"></i></span>
                Colour Information
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('colours.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label">
                            Colour Name <span class="required">*</span>
                        </label>
                        <input type="text" name="colour_name"
                               class="form-control @error('colour_name') is-invalid @enderror"
                               value="{{ old('colour_name') }}"
                               placeholder="Example: Black, Navy Blue" required>
                        @error('colour_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Colour Code <span class="required">*</span>
                        </label>
                        <input type="text" name="colour_code"
                               class="form-control @error('colour_code') is-invalid @enderror"
                               value="{{ old('colour_code') }}"
                               placeholder="Example: BLK, NVY" required>
                        @error('colour_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">HEX Colour</label>
                        <div class="input-group">
                            <input type="color" id="hex_picker"
                                   class="form-control form-control-color"
                                   value="{{ old('hex_code', '#000000') }}"
                                   title="Choose colour">
                            <input type="text" name="hex_code" id="hex_code"
                                   class="form-control @error('hex_code') is-invalid @enderror"
                                   value="{{ old('hex_code') }}"
                                   placeholder="#000000">
                            @error('hex_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="help-text">Choose a colour or enter its HEX code.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Status <span class="required">*</span>
                        </label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <hr class="zap-divider">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('colours.index') }}" class="zap-btn is-ghost">Cancel</a>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Save Colour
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