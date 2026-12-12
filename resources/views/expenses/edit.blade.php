
@extends('layouts.admin')

@section('title', 'Edit Expense')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD;
        --sky:#8DB2DA; --sky-lt:#DCE8F4; --mist:#EEF4FB;
        --muted:#5F7592; --line:rgba(141,178,218,.35);
        --bad:#C0524F;
        font-family:'DM Sans',sans-serif; color:var(--navy-2);
    }
    .zap-ui .zap-hero {
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;
        padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4,#A9C5E6);
    }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:58px; height:58px; display:grid; place-items:center; flex:none;
        border-radius:19px; background:#fff; color:var(--blue); font-size:1.45rem;
    }
    .zap-ui .zap-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zap-page-title { margin:0 0 3px; font:700 1.8rem 'Outfit',sans-serif; color:var(--navy); }
    .zap-ui .zap-page-sub { margin:0; color:#34527A; font-size:13.5px; }
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 21px; border:0; border-radius:999px;
        font:700 13.5px 'DM Sans',sans-serif; text-decoration:none; cursor:pointer;
    }
    .zap-ui .is-primary { color:#fff; background:linear-gradient(145deg,var(--blue),var(--royal)); }
    .zap-ui .is-ghost { color:var(--royal); background:var(--mist); border:1px solid var(--line); }
    .zap-ui .card {
        border:0; border-radius:25px; overflow:hidden; background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-body { padding:25px; }
    .zap-ui .section-title {
        display:flex; align-items:center; gap:10px; margin:0;
        font:700 1.05rem 'Outfit',sans-serif; color:var(--navy);
    }
    .zap-ui .section-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue);
    }
    .zap-ui .form-label { margin-bottom:7px; color:var(--navy-2); font-size:12.5px; font-weight:700; }
    .zap-ui .form-control,.zap-ui .form-select {
        min-height:43px; padding:10px 13px; border:1px solid var(--line);
        border-radius:12px; background:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui textarea.form-control { min-height:95px; }
    .zap-ui .form-control:focus,.zap-ui .form-select:focus {
        border-color:var(--blue); background:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.17);
    }
    .zap-ui .form-text { color:var(--muted); font-size:11.5px; }
    .zap-ui .required { color:var(--bad); }
    .zap-ui .zap-total {
        display:flex; justify-content:space-between; align-items:center; gap:12px;
        padding:17px 20px; border:1px solid var(--line); border-radius:16px; background:var(--mist);
    }
    .zap-ui .zap-total-label { font-size:13px; font-weight:700; color:var(--muted); }
    .zap-ui .zap-total-value { font:700 1.45rem 'Outfit',sans-serif; color:var(--navy); }
    .zap-ui .alert { border:0; border-radius:15px; }
    @media(max-width:575px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-body { padding:18px; }
    }
</style>

