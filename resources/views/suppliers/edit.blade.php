
@extends('layouts.admin')

@section('title', 'Edit Supplier')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#12294A;">Edit Supplier</h3>
            <p class="text-muted mb-0">Update supplier information and account details.</p>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Back to Suppliers
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <style>
        .supplier-form-card {
            background:#fff;
            border:1px solid #DCE8F4;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(18,41,74,.05);
            margin-bottom:22px;
            overflow:hidden;
        }
        .supplier-form-header {
            padding:17px 22px;
            background:#F7FAFE;
            border-bottom:1px solid #DCE8F4;
            color:#12294A;
            font-weight:700;
        }
        .supplier-form-body {
            padding:24px;
        }
        .supplier-label {
            color:#17375C;
            font-size:13px;
            font-weight:700;
            margin-bottom:7px;
        }
        .supplier-control {
            border:1px solid #DCE8F4;
            border-radius:11px;
            padding:11px 13px;
        }
        .supplier-control:focus {
            border-color:#3F73AD;
            box-shadow:0 0 0 3px rgba(63,115,173,.12);
        }
        .supplier-help {
            color:#5F7592;
            font-size:12px;
            margin-top:5px;
        }
        .supplier-required {
            color:#dc3545;
        }
        .supplier-section-icon {
            color:#3F73AD;
            margin-right:9px;
        }
    </style>

    <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}">
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="supplier-form-card">
            <div class="supplier-form-header">
                <i class="fas fa-building supplier-section-icon"></i>Basic Information
            </div>

            <div class="supplier-form-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="supplier-label">Supplier Code <span class="supplier-required">*</span></label>
                        <input type="text" name="supplier_code"
                               class="form-control supplier-control"
                               value="{{ old('supplier_code', $supplier->supplier_code) }}" required>
                    </div>

                    <div class="col-md-8">
                        <label class="supplier-label">Supplier Name <span class="supplier-required">*</span></label>
                        <input type="text" name="supplier_name"
                               class="form-control supplier-control"
                               value="{{ old('supplier_name', $supplier->supplier_name) }}"
                               placeholder="Enter supplier or company name" required>
                    </div>

                    <div class="col-md-4">
                        <label class="supplier-label">Contact Person</label>
                        <input type="text" name="contact_person"
                               class="form-control supplier-control"
                               value="{{ old('contact_person', $supplier->contact_person) }}"
                               placeholder="Contact person name">
                    </div>

                    <div class="col-md-4">
                        <label class="supplier-label">Email Address</label>
                        <input type="email" name="email"
                               class="form-control supplier-control"
                               value="{{ old('email', $supplier->email) }}"
                               placeholder="supplier@example.com">
                    </div>

                    <div class="col-md-4">
                        <label class="supplier-label">Phone Number</label>
                        <input type="text" name="phone"
                               class="form-control supplier-control"
                               value="{{ old('phone', $supplier->phone) }}"
                               placeholder="Primary phone number">
                    </div>

                    <div class="col-md-4">
                        <label class="supplier-label">Alternate Phone</label>
                        <input type="text" name="alternate_phone"
                               class="form-control supplier-control"
                               value="{{ old('alternate_phone', $supplier->alternate_phone) }}"
                               placeholder="Alternate phone number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Tax Information --}}
        <div class="supplier-form-card">
            <div class="supplier-form-header">
                <i class="fas fa-file-invoice supplier-section-icon"></i>Tax Information
            </div>

            <div class="supplier-form-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="supplier-label">GSTIN</label>
                        <input type="text" name="gst_number"
                               class="form-control supplier-control text-uppercase"
                               value="{{ old('gst_number', $supplier->gst_number) }}"
                               maxlength="30" placeholder="Enter GST number">
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-label">PAN Number</label>
                        <input type="text" name="pan_number"
                               class="form-control supplier-control text-uppercase"
                               value="{{ old('pan_number', $supplier->pan_number) }}"
                               maxlength="20" placeholder="Enter PAN number">
                    </div>

                </div>
            </div>
        </div>

        {{-- Address --}}
        <div class="supplier-form-card">
            <div class="supplier-form-header">
                <i class="fas fa-location-dot supplier-section-icon"></i>Address Details
            </div>

            <div class="supplier-form-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="supplier-label">Address</label>
                        <textarea name="address" rows="3"
                                  class="form-control supplier-control"
                                  placeholder="Street, building, area and landmark">{{ old('address', $supplier->address) }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="supplier-label">City</label>
                        <input type="text" name="city"
                               class="form-control supplier-control"
                               value="{{ old('city', $supplier->city) }}" placeholder="City">
                    </div>

                    <div class="col-md-3">
                        <label class="supplier-label">State</label>
                        <input type="text" name="state"
                               class="form-control supplier-control"
                               value="{{ old('state', $supplier->state) }}" placeholder="State">
                    </div>

                    <div class="col-md-3">
                        <label class="supplier-label">PIN Code</label>
                        <input type="text" name="pincode"
                               class="form-control supplier-control"
                               value="{{ old('pincode', $supplier->pincode) }}"
                               maxlength="15" placeholder="PIN code">
                    </div>

                </div>
            </div>
        </div>

        {{-- Opening Balance --}}
        <div class="supplier-form-card">
            <div class="supplier-form-header">
                <i class="fas fa-wallet supplier-section-icon"></i>Opening Balance
            </div>

            <div class="supplier-form-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="supplier-label">Opening Balance Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="opening_balance"
                                   class="form-control supplier-control"
                                   value="{{ old('opening_balance', $supplier->opening_balance) }}"
                                   min="0" step="0.01">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-label">Balance Type <span class="supplier-required">*</span></label>
                        <select name="opening_balance_type"
                                class="form-select supplier-control" required>
                            <option value="payable"
                                @selected(old('opening_balance_type', $supplier->opening_balance_type) === 'payable')>
                                Payable — We owe the supplier
                            </option>
                            <option value="receivable"
                                @selected(old('opening_balance_type', $supplier->opening_balance_type) === 'receivable')>
                                Receivable — Supplier owes us
                            </option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- Additional Information --}}
        <div class="supplier-form-card">
            <div class="supplier-form-header">
                <i class="fas fa-circle-info supplier-section-icon"></i>Additional Information
            </div>

            <div class="supplier-form-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="supplier-label">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="form-control supplier-control"
                                  placeholder="Additional supplier information">{{ old('notes', $supplier->notes) }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" value="1"
                                   class="form-check-input" id="is_active"
                                   @checked(old('is_active', $supplier->is_active ? '1' : '0') == '1')>
                            <label class="form-check-label fw-semibold" for="is_active" style="color:#17375C;">
                                Active Supplier
                            </label>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('suppliers.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>

            <button type="submit" class="btn btn-primary rounded-pill px-5">
                <i class="fas fa-save me-2"></i>Update Supplier
            </button>
        </div>

    </form>
</div>
@endsection
