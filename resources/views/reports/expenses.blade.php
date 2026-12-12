@extends('layouts.admin')

@section('title', 'Branch-wise Expenses Report')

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
    .zap-ui .zap-hero-tag { padding:8px 18px; border-radius:999px; background:#fff; color:var(--royal); font-size:11px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }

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

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title, .zap-ui .card-header h5, .zap-ui .card-header h6 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .card-header h6 { font-size:1rem; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }
    .zap-ui .zap-section { margin-bottom:1.3rem; }
    .zap-ui .zap-filter-card .card-body { padding:20px 24px; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    /* ---------- KPI cards ---------- */
    .zap-ui .zap-kpi { height:100%; border-radius:24px; }
    .zap-ui .zap-kpi .card-body { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding:20px 22px; }
    .zap-ui .zap-kpi-label { margin:0 0 6px; font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); }
    .zap-ui .zap-kpi-value { margin:0 0 4px; font-family:var(--f-head); font-size:1.55rem; font-weight:700; letter-spacing:-.01em; color:var(--navy); line-height:1.15; }
    .zap-ui .zap-kpi-value.is-ok { color:var(--ok); }
    .zap-ui .zap-kpi-value.is-bad { color:var(--bad); }
    .zap-ui .zap-kpi-value.is-warn { color:var(--warn); }
    .zap-ui .zap-kpi-note { font-size:12.5px; color:var(--muted); }
    .zap-ui .zap-kpi-ico { width:42px; height:42px; flex:none; display:grid; place-items:center; border-radius:14px; background:var(--sky-lt); color:var(--blue); font-size:1rem; }
    .zap-ui .zap-kpi-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-kpi-ico.is-bad { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-kpi-ico.is-warn { background:var(--warn-soft); color:var(--warn); }

    /* ---------- Summary lists ---------- */
    .zap-ui .zap-list-card { height:100%; }
    .zap-ui .zap-list-card .card-body { padding:8px 24px 14px; }
    .zap-ui .zap-list-row { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:12px 0; border-bottom:1px dashed var(--line); font-size:14px; }
    .zap-ui .zap-list-row:last-child { border-bottom:0; }
    .zap-ui .zap-list-row span { color:var(--navy-2); font-weight:500; }
    .zap-ui .zap-list-row strong { font-family:var(--f-head); font-weight:700; color:var(--navy); white-space:nowrap; }
    .zap-ui .zap-list-empty { padding:22px 0 10px; text-align:center; font-size:13px; color:var(--muted); }
    .zap-ui .zap-list-empty i { display:block; margin-bottom:8px; font-size:24px; color:var(--sky); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }
    .zap-ui .zap-price { font-family:var(--f-head); font-weight:600; color:var(--navy); white-space:nowrap; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-warn { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* ---------- Empty state, footer & note ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-empty h6 { font-family:var(--f-head); font-weight:700; color:var(--navy); font-size:1.05rem; }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }
    .zap-ui .zap-note {
        display:flex; align-items:flex-start; gap:12px; margin-top:1.3rem; padding:14px 18px; border-radius:18px;
        background:var(--sky-lt); color:var(--royal); font-size:13px; line-height:1.55;
    }
    .zap-ui .zap-note i { margin-top:3px; color:var(--blue); }

    .print-heading { display:none; }

    @media print {
        @page { size: A4 landscape; margin: 12mm; }
        html, body { background:#fff !important; color:#172B45 !important; font-family:Arial, sans-serif !important; }
        body { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
        .main-header, .main-sidebar, .main-footer, .control-sidebar, .breadcrumb,
        .no-print, .zap-filter-card, .zap-section, .zap-note, .zap-table-foot, .pagination { display:none !important; }
        .content-wrapper, .content, .container-fluid { margin:0 !important; padding:0 !important; width:100% !important; }
        .print-heading { display:block !important; margin:0 0 16px !important; padding:0 0 12px !important; border-bottom:3px solid #17375C !important; }
        .print-company-row { display:flex; align-items:center; gap:13px; min-height:62px; margin-bottom:12px; }
        .print-logo-wrap { width:58px; height:58px; flex:0 0 58px; display:flex; align-items:center; justify-content:center; }
        .print-company-logo { max-width:58px; max-height:58px; object-fit:contain; }
        .print-logo-fallback { width:52px; height:52px; display:flex; align-items:center; justify-content:center; border:2px solid #17375C; color:#17375C !important; font-size:25px; font-weight:800; }
        .print-company-details { flex:1; }
        .print-brand { color:#12294A !important; font-size:17px; font-weight:800; letter-spacing:.3px; }
        .print-document-label { margin-top:3px; color:#64748B !important; font-size:8px; font-weight:700; letter-spacing:2px; }
        .print-report-title { text-align:right; }
        .print-heading h1 { margin:0; color:#12294A !important; font-size:23px; font-weight:800; }
        .print-report-title span { display:block; margin-top:3px; color:#64748B !important; font-size:9px; }
        .print-meta { display:grid; grid-template-columns:2fr 1.5fr 1fr 1.5fr; gap:10px; padding:10px 12px; background:#F1F5F9 !important; border:1px solid #D5DEE8; font-size:9px; }
        .print-meta div { min-width:0; }
        .print-meta small { display:block; margin-bottom:4px; color:#64748B !important; font-size:7px; font-weight:700; letter-spacing:.8px; }
        .print-meta strong { display:block; color:#17375C !important; font-size:9px; font-weight:700; }
        .zap-ui .zap-hero { display:none !important; }
        .zap-ui .card { border:0 !important; border-radius:0 !important; box-shadow:none !important; overflow:visible !important; }
        .zap-ui .card-header { padding:8px 0 !important; background:#EAF0F7 !important; border-top:1px solid #B9C9DA !important; border-bottom:1px solid #B9C9DA !important; }
        .zap-ui .card-title { color:#12294A !important; font-size:11px !important; text-transform:uppercase; letter-spacing:.6px; }
        .zap-ui .card-body { padding:0 !important; }
        .zap-ui .table-responsive { overflow:visible !important; }
        .zap-ui .table { width:100% !important; border-collapse:collapse !important; table-layout:auto !important; }
        .zap-ui .table thead { display:table-header-group; }
        .zap-ui .table th:nth-child(6), .zap-ui .table td:nth-child(6),
        .zap-ui .table th:nth-child(7), .zap-ui .table td:nth-child(7) { display:none !important; }
        .zap-ui .table thead th { padding:9px 8px !important; background:#17375C !important; color:#fff !important; border:1px solid #17375C !important; font-size:9px !important; }
        .zap-ui .table td { padding:8px !important; border:1px solid #D5DEE8 !important; color:#263B55 !important; font-size:9px !important; }
        .zap-ui .table tbody tr { break-inside:avoid; }
        .zap-ui .table tfoot .print-total { display:table-row !important; }
        .zap-ui .table tfoot th { padding:9px 8px !important; border:1px solid #17375C !important; background:#EAF0F7 !important; color:#12294A !important; font-size:10px !important; font-weight:800 !important; }
        .zap-ui .zap-code { padding:0 !important; background:transparent !important; color:#17375C !important; font-size:9px !important; }
        .zap-ui .zap-price { color:#12294A !important; font-size:9px !important; }
        .print-signatures { display:grid !important; grid-template-columns:1fr 1fr 1fr; gap:35px; margin-top:55px; page-break-inside:avoid; }
        .print-signature { padding-top:7px; border-top:1px solid #718096; text-align:center; color:#52657D !important; font-size:9px; }
        a { color:inherit !important; text-decoration:none !important; }
    }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-reports">

    @if($isPrint)
        @php
            $printBranch = $selectedBranchId
                ? $branches->firstWhere('id', (int) $selectedBranchId)
                : null;
            $printBranchName = $printBranch->branch_name ?? 'All Branches';
            $companyName = $company?->name ?? 'ZAPCODEX Footwear';
        @endphp

        <div class="print-heading">
            <div class="print-company-row">
                <div class="print-logo-wrap">
                    @if(!empty($company?->logo))
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $companyName }} Logo" class="print-company-logo">
                    @else
                        <div class="print-logo-fallback">{{ strtoupper(substr($companyName, 0, 1)) }}</div>
                    @endif
                </div>
                <div class="print-company-details">
                    <div class="print-brand">{{ $companyName }}</div>
                    <div class="print-document-label">FINANCIAL REPORT</div>
                </div>
                <div class="print-report-title">
                    <h1>Expense Report</h1>
                    <span>Branch-wise Expense Register</span>
                </div>
            </div>

            <div class="print-meta">
                <div><small>REPORTING PERIOD</small><strong>{{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</strong></div>
                <div><small>BRANCH</small><strong>{{ $printBranchName }}</strong></div>
                <div><small>TOTAL RECORDS</small><strong>{{ $expenses->count() }}</strong></div>
                <div><small>GENERATED ON</small><strong>{{ now()->format('d M Y, h:i A') }}</strong></div>
            </div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-receipt"></i></div>
            <div>
                <p class="zap-crumb">Reports</p>
                <h3 class="zap-page-title">Branch-wise Expenses Report</h3>
                <p class="zap-page-sub">Monitor expenses, categories and payment methods across branches.</p>
            </div>
        </div>

        <div class="zap-hero-actions no-print">
            <a href="{{ route('reports.expenses.index', array_merge(request()->query(), ['print' => 1])) }}" class="zap-btn is-primary">
                <i class="fas fa-print"></i> Print Report
            </a>
            <span class="zap-hero-tag">Expense Analytics</span>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card zap-section zap-filter-card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-filter"></i></span>
                Report Filters
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('reports.expenses.index') }}">
                <div class="row g-3">

                    @if(auth()->user()->branch_id === null)
                        <div class="col-md-3">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        @selected((string)$selectedBranchId === (string)$branch->id)>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="col-md-2">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date"
                               value="{{ $fromDate }}" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date"
                               value="{{ $toDate }}" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach(['draft', 'approved', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(($validated['status'] ?? '') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string)($validated['category_id'] ?? '') === (string)$category->id)>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All Payment Methods</option>
                            @foreach(['cash', 'bank', 'upi', 'cheque', 'other'] as $method)
                                <option value="{{ $method }}"
                                    @selected(($validated['payment_method'] ?? '') === $method)>
                                    {{ strtoupper($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-9 d-flex align-items-end gap-2">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>

                        <a href="{{ route('reports.expenses.index') }}" class="zap-btn is-ghost">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 zap-section">

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Total Expenses</p>
                        <h4 class="zap-kpi-value">
                            ₹{{ number_format($summary->total_expenses ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">
                            {{ $summary->expense_count ?? 0 }} records
                        </span>
                    </div>
                    <span class="zap-kpi-ico"><i class="fas fa-wallet"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Approved Expenses</p>
                        <h4 class="zap-kpi-value is-ok">
                            ₹{{ number_format($summary->approved_amount ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">Approved amount</span>
                    </div>
                    <span class="zap-kpi-ico is-ok"><i class="fas fa-circle-check"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Draft Expenses</p>
                        <h4 class="zap-kpi-value is-warn">
                            ₹{{ number_format($summary->draft_amount ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">Awaiting approval</span>
                    </div>
                    <span class="zap-kpi-ico is-warn"><i class="fas fa-pen-ruler"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Cancelled Expenses</p>
                        <h4 class="zap-kpi-value is-bad">
                            ₹{{ number_format($summary->cancelled_amount ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">Cancelled amount</span>
                    </div>
                    <span class="zap-kpi-ico is-bad"><i class="fas fa-ban"></i></span>
                </div>
            </div>
        </div>

    </div>

    {{-- Branch, Category and Payment Summaries --}}
    <div class="row g-3 zap-section">

        <div class="col-lg-4">
            <div class="card zap-list-card">
                <div class="card-header">
                    <h6>
                        <span class="zap-title-ico"><i class="fas fa-store"></i></span>
                        Branch-wise Expenses
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($branchSummary as $item)
                        <div class="zap-list-row">
                            <span>{{ $item->branch_name }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <div class="zap-list-empty">
                            <i class="fas fa-store"></i>
                            No expense records found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card zap-list-card">
                <div class="card-header">
                    <h6>
                        <span class="zap-title-ico"><i class="fas fa-tags"></i></span>
                        Category-wise Expenses
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($categorySummary as $item)
                        <div class="zap-list-row">
                            <span>{{ $item->category_name }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <div class="zap-list-empty">
                            <i class="fas fa-tags"></i>
                            No category records found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card zap-list-card">
                <div class="card-header">
                    <h6>
                        <span class="zap-title-ico"><i class="fas fa-credit-card"></i></span>
                        Payment Method Summary
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($paymentSummary as $item)
                        <div class="zap-list-row">
                            <span>{{ strtoupper($item->payment_method) }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <div class="zap-list-empty">
                            <i class="fas fa-credit-card"></i>
                            No payment records found.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Expense Register --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-receipt"></i></span>
                Expense Register
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Expense No.</th>
                        <th>Date</th>
                        <th>Branch</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="text-end">Total Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $expense)
                        @php
                            $statusClasses = [
                                'approved'  => 'is-active',
                                'draft'     => 'is-warn',
                                'cancelled' => 'is-inactive',
                            ];
                        @endphp

                        <tr>
                            <td><span class="zap-code">{{ $expense->expense_number }}</span></td>

                            <td>
                                {{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}
                            </td>

                            <td>{{ $expense->branch_name }}</td>

                            <td><span class="zap-strong">{{ $expense->expense_title }}</span></td>

                            <td>{{ $expense->category_name }}</td>

                            <td><span class="zap-badge is-info">{{ strtoupper($expense->payment_method) }}</span></td>

                            <td>
                                <span class="zap-badge has-dot {{ $statusClasses[$expense->status] ?? 'is-muted' }}">
                                    {{ ucfirst($expense->status) }}
                                </span>
                            </td>

                            <td class="text-end">
                                <span class="zap-price">₹{{ number_format($expense->total_amount, 2) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="zap-empty">
                                <i class="fas fa-receipt big"></i>
                                <h6>No expenses found</h6>
                                <p class="mb-0">
                                    No expense records match the selected filters.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="print-total">
                        <th colspan="5">Grand Total</th>
                        <th class="text-end">₹{{ number_format($summary->total_expenses ?? 0, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if(!$isPrint && $expenses->hasPages())
            <div class="zap-table-foot">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>

    @if($isPrint)
        <div class="print-signatures">
            <div class="print-signature">Prepared By</div>
            <div class="print-signature">Checked By</div>
            <div class="print-signature">Authorised Signatory</div>
        </div>
    @endif

    @unless($isPrint)
        <div class="zap-note">
            <i class="fas fa-circle-info"></i>
            <span>
                Report period: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
                to {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}.
                Cancelled and draft expenses are shown separately from approved expenses.
            </span>
        </div>
    @endunless

</div>

@if($isPrint)
    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () { window.print(); }, 300);
        });
    </script>
@endif

@endsection