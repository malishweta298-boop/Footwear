@extends('super-admin.layouts.app')

@section('title', 'Edit Subscription Plan')
@section('page-heading', 'Plan Configuration')
@section('page-description', 'Manage existing subscription packages, commercial pricing and company usage limits.')

@section('content')

<style>
    .plan-editor {
        --primary: #255267;
        --dark: #1C4152;
        --secondary: #2E6178;
        --accent: #CFE6F4;
        --soft: #EEF6FB;
        --text: #16374F;
        --muted: #5B7586;
        --border: #DBE8F0;
        --success: #247352;
        --danger: #B5423F;

        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .plan-editor * {
        box-sizing: border-box;
    }

    /* HERO */
    .pe-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        margin-bottom: 21px;
        border: 1px solid #D2E5F0;
        border-radius: 15px;
        background: linear-gradient(115deg, #255267 0%, #1C4152 65%, #2E6178 100%);
        color: #fff;
    }

    .pe-hero:after {
        content: '';
        position: absolute;
        top: -110px;
        right: -55px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
    }

    .pe-hero-content {
        position: relative;
        z-index: 1;
    }

    .pe-eyebrow {
        margin-bottom: 9px;
        color: #CFE6F4;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .pe-hero h3 {
        margin: 0 0 7px;
        color: #fff;
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        font-weight: 800;
    }

    .pe-hero p {
        margin: 0;
        color: #E0EDF5;
        font-size: 12px;
        line-height: 1.7;
    }

    .pe-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 17px;
    }

    .pe-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 7px;
        background: rgba(255,255,255,.09);
        color: #EAF4FA;
        font-size: 10px;
        font-weight: 650;
    }

    /* LAYOUT */
    .pe-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 305px;
        gap: 20px;
        align-items: start;
    }

    .pe-main,
    .pe-sidebar {
        display: flex;
        flex-direction: column;
        gap: 17px;
        min-width: 0;
    }

    .pe-card,
    .pe-side-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(28,65,82,.025);
    }

    /* SECTION HEADER */
    .pe-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 21px;
        border-bottom: 1px solid var(--border);
        background: #F8FBFD;
    }

    .pe-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .pe-icon {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 9px;
        background: var(--soft);
        color: var(--primary);
        font-size: 15px;
    }

    .pe-card-header h5 {
        margin: 0 0 4px;
        color: var(--dark);
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 800;
    }

    .pe-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .pe-step {
        color: #7893A4;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .pe-card-body {
        padding: 22px;
    }

    /* FORM FIELDS */
    .pe-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .pe-field {
        min-width: 0;
        margin-bottom: 17px;
    }

    .pe-field:last-child {
        margin-bottom: 0;
    }

    .pe-field label {
        display: block;
        margin-bottom: 7px;
        color: var(--text);
        font-size: 11px;
        font-weight: 750;
    }

    .pe-required {
        color: var(--danger);
    }

    .pe-control {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #D4E2EB;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    .pe-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(46,97,120,.10);
    }

    .pe-control::placeholder {
        color: #9AAEBB;
    }

    textarea.pe-control {
        min-height: 95px;
        resize: vertical;
        line-height: 1.6;
    }

    .pe-help {
        margin-top: 6px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pe-error {
        margin-top: 5px;
        color: var(--danger);
        font-size: 10px;
        font-weight: 600;
    }

    .pe-code {
        text-transform: uppercase;
    }

    /* PRICING */
    .pe-price-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .pe-price-box {
        min-width: 0;
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #fff;
    }

    .pe-price-box.featured {
        border-color: #BBD7E7;
        background: #F4F9FC;
    }

    .pe-price-title {
        margin-bottom: 5px;
        color: var(--dark);
        font-size: 11px;
        font-weight: 800;
    }

    .pe-price-subtitle {
        margin-bottom: 13px;
        color: var(--muted);
        font-size: 9px;
    }

    .pe-currency {
        display: flex;
        align-items: stretch;
    }

    .pe-currency-symbol {
        display: grid;
        place-items: center;
        min-width: 38px;
        border: 1px solid #D4E2EB;
        border-right: 0;
        border-radius: 8px 0 0 8px;
        background: var(--soft);
        color: var(--primary);
        font-size: 12px;
        font-weight: 800;
    }

    .pe-currency .pe-control {
        min-width: 0;
        border-radius: 0 8px 8px 0;
    }

    .pe-price-note {
        padding: 12px 14px;
        margin-bottom: 19px;
        border: 1px solid #D6E7F1;
        border-radius: 9px;
        background: var(--soft);
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .pe-price-note i {
        color: var(--primary);
    }

    .pe-custom-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        margin-top: 18px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #F8FBFD;
        cursor: pointer;
    }

    .pe-custom-box input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--primary);
    }

    .pe-custom-box strong {
        display: block;
        margin-bottom: 4px;
        color: var(--dark);
        font-size: 11px;
    }

    .pe-custom-box small {
        display: block;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* CAPACITY */
    .pe-limit-box {
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #F8FBFD;
    }

    .pe-limit-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
    }

    .pe-limit-icon {
        display: grid;
        place-items: center;
        width: 33px;
        height: 33px;
        border-radius: 8px;
        background: var(--accent);
        color: var(--primary);
        font-size: 12px;
    }

    .pe-limit-heading strong {
        display: block;
        color: var(--dark);
        font-size: 11px;
    }

    .pe-limit-heading small {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 9px;
    }

    /* SIDEBAR */
    .pe-side-card {
        padding: 19px;
    }

    .pe-side-title {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 13px;
        margin-bottom: 15px;
        border-bottom: 1px solid var(--border);
    }

    .pe-side-title i {
        color: var(--primary);
        font-size: 14px;
    }

    .pe-side-title h6 {
        margin: 0;
        color: var(--dark);
        font-family: 'Outfit', sans-serif;
        font-size: 12px;
        font-weight: 800;
    }

    .pe-side-description {
        margin: 11px 0 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
    }

    .pe-status-option {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px;
        margin-bottom: 9px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #F8FBFD;
        cursor: pointer;
    }

    .pe-status-option:last-of-type {
        margin-bottom: 0;
    }

    .pe-status-option input {
        margin-top: 3px;
        accent-color: var(--primary);
    }

    .pe-status-option strong {
        display: block;
        color: var(--dark);
        font-size: 10px;
    }

    .pe-status-option small {
        display: block;
        margin-top: 4px;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.5;
    }

    /* RECORD OVERVIEW */
    .pe-info-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #EDF2F5;
        font-size: 10px;
    }

    .pe-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .pe-info-row span {
        color: var(--muted);
    }

    .pe-info-row strong {
        color: var(--dark);
        text-align: right;
    }

    /* CHANGE IMPACT */
    .pe-impact {
        padding: 13px;
        margin-bottom: 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: var(--soft);
    }

    .pe-impact:last-child {
        margin-bottom: 0;
    }

    .pe-impact strong {
        display: block;
        margin-bottom: 5px;
        color: var(--dark);
        font-size: 10px;
    }

    .pe-impact strong i {
        color: var(--primary);
    }

    .pe-impact p {
        margin: 0;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    /* FOOTER */
    .pe-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 19px;
        margin-top: 20px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #fff;
    }

    .pe-footer-note {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pe-footer-note i {
        color: var(--primary);
    }

    .pe-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .pe-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .pe-btn-cancel {
        border-color: var(--border);
        background: #fff;
        color: var(--primary) !important;
    }

    .pe-btn-cancel:hover {
        background: var(--soft);
    }

    .pe-btn-save {
        border-color: var(--primary);
        background: var(--primary);
        color: #fff !important;
    }

    .pe-btn-save:hover {
        border-color: var(--dark);
        background: var(--dark);
    }

    @media(max-width: 1050px) {
        .pe-layout {
            grid-template-columns: 1fr;
        }

        .pe-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .pe-hero {
            padding: 22px 19px;
        }

        .pe-grid,
        .pe-price-grid,
        .pe-sidebar {
            grid-template-columns: 1fr;
        }

        .pe-card-body {
            padding: 16px;
        }

        .pe-card-header {
            padding: 14px;
        }

        .pe-step {
            display: none;
        }

        .pe-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .pe-actions {
            width: 100%;
        }

        .pe-actions .pe-btn {
            flex: 1;
        }
    }
</style>

<div class="plan-editor">

    {{-- PAGE HEADER --}}
    <div class="pe-hero">
        <div class="pe-hero-content">

            <div class="pe-eyebrow">
                Subscription Management / Plan Management / Edit
            </div>

            <h3>Update Subscription Plan</h3>

            <p>
                Modify the commercial configuration, pricing structure and usage
                permissions for {{ $plan->plan_name }}.
            </p>

            <div class="pe-hero-meta">
                <span class="pe-meta-chip">
                    <i class="fas fa-hashtag"></i>
                    Plan ID: #{{ $plan->id }}
                </span>

                <span class="pe-meta-chip">
                    <i class="fas fa-layer-group"></i>
                    {{ $plan->plan_code }}
                </span>

                <span class="pe-meta-chip">
                    <i class="fas fa-calendar-alt"></i>
                    Created {{ $plan->created_at->format('d M Y') }}
                </span>
            </div>

        </div>
    </div>

    {{-- VALIDATION --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Please review the following fields.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('super-admin.subscriptions.plans.update', $plan) }}">

        @csrf
        @method('PUT')

        <div class="pe-layout">

            {{-- MAIN FORM --}}
            <div class="pe-main">

                {{-- SECTION 01: IDENTITY --}}
                <section class="pe-card">

                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon">
                                <i class="fas fa-fingerprint"></i>
                            </div>

                            <div>
                                <h5>Plan Identity & Overview</h5>
                                <p>Maintain the package name, unique identifier and description.</p>
                            </div>
                        </div>

                        <span class="pe-step">SECTION 01</span>
                    </div>

                    <div class="pe-card-body">

                        <div class="pe-grid">

                            <div class="pe-field">
                                <label>
                                    Plan Name <span class="pe-required">*</span>
                                </label>

                                <input type="text"
                                       name="plan_name"
                                       class="pe-control"
                                       maxlength="255"
                                       value="{{ old('plan_name', $plan->plan_name) }}"
                                       required>

                                @error('plan_name')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pe-field">
                                <label>
                                    Unique Plan Code <span class="pe-required">*</span>
                                </label>

                                <input type="text"
                                       name="plan_code"
                                       class="pe-control pe-code"
                                       maxlength="255"
                                       value="{{ old('plan_code', $plan->plan_code) }}"
                                       required>

                                <div class="pe-help">
                                    This code must remain unique across all subscription plans.
                                </div>

                                @error('plan_code')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="pe-field">
                            <label>Plan Description</label>

                            <textarea name="description"
                                      class="pe-control"
                                      maxlength="2000"
                                      placeholder="Describe the purpose and benefits of this package...">{{ old('description', $plan->description) }}</textarea>

                            <div class="pe-help">
                                Update the internal description of this subscription package.
                            </div>

                            @error('description')
                                <div class="pe-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- SECTION 02: PRICING --}}
                <section class="pe-card">

                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>

                            <div>
                                <h5>Commercial & Pricing Structure</h5>
                                <p>Update the amount charged for each billing period.</p>
                            </div>
                        </div>

                        <span class="pe-step">SECTION 02</span>
                    </div>

                    <div class="pe-card-body">

                        <div class="pe-price-note">
                            <i class="fas fa-info-circle mr-1"></i>
                            Enter the complete amount for each billing cycle.
                            Changes to plan pricing do not automatically change the recorded amount
                            of existing company subscriptions.
                        </div>

                        <div class="pe-price-grid">

                            {{-- MONTHLY --}}
                            <div class="pe-price-box">
                                <div class="pe-price-title">Monthly Billing</div>
                                <div class="pe-price-subtitle">One-month subscription</div>

                                <div class="pe-currency">
                                    <span class="pe-currency-symbol">₹</span>

                                    <input type="number"
                                           name="monthly_price"
                                           class="pe-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           value="{{ old('monthly_price', $plan->monthly_price) }}"
                                           required>
                                </div>

                                @error('monthly_price')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- QUARTERLY --}}
                            <div class="pe-price-box featured">
                                <div class="pe-price-title">Quarterly Billing</div>
                                <div class="pe-price-subtitle">Three-month subscription</div>

                                <div class="pe-currency">
                                    <span class="pe-currency-symbol">₹</span>

                                    <input type="number"
                                           name="quarterly_price"
                                           class="pe-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           value="{{ old('quarterly_price', $plan->quarterly_price) }}"
                                           required>
                                </div>

                                @error('quarterly_price')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ANNUAL --}}
                            <div class="pe-price-box">
                                <div class="pe-price-title">Annual Billing</div>
                                <div class="pe-price-subtitle">Twelve-month subscription</div>

                                <div class="pe-currency">
                                    <span class="pe-currency-symbol">₹</span>

                                    <input type="number"
                                           name="yearly_price"
                                           class="pe-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           value="{{ old('yearly_price', $plan->yearly_price) }}"
                                           required>
                                </div>

                                @error('yearly_price')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <label class="pe-custom-box">

                            <input type="checkbox"
                                   name="is_custom_pricing"
                                   value="1"
                                   @checked(old('is_custom_pricing', $plan->is_custom_pricing))>

                            <span>
                                <strong>Enable Custom Pricing</strong>

                                <small>
                                    Mark this package for individually negotiated pricing.
                                    Standard billing prices remain available as reference values.
                                </small>
                            </span>

                        </label>

                        @error('is_custom_pricing')
                            <div class="pe-error">{{ $message }}</div>
                        @enderror

                    </div>
                </section>

                {{-- SECTION 03: CAPACITY --}}
                <section class="pe-card">

                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon">
                                <i class="fas fa-building"></i>
                            </div>

                            <div>
                                <h5>Company Capacity & Usage Limits</h5>
                                <p>Control the maximum resources available under this package.</p>
                            </div>
                        </div>

                        <span class="pe-step">SECTION 03</span>
                    </div>

                    <div class="pe-card-body">

                        <div class="pe-grid">

                            <div class="pe-limit-box">
                                <div class="pe-limit-heading">
                                    <div class="pe-limit-icon">
                                        <i class="fas fa-users"></i>
                                    </div>

                                    <div>
                                        <strong>Account Capacity</strong>
                                        <small>Maximum registered users</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_users"
                                       class="pe-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_users', $plan->max_users) }}"
                                       required>

                                @error('max_users')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pe-limit-box">
                                <div class="pe-limit-heading">
                                    <div class="pe-limit-icon">
                                        <i class="fas fa-store"></i>
                                    </div>

                                    <div>
                                        <strong>Branch Capacity</strong>
                                        <small>Maximum company branches</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_branches"
                                       class="pe-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_branches', $plan->max_branches) }}"
                                       required>

                                @error('max_branches')
                                    <div class="pe-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="pe-help mt-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Review current company usage before reducing these limits.
                        </div>

                    </div>
                </section>

            </div>

            {{-- ADMINISTRATIVE SIDEBAR --}}
            <aside class="pe-sidebar">

                {{-- STATUS --}}
                <section class="pe-side-card">

                    <div class="pe-side-title">
                        <i class="fas fa-toggle-on"></i>
                        <h6>Publishing & Availability</h6>
                    </div>

                    <label class="pe-status-option">
                        <input type="radio"
                               name="status"
                               value="active"
                               @checked(old('status', $plan->status) === 'active')>

                        <span>
                            <strong>Active Plan</strong>
                            <small>Available for new company subscriptions.</small>
                        </span>
                    </label>

                    <label class="pe-status-option">
                        <input type="radio"
                               name="status"
                               value="inactive"
                               @checked(old('status', $plan->status) === 'inactive')>

                        <span>
                            <strong>Inactive Plan</strong>
                            <small>Unavailable for new subscription assignments.</small>
                        </span>
                    </label>

                    @error('status')
                        <div class="pe-error">{{ $message }}</div>
                    @enderror

                    <p class="pe-side-description">
                        Deactivating a plan does not automatically cancel existing subscriptions.
                    </p>

                </section>

                {{-- PLAN RECORD --}}
                <section class="pe-side-card">

                    <div class="pe-side-title">
                        <i class="fas fa-chart-pie"></i>
                        <h6>Plan Record Overview</h6>
                    </div>

                    <div class="pe-info-row">
                        <span>Plan ID</span>
                        <strong>#{{ $plan->id }}</strong>
                    </div>

                    <div class="pe-info-row">
                        <span>Assigned Modules</span>
                        <strong>{{ $plan->modules()->count() }}</strong>
                    </div>

                    <div class="pe-info-row">
                        <span>Company Subscriptions</span>
                        <strong>{{ $plan->subscriptions()->count() }}</strong>
                    </div>

                    <div class="pe-info-row">
                        <span>Created On</span>
                        <strong>{{ $plan->created_at->format('d M Y') }}</strong>
                    </div>

                    <div class="pe-info-row">
                        <span>Last Updated</span>
                        <strong>{{ $plan->updated_at->format('d M Y') }}</strong>
                    </div>

                </section>

                {{-- CHANGE IMPACT --}}
                <section class="pe-side-card">

                    <div class="pe-side-title">
                        <i class="fas fa-exclamation-circle"></i>
                        <h6>Change Impact</h6>
                    </div>

                    <div class="pe-impact">
                        <strong>
                            <i class="fas fa-tags mr-1"></i>
                            Pricing Changes
                        </strong>
                        <p>
                            Existing subscription amounts remain unchanged unless separately updated.
                        </p>
                    </div>

                    <div class="pe-impact">
                        <strong>
                            <i class="fas fa-users mr-1"></i>
                            Usage Limits
                        </strong>
                        <p>
                            Review company usage before reducing user or branch capacity.
                        </p>
                    </div>

                    <div class="pe-impact">
                        <strong>
                            <i class="fas fa-puzzle-piece mr-1"></i>
                            Module Access
                        </strong>
                        <p>
                            Manage included modules separately through Plan Features.
                        </p>
                    </div>

                </section>

            </aside>
        </div>

        {{-- FORM FOOTER --}}
        <div class="pe-footer">

            <div class="pe-footer-note">
                <i class="fas fa-shield-alt mr-1"></i>
                Changes will be saved to the central subscription management database.
            </div>

            <div class="pe-actions">

                <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                   class="pe-btn pe-btn-cancel">
                    <i class="fas fa-arrow-left"></i>
                    Cancel
                </a>

                <button type="submit" class="pe-btn pe-btn-save">
                    <i class="fas fa-save"></i>
                    Update Subscription Plan
                </button>

            </div>
        </div>

    </form>
</div>

@endsection
