@extends('layouts.admin')

@section('title', 'Branch Reports Dashboard')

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
    .zap-ui .card-title, .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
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
    .zap-ui .zap-kpi-value.is-royal { color:var(--royal); }
    .zap-ui .zap-kpi-note { font-size:12.5px; color:var(--muted); }
    .zap-ui .zap-kpi-ico { width:42px; height:42px; flex:none; display:grid; place-items:center; border-radius:14px; background:var(--sky-lt); color:var(--blue); font-size:1rem; }
    .zap-ui .zap-kpi-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-kpi-ico.is-bad { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-kpi-ico.is-warn { background:var(--warn-soft); color:var(--warn); }

    .zap-ui .zap-mini .card-body { padding:18px 22px; }
    .zap-ui .zap-mini .zap-kpi-value { font-size:1.3rem; margin:0; }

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
    .zap-ui .zap-price { font-family:var(--f-head); font-weight:600; color:var(--navy); white-space:nowrap; }
    .zap-ui .zap-price.is-ok { color:var(--ok); }
    .zap-ui .zap-price.is-bad { color:var(--bad); }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }

    /* ---------- Empty state & note ---------- */
    .zap-ui .zap-empty { padding:40px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:10px; font-size:30px; color:var(--sky); }
    .zap-ui .zap-note {
        display:flex; align-items:flex-start; gap:12px; padding:14px 18px; border-radius:18px;
        background:var(--sky-lt); color:var(--royal); font-size:13px; line-height:1.55;
    }
    .zap-ui .zap-note i { margin-top:3px; color:var(--blue); }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-reports">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-chart-line"></i></div>
            <div>
                <p class="zap-crumb">Reports</p>
                <h3 class="zap-page-title">Branch Reports Dashboard</h3>
                <p class="zap-page-sub">Combined sales and expense performance across branches.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <span class="zap-hero-tag">Business Overview</span>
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
            <form method="GET" action="{{ route('reports.branches.index') }}">
                <div class="row g-3">

                    @if(auth()->user()->branch_id === null)
                        <div class="col-md-4">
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

                    <div class="col-md-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date"
                               value="{{ $fromDate }}" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date"
                               value="{{ $toDate }}" class="form-control">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="zap-btn is-primary flex-grow-1">
                            <i class="fas fa-filter"></i> Apply
                        </button>

                        <a href="{{ route('reports.branches.index') }}"
                           class="zap-btn is-ghost" title="Reset Filters">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Sales and Expense KPI Cards --}}
    <div class="row g-3 zap-section">

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Total Posted Sales</p>
                        <h4 class="zap-kpi-value">
                            ₹{{ number_format($salesSummary->total_sales ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">
                            {{ $salesSummary->sales_count ?? 0 }} invoices
                        </span>
                    </div>
                    <span class="zap-kpi-ico"><i class="fas fa-file-invoice"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Amount Collected</p>
                        <h4 class="zap-kpi-value is-ok">
                            ₹{{ number_format($salesSummary->collected_amount ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">Against posted sales</span>
                    </div>
                    <span class="zap-kpi-ico is-ok"><i class="fas fa-hand-holding-dollar"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Approved Expenses</p>
                        <h4 class="zap-kpi-value is-bad">
                            ₹{{ number_format($expenseSummary->approved_expenses ?? 0, 2) }}
                        </h4>
                        <span class="zap-kpi-note">Approved expense amount</span>
                    </div>
                    <span class="zap-kpi-ico is-bad"><i class="fas fa-receipt"></i></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card zap-kpi">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Operating Balance</p>
                        <h4 class="zap-kpi-value {{ $operatingBalance < 0 ? 'is-bad' : 'is-royal' }}">
                            ₹{{ number_format($operatingBalance, 2) }}
                        </h4>
                        <span class="zap-kpi-note">
                            Sales minus approved expenses
                        </span>
                    </div>
                    <span class="zap-kpi-ico"><i class="fas fa-scale-balanced"></i></span>
                </div>
            </div>
        </div>

    </div>

    {{-- Additional Summary --}}
    <div class="row g-3 zap-section">

        <div class="col-md-4">
            <div class="card zap-kpi zap-mini">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Outstanding Sales</p>
                        <h5 class="zap-kpi-value">
                            ₹{{ number_format($salesSummary->outstanding_amount ?? 0, 2) }}
                        </h5>
                    </div>
                    <span class="zap-kpi-ico"><i class="fas fa-hourglass-half"></i></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card zap-kpi zap-mini">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Draft Expenses</p>
                        <h5 class="zap-kpi-value is-warn">
                            ₹{{ number_format($expenseSummary->draft_expenses ?? 0, 2) }}
                        </h5>
                    </div>
                    <span class="zap-kpi-ico is-warn"><i class="fas fa-pen-ruler"></i></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card zap-kpi zap-mini">
                <div class="card-body">
                    <div>
                        <p class="zap-kpi-label">Cancelled Expenses</p>
                        <h5 class="zap-kpi-value is-bad">
                            ₹{{ number_format($expenseSummary->cancelled_expenses ?? 0, 2) }}
                        </h5>
                    </div>
                    <span class="zap-kpi-ico is-bad"><i class="fas fa-ban"></i></span>
                </div>
            </div>
        </div>

    </div>

    {{-- Branch Comparison --}}
    <div class="card zap-section">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-store"></i></span>
                Branch Performance Comparison
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Branch</th>
                        <th>Sales Invoices</th>
                        <th>Total Sales</th>
                        <th>Expense Records</th>
                        <th>Approved Expenses</th>
                        <th class="text-end">Operating Balance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branchSummary as $branch)
                        <tr>
                            <td><span class="zap-strong">{{ $branch->branch_name }}</span></td>

                            <td><span class="zap-badge is-info">{{ $branch->sales_count }}</span></td>

                            <td><span class="zap-price">₹{{ number_format($branch->total_sales, 2) }}</span></td>

                            <td><span class="zap-badge is-info">{{ $branch->expense_count }}</span></td>

                            <td><span class="zap-price">₹{{ number_format($branch->approved_expenses, 2) }}</span></td>

                            <td class="text-end">
                                <span class="zap-price {{ $branch->operating_balance < 0 ? 'is-bad' : 'is-ok' }}">
                                    ₹{{ number_format($branch->operating_balance, 2) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="zap-empty">
                                <i class="fas fa-store big"></i>
                                No branch records available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Monthly Trend --}}
    <div class="card zap-section">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-calendar-days"></i></span>
                Monthly Sales and Approved Expenses
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Sales</th>
                        <th>Approved Expenses</th>
                        <th class="text-end">Difference</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($monthlySummary as $month)
                        @php $difference = $month->sales - $month->expenses; @endphp

                        <tr>
                            <td>
                                <span class="zap-strong">
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $month->month)->format('F Y') }}
                                </span>
                            </td>

                            <td><span class="zap-price">₹{{ number_format($month->sales, 2) }}</span></td>

                            <td><span class="zap-price">₹{{ number_format($month->expenses, 2) }}</span></td>

                            <td class="text-end">
                                <span class="zap-price {{ $difference < 0 ? 'is-bad' : 'is-ok' }}">
                                    ₹{{ number_format($difference, 2) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="zap-empty">
                                <i class="fas fa-calendar-days big"></i>
                                No monthly transaction data available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="zap-note">
        <i class="fas fa-circle-info"></i>
        <span>
            <strong>Note:</strong> Operating balance is a simple comparison of
            posted sales and approved expenses. It is not net profit or a
            complete accounting balance. Sales returns, cost of goods sold,
            taxes and other financial adjustments are not deducted here.
        </span>
    </div>

</div>

@endsection