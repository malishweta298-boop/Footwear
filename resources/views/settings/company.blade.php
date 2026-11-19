
@extends('layouts.admin')

@section('title', 'Company Profile')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Company Profile</h3>
            <p class="text-muted mb-0">Manage your ZAPCODEX business information.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-outline card-warning">
        <div class="card-header">
            <h5 class="card-title mb-0">Business Information</h5>
        </div>

        <form method="POST" action="{{ route('settings.company.update') }}">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Company Name *</label>
                        <input type="text" name="name" class="form-control"
                            value="{{ old('name', $company?->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Company Code *</label>
                        <input type="text" name="company_code" class="form-control"
                            value="{{ old('company_code', $company?->company_code) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $company?->email) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $company?->phone) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>GST Number</label>
                        <input type="text" name="gst_number" class="form-control"
                            value="{{ old('gst_number', $company?->gst_number) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>PAN Number</label>
                        <input type="text" name="pan_number" class="form-control"
                            value="{{ old('pan_number', $company?->pan_number) }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $company?->address) }}</textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $company?->city) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>State</label>
                        <input type="text" name="state" class="form-control"
                            value="{{ old('state', $company?->state) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                            value="{{ old('pincode', $company?->pincode) }}">
                    </div>

                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-1"></i> Save Company Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
