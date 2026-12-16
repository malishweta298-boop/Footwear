
@extends('super-admin.layouts.app')

@section('title', 'System Settings')
@section('page-heading', 'System Settings')
@section('page-description', 'Configure your ZAPCODEX platform preferences and branding.')

@push('styles')
<style>
    .system-settings {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --border: #E2EAF3;
        --muted: #718096;
        color: var(--navy);
    }

    .settings-hero {
        background: linear-gradient(120deg, #12294A, #24507F);
        color: #fff;
        border-radius: 16px;
        padding: 25px 28px;
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(18,41,74,.12);
    }

    .settings-hero h3 {
        font-weight: 700;
        margin: 0 0 7px;
        font-size: 22px;
    }

    .settings-hero p {
        color: #DCE8F4;
        margin: 0;
        font-size: 13px;
    }

    .settings-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(18,41,74,.035);
    }

    .settings-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .settings-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #EEF4FB;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .settings-card-header h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
    }

    .settings-card-header p {
        margin: 4px 0 0;
        font-size: 12px;
        color: var(--muted);
    }

    .settings-card-body {
        padding: 23px;
    }

    .system-settings .form-label {
        color: var(--navy);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .system-settings .form-control,
    .system-settings .form-select {
        border: 1px solid #DCE5F0;
        border-radius: 9px;
        min-height: 43px;
        font-size: 13px;
        color: #243B53;
        box-shadow: none;
    }

    .system-settings .form-control:focus,
    .system-settings .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.12);
    }

    .field-hint {
        color: #8A98A9;
        font-size: 11px;
        margin-top: 6px;
    }

    .logo-upload-area {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    .logo-preview {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        border: 3px solid #DCE8F4;
        background: #EEF4FB;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .logo-upload-content {
        flex: 1;
        min-width: 220px;
    }

    .upload-note {
        color: var(--muted);
        font-size: 12px;
        margin-top: 9px;
    }

    .favicon-note {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        background: #F1F6FC;
        border: 1px solid #DCE8F4;
        padding: 12px 14px;
        border-radius: 10px;
        margin-top: 17px;
        color: #365778;
        font-size: 12px;
    }

    .settings-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 18px 22px;
        background: #F8FAFD;
        border-top: 1px solid var(--border);
    }

    .btn-save-settings {
        background: var(--navy);
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 11px 22px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save-settings:hover {
        background: var(--blue);
        color: #fff;
    }

    .btn-reset-settings {
        background: #fff;
        color: var(--navy);
        border: 1px solid #DCE5F0;
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .text-danger-small {
        color: #DC3545;
        font-size: 11px;
        margin-top: 5px;
    }

    @media(max-width: 576px) {
        .settings-hero {
            padding: 20px;
        }

        .settings-card-body {
            padding: 17px;
        }

        .settings-footer {
            flex-direction: column-reverse;
        }

        .settings-footer button {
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

    <div class="settings-hero">
        <h3>Platform Configuration</h3>
        <p>Manage your platform identity, contact details and regional preferences.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super-admin.settings.update') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- PLATFORM BRANDING --}}
        <div class="settings-card">
            <div class="settings-card-header">
                <div class="settings-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <div>
                    <h5>Platform Branding</h5>
                    <p>Manage your platform name and official logo.</p>
                </div>
            </div>

            <div class="settings-card-body">

                <div class="form-group mb-4">
                    <label class="form-label">Platform Name *</label>
                    <input type="text"
                           name="platform_name"
                           class="form-control"
                           value="{{ old('platform_name', $settings['platform_name'] ?? 'ZAPCODEX') }}"
                           placeholder="Enter platform name"
                           required>
                    @error('platform_name')
                        <div class="text-danger-small">{{ $message }}</div>
                    @enderror
                </div>

                <label class="form-label">Platform Logo</label>

                <div class="logo-upload-area">
                    <div class="logo-preview">
                        <img id="logoPreview"
                             src="{{ $logoUrl ?: '' }}"
                             alt="Platform Logo"
                             style="{{ $logoUrl ? '' : 'display:none;' }}">

                        <i id="logoPlaceholder"
                           class="fas fa-image fa-2x text-muted"
                           style="{{ $logoUrl ? 'display:none;' : '' }}"></i>
                    </div>

                    <div class="logo-upload-content">
                        <input type="file"
                               name="platform_logo"
                               id="platformLogo"
                               class="form-control"
                               accept="image/png,image/jpeg,image/jpg,image/webp">

                        <div class="upload-note">
                            Upload your circular platform logo. Recommended: square image, PNG or JPG, maximum 2 MB.
                        </div>
                    </div>
                </div>

                <div class="favicon-note">
                    <i class="fas fa-info-circle mt-1"></i>
                    <div>
                        <strong>Shared Logo and Favicon</strong><br>
                        The same platform logo will be used for the Super Admin sidebar,
                        login branding and browser favicon. You only need to upload it once.
                    </div>
                </div>

            </div>
        </div>

        {{-- CONTACT INFORMATION --}}
        <div class="settings-card">
            <div class="settings-card-header">
                <div class="settings-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <div>
                    <h5>Contact Information</h5>
                    <p>Set the official platform support contact details.</p>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label class="form-label">Support Email</label>
                        <input type="email"
                               name="support_email"
                               class="form-control"
                               value="{{ old('support_email', $settings['support_email'] ?? '') }}"
                               placeholder="support@example.com">
                        @error('support_email')
                            <div class="text-danger-small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="form-label">Support Phone</label>
                        <input type="text"
                               name="support_phone"
                               class="form-control"
                               value="{{ old('support_phone', $settings['support_phone'] ?? '') }}"
                               placeholder="Enter support phone number">
                        @error('support_phone')
                            <div class="text-danger-small">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- REGIONAL PREFERENCES --}}
        <div class="settings-card">
            <div class="settings-card-header">
                <div class="settings-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <div>
                    <h5>Regional Preferences</h5>
                    <p>Configure default currency and date display format.</p>
                </div>
            </div>

            <div class="settings-card-body">
                <div class="row">

                    <div class="col-md-6 form-group">
                        <label class="form-label">Default Currency *</label>
                        <select name="default_currency" class="form-control" required>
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
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="form-label">Default Date Format *</label>
                        <select name="date_format" class="form-control" required>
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
                    </div>

                </div>
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="settings-card">
            <div class="settings-footer">
                <button type="reset" class="btn-reset-settings">
                    <i class="fas fa-undo mr-1"></i> Reset Changes
                </button>

                <button type="submit" class="btn-save-settings">
                    <i class="fas fa-save mr-1"></i> Save Settings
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

    if (input) {
        input.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Please select an image smaller than 2 MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };

            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
