@extends('layouts.admin')

@section('title', 'Purchase Management')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --warn:#9A6A12; --warn-soft:#FFF1D6;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }

    /* ---------- Hero banner ---------- */
    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .zap-ui .zap-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zap-page-title { margin:0 0 3px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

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

    .zap-ui .zap-actions { display:flex; align-items:center; gap:6px; flex-wrap:nowrap; }
    .zap-ui .zap-actions form { margin:0; display:inline-flex; }
    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center; border:1px solid transparent;
        border-radius:11px; font-size:13px; cursor:pointer; padding:0;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }
    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-icon-btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
    .zap-ui .zap-icon-btn.is-view { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-icon-btn.is-view:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-icon-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-edit:hover { background:var(--blue); color:#fff; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert ul { font-weight:500; }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title, .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }
    .zap-ui .zap-filter-card { margin-bottom:1.3rem; }
    .zap-ui .zap-filter-card .card-body { padding:20px 24px; }

    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .zap-input-ico { position:relative; }
    .zap-ui .zap-input-ico i { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:12px; color:var(--muted); pointer-events:none; }
    .zap-ui .zap-input-ico .form-control { padding-left:38px; }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }
    .zap-ui .zap-sub { display:block; margin-top:3px; font-size:12px; color:var(--muted); }
    .zap-ui .zap-price { font-family:var(--f-head); font-weight:600; color:var(--navy); white-space:nowrap; }
    .zap-ui .zap-price.is-paid { color:var(--ok); }
    .zap-ui .zap-price.is-due { color:var(--bad); }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-warn { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-empty h6 { font-family:var(--f-head); font-weight:700; color:var(--navy); font-size:1.05rem; }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-icon-btn, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-icon-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-purchases">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-cart-shopping"></i></div>
            <div>
                <p class="zap-crumb">Purchase Management</p>
                <h3 class="zap-page-title">Purchase Management</h3>
                <p class="zap-page-sub">Manage supplier purchases, incoming stock and purchase payments.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('purchases.create') }}" class="zap-btn is-primary">
                <i class="fas fa-plus"></i> Create Purchase
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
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
            <strong>Please check the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="card zap-filter-card">
        <div class="card-body">
            <form action="{{ route('purchases.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label">Search Purchases</label>
                        <div class="zap-input-ico">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control"
                                   placeholder="Purchase number, supplier or invoice number..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Purchase Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach(['draft', 'partially_received', 'received'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status') === $status ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string) request('branch_id') === (string) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="zap-btn is-primary flex-grow-1">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('purchases.index') }}" class="zap-btn is-ghost" title="Reset Filters">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Purchase Register --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-cart-shopping"></i></span>
                    Purchase Register
                </h5>

                <span class="zap-count-pill">{{ $purchases->total() }} Purchases</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Purchase Number</th>
                        <th>Supplier</th>
                        <th>Branch</th>
                        <th>Purchase Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th style="min-width: 100px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td class="zap-index">{{ $purchases->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="zap-code">{{ $purchase->purchase_number }}</span>
                                @if($purchase->supplier_invoice_number)
                                    <span class="zap-sub">Invoice: {{ $purchase->supplier_invoice_number }}</span>
                                @endif
                            </td>

                            <td><span class="zap-strong">{{ $purchase->supplier->supplier_name ?? '—' }}</span></td>

                            <td>{{ $purchase->branch->branch_name ?? '—' }}</td>

                            <td>{{ $purchase->purchase_date?->format('d M Y') ?? '—' }}</td>

                            <td><span class="zap-badge is-info">{{ $purchase->items->count() }}</span></td>

                            <td><span class="zap-price">₹{{ number_format((float) $purchase->grand_total, 2) }}</span></td>

                            <td><span class="zap-price is-paid">₹{{ number_format((float) $purchase->paid_amount, 2) }}</span></td>

                            <td>
                                <span class="zap-price {{ (float) $purchase->balance_amount > 0 ? 'is-due' : '' }}">
                                    ₹{{ number_format((float) $purchase->balance_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                @if($purchase->status === 'received')
                                    <span class="zap-badge has-dot is-active">Received</span>
                                @elseif($purchase->status === 'partially_received')
                                    <span class="zap-badge has-dot is-warn">Partially Received</span>
                                @else
                                    <span class="zap-badge has-dot is-muted">Draft</span>
                                @endif
                            </td>

                            <td>
                                @if($purchase->payment_status === 'paid')
                                    <span class="zap-badge has-dot is-active">Paid</span>
                                @elseif($purchase->payment_status === 'partial')
                                    <span class="zap-badge has-dot is-warn">Partial</span>
                                @else
                                    <span class="zap-badge has-dot is-muted">Unpaid</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                    <a href="{{ route('purchases.show', $purchase->id) }}"
                                       class="zap-icon-btn is-view" title="View Purchase">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($purchase->status === 'draft')
                                        <a href="{{ route('purchases.edit', $purchase->id) }}"
                                           class="zap-icon-btn is-edit" title="Edit Purchase">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="zap-empty">
                                <i class="fas fa-cart-shopping big"></i>
                                <h6>No Purchases Found</h6>
                                <p class="mb-3">No purchase records match your search.</p>

                                <a href="{{ route('purchases.create') }}" class="zap-btn is-primary">
                                    <i class="fas fa-plus"></i> Create First Purchase
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchases->hasPages())
            <div class="zap-table-foot">
                {{ $purchases->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

@endsection