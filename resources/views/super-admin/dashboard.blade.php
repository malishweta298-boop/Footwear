@extends('super-admin.layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Super Admin Dashboard')
@section('page-description', 'Central platform management and overview.')

@php
    $safe = function (callable $callback, $default = null) {
        try {
            return $callback();
        } catch (\Throwable $e) {
            return $default;
        }
    };

    $saName    = auth('super_admin')->user()->name ?? 'Super Admin';
    $firstName = explode(' ', trim($saName))[0];
    $hour      = (int) now()->format('G');
    $greeting  = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    /* ---------- COMPANY DATA ---------- */
    $companyClass = \App\Models\Company::class;
    $companyReady = class_exists($companyClass);

    $hasActiveColumn = $companyReady && $safe(
        fn () => \Illuminate\Support\Facades\Schema::hasColumn((new $companyClass)->getTable(), 'is_active'),
        false
    );

    $totalCompanies  = 0;
    $activeCompanies = null;

    if ($companyReady) {
        $agg = $safe(function () use ($companyClass, $hasActiveColumn) {
            $q = $companyClass::query();
            return $hasActiveColumn
                ? $q->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active')->first()
                : $q->selectRaw('COUNT(*) as total')->first();
        });

        $totalCompanies  = (int) ($agg->total ?? 0);
        $activeCompanies = $hasActiveColumn ? (int) ($agg->active ?? 0) : null;
    }

    $inactiveCompanies = $hasActiveColumn ? max(0, $totalCompanies - $activeCompanies) : null;
    $activeRate        = ($hasActiveColumn && $totalCompanies > 0) ? round($activeCompanies / $totalCompanies * 100) : null;

    $recentCompanies = $companyReady
        ? $safe(fn () => $companyClass::latest()->take(7)->get(), collect())
        : collect();

    /* ---------- REGISTRATIONS: LAST 6 MONTHS ---------- */
    $registrationCounts = $companyReady
        ? collect($safe(
            fn () => $companyClass::where('created_at', '>=', now()->subMonths(5)->startOfMonth())->pluck('created_at'),
            collect()
        ))->map(fn ($d) => \Carbon\Carbon::parse($d)->format('Y-m'))->countBy()
        : collect();

    $months = collect(range(5, 0))->map(function ($ago) use ($registrationCounts) {
        $date = now()->subMonthsNoOverflow($ago);
        return [
            'label' => $date->format('M'),
            'count' => (int) ($registrationCounts[$date->format('Y-m')] ?? 0),
        ];
    });

    $newThisMonth = $months->last()['count'];
    $newLastMonth = $months->slice(-2, 1)->first()['count'] ?? 0;
    $monthChange  = $newThisMonth - $newLastMonth;
    $sparkMax     = max(1, $months->max('count'));

    /* ---------- SYSTEM HEALTH ---------- */
    $dbConnected = $safe(fn () => (bool) \Illuminate\Support\Facades\DB::connection()->getPdo(), false);
    $dbName      = $safe(fn () => \Illuminate\Support\Facades\DB::connection()->getDatabaseName(), '—');
    $dbDriver    = strtoupper(config('database.default') ?? '—');

    $diskTotal = @disk_total_space(base_path()) ?: 0;
    $diskFree  = @disk_free_space(base_path()) ?: 0;
    $diskUsed  = max(0, $diskTotal - $diskFree);
    $diskPct   = $diskTotal > 0 ? round($diskUsed / $diskTotal * 100) : 0;

    $formatBytes = function ($bytes) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $bytes = (float) $bytes;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return number_format($bytes, $i > 1 ? 1 : 0) . ' ' . $units[$i];
    };

    $environment = app()->environment();
    $debugOn     = (bool) config('app.debug');
    $debugRisk   = $debugOn && app()->isProduction();

    /* ---------- KPI DEFINITIONS ---------- */
    $kpis = [
        [
            'label' => 'Registered Companies',
            'value' => number_format($totalCompanies),
            'icon'  => 'fa-building',
            'note'  => 'Total platform registrations',
        ],
        [
            'label' => 'Active Companies',
            'value' => $activeCompanies !== null ? number_format($activeCompanies) : '—',
            'icon'  => 'fa-circle-check',
            'note'  => $inactiveCompanies !== null ? number_format($inactiveCompanies) . ' inactive' : 'Status unavailable',
            'chip'  => $activeRate !== null ? $activeRate . '% active' : null,
        ],
        [
            'label' => 'New This Month',
            'value' => number_format($newThisMonth),
            'icon'  => 'fa-user-plus',
            'note'  => 'Last month: ' . number_format($newLastMonth),
            'chip'  => $monthChange !== 0 ? ($monthChange > 0 ? '+' : '−') . abs($monthChange) : null,
            'down'  => $monthChange < 0,
            'spark' => true,
        ],
        [
            'label' => 'Central Database',
            'value' => $dbConnected ? 'Connected' : 'Offline',
            'icon'  => 'fa-database',
            'note'  => $dbDriver . ' · ' . $dbName,
            'state' => $dbConnected ? 'online' : 'offline',
        ],
    ];
