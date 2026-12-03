
@extends('layouts.admin')

@section('title', 'Add Supplier')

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

    /* Hero banner */
    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center;
        justify-content:space-between; flex-wrap:wrap; gap:16px;
        padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px;
        width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px;
        width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid;
        place-items:center; border-radius:20px; background:#fff;
        color:var(--blue); font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700;
        letter-spacing:.18em; text-transform:uppercase; color:var(--royal);
    }
    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700;
        letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy); line-height:1.1;
    }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center;
        gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease,box-shadow .2s ease,background .2s ease,color .2s ease;
        white-space:nowrap;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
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
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }

    /* Section cards */
    .zap-ui .zap-form-card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .zap-form-header {
        display:flex; align-items:center; gap:10px;
        padding:18px 24px; background:#fff;
        border-bottom:1px solid var(--line);
        font-family:var(--f-head); font-size:1.08rem;
        font-weight:700; color:var(--navy);
    }
    .zap-ui .zap-title-ico {
        width:34px; height:34px; flex:none;
        display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt);
        color:var(--blue); font-size:.9rem;
    }
    .zap-ui .zap-form-body { padding:24px; }

    /* Forms */
    .zap-ui .form-label {
        display:block; color:var(--navy-2);
        font-size:13px; font-weight:700; margin-bottom:7px;
    }
    .zap-ui .required { color:var(--bad); }
    .zap-ui .form-control,
    .zap-ui .form-select {
        width:100%; padding:10px 14px;
        border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2);
        font-family:var(--f-body); font-size:14px;
    }
    .zap-ui textarea.form-control { min-height:95px; resize:vertical; }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }
    .zap-ui .form-control:disabled { opacity:.5; cursor:not-allowed; }
    .zap-ui .zap-help { color:var(--muted); font-size:12px; margin-top:5px; }

    /* Input group */
    .zap-ui .input-group-text {
        display:flex; align-items:center; padding:10px 15px;
        border:1px solid var(--line); border-radius:12px 0 0 12px;
        background:var(--sky-lt); color:var(--royal); font-weight:700;
    }
    .zap-ui .input-group .form-control {
        border-radius:0 12px 12px 0;
    }

    /* Switch */
    .zap-ui .form-check {
        display:flex; align-items:center; gap:10px; min-height:26px;
    }
    .zap-ui .form-check-input {
        width:19px; height:19px; margin:0;
        border:1.5px solid var(--sky); border-radius:6px;
        cursor:pointer; flex:none;
    }
    .zap-ui .form-check-input:checked {
        background-color:var(--blue); border-color:var(--blue);
    }
    .zap-ui .form-check-input:focus {
        border-color:var(--blue);
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }
    .zap-ui .form-check-label {
        color:var(--navy-2); font-size:13.5px; font-weight:700;
        cursor:pointer;
    }

    /* Alerts */
    .zap-ui .alert {
        border:0; border-radius:16px; padding:16px 20px;
    }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert-danger ul { padding-left:20px; }

    /* Form actions */
    .zap-ui .zap-form-actions {
        display:flex; justify-content:flex-end;
        flex-wrap:wrap; gap:10px; margin-bottom:1.5rem;
    }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-form-header { padding:16px 18px; }
        .zap-ui .zap-form-body { padding:18px; }
        .zap-ui .zap-form-actions { justify-content:stretch; }
        .zap-ui .zap-form-actions > * { flex:1; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-supplier-form">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-truck"></i>
            </div>
            <div>
                <p class="zap-crumb">Purchase Management</p>
                <h3 class="zap-page-title">Add Supplier</h3>
                <p class="zap-page-sub">Register a new supplier for your company.</p>
            </div>
        </div>

        <a href="{{ route('suppliers.index') }}" class="zap-btn is-ghost">
            <i class="fas fa-arrow-left"></i> Back to Suppliers
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <strong><i class="fas fa-exclamation-circle me-2"></i>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('suppliers.store') }}">
        @csrf

        {{-- Basic Information --}}
        <div class="zap-form-card">
            <div class="zap-form-header">
                <span class="zap-title-ico"><i class="fas fa-building"></i></span>
                Basic Information
            </div>

            <div class="zap-form-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Supplier Code</label>
                        <input type="text" name="supplier_code"
                               class="form-control"
                               value="{{ old('supplier_code') }}"
                               placeholder="Auto-generated if blank">
                        <div class="zap-help">Leave blank to generate automatically.</div>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Supplier Name <span class="required">*</span></label>
                        <input type="text" name="supplier_name"
                               class="form-control"
                               value="{{ old('supplier_name') }}"
                               placeholder="Enter supplier or company name" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Contact Person</label>
                        <input type="text" name="contact_person"
                               class="form-control"
                               value="{{ old('contact_person') }}"
                               placeholder="Contact person name">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="supplier@example.com">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone"
                               class="form-control"
                               value="{{ old('phone') }}"
                               placeholder="Primary phone number">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Alternate Phone</label>
                        <input type="text" name="alternate_phone"
                               class="form-control"
                               value="{{ old('alternate_phone') }}"
                               placeholder="Alternate phone number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Tax Information --}}
        <div class="zap-form-card">
            <div class="zap-form-header">
                <span class="zap-title-ico"><i class="fas fa-file-invoice"></i></span>
                Tax Information
            </div>

            <div class="zap-form-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">GSTIN</label>
                        <input type="text" name="gst_number"
                               class="form-control text-uppercase"
                               value="{{ old('gst_number') }}"
                               maxlength="30"
                               placeholder="Enter GST number">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number"
                               class="form-control text-uppercase"
                               value="{{ old('pan_number') }}"
                               maxlength="20"
                               placeholder="Enter PAN number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Address Details --}}
        <div class="zap-form-card">
            <div class="zap-form-header">
                <span class="zap-title-ico"><i class="fas fa-location-dot"></i></span>
                Address Details
            </div>

            <div class="zap-form-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" rows="3"
                                  class="form-control"
                                  placeholder="Street, building, area and landmark">{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="city"
                               class="form-control"
                               value="{{ old('city') }}" placeholder="City">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <input type="text" name="state"
                               class="form-control"
                               value="{{ old('state') }}" placeholder="State">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">PIN Code</label>
                        <input type="text" name="pincode"
                               class="form-control"
                               value="{{ old('pincode') }}"
                               maxlength="15" placeholder="PIN code">
                    </div>

                </div>
            </div>
        </div>

        {{-- Opening Balance --}}
        <div class="zap-form-card">
            <div class="zap-form-header">
                <span class="zap-title-ico"><i class="fas fa-wallet"></i></span>
                Opening Balance
            </div>

            <div class="zap-form-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Opening Balance Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="opening_balance"
                                   class="form-control"
                                   value="{{ old('opening_balance', '0.00') }}"
                                   min="0" step="0.01">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Balance Type <span class="required">*</span></label>
                        <select name="opening_balance_type"
                                class="form-select" required>
                            <option value="payable" @selected(old('opening_balance_type', 'payable') === 'payable')>
                                Payable — We owe the supplier
                            </option>
                            <option value="receivable" @selected(old('opening_balance_type') === 'receivable')>
                                Receivable — Supplier owes us
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="zap-help">
                            <i class="fas fa-info-circle me-1"></i>
                            Enter the existing balance at the time of adding this supplier.
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Additional Information --}}
        <div class="zap-form-card">
            <div class="zap-form-header">
                <span class="zap-title-ico"><i class="fas fa-circle-info"></i></span>
                Additional Information
            </div>

            <div class="zap-form-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="form-control"
                                  placeholder="Additional supplier information">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="is_active"
                                   @checked(old('is_active', '1') == '1')>
                            <label class="form-check-label" for="is_active">
                                Active Supplier
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="zap-form-actions">
            <a href="{{ route('suppliers.index') }}" class="zap-btn is-ghost">
                <i class="fas fa-times"></i> Cancel
            </a>

            <button type="submit" class="zap-btn is-primary">
                <i class="fas fa-save"></i> Save Supplier
            </button>
        </div>

    </form>
</div>
@endsection
