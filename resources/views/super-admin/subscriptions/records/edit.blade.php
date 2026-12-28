@extends('super-admin.layouts.app')

@section('title', 'Edit Subscription')
@section('page-heading', 'Edit Subscription')
@section('page-description', 'Update company subscription, billing details and access period.')

@section('content')

<style>
    .edit-sub-page {
        --primary: #255267;
        --dark: #1C4152;
        --secondary: #2E6178;
        --accent: #CFE6F4;
        --soft: #EEF6FB;
        --text: #16374F;
        --muted: #5B7586;
        --line: #DBE8F0;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
    }

    .edit-sub-page * {
        box-sizing: border-box;
    }

    .edit-hero {
        background: linear-gradient(120deg, #1C4152 0%, #255267 55%, #2E6178 100%);
        border-radius: 17px;
        padding: 27px 30px;
        margin-bottom: 23px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        position: relative;
        overflow: hidden;
    }

    .edit-hero::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: 65px;
        top: -105px;
        pointer-events: none;
    }

    .edit-hero-content {
        position: relative;
        z-index: 1;
    }

    .edit-hero h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 6px;
        letter-spacing: -.3px;
    }

    .edit-hero p {
        margin: 0;
        font-size: 13px;
        color: #DCECF5;
    }

    .record-reference {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.10);
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
    }

    .edit-hero-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.13);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 16px;
        font-size: 24px;
        position: relative;
        z-index: 1;
    }

    .edit-alert {
        border-radius: 11px;
        padding: 14px 17px;
        margin-bottom: 20px;
        font-size: 12px;
        border: 1px solid #F0D3D1;
        background: #FFF6F5;
        color: #A33D38;
    }

    .edit-alert ul {
        padding-left: 19px;
    }

    .edit-card {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 3px 13px rgba(28,65,82,.035);
    }

    .edit-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px 23px;
        border-bottom: 1px solid var(--line);
        background: #FCFEFF;
    }

    .section-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--soft);
        color: var(--primary);
        font-size: 15px;
    }

    .section-heading h5 {
        font-family: 'Outfit', sans-serif;
        color: var(--text);
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .section-heading p {
        color: var(--muted);
        font-size: 11.5px;
        margin: 0;
    }

    .edit-card-body {
        padding: 23px;
    }

    .edit-group {
        margin-bottom: 20px;
    }

    .edit-sub-page label {
        display: block;
        color: var(--text);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #C34C49;
    }

    .edit-sub-page .form-control,
    .edit-sub-page .form-select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        color: var(--text);
        background-color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px;
        box-shadow: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-sub-page .form-control:focus,
    .edit-sub-page .form-select:focus {
        border-color: #76A7C1;
        box-shadow: 0 0 0 3px rgba(46,97,120,.10);
        outline: none;
    }

    .edit-sub-page textarea.form-control {
        min-height: 105px;
        resize: vertical;
    }

    .field-help {
        color: var(--muted);
        font-size: 10.5px;
        margin-top: 6px;
        line-height: 1.5;
    }

    .error-text {
        color: #B5423F;
        font-size: 11px;
        margin-top: 5px;
    }

    .edit-summary {
        display: none;
        background: var(--soft);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 17px 18px;
        margin-top: 2px;
    }

    .summary-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 15px;
        color: var(--primary);
    }

    .summary-heading h6 {
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 700;
        margin: 0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 10px;
    }

    .summary-item {
        background: #fff;
        border: 1px solid #DCE9F1;
        border-radius: 9px;
        padding: 12px;
        min-width: 0;
    }

    .summary-item span {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-bottom: 6px;
    }

    .summary-item strong {
        display: block;
        color: var(--primary);
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .edit-note {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        background: #F5FAFD;
        border: 1px solid var(--line);
        border-radius: 11px;
        padding: 14px 16px;
        color: var(--muted);
        font-size: 11.5px;
        line-height: 1.7;
        margin-top: 3px;
    }

    .edit-note-icon {
        color: var(--secondary);
        font-size: 16px;
        margin-top: 2px;
    }

    .edit-note strong {
        display: block;
        color: var(--text);
        font-size: 12px;
        margin-bottom: 2px;
    }

    .edit-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 23px;
        border-top: 1px solid var(--line);
        background: #FAFCFE;
    }

    .btn-back,
    .btn-update {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 9px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all .2s;
        cursor: pointer;
    }

    .btn-back {
        background: #fff;
        border: 1px solid var(--line);
        color: var(--text) !important;
    }

    .btn-back:hover {
        background: var(--soft);
        border-color: #BBD5E4;
    }

    .btn-update {
        background: var(--primary);
        border: 1px solid var(--primary);
        color: #fff !important;
    }

    .btn-update:hover {
        background: var(--dark);
        border-color: var(--dark);
    }

    @media(max-width: 991px) {
        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 767px) {
        .edit-hero {
            padding: 22px 19px;
        }

        .edit-hero h2 {
            font-size: 20px;
        }

        .edit-hero-icon {
            width: 47px;
            height: 47px;
            font-size: 19px;
        }

        .edit-card-header {
            padding: 15px 17px;
        }

        .edit-card-body {
            padding: 18px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .edit-actions {
            flex-direction: column-reverse;
            align-items: stretch;
            padding: 16px;
        }

        .btn-back,
        .btn-update {
            width: 100%;
        }
    }
</style>

<div class="edit-sub-page">

    {{-- Page Hero --}}
    <div class="edit-hero">
        <div class="edit-hero-content">
            <h2>Edit Company Subscription</h2>
            <p>Manage the assigned plan, commercial terms and subscription validity.</p>

            <div class="record-reference">
                <i class="fas fa-hashtag"></i>
                Subscription Record #{{ $record->id }}
            </div>
        </div>

        <div class="edit-hero-icon">
            <i class="fas fa-file-invoice"></i>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="edit-alert">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super-admin.subscriptions.records.update', $record->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Company & Plan --}}
        <div class="edit-card">

            <div class="edit-card-header">
                <div class="section-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="section-heading">
                    <h5>Company & Plan Information</h5>
                    <p>Review or change the company and assigned subscription plan.</p>
                </div>
            </div>

            <div class="edit-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="edit-group">
                            <label>Company <span class="required-mark">*</span></label>

                            <select name="central_company_id" class="form-select" required>
                                <option value="">Select Company</option>

                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('central_company_id', $record->central_company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }} ({{ $company->company_code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('central_company_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="edit-group">
                            <label>Subscription Plan <span class="required-mark">*</span></label>

                            <select name="subscription_plan_id"
                                    id="subscription_plan_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Plan</option>

                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}"
                                        data-monthly="{{ $plan->monthly_price }}"
                                        data-quarterly="{{ $plan->quarterly_price }}"
                                        data-yearly="{{ $plan->yearly_price }}"
                                        data-users="{{ $plan->max_users }}"
                                        data-branches="{{ $plan->max_branches }}"
                                        {{ old('subscription_plan_id', $record->subscription_plan_id) == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->plan_name }} ({{ $plan->plan_code }})
                                    </option>
                                @endforeach

                            </select>

                            @error('subscription_plan_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- Selected Plan Summary --}}
                <div class="edit-summary" id="editSummary">

                    <div class="summary-heading">
                        <i class="fas fa-layer-group"></i>
                        <h6>Selected Plan Overview</h6>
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

        {{-- Billing Details --}}
        <div class="edit-card">

            <div class="edit-card-header">
                <div class="section-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="section-heading">
                    <h5>Billing & Subscription Period</h5>
                    <p>Update the billing cycle, subscription amount and validity dates.</p>
                </div>
            </div>

            <div class="edit-card-body">

                <div class="row">

                    <div class="col-md-4">
                        <div class="edit-group">
                            <label>Billing Cycle <span class="required-mark">*</span></label>

                            <select name="billing_cycle"
                                    id="billing_cycle"
                                    class="form-select"
                                    required>

                                <option value="">Select Billing Cycle</option>

                                <option value="monthly" {{ old('billing_cycle', $record->billing_cycle) == 'monthly' ? 'selected' : '' }}>Monthly</option>

                                <option value="quarterly" {{ old('billing_cycle', $record->billing_cycle) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>

                                <option value="yearly" {{ old('billing_cycle', $record->billing_cycle) == 'yearly' ? 'selected' : '' }}>Yearly</option>

                                <option value="custom" {{ old('billing_cycle', $record->billing_cycle) == 'custom' ? 'selected' : '' }}>Custom</option>

                            </select>

                            @error('billing_cycle')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="edit-group">
                            <label>Subscription Amount (₹) <span class="required-mark">*</span></label>

                            <input type="number"
                                   name="subscription_amount"
                                   id="subscription_amount"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('subscription_amount', $record->subscription_amount) }}"
                                   required>

                            <div class="field-help">
                                Standard billing cycles use the selected plan price.
                            </div>

                            @error('subscription_amount')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="edit-group">
                            <label>Start Date <span class="required-mark">*</span></label>

                            <input type="date"
                                   name="start_date"
                                   class="form-control"
                                   value="{{ old('start_date', $record->start_date?->format('Y-m-d')) }}"
                                   required>

                            @error('start_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="edit-group">
                            <label>Expiry Date <span class="required-mark">*</span></label>

                            <input type="date"
                                   name="expiry_date"
                                   class="form-control"
                                   value="{{ old('expiry_date', $record->expiry_date?->format('Y-m-d')) }}"
                                   required>

                            @error('expiry_date')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="edit-note">
                    <div class="edit-note-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <strong>Commercial Update</strong>
                        Changing the plan or billing cycle may change the subscription amount.
                        Existing payment records are kept separately and are not automatically modified.
                    </div>
                </div>

            </div>
        </div>

        {{-- Status & Remarks --}}
        <div class="edit-card">

            <div class="edit-card-header">
                <div class="section-icon">
                    <i class="fas fa-toggle-on"></i>
                </div>
                <div class="section-heading">
                    <h5>Status & Internal Notes</h5>
                    <p>Maintain subscription status and payment tracking independently.</p>
                </div>
            </div>

            <div class="edit-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="edit-group">
                            <label>Subscription Status <span class="required-mark">*</span></label>

                            <select name="status" class="form-select" required>

                                <option value="active" {{ old('status', $record->status) == 'active' ? 'selected' : '' }}>Active</option>

                                <option value="suspended" {{ old('status', $record->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>

                                <option value="expired" {{ old('status', $record->status) == 'expired' ? 'selected' : '' }}>Expired</option>

                                <option value="cancelled" {{ old('status', $record->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>

                            </select>

                            @error('status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="edit-group">
                            <label>Payment Status <span class="required-mark">*</span></label>

                            <select name="payment_status" class="form-select" required>

                                <option value="pending" {{ old('payment_status', $record->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>

                                <option value="paid" {{ old('payment_status', $record->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>

                                <option value="partially_paid" {{ old('payment_status', $record->payment_status) == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>

                                <option value="overdue" {{ old('payment_status', $record->payment_status) == 'overdue' ? 'selected' : '' }}>Overdue</option>

                            </select>

                            @error('payment_status')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="edit-group mb-0">
                    <label>Internal Remarks</label>

                    <textarea name="remarks"
                              class="form-control"
                              placeholder="Add subscription notes or agreement details...">{{ old('remarks', $record->remarks) }}</textarea>

                    @error('remarks')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="edit-actions">

                <a href="{{ route('super-admin.subscriptions.records.index') }}"
                   class="btn-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to Subscriptions
                </a>

                <button type="submit" class="btn-update">
                    <i class="fas fa-save"></i>
                    Save Changes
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
    const summary = document.getElementById('editSummary');

    function updatePlanSummary() {

        const option = planSelect.options[planSelect.selectedIndex];

        if (!option || !option.value) {
            summary.style.display = 'none';
            return;
        }

        summary.style.display = 'block';

        document.getElementById('summaryMonthly').textContent =
            '₹' + Number(option.dataset.monthly || 0).toFixed(2);

        document.getElementById('summaryQuarterly').textContent =
            '₹' + Number(option.dataset.quarterly || 0).toFixed(2);

        document.getElementById('summaryYearly').textContent =
            '₹' + Number(option.dataset.yearly || 0).toFixed(2);

        document.getElementById('summaryUsers').textContent =
            option.dataset.users || '—';

        document.getElementById('summaryBranches').textContent =
            option.dataset.branches || '—';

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
            amountInput.value = Number(prices[cycle] || 0).toFixed(2);
        }
    }

    planSelect.addEventListener('change', updatePlanSummary);
    cycleSelect.addEventListener('change', updateAmount);

    updatePlanSummary();

});
</script>

@endsection