@endphp

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — SUPER ADMIN DASHBOARD
   Locked to layout: --sidebar #255267 · active pill #CFE6F4
========================================================= */

.sa-dashboard {
    --c-sidebar: #255267;
    --c-sidebar-soft: #2E6178;
    --c-navy: #12294A;
    --c-navy2: #17375C;
    --c-royal: #24507F;
    --c-blue: #3F73AD;
    --c-sky: #8DB2DA;
    --c-sky-md: #B9D0EA;
    --c-sky-lt: #DCE8F4;
    --c-pill: #CFE6F4;
    --c-active-text: #16374F;
    --c-mist: #EEF4FB;
    --c-muted: #5F7592;
    --c-line: rgba(141, 178, 218, 0.35);
    --c-ok: #2E8B63;
    --c-bad: #C0524F;
    --c-warn: #9A6A12;
    --shadow: 0 12px 28px -20px rgba(18, 41, 74, 0.55);

    color: var(--c-navy2);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.sa-dashboard *,
.sa-dashboard *::before,
.sa-dashboard *::after { box-sizing: border-box; }

.sa-dashboard h2,
.sa-dashboard h4 {
    font-family: 'Outfit', system-ui, sans-serif;
}

/* ---------- HEADER ---------- */
.sa-dashboard .sd-header {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    padding: 26px 30px;
    border-radius: 18px;
    background: linear-gradient(125deg, var(--c-sidebar) 0%, var(--c-sidebar-soft) 45%, var(--c-royal) 100%);
    color: #fff;
    box-shadow: 0 20px 36px -24px rgba(37, 82, 103, 0.7);
}

.sa-dashboard .sd-header::before {
    content: "";
    position: absolute;
    top: -120px;
    right: -60px;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(185, 208, 234, 0.28), transparent 70%);
    pointer-events: none;
}

.sa-dashboard .sd-header > * { position: relative; }

.sa-dashboard .sd-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.sa-dashboard .sd-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.1);
    color: var(--c-sky-lt);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
}

.sa-dashboard .sd-pulse {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #5BD39B;
    box-shadow: 0 0 0 0 rgba(91, 211, 155, 0.55);
    animation: sdPulse 2s infinite;
}

.sa-dashboard .sd-pulse.bad {
    background: #F08A87;
    animation: none;
}

@keyframes sdPulse {
    70%  { box-shadow: 0 0 0 7px rgba(91, 211, 155, 0); }
    100% { box-shadow: 0 0 0 0 rgba(91, 211, 155, 0); }
}

