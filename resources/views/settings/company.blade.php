
@extends('layouts.admin')

@section('title', 'Company Profile')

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

        /* HERO */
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

        /* CARDS */
        .zap-card {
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
            width:40px;
            height:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
            border-radius:13px;
            background:var(--sky-lt);
            color:var(--royal);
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

        /* FORM */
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

        .zap-control:focus {
            outline:none;
            border-color:var(--blue);
            background:#fff;
            box-shadow:0 0 0 3px rgba(63,115,173,.12);
        }

        textarea.zap-control {
            resize:vertical;
            min-height:95px;
        }

        .zap-hint {
            display:block;
            color:var(--muted);
            font-size:11px;
            margin-top:7px;
        }

        /* BRAND PREVIEW */
        .zap-brand-preview {
            display:flex;
            align-items:center;
            gap:17px;
            padding:20px;
            border:1px solid var(--line);
            border-radius:18px;
            background:linear-gradient(120deg,#F8FAFD,#EEF4FB);
            margin-bottom:22px;
        }

        /* CIRCULAR LOGO - EXACT 32 x 32 */
        .zap-logo-preview {
            width:32px;
            height:32px;
            min-width:32px;
            min-height:32px;
            flex:0 0 32px;

            display:flex;
            align-items:center;
            justify-content:center;

            border:1px solid var(--line);
            border-radius:50%;
            background:#fff;
            overflow:hidden;
        }

        .zap-logo-preview img {
            width:100%;
            height:100%;
            display:block;
            object-fit:cover;
            object-position:center;
            padding:0;
            border-radius:50%;
        }

        .zap-logo-placeholder {
            color:var(--sky);
            font-size:15px;
        }

        .zap-brand-name {
            color:var(--navy);
            font-family:'Outfit',sans-serif;
            font-size:20px;
            font-weight:800;
            overflow-wrap:anywhere;
        }

        .zap-brand-caption {
            color:var(--muted);
            font-size:11px;
            margin-top:4px;
        }

        .zap-file {
            padding:10px;
            background:#F8FAFD;
        }

        /* REMOVE LOGO */
        .zap-remove {
            padding:12px 14px;
            border:1px solid rgba(192,82,79,.2);
            background:#FFF5F4;
            border-radius:12px;
            color:#A33D3A;
            font-size:12px;
        }

        /* TAX POLICY */
        .zap-policy {
            padding:18px;
            background:var(--mist);
            border:1px solid var(--line);
            border-radius:15px;
        }

        .zap-policy-title {
            color:var(--navy);
            font-size:14px;
            font-weight:800;
        }

        .zap-policy-description {
            color:var(--muted);
            font-size:12px;
            margin:5px 0 15px;
        }

        /* BUTTONS */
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
            cursor:pointer;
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
            background:var(--mist);
            border-color:var(--line);
        }

        .zap-btn-light:hover {
            color:var(--navy);
            background:var(--sky-lt);
        }

        /* ALERTS */
        .zap-alert {
            padding:14px 18px;
            border-radius:14px;
            font-size:13px;
            margin-bottom:20px;
        }

        .zap-alert-success {
            background:#EFF9F3;
            border:1px solid #CDE9D9;
            color:#2E8B63;
        }

        .zap-alert-danger {
            background:#FFF5F4;
            border:1px solid rgba(192,82,79,.2);
            color:#A33D3A;
        }

        /* FOOTER */
        .zap-footer {
            display:flex;
            justify-content:flex-end;
            gap:10px;
            padding:18px 24px;
            background:#F8FAFD;
            border-top:1px solid var(--line);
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

            .zap-brand-preview {
                align-items:center;
            }

            .zap-footer {
                padding:15px;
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

    {{-- HERO --}}
    <div class="zap-hero">
        <div class="zap-hero-content d-flex align-items-center gap-3">
            <div class="zap-hero-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <div class="zap-breadcrumb">
                    Settings / Business Configuration
                </div>

                <h3>Company Profile</h3>

                <p>
                    Manage your ZAPCODEX company identity, contact details and billing preferences.
                </p>
            </div>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="zap-alert zap-alert-success">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="zap-alert zap-alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle me-2"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('settings.company.update') }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- COMPANY BRANDING --}}
        <div class="zap-card">

            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-image"></i>
                </div>

                <div>
                    <h5>Company Branding</h5>
                    <small>Your company name and visual identity</small>
                </div>
            </div>

            <div class="zap-card-body">

                {{-- BRAND PREVIEW --}}
                <div class="zap-brand-preview">

                    <div class="zap-logo-preview">

                        <img
                            id="companyLogoPreview"
                            src="{{ $company?->logo ? asset('storage/' . $company->logo) : '' }}"
                            alt="Company Logo"
                            style="{{ $company?->logo ? '' : 'display:none;' }}"
                        >

                        <i id="companyLogoPlaceholder"
                           class="fas fa-building zap-logo-placeholder"
                           style="{{ $company?->logo ? 'display:none;' : '' }}">
                        </i>

                    </div>

                    <div>
                        <div class="zap-brand-name" id="companyNamePreview">
                            {{ old('name', $company?->name ?? 'ZAPCODEX') }}
                        </div>

                        <div class="zap-brand-caption">
                            Company identity preview
                        </div>
                    </div>

                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-label">
                            Company Name <span class="zap-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="companyNameInput"
                               class="zap-control"
                               value="{{ old('name', $company?->name) }}"
                               placeholder="Enter company name"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">
                            Company Code <span class="zap-required">*</span>
                        </label>

                        <input type="text"
                               name="company_code"
                               class="zap-control"
                               value="{{ old('company_code', $company?->company_code) }}"
                               placeholder="Enter company code"
                               required>
                    </div>

                    <div class="col-12">

                        <label class="zap-label">
                            Company Logo
                        </label>

                        @if($company?->logo)

                            <div class="zap-remove mb-3">

                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Current company logo is uploaded.</span>
                                </div>

                                <div class="form-check mt-2 mb-0">

                                    <input type="checkbox"
                                           name="remove_logo"
                                           id="remove_logo"
                                           value="1"
                                           class="form-check-input">

                                    <label for="remove_logo" class="form-check-label">
                                        Remove current logo
                                    </label>

                                </div>

                            </div>

                        @endif

                        <input type="file"
                               name="logo"
                               id="logo"
                               class="zap-control zap-file"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <small class="zap-hint">
                            Upload JPG, JPEG, PNG or WebP. Maximum size: 2 MB.
                        </small>

                        @error('logo')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>
            </div>
        </div>

        {{-- CONTACT INFORMATION --}}
        <div class="zap-card">

            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-address-card"></i>
                </div>

                <div>
                    <h5>Contact Information</h5>
                    <small>Company communication and registration details</small>
                </div>
            </div>

            <div class="zap-card-body">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="zap-control"
                               value="{{ old('email', $company?->email) }}"
                               placeholder="company@example.com">
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">Phone Number</label>

                        <input type="text"
                               name="phone"
                               class="zap-control"
                               value="{{ old('phone', $company?->phone) }}"
                               placeholder="Enter phone number">
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">GST Number</label>

                        <input type="text"
                               name="gst_number"
                               class="zap-control text-uppercase"
                               value="{{ old('gst_number', $company?->gst_number) }}"
                               placeholder="Enter GST number">
                    </div>

                    <div class="col-md-6">
                        <label class="zap-label">PAN Number</label>

                        <input type="text"
                               name="pan_number"
                               class="zap-control text-uppercase"
                               value="{{ old('pan_number', $company?->pan_number) }}"
                               placeholder="Enter PAN number">
                    </div>

                </div>
            </div>
        </div>

        {{-- COMPANY ADDRESS --}}
        <div class="zap-card">

            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-location-dot"></i>
                </div>

                <div>
                    <h5>Company Address</h5>
                    <small>Registered business address and location</small>
                </div>
            </div>

            <div class="zap-card-body">

                <div class="row g-4">

                    <div class="col-12">
                        <label class="zap-label">Full Address</label>

                        <textarea name="address"
                                  class="zap-control"
                                  rows="3"
                                  placeholder="Enter company address">{{ old('address', $company?->address) }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">City</label>

                        <input type="text"
                               name="city"
                               class="zap-control"
                               value="{{ old('city', $company?->city) }}"
                               placeholder="City">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">State</label>

                        <input type="text"
                               name="state"
                               class="zap-control"
                               value="{{ old('state', $company?->state) }}"
                               placeholder="State">
                    </div>

                    <div class="col-md-4">
                        <label class="zap-label">Pincode</label>

                        <input type="text"
                               name="pincode"
                               class="zap-control"
                               value="{{ old('pincode', $company?->pincode) }}"
                               placeholder="Pincode">
                    </div>

                </div>
            </div>
        </div>

        {{-- POS TAX POLICY --}}
        <div class="zap-card">

            <div class="zap-card-header">
                <div class="zap-section-icon">
                    <i class="fas fa-receipt"></i>
                </div>

                <div>
                    <h5>POS Tax Pricing Policy</h5>
                    <small>Configure how GST is treated during retail billing</small>
                </div>
            </div>

            <div class="zap-card-body">

                <div class="zap-policy">

                    <div class="zap-policy-title">
                        <i class="fas fa-calculator me-2"></i>
                        Tax Calculation Preference
                    </div>

                    <p class="zap-policy-description">
                        Choose whether GST should be added to the product price or treated as already included.
                    </p>

                    <label class="zap-label" for="tax_pricing_policy">
                        Tax Pricing Policy <span class="zap-required">*</span>
                    </label>

                    <select name="tax_pricing_policy"
                            id="tax_pricing_policy"
                            class="zap-control"
                            required>

                        <option value="exclusive"
                            {{ old('tax_pricing_policy', $taxPricingPolicy) === 'exclusive' ? 'selected' : '' }}>
                            Tax Exclusive — Add GST to product price
                        </option>

                        <option value="inclusive"
                            {{ old('tax_pricing_policy', $taxPricingPolicy) === 'inclusive' ? 'selected' : '' }}>
                            Tax Inclusive — GST is already included in product price
                        </option>

                    </select>

                </div>
            </div>
        </div>

        {{-- SAVE ACTION --}}
        <div class="zap-card">

            <div class="zap-footer">

                <button type="submit" class="zap-btn zap-btn-primary">
                    <i class="fas fa-save"></i>
                    Save Company Profile
                </button>

            </div>
        </div>

    </form>
</div>

{{-- LIVE PREVIEW --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('companyNameInput');
    const namePreview = document.getElementById('companyNamePreview');

    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('companyLogoPreview');

    const logoPlaceholder = document.getElementById('companyLogoPlaceholder');
    const removeLogo = document.getElementById('remove_logo');

    // COMPANY NAME LIVE PREVIEW
    if (nameInput && namePreview) {

        nameInput.addEventListener('input', function () {
            namePreview.textContent = this.value.trim() || 'ZAPCODEX';
        });

    }

    // LOGO LIVE PREVIEW
    if (logoInput) {

        logoInput.addEventListener('change', function () {

            const file = this.files && this.files[0];

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {

                alert('Please upload a JPG, PNG or WebP image.');

                this.value = '';
                return;

            }

            if (file.size > 2 * 1024 * 1024) {

                alert('Logo size must not exceed 2 MB.');

                this.value = '';
                return;

            }

            const reader = new FileReader();

            reader.onload = function (event) {

                logoPreview.src = event.target.result;
                logoPreview.style.display = 'block';

                if (logoPlaceholder) {
                    logoPlaceholder.style.display = 'none';
                }

                if (removeLogo) {
                    removeLogo.checked = false;
                }

            };

            reader.readAsDataURL(file);

        });

    }

    // REMOVE CURRENT LOGO
    if (removeLogo) {

        removeLogo.addEventListener('change', function () {

            if (this.checked) {

                logoPreview.style.display = 'none';

                if (logoPlaceholder) {
                    logoPlaceholder.style.display = 'block';
                }

                if (logoInput) {
                    logoInput.value = '';
                }

            } else {

                if (logoPreview.src) {
                    logoPreview.style.display = 'block';

                    if (logoPlaceholder) {
                        logoPlaceholder.style.display = 'none';
                    }
                }

            }

        });

    }

});
</script>

@endsection
