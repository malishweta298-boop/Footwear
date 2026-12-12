
@extends('layouts.admin')

@section('title', 'Expense Management')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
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
        --warn:#9A6A12;
        --warn-soft:#FFF1D6;
        font-family:'DM Sans',sans-serif;
        color:var(--navy-2);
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
        gap:18px;
        padding:1.4rem 1.8rem;
        margin-bottom:1.3rem;
        border-radius:26px;
        background:linear-gradient(135deg,#DCE8F4,#A9C5E6);
    }

    .zap-ui .zap-hero::before {
        content:"";
        position:absolute;
        right:-75px;
        top:-125px;
        width:320px;
        height:320px;
        border-radius:50%;
        background:radial-gradient(circle,rgba(255,255,255,.8),rgba(255,255,255,.12));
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
        display:grid;
        place-items:center;
        flex:none;
        border-radius:19px;
        background:#fff;
        color:var(--blue);
        font-size:24px;
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px;
        color:var(--royal);
        font-size:11px;
        font-weight:800;
        letter-spacing:.16em;
        text-transform:uppercase;
    }

    .zap-ui .zap-page-title {
        margin:0 0 4px;
        color:var(--navy);
        font-family:'Outfit',sans-serif;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        font-weight:800;
    }

    .zap-ui .zap-page-sub {
        margin:0;
        color:#34527A;
        font-size:13.5px;
    }

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:11px 22px;
        border:0;
        border-radius:999px;
        font-family:'DM Sans',sans-serif;
        font-size:13.5px;
        font-weight:700;
        cursor:pointer;
        transition:.2s ease;
        white-space:nowrap;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff !important;
        box-shadow:0 5px 14px rgba(36,80,127,.18);
    }

    .zap-ui .zap-btn-primary:hover {
        color:#fff !important;
        box-shadow:0 8px 18px rgba(36,80,127,.25);
    }

    .zap-ui .zap-btn-light {
        background:var(--mist);
        color:var(--royal) !important;
        border:1px solid var(--line);
    }

    /* Cards */
    .zap-ui .card {
        overflow:hidden;
        border:0;
        border-radius:24px;
        background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.05),0 14px 34px -24px rgba(18,41,74,.5);
    }

    .zap-ui .card-header {
        padding:18px 22px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-title {
        display:flex;
        align-items:center;
        gap:10px;
        margin:0;
        color:var(--navy) !important;
        font-family:'Outfit',sans-serif;
        font-size:1.12rem;
        font-weight:700;
    }

    .zap-ui .zap-title-ico {
        display:inline-grid;
        width:36px;
        height:36px;
        place-items:center;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
    }

    .zap-ui .card-body { padding:23px; }

    .zap-ui .zap-filter-card { margin-bottom:1.3rem; }

    /* Filter fields */
    .zap-ui .form-label {
        display:block;
        margin-bottom:7px;
        color:var(--navy-2) !important;
        font-size:12.5px;
        font-weight:700;
    }

    .zap-ui .form-control,
    .zap-ui .form-select,
    .zap-ui input[type="date"] {
        width:100%;
        min-width:0;
        min-height:46px;
        padding:10px 13px;
        border:1px solid #C7D7E8 !important;
        border-radius:12px !important;
        background:#EEF4FB !important;
        color:#17375C !important;
        -webkit-text-fill-color:#17375C !important;
        font-family:'DM Sans',sans-serif;
        font-size:13.5px;
        font-weight:500;
        opacity:1 !important;
    }

    .zap-ui .form-control::placeholder {
        color:#71849D !important;
        -webkit-text-fill-color:#71849D !important;
        opacity:1;
    }

    .zap-ui .form-select option {
        color:#17375C !important;
        background:#fff !important;
    }

    .zap-ui input[type="date"] { color-scheme:light; }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        border-color:var(--blue) !important;
        background:#fff !important;
        color:var(--navy-2) !important;
        -webkit-text-fill-color:var(--navy-2) !important;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.15) !important;
    }

    .zap-ui .zap-date-range {
        display:flex;
        gap:8px;
    }

    .zap-ui .zap-date-range input { flex:1; }

    /* Register table */
    .zap-ui .zap-table-wrap {
        width:100%;
        overflow-x:auto;
    }

    .zap-ui .zap-table {
        width:100%;
        min-width:1050px;
        table-layout:fixed;
        margin:0;
        border-collapse:separate;
        border-spacing:0;
        color:var(--navy-2) !important;
    }

    .zap-ui .zap-table thead th {
        padding:14px 11px;
        background:#EEF4FB !important;
        border-bottom:1px solid var(--line);
        color:#5F7592 !important;
        font-size:10.5px;
        font-weight:800;
        letter-spacing:.055em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-ui .zap-table tbody td {
        padding:15px 11px;
        background:#fff !important;
        border-bottom:1px solid rgba(141,178,218,.24);
        color:#17375C !important;
        font-size:12.5px;
        font-weight:600;
        vertical-align:middle;
        overflow-wrap:anywhere;
    }

    /* Important: prevent AdminLTE white text inheritance */
    .zap-ui .zap-table tbody td,
    .zap-ui .zap-table tbody td span,
    .zap-ui .zap-table tbody td div,
    .zap-ui .zap-table tbody td small {
        color:#17375C;
    }

    .zap-ui .zap-table tbody tr:hover td {
        background:#F7FAFE !important;
    }

    .zap-ui .zap-table tbody tr:last-child td {
        border-bottom:0;
    }

    .zap-ui .zap-table .col-number { width:4%; }
    .zap-ui .zap-table .col-expense { width:12%; }
    .zap-ui .zap-table .col-details { width:16%; }
    .zap-ui .zap-table .col-branch { width:10%; }
    .zap-ui .zap-table .col-category { width:12%; }
    .zap-ui .zap-table .col-date { width:9%; }
    .zap-ui .zap-table .col-payment { width:8%; }
    .zap-ui .zap-table .col-amount { width:11%; }
    .zap-ui .zap-table .col-status { width:9%; }
    .zap-ui .zap-table .col-actions { width:9%; }

    .zap-ui .zap-cell-text {
        color:var(--navy-2) !important;
        font-weight:600;
        line-height:1.5;
    }

    .zap-ui .zap-code {
        display:inline-block;
        padding:5px 8px;
        border-radius:8px;
        background:#DCE8F4 !important;
        color:#24507F !important;
        font-size:11px;
        font-weight:800;
        line-height:1.4;
    }

    .zap-ui .zap-expense-title {
        display:block;
        color:var(--navy) !important;
        font-weight:800;
        line-height:1.5;
    }

    .zap-ui .zap-sub {
        display:block;
        margin-top:4px;
        color:#5F7592 !important;
        font-size:11px;
        font-weight:500;
    }

    .zap-ui .zap-price {
        color:var(--navy) !important;
        font-family:'Outfit',sans-serif;
        font-size:13px;
        font-weight:800;
        white-space:nowrap;
    }

    /* Status */
    .zap-ui .zap-badge {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:6px 10px;
        border-radius:999px;
        font-size:10.5px;
        font-weight:800;
        white-space:nowrap;
    }

    .zap-ui .zap-badge::before {
        content:"";
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
    }

    .zap-ui .is-approved {
        background:var(--ok-soft) !important;
        color:var(--ok) !important;
    }

    .zap-ui .is-draft {
        background:var(--warn-soft) !important;
        color:var(--warn) !important;
    }

    .zap-ui .is-cancelled {
        background:var(--bad-soft) !important;
        color:var(--bad) !important;
    }

    /* Actions */
    .zap-ui .zap-actions {
        display:flex;
        align-items:center;
        gap:6px;
    }

    .zap-ui .zap-icon-btn {
        display:inline-grid;
        width:33px;
        height:33px;
        flex:none;
        place-items:center;
        border-radius:10px;
        background:#DCE8F4 !important;
        color:#24507F !important;
        font-size:12px;
    }

    .zap-ui .zap-icon-btn:hover {
        background:#24507F !important;
        color:#fff !important;
    }

    .zap-ui .zap-count-pill {
        padding:7px 14px;
        border-radius:999px;
        background:#DCE8F4;
        color:#24507F;
        font-size:11.5px;
        font-weight:800;
        white-space:nowrap;
    }

    .zap-ui .zap-empty {
        padding:48px 20px !important;
        text-align:center;
        color:#5F7592 !important;
    }

    .zap-ui .zap-empty i {
        display:block;
        margin-bottom:12px;
        color:#8DB2DA;
        font-size:34px;
    }

    .zap-ui .zap-empty h6 {
        color:var(--navy) !important;
        font-family:'Outfit',sans-serif;
        font-size:17px;
        font-weight:800;
    }

    .zap-ui .zap-empty p {
        color:#5F7592 !important;
    }

    .zap-ui .zap-table-foot {
        padding:16px 22px;
        border-top:1px solid var(--line);
        background:var(--mist);
    }

    .zap-ui .alert {
        border:0;
        border-radius:15px;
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

    @media(max-width:767px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-hero-actions { width:100%; }
        .zap-ui .zap-hero-actions .zap-btn { width:100%; }
        .zap-ui .card-body { padding:17px; }
        .zap-ui .zap-date-range { flex-direction:column; }
    }

    .zap-ui .card-header {
    width: 100%;
}

.zap-ui .zap-count-pill {
    margin-left: auto !important;
    margin-right: 0 !important;
    flex-shrink: 0;
}
</style>

<div class="container-fluid zap-ui">

    {{-- PAGE HEADER --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <p class="zap-crumb">Finance / Expenses</p>
                <h3 class="zap-page-title">Expense Management</h3>
                <p class="zap-page-sub">
                    Record and manage branch operating expenses and approvals.
                </p>
            </div>
        </div>

        <div class="zap-hero-actions">
            @if(auth()->user() && auth()->user()->hasPermission('EXPENSES_CREATE'))
                <a href="{{ route('expenses.create') }}" class="zap-btn zap-btn-primary">
                    <i class="fas fa-plus"></i>
                    Create Expense
                </a>
            @endif
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct these errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTERS --}}
    <div class="card zap-filter-card">
        <div class="card-body">
            <form action="{{ route('expenses.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Search Expenses</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Expense number or title"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option
                                    value="{{ $branch->id }}"
                                    @selected((string)request('branch_id') === (string)$branch->id)
                                >
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string)request('category_id') === (string)$category->id)
                                >
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach(['draft','approved','cancelled'] as $status)
                                <option
                                    value="{{ $status }}"
                                    @selected(request('status') === $status)
                                >
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Date Range</label>
                        <div class="zap-date-range">
                            <input
                                type="date"
                                name="from_date"
                                class="form-control"
                                aria-label="From date"
                                value="{{ request('from_date') }}"
                            >
                            <input
                                type="date"
                                name="to_date"
                                class="form-control"
                                aria-label="To date"
                                value="{{ request('to_date') }}"
                            >
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 flex-wrap">
                        <a href="{{ route('expenses.index') }}" class="zap-btn zap-btn-light">
                            <i class="fas fa-rotate-left"></i>
                            Reset
                        </a>

                        <button type="submit" class="zap-btn zap-btn-primary">
                            <i class="fas fa-search"></i>
                            Apply Filters
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- EXPENSE REGISTER --}}
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title">
                <span class="zap-title-ico">
                    <i class="fas fa-list"></i>
                </span>
                Expense Register
            </h5>

          <span class="zap-count-pill">
    {{ $expenses->total() }}
    {{ $expenses->total() === 1 ? 'Expense' : 'Expenses' }}
