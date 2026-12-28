@extends('super-admin.layouts.app')

@section('title', 'System Settings')
@section('page-heading', 'System Settings')
@section('page-description', 'Manage platform identity, support information and regional configuration.')

@push('styles')
<style>
    .system-settings {
        --ss-primary: #255267;
        --ss-dark: #1C4152;
        --ss-secondary: #2E6178;
        --ss-accent: #CFE6F4;
        --ss-soft: #EEF6FB;
        --ss-text: #16374F;
        --ss-muted: #5B7586;
        --ss-border: #DBE8F0;
        --ss-success: #247352;
        --ss-danger: #B5423F;

        color: var(--ss-text);
        font-family: 'DM Sans', sans-serif;
    }

    .system-settings * {
        box-sizing: border-box;
    }

    .system-settings .settings-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 22px;
        border-radius: 17px;
        background: linear-gradient(120deg, #1C4152 0%, #255267 55%, #2E6178 100%);
        color: #fff;
        box-shadow: 0 8px 24px rgba(28, 65, 82, .12);
    }

    .settings-hero::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        right: -65px;
        top: -115px;
        border-radius: 50%;
        border: 35px solid rgba(255,255,255,.06);
        pointer-events: none;
    }

    .settings-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .settings-hero-icon {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.17);
        font-size: 21px;
    }

    .settings-hero h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 5px;
        color: #fff;
    }

    .settings-hero p {
        color: #DCEAF2;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    .settings-section {
        background: #fff;
        border: 1px solid var(--ss-border);
        border-radius: 15px;
        margin-bottom: 19px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(28,65,82,.035);
    }

    .settings-section-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 19px 23px;
        border-bottom: 1px solid var(--ss-border);
        background: #fff;
    }

    .settings-section-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--ss-soft);
        color: var(--ss-primary);
        font-size: 16px;
    }

    .settings-section-heading {
        flex: 1;
        min-width: 0;
    }

    .settings-section-heading h5 {
        color: var(--ss-text);
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .settings-section-heading p {
        color: var(--ss-muted);
        font-size: 12px;
        margin: 4px 0 0;
    }

    .settings-section-body {
        padding: 24px;
    }

    .settings-field {
        margin-bottom: 20px;
    }

    .settings-field:last-child {
        margin-bottom: 0;
    }

    .settings-label {
        display: block;
        color: var(--ss-text);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .settings-label .required {
        color: var(--ss-danger);
        margin-left: 2px;
    }

    .system-settings .form-control,
    .system-settings .form-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        color: var(--ss-text);
        background-color: #fff;
        border: 1px solid var(--ss-border);
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        box-shadow: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .system-settings .form-control:hover,
    .system-settings .form-select:hover {
        border-color: #B8CFDD;
    }

    .system-settings .form-control:focus,
    .system-settings .form-select:focus {
        border-color: var(--ss-secondary);
        box-shadow: 0 0 0 3px rgba(46,97,120,.11);
        outline: none;
    }

    .system-settings .form-control::placeholder {
        color: #9AABB7;
    }

    .settings-hint {
        color: var(--ss-muted);
        font-size: 11px;
        line-height: 1.6;
        margin-top: 7px;
    }

    .settings-error {
        color: var(--ss-danger);
        font-size: 11px;
        font-weight: 600;
        margin-top: 6px;
    }

    .settings-field .is-invalid {
        border-color: var(--ss-danger) !important;
    }

    /* Logo management */

    .branding-panel {
        display: grid;
        grid-template-columns: 145px minmax(0, 1fr);
        gap: 25px;
        align-items: center;
    }

    .logo-preview-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 9px;
    }

    .logo-preview {
        width: 126px;
        height: 126px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 50%;
        background: var(--ss-soft);
        border: 3px solid var(--ss-accent);
        box-shadow: 0 3px 10px rgba(37,82,103,.08);
    }

    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .logo-preview-placeholder {
        color: #8AA5B7;
        font-size: 31px;
    }

    .logo-preview-caption {
        color: var(--ss-muted);
        font-size: 10px;
        font-weight: 600;
        text-align: center;
    }

    .logo-upload-panel {
        min-width: 0;
    }

    .logo-upload-panel .form-control {
        padding: 7px 10px;
    }

    .logo-upload-panel input[type="file"]::file-selector-button {
        padding: 7px 12px;
        margin-right: 10px;
        background: var(--ss-soft);
        color: var(--ss-primary);
        border: 0;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .logo-guidelines {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .logo-guideline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid var(--ss-border);
        border-radius: 7px;
        background: #FAFCFD;
        color: var(--ss-muted);
        font-size: 10px;
        font-weight: 600;
    }

    .logo-guideline i {
        color: var(--ss-secondary);
    }

    .branding-info {
        display: flex;
        gap: 11px;
        padding: 13px 15px;
        margin-top: 21px;
        border: 1px solid var(--ss-border);
        border-radius: 10px;
        background: var(--ss-soft);
        color: var(--ss-primary);
        font-size: 12px;
        line-height: 1.65;
    }

    .branding-info > i {
        margin-top: 3px;
        color: var(--ss-secondary);
    }

    .branding-info strong {
        display: block;
        color: var(--ss-dark);
        margin-bottom: 2px;
    }

    /* Alerts */

    .settings-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .settings-alert-success {
        background: #EFF8F3;
        border: 1px solid #D2EBDD;
        color: var(--ss-success);
    }

    .settings-alert-danger {
        background: #FFF3F2;
        border: 1px solid #F1D6D4;
        color: var(--ss-danger);
    }

    .settings-alert ul {
        padding-left: 17px;
        margin: 7px 0 0;
    }

    .settings-alert li {
        margin-bottom: 3px;
    }

    .settings-alert .close {
        margin-left: auto;
        font-size: 19px;
        color: inherit;
        opacity: .7;
    }

    /* Footer */

    .settings-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 17px 21px;
        background: #F7FAFC;
        border: 1px solid var(--ss-border);
        border-radius: 13px;
        margin-bottom: 22px;
    }

    .settings-actions-note {
        color: var(--ss-muted);
        font-size: 11px;
    }

    .settings-actions-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-settings {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        transition: all .2s ease;
        cursor: pointer;
    }

    .btn-settings-reset {
        color: var(--ss-text);
        background: #fff;
        border: 1px solid var(--ss-border);
    }

    .btn-settings-reset:hover {
        color: var(--ss-primary);
        background: var(--ss-soft);
        border-color: #B8CFDD;
    }

    .btn-settings-save {
        color: #fff;
        background: var(--ss-primary);
        border: 1px solid var(--ss-primary);
        box-shadow: 0 3px 8px rgba(37,82,103,.12);
    }

    .btn-settings-save:hover {
        color: #fff;
        background: var(--ss-dark);
        border-color: var(--ss-dark);
        transform: translateY(-1px);
    }

    @media (max-width: 767px) {
        .settings-hero {
            padding: 22px;
        }

        .settings-section-body {
            padding: 19px;
        }

        .branding-panel {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .logo-preview-wrapper {
            align-items: flex-start;
        }

        .settings-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .settings-actions-buttons {
            width: 100%;
        }

        .btn-settings {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .settings-hero-content {
            align-items: flex-start;
        }

        .settings-hero-icon {
            width: 44px;
            height: 44px;
        }

        .settings-hero h3 {
            font-size: 19px;
        }

        .settings-section-header {
            padding: 16px;
        }

        .settings-section-body {
            padding: 16px;
        }

        .settings-actions-buttons {
            flex-direction: column-reverse;
        }

        .settings-actions-buttons .btn-settings {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

@php
    $platformLogo = $settings['platform_logo'] ?? null;
    $logoUrl = $platformLogo ? asset('storage/' . $platformLogo) : null;
@endphp

<div class="system-settings">

    {{-- PAGE HERO --}}
    <div class="settings-hero">
        <div class="settings-hero-content">
            <div class="settings-hero-icon">
                <i class="fas fa-cogs"></i>
            </div>

            <div>
                <h3>Platform Configuration</h3>
                <p>Control your platform identity, official support information and regional preferences.</p>
            </div>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="settings-alert settings-alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mt-1"></i>
            <div>{{ session('success') }}</div>

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="settings-alert settings-alert-danger" role="alert">
            <i class="fas fa-exclamation-circle mt-1"></i>
            <div>
                <strong>Please review the following information:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('super-admin.settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          id="systemSettingsForm">

        @csrf

        {{-- PLATFORM BRANDING --}}
        <div class="settings-section">

            <div class="settings-section-header">
                <div class="settings-section-icon">
                    <i class="fas fa-palette"></i>
                </div>

                <div class="settings-section-heading">
                    <h5>Platform Branding</h5>
                    <p>Configure the official platform name and visual identity.</p>
                </div>
            </div>

            <div class="settings-section-body">

                <div class="settings-field">
                    <label class="settings-label">
                        Platform Name <span class="required">*</span>
                    </label>

                    <input type="text"
                           name="platform_name"
                           class="form-control @error('platform_name') is-invalid @enderror"
                           value="{{ old('platform_name', $settings['platform_name'] ?? 'ZAPCODEX') }}"
                           placeholder="Enter your platform name"
                           maxlength="100"
                           required>

                    @error('platform_name')
                        <div class="settings-error">{{ $message }}</div>
                    @enderror

                    <div class="settings-hint">
                        This name identifies your platform across the Super Admin interface.
                    </div>
                </div>

                <div class="settings-field">

                    <label class="settings-label">Official Platform Logo</label>

                    <div class="branding-panel">

                        <div class="logo-preview-wrapper">

                            <div class="logo-preview">
                                <img id="logoPreview"
                                     src="{{ $logoUrl ?: '' }}"
                                     alt="Platform Logo"
                                     style="{{ $logoUrl ? '' : 'display:none;' }}">

                                <i id="logoPlaceholder"
                                   class="fas fa-image logo-preview-placeholder"
                                   style="{{ $logoUrl ? 'display:none;' : '' }}"></i>
                            </div>

                            <span class="logo-preview-caption">Logo Preview</span>
                        </div>

                        <div class="logo-upload-panel">

                            <input type="file"
                                   name="platform_logo"
                                   id="platformLogo"
                                   class="form-control @error('platform_logo') is-invalid @enderror"
                                   accept="image/png,image/jpeg,image/webp">

                            @error('platform_logo')
                                <div class="settings-error">{{ $message }}</div>
                            @enderror

                            <div class="settings-hint">
                                Select an image to update the platform logo. The preview will update before you save.
                            </div>

                            <div class="logo-guidelines">
                                <span class="logo-guideline">
                                    <i class="fas fa-file-image"></i> PNG / JPG / WEBP
                                </span>

                                <span class="logo-guideline">
                                    <i class="fas fa-expand"></i> Square image recommended
                                </span>

                                <span class="logo-guideline">
                                    <i class="fas fa-weight-hanging"></i> Maximum 2 MB
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="branding-info">
                        <i class="fas fa-info-circle"></i>

                        <div>
                            <strong>Unified Platform Branding</strong>
                            The platform logo is intended for the Super Admin sidebar, login branding and browser favicon. Uploading a single logo keeps the platform identity consistent.
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- SUPPORT CONTACT --}}
        <div class="settings-section">

            <div class="settings-section-header">
                <div class="settings-section-icon">
                    <i class="fas fa-headset"></i>
                </div>

                <div class="settings-section-heading">
                    <h5>Support Contact Information</h5>
                    <p>Maintain the official contact details for platform assistance.</p>
                </div>
            </div>

            <div class="settings-section-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="settings-field">

                            <label class="settings-label">Support Email</label>

                            <input type="email"
                                   name="support_email"
                                   class="form-control @error('support_email') is-invalid @enderror"
                                   value="{{ old('support_email', $settings['support_email'] ?? '') }}"
                                   placeholder="support@example.com">

                            @error('support_email')
                                <div class="settings-error">{{ $message }}</div>
                            @enderror

                            <div class="settings-hint">
                                Official email address for platform-related enquiries.
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">

                            <label class="settings-label">Support Phone</label>

                            <input type="text"
                                   name="support_phone"
                                   class="form-control @error('support_phone') is-invalid @enderror"
                                   value="{{ old('support_phone', $settings['support_phone'] ?? '') }}"
                                   placeholder="Enter support phone number">

                            @error('support_phone')
                                <div class="settings-error">{{ $message }}</div>
                            @enderror

                            <div class="settings-hint">
                                Official phone number for platform support.
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- REGIONAL CONFIGURATION --}}
        <div class="settings-section">

            <div class="settings-section-header">
                <div class="settings-section-icon">
                    <i class="fas fa-globe-asia"></i>
                </div>

                <div class="settings-section-heading">
                    <h5>Regional Preferences</h5>
                    <p>Set the default currency and date presentation format.</p>
                </div>
            </div>

            <div class="settings-section-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="settings-field">

                            <label class="settings-label">
                                Default Currency <span class="required">*</span>
                            </label>

                            <select name="default_currency"
                                    class="form-control @error('default_currency') is-invalid @enderror"
                                    required>

                                <option value="INR" {{ old('default_currency', $settings['default_currency'] ?? 'INR') == 'INR' ? 'selected' : '' }}>
                                    INR - Indian Rupee (₹)
                                </option>

                                <option value="USD" {{ old('default_currency', $settings['default_currency'] ?? '') == 'USD' ? 'selected' : '' }}>
                                    USD - US Dollar ($)
                                </option>

                                <option value="EUR" {{ old('default_currency', $settings['default_currency'] ?? '') == 'EUR' ? 'selected' : '' }}>
                                    EUR - Euro (€)
                                </option>

                                <option value="GBP" {{ old('default_currency', $settings['default_currency'] ?? '') == 'GBP' ? 'selected' : '' }}>
                                    GBP - British Pound (£)
                                </option>

                            </select>

                            @error('default_currency')
                                <div class="settings-error">{{ $message }}</div>
                            @enderror

                            <div class="settings-hint">
                                Used as the default currency preference across the platform.
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">

                            <label class="settings-label">
                                Default Date Format <span class="required">*</span>
                            </label>

                            <select name="date_format"
                                    class="form-control @error('date_format') is-invalid @enderror"
                                    required>

                                <option value="d-m-Y" {{ old('date_format', $settings['date_format'] ?? 'd-m-Y') == 'd-m-Y' ? 'selected' : '' }}>
                                    DD-MM-YYYY
                                </option>

                                <option value="Y-m-d" {{ old('date_format', $settings['date_format'] ?? '') == 'Y-m-d' ? 'selected' : '' }}>
                                    YYYY-MM-DD
                                </option>

                                <option value="d/m/Y" {{ old('date_format', $settings['date_format'] ?? '') == 'd/m/Y' ? 'selected' : '' }}>
                                    DD/MM/YYYY
                                </option>

                                <option value="m/d/Y" {{ old('date_format', $settings['date_format'] ?? '') == 'm/d/Y' ? 'selected' : '' }}>
                                    MM/DD/YYYY
                                </option>

                            </select>

                            @error('date_format')
                                <div class="settings-error">{{ $message }}</div>
                            @enderror

                            <div class="settings-hint">
                                Controls the default date display format where this setting is applied.
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="settings-actions">

            <div class="settings-actions-note">
                <i class="fas fa-shield-alt mr-1"></i>
                Review your configuration before saving changes.
            </div>

            <div class="settings-actions-buttons">

                <button type="reset" class="btn-settings btn-settings-reset">
                    <i class="fas fa-undo"></i>
                    Reset Changes
                </button>

                <button type="submit" class="btn-settings btn-settings-save">
                    <i class="fas fa-save"></i>
                    Save Settings
                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('platformLogo');
    const preview = document.getElementById('logoPreview');
    const placeholder = document.getElementById('logoPlaceholder');

    if (!input || !preview || !placeholder) {
        return;
    }

    input.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/png',
            'image/jpeg',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a valid PNG, JPG or WEBP image.');
            input.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('The selected image exceeds the maximum allowed size of 2 MB.');
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };

        reader.onerror = function () {
            alert('Unable to preview this image. Please select another file.');
            input.value = '';
        };

        reader.readAsDataURL(file);
    });

});
</script>
@endpush
