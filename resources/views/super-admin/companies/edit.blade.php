
@extends('super-admin.layouts.app')

@section('title', 'Edit Company')
@section('page-heading', 'Edit Company')
@section('page-description', 'Manage company profile and database configuration.')

@push('styles')
<style>
    .company-edit {
        --navy:#12294A;
        --navy2:#17375C;
        --blue:#3F73AD;
        --royal:#24507F;
        --sky:#8DB2DA;
        --light:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#71839B;
        --line:#E3EBF4;
        --white:#fff;
        --green:#23845B;
        --red:#C0524F;

        color:var(--navy2);
        font-family:'DM Sans',sans-serif;
        padding-bottom:25px;
    }

    .company-edit * {
        box-sizing:border-box;
    }

    /* Breadcrumb */
    .company-edit .breadcrumb-line {
        display:flex;
        align-items:center;
        gap:9px;
        margin-bottom:18px;
        font-size:12px;
        color:var(--muted);
    }

    .company-edit .breadcrumb-line a {
        color:var(--blue);
        text-decoration:none;
        font-weight:600;
    }

    .company-edit .breadcrumb-line i {
        font-size:10px;
    }

    /* Main heading */
    .company-edit .page-hero {
        position:relative;
        overflow:hidden;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:20px;
        padding:26px 30px;
        margin-bottom:23px;
        border:1px solid rgba(141,178,218,.35);
        border-radius:22px;
        background:linear-gradient(115deg,#EEF4FB 0%,#DCE8F4 55%,#C5D9EE 100%);
    }

    .company-edit .page-hero::after {
        content:"";
        position:absolute;
        width:240px;
        height:240px;
        right:-65px;
        top:-125px;
        border:35px solid rgba(255,255,255,.22);
        border-radius:50%;
        pointer-events:none;
    }

    .company-edit .hero-left {
        display:flex;
        align-items:center;
        gap:17px;
        position:relative;
        z-index:1;
        min-width:0;
    }

    .company-edit .company-avatar {
        width:64px;
        height:64px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:19px;
        background:linear-gradient(145deg,#5F91C5,#24507F);
        color:white;
        font-family:'Outfit',sans-serif;
        font-size:25px;
        font-weight:700;
        box-shadow:0 10px 22px rgba(36,80,127,.2);
    }

    .company-edit .hero-label {
        margin:0 0 5px;
        color:var(--royal);
        font-size:10px;
        font-weight:800;
        letter-spacing:1.5px;
        text-transform:uppercase;
    }

    .company-edit .hero-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:25px;
        font-weight:750;
        letter-spacing:-.5px;
    }

    .company-edit .hero-description {
        margin:5px 0 0;
        color:#526C89;
        font-size:12.5px;
    }

    .company-edit .hero-right {
        position:relative;
        z-index:1;
        display:flex;
        align-items:center;
        gap:10px;
    }

    .company-edit .company-id {
        display:inline-flex;
        align-items:center;
        gap:7px;
        padding:9px 14px;
        border:1px solid rgba(63,115,173,.16);
        border-radius:30px;
        background:rgba(255,255,255,.65);
        color:var(--royal);
        font-size:11px;
        font-weight:700;
        white-space:nowrap;
    }

    /* Alerts */
    .company-edit .alert {
        border:0;
        border-radius:12px;
        padding:13px 17px;
        font-size:13px;
    }

    .company-edit .alert-danger {
        color:#A33D3A;
        background:#FCEDEC;
    }

    .company-edit .alert-success {
        color:#23744F;
        background:#E6F5ED;
    }

    /* Form layout */
    .company-edit .form-layout {
        display:grid;
        grid-template-columns:minmax(0,1fr) 285px;
        gap:21px;
        align-items:start;
    }

    .company-edit .main-column {
        min-width:0;
    }

    .company-edit .form-section {
        margin-bottom:20px;
        border:1px solid var(--line);
        border-radius:17px;
        background:#fff;
        box-shadow:0 5px 20px rgba(18,41,74,.035);
        overflow:hidden;
    }

    .company-edit .section-heading {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:15px;
        padding:18px 23px;
        border-bottom:1px solid var(--line);
        background:#fff;
    }

    .company-edit .section-heading-left {
        display:flex;
        align-items:center;
        gap:12px;
    }

    .company-edit .section-icon {
        width:38px;
        height:38px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:12px;
        background:var(--mist);
        color:var(--blue);
        font-size:14px;
    }

    .company-edit .section-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:15px;
        font-weight:700;
    }

    .company-edit .section-description {
        margin:3px 0 0;
        color:var(--muted);
        font-size:11px;
    }

    .company-edit .section-number {
        color:#A2B4C9;
        font-size:11px;
        font-weight:800;
        letter-spacing:1px;
    }

    .company-edit .section-content {
        padding:23px;
    }

    /* Fields */
    .company-edit .field-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:19px 20px;
    }

    .company-edit .field {
        min-width:0;
    }

    .company-edit .field.full {
        grid-column:1/-1;
    }

    .company-edit .field-label {
        display:flex;
        align-items:center;
        gap:4px;
        margin-bottom:7px;
        color:#314C6C;
        font-size:12px;
        font-weight:700;
    }

    .company-edit .required {
        color:var(--red);
    }

    .company-edit .form-control,
    .company-edit .form-select {
        width:100%;
        min-height:44px;
        border:1px solid #DCE6F0;
        border-radius:10px;
        padding:10px 13px;
        background:#F8FAFD;
        color:var(--navy2);
        font-family:'DM Sans',sans-serif;
        font-size:12.5px;
        box-shadow:none;
        transition:border-color .2s,background .2s,box-shadow .2s;
    }

    .company-edit .form-control:hover,
    .company-edit .form-select:hover {
        border-color:#B8CDE2;
    }

    .company-edit .form-control:focus,
    .company-edit .form-select:focus {
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 3px rgba(63,115,173,.11);
        outline:none;
    }

    .company-edit .form-control::placeholder {
        color:#A1AFC0;
    }

    .company-edit .field-help {
        display:block;
        margin-top:6px;
        color:#8494A8;
        font-size:10.5px;
        line-height:1.5;
    }

    .company-edit .field-error {
        display:block;
        margin-top:6px;
        color:var(--red);
        font-size:11px;
        font-weight:600;
    }

    .company-edit .form-control.is-invalid,
    .company-edit .form-select.is-invalid {
        border-color:#D87570;
        background-image:none;
    }

    /* Status selection */
    .company-edit .status-options {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:10px;
    }

    .company-edit .status-option {
        position:relative;
    }

    .company-edit .status-option input {
        position:absolute;
        opacity:0;
        pointer-events:none;
    }

    .company-edit .status-option label {
        display:flex;
        align-items:center;
        gap:9px;
        min-height:44px;
        padding:10px 13px;
        border:1px solid #DCE6F0;
        border-radius:10px;
        background:#F8FAFD;
        cursor:pointer;
        color:#52677F;
        font-size:12px;
        font-weight:700;
        transition:.2s ease;
    }

    .company-edit .status-dot {
        width:8px;
        height:8px;
        border-radius:50%;
        background:#A7B4C3;
    }

    .company-edit .status-option input:checked + label {
        border-color:#75B99A;
        background:#F0FAF4;
        color:#247B53;
        box-shadow:0 0 0 2px rgba(46,139,99,.07);
    }

    .company-edit .status-option input:checked + label .status-dot {
        background:#2E9B67;
        box-shadow:0 0 0 3px rgba(46,155,103,.13);
    }

    .company-edit .status-option input:focus-visible + label {
        outline:2px solid var(--blue);
        outline-offset:2px;
    }

    /* Password security notice */
    .company-edit .security-note {
        display:flex;
        align-items:flex-start;
        gap:11px;
        margin-top:18px;
        padding:14px 16px;
        border:1px solid #DCE8F4;
        border-radius:12px;
        background:#F4F8FD;
    }

    .company-edit .security-note i {
        margin-top:2px;
        color:var(--blue);
        font-size:15px;
    }

    .company-edit .security-note strong {
        display:block;
        margin-bottom:3px;
        color:var(--navy);
        font-size:11.5px;
    }

    .company-edit .security-note p {
        margin:0;
        color:var(--muted);
        font-size:11px;
        line-height:1.6;
    }

    /* Sidebar information */
    .company-edit .side-column {
        position:sticky;
        top:20px;
        min-width:0;
    }

    .company-edit .side-panel {
        margin-bottom:17px;
        border:1px solid var(--line);
        border-radius:16px;
        background:#fff;
        overflow:hidden;
    }

    .company-edit .side-panel-heading {
        padding:15px 17px;
        border-bottom:1px solid var(--line);
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:13px;
        font-weight:700;
    }

    .company-edit .side-panel-body {
        padding:17px;
    }

    .company-edit .info-company {
        display:flex;
        align-items:center;
        gap:11px;
        margin-bottom:17px;
    }

    .company-edit .info-avatar {
        width:43px;
        height:43px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:13px;
        background:linear-gradient(145deg,#8DB2DA,#3F73AD);
        color:#fff;
        font-family:'Outfit',sans-serif;
        font-size:17px;
        font-weight:700;
    }

    .company-edit .info-name {
        color:var(--navy);
        font-size:12.5px;
        font-weight:800;
    }

    .company-edit .info-code {
        margin-top:3px;
        color:var(--muted);
        font-size:10.5px;
    }

    .company-edit .info-row {
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:10px;
        padding:11px 0;
        border-top:1px solid #EDF1F6;
        font-size:11px;
    }

    .company-edit .info-label {
        color:var(--muted);
    }

    .company-edit .info-value {
        max-width:145px;
        color:var(--navy2);
        font-weight:700;
        text-align:right;
        overflow-wrap:anywhere;
    }

    .company-edit .side-note {
        padding:14px;
        border-radius:12px;
        background:#F4F8FD;
        color:#607994;
        font-size:11px;
        line-height:1.7;
    }

    .company-edit .side-note i {
        margin-right:5px;
        color:var(--blue);
    }

    /* Bottom action bar */
    .company-edit .form-action-bar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:15px;
        padding:17px 21px;
        border:1px solid var(--line);
        border-radius:15px;
        background:#fff;
        box-shadow:0 5px 20px rgba(18,41,74,.04);
    }

    .company-edit .action-hint {
        color:var(--muted);
        font-size:11px;
    }

    .company-edit .action-buttons {
        display:flex;
        align-items:center;
        gap:10px;
    }

    .company-edit .btn-action {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        min-height:42px;
        padding:10px 20px;
        border:0;
        border-radius:9px;
        font-family:'DM Sans',sans-serif;
        font-size:12px;
        font-weight:700;
        text-decoration:none;
        cursor:pointer;
        transition:.2s ease;
    }

    .company-edit .btn-cancel {
        border:1px solid #DCE6F0;
        background:#fff;
        color:#5F7592;
    }

    .company-edit .btn-cancel:hover {
        border-color:var(--blue);
        color:var(--blue);
        background:var(--mist);
    }

    .company-edit .btn-save {
        background:linear-gradient(135deg,#3F73AD,#24507F);
        color:#fff;
        box-shadow:0 5px 13px rgba(36,80,127,.16);
    }

    .company-edit .btn-save:hover {
        background:#17375C;
        color:#fff;
        transform:translateY(-1px);
    }

    .company-edit .btn-action:focus-visible {
        outline:2px solid var(--blue);
        outline-offset:3px;
    }

    @media(max-width:1100px) {
        .company-edit .form-layout {
            grid-template-columns:minmax(0,1fr) 245px;
        }
    }

    @media(max-width:850px) {
        .company-edit .form-layout {
            grid-template-columns:1fr;
        }

        .company-edit .side-column {
            position:static;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
        }

        .company-edit .side-panel {
            margin-bottom:0;
        }
    }

    @media(max-width:575px) {
        .company-edit .page-hero {
            padding:19px;
            align-items:flex-start;
        }

        .company-edit .hero-left {
            align-items:flex-start;
        }

        .company-edit .company-avatar {
            width:49px;
            height:49px;
            border-radius:14px;
        }

        .company-edit .hero-title {
            font-size:20px;
        }

        .company-edit .hero-right {
            width:100%;
        }

        .company-edit .section-heading {
            padding:15px;
        }

        .company-edit .section-content {
            padding:16px;
        }

        .company-edit .field-grid {
            grid-template-columns:1fr;
            gap:15px;
        }

        .company-edit .field.full {
            grid-column:auto;
        }

        .company-edit .side-column {
            grid-template-columns:1fr;
        }

        .company-edit .form-action-bar {
            align-items:stretch;
            flex-direction:column;
        }

        .company-edit .action-buttons {
            width:100%;
        }

        .company-edit .action-buttons .btn-action {
            flex:1;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid company-edit">

    {{-- Breadcrumb --}}
    <div class="breadcrumb-line">
        <a href="{{ route('super-admin.dashboard') }}">Dashboard</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('super-admin.companies.index') }}">Company Management</a>
        <i class="fas fa-chevron-right"></i>
        <span>Edit Company</span>
    </div>

    {{-- Page Header --}}
    <div class="page-hero">
        <div class="hero-left">
            <div class="company-avatar">
                {{ strtoupper(mb_substr($company->company_name, 0, 1)) }}
            </div>

            <div>
                <p class="hero-label">Company Management / Configuration</p>
                <h3 class="hero-title">Edit Company</h3>
                <p class="hero-description">
                    Update company profile and status. Tenant database settings are managed by the platform.
                </p>
            </div>
        </div>

        <div class="hero-right">
            <span class="company-id">
                <i class="fas fa-fingerprint"></i>
                Company ID: {{ $company->id }}
            </span>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-circle me-1"></i>
                Please review the following errors.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('super-admin.companies.update', $company->id) }}">
        @csrf
        @method('PUT')

        <div class="form-layout">

            {{-- Main Form --}}
            <div class="main-column">

                {{-- Company Profile --}}
                <section class="form-section">

                    <div class="section-heading">
                        <div class="section-heading-left">
                            <span class="section-icon">
                                <i class="fas fa-building"></i>
                            </span>

                            <div>
                                <h5 class="section-title">Company Profile</h5>
                                <p class="section-description">
                                    Basic registration and contact information
                                </p>
                            </div>
                        </div>

                        <span class="section-number">01</span>
                    </div>

                    <div class="section-content">
                        <div class="field-grid">

                            <div class="field">
                                <label class="field-label">
                                    Company Name <span class="required">*</span>
                                </label>

                                <input type="text"
                                    name="company_name"
                                    class="form-control @error('company_name') is-invalid @enderror"
                                    value="{{ old('company_name', $company->company_name) }}"
                                    placeholder="Enter company name"
                                    maxlength="255"
                                    required>

                                @error('company_name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label">
                                    Company Code <span class="required">*</span>
                                </label>

                                <input type="text"
                                    name="company_code"
                                    class="form-control @error('company_code') is-invalid @enderror"
                                    value="{{ old('company_code', $company->company_code) }}"
                                    placeholder="Enter unique company code"
                                    maxlength="50"
                                    required>

                                @error('company_code')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label">Contact Person</label>

                                <input type="text"
                                    name="contact_person"
                                    class="form-control @error('contact_person') is-invalid @enderror"
                                    value="{{ old('contact_person', $company->contact_person) }}"
                                    placeholder="Enter contact person"
                                    maxlength="255">

                                @error('contact_person')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label">Email Address</label>

                                <input type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $company->email) }}"
                                    placeholder="company@example.com"
                                    maxlength="255">

                                @error('email')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label">Phone Number</label>

                                <input type="text"
                                    name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $company->phone) }}"
                                    placeholder="Enter contact number"
                                    maxlength="20">

                                @error('phone')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="field-label">
                                    Company Status <span class="required">*</span>
                                </label>

                                <div class="status-options">

                                    <div class="status-option">
                                        <input type="radio"
                                            name="status"
                                            id="companyActive"
                                            value="active"
                                            {{ old('status', $company->status) === 'active' ? 'checked' : '' }}>

                                        <label for="companyActive">
                                            <span class="status-dot"></span>
                                            Active
                                        </label>
                                    </div>

                                    <div class="status-option">
                                        <input type="radio"
                                            name="status"
                                            id="companyInactive"
                                            value="inactive"
                                            {{ old('status', $company->status) === 'inactive' ? 'checked' : '' }}>

                                        <label for="companyInactive">
                                            <span class="status-dot"></span>
                                            Inactive
                                        </label>
                                    </div>

                                </div>

                                @error('status')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- Tenant Database Information --}}
                <section class="form-section">

                    <div class="section-heading">
                        <div class="section-heading-left">
                            <span class="section-icon">
                                <i class="fas fa-database"></i>
                            </span>

                            <div>
                                <h5 class="section-title">Tenant Database Information</h5>
                                <p class="section-description">
                                    Automatically provisioned database connection details
                                </p>
                            </div>
                        </div>

                        <span class="section-number">02</span>
                    </div>

                    <div class="section-content">
                        <div class="field-grid">

                            <div class="field">
                                <label class="field-label">Database Host</label>
                                <div class="form-control" style="height:auto; min-height:44px; display:flex; align-items:center; background:#f4f7fb; color:#334155;">
                                    {{ $company->database_host ?: '—' }}
                                </div>
                            </div>

                            <div class="field">
                                <label class="field-label">Database Port</label>
                                <div class="form-control" style="height:auto; min-height:44px; display:flex; align-items:center; background:#f4f7fb; color:#334155;">
                                    {{ $company->database_port ?: '—' }}
                                </div>
                            </div>

                            <div class="field">
                                <label class="field-label">Database Name</label>
                                <div class="form-control" style="height:auto; min-height:44px; display:flex; align-items:center; background:#f4f7fb; color:#334155;">
                                    {{ $company->database_name ?: '—' }}
                                </div>
                            </div>

                            <div class="field">
                                <label class="field-label">Database Username</label>
                                <div class="form-control" style="height:auto; min-height:44px; display:flex; align-items:center; background:#f4f7fb; color:#334155;">
                                    {{ $company->database_username ?: '—' }}
                                </div>
                            </div>

                            <div class="field full">
                                <div class="security-note">
                                    <i class="fas fa-shield-alt"></i>
                                    <div>
                                        <strong>Platform-managed Database Connection</strong>
                                        <p>
                                            Database settings are automatically provisioned and
                                            maintained by the platform. They cannot be changed
                                            from Company Profile editing. Database credentials
                                            are protected and are never displayed here.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
                {{-- Action Bar --}}
                <div class="form-action-bar">
                    <span class="action-hint">
                        <i class="fas fa-info-circle me-1"></i>
                        Review your changes before saving.
                    </span>

                    <div class="action-buttons">
                        <a href="{{ route('super-admin.companies.index') }}"
                           class="btn-action btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn-action btn-save">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                    </div>
                </div>

            </div>

            {{-- Right Information Panel --}}
            <aside class="side-column">

                <div class="side-panel">
                    <div class="side-panel-heading">
                        Company Overview
                    </div>

                    <div class="side-panel-body">

                        <div class="info-company">
                            <div class="info-avatar">
                                {{ strtoupper(mb_substr($company->company_name, 0, 1)) }}
                            </div>

                            <div>
                                <div class="info-name">
                                    {{ $company->company_name }}
                                </div>
                                <div class="info-code">
                                    {{ $company->company_code }}
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Company ID</span>
                            <span class="info-value">{{ $company->id }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Registered On</span>
                            <span class="info-value">
                                {{ $company->created_at?->format('d M Y') ?? '-' }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Current Status</span>
                            <span class="info-value">
                                {{ ucfirst($company->status) }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Database</span>
                            <span class="info-value">
                                {{ $company->database_name }}
                            </span>
                        </div>

                    </div>
                </div>

                <div class="side-panel">
                    <div class="side-panel-heading">
                        Important Information
                    </div>

                    <div class="side-panel-body">
                        <div class="side-note">
                            <p class="mb-2">
                                <i class="fas fa-info-circle"></i>
                                Company details are maintained centrally by Super Admin.
                            </p>

                            <p class="mb-2">
                                <i class="fas fa-database"></i>
                                Tenant database settings are provisioned and maintained by the platform.
                            </p>

                            <p class="mb-0">
                                <i class="fas fa-code-branch"></i>
                                Branch management remains under the respective Company Admin.
                            </p>
                        </div>
                    </div>
                </div>

            </aside>
        </div>
    </form>
</div>
@endsection

