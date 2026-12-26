
@extends('super-admin.layouts.app')

@section('title', 'Register Company')
@section('page-heading', 'Register Company')
@section('page-description', 'Register a company, configure its database, and create its initial administrator and main branch.')

@push('styles')
<style>
.cf {
    --navy:#12294A;
    --navy-2:#17375C;
    --royal:#24507F;
    --blue:#3F73AD;
    --sky:#8DB2DA;
    --sky-md:#B9D0EA;
    --sky-lt:#DCE8F4;
    --mist:#EEF4FB;
    --muted:#5F7592;
    --line:rgba(141,178,218,.35);
    --ok:#2E8B63;
    --ok-soft:#E1F3EA;
    --bad:#C0524F;
    --bad-soft:#FBE6E5;
    --warn:#9A6A12;
    --warn-soft:#FFF1D6;
    --f-head:'Outfit',system-ui,sans-serif;
    --f-body:'DM Sans',system-ui,sans-serif;
    color:var(--navy-2);
    font-family:var(--f-body);
    font-size:14px;
}

.cf *, .cf *::before, .cf *::after { box-sizing:border-box; }
.cf a { text-decoration:none; }

/* Top row */
.cf .cf-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:1.2rem;
}

.cf .cf-back {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 16px;
    border-radius:999px;
    background:var(--sky-lt);
    color:var(--royal);
    font-size:12.5px;
    font-weight:700;
    transition:.2s ease;
}

.cf .cf-back:hover {
    background:var(--royal);
    color:#fff;
    transform:translateX(-2px);
}

