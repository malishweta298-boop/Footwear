
@extends('layouts.admin')

@section('title', 'Add User')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px;
        border-radius:50%; background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px;
        border-radius:50%; background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }

    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em;
        text-transform:uppercase; color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700;
        letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px;
        border:0; border-radius:999px; font:700 13.5px var(--f-body);
        cursor:pointer; transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }

    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert-danger ul { font-weight:500; padding-left:1.2rem; }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        margin-bottom:1.3rem; box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }

    .zap-ui .card-title, .zap-ui .card-header h5 {
        margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700;
        color:var(--navy); display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }

    .zap-ui .card-body { padding:24px; }

    .zap-ui .zap-form-grid {
        display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px;
    }

    .zap-ui .zap-section-label {
        grid-column:1 / -1; margin:4px 0 -6px; padding-bottom:8px;
        border-bottom:1px solid var(--line); font-size:11px; font-weight:800;
        letter-spacing:.14em; text-transform:uppercase; color:var(--blue);
    }

    .zap-ui .form-label {
        display:block; font-size:12.5px; font-weight:700;
        color:var(--navy-2); margin-bottom:6px;
    }

    .zap-ui .req { color:var(--bad); }

    .zap-ui .form-control, .zap-ui .form-select {
        width:100%; padding:10px 14px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist);
        color:var(--navy-2); font-size:14px;
    }

    .zap-ui .form-control::placeholder { color:#8FA3BA; }

    .zap-ui .form-control:focus, .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .is-invalid {
        border-color:var(--bad) !important;
        background-color:var(--bad-soft) !important;
    }

    .zap-ui .zap-pass { position:relative; }
    .zap-ui .zap-pass .form-control { padding-right:44px; }

    .zap-ui .zap-eye {
        position:absolute; right:6px; top:50%; transform:translateY(-50%);
        width:34px; height:34px; border:0; border-radius:10px;
        background:transparent; color:var(--muted); cursor:pointer;
        display:grid; place-items:center;
    }

    .zap-ui .zap-eye:hover { background:var(--sky-lt); color:var(--royal); }

    .zap-ui .zap-hint { margin-top:5px; font-size:11.5px; color:var(--muted); }

    .zap-ui .zap-form-foot {
        display:flex; justify-content:flex-end; align-items:center; gap:10px;
        flex-wrap:wrap; margin-top:26px; padding-top:20px;
        border-top:1px solid var(--line);
    }

    @media (max-width:767.98px) {
        .zap-ui .zap-form-grid { grid-template-columns:1fr; }
        .zap-ui .zap-hero { padding:1.2rem; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-user-plus"></i></div>
            <div>
                <p class="zap-crumb">User Management / Users</p>
                <h3 class="zap-page-title">Add User</h3>
                <p class="zap-page-sub">Create a new user account, assign a branch and select a role.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('staff.index') }}" class="zap-btn is-white">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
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

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-id-card"></i></span>
                User Information
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('staff.store') }}" method="POST">
                @csrf

                <div class="zap-form-grid">

                    <div class="zap-section-label">Company &amp; Branch</div>

                    <div>
                        <label class="form-label" for="company_id">
                            Company <span class="req">*</span>
                        </label>

                        <select name="company_id" id="company_id"
                                class="form-select @error('company_id') is-invalid @enderror" required>
                            <option value="">Select Company</option>

                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id', auth()->user()->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="branch_id">
                            Branch <span class="req">*</span>
                        </label>

                        <select name="branch_id" id="branch_id"
                                class="form-select @error('branch_id') is-invalid @enderror" required>
                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    data-company="{{ $branch->company_id }}"
                                    {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="zap-hint">Select the branch where this user will work.</div>
                    </div>

                    <div class="zap-section-label">Role Assignment</div>

                    <div>
                        <label class="form-label" for="role_id">
                            User Role <span class="req">*</span>
                        </label>

                        <select name="role_id" id="role_id"
                                class="form-select @error('role_id') is-invalid @enderror" required>
                            <option value="">Select User Role</option>

                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->role_name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="zap-hint">
                            The selected role determines which permissions are assigned to this user.
                        </div>
                    </div>

                    <div class="d-flex align-items-end">
                        <div class="zap-hint">
                            You can create and manage roles in User Management → Roles &amp; Permissions.
                        </div>
                    </div>

                    <div class="zap-section-label">Account Details</div>

                    <div>
                        <label class="form-label" for="name">
                            User Name <span class="req">*</span>
                        </label>

                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter user name" required>
                    </div>

                    <div>
                        <label class="form-label" for="email">
                            Email Address <span class="req">*</span>
                        </label>

                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Enter email address" required>
                    </div>

                    <div class="zap-section-label">Security</div>

                    <div>
                        <label class="form-label" for="password">
                            Password <span class="req">*</span>
                        </label>

                        <div class="zap-pass">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimum 8 characters" required>

                            <button type="button" class="zap-eye" data-target="password"
                                    aria-label="Show or hide password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="password_confirmation">
                            Confirm Password <span class="req">*</span>
                        </label>

                        <div class="zap-pass">
                            <input type="password" id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Confirm password" required>

                            <button type="button" class="zap-eye"
                                    data-target="password_confirmation"
                                    aria-label="Show or hide password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="zap-form-foot">
                    <a href="{{ route('staff.index') }}" class="zap-btn is-edit">
                        Cancel
                    </a>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Create User
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const companySelect = document.getElementById('company_id');
    const branchSelect = document.getElementById('branch_id');

    function filterBranches() {
        const companyId = companySelect.value;
        const oldBranchId = @json(old('branch_id'));

        Array.from(branchSelect.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const matches = option.dataset.company === companyId;
            option.hidden = !matches;

            if (!matches && option.selected) {
                option.selected = false;
            }
        });

        if (oldBranchId && branchSelect.value === '') {
            const oldOption = Array.from(branchSelect.options)
                .find(option => option.value === String(oldBranchId));

            if (oldOption && !oldOption.hidden) {
                oldOption.selected = true;
            }
        }
    }

    companySelect.addEventListener('change', filterBranches);
    filterBranches();

    document.querySelectorAll('.zap-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });
});
</script>

@endsection