.sa-dashboard .sd-header h2 {
    margin: 0;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.sa-dashboard .sd-header p {
    margin: 6px 0 0;
    color: var(--c-sky-md);
    font-size: 13px;
}

.sa-dashboard .sd-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.sa-dashboard .sd-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 18px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.sa-dashboard .sd-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    transform: translateY(-1px);
}

.sa-dashboard .sd-btn.solid {
    border-color: var(--c-pill);
    background: var(--c-pill);
    color: var(--c-active-text);
}

.sa-dashboard .sd-btn.solid:hover {
    background: #fff;
    color: var(--c-navy);
}

/* ---------- KPI ROW ---------- */
.sa-dashboard .sd-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-top: 20px;
}

.sa-dashboard .sd-kpi {
    position: relative;
    display: flex;
    gap: 14px;
    padding: 18px 18px 18px 20px;
    border: 1px solid var(--c-line);
    border-radius: 16px;
    background: #fff;
    box-shadow: var(--shadow);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.sa-dashboard .sd-kpi::before {
    content: "";
    position: absolute;
    left: 0;
    top: 18px;
    bottom: 18px;
    width: 3px;
    border-radius: 0 4px 4px 0;
    background: var(--c-sidebar);
}

.sa-dashboard .sd-kpi:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 32px -20px rgba(18, 41, 74, 0.45);
}

.sa-dashboard .sd-kpi-icon {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    border-radius: 12px;
    background: var(--c-pill);
    color: var(--c-sidebar);
    font-size: 16px;
}

.sa-dashboard .sd-kpi-body {
    min-width: 0;
    flex: 1;
}

.sa-dashboard .sd-kpi-label {
    display: block;
    color: var(--c-muted);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.sa-dashboard .sd-kpi-value {
    display: block;
    margin: 4px 0 3px;
    color: var(--c-navy);
    font-family: 'Outfit', system-ui, sans-serif;
    font-size: 26px;
    font-weight: 800;
    line-height: 1.05;
}

.sa-dashboard .sd-kpi-value.online  { color: var(--c-ok);  font-size: 20px; }
.sa-dashboard .sd-kpi-value.offline { color: var(--c-bad); font-size: 20px; }

.sa-dashboard .sd-kpi-note {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
    color: var(--c-muted);
    font-size: 11px;
}

.sa-dashboard .sd-trend {
    padding: 2px 8px;
    border-radius: 999px;
    background: #E6F4EE;
    color: var(--c-ok);
    font-size: 10px;
    font-weight: 700;
}

.sa-dashboard .sd-trend.down {
    background: #FBECEB;
    color: var(--c-bad);
}

.sa-dashboard .sd-spark {
    display: flex;
    align-items: flex-end;
    gap: 3px;
    height: 32px;
    align-self: flex-end;
}

.sa-dashboard .sd-spark i {
    display: block;
    width: 5px;
    min-height: 3px;
    border-radius: 3px;
    background: var(--c-sky-md);
}

.sa-dashboard .sd-spark i:last-child {
    background: var(--c-sidebar);
}

/* ---------- LAYOUT ---------- */
.sa-dashboard .sd-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.7fr) minmax(280px, 0.85fr);
    gap: 18px;
    margin-top: 20px;
    align-items: start;
}

.sa-dashboard .sd-col {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

.sa-dashboard .sd-panel {
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--c-line);
    border-radius: 16px;
    background: #fff;
    box-shadow: var(--shadow);
}

.sa-dashboard .sd-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid #EDF2F8;
    background: #F8FBFD;
}

.sa-dashboard .sd-panel-head h4 {
    margin: 0 0 2px;
    color: var(--c-navy);
    font-size: 14.5px;
    font-weight: 700;
}

.sa-dashboard .sd-panel-head p {
    margin: 0;
    color: var(--c-muted);
    font-size: 11.5px;
}

.sa-dashboard .sd-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 999px;
    background: var(--c-mist);
    color: var(--c-royal);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s ease, color 0.2s ease;
}

