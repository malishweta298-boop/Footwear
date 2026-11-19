
@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Edit Branch</h3>
            <p class="text-muted mb-0">Update branch information</p>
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

    <div class="card card-outline card-warning">
        <div class="card-header">
            <h5 class="card-title mb-0">Branch Information</h5>
        </div>

        <form action="{{ route('branches.update', $branch->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Company <span class="text-danger">*</span></label>
                        <select name="company_id" id="company_id" class="form-control" required>
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id', $branch->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Code <span class="text-danger">*</span></label>
                        <input type="text" name="branch_code" class="form-control"
                            value="{{ old('branch_code', $branch->branch_code) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Name <span class="text-danger">*</span></label>
                        <input type="text" name="branch_name" class="form-control"
                            value="{{ old('branch_name', $branch->branch_name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Manager</label>
                        <select name="manager_user_id" id="manager_user_id" class="form-control">
                            <option value="">No Manager Assigned</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    data-company="{{ $user->company_id }}"
                                    {{ old('manager_user_id', $branch->manager_user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">
                            Only active users belonging to the selected company are available.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $branch->email) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $branch->phone) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>GST Number</label>
                        <input type="text" name="gst_number" class="form-control"
                            value="{{ old('gst_number', $branch->gst_number) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Date</label>
                        <input type="date"
                            name="opening_date"
                            class="form-control"
                            value="{{ old('opening_date', $branch->opening_date ? \Carbon\Carbon::parse($branch->opening_date)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $branch->address) }}</textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $branch->city) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>State</label>
                        <input type="text" name="state" class="form-control"
                            value="{{ old('state', $branch->state) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                            value="{{ old('pincode', $branch->pincode) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_main_branch" value="0">
                            <input type="checkbox" name="is_main_branch" value="1"
                                class="form-check-input" id="is_main_branch"
                                {{ old('is_main_branch', $branch->is_main_branch) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_main_branch">
                                Main Branch
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                class="form-check-input" id="is_active"
                                {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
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

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update Branch
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.getElementById('company_id');
    const managerSelect = document.getElementById('manager_user_id');

    function filterManagers() {
        const companyId = companySelect.value;

        Array.from(managerSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            option.hidden = option.dataset.company !== companyId;
        });

        if (
            managerSelect.value &&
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
@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Edit Branch</h3>
            <p class="text-muted mb-0">Update branch information</p>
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

    <div class="card card-outline card-warning">
        <div class="card-header">
            <h5 class="card-title mb-0">Branch Information</h5>
        </div>

        <form action="{{ route('branches.update', $branch->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Company <span class="text-danger">*</span></label>
                        <select name="company_id" id="company_id" class="form-control" required>
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id', $branch->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Code <span class="text-danger">*</span></label>
                        <input type="text" name="branch_code" class="form-control"
                            value="{{ old('branch_code', $branch->branch_code) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Name <span class="text-danger">*</span></label>
                        <input type="text" name="branch_name" class="form-control"
                            value="{{ old('branch_name', $branch->branch_name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Manager</label>
                        <select name="manager_user_id" id="manager_user_id" class="form-control">
                            <option value="">No Manager Assigned</option>

                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    data-company="{{ $user->company_id }}"
                                    {{ old('manager_user_id', $branch->manager_user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">
                            Only active users belonging to the selected company are available.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $branch->email) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $branch->phone) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>GST Number</label>
                        <input type="text" name="gst_number" class="form-control"
                            value="{{ old('gst_number', $branch->gst_number) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Opening Date</label>
                        <input type="date"
                            name="opening_date"
                            class="form-control"
                            value="{{ old('opening_date', $branch->opening_date ? \Carbon\Carbon::parse($branch->opening_date)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $branch->address) }}</textarea>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $branch->city) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>State</label>
                        <input type="text" name="state" class="form-control"
                            value="{{ old('state', $branch->state) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                            value="{{ old('pincode', $branch->pincode) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_main_branch" value="0">
                            <input type="checkbox" name="is_main_branch" value="1"
                                class="form-check-input" id="is_main_branch"
                                {{ old('is_main_branch', $branch->is_main_branch) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_main_branch">
                                Main Branch
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                class="form-check-input" id="is_active"
                                {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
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

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update Branch
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.getElementById('company_id');
    const managerSelect = document.getElementById('manager_user_id');

    function filterManagers() {
        const companyId = companySelect.value;

        Array.from(managerSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            option.hidden = option.dataset.company !== companyId;
        });

        if (
            managerSelect.value &&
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