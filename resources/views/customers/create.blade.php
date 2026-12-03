
@extends('layouts.admin')

@section('title', 'Add Customer')

@section('content')
<div class="container-fluid py-4 zap-ui">

    <style>
        .zap-ui {
            --navy:#12294A;
            --navy-2:#17375C;
            --royal:#24507F;
            --blue:#3F73AD;
            --sky:#8DB2DA;
            --sky-md:#B9D0EA;
            --sky-lt:#DCE8F4;
            --mist:#EEF4FB;
            --muted:#5F7592;
            --line:rgba(141,178,218,.35);
            font-family:'DM Sans',sans-serif;
        }

        .zap-ui h3,
        .zap-ui h5 {
            font-family:'Outfit',sans-serif;
        }

        .zap-hero {
            position:relative;
            overflow:hidden;
            padding:27px 30px;
            border-radius:28px;
            background:linear-gradient(120deg,#DCE8F4,#A9C5E6);
            margin-bottom:25px;
        }

        .zap-hero::before,
        .zap-hero::after {
            content:"";
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,.24);
            pointer-events:none;
        }

        .zap-hero::before {
            width:190px;
            height:190px;
            right:8%;
            top:-105px;
        }

        .zap-hero::after {
            width:130px;
            height:130px;
            right:25%;
            bottom:-85px;
        }

        .zap-hero-content {
            position:relative;
            z-index:1;
        }

        .zap-breadcrumb {
            color:var(--royal);
            font-size:11px;
            font-weight:800;
            letter-spacing:1.5px;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .zap-hero h3 {
            color:var(--navy);
            font-size:27px;
            font-weight:800;
            margin:0 0 5px;
        }

        .zap-hero p {
            color:var(--muted);
            margin:0;
            font-size:13px;
        }

        .zap-hero-icon {
            width:54px;
            height:54px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:17px;
            background:rgba(255,255,255,.85);
            color:var(--royal);
            font-size:22px;
            box-shadow:0 5px 15px rgba(18,41,74,.08);
        }

        .zap-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:11px 21px;
            border-radius:50px;
            font-size:13px;
            font-weight:700;
            text-decoration:none;
            transition:.2s ease;
            border:1px solid transparent;
        }

        .zap-btn-primary {
            color:#fff;
            background:linear-gradient(135deg,#24507F,#3F73AD);
            box-shadow:0 5px 13px rgba(36,80,127,.18);
        }

        .zap-btn-primary:hover {
            color:#fff;
            transform:translateY(-1px);
            box-shadow:0 7px 17px rgba(36,80,127,.25);
        }

        .zap-btn-light {
            color:var(--royal);
            background:rgba(255,255,255,.75);
            border-color:rgba(255,255,255,.8);
        }

        .zap-btn-light:hover {
            color:var(--navy);
            background:#fff;
        }

        .zap-form-card {
            background:#fff;
            border:1px solid var(--line);
            border-radius:24px;
            overflow:hidden;
            margin-bottom:22px;
            box-shadow:0 5px 22px rgba(18,41,74,.045);
        }

        .zap-card-header {
            display:flex;
            align-items:center;
            gap:12px;
            padding:18px 23px;
            background:linear-gradient(100deg,#F5F8FD,#EEF4FB);
            border-bottom:1px solid var(--line);
        }

        .zap-section-icon {
            width:39px;
            height:39px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
            border-radius:13px;
            background:#DCE8F4;
            color:var(--royal);
            font-size:15px;
        }

        .zap-card-header h5 {
            color:var(--navy);
            font-size:16px;
            font-weight:800;
            margin:0;
        }

        .zap-card-header small {
            color:var(--muted);
            font-size:11px;
        }

        .zap-card-body {
            padding:24px;
        }

        .zap-label {
            display:block;
            color:var(--navy-2);
            font-size:12px;
            font-weight:800;
            margin-bottom:8px;
        }

        .zap-required {
            color:#C0524F;
        }

        .zap-control {
            width:100%;
            min-height:44px;
            padding:10px 13px;
            border:1px solid #DCE8F4;
            border-radius:12px;
            background:#F8FAFD;
            color:var(--navy);
            font-family:'DM Sans',sans-serif;
            font-size:13px;
            transition:.2s ease;
        }

        .zap-control::placeholder {
            color:#9AAAC0;
        }

        .zap-control:focus {
            outline:none;
            border-color:var(--blue);
            background:#fff;
            box-shadow:0 0 0 3px rgba(63,115,173,.12);
        }

        .zap-control:disabled {
            background:#EEF4FB;
        }

        textarea.zap-control {
            resize:vertical;
            min-height:95px;
        }

        .zap-hint {
            display:block;
            color:var(--muted);
            font-size:11px;
            margin-top:6px;
        }

        .zap-alert {
            border:1px solid rgba(192,82,79,.2);
            border-radius:15px;
            background:#FFF5F4;
            color:#A33D3A;
            padding:15px 19px;
            margin-bottom:22px;
            font-size:13px;
        }

        .zap-alert ul {
            margin-bottom:0;
            padding-left:20px;
        }

        .zap-switch {
            padding:16px 18px;
            background:var(--mist);
            border:1px solid var(--line);
            border-radius:14px;
        }

        .zap-switch .form-check-input {
            width:42px;
            height:22px;
            cursor:pointer;
        }

        .zap-switch .form-check-input:checked {
            background-color:var(--royal);
            border-color:var(--royal);
        }

        .zap-switch .form-check-label {
            color:var(--navy-2);
            font-size:13px;
            font-weight:800;
        }

        .zap-footer {
            display:flex;
            justify-content:flex-end;
            align-items:center;
            gap:10px;
            padding:18px 0 8px;
        }

        @media(max-width:767px) {
            .zap-hero {
                padding:22px;
            }

            .zap-hero h3 {
                font-size:23px;
            }

            .zap-card-body {
                padding:18px;
            }

            .zap-card-header {
                padding:16px 18px;
            }

            .zap-footer {
                flex-wrap:wrap;
            }

            .zap-footer .zap-btn {
                flex:1;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            .zap-ui * {
                transition:none !important;
            }
        }
    </style>

    {{-- Hero --}}
    <div class="zap-hero">
        <div class="zap-hero-content d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="zap-hero-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <div class="zap-breadcrumb">Customers / Create New</div>
                    <h3>Add Customer</h3>
                    <p>Register a new retail or wholesale customer.</p>
                </div>
            </div>

            <a href="{{ route('customers.index') }}" class="zap-btn zap-btn-light">
                <i class="fas fa-arrow-left"></i>
                Back to Customers
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="zap-alert">
            <strong><i class="fas fa-exclamation-circle me-2"></i>Please correct the following errors:</strong>
            <ul class="mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('customers.store') }}">
        @csrf

        {{-- Basic Information --}}
        <div class="zap-form-card">
            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h5>Basic Information</h5>
                    <small>Customer identity and contact details</small>
                </div>
            </div>

            <div class="zap-card-body">
                <div class="row g-4">

                    <div class="col-md-4">
                        <label class="zap-label">Customer Code</label>
                        <input type="text" name="customer_code"
                               class="zap-control"
                               value="{{ old('customer_code') }}"
                               placeholder="Leave blank for auto-generation">
                        <small class="zap-hint">Automatically generated if left blank.</small>
                    </div>

                    <div class="col-md-5">
                        <label class="zap-label">Customer Name <span class="zap-required">*</span></label>
                        <input type="text" name="customer_name"
                               class="zap-control"
                               value="{{ old('customer_name') }}"
                               placeholder="Enter customer name" required>
                    </div>

                    <div class="col-md-3">
                        <label class="zap-label">Customer Type <span class="zap-required">*</span></label>
                        <select name="customer_type" class="zap-control" required>
                            <option value="">Select Type</option>
                            <option value="retail" @selected(old('customer_type') == 'retail')>Retail</option>
                            <option value="wholesale" @selected(old('customer_type') == 'wholesale')>Wholesale</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">Email Address</label>
                        <input type="email" name="email"
                               class="zap-control"
                               value="{{ old('email') }}"
                               placeholder="customer@example.com">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">Phone Number</label>
                        <input type="text" name="phone"
                               class="zap-control"
                               value="{{ old('phone') }}"
                               placeholder="Primary phone number">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">Alternate Phone</label>
                        <input type="text" name="alternate_phone"
                               class="zap-control"
                               value="{{ old('alternate_phone') }}"
                               placeholder="Alternate phone number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Tax Information --}}
        <div class="zap-form-card">
            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h5>Tax Information</h5>
                    <small>GST and PAN registration details</small>
                </div>
            </div>

            <div class="zap-card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-label">GSTIN</label>
                        <input type="text" name="gst_number"
                               class="zap-control text-uppercase"
                               value="{{ old('gst_number') }}"
                               maxlength="30"
                               placeholder="Enter GST number">
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">PAN Number</label>
                        <input type="text" name="pan_number"
                               class="zap-control text-uppercase"
                               value="{{ old('pan_number') }}"
                               maxlength="20"
                               placeholder="Enter PAN number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Address Details --}}
        <div class="zap-form-card">
            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-location-dot"></i>
                </div>
                <div>
                    <h5>Address Details</h5>
                    <small>Billing, shipping and location information</small>
                </div>
            </div>

            <div class="zap-card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-label">Billing Address</label>
                        <textarea name="billing_address" rows="3"
                                  class="zap-control"
                                  placeholder="Enter billing address">{{ old('billing_address') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">Shipping Address</label>
                        <textarea name="shipping_address" rows="3"
                                  class="zap-control"
                                  placeholder="Enter shipping address">{{ old('shipping_address') }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">City</label>
                        <input type="text" name="city"
                               class="zap-control"
                               value="{{ old('city') }}"
                               placeholder="City">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">State</label>
                        <input type="text" name="state"
                               class="zap-control"
                               value="{{ old('state') }}"
                               placeholder="State">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">PIN Code</label>
                        <input type="text" name="pincode"
                               class="zap-control"
                               value="{{ old('pincode') }}"
                               maxlength="15"
                               placeholder="PIN code">
                    </div>

                </div>
            </div>
        </div>

        {{-- Account Details --}}
        <div class="zap-form-card">
            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h5>Account and Credit Details</h5>
                    <small>Financial limits and customer account settings</small>
                </div>
            </div>

            <div class="zap-card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-label">Credit Limit (₹)</label>
                        <input type="number" name="credit_limit"
                               class="zap-control"
                               value="{{ old('credit_limit', 0) }}"
                               min="0" step="0.01">
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">Opening Balance (₹)</label>
                        <input type="number" name="opening_balance"
                               class="zap-control"
                               value="{{ old('opening_balance', 0) }}"
                               min="0" step="0.01">
                    </div>

                    <div class="col-12">
                        <label class="zap-label">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="zap-control"
                                  placeholder="Additional customer information">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="zap-switch">
                            <div class="form-check form-switch mb-0">
                                <input type="checkbox" name="is_active" value="1"
                                       class="form-check-input" id="is_active"
                                       @checked(old('is_active', '1') == '1')>
                                <label class="form-check-label ms-2" for="is_active">
                                    Active Customer
                                </label>
                            </div>
                            <small class="zap-hint">Enable this option to keep the customer active in the system.</small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="zap-footer">
            <a href="{{ route('customers.index') }}" class="zap-btn zap-btn-light">
                <i class="fas fa-times"></i>
                Cancel
            </a>

            <button type="submit" class="zap-btn zap-btn-primary">
                <i class="fas fa-save"></i>
                Save Customer
            </button>
        </div>

    </form>
</div>
@endsection
