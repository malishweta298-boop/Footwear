@extends('layouts.admin')

@section('title', 'Tax Configuration')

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
        font-family:'DM Sans',sans-serif;
        color:var(--navy-2);
    }

    .zap-ui a { text-decoration:none; }

    /* Page header */
    .zap-ui .zap-hero {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:16px;
        padding:1.4rem 1.8rem;
        margin-bottom:1.3rem;
        border-radius:26px;
        background:linear-gradient(135deg,#DCE8F4,#A9C5E6);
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
        border-radius:18px;
        background:#fff;
        color:var(--blue);
        font-size:24px;
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.15em;
        text-transform:uppercase;
        color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 4px;
        font-family:'Outfit',sans-serif;
        font-weight:700;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
    }

    .zap-ui .zap-page-sub {
        margin:0;
        font-size:13px;
        color:#34527A;
    }

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:10px 20px;
        border:0;
        border-radius:999px;
        font:700 13px 'DM Sans',sans-serif;
        cursor:pointer;
        transition:.2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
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
        padding:7px 14px;
        font-size:12px;
    }

    .zap-ui .zap-icon-btn {
        width:35px;
        height:35px;
        display:inline-grid;
        place-items:center;
        border:0;
        border-radius:10px;
        cursor:pointer;
    }

    .zap-ui .zap-icon-btn.is-edit {
        background:var(--mist);
        color:var(--blue);
    }

    .zap-ui .zap-icon-btn.is-toggle {
        background:#fff;
        border:1px solid var(--line);
        color:var(--muted);
    }

    .zap-ui .zap-icon-btn:hover {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .zap-actions {
        display:flex;
        align-items:center;
        justify-content:center;
        gap:7px;
    }

    .zap-ui .zap-actions form { margin:0; }

    /* Alerts */
    .zap-ui .alert {
        border:0;
        border-radius:14px;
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
        border-radius:24px;
        background:#fff;
        overflow:hidden;
        box-shadow:0 10px 30px -22px rgba(18,41,74,.5);
    }

    .zap-ui .card-header {
        padding:18px 22px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-header h5 {
        margin:0;
        font-family:'Outfit',sans-serif;
        font-size:18px;
        font-weight:700;
        color:var(--navy);
        display:flex;
        align-items:center;
        gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:35px;
        height:35px;
        display:inline-grid;
        place-items:center;
        border-radius:10px;
        background:var(--sky-lt);
        color:var(--blue);
    }

    .zap-ui .card-body { padding:22px; }
    .zap-ui .card-body.flush { padding:0 !important; }

    /* Toolbar */
    .zap-ui .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:14px;
    }

    .zap-ui .zap-toolbar-right {
        display:flex;
        align-items:center;
        flex-wrap:wrap;
        gap:10px;
    }

    .zap-ui .zap-count-pill {
        padding:7px 14px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:12px;
        font-weight:700;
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
        color:var(--muted);
        font-size:12px;
    }

    .zap-ui .zap-search input {
        width:240px;
        padding:9px 14px 9px 36px;
        border:1px solid var(--line);
        border-radius:999px;
        background:var(--mist);
        color:var(--navy);
        font-size:13px;
    }

    /* Form controls */
    .zap-ui .form-label {
        font-size:12.5px;
        font-weight:700;
        color:var(--navy-2);
        margin-bottom:6px;
    }

    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 13px;
        border:1px solid var(--line);
        border-radius:11px;
        background-color:var(--mist);
        color:var(--navy-2);
        font-size:14px;
    }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus,
    .zap-ui .zap-search input:focus {
        outline:none;
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.15);
    }

    .zap-ui .zap-help {
        color:var(--muted);
        font-size:11.5px;
    }

    /* Table */
    .zap-ui .table-responsive {
        width:100%;
        overflow-x:auto;
    }

    .zap-ui .table {
        width:100%;
        min-width:1050px;
        margin-bottom:0;
        border-collapse:separate;
        border-spacing:0;
        color:var(--navy-2);
        background:#fff;
    }

    .zap-ui .table thead th {
        padding:15px 17px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:var(--muted) !important;
        font-size:11px;
        font-weight:700;
        letter-spacing:.07em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-ui .table tbody td {
        padding:16px 17px;
        background:#fff !important;
        border-bottom:1px solid rgba(141,178,218,.25);
        color:var(--navy-2) !important;
        font-family:'DM Sans',sans-serif;
        font-size:13.5px;
        font-weight:500;
        vertical-align:middle;
        white-space:nowrap;
        opacity:1;
        visibility:visible;
    }

    .zap-ui .table tbody tr:last-child td {
        border-bottom:0;
    }

    .zap-ui .table tbody tr:hover td {
        background:var(--mist) !important;
        color:var(--navy-2) !important;
    }

    .zap-ui .zap-index {
        width:55px;
        color:var(--muted) !important;
        font-weight:600 !important;
    }

    .zap-ui .zap-strong {
        color:var(--navy) !important;
        font-weight:700 !important;
    }

    .zap-ui .zap-code {
        display:inline-block;
        padding:5px 10px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:12px;
        font-weight:700;
    }

    .zap-ui .zap-badge {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 11px;
        border-radius:999px;
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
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

    /* Dedicated GST percentage cells */
    .zap-ui .gst-value-cell {
        min-width:95px;
        text-align:center;
        white-space:nowrap;
    }

    .zap-ui .gst-value {
        display:inline-block;
        min-width:65px;
        padding:6px 9px;
        border-radius:8px;
        background:#EEF4FB;
        color:#12294A !important;
        font-size:13px;
        font-weight:700;
        opacity:1 !important;
        visibility:visible !important;
    }

    .zap-ui .gst-total {
        background:#DCE8F4;
        color:#24507F !important;
    }

    .zap-ui .zap-empty {
        padding:45px 20px !important;
        text-align:center;
        color:var(--muted) !important;
        white-space:normal !important;
    }

    .zap-ui .zap-empty i {
        display:block;
        margin-bottom:12px;
        font-size:32px;
        color:var(--sky);
    }

    .zap-ui .zap-empty h6 {
        font-family:'Outfit',sans-serif;
        font-weight:700;
        color:var(--navy);
    }

    /* Pagination */
    .zap-ui .zap-table-foot {
        padding:16px 22px;
        border-top:1px solid var(--line);
        background:var(--mist);
    }

    .zap-ui .pagination {
        margin:0;
        gap:4px;
    }

    .zap-ui .page-link {
        border:0;
        border-radius:9px !important;
        background:#fff;
        color:var(--royal);
        font-weight:600;
    }

    .zap-ui .page-item.active .page-link {
        background:var(--blue);
        color:#fff;
    }

    /* Modals */
    .zap-ui .zap-modal {
        display:none;
        position:fixed;
        inset:0;
        z-index:9999;
        align-items:center;
        justify-content:center;
        padding:20px;
        background:rgba(18,41,74,.58);
        overflow-y:auto;
    }

    .zap-ui .zap-modal.show { display:flex; }

    .zap-ui .zap-modal-dialog {
        width:100%;
        max-width:600px;
        margin:auto;
        background:#fff;
        border-radius:22px;
        overflow:hidden;
        box-shadow:0 20px 55px rgba(18,41,74,.25);
    }

    .zap-ui .zap-modal-header {
        padding:18px 23px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .zap-ui .zap-modal-header h5 {
        margin:0;
        font-family:'Outfit',sans-serif;
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .zap-modal-close {
        width:34px;
        height:34px;
        border:0;
        border-radius:9px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:21px;
        cursor:pointer;
    }

    .zap-ui .zap-modal-body { padding:23px; }

    .zap-ui .zap-modal-footer {
        padding:15px 23px;
        border-top:1px solid var(--line);
        background:var(--mist);
        display:flex;
        justify-content:flex-end;
        gap:9px;
    }

    @media(max-width:767px) {
        .zap-ui .zap-hero { padding:18px; }
        .zap-ui .zap-toolbar,
        .zap-ui .zap-toolbar-right { align-items:flex-start; }
        .zap-ui .zap-search,
        .zap-ui .zap-search input { width:100%; }
        .zap-ui .card-header { padding:16px; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- PAGE HEADER --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-percentage"></i>
            </div>

            <div>
                <p class="zap-crumb">GST &amp; Tax / Tax Management</p>
                <h3 class="zap-page-title">Tax Configuration</h3>
                <p class="zap-page-sub">
                    Configure GST rates and manage CGST, SGST and IGST percentages.
                </p>
            </div>
        </div>

        <button type="button" class="zap-btn is-primary"
                onclick="openTaxModal('addTaxModal')">
            <i class="fas fa-plus"></i> Add Tax Rate
        </button>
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

    {{-- TAX REGISTER --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">

                <h5>
                    <span class="zap-title-ico">
                        <i class="fas fa-list-alt"></i>
                    </span>
                    Tax Rate Register
                </h5>

                <div class="zap-toolbar-right">

                    <form method="GET"
                          action="{{ route('gst.tax-configuration.index') }}"
                          class="d-flex align-items-center gap-2 flex-wrap">

                        <label class="zap-search">
                            <i class="fas fa-search"></i>
                            <input type="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search tax name or code...">
                        </label>

                        <select name="status" class="form-select"
                                style="width:auto;min-width:125px;">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>

                        <button type="submit" class="zap-btn is-primary sm">
                            <i class="fas fa-search"></i> Search
                        </button>

                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('gst.tax-configuration.index') }}"
                               class="zap-btn is-edit sm">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        @endif

                    </form>

                    <span class="zap-count-pill">
                        {{ $taxRates->total() }} total
                    </span>

                </div>
            </div>
        </div>

        <div class="card-body flush table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tax Name</th>
                        <th>Tax Code</th>
                        <th>Tax Type</th>
                        <th>Total Rate</th>
                        <th class="text-center">CGST</th>
                        <th class="text-center">SGST</th>
                        <th class="text-center">IGST</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($taxRates as $tax)
                        <tr>

                            <td class="zap-index">
                                {{ $taxRates->firstItem() + $loop->index }}
                            </td>

                            <td class="zap-strong">
                                {{ $tax->tax_name }}
                            </td>

                            <td>
                                <span class="zap-code">{{ $tax->tax_code }}</span>
                            </td>

                            <td>
                                <span class="zap-badge is-info">
                                    {{ $tax->tax_type }}
                                </span>
                            </td>

                            <td>
                                <span class="gst-value gst-total">
                                    {{ number_format((float)$tax->tax_percentage, 2) }}%
                                </span>
                            </td>

                            <td class="gst-value-cell">
                                <span class="gst-value">
                                    {{ number_format((float)$tax->cgst_percentage, 2) }}%
                                </span>
                            </td>

                            <td class="gst-value-cell">
                                <span class="gst-value">
                                    {{ number_format((float)$tax->sgst_percentage, 2) }}%
                                </span>
                            </td>

                            <td class="gst-value-cell">
                                <span class="gst-value">
                                    {{ number_format((float)$tax->igst_percentage, 2) }}%
                                </span>
                            </td>

                            <td>
                                @if($tax->is_active)
                                    <span class="zap-badge is-active">Active</span>
                                @else
                                    <span class="zap-badge is-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">

                                    <button type="button"
                                            class="zap-icon-btn is-edit"
                                            title="Edit Tax Rate"
                                            onclick="openTaxEdit(this)"
                                            data-id="{{ $tax->id }}"
                                            data-name="{{ $tax->tax_name }}"
                                            data-code="{{ $tax->tax_code }}"
                                            data-type="{{ $tax->tax_type }}"
                                            data-total="{{ $tax->tax_percentage }}"
                                            data-cgst="{{ $tax->cgst_percentage }}"
                                            data-sgst="{{ $tax->sgst_percentage }}"
                                            data-igst="{{ $tax->igst_percentage }}">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <form action="{{ route('gst.tax-configuration.toggle-status', $tax->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to change this tax rate status?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="zap-icon-btn is-toggle"
                                                title="{{ $tax->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas {{ $tax->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="zap-empty">
                                <i class="fas fa-percentage"></i>
                                <h6>No Tax Rates Found</h6>
                                <p>Add your first tax rate to configure GST.</p>

                                <button type="button" class="zap-btn is-primary"
                                        onclick="openTaxModal('addTaxModal')">
                                    <i class="fas fa-plus"></i> Add First Tax Rate
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($taxRates->hasPages())
            <div class="zap-table-foot">
                {{ $taxRates->links() }}
            </div>
        @endif

    </div>
</div>

{{-- ADD TAX MODAL --}}
<div class="zap-ui">
    <div class="zap-modal" id="addTaxModal">

        <div class="zap-modal-dialog">

            <div class="zap-modal-header">
                <h5><i class="fas fa-plus-circle me-2"></i>Add Tax Rate</h5>

                <button type="button" class="zap-modal-close"
                        onclick="closeTaxModal('addTaxModal')">&times;</button>
            </div>

            <form method="POST" action="{{ route('gst.tax-configuration.store') }}">
                @csrf

                <div class="zap-modal-body">

                    <div class="mb-3">
                        <label class="form-label">Tax Name *</label>
                        <input type="text" name="tax_name" class="form-control"
                               maxlength="100" placeholder="Example: GST 18%" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tax Code *</label>
                        <input type="text" name="tax_code" class="form-control"
                               maxlength="50" placeholder="Example: GST18" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tax Type *</label>
                            <select name="tax_type" class="form-select" required>
                                <option value="GST">GST</option>
                                <option value="OTHER">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Total Tax Percentage *</label>
                            <div class="input-group">
                                <input type="number" name="tax_percentage"
                                       class="form-control" min="0" max="100"
                                       step="0.01" placeholder="18.00" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">CGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="cgst_percentage"
                                       class="form-control" min="0" max="100"
                                       step="0.01" value="0">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">SGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="sgst_percentage"
                                       class="form-control" min="0" max="100"
                                       step="0.01" value="0">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">IGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="igst_percentage"
                                       class="form-control" min="0" max="100"
                                       step="0.01" value="0">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="zap-help mt-3">
                        For intra-state GST, configure the CGST and SGST split.
                        For inter-state GST, configure the IGST percentage.
                    </div>

                </div>

                <div class="zap-modal-footer">
                    <button type="button" class="zap-btn is-edit"
                            onclick="closeTaxModal('addTaxModal')">Cancel</button>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Save Tax Rate
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- EDIT TAX MODAL --}}
<div class="zap-ui">
    <div class="zap-modal" id="editTaxModal">

        <div class="zap-modal-dialog">

            <div class="zap-modal-header">
                <h5><i class="fas fa-edit me-2"></i>Edit Tax Rate</h5>

                <button type="button" class="zap-modal-close"
                        onclick="closeTaxModal('editTaxModal')">&times;</button>
            </div>

            <form method="POST" id="editTaxForm">
                @csrf
                @method('PUT')

                <div class="zap-modal-body">

                    <div class="mb-3">
                        <label class="form-label">Tax Name *</label>
                        <input type="text" name="tax_name" id="edit_tax_name"
                               class="form-control" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tax Code *</label>
                        <input type="text" name="tax_code" id="edit_tax_code"
                               class="form-control" maxlength="50" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tax Type *</label>
                            <select name="tax_type" id="edit_tax_type"
                                    class="form-select" required>
                                <option value="GST">GST</option>
                                <option value="OTHER">Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Total Tax Percentage *</label>
                            <div class="input-group">
                                <input type="number" name="tax_percentage"
                                       id="edit_tax_total" class="form-control"
                                       min="0" max="100" step="0.01" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">CGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="cgst_percentage"
                                       id="edit_tax_cgst" class="form-control"
                                       min="0" max="100" step="0.01">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">SGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="sgst_percentage"
                                       id="edit_tax_sgst" class="form-control"
                                       min="0" max="100" step="0.01">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">IGST Percentage</label>
                            <div class="input-group">
                                <input type="number" name="igst_percentage"
                                       id="edit_tax_igst" class="form-control"
                                       min="0" max="100" step="0.01">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="zap-modal-footer">
                    <button type="button" class="zap-btn is-edit"
                            onclick="closeTaxModal('editTaxModal')">Cancel</button>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Update Tax Rate
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function openTaxModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeTaxModal(id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    function openTaxEdit(button) {
        const id = button.dataset.id;

        document.getElementById('editTaxForm').action =
            "{{ url('/gst/tax-configuration') }}/" + id;

        document.getElementById('edit_tax_name').value =
            button.dataset.name || '';

        document.getElementById('edit_tax_code').value =
            button.dataset.code || '';

        document.getElementById('edit_tax_type').value =
            button.dataset.type || 'GST';

        document.getElementById('edit_tax_total').value =
            button.dataset.total || '0';

        document.getElementById('edit_tax_cgst').value =
            button.dataset.cgst || '0';

        document.getElementById('edit_tax_sgst').value =
            button.dataset.sgst || '0';

        document.getElementById('edit_tax_igst').value =
            button.dataset.igst || '0';

        openTaxModal('editTaxModal');
    }

    document.querySelectorAll('.zap-ui .zap-modal').forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.zap-ui .zap-modal.show').forEach(function(modal) {
                modal.classList.remove('show');
            });

            document.body.style.overflow = '';
        }
    });
</script>

@endsection