.cf .cf-steps {
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.cf .cf-step-chip {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:7px 14px;
    border-radius:999px;
    background:#fff;
    color:var(--muted);
    font-size:12px;
    font-weight:700;
    box-shadow:0 10px 20px -16px rgba(18,41,74,.6);
}

.cf .cf-step-chip b {
    width:20px;
    height:20px;
    display:grid;
    place-items:center;
    border-radius:50%;
    background:var(--royal);
    color:#fff;
    font:700 10.5px var(--f-head);
}

/* Layout */
.cf .cf-grid {
    display:grid;
    grid-template-columns:minmax(0,1fr) 330px;
    gap:20px;
    align-items:start;
}

.cf .cf-side {
    position:sticky;
    top:96px;
    display:flex;
    flex-direction:column;
    gap:16px;
}

/* Cards */
.cf .cf-card {
    background:#fff;
    border-radius:26px;
    overflow:hidden;
    margin-bottom:20px;
    box-shadow:0 1px 0 rgba(18,41,74,.06),
               0 14px 34px -24px rgba(18,41,74,.55);
}

.cf .cf-side .cf-card { margin-bottom:0; }

.cf .cf-head {
    display:flex;
    align-items:center;
    gap:14px;
    padding:18px 24px;
    border-bottom:1px solid var(--line);
}

.cf .cf-no {
    width:38px;
    height:38px;
    flex:none;
    display:grid;
    place-items:center;
    border-radius:13px;
    background:linear-gradient(145deg,var(--blue),var(--royal));
    color:#fff;
    font:700 15px var(--f-head);
    box-shadow:0 10px 18px -12px rgba(36,80,127,.9);
}

.cf .cf-head h5 {
    margin:0;
    font-family:var(--f-head);
    font-size:1.08rem;
    font-weight:700;
    color:var(--navy);
}

.cf .cf-head p {
    margin:2px 0 0;
    font-size:12.5px;
    color:var(--muted);
}

.cf .cf-body { padding:24px; }

.cf .cf-fields {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:20px;
}

.cf .cf-fields .full { grid-column:1 / -1; }

/* Fields */
.cf .cf-field label {
    display:block;
    margin:0 0 6px;
    font-size:12.5px;
    font-weight:700;
    color:var(--navy-2);
}

.cf .cf-field .req { color:var(--bad); }

.cf .cf-input-wrap { position:relative; }

.cf .cf-input-wrap > i.lead {
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    font-size:13px;
    color:var(--sky);
    pointer-events:none;
}

.cf .cf-input {
    display:block;
    width:100%;
    min-height:44px;
    padding:10px 14px;
    border:1px solid var(--line);
    border-radius:13px;
    background:var(--mist);
    color:var(--navy-2);
    font:500 14px var(--f-body);
    transition:.2s ease;
}

.cf .cf-input-wrap.has-icon .cf-input { padding-left:40px; }

.cf .cf-input::placeholder { color:#8CA0B8; }

.cf .cf-input:focus {
    outline:none;
    border-color:var(--blue);
    background:#fff;
    box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
}

.cf .cf-input.is-invalid {
    border-color:var(--bad);
    background:var(--bad-soft);
}

.cf .cf-input.is-valid { border-color:var(--ok); }

.cf .cf-hint {
    margin-top:6px;
    font-size:12px;
    color:var(--muted);
    line-height:1.45;
}

.cf .cf-error {
    display:none;
    margin-top:6px;
    font-size:12px;
    font-weight:600;
    color:var(--bad);
}

.cf .cf-error.show { display:block; }

.cf .cf-eye {
    position:absolute;
    right:8px;
    top:50%;
    transform:translateY(-50%);
    width:32px;
    height:32px;
    display:grid;
    place-items:center;
    border:0;
    border-radius:10px;
    background:transparent;
    color:var(--muted);
    cursor:pointer;
}

.cf .cf-eye:hover {
    background:var(--sky-lt);
    color:var(--royal);
}

.cf .cf-input.has-eye { padding-right:46px; }

/* Connection preview */
.cf .cf-conn {
    display:flex;
    align-items:center;
    gap:12px;
    margin-top:22px;
    padding:12px 16px;
    border-radius:16px;
    background:var(--navy);
    color:var(--sky-lt);
}

.cf .cf-conn i { color:var(--sky); }

.cf .cf-conn code {
    flex:1;
    min-width:0;
    font:600 12.5px ui-monospace,monospace;
    color:#fff;
    overflow-wrap:anywhere;
}

.cf .cf-conn small {
    font-size:10.5px;
    font-weight:700;
    letter-spacing:.12em;
    text-transform:uppercase;
    color:var(--sky);
}

/* Summary */
.cf .cf-sum { padding:22px 22px 20px; }

.cf .cf-sum-top {
    display:flex;
    align-items:center;
    gap:14px;
    margin-bottom:16px;
}

.cf .cf-avatar {
    width:56px;
    height:56px;
    flex:none;
    display:grid;
    place-items:center;
    border-radius:19px;
    background:linear-gradient(145deg,var(--sky),var(--blue));
    color:#fff;
    font:700 22px var(--f-head);
}

.cf .cf-sum-name {
    margin:0;
    font-family:var(--f-head);
    font-size:1.08rem;
    font-weight:700;
    color:var(--navy);
    line-height:1.2;
    overflow-wrap:anywhere;
}

.cf .cf-sum-name.is-empty {
    color:#9AB0C8;
    font-weight:600;
}

.cf .cf-code {
    display:inline-block;
    margin-top:5px;
    padding:2px 10px;
    border-radius:8px;
    background:var(--sky-lt);
    color:var(--royal);
    font-size:11.5px;
    font-weight:700;
}

.cf .cf-list {
    list-style:none;
    margin:0;
    padding:0;
}

.cf .cf-list li {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:10px 0;
    border-top:1px dashed var(--line);
    font-size:13px;
}

.cf .cf-list li span {
    display:flex;
    align-items:center;
    gap:9px;
    color:var(--muted);
}

.cf .cf-list li span i {
    width:16px;
    text-align:center;
    color:var(--blue);
}

.cf .cf-list li strong {
    max-width:60%;
    text-align:right;
    font-weight:700;
    color:var(--navy);
    overflow-wrap:anywhere;
}

.cf .cf-badge {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 12px;
    border-radius:999px;
    font-size:11.5px;
    font-weight:700;
}

.cf .cf-badge::before {
    content:"";
    width:6px;
    height:6px;
    border-radius:50%;
    background:currentColor;
}

.cf .cf-badge.is-active {
    background:var(--ok-soft);
    color:var(--ok);
}

.cf .cf-badge.is-inactive {
    background:var(--bad-soft);
    color:var(--bad);
}

/* Progress */
.cf .cf-prog { padding:18px 22px; }

.cf .cf-prog-head {
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:10px;
    font-size:12.5px;
    font-weight:700;
    color:var(--navy);
}

.cf .cf-prog-head span { color:var(--royal); }

.cf .cf-meter {
    height:8px;
    border-radius:999px;
    background:var(--mist);
    overflow:hidden;
}

.cf .cf-meter i {
    display:block;
    height:100%;
    width:0;
    border-radius:999px;
    background:linear-gradient(90deg,var(--sky),var(--blue));
    transition:width .3s ease;
}

.cf .cf-meter i.is-done {
    background:linear-gradient(90deg,#5FB88F,var(--ok));
}

.cf .cf-prog small {
    display:block;
    margin-top:8px;
    font-size:12px;
    color:var(--muted);
}

/* Status */
.cf .cf-status-card { padding:20px 22px; }

.cf .cf-side-title {
    display:flex;
    align-items:center;
    gap:9px;
    margin:0 0 14px;
    font-family:var(--f-head);
    font-size:.98rem;
    font-weight:700;
    color:var(--navy);
}

.cf .cf-side-title i { color:var(--blue); }

.cf .cf-choice {
    position:relative;
    display:block;
    margin:0 0 10px;
    cursor:pointer;
}

.cf .cf-choice:last-child { margin-bottom:0; }

.cf .cf-choice input {
    position:absolute;
    opacity:0;
    pointer-events:none;
}

.cf .cf-choice-body {
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:12px 14px;
    border:1px solid var(--line);
    border-radius:16px;
    background:var(--mist);
    transition:.2s ease;
}

.cf .cf-choice-dot {
    width:18px;
    height:18px;
    flex:none;
    margin-top:2px;
    border:2px solid var(--sky);
    border-radius:50%;
    background:#fff;
    position:relative;
}

.cf .cf-choice-dot::after {
    content:"";
    position:absolute;
    inset:3px;
    border-radius:50%;
    background:var(--royal);
    transform:scale(0);
    transition:transform .15s ease;
}

.cf .cf-choice strong {
    display:block;
    font-size:13.5px;
    color:var(--navy);
}

.cf .cf-choice small {
    display:block;
    margin-top:1px;
    font-size:12px;
    color:var(--muted);
    line-height:1.4;
}

.cf .cf-choice:hover .cf-choice-body {
    background:#fff;
    border-color:var(--sky);
}

.cf .cf-choice input:checked + .cf-choice-body {
    background:#fff;
    border-color:var(--blue);
    box-shadow:0 0 0 .18rem rgba(63,115,173,.15);
}

.cf .cf-choice input:checked + .cf-choice-body .cf-choice-dot {
    border-color:var(--royal);
}

.cf .cf-choice input:checked + .cf-choice-body .cf-choice-dot::after {
    transform:scale(1);
}

.cf .cf-choice input:focus-visible + .cf-choice-body {
    outline:2px solid var(--blue);
    outline-offset:2px;
}

/* Guide */
.cf .cf-guide { padding:20px 22px; }

.cf .cf-guide ol {
    margin:0;
    padding:0;
    list-style:none;
    counter-reset:g;
}

.cf .cf-guide li {
    position:relative;
    padding:0 0 12px 34px;
    font-size:12.5px;
    line-height:1.55;
    color:var(--muted);
    counter-increment:g;
}

.cf .cf-guide li:last-child { padding-bottom:0; }

.cf .cf-guide li::before {
    content:counter(g);
    position:absolute;
    left:0;
    top:0;
    width:22px;
    height:22px;
    display:grid;
    place-items:center;
    border-radius:50%;
    background:var(--sky-lt);
    color:var(--royal);
    font:700 11px var(--f-head);
}

.cf .cf-guide li strong {
    display:block;
    color:var(--navy);
    font-size:13px;
}

.cf .cf-note {
    display:flex;
    gap:10px;
    align-items:flex-start;
    margin-top:14px;
    padding:12px 14px;
    border-radius:16px;
    background:var(--warn-soft);
    color:var(--warn);
    font-size:12.5px;
    font-weight:600;
    line-height:1.5;
}

.cf .cf-note i { margin-top:2px; }

/* Alerts */
.cf .cf-alert {
    margin-bottom:1.2rem;
    padding:14px 18px;
    border-radius:16px;
    background:var(--bad-soft);
    color:var(--bad);
    font-weight:600;
}

.cf .cf-alert ul {
    margin:8px 0 0;
    padding-left:20px;
    font-weight:500;
}

/* Actions */
.cf .cf-actions {
    position:sticky;
    bottom:12px;
    z-index:5;
    margin-top:4px;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:14px;
    padding:14px 20px;
    border:1px solid var(--line);
    border-radius:22px;
    background:rgba(255,255,255,.94);
    backdrop-filter:blur(8px);
    box-shadow:0 -10px 30px -22px rgba(18,41,74,.6);
}

.cf .cf-actions-note {
    display:flex;
    align-items:center;
    gap:9px;
    font-size:12.5px;
    color:var(--muted);
}

.cf .cf-actions-note i { color:var(--blue); }

.cf .cf-actions-btns {
    display:flex;
    align-items:center;
    gap:10px;
}

.cf .cf-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:10px 24px;
    border:0;
    border-radius:999px;
    font:700 13.5px var(--f-body);
    cursor:pointer;
    transition:.2s ease;
}

.cf .cf-btn:hover { transform:translateY(-2px); }

.cf .cf-btn:disabled {
    opacity:.65;
    cursor:not-allowed;
    transform:none;
}

.cf .cf-btn.is-primary {
    background:linear-gradient(145deg,var(--blue),var(--royal));
    color:#fff;
    box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
}

.cf .cf-btn.is-ghost {
    background:var(--mist);
    color:var(--royal);
    border:1px solid var(--line);
}

.cf .cf-btn.is-ghost:hover {
    background:var(--sky-lt);
    color:var(--royal);
}

/* Responsive */
@media (max-width:1199.98px) {
    .cf .cf-grid { grid-template-columns:1fr; }
    .cf .cf-side {
        position:static;
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media (max-width:767.98px) {
    .cf .cf-side { grid-template-columns:1fr; }
    .cf .cf-fields { grid-template-columns:1fr; }
    .cf .cf-body { padding:20px 18px; }
    .cf .cf-head { padding:16px 18px; }
    .cf .cf-actions { position:static; }
    .cf .cf-actions-btns { width:100%; }
    .cf .cf-actions-btns .cf-btn { flex:1; }
}

@media (prefers-reduced-motion:reduce) {
    .cf .cf-btn,
    .cf .cf-back,
    .cf .cf-meter i { transition:none; }

    .cf .cf-btn:hover,
    .cf .cf-back:hover { transform:none; }
}
</style>
@endpush

@section('content')
<div class="cf">

    {{-- Top row --}}
    <div class="cf-top">
        <a href="{{ route('super-admin.companies.index') }}" class="cf-back">
            <i class="fas fa-arrow-left"></i> Back to Companies
        </a>

        <div class="cf-steps">
            <span class="cf-step-chip"><b>1</b> Company Details</span>
            <span class="cf-step-chip"><b>2</b> Admin Account</span>
            <span class="cf-step-chip"><b>3</b> Main Branch</span>
            <span class="cf-step-chip">
        </div>
    </div>

    {{-- Server validation errors --}}
    @if ($errors->any())
        <div class="cf-alert">
            <strong>Please check the following details:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('super-admin.companies.store') }}"
          method="POST"
          id="companyForm"
          novalidate>
        @csrf

        <div class="cf-grid">

            {{-- MAIN COLUMN --}}
            <div class="cf-main">

                {{-- STEP 1: COMPANY DETAILS --}}
                <section class="cf-card">
                    <div class="cf-head">
                        <span class="cf-no">1</span>
                        <div>
                            <h5>Company Details</h5>
                            <p>Basic identity and contact information</p>
                        </div>
                    </div>

                    <div class="cf-body">
                        <div class="cf-fields">

                            <div class="cf-field">
                                <label for="company_name">Company Name <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-building lead"></i>
                                    <input type="text" id="company_name" name="company_name"
                                           class="cf-input"
                                           value="{{ old('company_name') }}"
                                           maxlength="120"
                                           autocomplete="off"
                                           placeholder="Enter registered company name"
                                           required>
                                </div>
                            </div>

                            <div class="cf-field">
                                <label for="company_code">Company Code <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-hashtag lead"></i>
                                    <input type="text" id="company_code" name="company_code"
                                           class="cf-input"
                                           value="{{ old('company_code') }}"
                                           maxlength="20"
                                           autocomplete="off"
                                           placeholder="Example: ZAP001"
                                           required>
                                </div>
                                <div class="cf-hint">Unique code: 2–20 letters, numbers, hyphen or underscore.</div>
                            </div>

                            <div class="cf-field">
                                <label for="contact_person">Contact Person</label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-user lead"></i>
                                    <input type="text" id="contact_person" name="contact_person"
                                           class="cf-input"
                                           value="{{ old('contact_person') }}"
                                           maxlength="80"
                                           autocomplete="off"
                                           placeholder="Enter contact person's name">
                                </div>
                            </div>

                            <div class="cf-field">
                                <label for="phone">Phone Number</label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-phone lead"></i>
                                    <input type="text" id="phone" name="phone"
                                           class="cf-input"
                                           value="{{ old('phone') }}"
                                           maxlength="14"
                                           inputmode="tel"
                                           autocomplete="off"
                                           placeholder="10-digit mobile number">
                                </div>
                                <div class="cf-hint">Indian mobile number or landline.</div>
                            </div>

                            <div class="cf-field full">
                                <label for="email">Company Email Address</label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-envelope lead"></i>
                                    <input type="email" id="email" name="email"
                                           class="cf-input"
                                           value="{{ old('email') }}"
                                           maxlength="150"
                                           inputmode="email"
                                           autocomplete="off"
                                           placeholder="company@example.com">
                                </div>
                            </div>

                        </div>
                    </div>
                </section>



                {{-- STEP 2: COMPANY ADMIN ACCOUNT --}}
                <section class="cf-card">
                    <div class="cf-head">
                        <span class="cf-no">2</span>
                        <div>
                            <h5>Company Admin Account</h5>
                            <p>Create the primary administrator login for this company</p>
                        </div>
                    </div>

                    <div class="cf-body">
                        <div class="cf-fields">

                            <div class="cf-field">
                                <label for="admin_name">Admin Name <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-user lead"></i>
                                    <input type="text" id="admin_name" name="admin_name"
                                           class="cf-input"
                                           value="{{ old('admin_name') }}"
                                           maxlength="100"
                                           autocomplete="off"
                                           placeholder="Enter administrator name"
                                           required>
                                </div>
                            </div>

                            <div class="cf-field">
                                <label for="admin_email">Admin Email <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-envelope lead"></i>
                                    <input type="email" id="admin_email" name="admin_email"
                                           class="cf-input"
                                           value="{{ old('admin_email') }}"
                                           maxlength="150"
                                           autocomplete="off"
                                           placeholder="admin@example.com"
                                           required>
                                </div>
                            </div>

                            <div class="cf-field full">
                                <label for="admin_password">Admin Password <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-lock lead"></i>
                                    <input type="password" id="admin_password" name="admin_password"
                                           class="cf-input"
                                           maxlength="128"
                                           autocomplete="new-password"
                                           placeholder="Create administrator password"
                                           required>
                                </div>
                                <div class="cf-hint">Use at least 8 characters. This is the initial Company Admin login password.</div>
                            </div>

                        </div>
                    </div>
                </section>

                {{-- STEP 3: MAIN BRANCH DETAILS --}}
                <section class="cf-card">
                    <div class="cf-head">
                        <span class="cf-no">3</span>
                        <div>
                            <h5>Main Branch Details</h5>
                            <p>Set up the company's first branch</p>
                        </div>
                    </div>

                    <div class="cf-body">
                        <div class="cf-fields">

                            <div class="cf-field">
                                <label for="branch_name">Branch Name <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-store lead"></i>
                                    <input type="text" id="branch_name" name="branch_name"
                                           class="cf-input"
                                           value="{{ old('branch_name', 'Main Branch') }}"
                                           maxlength="120"
                                           autocomplete="off"
                                           placeholder="Main Branch"
                                           required>
                                </div>
                            </div>

                            <div class="cf-field">
                                <label for="branch_code">Branch Code <span class="req">*</span></label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-hashtag lead"></i>
                                    <input type="text" id="branch_code" name="branch_code"
                                           class="cf-input"
                                           value="{{ old('branch_code') }}"
                                           maxlength="20"
                                           autocomplete="off"
                                           placeholder="Example: MAIN01"
                                           required>
                                </div>
                            </div>

                            <div class="cf-field full">
                                <label for="branch_address">Branch Address</label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-map-marker-alt lead"></i>
                                    <input type="text" id="branch_address" name="branch_address"
                                           class="cf-input"
                                           value="{{ old('branch_address') }}"
                                           maxlength="255"
                                           autocomplete="off"
                                           placeholder="Enter branch address">
                                </div>
                            </div>

                            <div class="cf-field full">
                                <label for="branch_phone">Branch Phone</label>
                                <div class="cf-input-wrap has-icon">
                                    <i class="fas fa-phone lead"></i>
                                    <input type="text" id="branch_phone" name="branch_phone"
                                           class="cf-input"
                                           value="{{ old('branch_phone') }}"
                                           maxlength="20"
                                           inputmode="tel"
                                           autocomplete="off"
                                           placeholder="Enter branch phone number">
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

            </div>

            {{-- SIDE COLUMN --}}
            <aside class="cf-side">

                {{-- Live summary --}}
                <section class="cf-card cf-sum">
                    <div class="cf-sum-top">
                        <div class="cf-avatar" id="sumAvatar">?</div>
                        <div style="min-width:0;">
                            <h6 class="cf-sum-name is-empty" id="sumName">Company name</h6>
                            <span class="cf-code" id="sumCode">CODE</span>
                        </div>
                    </div>

                    <ul class="cf-list">
                        <li>
                            <span><i class="fas fa-user"></i> Contact</span>
                            <strong id="sumContact">—</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-envelope"></i> Email</span>
                            <strong id="sumEmail">—</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-phone"></i> Phone</span>
                            <strong id="sumPhone">—</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-database"></i> Database</span>
                            <strong id="sumDb">Auto-generated</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-user-shield"></i> Admin</span>
                            <strong id="sumAdmin">—</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-store"></i> Main Branch</span>
                            <strong id="sumBranch">Main Branch</strong>
                        </li>
                        <li>
                            <span><i class="fas fa-toggle-on"></i> Status</span>
                            <span class="cf-badge is-active" id="sumStatus">Active</span>
                        </li>
                    </ul>
                </section>

                {{-- Progress --}}
                <section class="cf-card cf-prog">
                    <div class="cf-prog-head">
                        Required fields
                        <span id="progText">0 / 7</span>
                    </div>
                    <div class="cf-meter">
                        <i id="progBar"></i>
                    </div>
                    <small id="progNote">Complete all required fields to continue.</small>
                </section>

                {{-- Status --}}
                <section class="cf-card cf-status-card">
                    <h6 class="cf-side-title">
                        <i class="fas fa-toggle-on"></i> Company Status
                    </h6>

                    <label class="cf-choice">
                        <input type="radio" name="status" value="active"
                            {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                        <span class="cf-choice-body">
                            <span class="cf-choice-dot"></span>
                            <span>
                                <strong>Active</strong>
                                <small>Company is enabled on the platform.</small>
                            </span>
                        </span>
                    </label>

                    <label class="cf-choice">
                        <input type="radio" name="status" value="inactive"
                            {{ old('status') == 'inactive' ? 'checked' : '' }}>
                        <span class="cf-choice-body">
                            <span class="cf-choice-dot"></span>
                            <span>
                                <strong>Inactive</strong>
                                <small>Company is registered but disabled.</small>
                            </span>
                        </span>
                    </label>
                </section>

                {{-- Guide --}}
                <section class="cf-card cf-guide">
                    <h6 class="cf-side-title">
                        <i class="fas fa-circle-info"></i> Registration Guide
                    </h6>

                    <ol>
                        <li>
                            <strong>Company details</strong>
                            Enter the official company name and unique company code.
                        </li>
                        <li>
                            <strong>Admin account</strong>
                            These details will create the initial Company Admin login.
                        </li>
                        <li>
                            <strong>Main branch</strong>
                            The first branch will be registered as the company's main branch.
                        </li>
                    </ol>

                    <div class="cf-note">
                        <i class="fas fa-triangle-exclamation"></i>
                       <span>Company registration will create a dedicated database, configure the initial Company Admin account, and register the main branch. Verify all details before submitting.</span>
                    </div>
                </section>

            </aside>
        </div>

        {{-- ACTIONS --}}
        <div class="cf-actions">
            <div class="cf-actions-note">
                <i class="fas fa-shield-alt"></i>
                Review company, admin and main branch details before registration. The tenant database will be provisioned automatically.
            </div>

            <div class="cf-actions-btns">
                <a href="{{ route('super-admin.companies.index') }}" class="cf-btn is-ghost">
                    Cancel
                </a>

                <button type="submit" class="cf-btn is-primary" id="saveCompany">
                    <i class="fas fa-save"></i> Register Company
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('companyForm');
    const el = id => document.getElementById(id);

    const requiredFields = [
        'company_name',
        'company_code',
        'admin_name',
        'admin_email',
        'admin_password',
        'branch_name',
        'branch_code'
    ];

    /* Validation rules */
    const rules = {

      company_name: v => {
    if (!v) return 'Company name is required.';
    if (v.length < 2) return 'Company name must contain at least 2 characters.';
    if (!/^[\p{L}\p{N}][\p{L}\p{N}\p{M} .,&'()\/-]*$/u.test(v)) {
        return 'Company name contains characters that are not allowed.';
    }
},

        company_code: v => {
            if (!v) return 'Company code is required.';
            if (!/^[A-Z0-9][A-Z0-9_-]{1,19}$/.test(v)) {
                return 'Use 2–20 characters: letters, numbers, hyphen or underscore.';
            }
        },

       contact_person: v => {
    if (!v) return;
    if (v.length > 80) return 'Contact person name must not exceed 80 characters.';
},

        email: v => {
            if (!v) return;
            if (!/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/.test(v)) {
                return 'Enter a valid company email address.';
            }
        },

        phone: v => {
            if (!v) return;
            if (!/^([6-9]\d{9}|0[1-9]\d{8,10})$/.test(v)) {
                return 'Enter a valid 10-digit mobile number or landline.';
            }
        },

     admin_name: v => {
    if (!v) return 'Admin name is required.';
    if (v.length < 2 || v.length > 100) {
        return 'Admin name must contain 2–100 characters.';
    }
},

        admin_email: v => {
            if (!v) return 'Admin email is required.';
            if (!/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/.test(v)) {
                return 'Enter a valid administrator email address.';
            }
        },

        admin_password: v => {
            if (!v) return 'Admin password is required.';
            if (v.length < 8) return 'Admin password must contain at least 8 characters.';
            if (v.length > 128) return 'Admin password must not exceed 128 characters.';
        },

        branch_name: v => {
            if (!v) return 'Main branch name is required.';
            if (v.length < 2 || v.length > 120) return 'Branch name must contain 2–120 characters.';
        },

        branch_code: v => {
            if (!v) return 'Branch code is required.';
            if (!/^[A-Z0-9][A-Z0-9_-]{1,19}$/.test(v)) {
                return 'Use 2–20 characters: letters, numbers, hyphen or underscore.';
            }
        },

        branch_address: v => {
            if (v.length > 255) return 'Branch address must not exceed 255 characters.';
        },

        branch_phone: v => {
            if (!v) return;
            if (!/^[0-9+() -]{7,20}$/.test(v)) return 'Enter a valid branch phone number.';
        }
    };

    /* Input cleanup */
    const cleaners = {
        company_name: v => v.replace(/\s{2,}/g, ' ').trim(),
        company_code: v => v.replace(/\s+/g, '').toUpperCase(),
        contact_person: v => v.replace(/\s{2,}/g, ' ').trim(),
        email: v => v.trim().toLowerCase(),
        phone: v => v.replace(/[^\d]/g, '').slice(0, 12),
        admin_name: v => v.replace(/\s{2,}/g, ' ').trim(),
        admin_email: v => v.trim().toLowerCase(),
        branch_name: v => v.replace(/\s{2,}/g, ' ').trim(),
        branch_code: v => v.replace(/\s+/g, '').toUpperCase(),
        branch_address: v => v.trim(),
        branch_phone: v => v.trim()
    };

    const field = name => form.elements[name];

    function errorBox(input) {
        const holder = input.closest('.cf-field');
        let box = holder.querySelector('.cf-error');

        if (!box) {
            box = document.createElement('div');
            box.className = 'cf-error';
            box.setAttribute('role', 'alert');
            holder.appendChild(box);
        }

        return box;
    }

    function paint(input, message) {
        const box = errorBox(input);

        if (message) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            input.setAttribute('aria-invalid', 'true');
            box.textContent = message;
            box.classList.add('show');
        } else {
            input.classList.remove('is-invalid');
            input.classList.toggle('is-valid', input.value.trim() !== '');
            input.removeAttribute('aria-invalid');
            box.textContent = '';
            box.classList.remove('show');
        }
    }

    function validate(name, silent = false) {
        const input = field(name);

        if (!input || !rules[name]) return true;

        if (cleaners[name]) {
            input.value = cleaners[name](input.value);
        }

        const message = rules[name](input.value) || '';

        if (!silent) {
            paint(input, message);
        }

        return message === '';
    }

    function text(id, value, fallback = '—') {
        el(id).textContent = value && value.trim() ? value.trim() : fallback;
    }

    /* Live summary and progress */
    function refresh() {

        const name = field('company_name').value.trim();
        const code = field('company_code').value.trim();

        const nameBox = el('sumName');
        nameBox.textContent = name || 'Company name';
        nameBox.classList.toggle('is-empty', !name);

        el('sumAvatar').textContent = name ? name.charAt(0).toUpperCase() : '?';
        el('sumCode').textContent = code || 'CODE';

        text('sumContact', field('contact_person').value);
        text('sumEmail', field('email').value);
        text('sumPhone', field('phone').value);
    text('sumDb', 'Auto-generated');
        text('sumAdmin', field('admin_email').value);
        text('sumBranch', field('branch_name').value, 'Main Branch');

        const status = form.querySelector('input[name="status"]:checked');
        const badge = el('sumStatus');
        const isActive = !status || status.value === 'active';

        badge.textContent = isActive ? 'Active' : 'Inactive';
        badge.className = 'cf-badge ' + (isActive ? 'is-active' : 'is-inactive');

        const done = requiredFields.filter(name => {
            const input = field(name);
            return input && input.value.trim() !== '' && !rules[name](input.value.trim());
        }).length;

        const total = requiredFields.length;

        el('progText').textContent = done + ' / ' + total;
        el('progBar').style.width = Math.round((done / total) * 100) + '%';
        el('progBar').classList.toggle('is-done', done === total);

        el('progNote').textContent = done === total
            ? 'All required fields are complete.'
            : 'Complete all required fields to continue.';
    }

    /* Input events */
    Object.keys(rules).forEach(function (name) {

        const input = field(name);

        if (!input) return;

        input.addEventListener('blur', function () {
            validate(name);
            refresh();
        });

        input.addEventListener('input', function () {

            if (name === 'phone') {
                input.value = input.value.replace(/[^\d]/g, '');
            }

            if (input.classList.contains('is-invalid') ||
                input.classList.contains('is-valid')) {
                validate(name);
            }

            refresh();
        });
    });

    /* Status */
    form.querySelectorAll('input[name="status"]').forEach(function (radio) {
        radio.addEventListener('change', refresh);
    });
/* Submit validation */
    form.addEventListener('submit', function (event) {

        let firstInvalid = null;

        Object.keys(rules).forEach(function (name) {

            if (!validate(name) && !firstInvalid) {
                firstInvalid = field(name);
            }
        });

        if (firstInvalid) {
            event.preventDefault();

            firstInvalid.scrollIntoView({
                behavior:'smooth',
                block:'center'
            });

            firstInvalid.focus({ preventScroll:true });
            return;
        }

        const button = el('saveCompany');
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
    });

    refresh();
});
</script>
@endpush
