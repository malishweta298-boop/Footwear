
@extends('super-admin.layouts.app')

@section('title', 'Assign Subscription')
@section('page-heading', 'Assign Subscription')
@section('page-description', 'Configure and activate a subscription for a registered company.')

@section('content')

<style>
    .assign-page {
        --navy: #12294A;
        --blue: #24507F;
        --accent: #5E8FC5;
        --border: #E2EAF3;
        --muted: #73839A;
        color: var(--navy);
    }

    .assign-hero {
        background: linear-gradient(115deg, #12294A, #24507F);
        color: #fff;
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .assign-hero h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .assign-hero p {
        margin: 0;
        color: #DCE8F4;
        font-size: 13px;
    }

    .assign-hero-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: rgba(255,255,255,.13);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .assign-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 15px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .assign-card-header {
        padding: 19px 23px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .assign-card-header .section-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: #EEF4FB;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .assign-card-header h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: var(--navy);
    }

    .assign-card-header p {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: 12px;
    }

    .assign-card-body {
        padding: 24px;
    }

    .assign-page label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #344B68;
        margin-bottom: 8px;
    }

    .assign-page .form-control,
    .assign-page .form-select {
        width: 100%;
        min-height: 44px;
        border: 1px solid #DCE5EF;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 13px;
        color: var(--navy);
        background-color: #fff;
        box-shadow: none;
    }

    .assign-page .form-control:focus,
    .assign-page .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(94,143,197,.12);
    }

    .assign-page textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .field-help {
        color: var(--muted);
        font-size: 11px;
        margin-top: 6px;
    }

    .required-mark {
        color: #D9534F;
    }

    .plan-summary {
        background: #F3F7FC;
        border: 1px solid #DFE9F4;
        border-radius: 12px;
        padding: 17px;
        margin-top: 8px;
        display: none;
    }

    .plan-summary h6 {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .summary-item span {
        display: block;
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 4px;
    }

    .summary-item strong {
        font-size: 13px;
        color: var(--navy);
    }

    .assign-note {
        background: #F7FAFE;
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 16px;
        color: #526982;
        font-size: 12px;
        line-height: 1.7;
    }

    .assign-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 19px 23px;
        background: #FAFCFE;
        border-top: 1px solid var(--border);
    }

    .btn-assign {
        background: var(--navy);
        color: #fff !important;
        border: 1px solid var(--navy);
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-assign:hover {
        background: var(--blue);
    }

    .btn-back {
        background: #fff;
        color: var(--navy) !important;
        border: 1px solid #DCE5EF;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
    }

    .error-text {
        color: #C0392B;
        font-size: 11px;
        margin-top: 5px;
    }

    @media(max-width: 767px) {
        .assign-hero {
            padding: 22px;
        }

        .assign-card-body {
            padding: 18px;
        }

        .summary-grid {
            grid-template-columns: 1fr 1fr;
        }

        .assign-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }
    }
</style>

