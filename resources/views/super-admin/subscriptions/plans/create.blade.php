
@extends('super-admin.layouts.app')

@section('title', 'Create Subscription Plan')
@section('page-heading', 'Plan Configuration')
@section('page-description', 'Design, price and configure subscription packages for registered companies.')

@section('content')

<style>
    .plan-builder {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --light: #EEF4FB;
        --border: #E2EAF3;
        --muted: #73839A;
        color: var(--navy);
        font-family: 'DM Sans', sans-serif;
    }

    .pb-hero {
        background: linear-gradient(115deg, #12294A 0%, #17375C 65%, #24507F 100%);
        border-radius: 16px;
        padding: 27px 30px;
        color: #fff;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }

    .pb-hero:after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: -55px;
        top: -115px;
        box-shadow: 0 0 0 28px rgba(255,255,255,.035),
                    0 0 0 58px rgba(255,255,255,.025);
    }

    .pb-hero-content {
        position: relative;
        z-index: 1;
    }

    .pb-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #B9D0EA;
        margin-bottom: 9px;
    }

    .pb-hero h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .pb-hero p {
        font-size: 12px;
        color: #D5E4F5;
        margin: 0;
        max-width: 650px;
        line-height: 1.7;
    }

    .pb-hero-meta {
        display: flex;
        gap: 9px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    .pb-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid rgba(255,255,255,.2);
        background: rgba(255,255,255,.08);
        padding: 7px 11px;
        border-radius: 7px;
        color: #EAF2FB;
        font-size: 10px;
        font-weight: 600;
    }

    .pb-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 305px;
        gap: 20px;
        align-items: start;
    }

    .pb-main,
    .pb-sidebar {
        display: flex;
        flex-direction: column;
        gap: 17px;
        min-width: 0;
    }

    .pb-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(18,41,74,.025);
    }

    .pb-card-header {
        padding: 17px 21px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .pb-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pb-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #EEF4FB;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .pb-card-header h5 {
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 4px;
        color: var(--navy);
    }

    .pb-card-header p {
        font-size: 10px;
        color: var(--muted);
        margin: 0;
    }

    .pb-step {
        color: #8DA3BD;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .pb-card-body {
        padding: 22px;
    }

    .pb-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .pb-field {
        min-width: 0;
        margin-bottom: 17px;
    }

    .pb-field:last-child {
        margin-bottom: 0;
    }

    .pb-field label {
        display: block;
        color: #344D6B;
        font-size: 11px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .pb-required {
        color: #D34D5C;
    }

    .pb-control {
        width: 100%;
        min-height: 43px;
        border: 1px solid #DCE5EF;
        border-radius: 8px;
        padding: 10px 12px;
        background: #fff;
        color: var(--navy);
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .pb-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.12);
    }

    .pb-control::placeholder {
        color: #A1ADBD;
    }

    textarea.pb-control {
        min-height: 95px;
        resize: vertical;
    }

    .pb-help {
        font-size: 10px;
        color: var(--muted);
        line-height: 1.6;
        margin-top: 6px;
    }

    .pb-error {
        color: #D34D5C;
        font-size: 10px;
        margin-top: 5px;
        font-weight: 600;
    }

    .pb-code-input {
        text-transform: uppercase;
    }

    .pb-price-intro {
        padding: 12px 14px;
        border: 1px solid #DCE8F4;
        border-radius: 9px;
        background: #F5F8FC;
        color: #536B87;
        font-size: 10px;
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .pb-price-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .pb-price-box {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 15px;
        background: #fff;
        min-width: 0;
    }

    .pb-price-box.featured {
        border-color: #A9C5E3;
        background: #F7FAFE;
    }

    .pb-price-title {
        font-size: 11px;
        font-weight: 800;
        color: var(--navy);
        margin-bottom: 5px;
    }

    .pb-price-subtitle {
        color: var(--muted);
        font-size: 9px;
        margin-bottom: 13px;
    }

    .pb-price-box .pb-control {
        font-weight: 700;
    }

    .pb-currency {
        display: flex;
        align-items: stretch;
    }

    .pb-currency-symbol {
        min-width: 38px;
        display: grid;
        place-items: center;
        border: 1px solid #DCE5EF;
        border-right: 0;
        border-radius: 8px 0 0 8px;
        background: #F2F6FB;
        color: #526B89;
        font-size: 12px;
        font-weight: 800;
    }

    .pb-currency .pb-control {
        border-radius: 0 8px 8px 0;
    }

    .pb-custom-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 18px;
        padding: 15px;
        border: 1px solid var(--border);
        background: #FAFCFE;
        border-radius: 10px;
    }

    .pb-custom-box input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--blue);
    }

    .pb-custom-box strong {
        display: block;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .pb-custom-box small {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
        display: block;
    }

    .pb-limit-item {
        padding: 16px;
        border: 1px solid var(--border);
        background: #FBFCFE;
        border-radius: 10px;
    }

    .pb-limit-top {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
    }

    .pb-limit-icon {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #EAF1F9;
        color: var(--blue);
        font-size: 12px;
    }

    .pb-limit-top strong {
        display: block;
        font-size: 11px;
    }

    .pb-limit-top small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        margin-top: 3px;
    }

    .pb-side-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 19px;
        box-shadow: 0 3px 12px rgba(18,41,74,.025);
    }

    .pb-side-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 15px;
    }

    .pb-side-title i {
        color: var(--blue);
        font-size: 14px;
    }

    .pb-side-title h6 {
        font-size: 12px;
        font-weight: 800;
        margin: 0;
    }

    .pb-side-description {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
        margin: 10px 0 0;
    }

    .pb-status-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 11px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: #FAFCFE;
        margin-bottom: 9px;
        cursor: pointer;
    }

    .pb-status-option:last-child {
        margin-bottom: 0;
    }

    .pb-status-option input {
        accent-color: var(--blue);
    }

    .pb-status-option strong {
        display: block;
        font-size: 10px;
    }

    .pb-status-option small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        margin-top: 3px;
    }

    .pb-checklist {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pb-checklist li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 13px;
        color: #526B89;
        font-size: 10px;
        line-height: 1.6;
    }

    .pb-checklist li:last-child {
        margin-bottom: 0;
    }

    .pb-checklist i {
        color: #3B8B70;
        margin-top: 2px;
    }

    .pb-workflow {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .pb-workflow-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .pb-workflow-number {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        border-radius: 7px;
        background: #EEF4FB;
        color: var(--blue);
        display: grid;
        place-items: center;
        font-size: 10px;
        font-weight: 800;
    }

    .pb-workflow-item strong {
        font-size: 10px;
        display: block;
        margin-bottom: 3px;
    }

    .pb-workflow-item small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .pb-footer {
        margin-top: 20px;
        padding: 16px 19px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .pb-footer-note {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pb-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .pb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        border: 1px solid transparent;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .pb-btn-secondary {
        color: #526B89 !important;
        background: #fff;
        border-color: var(--border);
    }

    .pb-btn-secondary:hover {
        background: #F5F8FC;
    }

    .pb-btn-primary {
        color: #fff !important;
        background: var(--navy);
    }

    .pb-btn-primary:hover {
        background: var(--blue);
        color: #fff;
    }

    @media(max-width: 1050px) {
        .pb-layout {
            grid-template-columns: 1fr;
        }

        .pb-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .pb-hero {
            padding: 22px 19px;
        }

        .pb-grid,
        .pb-price-grid,
        .pb-sidebar {
            grid-template-columns: 1fr;
        }

        .pb-card-body {
            padding: 16px;
        }

        .pb-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .pb-actions {
            width: 100%;
        }

        .pb-actions .pb-btn {
            flex: 1;
        }
    }
</style>

<div class="plan-builder">

    {{-- PAGE HERO --}}
    <div class="pb-hero">
        <div class="pb-hero-content">
            <div class="pb-eyebrow">Subscription Management / Plan Management</div>

            <h3>Create a New Subscription Plan</h3>

            <p>
                Establish a structured commercial package by defining its identity,
                billing prices, company capacity and availability.
            </p>

            <div class="pb-hero-meta">
                <span class="pb-meta-item">
                    <i class="fas fa-layer-group"></i> Plan Setup
                </span>
                <span class="pb-meta-item">
                    <i class="fas fa-tags"></i> Pricing Configuration
                </span>
                <span class="pb-meta-item">
                    <i class="fas fa-shield-alt"></i> Access Management
                </span>
            </div>
        </div>
    </div>

    {{-- VALIDATION --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please review the following fields.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.subscriptions.plans.store') }}">
        @csrf

        <div class="pb-layout">

            {{-- MAIN CONFIGURATION --}}
            <div class="pb-main">

                {{-- SECTION 01 --}}
                <section class="pb-card">
                    <div class="pb-card-header">
                        <div class="pb-heading-left">
                            <div class="pb-icon"><i class="fas fa-fingerprint"></i></div>
                            <div>
                                <h5>Plan Identity & Overview</h5>
                                <p>Define the package name, unique identifier and commercial description.</p>
                            </div>
                        </div>
                        <span class="pb-step">SECTION 01</span>
                    </div>

                    <div class="pb-card-body">
                        <div class="pb-grid">
                            <div class="pb-field">
                                <label>Plan Name <span class="pb-required">*</span></label>
                                <input type="text"
                                       name="plan_name"
                                       class="pb-control"
                                       placeholder="e.g. Professional"
                                       value="{{ old('plan_name') }}"
                                       maxlength="255"
                                       required>
                                @error('plan_name')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pb-field">
                                <label>Unique Plan Code <span class="pb-required">*</span></label>
                                <input type="text"
                                       name="plan_code"
                                       class="pb-control pb-code-input"
                                       placeholder="e.g. PRO-001"
                                       value="{{ old('plan_code') }}"
                                       maxlength="255"
                                       required>
                                <div class="pb-help">Use a unique code to identify this package internally.</div>
                                @error('plan_code')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="pb-field">
                            <label>Plan Description</label>
                            <textarea name="description"
                                      class="pb-control"
                                      maxlength="2000"
                                      placeholder="Describe the target businesses, included benefits and intended usage...">{{ old('description') }}</textarea>
                            <div class="pb-help">This description helps administrators understand the purpose of the plan.</div>
                            @error('description')
                                <div class="pb-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- SECTION 02 --}}
                <section class="pb-card">
                    <div class="pb-card-header">
                        <div class="pb-heading-left">
                            <div class="pb-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                            <div>
                                <h5>Commercial & Pricing Structure</h5>
                                <p>Configure the amount charged for each available billing period.</p>
                            </div>
                        </div>
                        <span class="pb-step">SECTION 02</span>
                    </div>

                    <div class="pb-card-body">

                        <div class="pb-price-intro">
                            <i class="fas fa-info-circle mr-1"></i>
                            Enter the complete subscription amount for each billing cycle.
                            These are total cycle prices, not monthly equivalents.
                        </div>

                        <div class="pb-price-grid">

                            <div class="pb-price-box">
                                <div class="pb-price-title">Monthly Billing</div>
                                <div class="pb-price-subtitle">One-month subscription</div>

                                <div class="pb-currency">
                                    <span class="pb-currency-symbol">₹</span>
                                    <input type="number"
                                           name="monthly_price"
                                           class="pb-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('monthly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('monthly_price')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pb-price-box featured">
                                <div class="pb-price-title">Quarterly Billing</div>
                                <div class="pb-price-subtitle">Three-month subscription</div>

                                <div class="pb-currency">
                                    <span class="pb-currency-symbol">₹</span>
                                    <input type="number"
                                           name="quarterly_price"
                                           class="pb-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('quarterly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('quarterly_price')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pb-price-box">
                                <div class="pb-price-title">Annual Billing</div>
                                <div class="pb-price-subtitle">Twelve-month subscription</div>

                                <div class="pb-currency">
                                    <span class="pb-currency-symbol">₹</span>
                                    <input type="number"
                                           name="yearly_price"
                                           class="pb-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('yearly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('yearly_price')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <label class="pb-custom-box">
                            <input type="checkbox"
                                   name="is_custom_pricing"
                                   value="1"
                                   @checked(old('is_custom_pricing'))>

                            <span>
                                <strong>Enable Custom Pricing</strong>
                                <small>
                                    This package uses individually negotiated pricing.
                                    Standard cycle prices can remain available as reference values.
                                </small>
                            </span>
                        </label>

                        @error('is_custom_pricing')
                            <div class="pb-error">{{ $message }}</div>
                        @enderror
                    </div>
                </section>

                {{-- SECTION 03 --}}
                <section class="pb-card">
                    <div class="pb-card-header">
                        <div class="pb-heading-left">
                            <div class="pb-icon"><i class="fas fa-building"></i></div>
                            <div>
                                <h5>Company Capacity & Usage Limits</h5>
                                <p>Set the maximum resources a company can use under this package.</p>
                            </div>
                        </div>
                        <span class="pb-step">SECTION 03</span>
                    </div>

                    <div class="pb-card-body">
                        <div class="pb-grid">

                            <div class="pb-limit-item">
                                <div class="pb-limit-top">
                                    <div class="pb-limit-icon"><i class="fas fa-users"></i></div>
                                    <div>
                                        <strong>Account Capacity</strong>
                                        <small>Maximum registered users</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_users"
                                       class="pb-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_users', 5) }}"
                                       required>

                                @error('max_users')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pb-limit-item">
                                <div class="pb-limit-top">
                                    <div class="pb-limit-icon"><i class="fas fa-store"></i></div>
                                    <div>
                                        <strong>Branch Capacity</strong>
                                        <small>Maximum company branches</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_branches"
                                       class="pb-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_branches', 1) }}"
                                       required>

                                @error('max_branches')
                                    <div class="pb-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="pb-help mt-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            These limits define the permitted company capacity for this subscription plan.
                        </div>
                    </div>
                </section>

            </div>

            {{-- ADMINISTRATIVE SIDEBAR --}}
            <aside class="pb-sidebar">

                {{-- PUBLISHING --}}
                <section class="pb-side-card">
                    <div class="pb-side-title">
                        <i class="fas fa-toggle-on"></i>
                        <h6>Publishing & Availability</h6>
                    </div>

                    <label class="pb-status-option">
                        <input type="radio"
                               name="status"
                               value="active"
                               @checked(old('status', 'active') === 'active')>

                        <span>
                            <strong>Active Plan</strong>
                            <small>Available for new company assignments.</small>
                        </span>
                    </label>

                    <label class="pb-status-option">
                        <input type="radio"
                               name="status"
                               value="inactive"
                               @checked(old('status') === 'inactive')>

                        <span>
                            <strong>Inactive Plan</strong>
                            <small>Not available for new assignments.</small>
                        </span>
                    </label>

                    @error('status')
                        <div class="pb-error">{{ $message }}</div>
                    @enderror

                    <p class="pb-side-description">
                        You can change the availability of this plan later from Plan Management.
                    </p>
                </section>

                {{-- REVIEW CHECKLIST --}}
                <section class="pb-side-card">
                    <div class="pb-side-title">
                        <i class="fas fa-clipboard-check"></i>
                        <h6>Configuration Checklist</h6>
                    </div>

                    <ul class="pb-checklist">
                        <li><i class="fas fa-check-circle"></i><span>Enter a clear plan name and unique code.</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Review monthly, quarterly and annual prices.</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Set appropriate user and branch limits.</span></li>
                        <li><i class="fas fa-check-circle"></i><span>Choose the correct publishing status.</span></li>
                    </ul>
                </section>

                {{-- NEXT STEPS --}}
                <section class="pb-side-card">
                    <div class="pb-side-title">
                        <i class="fas fa-project-diagram"></i>
                        <h6>After Plan Creation</h6>
                    </div>

                    <div class="pb-workflow">
                        <div class="pb-workflow-item">
                            <div class="pb-workflow-number">01</div>
                            <div>
                                <strong>Configure Plan Features</strong>
                                <small>Assign the footwear management modules included in this plan.</small>
                            </div>
                        </div>

                        <div class="pb-workflow-item">
                            <div class="pb-workflow-number">02</div>
                            <div>
                                <strong>Assign to a Company</strong>
                                <small>Create a subscription for a registered company.</small>
                            </div>
                        </div>

                        <div class="pb-workflow-item">
                            <div class="pb-workflow-number">03</div>
                            <div>
                                <strong>Manage Billing</strong>
                                <small>Record payments and monitor subscription renewals.</small>
                            </div>
                        </div>
                    </div>
                </section>

            </aside>
        </div>

        {{-- FORM ACTIONS --}}
        <div class="pb-footer">
            <div class="pb-footer-note">
                <i class="fas fa-shield-alt mr-1"></i>
                Plan configuration will be saved in the central platform database.
            </div>

            <div class="pb-actions">
                <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                   class="pb-btn pb-btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Cancel
                </a>

                <button type="submit" class="pb-btn pb-btn-primary">
                    <i class="fas fa-save"></i>
                    Create Subscription Plan
                </button>
            </div>
        </div>

    </form>
</div>

@endsection
