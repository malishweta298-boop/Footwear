
@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
<style>
    .customer-page {
        color: #12294A;
    }
    .customer-card {
        background: #fff;
        border: 1px solid #DCE8F4;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(18, 41, 74, .05);
    }
    .customer-card h5 {
        color: #17375C;
        font-weight: 700;
        margin-bottom: 20px;
    }
    .customer-page .form-label {
        color: #17375C;
        font-weight: 600;
        font-size: 14px;
    }
    .customer-page .form-control,
    .customer-page .form-select {
        border: 1px solid #DCE8F4;
        border-radius: 10px;
        padding: 11px 13px;
    }
    .customer-page .form-control:focus,
    .customer-page .form-select:focus {
        border-color: #3F73AD;
        box-shadow: 0 0 0 3px rgba(63,115,173,.12);
    }
    .customer-heading {
        font-weight: 800;
        color: #12294A;
    }
    .customer-subtitle {
        color: #5F7592;
    }
    .btn-customer {
        background: #24507F;
        color: #fff;
        border: 0;
        border-radius: 25px;
        padding: 11px 25px;
        font-weight: 600;
    }
    .btn-customer:hover {
        background: #17375C;
        color: #fff;
    }
    .btn-back {
        border: 1px solid #DCE8F4;
        color: #24507F;
        border-radius: 25px;
        padding: 9px 20px;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-back:hover {
        background: #EEF4FB;
        color: #17375C;
    }
</style>

<div class="customer-page">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="customer-heading mb-1">Edit Customer</h3>
            <p class="customer-subtitle mb-0">
                Update customer information and account details.
            </p>
        </div>
        <a href="{{ route('customers.index') }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Back to Customers
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="customer-card">
            <h5><i class="fas fa-user me-2"></i>Basic Information</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Customer Code</label>
                    <input type="text" name="customer_code"
                           class="form-control"
                           value="{{ old('customer_code', $customer->customer_code) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Customer Name *</label>
                    <input type="text" name="customer_name"
                           class="form-control"
                           value="{{ old('customer_name', $customer->customer_name) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Customer Type *</label>
                    <select name="customer_type" class="form-select" required>
                        <option value="retail" {{ old('customer_type', $customer->customer_type) == 'retail' ? 'selected' : '' }}>Retail</option>
                        <option value="wholesale" {{ old('customer_type', $customer->customer_type) == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $customer->email) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $customer->phone) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Alternate Phone</label>
                    <input type="text" name="alternate_phone" class="form-control"
                           value="{{ old('alternate_phone', $customer->alternate_phone) }}">
                </div>
            </div>
        </div>

        <div class="customer-card">
            <h5><i class="fas fa-file-invoice me-2"></i>Tax Information</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">GSTIN</label>
                    <input type="text" name="gst_number" class="form-control"
                           value="{{ old('gst_number', $customer->gst_number) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">PAN Number</label>
                    <input type="text" name="pan_number" class="form-control"
                           value="{{ old('pan_number', $customer->pan_number) }}">
                </div>
            </div>
        </div>

        <div class="customer-card">
            <h5><i class="fas fa-map-marker-alt me-2"></i>Address Information</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Billing Address</label>
                    <textarea name="billing_address" class="form-control" rows="3">{{ old('billing_address', $customer->billing_address) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="shipping_address" class="form-control" rows="3">{{ old('shipping_address', $customer->shipping_address) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', $customer->city) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control"
                           value="{{ old('state', $customer->state) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Pincode</label>
                    <input type="text" name="pincode" class="form-control"
                           value="{{ old('pincode', $customer->pincode) }}">
                </div>
            </div>
        </div>

        <div class="customer-card">
            <h5><i class="fas fa-wallet me-2"></i>Account Information</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Credit Limit</label>
                    <input type="number" step="0.01" min="0"
                           name="credit_limit" class="form-control"
                           value="{{ old('credit_limit', $customer->credit_limit) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Opening Balance</label>
                    <input type="number" step="0.01" min="0"
                           name="opening_balance" class="form-control"
                           value="{{ old('opening_balance', $customer->opening_balance) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $customer->notes) }}</textarea>
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1"
                               class="form-check-input" id="is_active"
                               {{ old('is_active', $customer->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Active Customer
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('customers.index') }}" class="btn-back">Cancel</a>
            <button type="submit" class="btn-customer">
                <i class="fas fa-save me-2"></i>Update Customer
            </button>
        </div>
    </form>
</div>
@endsection
