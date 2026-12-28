@extends('super-admin.layouts.app')

@section('title', 'Create Subscription Plan')
@section('page-heading', 'Create Subscription Plan')
@section('page-description', 'Configure commercial pricing, company capacity and plan availability.')

@section('content')

<style>
    .plan-workspace {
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

    .plan-workspace * {
        box-sizing: border-box;
    }

    .pw-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid var(--border);
        border-radius: 13px;
        background: linear-gradient(120deg, #EEF6FB 0%, #DCECF6 100%);
    }

    .pw-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 700;
    }

    .pw-breadcrumb span:last-child {
        color: var(--primary);
    }

    .pw-header h3 {
        margin: 0 0 6px;
        color: var(--dark);
        font-family: 'Outfit', sans-serif;
        font-size: 22px;
        font-weight: 800;
    }

    .pw-header p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .pw-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #C5DCE9;
        border-radius: 7px;
        background: #fff;
        color: var(--primary) !important;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
        transition: .2s ease;
    }

    .pw-back:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff !important;
    }

    .pw-error-summary {
        padding: 14px 17px;
        margin-bottom: 18px;
        border: 1px solid #EBCBC9;
        border-left: 4px solid var(--danger);
        border-radius: 8px;
        background: #FFF8F7;
        color: #873A36;
        font-size: 11px;
    }

    .pw-error-summary strong {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
    }

    .pw-error-summary ul {
        margin: 0;
        padding-left: 19px;
        line-height: 1.8;
    }

    .pw-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 18px;
        align-items: start;
    }

    .pw-main,
    .pw-sidebar {
        display: flex;
        flex-direction: column;
        gap: 17px;
        min-width: 0;
    }

    .pw-section,
    .pw-side-section {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #fff;
    }

    .pw-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 19px;
        border-bottom: 1px solid var(--border);
        background: #F8FBFD;
    }

    .pw-heading-main {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .pw-section-icon {
        display: grid;
        place-items: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 9px;
        background: var(--soft);
        color: var(--primary);
        font-size: 14px;
    }

    .pw-section-heading h5 {
        margin: 0 0 4px;
        color: var(--dark);
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 800;
    }

    .pw-section-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .pw-section-number {
        color: #7893A4;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .pw-section-body {
        padding: 20px;
    }

    .pw-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .pw-field {
        min-width: 0;
        margin-bottom: 17px;
    }

    .pw-field:last-child {
        margin-bottom: 0;
    }

    .pw-field label {
        display: block;
        margin-bottom: 7px;
        color: var(--text);
        font-size: 10px;
        font-weight: 800;
    }

    .pw-required {
        color: var(--danger);
    }

    .pw-control {
        display: block;
        width: 100%;
        min-height: 41px;
        padding: 9px 11px;
        border: 1px solid #D4E2EB;
        border-radius: 7px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 11px;
        transition: border-color .15s, box-shadow .15s;
    }

    .pw-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(46, 97, 120, .10);
    }

    .pw-control::placeholder {
        color: #9AAEBB;
    }

    textarea.pw-control {
        min-height: 88px;
        resize: vertical;
        line-height: 1.6;
    }

    .pw-help {
        margin-top: 6px;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .pw-error {
        margin-top: 5px;
        color: var(--danger);
        font-size: 9px;
        font-weight: 700;
    }

    .pw-code {
        text-transform: uppercase;
    }

    .pw-pricing-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px 13px;
        margin-bottom: 17px;
        border: 1px solid #D6E7F1;
        border-radius: 7px;
        background: var(--soft);
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pw-pricing-note i {
        margin-top: 2px;
        color: var(--primary);
    }

    .pw-pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .pw-price-item {
        min-width: 0;
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
    }

    .pw-price-item:nth-child(2) {
        border-color: #BBD7E7;
        background: #F4F9FC;
    }

    .pw-price-name {
        margin-bottom: 4px;
        color: var(--dark);
        font-size: 11px;
        font-weight: 800;
    }

    .pw-price-description {
        margin-bottom: 13px;
        color: var(--muted);
        font-size: 9px;
    }

    .pw-currency-input {
        display: flex;
        width: 100%;
    }

    .pw-currency-symbol {
        display: grid;
        place-items: center;
        width: 35px;
        flex-shrink: 0;
        border: 1px solid #D4E2EB;
        border-right: 0;
        border-radius: 7px 0 0 7px;
        background: var(--soft);
        color: var(--primary);
        font-size: 11px;
        font-weight: 800;
    }

    .pw-currency-input .pw-control {
        min-width: 0;
        border-radius: 0 7px 7px 0;
        font-weight: 700;
    }

    .pw-custom-pricing {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        margin-top: 16px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #F8FBFD;
        cursor: pointer;
    }

    .pw-custom-pricing input,
    .pw-status-option input {
        accent-color: var(--primary);
    }

    .pw-custom-pricing input {
        margin-top: 3px;
    }

    .pw-custom-pricing strong {
        display: block;
        margin-bottom: 4px;
        color: var(--dark);
        font-size: 10px;
    }

    .pw-custom-pricing small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .pw-limit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .pw-limit-box {
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #F8FBFD;
    }

    .pw-limit-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
    }

    .pw-limit-icon {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 7px;
        background: var(--accent);
        color: var(--primary);
        font-size: 12px;
    }

    .pw-limit-heading strong {
        display: block;
        color: var(--dark);
        font-size: 10px;
    }

    .pw-limit-heading small {
        display: block;
        margin-top: 3px;
        color: var(--muted);
        font-size: 9px;
    }

    .pw-side-section {
        padding: 17px;
    }

    .pw-side-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 13px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--border);
    }

    .pw-side-heading i {
        color: var(--primary);
        font-size: 13px;
    }

    .pw-side-heading h6 {
        margin: 0;
        color: var(--dark);
        font-family: 'Outfit', sans-serif;
        font-size: 12px;
        font-weight: 800;
    }

    .pw-status-option {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px;
        margin-bottom: 9px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: #F8FBFD;
        cursor: pointer;
    }

    .pw-status-option:last-of-type {
        margin-bottom: 0;
    }

    .pw-status-option input {
        margin-top: 2px;
    }

    .pw-status-option strong {
        display: block;
        margin-bottom: 3px;
        color: var(--dark);
        font-size: 10px;
    }

    .pw-status-option small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .pw-side-description {
        margin: 12px 0 0;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.7;
    }

    .pw-guidance-list,
    .pw-process {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .pw-guidance-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .pw-guidance-item i {
        margin-top: 2px;
        color: var(--success);
    }

    .pw-process-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .pw-process-number {
        display: grid;
        place-items: center;
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        border-radius: 7px;
        background: var(--soft);
        color: var(--primary);
        font-size: 9px;
        font-weight: 800;
    }

    .pw-process-item strong {
        display: block;
        margin-bottom: 3px;
        color: var(--dark);
        font-size: 9px;
    }

    .pw-process-item small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .pw-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 18px;
        margin-top: 18px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
    }

    .pw-footer-note {
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    .pw-footer-note i {
        margin-right: 5px;
        color: var(--primary);
    }

    .pw-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
    }

    .pw-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
    }

    .pw-button-secondary {
        border-color: var(--border);
        background: #fff;
        color: var(--primary) !important;
    }

    .pw-button-secondary:hover {
        background: var(--soft);
    }

    .pw-button-primary {
        border-color: var(--primary);
        background: var(--primary);
        color: #fff !important;
    }

    .pw-button-primary:hover {
        border-color: var(--dark);
        background: var(--dark);
    }

    @media(max-width: 1050px) {
        .pw-layout {
            grid-template-columns: 1fr;
        }

        .pw-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .pw-header {
            align-items: stretch;
            flex-direction: column;
            padding: 18px;
        }

        .pw-back {
            width: 100%;
        }

        .pw-grid,
        .pw-pricing-grid,
        .pw-limit-grid,
        .pw-sidebar {
            grid-template-columns: 1fr;
        }

        .pw-section-body {
            padding: 15px;
        }

        .pw-section-heading {
            padding: 14px;
        }

        .pw-section-number {
            display: none;
        }

        .pw-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .pw-actions {
            width: 100%;
        }

        .pw-actions .pw-button {
            flex: 1;
        }
    }
