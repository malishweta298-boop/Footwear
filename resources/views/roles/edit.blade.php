
@extends('layouts.admin')

@section('title', 'Edit Role')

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
        width:60px; height:60px; flex:none; display:grid; place-items:center;
        border-radius:20px; background:#fff; color:var(--blue); font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700;
        letter-spacing:.18em; text-transform:uppercase; color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700;
        letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover { color:#fff; }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-btn.sm { padding:7px 16px; font-size:12.5px; }

    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert-danger ul { font-weight:500; padding-left:1.2rem; }
    .zap-ui .alert-warning { background:#FFF5DB; color:#805B12; }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 24px; background:#fff; border-bottom:1px solid var(--line);
    }

    .zap-ui .card-title {
        margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700;
        color:var(--navy); display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }

    .zap-ui .zap-title-sub {
        display:block; margin-top:2px; font-family:var(--f-body);
        font-size:12px; font-weight:500; color:var(--muted);
    }

    .zap-ui .card-body { padding:24px; }
    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-toolbar-right { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    .zap-ui .zap-count-pill {
        padding:6px 14px; border-radius:999px; background:var(--sky-lt);
        color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-search { position:relative; margin:0; }

    .zap-ui .zap-search i {
        position:absolute; left:14px; top:50%; transform:translateY(-50%);
        font-size:12px; color:var(--muted); pointer-events:none;
    }

    .zap-ui .zap-search input {
        width:230px; max-width:100%; padding:9px 14px 9px 36px;
        border:1px solid var(--line); border-radius:999px;
        background:var(--mist); color:var(--navy-2); font-size:13px;
    }

    .zap-ui .zap-search input:focus {
        outline:none; border-color:var(--blue); background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .form-label {
        display:block; font-size:12.5px; font-weight:700;
        color:var(--navy-2); margin-bottom:6px;
    }

    .zap-ui .req { color:var(--bad); }

    .zap-ui .form-control {
        width:100%; padding:10px 14px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist);
        color:var(--navy-2); font-size:14px;
    }

    .zap-ui .form-control::placeholder { color:#8FA3BA; }

    .zap-ui .form-control:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .is-invalid { border-color:var(--bad) !important; background-color:var(--bad-soft) !important; }
    .zap-ui .form-group { margin-bottom:19px; }
    .zap-ui .form-hint { display:block; margin-top:6px; color:var(--muted); font-size:11.5px; }

    .zap-ui .module-card {
        border:1px solid var(--line); border-radius:18px;
        margin-bottom:14px; overflow:hidden; background:#fff;
    }

    .zap-ui .module-heading {
        background:var(--mist); padding:12px 17px;
        display:flex; justify-content:space-between; align-items:center;
        gap:12px; flex-wrap:wrap; border-bottom:1px solid var(--line);
    }

    .zap-ui .module-name {
        display:flex; align-items:center; gap:10px;
        font-family:var(--f-head); font-size:14px; font-weight:700; color:var(--navy);
    }

    .zap-ui .module-name .m-ico {
        width:30px; height:30px; display:grid; place-items:center;
        border-radius:10px; background:var(--sky-lt); color:var(--blue); font-size:.8rem;
    }

    .zap-ui .module-meta { display:flex; align-items:center; gap:8px; }

    .zap-ui .module-count {
        padding:3px 11px; border-radius:999px; background:#fff;
        border:1px solid var(--line); color:var(--royal); font-size:11px; font-weight:800;
    }

    .zap-ui .module-count.is-full {
        background:var(--ok-soft); border-color:transparent; color:var(--ok);
    }

    .zap-ui .module-select {
        border:1px solid var(--line); border-radius:999px;
        background:#fff; color:var(--royal); padding:5px 13px;
        font-size:11.5px; font-weight:700; cursor:pointer;
    }

    .zap-ui .module-select:hover { background:var(--blue); color:#fff; }

    .zap-ui .permission-list {
        padding:16px 18px; display:grid;
        grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:10px;
    }

    .zap-ui .permission-option {
        display:flex; align-items:center; gap:9px; margin:0; padding:9px 12px;
        border:1px solid var(--line); border-radius:12px;
        background:#fff; color:var(--navy-2); font-size:13px; font-weight:500;
        cursor:pointer; transition:background .15s ease, border-color .15s ease;
    }

    .zap-ui .permission-option:hover { background:var(--mist); }

    .zap-ui .permission-option.is-checked {
        background:var(--sky-lt); border-color:var(--sky);
        color:var(--navy); font-weight:700;
    }

    .zap-ui .permission-option input {
        width:16px; height:16px; margin:0;
        accent-color:var(--royal); cursor:pointer; flex:none;
    }

    .zap-ui .zap-no-match {
        display:none; padding:34px 20px; text-align:center; color:var(--muted);
    }

    .zap-ui .zap-no-match i {
        display:block; margin-bottom:10px; font-size:30px; color:var(--sky);
    }

    .zap-ui .zap-action-bar {
        position:sticky; bottom:12px; z-index:5;
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; padding:12px 18px;
        border-radius:999px; background:#fff; border:1px solid var(--line);
        box-shadow:0 14px 34px -18px rgba(18,41,74,.55);
    }

    .zap-ui .zap-action-info {
        font-size:13px; font-weight:600; color:var(--muted); padding-left:8px;
    }

    .zap-ui .zap-action-info strong { color:var(--navy); }
    .zap-ui .zap-action-btns { display:flex; gap:10px; flex-wrap:wrap; }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-body { padding:18px; }
        .zap-ui .zap-search, .zap-ui .zap-search input { width:100%; }
        .zap-ui .zap-action-bar { border-radius:22px; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-user-edit"></i></div>
            <div>
                <p class="zap-crumb">Master Management / Roles &amp; Permissions</p>
                <h3 class="zap-page-title">Edit Role</h3>
                <p class="zap-page-sub">Update role details and manage module-wise access permissions.</p>
            </div>
        </div>

        <div>
            <a href="{{ route('roles.index') }}" class="zap-btn is-white">
                <i class="fas fa-arrow-left"></i> Back to Roles
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($role->is_system_role)
        <div class="alert alert-warning">
            <i class="fas fa-shield-alt mr-1"></i>
            This is a default system role. Changes to its permissions may affect users assigned to this role.
        </div>
    @endif

    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <span class="zap-title-ico"><i class="fas fa-id-card"></i></span>
                    Role Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="role_name">
                                Role Name <span class="req">*</span>
                            </label>
                            <input type="text" name="role_name" id="role_name"
                                   class="form-control @error('role_name') is-invalid @enderror"
                                   value="{{ old('role_name', $role->role_name) }}"
                                   maxlength="255" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="role_code">
                                Role Code <span class="req">*</span>
                            </label>
                            <input type="text" name="role_code" id="role_code"
                                   class="form-control @error('role_code') is-invalid @enderror"
                                   value="{{ old('role_code', $role->role_code) }}"
                                   pattern="[A-Z0-9_]+" maxlength="255" required>
                            <small class="form-hint">Use uppercase letters, numbers and underscores only.</small>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label class="form-label" for="description">Description</label>
                    <textarea name="description" id="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3"
                              placeholder="Describe this role's responsibilities">{{ old('description', $role->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="zap-toolbar">
                    <h5 class="card-title mb-0">
                        <span class="zap-title-ico"><i class="fas fa-key"></i></span>
                        <span>
                            Module Permissions
                            <span class="zap-title-sub">Select the actions this role is allowed to perform.</span>
                        </span>
                    </h5>

                    <div class="zap-toolbar-right">
                        <label class="zap-search mb-0">
                            <i class="fas fa-search"></i>
                            <input type="search" id="permSearch"
                                   placeholder="Search permissions..."
                                   aria-label="Search permissions" autocomplete="off">
                        </label>

                        <span class="zap-count-pill">
                            <span id="selectedPermissionCount">0</span> selected
                        </span>

                        <button type="button" class="zap-btn is-edit sm" id="selectAll">
                            <i class="fas fa-check-double"></i> Select All
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">

                @php
                    $selectedPermissions = old(
                        'permissions',
                        $role->permissions->pluck('id')->toArray()
                    );
                @endphp

                @forelse($permissions as $module => $modulePermissions)
                    <div class="module-card">

                        <div class="module-heading">
                            <div class="module-name">
                                <span class="m-ico"><i class="fas fa-folder-open"></i></span>
                                {{ $module }}
                            </div>

                            <div class="module-meta">
                                <span class="module-count">0/{{ count($modulePermissions) }}</span>
                                <button type="button" class="module-select select-module">
                                    Select Module
                                </button>
                            </div>
                        </div>

                        <div class="permission-list">
                            @foreach($modulePermissions as $permission)
                                <label class="permission-option"
                                       data-name="{{ mb_strtolower($permission->permission_name . ' ' . $module) }}">

                                    <input type="checkbox"
                                           class="permission-checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           {{ in_array($permission->id, $selectedPermissions) ? 'checked' : '' }}>

                                    <span>{{ $permission->permission_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        No permissions are available. Please run the PermissionSeeder first.
                    </div>
                @endforelse

                <div class="zap-no-match" id="permNoMatch">
                    <i class="fas fa-magnifying-glass"></i>
                    No permissions match your search.
                </div>

            </div>
        </div>

        <div class="zap-action-bar">
            <div class="zap-action-info">
                <strong id="barCount">0</strong> permissions selected
            </div>

            <div class="zap-action-btns">
                <a href="{{ route('roles.index') }}" class="zap-btn is-edit">
                    <i class="fas fa-times"></i> Cancel
                </a>

                <button type="submit" class="zap-btn is-primary">
                    <i class="fas fa-save"></i> Update Role
                </button>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const allButton = document.getElementById('selectAll');
    const countDisplay = document.getElementById('selectedPermissionCount');
    const barCount = document.getElementById('barCount');

    function getPermissionBoxes() {
        return Array.from(document.querySelectorAll('.permission-checkbox'));
    }

    function updatePermissionCount() {
        const boxes = getPermissionBoxes();
        const selected = boxes.filter(box => box.checked).length;

        countDisplay.textContent = selected;
        barCount.textContent = selected;

        allButton.innerHTML = (boxes.length > 0 && selected === boxes.length)
            ? '<i class="fas fa-times"></i> Deselect All'
            : '<i class="fas fa-check-double"></i> Select All';

        boxes.forEach(box => {
            box.closest('.permission-option').classList.toggle('is-checked', box.checked);
        });

        document.querySelectorAll('.module-card').forEach(card => {
            const moduleBoxes = Array.from(card.querySelectorAll('.permission-checkbox'));
            const selectedInModule = moduleBoxes.filter(box => box.checked).length;
            const button = card.querySelector('.select-module');
            const badge = card.querySelector('.module-count');
            const full = moduleBoxes.length > 0 && selectedInModule === moduleBoxes.length;

            if (button) {
                button.textContent = full ? 'Deselect Module' : 'Select Module';
            }

            if (badge) {
                badge.textContent = selectedInModule + '/' + moduleBoxes.length;
                badge.classList.toggle('is-full', full);
            }
        });
    }

    allButton.addEventListener('click', function () {
        const boxes = getPermissionBoxes();
        const shouldCheck = boxes.some(box => !box.checked);

        boxes.forEach(box => {
            box.checked = shouldCheck;
        });

        updatePermissionCount();
    });

    document.querySelectorAll('.select-module').forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.module-card');
            const boxes = Array.from(card.querySelectorAll('.permission-checkbox'));
            const shouldCheck = boxes.some(box => !box.checked);

            boxes.forEach(box => {
                box.checked = shouldCheck;
            });

            updatePermissionCount();
        });
    });

    document.querySelectorAll('.permission-checkbox').forEach(box => {
        box.addEventListener('change', updatePermissionCount);
    });

    const search = document.getElementById('permSearch');
    const noMatch = document.getElementById('permNoMatch');

    search.addEventListener('input', function () {
        const q = search.value.trim().toLowerCase();
        let total = 0;

        document.querySelectorAll('.module-card').forEach(card => {
            let visible = 0;

            card.querySelectorAll('.permission-option').forEach(option => {
                const match = option.dataset.name.indexOf(q) !== -1;
                option.style.display = match ? '' : 'none';

                if (match) visible++;
            });

            card.style.display = visible ? '' : 'none';
            total += visible;
        });

        noMatch.style.display = total === 0 ? 'block' : 'none';
    });

    updatePermissionCount();

    const roleCode = document.getElementById('role_code');

    roleCode.addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9_]/g, '_');
    });
});
</script>

@endsection