.sa-dashboard .sd-link:hover {
    background: var(--c-sidebar);
    color: #fff;
}

.sa-dashboard .sd-panel-body {
    padding: 18px 20px 20px;
}

/* ---------- CHARTS ---------- */
.sa-dashboard .sd-chart-area {
    position: relative;
    width: 100%;
    height: 240px;
}

.sa-dashboard .sd-donut-wrap {
    position: relative;
    width: 180px;
    height: 180px;
    margin: 4px auto 0;
}

.sa-dashboard .sd-donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

.sa-dashboard .sd-donut-center strong {
    color: var(--c-navy);
    font-family: 'Outfit', system-ui, sans-serif;
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
}

.sa-dashboard .sd-donut-center span {
    margin-top: 4px;
    color: var(--c-muted);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.sa-dashboard .sd-legend {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 18px;
}

.sa-dashboard .sd-legend-item {
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--c-mist);
}

.sa-dashboard .sd-legend-item span {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--c-muted);
    font-size: 11px;
}

.sa-dashboard .sd-legend-item strong {
    display: block;
    margin-top: 4px;
    color: var(--c-navy);
    font-family: 'Outfit', system-ui, sans-serif;
    font-size: 18px;
}

.sa-dashboard .sd-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

.sa-dashboard .sd-dot.active   { background: var(--c-sidebar); }
.sa-dashboard .sd-dot.inactive { background: var(--c-sky); }

.sa-dashboard .sd-note {
    display: block;
    margin-top: 10px;
    color: var(--c-muted);
    font-size: 11px;
    text-align: center;
}

/* ---------- TABLE ---------- */
.sa-dashboard .sd-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.sa-dashboard .sd-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}

