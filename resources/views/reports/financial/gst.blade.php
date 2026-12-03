@extends('layouts.admin')

@section('title', 'GST Summary Report')

@section('content')

@php
    $money = fn ($value) => ((float) ($value ?? 0) < 0 ? '-' : '') . '₹' . number_format(abs((float) ($value ?? 0)), 2);

    $dateLabel = fn ($date) => $date
        ? \Carbon\Carbon::parse($date)->format('d M Y')
        : '—';

    $branchName = $branches->firstWhere('id', $selectedBranchId)?->branch_name
        ?? 'All Branches';

    $companyName = $company->name ?? config('app.name', 'ZAPCODEX');

    $companyLogo = !empty($company->logo)
        ? asset('storage/' . $company->logo)
        : null;

    $net = [
        'taxable' => (float) $output['taxable'] - (float) $input['taxable'],
        'cgst'    => (float) $output['cgst'] - (float) $input['cgst'],
        'sgst'    => (float) $output['sgst'] - (float) $input['sgst'],
        'igst'    => (float) $output['igst'] - (float) $input['igst'],
        'gst'     => (float) $output['gst'] - (float) $input['gst'],
    ];

    $rates = collect($rateSummary);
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
    .zap-ui .zap-sec-kicker { display:block; margin-bottom:2px; font-family:var(--f-body); font-size:10px; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--blue); }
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
    .zap-ui .form-control:disabled, .zap-ui .form-select:disabled { opacity:.7; cursor:not-allowed; }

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
    .zap-ui .zap-stat-value.is-bad { color:var(--bad); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); width:100%; }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .table tfoot td { padding:14px 20px; background:var(--sky-lt); color:var(--navy); font-weight:800; font-size:13.5px; border-top:1px solid var(--line); }
    .zap-ui .table tr.grp td { background:var(--mist); color:var(--royal); font-size:11px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; padding:10px 20px; }
    .zap-ui .table tr.net-row td { background:var(--navy); color:#fff; font-family:var(--f-head); font-size:14px; font-weight:700; border:0; }
    .zap-ui .zap-r { text-align:right !important; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .zap-ui .zap-c { text-align:center !important; }
    .zap-ui .nowrap { white-space:nowrap; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }
    .zap-ui .table thead.two-row tr.sub th { background:#E4EDF7; }

    /* ---------- Empty state ---------- */
    .zap-ui .zap-empty { padding:40px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:10px; font-size:30px; color:var(--sky); }

    @media (max-width:575.98px) { .zap-ui .zap-hero { padding:1.2rem; } }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-stat, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-stat:hover { transform:none; }
    }

    /* =========================================================
       PRINT: PROFESSIONAL STATEMENT (grid tables, no stat cards)
    ========================================================= */
    @media print {
        @page { size:A4 landscape; margin:11mm 10mm 14mm; }

        html, body { margin:0 !important; padding:0 !important; background:#fff !important;
            -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }

        .no-print, .main-sidebar, .main-header, .main-footer, .content-header { display:none !important; }

        .content-wrapper, .content, .container-fluid { margin:0 !important; padding:0 !important; width:100% !important; background:#fff !important; }

        .zap-ui .print-only { display:block; }
        .zap-ui table.print-only { display:table; }

        /* Letterhead grid */
        .zap-ui table.p-grid { width:100%; border-collapse:collapse; margin-bottom:8px; }
        .zap-ui table.p-grid td { border:1px solid var(--grid); padding:5px 9px; font-size:9px; vertical-align:middle; }
        .zap-ui table.p-grid td.k { width:14%; background:var(--mist); color:var(--navy); font-weight:700; }
        .zap-ui table.p-grid td.ttl { background:var(--navy); color:#fff; text-align:center; font-family:var(--f-head); font-size:13px; font-weight:800; letter-spacing:.14em; }
        .zap-ui .lh-brand { display:flex; align-items:center; gap:12px; }
        .zap-ui .lh-brand img { max-width:70px; max-height:56px; object-fit:contain; }
        .zap-ui .lh-logo { width:46px; height:46px; display:grid; place-items:center; border-radius:8px; background:var(--navy); color:#fff; font-family:var(--f-head); font-size:24px; font-weight:800; }
        .zap-ui .lh-brand h1 { margin:0; font-family:var(--f-head); font-size:18px; font-weight:800; color:var(--navy); }
        .zap-ui .lh-brand p { margin:2px 0 0; font-size:9px; font-weight:700; color:var(--blue); }

        /* Section cards become plain framed grids */
        .zap-ui .card { margin:0 0 9px; border-radius:0; box-shadow:none !important; border:1px solid var(--grid); overflow:visible; }
        .zap-ui .card-header { padding:5px 10px; background:var(--mist) !important; break-after:avoid; page-break-after:avoid; }
        .zap-ui .card-title, .zap-ui .card-header h5 { font-size:11px; }
        .zap-ui .zap-title-ico, .zap-ui .zap-count-pill { display:none; }
        .zap-ui .zap-sec-kicker { font-size:7px; }
        .zap-ui .table-responsive { overflow:visible !important; }

        .zap-ui .table { font-size:8px; border-collapse:collapse; }
        .zap-ui .table thead { display:table-header-group; }
        .zap-ui .table tfoot { display:table-row-group; }
        .zap-ui .table tr { break-inside:avoid; page-break-inside:avoid; }
        .zap-ui .table thead th { padding:5px 6px; background:var(--navy) !important; color:#fff !important; border:1px solid var(--navy); font-size:7.5px; text-align:center; }
        .zap-ui .table thead.two-row tr.sub th { background:var(--navy-2) !important; }
        .zap-ui .table td { padding:4px 6px; font-size:8px; border:1px solid var(--grid); }
        .zap-ui .table tbody tr:nth-child(even) td { background:#F7FAFD !important; }
        .zap-ui .table tfoot td { padding:5px 6px; font-size:8px; background:var(--sky-lt) !important; border:1px solid var(--grid); }
        .zap-ui .table tr.grp td { padding:4px 6px; font-size:7.5px; background:var(--sky-lt) !important; }
        .zap-ui .table tr.net-row td { font-size:9.5px; background:var(--navy) !important; border-color:var(--navy); }
        .zap-ui .zap-index { width:30px; }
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
            <div class="zap-hero-ico"><i class="fas fa-file-invoice-dollar"></i></div>
            <div>
                <p class="zap-crumb">Financial Reports / Taxation</p>
                <h3 class="zap-page-title">GST Summary Report</h3>
                <p class="zap-page-sub">Sales tax, purchase tax, returns and GST position.</p>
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
                <span class="zap-title-ico"><i class="fas fa-sliders-h"></i></span> Filter GST Report
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('reports.financial.gst') }}">
                <div class="zap-filter">

                    <div>
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}">
                    </div>

                    <div>
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ $toDate }}">
                    </div>

                    <div>
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select form-control"
                            {{ auth()->user()->branch_id ? 'disabled' : '' }}>
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (int) $selectedBranchId === (int) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>

                        @if(auth()->user()->branch_id)
                            <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                        @endif
                    </div>

                    <div class="zap-filter-actions">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>
                        <a href="{{ route('reports.financial.gst') }}" class="zap-btn is-edit">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stat cards (screen only, never printed) --}}
    <div class="zap-stats no-print">

        <div class="zap-stat">
            <div class="zap-stat-ico is-ok"><i class="fas fa-arrow-up"></i></div>
            <div>
                <div class="zap-stat-label">Output GST (Sales)</div>
                <div class="zap-stat-value is-ok">{{ $money($output['gst']) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-sky"><i class="fas fa-arrow-down"></i></div>
            <div>
                <div class="zap-stat-label">Input GST (Purchases)</div>
                <div class="zap-stat-value is-royal">{{ $money($input['gst']) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-navy"><i class="fas fa-balance-scale"></i></div>
            <div>
                <div class="zap-stat-label">{{ $netGst >= 0 ? 'Net GST Payable' : 'Net GST Credit' }}</div>
                <div class="zap-stat-value {{ $netGst >= 0 ? 'is-bad' : 'is-ok' }}">{{ $money($netGst) }}</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico"><i class="fas fa-file-invoice"></i></div>
            <div>
                <div class="zap-stat-label">Sales / Purchase Invoices</div>
                <div class="zap-stat-value">
                    {{ number_format($salesSummary->invoice_count) }} / {{ number_format($purchasesSummary->invoice_count) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Print letterhead (grid) --}}
    <table class="p-grid print-only">
        <colgroup>
            <col style="width:58%"><col style="width:42%">
        </colgroup>
        <tr>
            <td>
                <div class="lh-brand">
                    @if($companyLogo)
                        <img src="{{ $companyLogo }}" alt="Company Logo">
                    @else
                        <div class="lh-logo">{{ strtoupper(mb_substr($companyName, 0, 1)) }}</div>
                    @endif
                    <div>
                        <h1>{{ $companyName }}</h1>
                        <p>GSTIN: {{ $company->gst_number ?? 'Not Provided' }}</p>
                    </div>
                </div>
            </td>
            <td class="ttl">GST SUMMARY REPORT</td>
        </tr>
    </table>

    <table class="p-grid print-only">
        <tr>
            <td class="k">Report Period</td>
            <td>{{ $dateLabel($fromDate) }} to {{ $dateLabel($toDate) }}</td>
            <td class="k">Branch</td>
            <td>{{ $branchName }}</td>
            <td class="k">Generated</td>
            <td>{{ now()->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    {{-- A. GST summary statement --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-percent"></i></span>
                    <span><span class="zap-sec-kicker">Section A · Tax Overview</span>GST Summary Statement</span>
                </h5>
                <span class="zap-count-pill">{{ $dateLabel($fromDate) }} – {{ $dateLabel($toDate) }}</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Particulars</th>
                        <th class="zap-r">Taxable Value</th>
                        <th class="zap-r">CGST</th>
                        <th class="zap-r">SGST</th>
                        <th class="zap-r">IGST</th>
                        <th class="zap-r">Total GST</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="grp"><td colspan="6">Output GST — Outward Supplies (Sales)</td></tr>
                    <tr>
                        <td class="zap-strong">Sales (Taxable)</td>
                        <td class="zap-r">{{ $money($output['taxable']) }}</td>
                        <td class="zap-r">{{ $money($output['cgst']) }}</td>
                        <td class="zap-r">{{ $money($output['sgst']) }}</td>
                        <td class="zap-r">{{ $money($output['igst']) }}</td>
                        <td class="zap-r zap-strong">{{ $money($output['gst']) }}</td>
                    </tr>

                    <tr class="grp"><td colspan="6">Input GST — Inward Supplies (Purchases)</td></tr>
                    <tr>
                        <td class="zap-strong">Purchases (Taxable)</td>
                        <td class="zap-r">{{ $money($input['taxable']) }}</td>
                        <td class="zap-r">{{ $money($input['cgst']) }}</td>
                        <td class="zap-r">{{ $money($input['sgst']) }}</td>
                        <td class="zap-r">{{ $money($input['igst']) }}</td>
                        <td class="zap-r zap-strong">{{ $money($input['gst']) }}</td>
                    </tr>

                    <tr class="grp"><td colspan="6">Net Position (Output − Input)</td></tr>
                    <tr>
                        <td class="zap-strong">Difference</td>
                        <td class="zap-r">{{ $money($net['taxable']) }}</td>
                        <td class="zap-r">{{ $money($net['cgst']) }}</td>
                        <td class="zap-r">{{ $money($net['sgst']) }}</td>
                        <td class="zap-r">{{ $money($net['igst']) }}</td>
                        <td class="zap-r zap-strong">{{ $money($net['gst']) }}</td>
                    </tr>
                </tbody>

                <tfoot>
                    <tr class="net-row">
                        <td colspan="5" style="background:var(--navy);color:#fff;">
                            {{ $netGst >= 0 ? 'NET GST PAYABLE (before applicable adjustments)' : 'NET GST CREDIT (Input exceeds Output)' }}
                        </td>
                        <td class="zap-r" style="background:var(--navy);color:#fff;">{{ $money($netGst) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- B. Transaction count --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-hashtag"></i></span>
                <span><span class="zap-sec-kicker">Section B · Volume</span>Transaction Count</span>
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="zap-c">Sales Invoices</th>
                        <th class="zap-c">Sales Returns</th>
                        <th class="zap-c">Purchase Invoices</th>
                        <th class="zap-c">Purchase Returns</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="zap-c zap-strong">{{ number_format($salesSummary->invoice_count) }}</td>
                        <td class="zap-c zap-strong">{{ number_format($salesReturns->return_count) }}</td>
                        <td class="zap-c zap-strong">{{ number_format($purchasesSummary->invoice_count) }}</td>
                        <td class="zap-c zap-strong">{{ number_format($purchaseReturns->return_count) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- C. GST rate summary --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-layer-group"></i></span>
                <span><span class="zap-sec-kicker">Section C · Rate-wise Analysis</span>GST Rate Summary</span>
            </h5>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table align-middle mb-0">
                <thead class="two-row">
                    <tr>
                        <th rowspan="2" class="zap-c">GST Rate</th>
                        <th colspan="2" class="zap-c">Sales</th>
                        <th colspan="2" class="zap-c">Purchases</th>
                    </tr>
                    <tr class="sub">
                        <th class="zap-r">Taxable Amount</th>
                        <th class="zap-r">GST Amount</th>
                        <th class="zap-r">Taxable Amount</th>
                        <th class="zap-r">GST Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rateSummary as $rate)
                        <tr>
                            <td class="zap-c"><span class="zap-code">{{ number_format($rate['rate'], 2) }}%</span></td>
                            <td class="zap-r">{{ $money($rate['sales_taxable']) }}</td>
                            <td class="zap-r">{{ $money($rate['sales_gst']) }}</td>
                            <td class="zap-r">{{ $money($rate['purchase_taxable']) }}</td>
                            <td class="zap-r">{{ $money($rate['purchase_gst']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No GST rate data found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($rates->isNotEmpty())
                    <tfoot>
                        <tr>
                            <td class="zap-c">TOTAL</td>
                            <td class="zap-r">{{ $money($rates->sum('sales_taxable')) }}</td>
                            <td class="zap-r">{{ $money($rates->sum('sales_gst')) }}</td>
                            <td class="zap-r">{{ $money($rates->sum('purchase_taxable')) }}</td>
                            <td class="zap-r">{{ $money($rates->sum('purchase_gst')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- D. Sales register --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-arrow-trend-up"></i></span>
                    <span><span class="zap-sec-kicker">Section D · Outward Supplies</span>Sales GST Register</span>
                </h5>
                <span class="zap-count-pill">{{ $salesRegister->count() }} Records</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice No.</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Customer GSTIN</th>
                        <th>Branch</th>
                        <th class="zap-r">Taxable</th>
                        <th class="zap-r">CGST</th>
                        <th class="zap-r">SGST</th>
                        <th class="zap-r">IGST</th>
                        <th class="zap-r">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesRegister as $index => $row)
                        <tr>
                            <td class="zap-index">{{ $index + 1 }}</td>
                            <td class="nowrap zap-strong">{{ $row->invoice_number }}</td>
                            <td class="nowrap">{{ $dateLabel($row->sale_date) }}</td>
                            <td>{{ $row->party_name ?? 'Walk-in Customer' }}</td>
                            <td>{{ $row->party_gst ?? '—' }}</td>
                            <td>{{ $row->branch_name ?? '—' }}</td>
                            <td class="zap-r">{{ $money($row->taxable_amount) }}</td>
                            <td class="zap-r">{{ $money($row->cgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->sgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->igst_amount) }}</td>
                            <td class="zap-r zap-strong">{{ $money($row->grand_total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No sales invoices found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($salesRegister->count())
                    <tfoot>
                        <tr>
                            <td colspan="6" class="zap-r">TOTAL</td>
                            <td class="zap-r">{{ $money($salesRegister->sum('taxable_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesRegister->sum('cgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesRegister->sum('sgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesRegister->sum('igst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesRegister->sum('grand_total')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- E. Purchase register --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-arrow-trend-down"></i></span>
                    <span><span class="zap-sec-kicker">Section E · Inward Supplies</span>Purchase GST Register</span>
                </h5>
                <span class="zap-count-pill">{{ $purchaseRegister->count() }} Records</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Purchase No.</th>
                        <th>Supplier Invoice</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Supplier GSTIN</th>
                        <th>Branch</th>
                        <th class="zap-r">Taxable</th>
                        <th class="zap-r">CGST</th>
                        <th class="zap-r">SGST</th>
                        <th class="zap-r">IGST</th>
                        <th class="zap-r">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseRegister as $index => $row)
                        <tr>
                            <td class="zap-index">{{ $index + 1 }}</td>
                            <td class="nowrap zap-strong">{{ $row->purchase_number }}</td>
                            <td>{{ $row->supplier_invoice_number ?? '—' }}</td>
                            <td class="nowrap">{{ $dateLabel($row->purchase_date) }}</td>
                            <td>{{ $row->party_name ?? '—' }}</td>
                            <td>{{ $row->party_gst ?? '—' }}</td>
                            <td>{{ $row->branch_name ?? '—' }}</td>
                            <td class="zap-r">{{ $money($row->taxable_amount) }}</td>
                            <td class="zap-r">{{ $money($row->cgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->sgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->igst_amount) }}</td>
                            <td class="zap-r zap-strong">{{ $money($row->grand_total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No purchase invoices found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($purchaseRegister->count())
                    <tfoot>
                        <tr>
                            <td colspan="7" class="zap-r">TOTAL</td>
                            <td class="zap-r">{{ $money($purchaseRegister->sum('taxable_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseRegister->sum('cgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseRegister->sum('sgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseRegister->sum('igst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseRegister->sum('grand_total')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- F. Sales returns --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-rotate-left"></i></span>
                    <span><span class="zap-sec-kicker">Section F · Outward Supply Adjustments</span>Sales Returns Register</span>
                </h5>
                <span class="zap-count-pill">{{ $salesReturnsRegister->count() }} Records</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Return No.</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th class="zap-r">Taxable</th>
                        <th class="zap-r">CGST</th>
                        <th class="zap-r">SGST</th>
                        <th class="zap-r">IGST</th>
                        <th class="zap-r">Return Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesReturnsRegister as $index => $row)
                        <tr>
                            <td class="zap-index">{{ $index + 1 }}</td>
                            <td class="nowrap zap-strong">{{ $row->return_number }}</td>
                            <td class="nowrap">{{ $dateLabel($row->return_date) }}</td>
                            <td>{{ $row->party_name ?? '—' }}</td>
                            <td class="zap-r">{{ $money($row->taxable_amount) }}</td>
                            <td class="zap-r">{{ $money($row->cgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->sgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->igst_amount) }}</td>
                            <td class="zap-r zap-strong">{{ $money($row->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No processed sales returns found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($salesReturnsRegister->count())
                    <tfoot>
                        <tr>
                            <td colspan="4" class="zap-r">TOTAL</td>
                            <td class="zap-r">{{ $money($salesReturnsRegister->sum('taxable_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesReturnsRegister->sum('cgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesReturnsRegister->sum('sgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesReturnsRegister->sum('igst_amount')) }}</td>
                            <td class="zap-r">{{ $money($salesReturnsRegister->sum('total_amount')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- G. Purchase returns --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-rotate-right"></i></span>
                    <span><span class="zap-sec-kicker">Section G · Inward Supply Adjustments</span>Purchase Returns Register</span>
                </h5>
                <span class="zap-count-pill">{{ $purchaseReturnsRegister->count() }} Records</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Return No.</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th class="zap-r">Subtotal</th>
                        <th class="zap-r">Discount</th>
                        <th class="zap-r">CGST</th>
                        <th class="zap-r">SGST</th>
                        <th class="zap-r">IGST</th>
                        <th class="zap-r">Return Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchaseReturnsRegister as $index => $row)
                        <tr>
                            <td class="zap-index">{{ $index + 1 }}</td>
                            <td class="nowrap zap-strong">{{ $row->return_number }}</td>
                            <td class="nowrap">{{ $dateLabel($row->return_date) }}</td>
                            <td>{{ $row->party_name ?? '—' }}</td>
                            <td class="zap-r">{{ $money($row->subtotal) }}</td>
                            <td class="zap-r">{{ $money($row->discount_amount) }}</td>
                            <td class="zap-r">{{ $money($row->cgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->sgst_amount) }}</td>
                            <td class="zap-r">{{ $money($row->igst_amount) }}</td>
                            <td class="zap-r zap-strong">{{ $money($row->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="zap-empty">
                                <i class="fas fa-inbox big"></i>
                                No completed purchase returns found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($purchaseReturnsRegister->count())
                    <tfoot>
                        <tr>
                            <td colspan="4" class="zap-r">TOTAL</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('subtotal')) }}</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('discount_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('cgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('sgst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('igst_amount')) }}</td>
                            <td class="zap-r">{{ $money($purchaseReturnsRegister->sum('total_amount')) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- Print footer (every page) --}}
    <div class="print-foot print-only" style="display:none;">
        <div>
            <strong>{{ $companyName }}</strong>
            · GST Summary Report · {{ $dateLabel($fromDate) }} to {{ $dateLabel($toDate) }}
        </div>
        <div>Generated {{ now()->format('d M Y, h:i A') }} · ZAPCODEX</div>
    </div>

</div>

@endsection