</style>

<div class="plan-workspace">

    <div class="pw-header">
        <div>
            <div class="pw-breadcrumb">
                <span>Subscription Management</span>
                <i class="fas fa-chevron-right"></i>
                <span>Plans</span>
                <i class="fas fa-chevron-right"></i>
                <span>Create Plan</span>
            </div>

            <h3>New Subscription Plan</h3>
            <p>
                Define the commercial structure, billing cycles and operational
                limits for a new subscription package.
            </p>
        </div>

        <div>
            <a href="{{ route('super-admin.subscriptions.plans.index') }}" class="pw-back">
                <i class="fas fa-arrow-left"></i>
                Back to Plans
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="pw-error-summary">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Some information needs your attention.
            </strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.subscriptions.plans.store') }}">
        @csrf

        <div class="pw-layout">

            <main class="pw-main">

                {{-- PLAN INFORMATION --}}
                <section class="pw-section">
                    <div class="pw-section-heading">
                        <div class="pw-heading-main">
                            <div class="pw-section-icon">
                                <i class="fas fa-fingerprint"></i>
                            </div>
                            <div>
                                <h5>Plan Information</h5>
                                <p>Basic identification and description of the subscription package.</p>
                            </div>
                        </div>
                        <span class="pw-section-number">01 / 03</span>
                    </div>

                    <div class="pw-section-body">
                        <div class="pw-grid">
                            <div class="pw-field">
                                <label>Plan Name <span class="pw-required">*</span></label>
                                <input type="text"
                                       name="plan_name"
                                       class="pw-control"
                                       placeholder="e.g. Professional"
                                       value="{{ old('plan_name') }}"
                                       maxlength="255"
                                       required>
                                @error('plan_name')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pw-field">
                                <label>Plan Code <span class="pw-required">*</span></label>
                                <input type="text"
                                       name="plan_code"
                                       class="pw-control pw-code"
                                       placeholder="e.g. PRO-001"
                                       value="{{ old('plan_code') }}"
                                       maxlength="255"
                                       required>
                                <div class="pw-help">A unique internal identifier for this plan.</div>
                                @error('plan_code')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="pw-field">
                            <label>Plan Description</label>
                            <textarea name="description"
                                      class="pw-control"
                                      maxlength="2000"
                                      placeholder="Describe the purpose, intended businesses and benefits of this subscription package...">{{ old('description') }}</textarea>
                            <div class="pw-help">Provide a clear internal description for platform administrators.</div>
                            @error('description')
                                <div class="pw-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- BILLING AND PRICING --}}
                <section class="pw-section">
                    <div class="pw-section-heading">
                        <div class="pw-heading-main">
                            <div class="pw-section-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div>
                                <h5>Billing & Pricing</h5>
                                <p>Set the subscription amount for each supported billing cycle.</p>
                            </div>
                        </div>
                        <span class="pw-section-number">02 / 03</span>
                    </div>

                    <div class="pw-section-body">

                        <div class="pw-pricing-note">
                            <i class="fas fa-info-circle"></i>
                            <span>
                                Enter the complete charge for each billing period.
                                Quarterly and annual prices represent their full billing-cycle amounts.
                            </span>
                        </div>

                        <div class="pw-pricing-grid">

                            <div class="pw-price-item">
                                <div class="pw-price-name">Monthly</div>
                                <div class="pw-price-description">1-month billing cycle</div>

                                <div class="pw-currency-input">
                                    <span class="pw-currency-symbol">₹</span>
                                    <input type="number"
                                           name="monthly_price"
                                           class="pw-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('monthly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('monthly_price')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pw-price-item">
                                <div class="pw-price-name">Quarterly</div>
                                <div class="pw-price-description">3-month billing cycle</div>

                                <div class="pw-currency-input">
                                    <span class="pw-currency-symbol">₹</span>
                                    <input type="number"
                                           name="quarterly_price"
                                           class="pw-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('quarterly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('quarterly_price')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pw-price-item">
                                <div class="pw-price-name">Annual</div>
                                <div class="pw-price-description">12-month billing cycle</div>

                                <div class="pw-currency-input">
                                    <span class="pw-currency-symbol">₹</span>
                                    <input type="number"
                                           name="yearly_price"
                                           class="pw-control"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           placeholder="0.00"
                                           value="{{ old('yearly_price', '0.00') }}"
                                           required>
                                </div>

                                @error('yearly_price')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <label class="pw-custom-pricing">
                            <input type="checkbox"
                                   name="is_custom_pricing"
                                   value="1"
                                   @checked(old('is_custom_pricing'))>

                            <span>
                                <strong>Enable Custom Pricing</strong>
                                <small>
                                    Mark this plan for individually negotiated commercial pricing.
                                    The entered standard prices can remain as reference values.
                                </small>
                            </span>
                        </label>

                        @error('is_custom_pricing')
                            <div class="pw-error">{{ $message }}</div>
                        @enderror

                    </div>
                </section>

                {{-- COMPANY CAPACITY --}}
                <section class="pw-section">
                    <div class="pw-section-heading">
                        <div class="pw-heading-main">
                            <div class="pw-section-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <h5>Company Usage Limits</h5>
                                <p>Define the maximum user and branch capacity permitted by this plan.</p>
                            </div>
                        </div>
                        <span class="pw-section-number">03 / 03</span>
                    </div>

                    <div class="pw-section-body">
                        <div class="pw-limit-grid">

                            <div class="pw-limit-box">
                                <div class="pw-limit-heading">
                                    <div class="pw-limit-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div>
                                        <strong>Maximum Users</strong>
                                        <small>Company account capacity</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_users"
                                       class="pw-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_users', 5) }}"
                                       required>

                                @error('max_users')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="pw-limit-box">
                                <div class="pw-limit-heading">
                                    <div class="pw-limit-icon">
                                        <i class="fas fa-store"></i>
                                    </div>
                                    <div>
                                        <strong>Maximum Branches</strong>
                                        <small>Company branch capacity</small>
                                    </div>
                                </div>

                                <input type="number"
                                       name="max_branches"
                                       class="pw-control"
                                       min="1"
                                       max="2147483647"
                                       value="{{ old('max_branches', 1) }}"
                                       required>

                                @error('max_branches')
                                    <div class="pw-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="pw-help mt-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            These limits determine the permitted company capacity under this subscription.
                        </div>
                    </div>
                </section>

            </main>

            {{-- ADMINISTRATIVE SIDEBAR --}}
            <aside class="pw-sidebar">

                <section class="pw-side-section">
                    <div class="pw-side-heading">
                        <i class="fas fa-toggle-on"></i>
                        <h6>Plan Availability</h6>
                    </div>

                    <label class="pw-status-option">
                        <input type="radio"
                               name="status"
                               value="active"
                               @checked(old('status', 'active') === 'active')>

                        <span>
                            <strong>Active</strong>
                            <small>Available for new company subscriptions.</small>
                        </span>
                    </label>

                    <label class="pw-status-option">
                        <input type="radio"
                               name="status"
                               value="inactive"
                               @checked(old('status') === 'inactive')>

                        <span>
                            <strong>Inactive</strong>
                            <small>Unavailable for new company assignments.</small>
                        </span>
                    </label>

                    @error('status')
                        <div class="pw-error">{{ $message }}</div>
                    @enderror

                    <p class="pw-side-description">
                        Availability can be updated later through Plan Management.
                    </p>
                </section>

                <section class="pw-side-section">
                    <div class="pw-side-heading">
                        <i class="fas fa-clipboard-check"></i>
                        <h6>Review Before Saving</h6>
                    </div>

                    <div class="pw-guidance-list">
                        <div class="pw-guidance-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Confirm the plan name and unique plan code.</span>
                        </div>

                        <div class="pw-guidance-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Verify all three billing-cycle prices.</span>
                        </div>

                        <div class="pw-guidance-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Check user and branch capacity limits.</span>
                        </div>

                        <div class="pw-guidance-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Confirm whether the plan should be active.</span>
                        </div>
                    </div>
                </section>

                <section class="pw-side-section">
                    <div class="pw-side-heading">
                        <i class="fas fa-stream"></i>
                        <h6>Subsequent Operations</h6>
                    </div>

                    <div class="pw-process">
                        <div class="pw-process-item">
                            <div class="pw-process-number">01</div>
                            <div>
                                <strong>Feature Configuration</strong>
                                <small>Configure the platform features included in the plan.</small>
                            </div>
                        </div>

                        <div class="pw-process-item">
                            <div class="pw-process-number">02</div>
                            <div>
                                <strong>Company Assignment</strong>
                                <small>Assign the subscription package to a registered company.</small>
                            </div>
                        </div>

                        <div class="pw-process-item">
                            <div class="pw-process-number">03</div>
                            <div>
                                <strong>Billing Administration</strong>
                                <small>Track payments, subscription periods and renewals.</small>
                            </div>
                        </div>
                    </div>
                </section>

            </aside>
        </div>

        {{-- FORM FOOTER --}}
        <div class="pw-footer">
            <div class="pw-footer-note">
                <i class="fas fa-database"></i>
                Plan information will be stored in the central platform database.
            </div>

            <div class="pw-actions">
                <a href="{{ route('super-admin.subscriptions.plans.index') }}"
                   class="pw-button pw-button-secondary">
                    Cancel
                </a>

                <button type="submit" class="pw-button pw-button-primary">
                    <i class="fas fa-save"></i>
                    Create Plan
                </button>
            </div>
        </div>

    </form>
</div>

@endsection
