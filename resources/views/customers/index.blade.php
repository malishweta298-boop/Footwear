
@extends('layouts.admin')

@section('title', 'Customer Management')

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

    /* Hero */
    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center;
        justify-content:space-between; flex-wrap:wrap; gap:16px;
        padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px;
        width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px;
        width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center;
        border-radius:20px; background:#fff; color:var(--blue);
        font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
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

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease,box-shadow .2s ease,background .2s ease,color .2s ease;
        white-space:nowrap;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }
    .zap-ui .zap-btn.is-primary:hover {
        color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1);
    }
    .zap-ui .zap-btn.is-ghost {
        background:var(--mist); color:var(--royal); border:1px solid var(--line);
    }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }

    /* Cards */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header {
        padding:18px 24px; background:#fff; border-bottom:1px solid var(--line);
    }
    .zap-ui .card-title {
        margin:0; font-family:var(--f-head); font-size:1.12rem;
        font-weight:700; color:var(--navy);
        display:flex; align-items:center; gap:10px;
    }
    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue);
        font-size:.9rem;
    }
    .zap-ui .zap-toolbar {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px;
    }

    /* Forms */
    .zap-ui .form-label {
        color:var(--navy-2); font-size:13px; font-weight:700; margin-bottom:7px;
    }
    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist);
        color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }
    .zap-ui .zap-input-ico { position:relative; }
    .zap-ui .zap-input-ico i {
        position:absolute; left:14px; top:50%; transform:translateY(-50%);
        font-size:12px; color:var(--muted); pointer-events:none;
    }
    .zap-ui .zap-input-ico .form-control { padding-left:38px; }

    /* Table */
    .zap-ui .table {
        --bs-table-bg:transparent;
        --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2);
        margin-bottom:0; color:var(--navy-2);
    }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist);
        border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em;
        text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td {
        padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle; font-size:14px;
    }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }

    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-sub {
        display:block; margin-top:3px; font-size:12px; color:var(--muted);
    }
    .zap-ui .zap-code {
        display:inline-block; padding:3px 10px; border-radius:8px;
        background:var(--sky-lt); color:var(--royal);
        font-size:11.5px; font-weight:700; letter-spacing:.04em;
    }
    .zap-ui .zap-price {
        font-family:var(--f-head); font-weight:600;
        color:var(--royal); white-space:nowrap;
    }

    /* Badges */
    .zap-ui .zap-status {
        display:inline-flex; align-items:center; gap:6px;
        padding:6px 12px; border-radius:999px;
        font-size:11.5px; font-weight:700; white-space:nowrap;
    }
    .zap-ui .zap-status i { font-size:7px; }
    .zap-ui .zap-status.active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-status.inactive { background:#EEF1F5; color:#68788B; }

    .zap-ui .zap-type {
        display:inline-block; padding:6px 12px; border-radius:999px;
        background:var(--sky-lt); color:var(--royal);
        font-size:11.5px; font-weight:700; white-space:nowrap;
    }
    .zap-ui .zap-type.wholesale {
        background:#EDE9FA; color:#6855A3;
    }

    /* Action buttons */
    .zap-ui .zap-actions { display:flex; justify-content:center; gap:7px; }
    .zap-ui .zap-action {
        width:35px; height:35px; display:inline-flex; align-items:center;
        justify-content:center; border-radius:11px;
        border:1px solid var(--line); color:var(--royal);
        background:#fff; cursor:pointer; font-size:12px;
        transition:all .2s ease;
    }
    .zap-ui .zap-action:hover { background:var(--sky-lt); color:var(--navy); }
    .zap-ui .zap-action.danger { color:var(--bad); }
    .zap-ui .zap-action.danger:hover { background:var(--bad-soft); color:var(--bad); }

    /* Empty state and footer */
    .zap-ui .zap-empty {
        padding:48px 20px !important; text-align:center; color:var(--muted);
    }
    .zap-ui .zap-empty i.big {
        display:block; margin-bottom:12px; font-size:34px; color:var(--sky);
    }
    .zap-ui .zap-empty h6 {
        font-family:var(--f-head); font-weight:700;
        color:var(--navy); font-size:1.05rem;
    }
    .zap-ui .zap-table-foot {
        padding:16px 24px; border-top:1px solid var(--line); background:var(--mist);
    }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link {
        border:0; border-radius:10px !important;
        background:#fff; color:var(--royal); font-weight:600;
    }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    /* Alerts */
    .zap-ui .alert { border:0; border-radius:16px; padding:14px 18px; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    @media (max-width:767.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-header { padding:16px 18px; }
        .zap-ui .table td,
        .zap-ui .table thead th { padding:12px 14px; }
        .zap-ui .zap-table-foot { padding:14px 18px; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn,
        .zap-ui .table tbody tr,
        .zap-ui .zap-action { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-customers">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="zap-crumb">Customer Management</p>
                <h3 class="zap-page-title">Customer Management</h3>
                <p class="zap-page-sub">Manage retail and wholesale customers.</p>
            </div>
        </div>

        <a href="{{ route('customers.create') }}" class="zap-btn is-primary">
            <i class="fas fa-plus"></i> Add Customer
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="card zap-filter-card mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('customers.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label class="form-label">Search Customers</label>
                        <div class="zap-input-ico">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Search code, name, phone, email or GSTIN">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Customer Type</label>
                        <select name="customer_type" class="form-select">
                            <option value="">All Customer Types</option>
                            <option value="retail" @selected(request('customer_type') == 'retail')>Retail</option>
                            <option value="wholesale" @selected(request('customer_type') == 'wholesale')>Wholesale</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" @selected(request('status') == 'active')>Active</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="zap-btn is-primary flex-grow-1">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('customers.index') }}"
                           class="zap-btn is-ghost" title="Reset">
                            <i class="fas fa-rotate-left"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Customer List --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">
                <div>
                    <h5 class="card-title">
                        <span class="zap-title-ico">
                            <i class="fas fa-users"></i>
                        </span>
                        Customer List
                    </h5>
                    <small class="text-muted d-block mt-1">
                        {{ $customers->total() }} customers found
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Customer Code</th>
                        <th>Customer Name</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>Location</th>
                        <th>Credit Limit</th>
                        <th>Opening Balance</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <span class="zap-code">{{ $customer->customer_code }}</span>
                            </td>

                            <td>
                                <span class="zap-strong">{{ $customer->customer_name }}</span>
                                <span class="zap-sub">{{ $customer->email ?: 'No email' }}</span>
                            </td>

                            <td>
                                <span class="zap-type {{ $customer->customer_type === 'wholesale' ? 'wholesale' : '' }}">
                                    {{ ucfirst($customer->customer_type) }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-strong">{{ $customer->phone ?: '—' }}</span>
                            </td>

                            <td>
                                {{ $customer->city ?: '—' }}
                                @if($customer->state)
                                    , {{ $customer->state }}
                                @endif
                            </td>

                            <td>
                                <span class="zap-price">₹{{ number_format($customer->credit_limit, 2) }}</span>
                            </td>

                            <td>
                                <span class="zap-price">₹{{ number_format($customer->opening_balance, 2) }}</span>
                            </td>

                            <td>
                                @if($customer->is_active)
                                    <span class="zap-status active">
                                        <i class="fas fa-circle"></i> Active
                                    </span>
                                @else
                                    <span class="zap-status inactive">
                                        <i class="fas fa-circle"></i> Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                    <a href="{{ route('customers.show', $customer->id) }}"
                                       class="zap-action" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                       class="zap-action" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('customers.destroy', $customer->id) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this customer?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="zap-action danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-users big"></i>
                                <h6>No customers found</h6>
                                <p class="mb-3">Add your first customer to get started.</p>
                                <a href="{{ route('customers.create') }}" class="zap-btn is-primary">
                                    <i class="fas fa-plus"></i> Add Customer
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="zap-table-foot">
                {{ $customers->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