</span>
        </div>

        <div class="zap-table-wrap">
            <table class="table zap-table">
                <thead>
                    <tr>
                        <th class="col-number">#</th>
                        <th class="col-expense">Expense No.</th>
                        <th class="col-details">Expense Details</th>
                        <th class="col-branch">Branch</th>
                        <th class="col-category">Category</th>
                        <th class="col-date">Date</th>
                        <th class="col-payment">Payment</th>
                        <th class="col-amount text-end">Total Amount</th>
                        <th class="col-status">Status</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>
                                <span class="zap-cell-text">
                                    {{ $expenses->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-code">
                                    {{ $expense->expense_number }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-expense-title">
                                    {{ $expense->expense_title }}
                                </span>

                                @if($expense->reference_number)
                                    <span class="zap-sub">
                                        Ref: {{ $expense->reference_number }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="zap-cell-text">
                                    {{ $expense->branch->branch_name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-cell-text">
                                    {{ $expense->category->category_name ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-cell-text">
                                    {{ $expense->expense_date?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-cell-text">
                                    {{ strtoupper($expense->payment_method) }}
                                </span>
                            </td>

                            <td class="text-end">
                                <span class="zap-price">
                                    &#8377;{{ number_format((float)$expense->total_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                @if($expense->status === 'approved')
                                    <span class="zap-badge is-approved">Approved</span>
                                @elseif($expense->status === 'cancelled')
                                    <span class="zap-badge is-cancelled">Cancelled</span>
                                @else
                                    <span class="zap-badge is-draft">Draft</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                    <a
                                        href="{{ route('expenses.show', $expense) }}"
                                        class="zap-icon-btn"
                                        title="View Expense"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($expense->status === 'draft' && auth()->user()->hasPermission('EXPENSES_EDIT'))
                                        <a
                                            href="{{ route('expenses.edit', $expense) }}"
                                            class="zap-icon-btn"
                                            title="Edit Expense"
                                        >
                                            <i class="fas fa-pen"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="zap-empty">
                                <i class="fas fa-receipt"></i>
                                <h6>No Expenses Found</h6>
                                <p class="mb-3">
                                    No expense records match your filters.
                                </p>

                                @if(auth()->user() && auth()->user()->hasPermission('EXPENSES_CREATE'))
                                    <a href="{{ route('expenses.create') }}" class="zap-btn zap-btn-primary">
                                        <i class="fas fa-plus"></i>
                                        Add First Expense
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
            <div class="zap-table-foot">
                {{ $expenses->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
