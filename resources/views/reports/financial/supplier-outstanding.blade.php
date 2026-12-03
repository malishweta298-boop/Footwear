@extends('layouts.admin')

@section('title', 'Supplier Outstanding Report')

@section('content')

@php
    $money = fn ($value) => ((float) $value < 0 ? '-' : '') . '₹' . number_format(abs((float) $value), 2);

    $asOf = \Carbon\Carbon::parse($asOfDate)->format('d M Y');

    $branchLabel = $branches->firstWhere('id', $selectedBranchId)?->branch_name ?? 'All Branches';
    $supplierLabel = $suppliersList->firstWhere('id', $selectedSupplierId)?->supplier_name ?? 'All Suppliers';
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35); --grid:#9FB3C8;
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }
    .zap-ui .print-only { display:none; }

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
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title, .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }

    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-toolbar-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    .zap-ui .zap-filter { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; align-items:end; }
    .zap-ui .zap-filter-actions { display:flex; gap:8px; }

    /* ---------- Stat cards (screen only) ---------- */
    .zap-ui .zap-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; margin-bottom:1.3rem; }
    .zap-ui .zap-stat {
        display:flex; align-items:center; gap:14px; padding:18px 20px; border-radius:26px; background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
        transition:transform .25s ease, box-shadow .25s ease;
    }
    .zap-ui .zap-stat:hover { transform:translateY(-3px); }
    .zap-ui .zap-stat-ico {
        width:48px; height:48px; flex:none; display:grid; place-items:center; border-radius:16px; color:#fff; font-size:1.05rem;
        background:linear-gradient(145deg,var(--blue),var(--royal)); box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }
    .zap-ui .zap-stat-ico.is-ok { background:linear-gradient(145deg,#3FAE82,var(--ok)); box-shadow:0 12px 22px -14px rgba(46,139,99,.9); }
    .zap-ui .zap-stat-ico.is-sky { background:linear-gradient(145deg,var(--sky),var(--blue)); }
    .zap-ui .zap-stat-ico.is-navy { background:linear-gradient(145deg,var(--royal),var(--navy)); }
    .zap-ui .zap-stat-label { font-size:12px; font-weight:600; color:var(--muted); }
    .zap-ui .zap-stat-value { margin-top:2px; font-family:var(--f-head); font-size:1.3rem; font-weight:700; color:var(--navy); letter-spacing:-.01em; }
    .zap-ui .zap-stat-value.is-ok { color:var(--ok); }
    .zap-ui .zap-stat-value.is-royal { color:var(--royal); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); width:100%; }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-r { text-align:right !important; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .zap-ui .zap-c { text-align:center !important; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    @media (max-width:575.98px) { .zap-ui .zap-hero { padding:1.2rem; } }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-stat, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-stat:hover { transform:none; }
    }

    /* =========================================================
       PRINT
    ========================================================= */
    @media print {
        @page { size:A4 landscape; margin:11mm 10mm 14mm; }

        html, body { margin:0 !important; padding:0 !important; background:#fff !important;
            -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }

        .no-print, .main-sidebar, .main-header, .main-footer, .content-header { display:none !important; }

        .content-wrapper, .content, .container-fluid { margin:0 !important; padding:0 !important; width:100% !important; background:#fff !important; }

        .zap-ui .print-only { display:block; }
        .zap-ui table.print-only { display:table; }

        .zap-ui table.p-grid { width:100%; border-collapse:collapse; margin-bottom:8px; }
        .zap-ui table.p-grid td, .zap-ui table.p-grid th { border:1px solid var(--grid); padding:5px 8px; font-size:9px; vertical-align:middle; text-align:left; }
        .zap-ui table.p-grid td.k { width:14%; background:var(--mist); color:var(--navy); font-weight:700; }
        .zap-ui table.p-grid td.ttl { background:var(--navy); color:#fff; text-align:center; font-family:var(--f-head); font-size:13px; font-weight:800; letter-spacing:.14em; }
        .zap-ui table.p-grid h1 { margin:0; font-family:var(--f-head); font-size:18px; font-weight:800; color:var(--navy); }
        .zap-ui table.p-grid .sub { font-size:9px; font-weight:700; color:var(--blue); }
        .zap-ui table.p-grid th { background:var(--navy); color:#fff; font-size:8px; letter-spacing:.06em; text-transform:uppercase; text-align:center; }
        .zap-ui table.p-grid td.v { text-align:center; font-weight:800; color:var(--navy); font-size:10px; }

        .zap-ui .card { margin:0 0 8px; border-radius:0; box-shadow:none !important; border:1px solid var(--grid); overflow:visible; }
        .zap-ui .card-header { padding:6px 10px; background:var(--mist) !important; }
        .zap-ui .card-title, .zap-ui .card-header h5 { font-size:11px; }
        .zap-ui .zap-title-ico { display:none; }
        .zap-ui .table-responsive { overflow:visible !important; }

        .zap-ui .table { font-size:8px; border-collapse:collapse; }
        .zap-ui .table thead { display:table-header-group; }
        .zap-ui .table tr { break-inside:avoid; page-break-inside:avoid; }
        .zap-ui .table thead th { padding:5px 6px; background:var(--navy) !important; color:#fff !important; border:1px solid var(--navy); font-size:7.5px; text-align:center; }
        .zap-ui .table td { padding:4px 6px; font-size:8px; border:1px solid var(--grid); }
        .zap-ui .table tbody tr:nth-child(even) td { background:#F7FAFD !important; }
        .zap-ui .zap-badge { background:transparent !important; padding:0; color:var(--navy) !important; }
        .zap-ui .zap-badge.has-dot::before { display:none; }
        .zap-ui .zap-code { background:transparent; padding:0; }

        .zap-ui .print-foot {
            position:fixed; left:0; right:0; bottom:0; display:flex !important; justify-content:space-between;
            padding-top:4px; border-top:2px solid var(--navy); background:#fff; font-size:7.5px; color:var(--muted);
        }
        .zap-ui .print-foot strong { color:var(--navy); }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page header --}}
    <div class="zap-hero no-print">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-truck"></i></div>
            <div>
                <p class="zap-crumb">Financial Reports</p>
                <h3 class="zap-page-title">Supplier Outstanding Report</h3>
                <p class="zap-page-sub">Supplier-wise payable and receivable balances</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('reports.financial.index') }}" class="zap-btn is-white">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <button type="button" class="zap-btn is-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card no-print">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-filter"></i></span> Report Filters
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('reports.financial.supplier-outstanding') }}">
                <div class="zap-filter">

                    @if(!$branches->isEmpty())
                        <div>
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select form-control">
                                <option value="">All Available Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ (string) $selectedBranchId === (string) $branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-select form-control">
                            <option value="">All Suppliers</option>
                            @foreach($suppliersList as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ (string) $selectedSupplierId === (string) $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">As of Date</label>
                        <input type="date" name="as_of_date" class="form-control" value="{{ $asOfDate }}">
                    </div>

                    <div>
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control"
                               value="{{ $search }}" placeholder="Name, code, phone">
                    </div>

                    <div class="zap-filter-actions">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>
                        <a href="{{ route('reports.financial.supplier-outstanding') }}" class="zap-btn is-edit">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stat cards (screen only) --}}
    <div class="zap-stats no-print">

        <div class="zap-stat">
            <div class="zap-stat-ico"><i class="fas fa-truck"></i></div>
            <div>
                <div class="zap-stat-label">Suppliers with Balance</div>
                <div class="zap-stat-value">{{ number_format($summary['supplier_count']) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-ok"><i class="fas fa-arrow-up"></i></div>
            <div>
                <div class="zap-stat-label">Payable to Suppliers (Dr)</div>
                <div class="zap-stat-value is-ok">{{ $money($summary['payable']) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-sky"><i class="fas fa-arrow-down"></i></div>
            <div>
                <div class="zap-stat-label">Receivable from Suppliers (Cr)</div>
                <div class="zap-stat-value is-royal">{{ $money($summary['receivable']) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-navy"><i class="fas fa-balance-scale"></i></div>
            <div>
                <div class="zap-stat-label">Net Outstanding</div>
                <div class="zap-stat-value">{{ $money($summary['net_outstanding']) }}</div>
            </div>
        </div>

    </div>

    {{-- Print header (grid) --}}
    <table class="p-grid print-only">
        <colgroup>
            <col style="width:58%"><col style="width:42%">
        </colgroup>
        <tr>
            <td>
                <h1>{{ config('app.name') }}</h1>
                <div class="sub">Supplier-wise payable and receivable balances</div>
            </td>
            <td class="ttl">SUPPLIER OUTSTANDING REPORT</td>
        </tr>
    </table>

    <table class="p-grid print-only">
        <tr>
            <td class="k">As of Date</td><td>{{ $asOf }}</td>
            <td class="k">Branch</td><td>{{ $branchLabel }}</td>
            <td class="k">Supplier</td><td>{{ $supplierLabel }}</td>
            <td class="k">Generated</td><td>{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    <table class="p-grid print-only">
        <thead>
            <tr>
                <th>Suppliers with Balance</th>
                <th>Payable (Dr)</th>
                <th>Receivable (Cr)</th>
                <th>Net Outstanding</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="v">{{ number_format($summary['supplier_count']) }}</td>
                <td class="v">{{ $money($summary['payable']) }}</td>
                <td class="v">{{ $money($summary['receivable']) }}</td>
                <td class="v">{{ $money($summary['net_outstanding']) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Details --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-list"></i></span> Supplier Outstanding Details
                </h5>

                <div class="zap-toolbar-right">
                    <span class="zap-count-pill">As of {{ $asOf }}</span>
                    <span class="zap-count-pill">{{ $suppliers->total() }} total</span>
                </div>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Supplier Code</th>
                        <th>Supplier Name</th>
                        <th>Phone</th>
                        <th class="zap-r">Total Debit</th>
                        <th class="zap-r">Total Credit</th>
                        <th class="zap-r">Outstanding</th>
                        <th class="zap-c">Balance Type</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $index => $supplier)
                        <tr>
                            <td class="zap-index">{{ $suppliers->firstItem() + $index }}</td>
                            <td><span class="zap-code">{{ $supplier->supplier_code ?: '—' }}</span></td>
                            <td class="zap-strong">{{ $supplier->supplier_name }}</td>
                            <td>{{ $supplier->phone ?: '—' }}</td>
                            <td class="zap-r">{{ $money($supplier->total_debit) }}</td>
                            <td class="zap-r">{{ $money($supplier->total_credit) }}</td>
                            <td class="zap-r zap-strong">{{ $money(abs((float) $supplier->outstanding)) }}</td>
                            <td class="zap-c">
                                @if($supplier->outstanding > 0)
                                    <span class="zap-badge has-dot is-active">Payable (Dr)</span>
                                @elseif($supplier->outstanding < 0)
                                    <span class="zap-badge has-dot is-info">Receivable (Cr)</span>
                                @else
                                    <span class="zap-badge has-dot is-muted">Settled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No outstanding supplier balances found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="zap-table-foot no-print">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>

    {{-- Print footer --}}
    <div class="print-foot print-only" style="display:none;">
        <div><strong>{{ config('app.name') }}</strong> · Supplier Outstanding Report · As of {{ $asOf }}</div>
        <div>Generated {{ now()->format('d M Y, h:i A') }}</div>
    </div>

</div>

@endsection