@extends('layouts.admin')

@section('title', 'Add Branch')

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

    /* ---------- Plain page header (no hero) ---------- */
    .zap-ui .zap-page-head { margin-bottom:1.3rem; }
    .zap-ui .zap-back {
        display:inline-flex; align-items:center; gap:8px; padding:7px 16px; border-radius:999px;
        background:var(--sky-lt); color:var(--royal); font-size:12.5px; font-weight:700;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }
    .zap-ui .zap-back:hover { background:var(--royal); color:#fff; transform:translateX(-2px); }
    .zap-ui .zap-page-title { margin:16px 0 4px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:var(--muted); }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-ghost { background:var(--mist); color:var(--royal); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert ul { font-weight:500; }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:26px; }
    .zap-ui .card-footer { padding:16px 24px; background:var(--mist); border-top:1px solid var(--line); }

    /* ---------- Form sections ---------- */
    .zap-ui .zap-group-title {
        display:flex; align-items:center; gap:10px; margin:6px 0 16px;
        font-family:var(--f-head); font-size:.95rem; font-weight:700; color:var(--royal);
    }
    .zap-ui .zap-group-title::after { content:""; flex:1; height:1px; background:var(--line); }
    .zap-ui .zap-group-title:not(:first-child) { margin-top:14px; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .text-danger { color:var(--bad) !important; }
    .zap-ui .form-control, .zap-ui .form-select {
        min-height:42px; padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui textarea.form-control { min-height:0; }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .help-text { display:block; margin-top:6px; font-size:12px; color:var(--muted); }

    /* Validation states */
    .zap-ui .form-control.is-invalid, .zap-ui .form-select.is-invalid { border-color:var(--bad); background-color:var(--bad-soft); background-image:none; }
    .zap-ui .form-control.is-invalid:focus, .zap-ui .form-select.is-invalid:focus { border-color:var(--bad); box-shadow:0 0 0 .2rem rgba(192,82,79,.18); }
    .zap-ui .form-control.is-valid, .zap-ui .form-select.is-valid { border-color:var(--ok); background-image:none; }
    .zap-ui .form-control.is-valid:focus, .zap-ui .form-select.is-valid:focus { border-color:var(--ok); box-shadow:0 0 0 .2rem rgba(46,139,99,.18); }
    .zap-ui .zap-error { display:none; margin-top:6px; font-size:12px; font-weight:600; color:var(--bad); }
    .zap-ui .zap-error.show { display:block; }
    .zap-ui .zap-char-count { float:right; font-size:11.5px; font-weight:600; color:var(--muted); }

    /* Checkbox cards */
    .zap-ui .zap-check {
        display:flex; align-items:center; gap:12px; height:100%; margin:0; padding:12px 16px;
        border:1px solid var(--line); border-radius:16px; background:var(--mist); cursor:pointer;
        transition:background .2s ease, border-color .2s ease;
    }
    .zap-ui .zap-check:hover { background:#fff; border-color:var(--sky); }
    .zap-ui .zap-check .form-check-input { flex:none; width:20px; height:20px; margin:0; border:1.5px solid var(--sky); border-radius:6px; cursor:pointer; float:none; }
    .zap-ui .zap-check .form-check-input:checked { background-color:var(--blue); border-color:var(--blue); }
    .zap-ui .zap-check .form-check-input:focus { border-color:var(--blue); box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .zap-check strong { display:block; font-size:13.5px; color:var(--navy); }
    .zap-ui .zap-check small { display:block; margin-top:1px; font-size:12px; color:var(--muted); }

    @media (max-width:575.98px) {
        .zap-ui .card-body { padding:20px 18px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-back, .zap-ui .zap-check { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-back:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-branch-form">

    {{-- Page header --}}
    <div class="zap-page-head">
        <a href="{{ route('branches.index') }}" class="zap-back">
            <i class="fas fa-arrow-left"></i> Back to Branches
        </a>

        <h2 class="zap-page-title">Add New Branch</h2>
        <p class="zap-page-sub">Register a new company branch</p>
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

    <form action="{{ route('branches.store') }}" method="POST" id="branchForm" novalidate>
        @csrf

        <div class="card">
            <div class="card-header">
                <h5>
                    <span class="zap-title-ico"><i class="fas fa-store"></i></span>
                    Branch Information
                </h5>
            </div>

            <div class="card-body">

                {{-- Company & identity --}}
                <div class="zap-group-title">Company &amp; Identity</div>

                <div class="row g-4 mb-2">

                    <div class="col-md-6">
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

                    <div class="col-md-6">
                        <label class="form-label">Branch Code <span class="text-danger">*</span></label>
                        <input type="text" name="branch_code" class="form-control"
                               value="{{ old('branch_code') }}"
                               maxlength="20" autocomplete="off"
                               placeholder="Example: BR-001" required>
                        <small class="help-text">2–20 characters: letters, numbers, hyphen or underscore.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" name="branch_name" class="form-control"
                               value="{{ old('branch_name') }}"
                               maxlength="100" autocomplete="off"
                               placeholder="Enter branch name" required>
                    </div>

                    <div class="col-md-6">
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
                        <small class="help-text">Only active users belonging to the selected company are available.</small>
                    </div>

                </div>

                {{-- Contact --}}
                <div class="zap-group-title">Contact Details</div>

                <div class="row g-4 mb-2">

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}"
                               maxlength="150" autocomplete="off" inputmode="email"
                               placeholder="name@example.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}"
                               maxlength="14" autocomplete="off" inputmode="tel"
                               placeholder="10-digit mobile number">
                        <small class="help-text">Indian mobile number. +91 or 0 prefix is removed automatically.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst_number" class="form-control"
                               value="{{ old('gst_number') }}"
                               maxlength="15" autocomplete="off"
                               style="text-transform:uppercase;"
                               placeholder="Example: 27ABCDE1234F1Z5">
                        <small class="help-text">15-character GSTIN. Letters are converted to capitals.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Opening Date</label>
                        <input type="date" name="opening_date" class="form-control"
                               value="{{ old('opening_date') }}"
                               max="{{ now()->format('Y-m-d') }}">
                    </div>

                </div>

                {{-- Address --}}
                <div class="zap-group-title">Address</div>

                <div class="row g-4 mb-2">

                    <div class="col-md-12">
                        <label class="form-label">
                            Address
                            <span class="zap-char-count" id="addressCount">0 / 255</span>
                        </label>
                        <textarea name="address" class="form-control" rows="3"
                                  maxlength="255"
                                  placeholder="Building, street and area">{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city') }}"
                               maxlength="60" autocomplete="off">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control"
                               value="{{ old('state') }}"
                               maxlength="60" autocomplete="off">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Pincode</label>
                        <input type="text" name="pincode" class="form-control"
                               value="{{ old('pincode') }}"
                               maxlength="6" autocomplete="off" inputmode="numeric"
                               placeholder="6-digit pincode">
                    </div>

                </div>

                {{-- Settings --}}
                <div class="zap-group-title">Branch Settings</div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="zap-check" for="is_main_branch">
                            <input type="hidden" name="is_main_branch" value="0">
                            <input type="checkbox" name="is_main_branch"
                                   value="1" class="form-check-input"
                                   id="is_main_branch"
                                   {{ old('is_main_branch') ? 'checked' : '' }}>
                            <span>
                                <strong>Set as Main Branch</strong>
                                <small>Mark this as the company's head branch.</small>
                            </span>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="zap-check" for="is_active">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active"
                                   value="1" class="form-check-input"
                                   id="is_active"
                                   {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <span>
                                <strong>Active Branch</strong>
                                <small>Inactive branches are hidden from billing.</small>
                            </span>
                        </label>
                    </div>

                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('branches.index') }}" class="zap-btn is-ghost">
                    Cancel
                </a>

                <button type="submit" class="zap-btn is-primary">
                    <i class="fas fa-save"></i> Save Branch
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('branchForm');
    const companySelect = document.getElementById('company_id');
    const managerSelect = document.getElementById('manager_user_id');

    /* ---------- Manager filter (unchanged behaviour) ---------- */

    function filterManagers() {
        const companyId = companySelect.value;
        const previousValue = managerSelect.value;

        Array.from(managerSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            option.hidden = option.dataset.company !== companyId;
        });

        if (previousValue && managerSelect.selectedOptions[0].hidden) {
            managerSelect.value = '';
        }
    }

    /* ---------- Validation rules ---------- */

    const GST_STATE_CODES = [
        '01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19',
        '20','21','22','23','24','25','26','27','29','30','32','33','34','35','36','37','38','97','99'
    ];

    const rules = {
        company_id: function (v) {
            if (!v) return 'Please select a company.';
        },

        branch_code: function (v) {
            if (!v) return 'Branch code is required.';
            if (!/^[A-Za-z0-9][A-Za-z0-9_-]{1,19}$/.test(v)) {
                return 'Use 2–20 characters: letters, numbers, hyphen or underscore only.';
            }
        },

        branch_name: function (v) {
            if (!v) return 'Branch name is required.';
            if (v.length < 2) return 'Branch name must be at least 2 characters.';
            if (!/^[A-Za-z0-9][A-Za-z0-9 .,&'()\/-]*$/.test(v)) {
                return 'Branch name contains characters that are not allowed.';
            }
        },

        email: function (v) {
            if (!v) return;
            if (v.length > 150) return 'Email must not exceed 150 characters.';
            if (!/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/.test(v)) {
                return 'Enter a valid email address, e.g. name@example.com.';
            }
        },

        phone: function (v) {
            if (!v) return;
            if (!/^[6-9]\d{9}$/.test(v)) {
                return 'Enter a valid 10-digit mobile number starting with 6, 7, 8 or 9.';
            }
        },

        gst_number: function (v) {
            if (!v) return;
            if (v.length !== 15) return 'GST number must be exactly 15 characters.';
            if (!/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(v)) {
                return 'Invalid GST format. Example: 27ABCDE1234F1Z5.';
            }
            if (!GST_STATE_CODES.includes(v.substring(0, 2))) {
                return 'The first two digits are not a valid GST state code.';
            }
        },

        opening_date: function (v) {
            if (!v) return;
            const date = new Date(v + 'T00:00:00');
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (Number.isNaN(date.getTime())) return 'Enter a valid date.';
            if (date > today) return 'Opening date cannot be in the future.';
            if (date.getFullYear() < 1900) return 'Enter a realistic opening date.';
        },

        address: function (v) {
            if (v && v.length > 255) return 'Address must not exceed 255 characters.';
        },

        city: function (v) {
            if (!v) return;
            if (!/^[A-Za-z][A-Za-z .'-]{1,59}$/.test(v)) {
                return 'City should contain letters only (2–60 characters).';
            }
        },

        state: function (v) {
            if (!v) return;
            if (!/^[A-Za-z][A-Za-z .'-]{1,59}$/.test(v)) {
                return 'State should contain letters only (2–60 characters).';
            }
        },

        pincode: function (v) {
            if (!v) return;
            if (!/^[1-9]\d{5}$/.test(v)) {
                return 'Enter a valid 6-digit pincode (cannot start with 0).';
            }
        }
    };

    /* ---------- Input clean-up ---------- */

    const cleaners = {
        branch_code: function (v) { return v.replace(/\s+/g, '').toUpperCase(); },

        phone: function (v) {
            let digits = v.replace(/[^\d]/g, '');

            if (digits.length > 10 && digits.startsWith('91')) digits = digits.slice(2);
            if (digits.length > 10 && digits.startsWith('0')) digits = digits.slice(1);
            if (digits.length === 11 && digits.startsWith('0')) digits = digits.slice(1);

            return digits.slice(0, 10);
        },

        gst_number: function (v) { return v.replace(/\s+/g, '').toUpperCase(); },

        pincode: function (v) { return v.replace(/\D/g, '').slice(0, 6); },

        email: function (v) { return v.trim().toLowerCase(); }
    };

    /* ---------- Helpers ---------- */

    function getField(name) {
        return form.elements[name];
    }

    function errorBox(field) {
        let box = field.parentElement.querySelector('.zap-error[data-for="' + field.name + '"]');

        if (!box) {
            box = document.createElement('div');
            box.className = 'zap-error';
            box.dataset.for = field.name;
            box.setAttribute('role', 'alert');

            const help = field.parentElement.querySelector('.help-text');
            (help || field).insertAdjacentElement('afterend', box);
        }

        return box;
    }

    function showResult(field, message) {
        const box = errorBox(field);

        if (message) {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
            field.setAttribute('aria-invalid', 'true');
            box.textContent = message;
            box.classList.add('show');
        } else {
            field.classList.remove('is-invalid');
            field.classList.toggle('is-valid', field.value.trim() !== '');
            field.removeAttribute('aria-invalid');
            box.textContent = '';
            box.classList.remove('show');
        }
    }

    function validateField(name) {
        const field = getField(name);

        if (!field || !rules[name]) return true;

        if (cleaners[name]) {
            field.value = cleaners[name](field.value);
        } else if (field.type !== 'date' && field.tagName !== 'SELECT') {
            field.value = field.value.trim();
        }

        const message = rules[name](field.value) || '';
        showResult(field, message);

        return message === '';
    }

    /* ---------- Wire up events ---------- */

    Object.keys(rules).forEach(function (name) {
        const field = getField(name);

        if (!field) return;

        field.addEventListener('blur', function () { validateField(name); });

        const eventName = (field.tagName === 'SELECT' || field.type === 'date') ? 'change' : 'input';

        field.addEventListener(eventName, function () {
            if (name === 'phone' || name === 'pincode') {
                field.value = field.value.replace(/[^\d+\s-]/g, '');
            }

            if (field.classList.contains('is-invalid') || field.classList.contains('is-valid')) {
                validateField(name);
            }
        });
    });

    const addressField = getField('address');
    const addressCount = document.getElementById('addressCount');

    function updateAddressCount() {
        addressCount.textContent = addressField.value.length + ' / 255';
    }

    addressField.addEventListener('input', updateAddressCount);

    companySelect.addEventListener('change', filterManagers);

    /* ---------- Submit ---------- */

    form.addEventListener('submit', function (event) {
        let firstInvalid = null;

        Object.keys(rules).forEach(function (name) {
            const valid = validateField(name);

            if (!valid && !firstInvalid) firstInvalid = getField(name);
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.focus({ preventScroll: true });
        }
    });

    filterManagers();
    updateAddressCount();
});
</script>

@endsection