<div class="assign-page">

    <div class="assign-hero">
        <div>
            <h2>Assign Company Subscription</h2>
            <p>Create a subscription agreement and configure its billing and access period.</p>
        </div>
        <div class="assign-hero-icon">
            <i class="fas fa-file-signature"></i>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super-admin.subscriptions.records.store') }}" method="POST">
        @csrf

        <div class="assign-card">
            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h5>Company & Plan Selection</h5>
                    <p>Select the registered company and subscription plan.</p>
                </div>
            </div>

            <div class="assign-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company <span class="required-mark">*</span></label>
                            <select name="central_company_id" class="form-select" required>
                                <option value="">Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('central_company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }} ({{ $company->company_code }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="field-help">Only active registered companies are listed.</div>
                            @error('central_company_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Subscription Plan <span class="required-mark">*</span></label>
                            <select name="subscription_plan_id" id="subscription_plan_id"
                                    class="form-select" required>
                                <option value="">Select Plan</option>
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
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
                            <div class="field-help">Only active subscription plans are listed.</div>
                            @error('subscription_plan_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="plan-summary" id="planSummary">
                    <h6><i class="fas fa-layer-group mr-2"></i>Selected Plan Overview</h6>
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

        <div class="assign-card">
            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h5>Billing & Subscription Period</h5>
                    <p>Define the billing cycle, subscription amount and validity dates.</p>
                </div>
            </div>

            <div class="assign-card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Billing Cycle <span class="required-mark">*</span></label>
                            <select name="billing_cycle" id="billing_cycle" class="form-select" required>
                                <option value="">Select Billing Cycle</option>
                                <option value="monthly" {{ old('billing_cycle') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="quarterly" {{ old('billing_cycle') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                <option value="yearly" {{ old('billing_cycle') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                <option value="custom" {{ old('billing_cycle') == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                            @error('billing_cycle')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Subscription Amount (₹) <span class="required-mark">*</span></label>
                            <input type="number" name="subscription_amount" id="subscription_amount"
                                   class="form-control" min="0" step="0.01"
                                   value="{{ old('subscription_amount', '0.00') }}" required>
                            <div class="field-help">For standard cycles, the selected plan price is used.</div>
                            @error('subscription_amount')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Start Date <span class="required-mark">*</span></label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date', now()->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Expiry Date <span class="required-mark">*</span></label>
                            <input type="date" name="expiry_date" class="form-control"
                                   value="{{ old('expiry_date', now()->addMonth()->format('Y-m-d')) }}" required>
                            @error('expiry_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="assign-note">
                    <strong><i class="fas fa-info-circle mr-1"></i> Billing information</strong><br>
                    Monthly, quarterly and yearly amounts are taken from the selected plan.
                    For a custom billing cycle, enter the agreed amount manually.
                </div>
            </div>
        </div>

        <div class="assign-card">
            <div class="assign-card-header">
                <div class="section-icon">
                    <i class="fas fa-toggle-on"></i>
                </div>
                <div>
                    <h5>Subscription & Payment Status</h5>
                    <p>Set the current subscription status separately from its payment status.</p>
                </div>
            </div>

            <div class="assign-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Subscription Status <span class="required-mark">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Payment Status <span class="required-mark">*</span></label>
                            <select name="payment_status" class="form-select" required>
                                <option value="pending" {{ old('payment_status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partially_paid" {{ old('payment_status') == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                                <option value="overdue" {{ old('payment_status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            @error('payment_status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label>Internal Remarks</label>
                    <textarea name="remarks" class="form-control"
                              placeholder="Add subscription notes, agreement details or internal remarks...">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="assign-actions">
                <a href="{{ route('super-admin.subscriptions.records.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Subscriptions
                </a>

                <button type="submit" class="btn-assign">
                    <i class="fas fa-check-circle mr-1"></i> Assign Subscription
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const planSelect = document.getElementById('subscription_plan_id');
    const cycleSelect = document.getElementById('billing_cycle');
    const amountInput = document.getElementById('subscription_amount');
    const summary = document.getElementById('planSummary');

    function updatePlanSummary() {
        const option = planSelect.options[planSelect.selectedIndex];

        if (!option || !option.value) {
            summary.style.display = 'none';
            return;
        }

        summary.style.display = 'block';

        document.getElementById('summaryMonthly').textContent = '₹' + Number(option.dataset.monthly).toFixed(2);
        document.getElementById('summaryQuarterly').textContent = '₹' + Number(option.dataset.quarterly).toFixed(2);
        document.getElementById('summaryYearly').textContent = '₹' + Number(option.dataset.yearly).toFixed(2);
        document.getElementById('summaryUsers').textContent = option.dataset.users;
        document.getElementById('summaryBranches').textContent = option.dataset.branches;

        updateAmount();
    }

    function updateAmount() {
        const option = planSelect.options[planSelect.selectedIndex];
        const cycle = cycleSelect.value;

        if (!option || !option.value || cycle === 'custom' || !cycle) {
            return;
        }

        const prices = {
            monthly: option.dataset.monthly,
            quarterly: option.dataset.quarterly,
            yearly: option.dataset.yearly
        };

        if (prices[cycle] !== undefined) {
            amountInput.value = Number(prices[cycle]).toFixed(2);
        }
    }

    planSelect.addEventListener('change', updatePlanSummary);
    cycleSelect.addEventListener('change', updateAmount);

    updatePlanSummary();
});
</script>

@endsection
