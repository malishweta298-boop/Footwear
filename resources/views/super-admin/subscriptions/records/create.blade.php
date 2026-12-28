@extends('super-admin.layouts.app')

@section('title', 'Assign Subscription')
@section('page-heading', 'Assign Subscription')
@section('page-description', 'Configure and activate a subscription for a registered company.')

@push('styles')
<style>
    .assign-subscription {
        --primary: #255267;
        --dark: #1C4152;
        --secondary: #2E6178;
        --accent: #CFE6F4;
        --soft: #EEF6FB;
        --text: #16374F;
        --muted: #5B7586;
        --border: #DBE8F0;
        --danger: #B5423F;

        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .assign-subscription * {
        box-sizing: border-box;
    }

    /* Hero */

    .assign-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 27px 30px;
        margin-bottom: 22px;
        border-radius: 17px;
        background: linear-gradient(120deg, #1C4152, #255267 55%, #2E6178);
        color: #fff;
        box-shadow: 0 8px 24px rgba(28,65,82,.12);
    }

    .assign-hero::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        right: -75px;
        top: -125px;
        border: 35px solid rgba(255,255,255,.06);
        border-radius: 50%;
        pointer-events: none;
    }

    .assign-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .assign-hero-icon {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.17);
        font-size: 21px;
    }

    .assign-hero h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 6px;
        color: #fff;
    }

    .assign-hero p {
        margin: 0;
        color: #DCEAF2;
        font-size: 12px;
        line-height: 1.6;
    }

    /* Alerts */

    .assign-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 12px;
    }

    .assign-alert-danger {
        background: #FFF3F2;
        border: 1px solid #F1D6D4;
        color: var(--danger);
    }

    .assign-alert ul {
        padding-left: 17px;
        margin: 7px 0 0;
    }

    .assign-alert li {
        margin-bottom: 3px;
    }

    /* Sections */

    .assign-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 15px;
        margin-bottom: 19px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(28,65,82,.035);
    }

    .assign-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 22px;
        background: #fff;
        border-bottom: 1px solid var(--border);
    }

    .section-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--soft);
        color: var(--primary);
        font-size: 16px;
    }

    .section-heading {
        flex: 1;
        min-width: 0;
    }

    .section-heading h5 {
        margin: 0;
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
    }

    .section-heading p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .section-step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        border-radius: 8px;
        background: var(--soft);
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
    }

    .assign-card-body {
        padding: 23px;
    }

    /* Form */

    .assign-subscription .form-group {
        margin-bottom: 20px;
    }

    .assign-subscription .form-group:last-child {
        margin-bottom: 0;
    }

    .assign-subscription label {
        display: block;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .assign-subscription .required-mark {
        color: var(--danger);
    }

    .assign-subscription .form-control,
    .assign-subscription .form-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        color: var(--text);
        background-color: #fff;
        border: 1px solid var(--border);
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        box-shadow: none;
        transition: .2s ease;
    }

    .assign-subscription .form-control:hover,
    .assign-subscription .form-select:hover {
        border-color: #B8CFDD;
    }

    .assign-subscription .form-control:focus,
    .assign-subscription .form-select:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(46,97,120,.11);
        outline: none;
    }

    .assign-subscription textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .assign-subscription .is-invalid {
        border-color: var(--danger) !important;
    }

    .field-help {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.6;
        margin-top: 7px;
    }

    .error-text {
        color: var(--danger);
        font-size: 11px;
        font-weight: 600;
        margin-top: 6px;
    }

    /* Plan summary */

    .plan-summary {
        display: none;
        margin-top: 5px;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background: #F8FBFD;
    }

    .plan-summary-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .plan-summary-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-family: 'Outfit', sans-serif;
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
    }

    .plan-summary-title i {
        color: var(--secondary);
    }

    .selected-plan-label {
        background: var(--accent);
        color: var(--dark);
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .summary-item {
        min-width: 0;
        padding: 12px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    .summary-item span {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-bottom: 6px;
    }

    .summary-item strong {
        display: block;
        color: var(--text);
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* Information note */

    .assign-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        background: var(--soft);
        border: 1px solid var(--border);
        border-radius: 10px;
        color: var(--primary);
        font-size: 11px;
        line-height: 1.7;
    }

    .assign-note i {
        margin-top: 3px;
        color: var(--secondary);
    }

    .assign-note strong {
        display: block;
        color: var(--dark);
        margin-bottom: 2px;
    }

    /* Actions */

    .assign-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 17px 22px;
        background: #F7FAFC;
        border-top: 1px solid var(--border);
    }

    .assign-action-note {
        color: var(--muted);
        font-size: 11px;
    }

    .assign-action-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-assign,
    .btn-back {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
        text-decoration: none !important;
    }

    .btn-back {
        background: #fff;
        color: var(--text) !important;
        border: 1px solid var(--border);
    }

    .btn-back:hover {
        background: var(--soft);
        color: var(--primary) !important;
        border-color: #B8CFDD;
    }

    .btn-assign {
        background: var(--primary);
        color: #fff !important;
        border: 1px solid var(--primary);
        box-shadow: 0 3px 8px rgba(37,82,103,.12);
        cursor: pointer;
    }

    .btn-assign:hover {
        background: var(--dark);
        border-color: var(--dark);
        transform: translateY(-1px);
    }

    @media(max-width: 767px) {
        .assign-hero {
            padding: 21px;
        }

        .assign-card-body {
            padding: 18px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .assign-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .assign-action-buttons {
            width: 100%;
            flex-direction: column-reverse;
        }

        .assign-action-buttons > * {
            width: 100%;
        }

        .assign-action-note {
            text-align: center;
        }
    }

    @media(max-width: 480px) {
        .assign-hero-content {
            align-items: flex-start;
        }

        .assign-hero h2 {
            font-size: 19px;
        }

        .assign-hero-icon {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .assign-card-header {
            padding: 15px;
        }

        .assign-card-body {
            padding: 15px;
        }

        .summary-grid {
            grid-template-columns: 1fr 1fr;
        }

        .plan-summary-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="assign-subscription">

    {{-- PAGE HERO --}}
    <div class="assign-hero">
        <div class="assign-hero-content">
            <div class="assign-hero-icon">
                <i class="fas fa-file-signature"></i>
            </div>

            <div>
                <h2>Assign Company Subscription</h2>
                <p>Create a subscription agreement and configure its billing and access period.</p>
            </div>
        </div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="assign-alert assign-alert-danger" role="alert">
            <i class="fas fa-exclamation-circle mt-1"></i>
            <div>
                <strong>Please review the following information:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('super-admin.subscriptions.records.store') }}"
          method="POST"
          id="assignSubscriptionForm">

        @csrf

        {{-- SECTION 01: COMPANY AND PLAN --}}
        <div class="assign-card">

            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div class="section-heading">
                    <h5>Company & Plan Selection</h5>
                    <p>Select the registered company and the subscription plan.</p>
                </div>

                <span class="section-step">01</span>
            </div>

            <div class="assign-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Company <span class="required-mark">*</span>
                            </label>

                            <select name="central_company_id"
                                    class="form-select @error('central_company_id') is-invalid @enderror"
                                    required>

                                <option value="">Select Company</option>

                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('central_company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }} ({{ $company->company_code }})
                                    </option>
                                @endforeach

                            </select>

                            <div class="field-help">
                                Select the company that will receive this subscription.
                            </div>

                            @error('central_company_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Subscription Plan <span class="required-mark">*</span>
                            </label>

                            <select name="subscription_plan_id"
                                    id="subscription_plan_id"
                                    class="form-select @error('subscription_plan_id') is-invalid @enderror"
                                    required>

                                <option value="">Select Subscription Plan</option>

                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
                                            data-name="{{ $plan->plan_name }}"
                                            data-monthly="{{ $plan->monthly_price }}"
                                            data-quarterly="{{ $plan->quarterly_price }}"
                                            data-yearly="{{ $plan->yearly_price }}"
                                            data-users="{{ $plan->max_users }}"
                                            data-branches="{{ $plan->max_branches }}"
                                        {{ old('subscription_plan_id') == $plan->id ? 'selected' : '' }}>

                                        {{ $plan->plan_name }} ({{ $plan->plan_code }})

                                    </option>
                                @endforeach

                            </select>

                            <div class="field-help">
                                Select the subscription plan to assign to this company.
                            </div>

                            @error('subscription_plan_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                </div>

                {{-- SELECTED PLAN SUMMARY --}}
                <div class="plan-summary" id="planSummary">

                    <div class="plan-summary-header">

                        <div class="plan-summary-title">
                            <i class="fas fa-layer-group"></i>
                            Selected Plan Overview
                        </div>

                        <span class="selected-plan-label" id="summaryPlanName">
                            Selected Plan
                        </span>

                    </div>

                    <div class="summary-grid">

                        <div class="summary-item">
                            <span>Monthly Price</span>
                            <strong id="summaryMonthly">—</strong>
                        </div>

                        <div class="summary-item">
                            <span>Quarterly Price</span>
                            <strong id="summaryQuarterly">—</strong>
                        </div>

                        <div class="summary-item">
                            <span>Yearly Price</span>
                            <strong id="summaryYearly">—</strong>
                        </div>

                        <div class="summary-item">
                            <span>Maximum Users</span>
                            <strong id="summaryUsers">—</strong>
                        </div>

                        <div class="summary-item">
                            <span>Maximum Branches</span>
                            <strong id="summaryBranches">—</strong>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- SECTION 02: BILLING AND PERIOD --}}
        <div class="assign-card">

            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div class="section-heading">
                    <h5>Billing & Subscription Period</h5>
                    <p>Configure billing frequency, subscription amount and validity.</p>
                </div>

                <span class="section-step">02</span>
            </div>

            <div class="assign-card-body">

                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">

                            <label>
                                Billing Cycle <span class="required-mark">*</span>
                            </label>

                            <select name="billing_cycle"
                                    id="billing_cycle"
                                    class="form-select @error('billing_cycle') is-invalid @enderror"
                                    required>

                                <option value="">Select Billing Cycle</option>

                                <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>
                                    Monthly
                                </option>

                                <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>
                                    Quarterly
                                </option>

                                <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>
                                    Yearly
                                </option>

                                <option value="custom" {{ old('billing_cycle') == 'custom' ? 'selected' : '' }}>
                                    Custom
                                </option>

                            </select>

                            @error('billing_cycle')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">

                            <label>
                                Subscription Amount (₹) <span class="required-mark">*</span>
                            </label>

                            <input type="number"
                                   name="subscription_amount"
                                   id="subscription_amount"
                                   class="form-control @error('subscription_amount') is-invalid @enderror"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('subscription_amount', '0.00') }}"
                                   required>

                            <div class="field-help" id="amountHelp">
                                Select a plan and billing cycle to populate the amount.
                            </div>

                            @error('subscription_amount')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">

                            <label>
                                Start Date <span class="required-mark">*</span>
                            </label>

                            <input type="date"
                                   name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                   required>

                            @error('start_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">

                            <label>
                                Expiry Date <span class="required-mark">*</span>
                            </label>

                            <input type="date"
                                   name="expiry_date"
                                   class="form-control @error('expiry_date') is-invalid @enderror"
                                   value="{{ old('expiry_date', now()->addMonth()->format('Y-m-d')) }}"
                                   required>

                            @error('expiry_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                </div>

                <div class="assign-note">
                    <i class="fas fa-info-circle"></i>

                    <div>
                        <strong>Billing Configuration</strong>
                        Standard billing cycles use the corresponding price configured in the selected plan. For a custom cycle, enter the agreed subscription amount manually.
                    </div>
                </div>

            </div>
        </div>

        {{-- SECTION 03: STATUS AND REMARKS --}}
        <div class="assign-card">

            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-toggle-on"></i>
                </div>

                <div class="section-heading">
                    <h5>Subscription & Payment Status</h5>
                    <p>Configure access status, payment tracking and internal remarks.</p>
                </div>

                <span class="section-step">03</span>
            </div>

            <div class="assign-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Subscription Status <span class="required-mark">*</span>
                            </label>

                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>

                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>

                                <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>
                                    Expired
                                </option>

                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>

                            @error('status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">

                            <label>
                                Payment Status <span class="required-mark">*</span>
                            </label>

                            <select name="payment_status"
                                    class="form-select @error('payment_status') is-invalid @enderror"
                                    required>

                                <option value="pending" {{ old('payment_status', 'pending') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                                <option value="partially_paid" {{ old('payment_status') == 'partially_paid' ? 'selected' : '' }}>
                                    Partially Paid
                                </option>

                                <option value="overdue" {{ old('payment_status') == 'overdue' ? 'selected' : '' }}>
                                    Overdue
                                </option>

                            </select>

                            @error('payment_status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                </div>

                <div class="form-group mb-0">

                    <label>Internal Remarks</label>

                    <textarea name="remarks"
                              class="form-control @error('remarks') is-invalid @enderror"
                              placeholder="Enter agreement details, subscription notes or internal remarks...">{{ old('remarks') }}</textarea>

                    <div class="field-help">
                        Optional notes for internal subscription administration.
                    </div>

                    @error('remarks')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            {{-- ACTION FOOTER --}}
            <div class="assign-actions">

                <div class="assign-action-note">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Review the subscription details before assigning.
                </div>

                <div class="assign-action-buttons">

                    <a href="{{ route('super-admin.subscriptions.records.index') }}"
                       class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Back to Subscriptions
                    </a>

                    <button type="submit" class="btn-assign">
                        <i class="fas fa-check-circle"></i>
                        Assign Subscription
                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const planSelect = document.getElementById('subscription_plan_id');
    const cycleSelect = document.getElementById('billing_cycle');
    const amountInput = document.getElementById('subscription_amount');
    const summary = document.getElementById('planSummary');
    const amountHelp = document.getElementById('amountHelp');

    if (!planSelect || !cycleSelect || !amountInput || !summary) {
        return;
    }

    function formatPrice(value) {
        const number = Number(value);

        if (!Number.isFinite(number)) {
            return 'Not configured';
        }

        return '₹' + number.toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updatePlanSummary() {

        const option = planSelect.options[planSelect.selectedIndex];

        if (!option || !option.value) {
            summary.style.display = 'none';
            return;
        }

        summary.style.display = 'block';

        document.getElementById('summaryPlanName').textContent =
            option.dataset.name || 'Selected Plan';

        document.getElementById('summaryMonthly').textContent =
            formatPrice(option.dataset.monthly);

        document.getElementById('summaryQuarterly').textContent =
            formatPrice(option.dataset.quarterly);

        document.getElementById('summaryYearly').textContent =
            formatPrice(option.dataset.yearly);

        document.getElementById('summaryUsers').textContent =
            option.dataset.users || '—';

        document.getElementById('summaryBranches').textContent =
            option.dataset.branches || '—';

        updateAmount();
    }

    function updateAmount() {

        const option = planSelect.options[planSelect.selectedIndex];
        const cycle = cycleSelect.value;

        if (!option || !option.value || !cycle) {
            amountHelp.textContent =
                'Select a plan and billing cycle to populate the amount.';
            return;
        }

        if (cycle === 'custom') {
            amountHelp.textContent =
                'Enter the custom subscription amount agreed with the company.';
            return;
        }

        const prices = {
            monthly: option.dataset.monthly,
            quarterly: option.dataset.quarterly,
            yearly: option.dataset.yearly
        };

        const price = prices[cycle];

        if (price !== undefined && price !== '') {
            const numericPrice = Number(price);

            if (Number.isFinite(numericPrice)) {
                amountInput.value = numericPrice.toFixed(2);
                amountHelp.textContent =
                    'Amount populated from the selected plan and billing cycle.';
            }
        }
    }

    planSelect.addEventListener('change', updatePlanSummary);
    cycleSelect.addEventListener('change', updateAmount);

    // Restore the selected plan summary after validation errors.
    updatePlanSummary();

});
</script>
@endpush
