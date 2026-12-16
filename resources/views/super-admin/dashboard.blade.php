@extends('super-admin.layouts.app')

@section('title', 'Dashboard')

@section('page-heading', 'Super Admin Dashboard')

@section('page-description', 'Central platform management and overview.')

@php
    /* =====================================================
       DYNAMIC DATA
       Every lookup is wrapped so a missing table, column or
       model can never break the dashboard.
    ===================================================== */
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

    /* ---------- Companies ---------- */
    $companyClass = \App\Models\Company::class;
    $companyReady = class_exists($companyClass);

    $hasActiveColumn = $companyReady && $safe(
        fn () => \Illuminate\Support\Facades\Schema::hasColumn((new $companyClass)->getTable(), 'is_active'),
        false
    );

    $totalCompanies  = $companyReady ? $safe(fn () => $companyClass::count(), 0) : 0;
    $activeCompanies = $hasActiveColumn ? $safe(fn () => $companyClass::where('is_active', 1)->count(), 0) : null;
    $inactiveCompanies = $hasActiveColumn ? max(0, $totalCompanies - $activeCompanies) : null;

    $newThisMonth = $companyReady
        ? $safe(fn () => $companyClass::where('created_at', '>=', now()->startOfMonth())->count(), 0)
        : 0;

    $newLastMonth = $companyReady
        ? $safe(fn () => $companyClass::whereBetween('created_at', [
            now()->subMonthNoOverflow()->startOfMonth(),
            now()->subMonthNoOverflow()->endOfMonth(),
        ])->count(), 0)
        : 0;

    $monthChange = $newThisMonth - $newLastMonth;

    $recentCompanies = $companyReady
        ? $safe(fn () => $companyClass::latest()->take(6)->get(), collect())
        : collect();

    /* ---------- Registrations: last 6 months ---------- */
    $registrationDates = $companyReady
        ? $safe(
            fn () => $companyClass::where('created_at', '>=', now()->subMonths(5)->startOfMonth())->pluck('created_at'),
            collect()
        )
        : collect();

    $registrationCounts = collect($registrationDates)
        ->map(fn ($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->countBy();

    $months = collect(range(5, 0))->map(function ($ago) use ($registrationCounts) {
        $date = now()->subMonthsNoOverflow($ago);

        return [
            'label' => $date->format('M'),
            'full'  => $date->format('F Y'),
            'count' => (int) ($registrationCounts[$date->format('Y-m')] ?? 0),
        ];
    });

    $chartMax = max(1, $months->max('count'));

    /* ---------- System health ---------- */
    $dbConnected = $safe(fn () => (bool) \Illuminate\Support\Facades\DB::connection()->getPdo(), false);
    $dbName      = $safe(fn () => \Illuminate\Support\Facades\DB::connection()->getDatabaseName(), '—');
    $dbDriver    = config('database.default');

    $diskTotal = @disk_total_space(base_path()) ?: 0;
    $diskFree  = @disk_free_space(base_path()) ?: 0;
    $diskUsed  = max(0, $diskTotal - $diskFree);
    $diskPct   = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100) : 0;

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

    /* ---------- Module shortcuts ---------- */
    $modules = [
        [
            'title' => 'Company Management',
            'text'  => 'Register and manage footwear companies on the platform.',
            'icon'  => 'fa-building',
            'url'   => route('super-admin.companies.index'),
            'meta'  => $totalCompanies . ' ' . \Illuminate\Support\Str::plural('company', $totalCompanies),
        ],
        [
            'title' => 'Subscription Management',
            'text'  => 'Manage company plans and subscription status.',
            'icon'  => 'fa-credit-card',
            'url'   => null,
        ],
        [
            'title' => 'Database Management',
            'text'  => 'Manage company database connections and status.',
            'icon'  => 'fa-database',
            'url'   => null,
        ],
        [
            'title' => 'System Settings',
            'text'  => 'Configure central platform settings.',
            'icon'  => 'fa-gear',
            'url'   => route('super-admin.settings.index'),
            'meta'  => 'Branding & preferences',
        ],
        [
            'title' => 'System Monitoring',
            'text'  => 'View platform-wide company and system information.',
            'icon'  => 'fa-chart-line',
            'url'   => null,
        ],
        [
            'title' => 'Backup Management',
            'text'  => 'Manage central platform backup information.',
            'icon'  => 'fa-cloud-arrow-up',
            'url'   => null,
        ],
    ];
@endphp

@push('styles')
<style>
    .sa { color:var(--navy-2); }

    /* ---------- Hero ---------- */
    .sa .sa-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:18px; padding:1.7rem 2rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .sa .sa-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:340px; height:340px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .sa .sa-hero::after {
        content:""; position:absolute; left:42%; bottom:-140px; width:220px; height:220px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .sa .sa-hero > * { position:relative; z-index:1; }
    .sa .sa-hero-main { display:flex; align-items:center; gap:18px; }
    .sa .sa-hero-ico {
        width:64px; height:64px; flex:none; display:grid; place-items:center; border-radius:22px;
        background:#fff; color:var(--blue); font-size:1.6rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .sa .sa-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .sa .sa-hero-title { margin:0 0 4px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.4vw,2rem); color:var(--navy); line-height:1.1; }
    .sa .sa-hero-sub { margin:0; font-size:13.5px; color:#34527A; max-width:520px; }
    .sa .sa-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    /* ---------- Buttons ---------- */
    .sa .sa-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .sa .sa-btn:hover { transform:translateY(-2px); }
    .sa .sa-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .sa .sa-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .sa .sa-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .sa .sa-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .sa .sa-btn.is-white:hover { background:var(--royal); color:#fff; }

    /* ---------- Card ---------- */
    .sa .sa-card {
        background:#fff; border-radius:26px; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .sa .sa-card-head {
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
        padding:18px 24px; border-bottom:1px solid var(--line);
    }
    .sa .sa-card-title { margin:0; display:flex; align-items:center; gap:10px; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); }
    .sa .sa-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .sa .sa-head-sub { display:block; margin-top:2px; font-family:var(--f-body); font-size:12.5px; font-weight:500; color:var(--muted); }
    .sa .sa-card-body { padding:22px 24px; }
    .sa .sa-section { margin-bottom:1.3rem; }
    .sa .sa-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }
    .sa .sa-link { font-size:12.5px; font-weight:700; color:var(--royal); }
    .sa .sa-link:hover { color:var(--blue); }

    /* ---------- KPI cards ---------- */
    .sa .sa-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:1.3rem; }
    .sa .sa-kpi .sa-card-body { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding:20px 22px; }
    .sa .sa-kpi-label { margin:0 0 6px; font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); }
    .sa .sa-kpi-value { margin:0 0 6px; font-family:var(--f-head); font-size:1.8rem; font-weight:700; letter-spacing:-.01em; color:var(--navy); line-height:1.1; }
    .sa .sa-kpi-value.is-ok { color:var(--ok); }
    .sa .sa-kpi-value.is-bad { color:var(--bad); }
    .sa .sa-kpi-value.is-sm { font-size:1.25rem; }
    .sa .sa-kpi-note { font-size:12.5px; color:var(--muted); }
    .sa .sa-trend { display:inline-flex; align-items:center; gap:5px; padding:2px 9px; border-radius:999px; font-size:11.5px; font-weight:700; }
    .sa .sa-trend.is-up { background:var(--ok-soft); color:var(--ok); }
    .sa .sa-trend.is-down { background:var(--bad-soft); color:var(--bad); }
    .sa .sa-trend.is-flat { background:var(--mist); color:var(--muted); }
    .sa .sa-kpi-ico { width:44px; height:44px; flex:none; display:grid; place-items:center; border-radius:15px; background:var(--sky-lt); color:var(--blue); font-size:1.05rem; }
    .sa .sa-kpi-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .sa .sa-kpi-ico.is-bad { background:var(--bad-soft); color:var(--bad); }
    .sa .sa-kpi-ico.is-warn { background:var(--warn-soft); color:var(--warn); }

    /* ---------- Layout rows ---------- */
    .sa .sa-row { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(0,1fr); gap:16px; margin-bottom:1.3rem; }

    /* ---------- Bar chart ---------- */
    .sa .sa-chart { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:14px; align-items:end; height:210px; padding-top:8px; }
    .sa .sa-bar-col { height:100%; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; gap:8px; }
    .sa .sa-bar-value { font-size:12px; font-weight:700; color:var(--navy); }
    .sa .sa-bar-track { width:100%; max-width:56px; flex:1; display:flex; align-items:flex-end; border-radius:14px; background:var(--mist); overflow:hidden; }
    .sa .sa-bar { width:100%; min-height:6px; border-radius:14px; background:linear-gradient(180deg,var(--sky),var(--blue)); transition:height .5s ease; }
    .sa .sa-bar.is-current { background:linear-gradient(180deg,var(--blue),var(--royal)); }
    .sa .sa-bar-label { font-size:11.5px; font-weight:700; letter-spacing:.04em; color:var(--muted); text-transform:uppercase; }

    /* ---------- Health list ---------- */
    .sa .sa-health { list-style:none; margin:0; padding:0; }
    .sa .sa-health li { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px dashed var(--line); font-size:13.5px; }
    .sa .sa-health li:last-child { border-bottom:0; padding-bottom:0; }
    .sa .sa-health li:first-child { padding-top:0; }
    .sa .sa-health span.k { display:flex; align-items:center; gap:10px; color:var(--muted); font-weight:500; }
    .sa .sa-health span.k i { width:18px; text-align:center; color:var(--blue); }
    .sa .sa-health strong { font-weight:700; color:var(--navy); text-align:right; overflow-wrap:anywhere; }

    .sa .sa-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .sa .sa-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .sa .sa-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .sa .sa-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .sa .sa-badge.is-warn { background:var(--warn-soft); color:var(--warn); }
    .sa .sa-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .sa .sa-badge.is-muted { background:var(--mist); color:var(--muted); }

    .sa .sa-meter { margin-top:6px; height:8px; border-radius:999px; background:var(--mist); overflow:hidden; }
    .sa .sa-meter span { display:block; height:100%; border-radius:999px; background:linear-gradient(90deg,var(--sky),var(--blue)); }
    .sa .sa-meter span.is-high { background:linear-gradient(90deg,#E0A94F,var(--bad)); }
    .sa .sa-meter-note { margin-top:6px; font-size:12px; color:var(--muted); }

    .sa .sa-alert { display:flex; gap:10px; align-items:flex-start; margin-top:16px; padding:12px 14px; border-radius:16px; background:var(--bad-soft); color:var(--bad); font-size:12.5px; font-weight:600; line-height:1.5; }

    /* ---------- Table ---------- */
    .sa .sa-table-wrap { overflow-x:auto; }
    .sa table.sa-table { width:100%; border-collapse:collapse; }
    .sa .sa-table thead th {
        padding:14px 22px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap; text-align:left;
    }
    .sa .sa-table td { padding:14px 22px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; color:var(--navy-2); }
    .sa .sa-table tbody tr:last-child td { border-bottom:0; }
    .sa .sa-table tbody tr:hover td { background:var(--mist); color:var(--navy-2); }
    .sa .sa-company { display:flex; align-items:center; gap:12px; min-width:200px; }
    .sa .sa-company-logo {
        position:relative; width:40px; height:40px; flex:none; border-radius:13px; overflow:hidden;
        display:grid; place-items:center; background:var(--sky-lt); color:var(--blue);
        font-family:var(--f-head); font-weight:700; font-size:15px;
    }
    .sa .sa-company-logo img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; background:#fff; }
    .sa .sa-company strong { display:block; color:var(--navy); font-weight:700; line-height:1.25; }
    .sa .sa-company small { color:var(--muted); font-size:12px; }

    .sa .sa-empty { padding:44px 20px; text-align:center; color:var(--muted); }
    .sa .sa-empty i { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .sa .sa-empty h6 { margin:0 0 4px; font-family:var(--f-head); font-size:1.05rem; font-weight:700; color:var(--navy); }

    /* ---------- Modules ---------- */
    .sa .sa-modules { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; }
    .sa .sa-module {
        position:relative; display:flex; flex-direction:column; gap:6px; min-height:158px; padding:22px;
        border-radius:24px; background:#fff; color:var(--navy-2);
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
        transition:transform .2s ease, box-shadow .2s ease;
    }
    .sa a.sa-module:hover { transform:translateY(-4px); box-shadow:0 22px 34px -22px rgba(18,41,74,.6); }
    .sa a.sa-module:focus-visible { outline:2px solid var(--blue); outline-offset:3px; }
    .sa .sa-module-ico { width:46px; height:46px; display:grid; place-items:center; margin-bottom:8px; border-radius:15px; background:var(--sky-lt); color:var(--blue); font-size:1.1rem; transition:background .2s ease, color .2s ease; }
    .sa a.sa-module:hover .sa-module-ico { background:var(--royal); color:#fff; }
    .sa .sa-module h3 { margin:0; font-family:var(--f-head); font-size:1.02rem; font-weight:700; color:var(--navy); }
    .sa .sa-module p { margin:0; font-size:12.5px; line-height:1.55; color:var(--muted); }
    .sa .sa-module-foot { margin-top:auto; padding-top:8px; display:flex; align-items:center; justify-content:space-between; font-size:12px; font-weight:700; color:var(--royal); }
    .sa .sa-module.is-soon { opacity:.78; }
    .sa .sa-module .sa-soon { position:absolute; top:18px; right:18px; padding:3px 10px; border-radius:999px; background:var(--mist); color:var(--muted); font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }

    .sa .sa-heading { margin:1.6rem 0 1rem; font-family:var(--f-head); font-size:1.2rem; font-weight:700; color:var(--navy); }

    /* ---------- Responsive ---------- */
    @media (max-width:1199.98px) {
        .sa .sa-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .sa .sa-row { grid-template-columns:1fr; }
        .sa .sa-modules { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media (max-width:575.98px) {
        .sa .sa-hero { padding:1.2rem; }
        .sa .sa-kpis, .sa .sa-modules { grid-template-columns:1fr; }
        .sa .sa-chart { gap:8px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .sa .sa-btn, .sa .sa-module, .sa .sa-bar { transition:none; }
        .sa .sa-btn:hover, .sa a.sa-module:hover { transform:none; }
    }
</style>
@endpush

@section('content')

<div class="sa">

    {{-- ===================== HERO ===================== --}}
    <section class="sa-hero">
        <div class="sa-hero-main">
            <div class="sa-hero-ico"><i class="fas fa-shield-halved"></i></div>
            <div>
                <p class="sa-crumb">{{ now()->format('l, d F Y') }}</p>
                <h2 class="sa-hero-title">{{ $greeting }}, {{ $firstName }}!</h2>
                <p class="sa-hero-sub">
                    Manage companies, subscriptions and platform infrastructure from one central place.
                </p>
            </div>
        </div>

        <div class="sa-hero-actions">
            <a href="{{ route('super-admin.companies.index') }}" class="sa-btn is-primary">
                <i class="fas fa-building"></i> Manage Companies
            </a>

            <a href="{{ route('super-admin.settings.index') }}" class="sa-btn is-white">
                <i class="fas fa-gear"></i> System Settings
            </a>
        </div>
    </section>

    {{-- ===================== KPI CARDS ===================== --}}
    <section class="sa-kpis">

        <div class="sa-card sa-kpi">
            <div class="sa-card-body">
                <div>
                    <p class="sa-kpi-label">Total Companies</p>
                    <h3 class="sa-kpi-value">{{ number_format($totalCompanies) }}</h3>
                    <span class="sa-kpi-note">Registered on the platform</span>
                </div>
                <span class="sa-kpi-ico"><i class="fas fa-building"></i></span>
            </div>
        </div>

        <div class="sa-card sa-kpi">
            <div class="sa-card-body">
                <div>
                    <p class="sa-kpi-label">Active Companies</p>
                    <h3 class="sa-kpi-value is-ok">
                        {{ $activeCompanies !== null ? number_format($activeCompanies) : '—' }}
                    </h3>
                    <span class="sa-kpi-note">
                        @if($inactiveCompanies !== null)
                            {{ number_format($inactiveCompanies) }} inactive
                        @else
                            Status tracking not enabled
                        @endif
                    </span>
                </div>
                <span class="sa-kpi-ico is-ok"><i class="fas fa-circle-check"></i></span>
            </div>
        </div>

        <div class="sa-card sa-kpi">
            <div class="sa-card-body">
                <div>
                    <p class="sa-kpi-label">New This Month</p>
                    <h3 class="sa-kpi-value">{{ number_format($newThisMonth) }}</h3>

                    @if($monthChange > 0)
                        <span class="sa-trend is-up"><i class="fas fa-arrow-trend-up"></i> +{{ $monthChange }} vs last month</span>
                    @elseif($monthChange < 0)
                        <span class="sa-trend is-down"><i class="fas fa-arrow-trend-down"></i> {{ $monthChange }} vs last month</span>
                    @else
                        <span class="sa-trend is-flat"><i class="fas fa-minus"></i> Same as last month</span>
                    @endif
                </div>
                <span class="sa-kpi-ico"><i class="fas fa-user-plus"></i></span>
            </div>
        </div>

        <div class="sa-card sa-kpi">
            <div class="sa-card-body">
                <div>
                    <p class="sa-kpi-label">Database</p>
                    <h3 class="sa-kpi-value is-sm {{ $dbConnected ? 'is-ok' : 'is-bad' }}">
                        {{ $dbConnected ? 'Connected' : 'Offline' }}
                    </h3>
                    <span class="sa-kpi-note">{{ strtoupper($dbDriver) }} · {{ $dbName }}</span>
                </div>
                <span class="sa-kpi-ico {{ $dbConnected ? 'is-ok' : 'is-bad' }}"><i class="fas fa-database"></i></span>
            </div>
        </div>

    </section>

    {{-- ===================== CHART + HEALTH ===================== --}}
    <section class="sa-row">

        <div class="sa-card">
            <div class="sa-card-head">
                <h3 class="sa-card-title">
                    <span class="sa-title-ico"><i class="fas fa-chart-column"></i></span>
                    <span>
                        Company Registrations
                        <span class="sa-head-sub">New companies added in the last 6 months</span>
                    </span>
                </h3>
                <span class="sa-pill">{{ $months->sum('count') }} in 6 months</span>
            </div>

            <div class="sa-card-body">
                <div class="sa-chart" role="img" aria-label="Company registrations per month">
                    @foreach($months as $month)
                        <div class="sa-bar-col" title="{{ $month['full'] }}: {{ $month['count'] }}">
                            <span class="sa-bar-value">{{ $month['count'] }}</span>

                            <div class="sa-bar-track">
                                <div class="sa-bar {{ $loop->last ? 'is-current' : '' }}"
                                     style="height:{{ max(3, round(($month['count'] / $chartMax) * 100)) }}%;"></div>
                            </div>

                            <span class="sa-bar-label">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="sa-card">
            <div class="sa-card-head">
                <h3 class="sa-card-title">
                    <span class="sa-title-ico"><i class="fas fa-heart-pulse"></i></span>
                    System Health
                </h3>

                <span class="sa-badge has-dot {{ $dbConnected ? 'is-active' : 'is-inactive' }}">
                    {{ $dbConnected ? 'Operational' : 'Attention' }}
                </span>
            </div>

            <div class="sa-card-body">
                <ul class="sa-health">
                    <li>
                        <span class="k"><i class="fas fa-database"></i> Database</span>
                        <span class="sa-badge has-dot {{ $dbConnected ? 'is-active' : 'is-inactive' }}">
                            {{ $dbConnected ? 'Connected' : 'Offline' }}
                        </span>
                    </li>

                    <li>
                        <span class="k"><i class="fas fa-server"></i> Environment</span>
                        <span class="sa-badge {{ $environment === 'production' ? 'is-info' : 'is-warn' }}">
                            {{ ucfirst($environment) }}
                        </span>
                    </li>

                    <li>
                        <span class="k"><i class="fa-brands fa-php"></i> PHP</span>
                        <strong>{{ PHP_VERSION }}</strong>
                    </li>

                    <li>
                        <span class="k"><i class="fa-brands fa-laravel"></i> Laravel</span>
                        <strong>{{ app()->version() }}</strong>
                    </li>

                    <li>
                        <span class="k"><i class="fas fa-clock"></i> Server Time</span>
                        <strong>{{ now()->format('h:i A') }} · {{ config('app.timezone') }}</strong>
                    </li>
                </ul>

                @if($diskTotal > 0)
                    <div style="margin-top:18px;">
                        <div class="sa-health" style="display:flex;justify-content:space-between;font-size:13.5px;">
                            <span style="color:var(--muted);font-weight:500;">
                                <i class="fas fa-hard-drive" style="color:var(--blue);width:18px;"></i> Storage
                            </span>
                            <strong style="color:var(--navy);">{{ $diskPct }}% used</strong>
                        </div>

                        <div class="sa-meter">
                            <span class="{{ $diskPct >= 85 ? 'is-high' : '' }}" style="width:{{ $diskPct }}%;"></span>
                        </div>

                        <div class="sa-meter-note">
                            {{ $formatBytes($diskUsed) }} of {{ $formatBytes($diskTotal) }} ·
                            {{ $formatBytes($diskFree) }} free
                        </div>
                    </div>
                @endif

                @if($debugRisk)
                    <div class="sa-alert">
                        <i class="fas fa-triangle-exclamation" style="margin-top:2px;"></i>
                        <span>APP_DEBUG is turned on in production. Turn it off to avoid exposing sensitive errors.</span>
                    </div>
                @endif
            </div>
        </div>

    </section>

    {{-- ===================== RECENT COMPANIES ===================== --}}
    <section class="sa-card sa-section">
        <div class="sa-card-head">
            <h3 class="sa-card-title">
                <span class="sa-title-ico"><i class="fas fa-building"></i></span>
                <span>
                    Recently Added Companies
                    <span class="sa-head-sub">The latest companies registered on the platform</span>
                </span>
            </h3>

            <a href="{{ route('super-admin.companies.index') }}" class="sa-link">
                View all <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        @if($recentCompanies->count())
            <div class="sa-table-wrap">
                <table class="sa-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Registered</th>
                            @if($hasActiveColumn)
                                <th>Status</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentCompanies as $company)
                            <tr>
                                <td>
                                    <div class="sa-company">
                                        <span class="sa-company-logo">
                                            {{ mb_strtoupper(mb_substr($company->name ?? '?', 0, 1)) }}
                                            @if(!empty($company->logo))
                                                <img src="{{ asset('storage/' . $company->logo) }}" alt="" loading="lazy"
                                                     onerror="this.remove()">
                                            @endif
                                        </span>

                                        <div>
                                            <strong>{{ $company->name ?? '—' }}</strong>
                                            @if(!empty($company->gst_number))
                                                <small>GST: {{ $company->gst_number }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $company->phone ?? '—' }}
                                    @if(!empty($company->email))
                                        <div style="font-size:12px;color:var(--muted);">{{ $company->email }}</div>
                                    @endif
                                </td>

                                <td>{{ collect([$company->city ?? null, $company->state ?? null])->filter()->implode(', ') ?: '—' }}</td>

                                <td style="white-space:nowrap;">
                                    {{ $company->created_at?->format('d M Y') ?? '—' }}
                                    @if($company->created_at)
                                        <div style="font-size:12px;color:var(--muted);">{{ $company->created_at->diffForHumans() }}</div>
                                    @endif
                                </td>

                                @if($hasActiveColumn)
                                    <td>
                                        @if($company->is_active)
                                            <span class="sa-badge has-dot is-active">Active</span>
                                        @else
                                            <span class="sa-badge has-dot is-inactive">Inactive</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="sa-empty">
                <i class="fas fa-building"></i>
                <h6>No companies yet</h6>
                <p style="margin:0 0 14px;">Companies you register will appear here.</p>

                <a href="{{ route('super-admin.companies.index') }}" class="sa-btn is-primary">
                    <i class="fas fa-plus"></i> Go to Company Management
                </a>
            </div>
        @endif
    </section>

    {{-- ===================== PLATFORM MODULES ===================== --}}
    <h2 class="sa-heading">Platform Management</h2>

    <section class="sa-modules">
        @foreach($modules as $module)
            @if($module['url'])
                <a href="{{ $module['url'] }}" class="sa-module">
                    <span class="sa-module-ico"><i class="fas {{ $module['icon'] }}"></i></span>
                    <h3>{{ $module['title'] }}</h3>
                    <p>{{ $module['text'] }}</p>

                    <div class="sa-module-foot">
                        <span>{{ $module['meta'] ?? 'Open module' }}</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            @else
                <div class="sa-module is-soon">
                    <span class="sa-soon">Coming soon</span>
                    <span class="sa-module-ico"><i class="fas {{ $module['icon'] }}"></i></span>
                    <h3>{{ $module['title'] }}</h3>
                    <p>{{ $module['text'] }}</p>
                </div>
            @endif
        @endforeach
    </section>

</div>

@endsection