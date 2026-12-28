
@extends('layouts.admin')

@section('title', 'HSN & Tax Master')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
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
        --f-head:'Outfit',system-ui,sans-serif;
        --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2);
        font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    /* Hero */
    .zap-ui .zap-hero {
        position:relative;
        overflow:hidden;
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:16px;
        padding:1.4rem 1.8rem;
        margin-bottom:1.3rem;
        border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:"";
        position:absolute;
        right:-70px;
        top:-120px;
        width:320px;
        height:320px;
        border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:"";
        position:absolute;
        left:42%;
        bottom:-130px;
        width:210px;
        height:210px;
        border-radius:50%;
        background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * {
        position:relative;
        z-index:1;
    }

    .zap-ui .zap-hero-main {
        display:flex;
        align-items:center;
        gap:16px;
    }

    .zap-ui .zap-hero-ico {
        width:60px;
        height:60px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:20px;
        background:#fff;
        color:var(--blue);
        font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.18em;
        text-transform:uppercase;
        color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px;
        font-family:var(--f-head);
        font-weight:700;
        letter-spacing:-.02em;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
        line-height:1.1;
    }

    .zap-ui .zap-page-sub {
        margin:0;
        font-size:13.5px;
        color:#34527A;
    }

    .zap-ui .zap-hero-actions {
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:10px 22px;
        border:0;
        border-radius:999px;
        font:700 13.5px var(--f-body);
        cursor:pointer;
        transition:transform .2s ease,box-shadow .2s ease,background .2s ease,color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn:focus-visible {
        outline:2px solid var(--royal);
        outline-offset:3px;
    }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover {
        color:#fff;
        box-shadow:0 16px 26px -14px rgba(36,80,127,1);
    }

    .zap-ui .zap-btn.is-white {
        background:#fff;
        color:var(--royal);
    }

    .zap-ui .zap-btn.is-white:hover {
        background:var(--royal);
        color:#fff;
    }

    .zap-ui .zap-btn.is-edit {
        background:var(--mist);
        color:var(--blue);
    }

    .zap-ui .zap-btn.is-edit:hover {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .zap-btn.sm {
        padding:6px 14px;
        font-size:12.5px;
    }

    /* Action buttons */
    .zap-ui .zap-actions {
        display:flex;
        align-items:center;
        justify-content:center;
        gap:7px;
    }

    .zap-ui .zap-actions form {
        margin:0;
        display:inline-flex;
    }

    .zap-ui .zap-icon-btn {
        width:34px;
        height:34px;
        flex:none;
        display:inline-grid;
        place-items:center;
        border:1px solid transparent;
        border-radius:11px;
        font-size:13px;
        cursor:pointer;
        padding:0;
        transition:background .2s ease,color .2s ease,transform .2s ease;
    }

    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-icon-btn.is-edit {
        background:var(--mist);
        color:var(--blue);
    }

    .zap-ui .zap-icon-btn.is-edit:hover {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .zap-icon-btn.is-toggle {
        background:transparent;
        border-color:var(--line);
        color:var(--muted);
    }

    .zap-ui .zap-icon-btn.is-toggle:hover {
        background:var(--sky-lt);
        color:var(--royal);
    }

    /* Alerts */
    .zap-ui .alert {
        border:0;
        border-radius:16px;
        font-weight:600;
    }

    .zap-ui .alert-success {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .alert-danger {
        background:var(--bad-soft);
        color:var(--bad);
    }

    /* Card */
    .zap-ui .card {
        border:0;
        border-radius:26px;
        background:#fff;
        overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 24px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-header h5 {
        margin:0;
        font-family:var(--f-head);
        font-size:1.12rem;
        font-weight:700;
        color:var(--navy);
        display:flex;
        align-items:center;
        gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px;
        height:34px;
        display:inline-grid;
        place-items:center;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
        font-size:.9rem;
    }

    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush { padding:0 !important; }

    /* Toolbar */
    .zap-ui .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    .zap-ui .zap-toolbar-right {
        display:flex;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
    }

    .zap-ui .zap-count-pill {
        padding:6px 14px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-ui .zap-search {
        position:relative;
        margin:0;
    }

    .zap-ui .zap-search i {
        position:absolute;
        left:14px;
        top:50%;
        transform:translateY(-50%);
        font-size:12px;
        color:var(--muted);
        pointer-events:none;
    }

    .zap-ui .zap-search input {
        width:250px;
        max-width:100%;
        padding:9px 14px 9px 36px;
        border:1px solid var(--line);
        border-radius:999px;
        background:var(--mist);
        color:var(--navy-2);
        font-size:13px;
    }

    .zap-ui .zap-search input:focus {
        outline:none;
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    /* Forms */
    .zap-ui .form-label {
        font-size:12.5px;
        font-weight:700;
        color:var(--navy-2);
        margin-bottom:6px;
    }

    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 14px;
        border:1px solid var(--line);
        border-radius:12px;
        background-color:var(--mist);
        color:var(--navy-2);
        font-size:14px;
    }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        outline:none;
        border-color:var(--blue);
        background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .zap-help {
        color:var(--muted);
        font-size:11.5px;
        margin-top:6px;
    }

    /* Table */
    .zap-ui .table {
        --bs-table-bg:transparent;
        --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2);
        margin-bottom:0;
        color:var(--navy-2);
    }

    .zap-ui .table thead th {
        padding:14px 20px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:11.5px;
        font-weight:700;
        letter-spacing:.08em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-ui .table td {
        padding:15px 20px;
        border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle;
        font-size:14px;
    }

    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }

    .zap-ui .zap-code {
        display:inline-block;
        padding:4px 10px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:12px;
        font-weight:700;
        letter-spacing:.05em;
    }

    /* Badges */
    .zap-ui .zap-badge {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:4px 12px;
        border-radius:999px;
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-ui .zap-badge.has-dot::before {
        content:"";
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
    }

    .zap-ui .zap-badge.is-active {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .zap-badge.is-inactive {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-ui .zap-badge.is-info {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .zap-badge.is-muted {
        background:var(--mist);
        color:var(--muted);
    }

    /* Empty state and pagination */
    .zap-ui .zap-empty {
        padding:48px 20px !important;
        text-align:center;
        color:var(--muted);
    }

    .zap-ui .zap-empty i.big {
        display:block;
        margin-bottom:12px;
        font-size:34px;
        color:var(--sky);
    }

    .zap-ui .zap-empty h6 {
        font-family:var(--f-head);
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .zap-table-foot {
        padding:16px 24px;
        border-top:1px solid var(--line);
        background:var(--mist);
    }

    .zap-ui .pagination { margin:0; gap:4px; }

    .zap-ui .page-link {
        border:0;
        border-radius:10px !important;
        background:#fff;
        color:var(--royal);
        font-weight:600;
    }

    .zap-ui .page-link:hover {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .page-item.active .page-link {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .page-item.disabled .page-link {
        background:transparent;
        color:var(--muted);
    }

    /* Modal */
    .zap-ui .zap-modal {
        display:none;
        position:fixed;
        inset:0;
        z-index:9999;
        align-items:center;
        justify-content:center;
        padding:20px;
        background:rgba(18,41,74,.55);
        overflow-y:auto;
    }

    .zap-ui .zap-modal.show { display:flex; }

    .zap-ui .zap-modal-dialog {
        width:100%;
        max-width:540px;
        margin:auto;
        background:#fff;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 20px 55px rgba(18,41,74,.25);
    }

    .zap-ui .zap-modal-header {
        padding:19px 24px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .zap-ui .zap-modal-header h5 {
        margin:0;
        font-family:var(--f-head);
        font-weight:700;
        color:var(--navy);
        font-size:18px;
    }

    .zap-ui .zap-modal-close {
        border:0;
        background:var(--sky-lt);
        color:var(--royal);
        width:32px;
        height:32px;
        border-radius:10px;
        font-size:20px;
        cursor:pointer;
    }

    .zap-ui .zap-modal-body { padding:24px; }

    .zap-ui .zap-modal-footer {
        padding:16px 24px;
        border-top:1px solid var(--line);
        background:var(--mist);
        display:flex;
        justify-content:flex-end;
        gap:9px;
    }

    @media(max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-search,
        .zap-ui .zap-search input { width:100%; }
        .zap-ui .card-header,
        .zap-ui .card-body { padding:16px; }
    }

    @media(prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn,
        .zap-ui .zap-icon-btn,
        .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover,
        .zap-ui .zap-icon-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- PAGE HEADER --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-barcode"></i>
            </div>

            <div>
                <p class="zap-crumb">GST &amp; Tax / Product Classification</p>
                <h3 class="zap-page-title">HSN &amp; Tax Master</h3>
                <p class="zap-page-sub">
                    Manage product HSN classifications and their applicable GST rates.
                </p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <button type="button" class="zap-btn is-primary" onclick="openHsnModal('addHsnModal')">
                <i class="fas fa-plus"></i>
                Add HSN Code
            </button>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    {{-- HSN REGISTER --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">

                <h5>
                    <span class="zap-title-ico">
                        <i class="fas fa-list-alt"></i>
                    </span>
                    HSN Code Register
                </h5>

                <div class="zap-toolbar-right">

                    <form method="GET"
                          action="{{ route('gst.hsn.index') }}"
                          class="d-flex align-items-center gap-2 flex-wrap">

                        <label class="zap-search">
                            <i class="fas fa-search"></i>
                            <input type="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search HSN code or description..."
                                   aria-label="Search HSN codes">
                        </label>

                        <select name="status"
                                class="form-select"
                                style="width:auto;min-width:130px;border-radius:999px;font-size:13px;">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>

                        <button type="submit" class="zap-btn is-primary sm">
                            <i class="fas fa-search"></i>
                            Search
                        </button>

                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('gst.hsn.index') }}" class="zap-btn is-edit sm">
                                <i class="fas fa-redo"></i>
                                Reset
                            </a>
                        @endif

                    </form>

                    <span class="zap-count-pill">{{ $hsnCodes->total() }} total</span>

                </div>
            </div>
        </div>

        <div class="card-body flush table-responsive">

            <table class="table align-middle table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>HSN Code</th>
                        <th>Description</th>
                        <th>Applicable Tax Rate</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($hsnCodes as $hsn)

                        <tr>

                            <td class="zap-index">
                                {{ $hsnCodes->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="zap-code">{{ $hsn->hsn_code }}</span>
                            </td>

                            <td class="zap-strong">
                                {{ $hsn->description }}
                            </td>

                            <td>
                                @if($hsn->taxRate)
                                    <span class="zap-badge is-info">
                                        {{ number_format((float)$hsn->taxRate->tax_percentage, 2) }}%
                                    </span>

                                    <div class="small mt-1" style="color:var(--muted);">
                                        {{ $hsn->taxRate->tax_name }}
                                    </div>
                                @else
                                    <span class="zap-badge is-muted">
                                        Not assigned
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($hsn->is_active)
                                    <span class="zap-badge has-dot is-active">Active</span>
                                @else
                                    <span class="zap-badge has-dot is-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">

                                    <button type="button"
                                            class="zap-icon-btn is-edit"
                                            title="Edit HSN"
                                            aria-label="Edit HSN"
                                            onclick="openHsnModal('editHsnModal{{ $hsn->id }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <form action="{{ route('gst.hsn.toggle-status', $hsn->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to change this HSN status?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="zap-icon-btn is-toggle"
                                                title="{{ $hsn->is_active ? 'Deactivate' : 'Activate' }}"
                                                aria-label="{{ $hsn->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas {{ $hsn->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="zap-empty">
                                <i class="fas fa-barcode big"></i>
                                <h6>No HSN Codes Found</h6>
                                <p class="mb-3">
                                    Add your first HSN classification to get started.
                                </p>

                                <button type="button"
                                        class="zap-btn is-primary"
                                        onclick="openHsnModal('addHsnModal')">
                                    <i class="fas fa-plus"></i>
                                    Add First HSN Code
                                </button>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        @if($hsnCodes->hasPages())
            <div class="zap-table-foot">
                {{ $hsnCodes->links() }}
            </div>
        @endif

    </div>
</div>

{{-- ADD HSN MODAL --}}
<div class="zap-ui">

    <div class="zap-modal" id="addHsnModal">

        <div class="zap-modal-dialog">

            <div class="zap-modal-header">
                <h5>
                    <i class="fas fa-plus-circle me-2"></i>
                    Add HSN Code
                </h5>

                <button type="button"
                        class="zap-modal-close"
                        onclick="closeHsnModal('addHsnModal')">
                    &times;
                </button>
            </div>

            <form method="POST" action="{{ route('gst.hsn.store') }}">

                @csrf

                <div class="zap-modal-body">

                    <div class="mb-3">
                        <label class="form-label">
                            HSN Code <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="hsn_code"
                               class="form-control"
                               value="{{ old('hsn_code') }}"
                               maxlength="20"
                               placeholder="Enter HSN code"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Description <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="description"
                               class="form-control"
                               value="{{ old('description') }}"
                               maxlength="255"
                               placeholder="Enter product classification description"
                               required>
                    </div>

                    <div>
                        <label class="form-label">Applicable Tax Rate</label>

                        <select name="tax_rate_id" class="form-select">
                            <option value="">Select tax rate (optional)</option>

                            @foreach($taxRates as $rate)
                                <option value="{{ $rate->id }}"
                                    {{ old('tax_rate_id') == $rate->id ? 'selected' : '' }}>
                                    {{ $rate->tax_name }} -
                                    {{ number_format((float)$rate->tax_percentage, 2) }}%
                                </option>
                            @endforeach

                        </select>

                        <div class="zap-help">
                            Choose a tax rate configured in the Tax Master.
                        </div>
                    </div>

                </div>

                <div class="zap-modal-footer">

                    <button type="button"
                            class="zap-btn is-edit"
                            onclick="closeHsnModal('addHsnModal')">
                        Cancel
                    </button>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i>
                        Save HSN Code
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- EDIT HSN MODALS --}}
@foreach($hsnCodes as $hsn)

    <div class="zap-ui">

        <div class="zap-modal" id="editHsnModal{{ $hsn->id }}">

            <div class="zap-modal-dialog">

                <div class="zap-modal-header">
                    <h5>
                        <i class="fas fa-edit me-2"></i>
                        Edit HSN Code
                    </h5>

                    <button type="button"
                            class="zap-modal-close"
                            onclick="closeHsnModal('editHsnModal{{ $hsn->id }}')">
                        &times;
                    </button>
                </div>

                <form method="POST"
                      action="{{ route('gst.hsn.update', $hsn->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="zap-modal-body">

                        <div class="mb-3">
                            <label class="form-label">
                                HSN Code <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="hsn_code"
                                   class="form-control"
                                   value="{{ $hsn->hsn_code }}"
                                   maxlength="20"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Description <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="description"
                                   class="form-control"
                                   value="{{ $hsn->description }}"
                                   maxlength="255"
                                   required>
                        </div>

                        <div>
                            <label class="form-label">Applicable Tax Rate</label>

                            <select name="tax_rate_id" class="form-select">

                                <option value="">No tax rate assigned</option>

                                @foreach($taxRates as $rate)
                                    <option value="{{ $rate->id }}"
                                        {{ $hsn->tax_rate_id == $rate->id ? 'selected' : '' }}>
                                        {{ $rate->tax_name }} -
                                        {{ number_format((float)$rate->tax_percentage, 2) }}%
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                    <div class="zap-modal-footer">

                        <button type="button"
                                class="zap-btn is-edit"
                                onclick="closeHsnModal('editHsnModal{{ $hsn->id }}')">
                            Cancel
                        </button>

                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-save"></i>
                            Update HSN Code
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endforeach

{{-- MODAL SCRIPT --}}
<script>
    function openHsnModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeHsnModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    document.querySelectorAll('.zap-modal').forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.zap-modal.show').forEach(function(modal) {
                modal.classList.remove('show');
            });

            document.body.style.overflow = '';
        }
    });
</script>

@endsection
