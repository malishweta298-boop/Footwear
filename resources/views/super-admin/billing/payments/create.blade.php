
@extends('super-admin.layouts.app')

@section('title', 'Record Payment')
@section('page-heading', 'Record Payment')
@section('page-description', 'Create and manage subscription payment records.')

@section('content')

@php
    $currency = optional(\App\Models\PlatformSetting::first())->currency ?? 'INR';

    $currencySymbols = [
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
    ];

    $symbol = $currencySymbols[$currency] ?? $currency . ' ';
@endphp

<style>
    .payment-form-page {
        color: #12294A;
        font-family: 'DM Sans', sans-serif;
    }

    .payment-form-page * {
        box-sizing: border-box;
    }

    /* Page header */
    .payment-page-header {
        background: linear-gradient(115deg, #12294A, #24507F);
        border-radius: 12px;
        padding: 25px 28px;
        color: #fff;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .payment-page-header h3 {
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .payment-page-header p {
        color: #DCE8F4;
        font-size: 13px;
        margin: 0;
    }

    .payment-header-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 10px;
        background: rgba(255,255,255,.13);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .payment-back-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #fff !important;
        border: 1px solid rgba(255,255,255,.35);
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none !important;
    }

    .payment-back-link:hover {
        background: rgba(255,255,255,.12);
    }

    /* Layout */
    .payment-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 20px;
        align-items: start;
    }

    .payment-section {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 11px;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(18,41,74,.035);
    }

    .payment-section-header {
        padding: 17px 21px;
        border-bottom: 1px solid #E5EDF6;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .payment-section-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #EEF4FB;
        color: #24507F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .payment-section-header h5 {
        font-size: 14px;
        font-weight: 700;
        color: #12294A;
        margin: 0 0 3px;
    }

    .payment-section-header p {
        font-size: 11px;
        color: #71839A;
        margin: 0;
    }

    .payment-section-body {
        padding: 22px;
    }

    /* Form fields */
    .payment-form-page .form-group {
        margin-bottom: 19px;
    }

    .payment-form-page label {
        display: block;
        color: #17375C;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .payment-form-page .required {
        color: #D04444;
    }

    .payment-form-page .form-control {
        min-height: 43px;
        border: 1px solid #CBD9E9;
        border-radius: 7px;
        color: #12294A;
        font-size: 13px;
        padding: 9px 12px;
        box-shadow: none;
    }

    .payment-form-page textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .payment-form-page .form-control:focus {
        border-color: #3F73AD;
        box-shadow: 0 0 0 3px rgba(63,115,173,.10);
    }

    .payment-form-page .form-control::placeholder {
        color: #9AAABD;
        font-size: 12px;
    }

    .field-help {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: #8292A7;
        line-height: 1.5;
    }

    .payment-input-group {
        display: flex;
    }

    .payment-input-group .input-prefix {
        min-width: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F2F6FB;
        border: 1px solid #CBD9E9;
        border-right: 0;
        border-radius: 7px 0 0 7px;
        color: #24507F;
        font-weight: 700;
        font-size: 13px;
    }

    .payment-input-group .form-control {
        border-radius: 0 7px 7px 0;
    }

    /* Subscription summary */
    .subscription-summary {
        background: #F7FAFE;
        border: 1px solid #DCE8F4;
        border-radius: 9px;
        padding: 17px;
        display: none;
        margin-top: 17px;
    }

    .summary-heading {
        font-size: 12px;
        font-weight: 700;
        color: #24507F;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #DCE8F4;
    }

    .summary-item {
        margin-bottom: 13px;
    }

    .summary-item:last-child {
        margin-bottom: 0;
    }

    .summary-label {
        display: block;
        font-size: 10px;
        color: #788BA3;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: .35px;
        font-weight: 600;
    }

    .summary-value {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #12294A;
        overflow-wrap: anywhere;
    }

    .summary-amount {
        font-size: 19px;
        color: #17375C;
    }

    .summary-status {
        display: inline-block;
        background: #E8F1FA;
        color: #24507F;
        padding: 4px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
    }

    /* Right panel */
    .payment-side-card {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 11px;
        padding: 19px;
        margin-bottom: 17px;
        box-shadow: 0 3px 12px rgba(18,41,74,.035);
    }

    .payment-side-card h6 {
        color: #12294A;
        font-size: 13px;
        font-weight: 700;
        margin: 0 0 15px;
    }

    .payment-status-box {
        border: 1px solid #F1DCA9;
        background: #FFF9EA;
        border-radius: 8px;
        padding: 13px;
    }

    .payment-status-label {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #8A641B;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .payment-status-box p {
        color: #816A3B;
        font-size: 11px;
        line-height: 1.6;
        margin: 0;
    }

    .payment-guideline {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
    }

    .payment-guideline:last-child {
        margin-bottom: 0;
    }

    .payment-guideline i {
        color: #3F73AD;
        font-size: 13px;
        margin-top: 3px;
    }

    .payment-guideline strong {
        display: block;
        color: #17375C;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .payment-guideline span {
        display: block;
        color: #7A8CA2;
        font-size: 10px;
        line-height: 1.5;
    }

    /* Footer actions */
    .payment-form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 17px 20px;
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 10px;
        margin-top: 3px;
    }

    .btn-payment-primary {
        background: #17375C;
        border: 1px solid #17375C;
        color: #fff !important;
        border-radius: 7px;
        padding: 10px 19px;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-payment-primary:hover {
        background: #24507F;
        border-color: #24507F;
    }

    .btn-payment-primary:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .btn-payment-secondary {
        background: #fff;
        border: 1px solid #CBD9E9;
        color: #24507F !important;
        border-radius: 7px;
        padding: 10px 17px;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-payment-secondary:hover {
        background: #F2F6FB;
    }

    .payment-alert {
        border-radius: 8px;
        font-size: 12px;
        margin-bottom: 18px;
    }

    @media (max-width: 991px) {
        .payment-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575px) {
        .payment-page-header {
            padding: 19px;
            flex-wrap: wrap;
        }

        .payment-section-body {
            padding: 17px;
        }

        .payment-form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .payment-form-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="payment-form-page">

    {{-- Page Header --}}
    <div class="payment-page-header">
        <div class="d-flex align-items-center" style="gap:15px;">
            <div class="payment-header-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>

            <div>
                <h3>Record Subscription Payment</h3>
                <p>Create a payment record for an existing company subscription.</p>
            </div>
        </div>

        <a href="{{ route('super-admin.billing.payments.index') }}"
           class="payment-back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Payments
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger payment-alert">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please correct the following errors:</strong>
            <ul class="mb-0 mt-2 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super-admin.billing.payments.store') }}"
          method="POST"
          autocomplete="off">
        @csrf

        <div class="payment-layout">

            {{-- LEFT: MAIN FORM --}}
            <div>

                {{-- Subscription Information --}}
                <div class="payment-section">

                    <div class="payment-section-header">
                        <div class="payment-section-icon">
                            <i class="fas fa-building"></i>
                        </div>

                        <div>
                            <h5>Subscription Information</h5>
                            <p>Select the company subscription against which payment is being recorded.</p>
                        </div>
                    </div>

                    <div class="payment-section-body">

                        <div class="form-group mb-0">
                            <label for="company_subscription_id">
                                Company Subscription <span class="required">*</span>
                            </label>

                            <select name="company_subscription_id"
                                    id="company_subscription_id"
                                    class="form-control @error('company_subscription_id') is-invalid @enderror"
                                    required>
                                <option value="">Select a company subscription</option>

                                @foreach ($subscriptions as $subscription)
                                    <option value="{{ $subscription->id }}"
                                        data-company="{{ $subscription->company->company_name ?? 'N/A' }}"
                                        data-plan="{{ $subscription->plan->plan_name ?? 'N/A' }}"
                                        data-cycle="{{ ucfirst($subscription->billing_cycle) }}"
                                        data-amount="{{ number_format((float) $subscription->subscription_amount, 2, '.', '') }}"
                                        data-status="{{ ucfirst($subscription->status) }}"
                                        data-payment="{{ ucfirst(str_replace('_', ' ', $subscription->payment_status)) }}"
                                        {{ old('company_subscription_id') == $subscription->id ? 'selected' : '' }}>

                                        {{ $subscription->company->company_name ?? 'Unknown Company' }}
                                        — {{ $subscription->plan->plan_name ?? 'Unknown Plan' }}
                                        ({{ ucfirst($subscription->billing_cycle) }})
                                    </option>
                                @endforeach
                            </select>

                            @error('company_subscription_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="field-help">
                                Select the subscription for which this payment is received.
                            </small>
                        </div>

                    </div>
                </div>

                {{-- Payment Details --}}
                <div class="payment-section">

                    <div class="payment-section-header">
                        <div class="payment-section-icon">
                            <i class="fas fa-receipt"></i>
                        </div>

                        <div>
                            <h5>Payment Details</h5>
                            <p>Enter the received amount and transaction information.</p>
                        </div>
                    </div>

                    <div class="payment-section-body">

                        <div class="row">

                            {{-- Amount --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">
                                        Payment Amount <span class="required">*</span>
                                    </label>

                                    <div class="payment-input-group">
                                        <span class="input-prefix">{{ $symbol }}</span>

                                        <input type="number"
                                               name="amount"
                                               id="amount"
                                               class="form-control @error('amount') is-invalid @enderror"
                                               step="0.01"
                                               min="0.01"
                                               value="{{ old('amount') }}"
                                               placeholder="0.00"
                                               required>
                                    </div>

                                    @error('amount')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror

                                    <small class="field-help">
                                        Enter the actual amount received.
                                    </small>
                                </div>
                            </div>

                            {{-- Payment Date --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_date">Payment Date</label>

                                    <input type="date"
                                           name="payment_date"
                                           id="payment_date"
                                           class="form-control @error('payment_date') is-invalid @enderror"
                                           value="{{ old('payment_date', date('Y-m-d')) }}">

                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="field-help">
                                        Date on which the payment was received.
                                    </small>
                                </div>
                            </div>

                            {{-- Payment Method --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">
                                        Payment Method <span class="required">*</span>
                                    </label>

                                    <select name="payment_method"
                                            id="payment_method"
                                            class="form-control @error('payment_method') is-invalid @enderror"
                                            required>
                                        <option value="">Select payment method</option>

                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="upi" {{ old('payment_method') == 'upi' ? 'selected' : '' }}>UPI</option>
                                        <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                        <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>

                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Transaction ID --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="transaction_id">Transaction ID / Reference</label>

                                    <input type="text"
                                           name="transaction_id"
                                           id="transaction_id"
                                           class="form-control @error('transaction_id') is-invalid @enderror"
                                           value="{{ old('transaction_id') }}"
                                           placeholder="Enter transaction reference"
                                           maxlength="255">

                                    @error('transaction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="field-help">
                                        Enter the UTR, UPI reference, cheque number or other reference, if available.
                                    </small>
                                </div>
                            </div>

                            {{-- Remarks --}}
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <label for="remarks">Payment Remarks</label>

                                    <textarea name="remarks"
                                              id="remarks"
                                              class="form-control @error('remarks') is-invalid @enderror"
                                              rows="4"
                                              maxlength="5000"
                                              placeholder="Add payment notes or verification-related information...">{{ old('remarks') }}</textarea>

                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            {{-- RIGHT: SUMMARY AND GUIDANCE --}}
            <div>

                {{-- Subscription Summary --}}
                <div class="payment-side-card">

                    <h6>
                        <i class="fas fa-clipboard-list mr-2" style="color:#3F73AD;"></i>
                        Subscription Summary
                    </h6>

                    <div id="subscriptionEmpty" class="text-center py-4">
                        <i class="fas fa-building"
                           style="font-size:27px;color:#B9CBE0;margin-bottom:12px;"></i>

                        <p class="mb-0" style="font-size:11px;color:#8292A7;line-height:1.6;">
                            Select a company subscription to view its details here.
                        </p>
                    </div>

                    <div class="subscription-summary" id="subscriptionSummary">

                        <div class="summary-heading">
                            SELECTED SUBSCRIPTION
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Company</span>
                            <span class="summary-value" id="summaryCompany">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Subscription Plan</span>
                            <span class="summary-value" id="summaryPlan">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Billing Cycle</span>
                            <span class="summary-value" id="summaryCycle">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Subscription Amount</span>
                            <span class="summary-value summary-amount" id="summaryAmount">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Subscription Status</span>
                            <span class="summary-status" id="summaryStatus">-</span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Current Payment Status</span>
                            <span class="summary-value" id="summaryPaymentStatus">-</span>
                        </div>

                    </div>
                </div>

                {{-- Payment Status --}}
                <div class="payment-side-card">

                    <h6>
                        <i class="fas fa-shield-alt mr-2" style="color:#3F73AD;"></i>
                        Payment Verification
                    </h6>

                    <div class="payment-status-box">
                        <div class="payment-status-label">
                            <i class="fas fa-clock"></i>
                            Pending Verification
                        </div>

                        <p>
                            The payment will be saved with Pending status.
                            Verify the transaction before marking it as Completed.
                        </p>
                    </div>

                </div>

                {{-- Guidelines --}}
                <div class="payment-side-card">

                    <h6>
                        <i class="fas fa-info-circle mr-2" style="color:#3F73AD;"></i>
                        Important Information
                    </h6>

                    <div class="payment-guideline">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Accurate Amount</strong>
                            <span>Record only the amount actually received.</span>
                        </div>
                    </div>

                    <div class="payment-guideline">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Transaction Reference</strong>
                            <span>Provide a reference number whenever available.</span>
                        </div>
                    </div>

                    <div class="payment-guideline">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Manual Verification</strong>
                            <span>Confirm the payment before changing its status.</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="payment-form-footer">

            <a href="{{ route('super-admin.billing.payments.index') }}"
               class="btn btn-payment-secondary">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-payment-primary"
                    {{ $subscriptions->isEmpty() ? 'disabled' : '' }}>
                <i class="fas fa-save mr-1"></i>
                Save Payment
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const subscriptionSelect = document.getElementById('company_subscription_id');
    const summary = document.getElementById('subscriptionSummary');
    const emptyState = document.getElementById('subscriptionEmpty');

    const currencySymbol = @json($symbol);

    function updateSubscriptionSummary() {

        const selected = subscriptionSelect.options[subscriptionSelect.selectedIndex];

        if (!selected || !selected.value) {
            summary.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        document.getElementById('summaryCompany').textContent =
            selected.dataset.company || '-';

        document.getElementById('summaryPlan').textContent =
            selected.dataset.plan || '-';

        document.getElementById('summaryCycle').textContent =
            selected.dataset.cycle || '-';

        const amount = parseFloat(selected.dataset.amount || 0);

        document.getElementById('summaryAmount').textContent =
            currencySymbol + amount.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

        document.getElementById('summaryStatus').textContent =
            selected.dataset.status || '-';

        document.getElementById('summaryPaymentStatus').textContent =
            selected.dataset.payment || '-';

        emptyState.style.display = 'none';
        summary.style.display = 'block';
    }

    subscriptionSelect.addEventListener('change', updateSubscriptionSummary);

    updateSubscriptionSummary();

});
</script>

@endsection