<div class="container-fluid zap-ui">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-pen-to-square"></i></div>
            <div>
                <p class="zap-crumb">Finance / Expenses / Edit</p>
                <h3 class="zap-page-title">Edit Expense</h3>
                <p class="zap-page-sub">Update draft expense {{ $expense->expense_number }}.</p>
            </div>
        </div>

        <a href="{{ route('expenses.show', $expense) }}" class="zap-btn is-ghost">
            <i class="fas fa-arrow-left"></i> Back to Details
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('expenses.update', $expense) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="section-title">
                    <span class="section-ico"><i class="fas fa-file-invoice"></i></span>
                    Expense Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Branch <span class="required">*</span></label>
                        <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)old('branch_id', $expense->branch_id) === (string)$branch->id)>
                                    {{ $branch->branch_name }} ({{ $branch->branch_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Expense Category <span class="required">*</span></label>
                        <select name="expense_category_id" class="form-select @error('expense_category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string)old('expense_category_id', $expense->expense_category_id) === (string)$category->id)>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('expense_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Expense Date <span class="required">*</span></label>
                        <input type="date" name="expense_date"
                               class="form-control @error('expense_date') is-invalid @enderror"
                               value="{{ old('expense_date', $expense->expense_date?->format('Y-m-d')) }}" required>
                        @error('expense_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-6">
                        <label class="form-label">Expense Title <span class="required">*</span></label>
                        <input type="text" name="expense_title"
                               class="form-control @error('expense_title') is-invalid @enderror"
                               value="{{ old('expense_title', $expense->expense_title) }}"
                               placeholder="e.g. Shop electricity bill" maxlength="255" required>
                        @error('expense_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-6">
                        <label class="form-label">Reference Number</label>
                        <input type="text" name="reference_number"
                               class="form-control @error('reference_number') is-invalid @enderror"
                               value="{{ old('reference_number', $expense->reference_number) }}"
                               placeholder="Bill number / transaction ID">
                        @error('reference_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter additional expense details">{{ old('description', $expense->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="section-title">
                    <span class="section-ico"><i class="fas fa-money-bill-wave"></i></span>
                    Amount and Payment Details
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-4">

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Amount (₹) <span class="required">*</span></label>
                        <input type="number" name="amount" id="expenseAmount" step="0.01" min="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount', $expense->amount) }}" placeholder="0.00" required>
                        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Tax Amount (₹)</label>
                        <input type="number" name="tax_amount" id="expenseTax" step="0.01" min="0"
                               class="form-control @error('tax_amount') is-invalid @enderror"
                               value="{{ old('tax_amount', $expense->tax_amount) }}" placeholder="0.00">
                        @error('tax_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <label class="form-label">Payment Method <span class="required">*</span></label>
                        <select name="payment_method" id="paymentMethod"
                                class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="cash" @selected(old('payment_method', $expense->payment_method) === 'cash')>Cash</option>
                            <option value="bank" @selected(old('payment_method', $expense->payment_method) === 'bank')>Bank Transfer</option>
                            <option value="upi" @selected(old('payment_method', $expense->payment_method) === 'upi')>UPI</option>
                            <option value="cheque" @selected(old('payment_method', $expense->payment_method) === 'cheque')>Cheque</option>
                            <option value="other" @selected(old('payment_method', $expense->payment_method) === 'other')>Other</option>
                        </select>
                        @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-lg-6" id="bankAccountField">
                        <label class="form-label">Bank Account <span class="required">*</span></label>
                        <select name="bank_account_id" id="bankAccount"
                                class="form-select @error('bank_account_id') is-invalid @enderror">
                            <option value="">Select Bank Account</option>
                            @foreach($bankAccounts as $account)
                                <option value="{{ $account->id }}"
                                    @selected((string)old('bank_account_id', $expense->bank_account_id) === (string)$account->id)>
                                    {{ $account->account_name }} - {{ $account->bank_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('bank_account_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if($bankAccounts->isEmpty())
                            <div class="form-text">No active bank accounts are available.</div>
                        @endif
                    </div>

                    <div class="col-lg-6">
                        <label class="form-label">Replace Attachment</label>
                        <input type="file" name="attachment"
                               class="form-control @error('attachment') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text">
                            Leave blank to keep the existing attachment. JPG, PNG or PDF; maximum 2 MB.
                        </div>
                        @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        @if($expense->attachment)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $expense->attachment) }}" target="_blank" rel="noopener">
                                    <i class="fas fa-paperclip"></i> View Current Attachment
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <div class="zap-total">
                            <div>
                                <div class="zap-total-label">Total Expense Amount</div>
                                <div class="form-text">Amount + Tax Amount</div>
                            </div>
                            <div class="zap-total-value" id="expenseTotal">₹0.00</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end flex-wrap gap-2 mb-4">
            <a href="{{ route('expenses.show', $expense) }}" class="zap-btn is-ghost">
                Cancel
            </a>
            <button type="submit" class="zap-btn is-primary">
                <i class="fas fa-save"></i> Update Expense
            </button>
        </div>

    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const amount = document.getElementById('expenseAmount');
        const tax = document.getElementById('expenseTax');
        const total = document.getElementById('expenseTotal');
        const method = document.getElementById('paymentMethod');
        const bankField = document.getElementById('bankAccountField');
        const bankAccount = document.getElementById('bankAccount');

        function updateTotal() {
            const amountValue = parseFloat(amount.value) || 0;
            const taxValue = parseFloat(tax.value) || 0;

            total.textContent = '₹' + (amountValue + taxValue).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function toggleBankAccount() {
            const isBank = method.value === 'bank';
            bankField.style.display = isBank ? '' : 'none';
            bankAccount.required = isBank;
            if (!isBank) bankAccount.value = '';
        }

        amount.addEventListener('input', updateTotal);
        tax.addEventListener('input', updateTotal);
        method.addEventListener('change', toggleBankAccount);

        updateTotal();
        toggleBankAccount();
    });
</script>

@endsection
