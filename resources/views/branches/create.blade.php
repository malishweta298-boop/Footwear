
@extends('layouts.admin')

@section('title', 'Add Branch')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Add New Branch</h3>
            <p class="text-muted mb-0">Register a new company branch</p>
        </div>

        <a href="{{ route('branches.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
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

    <form action="{{ route('branches.store') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Branch Information</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company <span class="text-danger">*</span></label>
                        <select name="company_id" id="company_id" class="form-select" required>
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch Code <span class="text-danger">*</span></label>
                        <input type="text" name="branch_code" class="form-control"
                               value="{{ old('branch_code') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" name="branch_name" class="form-control"
                               value="{{ old('branch_name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch Manager</label>
                        <select name="manager_user_id" id="manager_user_id" class="form-select">
                            <option value="">No Manager Assigned</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                        data-company="{{ $user->company_id }}"
                                    {{ old('manager_user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Only active users belonging to the selected company are available.</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst_number" class="form-control"
                               value="{{ old('gst_number') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Date</label>
                        <input type="date" name="opening_date" class="form-control"
                               value="{{ old('opening_date') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control"
                               value="{{ old('state') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                               value="{{ old('pincode') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_main_branch" value="0">
                            <input type="checkbox" name="is_main_branch"
                                   value="1" class="form-check-input"
                                   id="is_main_branch"
                                   {{ old('is_main_branch') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_main_branch">
                                Set as Main Branch
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active"
                                   value="1" class="form-check-input"
                                   id="is_active"
                                   {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active Branch
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('branches.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Branch
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.getElementById('company_id');
    const managerSelect = document.getElementById('manager_user_id');

    function filterManagers() {
        const companyId = companySelect.value;
        const previousValue = managerSelect.value;

        Array.from(managerSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const matches = option.dataset.company === companyId;
            option.hidden = !matches;
        });

        if (
            previousValue &&
            managerSelect.selectedOptions[0].hidden
        ) {
            managerSelect.value = '';
        }
    }

    companySelect.addEventListener('change', filterManagers);
    filterManagers();
});
</script>
@endsection
