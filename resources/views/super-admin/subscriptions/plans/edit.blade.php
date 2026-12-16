
@extends('super-admin.layouts.app')

@section('title', 'Edit Subscription Plan')
@section('page-heading', 'Plan Configuration')
@section('page-description', 'Manage existing subscription packages, commercial pricing and company usage limits.')

@section('content')

<style>
    .plan-editor {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --border: #E2EAF3;
        --muted: #73839A;
        color: var(--navy);
        font-family: 'DM Sans', sans-serif;
    }

    .pe-hero {
        background: linear-gradient(115deg, #12294A, #17375C 65%, #24507F);
        border-radius: 16px;
        padding: 27px 30px;
        color: #fff;
        margin-bottom: 21px;
        position: relative;
        overflow: hidden;
    }

    .pe-hero:after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        right: -55px;
        top: -110px;
        box-shadow: 0 0 0 28px rgba(255,255,255,.035),
                    0 0 0 58px rgba(255,255,255,.025);
    }

    .pe-hero-content {
        position: relative;
        z-index: 1;
    }

    .pe-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #B9D0EA;
        margin-bottom: 9px;
    }

    .pe-hero h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .pe-hero p {
        font-size: 12px;
        color: #D5E4F5;
        margin: 0;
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
        background: rgba(255,255,255,.08);
        color: #EAF2FB;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 650;
    }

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
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(18,41,74,.025);
    }

    .pe-card-header {
        padding: 17px 21px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pe-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pe-icon {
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

    .pe-card-header h5 {
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .pe-card-header p {
        font-size: 10px;
        color: var(--muted);
        margin: 0;
    }

    .pe-step {
        font-size: 10px;
        font-weight: 800;
        color: #8DA3BD;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .pe-card-body {
        padding: 22px;
    }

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
        color: #344D6B;
        font-size: 11px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .pe-required {
        color: #D34D5C;
    }

    .pe-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #DCE5EF;
        border-radius: 8px;
        color: var(--navy);
        background: #fff;
        font-size: 12px;
        outline: none;
        transition: .2s;
    }

    .pe-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.12);
    }

    .pe-control::placeholder {
        color: #A1ADBD;
    }

    textarea.pe-control {
        min-height: 95px;
        resize: vertical;
    }

    .pe-help {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
        margin-top: 6px;
    }

    .pe-error {
        color: #D34D5C;
        font-size: 10px;
        margin-top: 5px;
        font-weight: 600;
    }

    .pe-code {
        text-transform: uppercase;
    }

    .pe-price-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .pe-price-box {
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        min-width: 0;
    }

    .pe-price-box.featured {
        background: #F7FAFE;
        border-color: #A9C5E3;
    }

    .pe-price-title {
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .pe-price-subtitle {
        font-size: 9px;
        color: var(--muted);
        margin-bottom: 13px;
    }

    .pe-currency {
        display: flex;
        align-items: stretch;
    }

    .pe-currency-symbol {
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

    .pe-currency .pe-control {
        border-radius: 0 8px 8px 0;
    }

    .pe-price-note {
        padding: 12px 14px;
        border: 1px solid #DCE8F4;
        background: #F5F8FC;
        border-radius: 9px;
        color: #536B87;
        font-size: 10px;
        line-height: 1.7;
        margin-bottom: 19px;
    }

    .pe-custom-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 18px;
        padding: 15px;
        border: 1px solid var(--border);
        background: #FAFCFE;
        border-radius: 10px;
    }

    .pe-custom-box input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--blue);
    }

    .pe-custom-box strong {
        display: block;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .pe-custom-box small {
        display: block;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pe-limit-box {
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #FBFCFE;
    }

    .pe-limit-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
    }

    .pe-limit-icon {
        width: 33px;
        height: 33px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #EAF1F9;
        color: var(--blue);
        font-size: 12px;
    }

    .pe-limit-heading strong {
        display: block;
        font-size: 11px;
    }

    .pe-limit-heading small {
        display: block;
        font-size: 9px;
        color: var(--muted);
        margin-top: 3px;
    }

    .pe-side-card {
        padding: 19px;
    }

    .pe-side-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 15px;
    }

    .pe-side-title i {
        color: var(--blue);
        font-size: 14px;
    }

    .pe-side-title h6 {
        font-size: 12px;
        font-weight: 800;
        margin: 0;
    }

    .pe-side-description {
        font-size: 10px;
        color: var(--muted);
        line-height: 1.7;
        margin: 11px 0 0;
    }

    .pe-status-option {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px;
        background: #FAFCFE;
        border: 1px solid var(--border);
        border-radius: 9px;
        margin-bottom: 9px;
        cursor: pointer;
    }

    .pe-status-option:last-child {
        margin-bottom: 0;
    }

    .pe-status-option input {
        margin-top: 3px;
        accent-color: var(--blue);
    }

    .pe-status-option strong {
        display: block;
        font-size: 10px;
    }

    .pe-status-option small {
        display: block;
        color: var(--muted);
        font-size: 9px;
        margin-top: 4px;
        line-height: 1.5;
    }

    .pe-info-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #EDF1F6;
        font-size: 10px;
    }

    .pe-info-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .pe-info-row span {
        color: var(--muted);
    }

    .pe-info-row strong {
        color: var(--navy);
        text-align: right;
    }

    .pe-impact {
        padding: 13px;
        background: #F5F8FC;
        border: 1px solid #E1EAF4;
        border-radius: 9px;
        margin-bottom: 12px;
    }

    .pe-impact:last-child {
        margin-bottom: 0;
    }

    .pe-impact strong {
        display: block;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .pe-impact p {
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
        margin: 0;
    }

    .pe-footer {
        margin-top: 20px;
        padding: 16px 19px;
        border: 1px solid var(--border);
        background: #fff;
        border-radius: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .pe-footer-note {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .pe-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .pe-btn {
        min-height: 39px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid transparent;
        text-decoration: none !important;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .pe-btn-cancel {
        color: #526B89 !important;
        background: #fff;
        border-color: var(--border);
    }

    .pe-btn-cancel:hover {
        background: #F5F8FC;
    }

    .pe-btn-save {
        color: #fff !important;
        background: var(--navy);
        border-color: var(--navy);
    }

    .pe-btn-save:hover {
        background: var(--blue);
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

        .pe-footer {
            flex-direction: column;
            align-items: stretch;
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
            <div class="pe-eyebrow">Subscription Management / Plan Management / Edit</div>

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
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please review the following fields.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.subscriptions.plans.update', $plan) }}">
        @csrf
        @method('PUT')

        <div class="pe-layout">

            {{-- MAIN FORM --}}
            <div class="pe-main">

                {{-- SECTION 01 --}}
                <section class="pe-card">
                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon"><i class="fas fa-fingerprint"></i></div>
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
                                <label>Plan Name <span class="pe-required">*</span></label>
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
                                <label>Unique Plan Code <span class="pe-required">*</span></label>
                                <input type="text"
                                       name="plan_code"
                                       class="pe-control pe-code"
                                       maxlength="255"
                                       value="{{ old('plan_code', $plan->plan_code) }}"
                                       required>
                                <div class="pe-help">This code must remain unique across all subscription plans.</div>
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
                            <div class="pe-help">Update the internal description of this subscription package.</div>
                            @error('description')
                                <div class="pe-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- SECTION 02 --}}
                <section class="pe-card">
                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon"><i class="fas fa-file-invoice-dollar"></i></div>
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

                {{-- SECTION 03 --}}
                <section class="pe-card">
                    <div class="pe-card-header">
                        <div class="pe-heading-left">
                            <div class="pe-icon"><i class="fas fa-building"></i></div>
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
                                    <div class="pe-limit-icon"><i class="fas fa-users"></i></div>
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
                                    <div class="pe-limit-icon"><i class="fas fa-store"></i></div>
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
                        <strong><i class="fas fa-tags mr-1"></i> Pricing Changes</strong>
                        <p>Existing subscription amounts remain unchanged unless separately updated.</p>
                    </div>

                    <div class="pe-impact">
                        <strong><i class="fas fa-users mr-1"></i> Usage Limits</strong>
                        <p>Review company usage before reducing user or branch capacity.</p>
                    </div>

                    <div class="pe-impact">
                        <strong><i class="fas fa-puzzle-piece mr-1"></i> Module Access</strong>
                        <p>Manage included modules separately through Plan Features.</p>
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