.sa-dashboard .sd-table thead th {
    padding: 12px 18px;
    background: #F5F9FD;
    border-bottom: 1px solid #E3ECF6;
    color: var(--c-muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.sa-dashboard .sd-table tbody td {
    padding: 13px 18px;
    border-bottom: 1px solid #EDF2F8;
    color: var(--c-muted);
    vertical-align: middle;
}

.sa-dashboard .sd-table tbody tr:last-child td { border-bottom: 0; }
.sa-dashboard .sd-table tbody tr { transition: background 0.15s ease; }
.sa-dashboard .sd-table tbody tr:hover { background: #F7FBFD; }

.sa-dashboard .sd-company {
    display: flex;
    align-items: center;
    gap: 11px;
    color: var(--c-navy);
    font-weight: 700;
    text-decoration: none;
}

.sa-dashboard a.sd-company:hover {
    color: var(--c-sidebar);
}

.sa-dashboard .sd-avatar {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    border-radius: 10px;
    background: linear-gradient(145deg, var(--c-sky), var(--c-blue));
    color: #fff;
    font-family: 'Outfit', system-ui, sans-serif;
    font-size: 13px;
    font-weight: 700;
}

.sa-dashboard .sd-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
}

.sa-dashboard .sd-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.sa-dashboard .sd-badge.active   { background: #E6F4EE; color: var(--c-ok); }
.sa-dashboard .sd-badge.inactive { background: #FBECEB; color: var(--c-bad); }

.sa-dashboard .sd-go {
    display: inline-grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    color: var(--c-blue);
    font-size: 11px;
    transition: background 0.2s ease, color 0.2s ease;
}

.sa-dashboard .sd-table tbody tr:hover .sd-go {
    background: var(--c-sidebar);
    color: #fff;
}

.sa-dashboard .sd-empty {
    padding: 36px 20px !important;
    text-align: center;
}

.sa-dashboard .sd-empty i {
    display: block;
    margin-bottom: 10px;
    color: var(--c-sky);
    font-size: 24px;
}

/* ---------- INFRASTRUCTURE ---------- */
.sa-dashboard .sd-status {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 16px 20px 4px;
    padding: 13px 14px;
    border-radius: 12px;
    background: linear-gradient(120deg, #E6F4EE, #F2FAF6);
}

.sa-dashboard .sd-status.bad {
    background: linear-gradient(120deg, #FBECEB, #FDF5F4);
}

.sa-dashboard .sd-status-icon {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    border-radius: 50%;
    background: #fff;
    color: var(--c-ok);
}

.sa-dashboard .sd-status.bad .sd-status-icon {
    color: var(--c-bad);
}

.sa-dashboard .sd-status strong {
    display: block;
    color: var(--c-navy);
    font-size: 13px;
}

.sa-dashboard .sd-status small {
    color: var(--c-muted);
    font-size: 11px;
}

.sa-dashboard .sd-rows {
    padding: 6px 20px 4px;
}

.sa-dashboard .sd-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid #EDF2F8;
    font-size: 12.5px;
}

.sa-dashboard .sd-row:last-child { border-bottom: 0; }
.sa-dashboard .sd-row > span { color: var(--c-muted); }

.sa-dashboard .sd-tags {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.sa-dashboard .sd-tag {
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--c-mist);
    color: var(--c-royal);
    font-size: 11px;
    font-weight: 700;
}

.sa-dashboard .sd-tag.warn { background: #FFF4E1; color: var(--c-warn); }
.sa-dashboard .sd-tag.ok   { background: #E6F4EE; color: var(--c-ok); }

.sa-dashboard .sd-disk {
    padding: 8px 20px 18px;
}

.sa-dashboard .sd-disk-head {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
}

.sa-dashboard .sd-disk-head span   { color: var(--c-muted); }
.sa-dashboard .sd-disk-head strong { color: var(--c-navy); }

.sa-dashboard .sd-track {
    height: 8px;
    margin-top: 9px;
    overflow: hidden;
    border-radius: 999px;
    background: var(--c-mist);
}

.sa-dashboard .sd-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--c-blue), var(--c-sidebar));
}

.sa-dashboard .sd-fill.high {
    background: linear-gradient(90deg, #E0A25E, #C9782F);
}

.sa-dashboard .sd-disk-note {
    margin-top: 7px;
    color: var(--c-muted);
    font-size: 11px;
}

.sa-dashboard .sd-warning {
    display: flex;
    gap: 10px;
    margin: 0 20px 18px;
    padding: 12px 14px;
    border-radius: 12px;
    background: #FFF4E1;
    color: var(--c-warn);
    font-size: 11.5px;
    line-height: 1.5;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1250px) {
    .sa-dashboard .sd-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 1050px) {
    .sa-dashboard .sd-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .sa-dashboard .sd-header {
        padding: 20px;
        border-radius: 14px;
    }
    .sa-dashboard .sd-header h2 { font-size: 21px; }
    .sa-dashboard .sd-kpis { grid-template-columns: 1fr; }
    .sa-dashboard .sd-panel-head,
    .sa-dashboard .sd-panel-body,
    .sa-dashboard .sd-rows,
    .sa-dashboard .sd-disk {
        padding-left: 16px;
        padding-right: 16px;
    }
    .sa-dashboard .sd-status,
    .sa-dashboard .sd-warning {
        margin-left: 16px;
        margin-right: 16px;
    }
    .sa-dashboard .sd-table thead th,
    .sa-dashboard .sd-table tbody td {
        padding-left: 14px;
        padding-right: 14px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sa-dashboard .sd-pulse { animation: none; }
    .sa-dashboard .sd-kpi,
    .sa-dashboard .sd-btn { transition: none; }
    .sa-dashboard .sd-kpi:hover,
    .sa-dashboard .sd-btn:hover { transform: none; }
}
</style>
@endpush

@section('content')
<div class="sa-dashboard">

    {{-- HEADER --}}
    <section class="sd-header">
        <div>
            <div class="sd-meta">
                <span class="sd-chip">
                    <i class="fas fa-calendar-day"></i>
                    {{ now()->format('l, d M Y') }}
                </span>
                <span class="sd-chip">
                    <span class="sd-pulse {{ $dbConnected ? '' : 'bad' }}"></span>
                    {{ $dbConnected ? 'All systems operational' : 'Attention required' }}
                </span>
            </div>
            <h2>{{ $greeting }}, {{ $firstName }}</h2>
            <p>Company registrations and platform health at a glance.</p>
        </div>

        <div class="sd-actions">
            <a href="{{ route('super-admin.companies.index') }}" class="sd-btn solid">
                <i class="fas fa-building"></i> Company Directory
            </a>
            <a href="{{ route('super-admin.settings.index') }}" class="sd-btn">
                <i class="fas fa-gear"></i> Platform Settings
            </a>
        </div>
    </section>

    {{-- KPIs --}}
    <section class="sd-kpis">
        @foreach($kpis as $kpi)
            <div class="sd-kpi">
                <span class="sd-kpi-icon"><i class="fas {{ $kpi['icon'] }}"></i></span>
                <div class="sd-kpi-body">
                    <span class="sd-kpi-label">{{ $kpi['label'] }}</span>
                    <strong class="sd-kpi-value {{ $kpi['state'] ?? '' }}">{{ $kpi['value'] }}</strong>
                    <span class="sd-kpi-note">
                        {{ $kpi['note'] }}
                        @if(!empty($kpi['chip']))
                            <span class="sd-trend {{ !empty($kpi['down']) ? 'down' : '' }}">{{ $kpi['chip'] }}</span>
                        @endif
                    </span>
                </div>
                @if(!empty($kpi['spark']))
                    <div class="sd-spark" aria-hidden="true">
                        @foreach($months as $m)
                            <i style="height:{{ max(10, round($m['count'] / $sparkMax * 100)) }}%"></i>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </section>

    {{-- MAIN GRID --}}
    <section class="sd-grid">

        <div class="sd-col">

            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h4>Registration Trends</h4>
                        <p>New companies per month · last six months</p>
                    </div>
                </div>
                <div class="sd-panel-body">
                    <div class="sd-chart-area">
                        <canvas id="saRegistrationChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h4>Recent Companies</h4>
                        <p>Latest registrations on the platform</p>
                    </div>
                    <a href="{{ route('super-admin.companies.index') }}" class="sd-link">
                        View all <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="sd-table-wrap">
                    <table class="sd-table">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th style="width:52px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCompanies as $company)
                                <tr>
                                    <td>
                                        <a href="{{ route('super-admin.companies.index') }}" class="sd-company">
                                            <span class="sd-avatar">
                                                {{ mb_strtoupper(mb_substr($company->name ?? '?', 0, 1)) }}
                                            </span>
                                            {{ $company->name ?? 'Unnamed Company' }}
                                        </a>
                                    </td>
                                    <td>{{ $company->created_at?->format('d M Y') ?? '—' }}</td>
                                    <td>
                                        @if($hasActiveColumn)
                                            <span class="sd-badge {{ $company->is_active ? 'active' : 'inactive' }}">
                                                {{ $company->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('super-admin.companies.index') }}"
                                           class="sd-go" aria-label="Manage company">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="sd-empty">
                                        <i class="fas fa-building-circle-xmark"></i>
                                        No company registrations yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <aside class="sd-col">

            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h4>Company Status</h4>
                        <p>Active vs inactive</p>
                    </div>
                </div>
                <div class="sd-panel-body">
                    <div class="sd-donut-wrap">
                        <canvas id="saCompanyChart"></canvas>
                        <div class="sd-donut-center">
                            <strong>{{ number_format($totalCompanies) }}</strong>
                            <span>Total</span>
                        </div>
                    </div>
                    <div class="sd-legend">
                        <div class="sd-legend-item">
                            <span><i class="sd-dot active"></i> Active</span>
                            <strong>{{ $activeCompanies !== null ? number_format($activeCompanies) : '—' }}</strong>
                        </div>
                        <div class="sd-legend-item">
                            <span><i class="sd-dot inactive"></i> Inactive</span>
                            <strong>{{ $inactiveCompanies !== null ? number_format($inactiveCompanies) : '—' }}</strong>
                        </div>
                    </div>
                    @if(!$hasActiveColumn)
                        <small class="sd-note">Status column is unavailable.</small>
                    @endif
                </div>
            </div>

            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h4>Infrastructure</h4>
                        <p>Central application environment</p>
                    </div>
                </div>

                <div class="sd-status {{ $dbConnected ? '' : 'bad' }}">
                    <span class="sd-status-icon">
                        <i class="fas {{ $dbConnected ? 'fa-check' : 'fa-exclamation' }}"></i>
                    </span>
                    <div>
                        <strong>{{ $dbConnected ? 'System Operational' : 'Attention Required' }}</strong>
                        <small>
                            {{ $dbConnected ? 'Database connection is available.' : 'Database connection is unavailable.' }}
                        </small>
                    </div>
                </div>

                <div class="sd-rows">
                    <div class="sd-row">
                        <span>Environment</span>
                        <div class="sd-tags">
                            <span class="sd-tag">{{ ucfirst($environment) }}</span>
                        </div>
                    </div>
                    <div class="sd-row">
                        <span>Runtime</span>
                        <div class="sd-tags">
                            <span class="sd-tag">PHP {{ PHP_VERSION }}</span>
                            <span class="sd-tag">Laravel {{ app()->version() }}</span>
                        </div>
                    </div>
                    <div class="sd-row">
                        <span>Debug mode</span>
                        <div class="sd-tags">
                            <span class="sd-tag {{ $debugOn ? 'warn' : 'ok' }}">
                                {{ $debugOn ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($diskTotal > 0)
                    <div class="sd-disk">
                        <div class="sd-disk-head">
                            <span>Server disk usage</span>
                            <strong>{{ $diskPct }}%</strong>
                        </div>
                        <div class="sd-track">
                            <div class="sd-fill {{ $diskPct >= 85 ? 'high' : '' }}"
                                 style="width:{{ min(100, $diskPct) }}%"></div>
                        </div>
                        <div class="sd-disk-note">
                            {{ $formatBytes($diskUsed) }} of {{ $formatBytes($diskTotal) }} used
                        </div>
                    </div>
                @endif

                @if($debugRisk)
                    <div class="sd-warning">
                        <i class="fas fa-triangle-exclamation"></i>
                        <span>Debug mode is enabled in production. Review the application configuration.</span>
                    </div>
                @endif
            </div>

        </aside>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js could not be loaded.');
        return;
    }

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#5F7592';

    const hasStatusColumn = @json($hasActiveColumn);
    const active   = @json($activeCompanies ?? 0);
    const inactive = @json($inactiveCompanies ?? 0);
    const total    = @json($totalCompanies);

    const donut = document.getElementById('saCompanyChart');
    if (donut) {
        new Chart(donut, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Inactive'],
                datasets: [{
                    data: hasStatusColumn ? [active, inactive] : [total, 0],
                    backgroundColor: ['#255267', '#8DB2DA'],
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: { legend: { display: false } }
            }
        });
    }

    const line = document.getElementById('saRegistrationChart');
    if (line) {
        const gradient = line.getContext('2d').createLinearGradient(0, 0, 0, 240);
        gradient.addColorStop(0, 'rgba(37, 82, 103, 0.28)');
        gradient.addColorStop(1, 'rgba(141, 178, 218, 0)');

        new Chart(line, {
            type: 'line',
            data: {
                labels: @json($months->pluck('label')->values()),
                datasets: [{
                    label: 'New registrations',
                    data: @json($months->pluck('count')->values()),
                    borderColor: '#255267',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#255267',
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#12294A',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#EDF2F8' },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endpush