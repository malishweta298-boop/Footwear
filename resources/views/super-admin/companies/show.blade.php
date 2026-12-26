
@extends('super-admin.layouts.app')

@section('title', 'Company Details')
@section('page-heading', 'Company Details')
@section('page-description', 'Company profile, database configuration and branch overview.')

@push('styles')
<style>
    .company-view {
        --navy:#12294A;
        --navy2:#17375C;
        --blue:#3F73AD;
        --royal:#24507F;
        --sky:#8DB2DA;
        --light:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#71839B;
        --line:#E5ECF4;
        --green:#27845B;
        --red:#C0524F;

        color:var(--navy2);
        font-family:'DM Sans',sans-serif;
        padding-bottom:25px;
    }

    .company-view * { box-sizing:border-box; }

    .company-view a { text-decoration:none; }

    /* Breadcrumb */
    .company-view .breadcrumb-line {
        display:flex;
        align-items:center;
        flex-wrap:wrap;
        gap:9px;
        margin-bottom:18px;
        color:var(--muted);
        font-size:12px;
    }

    .company-view .breadcrumb-line a {
        color:var(--blue);
        font-weight:700;
    }

    .company-view .breadcrumb-line i { font-size:10px; }

    /* Hero */
    .company-view .hero {
        position:relative;
        overflow:hidden;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:20px;
        flex-wrap:wrap;
        padding:27px 30px;
        margin-bottom:23px;
        border:1px solid rgba(141,178,218,.35);
        border-radius:22px;
        background:linear-gradient(115deg,#EEF4FB,#DCE8F4 60%,#C5D9EE);
    }

    .company-view .hero::after {
        content:"";
        position:absolute;
        width:250px;
        height:250px;
        right:-75px;
        top:-140px;
        border:35px solid rgba(255,255,255,.22);
        border-radius:50%;
        pointer-events:none;
    }

    .company-view .hero-main {
        position:relative;
        z-index:1;
        display:flex;
        align-items:center;
        gap:17px;
        min-width:0;
    }

    .company-view .company-avatar {
        width:65px;
        height:65px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:19px;
        background:linear-gradient(145deg,#5F91C5,#24507F);
        color:#fff;
        font-family:'Outfit',sans-serif;
        font-size:25px;
        font-weight:800;
        box-shadow:0 10px 22px rgba(36,80,127,.2);
    }

    .company-view .hero-label {
        margin:0 0 5px;
        color:var(--royal);
        font-size:10px;
        font-weight:800;
        letter-spacing:1.5px;
        text-transform:uppercase;
    }

    .company-view .hero-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:25px;
        font-weight:750;
        letter-spacing:-.5px;
        overflow-wrap:anywhere;
    }

    .company-view .hero-subtitle {
        margin:6px 0 0;
        color:#526C89;
        font-size:12px;
    }

    .company-view .hero-actions {
        position:relative;
        z-index:1;
        display:flex;
        align-items:center;
        gap:9px;
        flex-wrap:wrap;
    }

    .company-view .btn-zap {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        min-height:41px;
        padding:10px 18px;
        border-radius:9px;
        font-size:12px;
        font-weight:700;
        transition:.2s ease;
    }

    .company-view .btn-back {
        border:1px solid rgba(63,115,173,.2);
        background:rgba(255,255,255,.8);
        color:var(--royal);
    }

    .company-view .btn-back:hover {
        background:#fff;
        color:var(--navy);
    }

    .company-view .btn-edit {
        background:linear-gradient(135deg,#3F73AD,#24507F);
        color:#fff;
        box-shadow:0 5px 13px rgba(36,80,127,.16);
    }

    .company-view .btn-edit:hover {
        background:var(--navy2);
        color:#fff;
        transform:translateY(-1px);
    }

    /* Status */
    .company-view .status {
        display:inline-flex;
        align-items:center;
        gap:7px;
        padding:6px 12px;
        border-radius:30px;
        font-size:11px;
        font-weight:800;
        white-space:nowrap;
    }

    .company-view .status::before {
        content:"";
        width:7px;
        height:7px;
        border-radius:50%;
        background:currentColor;
    }

    .company-view .status.active {
        background:#E5F5EC;
        color:#27845B;
    }

    .company-view .status.inactive {
        background:#FBE9E8;
        color:#C0524F;
    }

    /* Section panels */
    .company-view .panel {
        height:100%;
        margin-bottom:21px;
        overflow:hidden;
        border:1px solid var(--line);
        border-radius:17px;
        background:#fff;
        box-shadow:0 5px 20px rgba(18,41,74,.035);
    }

    .company-view .panel-heading {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        padding:17px 21px;
        border-bottom:1px solid var(--line);
        background:#fff;
    }

    .company-view .heading-left {
        display:flex;
        align-items:center;
        gap:11px;
        min-width:0;
    }

    .company-view .section-icon {
        width:37px;
        height:37px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:11px;
        background:var(--mist);
        color:var(--blue);
        font-size:14px;
    }

    .company-view .panel-title {
        margin:0;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:14px;
        font-weight:750;
    }

    .company-view .panel-subtitle {
        margin:3px 0 0;
        color:var(--muted);
        font-size:10.5px;
    }

    .company-view .panel-body { padding:21px; }

    /* Company details */
    .company-view .details-grid {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:0 22px;
    }

    .company-view .detail-item {
        min-width:0;
        padding:14px 0;
        border-bottom:1px solid #EDF1F6;
    }

    .company-view .detail-item:nth-last-child(-n+2) {
        border-bottom:0;
    }

    .company-view .detail-label {
        margin-bottom:6px;
        color:var(--muted);
        font-size:10px;
        font-weight:800;
        letter-spacing:.8px;
        text-transform:uppercase;
    }

    .company-view .detail-value {
        color:var(--navy2);
        font-size:13px;
        font-weight:700;
        overflow-wrap:anywhere;
    }

    /* Database security */
    .company-view .database-item {
        padding:13px 0;
        border-bottom:1px solid #EDF1F6;
    }

    .company-view .database-item:first-child { padding-top:0; }
    .company-view .database-item:last-of-type { border-bottom:0; }

    .company-view .database-label {
        margin-bottom:5px;
        color:var(--muted);
        font-size:10px;
        font-weight:800;
        letter-spacing:.8px;
        text-transform:uppercase;
    }

    .company-view .database-value {
        display:flex;
        align-items:center;
        gap:9px;
        color:var(--navy2);
        font-size:13px;
        font-weight:700;
        overflow-wrap:anywhere;
    }

    .company-view .database-value i {
        color:var(--blue);
        font-size:12px;
    }

    .company-view .security-note {
        display:flex;
        align-items:flex-start;
        gap:10px;
        margin-top:15px;
        padding:13px;
        border:1px solid #DCE8F4;
        border-radius:11px;
        background:#F4F8FD;
    }

    .company-view .security-note i {
        margin-top:2px;
        color:var(--blue);
    }

    .company-view .security-note p {
        margin:0;
        color:#647B98;
        font-size:10.5px;
        line-height:1.7;
    }

    /* Branch section */
    .company-view .branch-count {
        padding:7px 12px;
        border-radius:30px;
        background:var(--mist);
        color:var(--royal);
        font-size:11px;
        font-weight:800;
        white-space:nowrap;
    }

    .company-view .branch-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        padding:15px 21px;
        border-bottom:1px solid var(--line);
        background:#FAFCFE;
    }

    .company-view .branch-toolbar-text {
        color:var(--muted);
        font-size:11px;
    }

    .company-view .readonly-label {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:6px 10px;
        border:1px solid #DCE8F4;
        border-radius:7px;
        background:#F0F6FC;
        color:var(--royal);
        font-size:10px;
        font-weight:800;
    }

    /* Important: horizontal scrolling */
    .company-view .branch-table-wrap {
        display:block;
        width:100%;
        max-width:100%;
        overflow-x:auto !important;
        overflow-y:hidden;
        -webkit-overflow-scrolling:touch;
        scrollbar-width:thin;
        scrollbar-color:#A9C5E6 #EEF4FB;
    }

    .company-view .branch-table-wrap::-webkit-scrollbar {
        height:8px;
    }

    .company-view .branch-table-wrap::-webkit-scrollbar-track {
        background:#EEF4FB;
        border-radius:10px;
    }

    .company-view .branch-table-wrap::-webkit-scrollbar-thumb {
        background:#A9C5E6;
        border-radius:10px;
    }

    .company-view .branch-table {
        width:100%;
        min-width:720px;
        margin:0;
        border-collapse:collapse;
    }

    .company-view .branch-table thead th {
        padding:14px 17px;
        background:#F4F8FC;
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:10px;
        font-weight:800;
        letter-spacing:.8px;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .company-view .branch-table tbody td {
        padding:15px 17px;
        border-bottom:1px solid #EDF1F6;
        color:#344D69;
        font-size:12px;
        vertical-align:middle;
        white-space:nowrap;
    }

    .company-view .branch-table tbody tr:last-child td {
        border-bottom:0;
    }

    .company-view .branch-table tbody tr:hover {
        background:#F7FAFD;
    }

    .company-view .branch-name {
        color:var(--navy);
        font-weight:800;
    }

    .company-view .branch-id {
        color:var(--muted);
        font-weight:700;
    }

    .company-view .empty-state {
        padding:40px 20px !important;
        text-align:center;
        white-space:normal !important;
    }

    .company-view .empty-state i {
        display:block;
        margin-bottom:11px;
        color:#A9C5E6;
        font-size:29px;
    }

    .company-view .empty-state strong {
        display:block;
        margin-bottom:5px;
        color:var(--navy);
        font-size:13px;
    }

    .company-view .empty-state span {
        color:var(--muted);
        font-size:11px;
    }

    /* Branch footer */
    .company-view .branch-footer {
        display:flex;
        align-items:center;
        gap:9px;
        padding:15px 20px;
        border-top:1px solid var(--line);
        background:#FAFCFE;
        color:var(--muted);
        font-size:11px;
        line-height:1.6;
    }

    .company-view .branch-footer i { color:var(--blue); }

    .company-view .alert {
        border:0;
        border-radius:11px;
        font-size:12px;
    }

    .company-view .alert-warning {
        background:#FFF5DF;
        color:#946A18;
    }

    .company-view .alert-success {
        background:#E5F5EC;
        color:#27845B;
    }

    @media(max-width:767px) {
        .company-view .details-grid {
            grid-template-columns:1fr;
        }

        .company-view .detail-item:nth-last-child(-n+2) {
            border-bottom:1px solid #EDF1F6;
        }

        .company-view .detail-item:last-child {
            border-bottom:0;
        }
    }

    @media(max-width:575px) {
        .company-view .hero { padding:19px; }

        .company-view .hero-main {
            align-items:flex-start;
        }

        .company-view .company-avatar {
            width:49px;
            height:49px;
            border-radius:14px;
        }

        .company-view .hero-title { font-size:20px; }

        .company-view .hero-actions,
        .company-view .btn-zap {
            width:100%;
        }

        .company-view .panel-heading,
        .company-view .panel-body {
            padding:15px;
        }

        .company-view .branch-toolbar {
            padding:13px 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid company-view">

    {{-- Breadcrumb --}}
    <div class="breadcrumb-line">
        <a href="{{ route('super-admin.dashboard') }}">Dashboard</a>
        <i class="fas fa-chevron-right"></i>
        <a href="{{ route('super-admin.companies.index') }}">Company Management</a>
        <i class="fas fa-chevron-right"></i>
        <span>Company Details</span>
    </div>

    {{-- Company Header --}}
    <div class="hero">
        <div class="hero-main">
            <div class="company-avatar">
                {{ strtoupper(mb_substr($company->company_name, 0, 1)) }}
            </div>

            <div>
                <p class="hero-label">Company Management / Overview</p>
                <h3 class="hero-title">{{ $company->company_name }}</h3>

                <p class="hero-subtitle">
                    Company ID: {{ $company->id }}
                    &nbsp; | &nbsp;
                    Company Code: {{ $company->company_code }}
                </p>

                <div class="mt-2">
                    <span class="status {{ $company->status === 'active' ? 'active' : 'inactive' }}">
                        {{ ucfirst($company->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="hero-actions">
            <a href="{{ route('super-admin.companies.index') }}"
               class="btn-zap btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Companies
            </a>

            <a href="{{ route('super-admin.companies.edit', $company->id) }}"
               class="btn-zap btn-edit">
                <i class="fas fa-edit"></i>
                Edit Company
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success mb-3">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Company and Database Information --}}
    <div class="row">

        {{-- Company Profile --}}
        <div class="col-xl-7 col-lg-6 mb-1">
            <div class="panel">

                <div class="panel-heading">
                    <div class="heading-left">
                        <span class="section-icon">
                            <i class="fas fa-building"></i>
                        </span>
                        <div>
                            <h5 class="panel-title">Company Information</h5>
                            <p class="panel-subtitle">Registered company profile and contact details</p>
                        </div>
                    </div>
                </div>

                <div class="panel-body">
                    <div class="details-grid">

                        <div class="detail-item">
                            <div class="detail-label">Company Name</div>
                            <div class="detail-value">{{ $company->company_name }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Company Code</div>
                            <div class="detail-value">{{ $company->company_code }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Contact Person</div>
                            <div class="detail-value">{{ $company->contact_person ?: '-' }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Email Address</div>
                            <div class="detail-value">{{ $company->email ?: '-' }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Phone Number</div>
                            <div class="detail-value">{{ $company->phone ?: '-' }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Registration Date</div>
                            <div class="detail-value">
                                {{ $company->created_at?->format('d M Y, h:i A') ?? '-' }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Last Updated</div>
                            <div class="detail-value">
                                {{ $company->updated_at?->format('d M Y, h:i A') ?? '-' }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Company Status</div>
                            <div class="detail-value">
                                <span class="status {{ $company->status === 'active' ? 'active' : 'inactive' }}">
                                    {{ ucfirst($company->status) }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Database Information --}}
        <div class="col-xl-5 col-lg-6 mb-1">
            <div class="panel">

                <div class="panel-heading">
                    <div class="heading-left">
                        <span class="section-icon">
                            <i class="fas fa-database"></i>
                        </span>
                        <div>
                            <h5 class="panel-title">Database Configuration</h5>
                            <p class="panel-subtitle">Registered operational database details</p>
                        </div>
                    </div>
                </div>

                <div class="panel-body">

                    <div class="database-item">
                        <div class="database-label">Database Host</div>
                        <div class="database-value">
                            <i class="fas fa-server"></i>
                            {{ $company->database_host }} : {{ $company->database_port }}
                        </div>
                    </div>

                    <div class="database-item">
                        <div class="database-label">Database Name</div>
                        <div class="database-value">
                            <i class="fas fa-database"></i>
                            {{ $company->database_name }}
                        </div>
                    </div>

                    <div class="database-item">
                        <div class="database-label">Database Username</div>
                        <div class="database-value">
                            <i class="fas fa-user-shield"></i>
                            {{ $company->database_username }}
                        </div>
                    </div>

                    <div class="database-item">
                        <div class="database-label">Database Password</div>
                        <div class="database-value">
                            <i class="fas fa-lock"></i>
                            Protected
                        </div>
                    </div>

                    <div class="security-note">
                        <i class="fas fa-shield-alt"></i>
                        <p>
                            Database credentials are protected. The stored password
                            is never displayed in the company details page.
                        </p>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Branch Overview --}}
    <div class="panel">

        <div class="panel-heading">
            <div class="heading-left">
                <span class="section-icon">
                    <i class="fas fa-code-branch"></i>
                </span>
                <div>
                    <h5 class="panel-title">Company Branches</h5>
                    <p class="panel-subtitle">Branch records registered under this company</p>
                </div>
            </div>

            <span class="branch-count">
                {{ $branchCount }} {{ $branchCount === 1 ? 'Branch' : 'Branches' }}
            </span>
        </div>

        <div class="branch-toolbar">
            <span class="branch-toolbar-text">
                <i class="fas fa-list-ul mr-1"></i>
                Registered branch information
            </span>

            <span class="readonly-label">
                <i class="fas fa-eye"></i>
                READ ONLY
            </span>
        </div>

        {{-- Responsive horizontal scroll wrapper --}}
        <div class="branch-table-wrap">
            <table class="table branch-table">
                <thead>
                    <tr>
                        <th>Branch ID</th>
                        <th>Branch Name</th>
                        <th>Branch Code</th>
                        <th>Status</th>
                        <th>Created Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td class="branch-id">#{{ $branch->id }}</td>

                            <td class="branch-name">
                                {{ $branch->branch_name }}
                            </td>

                            <td>
                                {{ $branch->branch_code ?? '-' }}
                            </td>

                            <td>
                                @if(isset($branch->is_active))
                                    <span class="status {{ (bool) $branch->is_active ? 'active' : 'inactive' }}">
                                        {{ (bool) $branch->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ !empty($branch->created_at)
                                    ? \Illuminate\Support\Carbon::parse($branch->created_at)->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-code-branch"></i>
                                <strong>No Branch Records Found</strong>
                                <span>No branches are currently available for this company.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($branchError)
            <div class="p-3">
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    {{ $branchError }}
                </div>
            </div>
        @endif

        <div class="branch-footer">
            <i class="fas fa-info-circle"></i>
            Branches are managed by the respective Company Admin.
            Super Admin has read-only visibility of branch information.
        </div>

    </div>

</div>
@endsection

