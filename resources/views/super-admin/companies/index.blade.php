@extends('super-admin.layouts.app')

@section('title', 'Company Management')
@section('page-heading', 'Company Management')
@section('page-description', 'Manage registered companies and database connections.')

@push('styles')
<style>
    .zap-company {
        --navy:#12294A;
        --navy-2:#17375C;
        --royal:#24507F;
        --blue:#3F73AD;
        --sky:#8DB2DA;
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
        min-width:0;
        width:100%;
    }

    .zap-company a { text-decoration:none; }

    .zap-company .zap-hero {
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

    .zap-company .zap-hero::before {
        content:"";
        position:absolute;
        right:-70px;
        top:-120px;
        width:320px;
        height:320px;
        border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-company .zap-hero::after {
        content:"";
        position:absolute;
        left:42%;
        bottom:-130px;
        width:210px;
        height:210px;
        border-radius:50%;
        background:rgba(255,255,255,.3);
    }

    .zap-company .zap-hero > * {
        position:relative;
        z-index:1;
    }

    .zap-company .zap-hero-main {
        display:flex;
        align-items:center;
        gap:16px;
    }

    .zap-company .zap-hero-ico {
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

    .zap-company .zap-crumb {
        margin:0 0 4px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.18em;
        text-transform:uppercase;
        color:var(--royal);
    }

    .zap-company .zap-page-title {
        margin:0 0 3px;
        font-family:var(--f-head);
        font-weight:700;
        letter-spacing:-.02em;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
        line-height:1.1;
    }

    .zap-company .zap-page-sub {
        margin:0;
        font-size:13.5px;
        color:#34527A;
    }

    .zap-company .zap-hero-actions {
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .zap-company .zap-btn {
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

    .zap-company .zap-btn:hover {
        transform:translateY(-2px);
    }

    .zap-company .zap-btn:focus-visible {
        outline:2px solid var(--royal);
        outline-offset:3px;
    }

    .zap-company .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-company .zap-btn.is-primary:hover {
        color:#fff;
        box-shadow:0 16px 26px -14px rgba(36,80,127,1);
    }

    .zap-company .zap-btn.is-edit {
        background:var(--mist);
        color:var(--blue);
    }

    .zap-company .zap-btn.is-edit:hover {
        background:var(--blue);
        color:#fff;
    }

    .zap-company .zap-icon-btn {
        width:35px;
        height:35px;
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

    .zap-company .zap-icon-btn:hover {
        transform:translateY(-2px);
    }

    .zap-company .zap-icon-btn.is-view {
        background:#E7F0FB;
        color:#24507F;
    }

    .zap-company .zap-icon-btn.is-view:hover {
        background:#24507F;
        color:#fff;
    }

    .zap-company .zap-icon-btn.is-edit {
        background:#EEF4FB;
        color:#3F73AD;
    }

    .zap-company .zap-icon-btn.is-edit:hover {
        background:#3F73AD;
        color:#fff;
    }

    /* Delete button */
    .zap-company .zap-icon-btn.is-delete {
        background:#FBE6E5;
        color:#C0524F;
    }

    .zap-company .zap-icon-btn.is-delete:hover {
        background:#C0524F;
        color:#fff;
    }

    .zap-company .zap-actions form {
        display:inline-flex;
        margin:0;
    }

    .zap-company .alert {
        border:0;
        border-radius:16px;
        font-weight:600;
    }

    .zap-company .alert-success {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-company .alert-danger {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-company .card {
        border:0;
        border-radius:26px;
        background:#fff;
        overflow:hidden;
        margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
        min-width:0;
    }

    .zap-company .card-header {
        padding:18px 24px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-company .card-title,
    .zap-company .card-header h5 {
        margin:0;
        font-family:var(--f-head);
        font-size:1.12rem;
        font-weight:700;
        color:var(--navy);
        display:flex;
        align-items:center;
        gap:10px;
    }

    .zap-company .zap-title-ico {
        width:34px;
        height:34px;
        display:inline-grid;
        place-items:center;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
        font-size:.9rem;
    }

    .zap-company .card-body {
        padding:24px;
    }

    .zap-company .zap-card-body {
        padding:0 !important;
    }

    .zap-company .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    .zap-company .zap-toolbar-right {
        display:flex;
        align-items:center;
        gap:12px;
        flex-wrap:wrap;
    }

    .zap-company .zap-count-pill {
        padding:6px 14px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-company .zap-search {
        position:relative;
        margin:0;
    }

    .zap-company .zap-search i {
        position:absolute;
        left:14px;
        top:50%;
        transform:translateY(-50%);
        font-size:12px;
        color:var(--muted);
        pointer-events:none;
    }

    .zap-company .zap-search input {
        width:250px;
        max-width:100%;
        padding:9px 14px 9px 36px;
        border:1px solid var(--line);
        border-radius:999px;
        background:var(--mist);
        color:var(--navy-2);
        font-size:13px;
    }

    .zap-company .zap-search input:focus {
        outline:none;
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-company .form-label {
        font-size:12.5px;
        font-weight:700;
        color:var(--navy-2);
        margin-bottom:6px;
    }

    .zap-company .form-control,
    .zap-company .form-select {
        min-height:42px;
        padding:10px 14px;
        border:1px solid var(--line);
        border-radius:12px;
        background-color:var(--mist);
        color:var(--navy-2);
        font-size:13px;
    }

    .zap-company .form-control:focus,
    .zap-company .form-select:focus {
        outline:none;
        border-color:var(--blue);
        background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-company .zap-filter {
        display:grid;
        grid-template-columns:2fr 1fr 1fr 1fr auto;
        gap:16px;
        align-items:end;
    }

    .zap-company .zap-filter-actions {
        display:flex;
        gap:8px;
    }

    /* Horizontal table scrolling */
    .zap-company .zap-table-scroll {
        display:block;
        width:100%;
        max-width:100%;
        overflow-x:scroll !important;
        overflow-y:hidden;
        -webkit-overflow-scrolling:touch;
        overscroll-behavior-x:contain;
        scrollbar-width:thin;
        scrollbar-color:#8DB2DA #EEF4FB;
    }

    .zap-company .zap-table-scroll::-webkit-scrollbar {
        height:10px;
    }

    .zap-company .zap-table-scroll::-webkit-scrollbar-track {
        background:#EEF4FB;
        border-radius:10px;
    }

    .zap-company .zap-table-scroll::-webkit-scrollbar-thumb {
        background:#8DB2DA;
        border-radius:10px;
        border:2px solid #EEF4FB;
    }

    .zap-company .zap-table-scroll::-webkit-scrollbar-thumb:hover {
        background:#3F73AD;
    }

    .zap-company .table {
        --bs-table-bg:transparent;
        --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2);
        margin-bottom:0;
        color:var(--navy-2);
        width:100%;
        min-width:1350px;
        table-layout:auto;
    }

    .zap-company .table thead th {
        padding:14px 18px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:11.5px;
        font-weight:700;
        letter-spacing:.08em;
        text-transform:uppercase;
        white-space:nowrap;
        vertical-align:middle;
    }

    .zap-company .table td {
        padding:15px 18px;
        border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle;
        font-size:13px;
        color:#26364b;
    }

    .zap-company .table tbody tr:last-child td {
        border-bottom:0;
    }

    .zap-company .table tbody tr {
        transition:background .15s ease;
    }

    .zap-company .zap-index {
        width:56px;
        color:var(--muted) !important;
        font-weight:600;
    }

    .zap-company .nowrap {
        white-space:nowrap;
    }

    .zap-company .zap-company-info {
        display:flex;
        align-items:center;
        gap:11px;
        min-width:190px;
    }

    .zap-company .zap-company-avatar {
        width:39px;
        height:39px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:12px;
        background:linear-gradient(145deg,var(--sky),var(--blue));
        color:#fff;
        font-family:var(--f-head);
        font-size:15px;
        font-weight:700;
    }

    .zap-company .zap-company-name {
        display:block;
        font-weight:700;
        color:var(--navy);
        line-height:1.3;
    }

    .zap-company .zap-company-sub {
        display:block;
        margin-top:3px;
        font-size:11px;
        color:var(--muted);
    }

    .zap-company .zap-code {
        display:inline-block;
        padding:5px 11px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-company .zap-badge {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 12px;
        border-radius:999px;
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-company .zap-badge.has-dot::before {
        content:"";
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
    }

    .zap-company .zap-badge.is-active {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-company .zap-badge.is-inactive {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-company .zap-badge.is-info {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-company .zap-actions {
        display:flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        min-width:120px;
    }

    .zap-company .zap-empty {
        padding:48px 20px !important;
        text-align:center;
        color:var(--muted);
    }

    .zap-company .zap-empty i.big {
        display:block;
        margin-bottom:12px;
        font-size:34px;
        color:var(--sky);
    }

    .zap-company .zap-empty h6 {
        font-family:var(--f-head);
        font-weight:700;
        color:var(--navy);
    }

    .zap-company .zap-table-foot {
        padding:16px 24px;
        border-top:1px solid var(--line);
        background:var(--mist);
        color:var(--muted);
        font-size:12px;
    }

    .zap-company .zap-table-foot strong {
        color:var(--navy);
    }

    @media(max-width:1100px) {
        .zap-company .zap-filter {
            grid-template-columns:repeat(2,minmax(0,1fr));
        }
    }

    @media(max-width:575.98px) {
        .zap-company .zap-hero {
            padding:1.2rem;
        }

        .zap-company .zap-hero-main {
            align-items:flex-start;
        }

        .zap-company .zap-hero-ico {
            width:48px;
            height:48px;
            border-radius:15px;
        }

        .zap-company .zap-filter {
            grid-template-columns:1fr;
        }

        .zap-company .zap-search,
        .zap-company .zap-search input {
            width:100%;
        }

        .zap-company .zap-hero-actions,
        .zap-company .zap-hero-actions .zap-btn {
            width:100%;
        }

        .zap-company .card-header {
            padding:16px;
        }
    }

    @media(prefers-reduced-motion:reduce) {
        .zap-company .zap-btn,
        .zap-company .zap-icon-btn,
        .zap-company .table tbody tr {
            transition:none;
        }

        .zap-company .zap-btn:hover,
        .zap-company .zap-icon-btn:hover {
            transform:none;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid zap-company" id="zapCompanyManagement">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <p class="zap-crumb">Platform Management</p>

                <h3 class="zap-page-title">Company Management</h3>

                <p class="zap-page-sub">
                    Manage registered companies and their database connections.
                </p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('super-admin.companies.create') }}"
               class="zap-btn is-primary">
                <i class="fas fa-plus"></i>
                Add Company
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico">
                    <i class="fas fa-filter"></i>
                </span>

                Search &amp; Filter
            </h5>
        </div>

        <div class="card-body">
            <div class="zap-filter">

                <div>
                    <label class="form-label">Search Company</label>

                    <input type="search"
                           id="companySearch"
                           class="form-control"
                           placeholder="Search name, code, email or phone..."
                           autocomplete="off">
                </div>

                <div>
                    <label class="form-label">Filter by Status</label>

                    <select id="companyStatus" class="form-select">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Registration From</label>

                    <input type="date"
                           id="companyFromDate"
                           class="form-control">
                </div>

                <div>
                    <label class="form-label">Registration To</label>

                    <input type="date"
                           id="companyToDate"
                           class="form-control">
                </div>

                <div class="zap-filter-actions">
                    <button type="button"
                            class="zap-btn is-primary"
                            id="applyCompanyFilters">
                        <i class="fas fa-search"></i>
                        Search
                    </button>

                    <button type="button"
                            class="zap-btn is-edit"
                            id="resetCompanyFilters">
                        Reset
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- Company Table --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">

                <h5 class="card-title mb-0">
                    <span class="zap-title-ico">
                        <i class="fas fa-building"></i>
                    </span>

                    Registered Companies
                </h5>

                <div class="zap-toolbar-right">

                    <label class="zap-search mb-0">
                        <i class="fas fa-search"></i>

                        <input type="search"
                               id="companyTableSearch"
                               placeholder="Search this page..."
                               aria-label="Search companies on this page"
                               autocomplete="off">
                    </label>

                    <span class="zap-count-pill">
                        {{ $companies->count() }} total
                    </span>

                </div>
            </div>
        </div>

        {{-- Horizontal Scroll Wrapper --}}
        <div class="zap-card-body">
            <div class="zap-table-scroll"
                 role="region"
                 aria-label="Registered companies table"
                 tabindex="0">

                <table class="table table-hover align-middle mb-0"
                       id="companyTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Company Code</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Database</th>
                            <th>Status</th>
                            <th>Registration Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($companies as $index => $company)

                            <tr class="company-row"
                                data-search="{{ mb_strtolower(trim(
                                    $company->company_name . ' ' .
                                    $company->company_code . ' ' .
                                    ($company->email ?? '') . ' ' .
                                    ($company->phone ?? '') . ' ' .
                                    $company->database_name
                                )) }}"
                                data-status="{{ strtolower($company->status) }}"
                                data-date="{{ $company->created_at?->format('Y-m-d') }}">

                                {{-- Index --}}
                                <td class="zap-index">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Company --}}
                                <td>
                                    <div class="zap-company-info">

                                        <span class="zap-company-avatar">
                                            {{ strtoupper(mb_substr($company->company_name, 0, 1)) }}
                                        </span>

                                        <span>
                                            <span class="zap-company-name">
                                                {{ $company->company_name }}
                                            </span>

                                            <span class="zap-company-sub">
                                                Company ID: {{ $company->id }}
                                            </span>
                                        </span>

                                    </div>
                                </td>

                                {{-- Company Code --}}
                                <td>
                                    <span class="zap-code">
                                        {{ $company->company_code }}
                                    </span>
                                </td>

                                {{-- Email --}}
                                <td class="nowrap">
                                    {{ $company->email ?? '-' }}
                                </td>

                                {{-- Phone --}}
                                <td class="nowrap">
                                    {{ $company->phone ?? '-' }}
                                </td>

                                {{-- Database --}}
                                <td>
                                    <span class="zap-badge is-info">
                                        <i class="fas fa-database"></i>
                                        {{ $company->database_name }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td>
                                    @if($company->status === 'active')
                                        <span class="zap-badge has-dot is-active">
                                            Active
                                        </span>
                                    @else
                                        <span class="zap-badge has-dot is-inactive">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                {{-- Registration Date --}}
                                <td class="nowrap">
                                    {{ $company->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="zap-actions">

                                        {{-- View --}}
                                        <a href="{{ route('super-admin.companies.show', $company->id) }}"
                                           class="zap-icon-btn is-view"
                                           title="View Company"
                                           aria-label="View {{ $company->company_name }}">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('super-admin.companies.edit', $company->id) }}"
                                           class="zap-icon-btn is-edit"
                                           title="Edit Company"
                                           aria-label="Edit {{ $company->company_name }}">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('super-admin.companies.destroy', $company->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this company? It will be removed from the active list. Its tenant database and historical records will be preserved.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="zap-icon-btn is-delete"
                                                    title="Delete Company"
                                                    aria-label="Delete {{ $company->company_name }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr id="companyEmptyRow">
                                <td colspan="9" class="zap-empty">

                                    <i class="fas fa-building big"></i>

                                    <h6>No companies registered.</h6>

                                    Add a company to get started.

                                </td>
                            </tr>

                        @endforelse

                        {{-- No Search Results --}}
                        <tr id="companyNoMatch" style="display:none;">
                            <td colspan="9" class="zap-empty">

                                <i class="fas fa-search big"></i>

                                <h6>No matching companies found.</h6>

                                Try changing your search or filter criteria.

                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>

        {{-- Table Footer --}}
        <div class="zap-table-foot d-flex justify-content-between align-items-center flex-wrap gap-2">

            <span>
                Showing
                <strong id="visibleCompanyCount">
                    {{ $companies->count() }}
                </strong>

                of
                <strong>
                    {{ $companies->count() }}
                </strong>

                registered companies
            </span>

            <span>ZAPCODEX Super Admin</span>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('companySearch');
    const tableSearchInput = document.getElementById('companyTableSearch');
    const statusInput = document.getElementById('companyStatus');
    const fromDateInput = document.getElementById('companyFromDate');
    const toDateInput = document.getElementById('companyToDate');

    const applyButton = document.getElementById('applyCompanyFilters');
    const resetButton = document.getElementById('resetCompanyFilters');

    const rows = Array.from(
        document.querySelectorAll('.company-row')
    );

    const noMatch = document.getElementById('companyNoMatch');
    const visibleCount = document.getElementById('visibleCompanyCount');

    function filterCompanies() {

        const search = searchInput.value.trim().toLowerCase();
        const tableSearch = tableSearchInput.value.trim().toLowerCase();
        const status = statusInput.value.toLowerCase();

        const fromDate = fromDateInput.value;
        const toDate = toDateInput.value;

        let visible = 0;

        rows.forEach(function (row) {

            const rowSearch = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';
            const rowDate = row.dataset.date || '';

            const matchesSearch =
                !search || rowSearch.includes(search);

            const matchesTableSearch =
                !tableSearch || rowSearch.includes(tableSearch);

            const matchesStatus =
                !status || rowStatus === status;

            const matchesFromDate =
                !fromDate || (rowDate && rowDate >= fromDate);

            const matchesToDate =
                !toDate || (rowDate && rowDate <= toDate);

            const show =
                matchesSearch &&
                matchesTableSearch &&
                matchesStatus &&
                matchesFromDate &&
                matchesToDate;

            row.style.display = show ? '' : 'none';

            if (show) {
                visible++;
            }

        });

        if (noMatch) {
            noMatch.style.display =
                rows.length > 0 && visible === 0 ? '' : 'none';
        }

        visibleCount.textContent = visible;
    }

    searchInput.addEventListener('input', filterCompanies);

    tableSearchInput.addEventListener('input', filterCompanies);

    statusInput.addEventListener('change', filterCompanies);

    fromDateInput.addEventListener('change', filterCompanies);

    toDateInput.addEventListener('change', filterCompanies);

    applyButton.addEventListener('click', filterCompanies);

    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        tableSearchInput.value = '';
        statusInput.value = '';
        fromDateInput.value = '';
        toDateInput.value = '';

        filterCompanies();

    });

    filterCompanies();

});
</script>
@endpush
