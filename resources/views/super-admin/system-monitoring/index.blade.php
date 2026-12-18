
@extends('super-admin.layouts.app')

@section('title', 'System Monitoring')
@section('page-heading', 'System Monitoring')
@section('page-description', 'Centralized platform health and company-wise operational monitoring.')

@section('content')

@php
    $environment = strtoupper($application['environment']);
    $diskUsage = $server['disk_usage'];
    $diskFree = $server['disk_free'];
    $diskTotal = $server['disk_total'];

    $selected = $selectedCompany;
    $data = $companyData;

    $formatCount = fn ($value) => $value === null ? 'N/A' : number_format($value);

    $formatDate = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d M Y')
        : '—';

    $formatDateTime = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A')
        : '—';

    $database = $data['database'] ?? [];
@endphp

<style>
    .monitor-page {
        font-family: 'DM Sans', sans-serif;
        color: #24364b;
    }

    .monitor-page * { box-sizing: border-box; }

    .monitor-hero {
        background: linear-gradient(115deg, #12294A, #17375C 65%, #24507F);
        border-radius: 14px;
        padding: 27px 30px;
        color: #fff;
        margin-bottom: 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .monitor-hero-label {
        color: #B9D0EA;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .monitor-hero h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .monitor-hero p {
        color: #DCE8F4;
        font-size: 12px;
        margin: 0;
        max-width: 570px;
    }

    .monitor-hero-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .monitor-refresh, .monitor-select-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff !important;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
    }

    .monitor-refresh:hover, .monitor-select-btn:hover {
        background: rgba(255,255,255,.18);
    }

    .monitor-section { margin-bottom: 24px; }

    .monitor-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 13px;
    }

    .monitor-section-heading h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #12294A;
        margin: 0;
    }

    .monitor-section-heading p {
        font-size: 11px;
        color: #8795A8;
        margin: 3px 0 0;
    }

    .monitor-section-number {
        color: #8DAED2;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .monitor-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .monitor-metrics.company-metrics {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .monitor-metric {
        background: #fff;
        border: 1px solid #E3EAF2;
        border-radius: 11px;
        padding: 18px;
        transition: .2s ease;
    }

    .monitor-metric:hover {
        border-color: #B9D0EA;
        box-shadow: 0 5px 18px rgba(18,41,74,.06);
    }

    .monitor-metric-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
    }

    .monitor-metric-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        background: #EEF4FB;
        color: #24507F;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .monitor-metric-label {
        font-size: 11px;
        color: #7B899C;
        font-weight: 700;
    }

    .monitor-metric-value {
        font-family: 'Outfit', sans-serif;
        font-size: 26px;
        line-height: 1.2;
        font-weight: 700;
        color: #12294A;
    }

    .monitor-metric-description {
        font-size: 10px;
        color: #9AA7B7;
        margin-top: 5px;
    }

    .monitor-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .monitor-panel {
        background: #fff;
        border: 1px solid #E3EAF2;
        border-radius: 11px;
        overflow: hidden;
    }

    .monitor-panel-header {
        padding: 16px 19px;
        border-bottom: 1px solid #EAF0F6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .monitor-panel-header h5 {
        font-family: 'Outfit', sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #12294A;
        margin: 0;
    }

    .monitor-panel-header p {
        color: #94A1B2;
        font-size: 10px;
        margin: 4px 0 0;
    }

    .monitor-panel-body { padding: 17px 19px; }

    .monitor-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .monitor-status::before {
        content: '';
        height: 6px;
        width: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .monitor-status.success { background: #EAF6EF; color: #238052; }
    .monitor-status.warning { background: #FFF5E5; color: #A56A12; }
    .monitor-status.danger { background: #FDECEC; color: #B42318; }
    .monitor-status.neutral { background: #EEF2F7; color: #617187; }

    .monitor-detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #F0F3F7;
    }

    .monitor-detail-row:first-child { padding-top: 0; }
    .monitor-detail-row:last-child { padding-bottom: 0; border-bottom: 0; }

    .monitor-detail-label {
        color: #78879A;
        font-size: 11px;
        font-weight: 600;
    }

    .monitor-detail-value {
        color: #263B55;
        font-size: 11px;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .monitor-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 13px 16px;
        border-bottom: 1px solid #EAF0F6;
    }

    .monitor-search { width: 250px; max-width: 100%; position: relative; }

    .monitor-search input {
        width: 100%;
        height: 37px;
        border: 1px solid #E0E8F1;
        border-radius: 7px;
        padding: 0 12px 0 34px;
        font-size: 11px;
        outline: none;
    }

    .monitor-search i {
        position: absolute;
        left: 12px;
        top: 12px;
        font-size: 11px;
        color: #94A3B8;
    }

    .monitor-filter {
        height: 37px;
        border: 1px solid #E0E8F1;
        border-radius: 7px;
        padding: 0 10px;
        color: #52657D;
        font-size: 11px;
        background: #fff;
        min-width: 170px;
    }

    .monitor-company-select {
        width: 100%;
        height: 43px;
        border: 1px solid #DCE5EF;
        border-radius: 8px;
        padding: 0 12px;
        color: #263B55;
        background: #fff;
        font-size: 12px;
        outline: none;
    }

    .monitor-company-select:focus,
    .monitor-filter:focus,
    .monitor-search input:focus {
        border-color: #8DB2DA;
        box-shadow: 0 0 0 3px rgba(63,115,173,.10);
    }

    .monitor-company-identity {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .monitor-company-title {
        color: #12294A;
        font-family: 'Outfit', sans-serif;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .monitor-company-meta {
        color: #8290A3;
        font-size: 11px;
    }

    .monitor-company-name {
        color: #17375C;
        font-weight: 800;
        font-size: 12px;
    }

    .monitor-company-code {
        font-size: 10px;
        color: #9AA7B7;
        margin-top: 3px;
    }

    .monitor-table {
        width: 100%;
        border-collapse: collapse;
    }

    .monitor-table thead th {
        background: #F7F9FC;
        color: #718096;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 800;
        padding: 13px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #E8EEF5;
    }

    .monitor-table tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid #EDF1F6;
        color: #52657D;
        font-size: 11px;
        vertical-align: middle;
    }

    .monitor-table tbody tr:last-child td { border-bottom: 0; }

    .monitor-select-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EEF4FB;
        color: #24507F !important;
        border: 1px solid #DCE8F4;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .monitor-select-link:hover { background: #DCE8F4; }

    .monitor-tabs {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        padding: 9px;
        background: #fff;
        border: 1px solid #E3EAF2;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .monitor-tab {
        border: 0;
        background: transparent;
        color: #6F8095;
        padding: 10px 13px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none !important;
    }

    .monitor-tab:hover { background: #F3F6FA; color: #17375C; }

    .monitor-tab.active {
        background: #EAF1F9;
        color: #17375C;
    }

    .monitor-tab-content { display: none; }
    .monitor-tab-content.active { display: block; }

    .monitor-empty {
        text-align: center;
        padding: 25px !important;
        color: #96A3B3 !important;
    }

    .monitor-footer-note {
        padding: 13px 16px;
        background: #F7F9FC;
        border-top: 1px solid #EAF0F6;
        color: #8795A8;
        font-size: 10px;
    }

    .monitor-alert {
        border: 1px solid #F1D9AA;
        background: #FFF9ED;
        color: #916319;
        border-radius: 9px;
        padding: 13px 15px;
        font-size: 11px;
        margin-bottom: 16px;
    }

    .monitor-alert.danger {
        border-color: #F0C9C9;
        background: #FFF4F4;
        color: #A33D3D;
    }

    .monitor-subtle-link {
        color: #24507F;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .monitor-subtle-link:hover { text-decoration: underline; }

    .monitor-storage { margin-top: 16px; }

    .monitor-storage-head {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 11px;
        font-weight: 700;
        color: #52657D;
        margin-bottom: 9px;
    }

    .monitor-progress {
        height: 8px;
        width: 100%;
        background: #EAF0F6;
        border-radius: 20px;
        overflow: hidden;
    }

    .monitor-progress-fill {
        height: 100%;
        background: #3F73AD;
        border-radius: 20px;
    }

    /* DATABASE HEALTH */

    .monitor-database-panel {
        margin-top: 17px;
    }

    .monitor-database-name {
        font-family: 'Outfit', sans-serif;
        color: #12294A;
        font-size: 17px;
        font-weight: 700;
        word-break: break-word;
    }

    .monitor-database-size {
        font-family: 'Outfit', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #12294A;
    }

    .monitor-database-size small {
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: #8795A8;
    }

    .monitor-database-note {
        font-size: 10px;
        color: #8795A8;
        margin-top: 7px;
    }

    @media(max-width: 1050px) {
        .monitor-metrics.company-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 900px) {
        .monitor-grid { grid-template-columns: 1fr; }
        .monitor-metrics { grid-template-columns: 1fr 1fr; }
    }

    @media(max-width: 560px) {
        .monitor-metrics,
        .monitor-metrics.company-metrics {
            grid-template-columns: 1fr;
        }

        .monitor-hero { padding: 21px; }
        .monitor-hero h2 { font-size: 21px; }
        .monitor-tab { padding: 9px; }
        .monitor-table { min-width: 650px; }
    }
</style>

<div class="monitor-page">

    {{-- HEADER --}}

    <div class="monitor-hero">
        <div>
            <div class="monitor-hero-label">
                <i class="fas fa-satellite-dish mr-1"></i>
                Platform Operations
            </div>

            <h2>System Health Command Center</h2>

            <p>
                Monitor platform infrastructure and inspect the operational
                health of each registered company independently.
            </p>
        </div>

        <div class="monitor-hero-right">
            <a href="{{ route('super-admin.system-monitoring.index', $selected ? ['company' => $selected->id] : []) }}"
               class="monitor-refresh">
                <i class="fas fa-sync-alt"></i>
                Refresh Data
            </a>
        </div>
    </div>

    {{-- PLATFORM OVERVIEW --}}

    <section class="monitor-section">
        <div class="monitor-section-heading">
            <div>
                <h4>Platform Overview</h4>
                <p>Central company registration and account status</p>
            </div>
            <span class="monitor-section-number">01 / PLATFORM</span>
        </div>

        <div class="monitor-metrics">

            <div class="monitor-metric">
                <div class="monitor-metric-top">
                    <span class="monitor-metric-label">Total Companies</span>
                    <span class="monitor-metric-icon">
                        <i class="fas fa-building"></i>
                    </span>
                </div>
                <div class="monitor-metric-value">{{ number_format($totalCompanies) }}</div>
                <div class="monitor-metric-description">Registered platform accounts</div>
            </div>

            <div class="monitor-metric">
                <div class="monitor-metric-top">
                    <span class="monitor-metric-label">Active Companies</span>
                    <span class="monitor-metric-icon">
                        <i class="fas fa-check-circle"></i>
                    </span>
                </div>
                <div class="monitor-metric-value">{{ number_format($activeCompanies) }}</div>
                <div class="monitor-metric-description">Companies marked active</div>
            </div>

            <div class="monitor-metric">
                <div class="monitor-metric-top">
                    <span class="monitor-metric-label">Inactive / Other</span>
                    <span class="monitor-metric-icon">
                        <i class="fas fa-ban"></i>
                    </span>
                </div>
                <div class="monitor-metric-value">{{ number_format($inactiveCompanies) }}</div>
                <div class="monitor-metric-description">Companies not marked active</div>
            </div>

        </div>
    </section>

    {{-- ALERTS AND REMINDERS --}}

    <section class="monitor-section">
        <div class="monitor-section-heading">
            <div>
                <h4>Alerts & Reminders</h4>
                <p>Automatically detected platform and company issues</p>
            </div>
            <span class="monitor-section-number">02 / ALERT CENTER</span>
        </div>

        <div class="monitor-panel">

            <div class="monitor-panel-body">
                <div class="monitor-metrics company-metrics">

                    <div class="monitor-metric">
                        <div class="monitor-metric-top">
                            <span class="monitor-metric-label">Critical Alerts</span>
                            <span class="monitor-metric-icon" style="background:#FDECEC;color:#B42318;">
                                <i class="fas fa-exclamation-circle"></i>
                            </span>
                        </div>
                        <div class="monitor-metric-value" style="color:#B42318;">
                            {{ $alertCounts['critical'] }}
                        </div>
                        <div class="monitor-metric-description">Require immediate attention</div>
                    </div>

                    <div class="monitor-metric">
                        <div class="monitor-metric-top">
                            <span class="monitor-metric-label">Warnings</span>
                            <span class="monitor-metric-icon" style="background:#FFF5E5;color:#A56A12;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </span>
                        </div>
                        <div class="monitor-metric-value" style="color:#A56A12;">
                            {{ $alertCounts['warning'] }}
                        </div>
                        <div class="monitor-metric-description">Need review</div>
                    </div>

                    <div class="monitor-metric">
                        <div class="monitor-metric-top">
                            <span class="monitor-metric-label">Reminders</span>
                            <span class="monitor-metric-icon" style="background:#EAF2FC;color:#24507F;">
                                <i class="fas fa-bell"></i>
                            </span>
                        </div>
                        <div class="monitor-metric-value" style="color:#24507F;">
                            {{ $alertCounts['reminder'] }}
                        </div>
                        <div class="monitor-metric-description">Require follow-up</div>
                    </div>

                    <div class="monitor-metric">
                        <div class="monitor-metric-top">
                            <span class="monitor-metric-label">Total Alerts</span>
                            <span class="monitor-metric-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </span>
                        </div>
                        <div class="monitor-metric-value">
                            {{ $alertCounts['total'] }}
                        </div>
                        <div class="monitor-metric-description">Detected conditions</div>
                    </div>

                </div>
            </div>

            <div class="monitor-panel-header">
                <div>
                    <h5>Alert Details</h5>
                    <p>
                        @if($selectedCompany)
                            Monitoring: {{ $selectedCompany->company_name }}
                        @else
                            Platform-level alerts
                        @endif
                    </p>
                </div>

                <span class="monitor-status {{ $alertCounts['critical'] > 0 ? 'danger' : ($alertCounts['warning'] > 0 ? 'warning' : 'success') }}">
                    {{ $alertCounts['total'] > 0 ? $alertCounts['total'] . ' Active Alerts' : 'All Clear' }}
                </span>
            </div>

            <div class="monitor-panel-body">

                @forelse($alerts as $alert)

                    @php
                        $alertStyle = match($alert['severity']) {
                            'critical' => [
                                'background' => '#FFF1F1',
                                'border' => '#E8B5B5',
                                'color' => '#B42318',
                                'icon' => 'fa-times-circle',
                                'label' => 'Critical'
                            ],
                            'warning' => [
                                'background' => '#FFF8E9',
                                'border' => '#EBD39D',
                                'color' => '#A56A12',
                                'icon' => 'fa-exclamation-triangle',
                                'label' => 'Warning'
                            ],
                            default => [
                                'background' => '#EFF5FD',
                                'border' => '#C5D8EE',
                                'color' => '#24507F',
                                'icon' => 'fa-bell',
                                'label' => 'Reminder'
                            ],
                        };
                    @endphp

                    <div style="
                        display:flex;
                        gap:14px;
                        padding:15px;
                        margin-bottom:12px;
                        border:1px solid {{ $alertStyle['border'] }};
                        background:{{ $alertStyle['background'] }};
                        border-radius:9px;
                        align-items:flex-start;
                    ">
                        <div style="
                            width:35px;
                            height:35px;
                            min-width:35px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            border-radius:8px;
                            color:{{ $alertStyle['color'] }};
                            background:#fff;
                        ">
                            <i class="fas {{ $alertStyle['icon'] }}"></i>
                        </div>

                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                                <strong style="font-size:12px;color:{{ $alertStyle['color'] }};">
                                    {{ $alert['title'] }}
                                </strong>

                                <span style="
                                    font-size:9px;
                                    font-weight:800;
                                    text-transform:uppercase;
                                    color:{{ $alertStyle['color'] }};
                                ">
                                    {{ $alertStyle['label'] }}
                                </span>
                            </div>

                            <p style="font-size:11px;color:#52657D;margin:6px 0;">
                                {{ $alert['message'] }}
                            </p>

                            <div style="font-size:10px;color:#52657D;">
                                <strong>Recommended action:</strong>
                                {{ $alert['action'] }}
                            </div>
                        </div>
                    </div>

                @empty

                    <div style="
                        text-align:center;
                        padding:28px 15px;
                        background:#F1F8F3;
                        border:1px solid #D4EBDD;
                        border-radius:9px;
                    ">
                        <i class="fas fa-check-circle"
                           style="font-size:25px;color:#238052;margin-bottom:9px;"></i>

                        <div style="font-size:13px;font-weight:800;color:#238052;">
                            No Active Alerts
                        </div>

                        <div style="font-size:11px;color:#718096;margin-top:5px;">
                            No monitored issues were detected for the current selection.
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="monitor-footer-note">
                Alerts are generated automatically when System Monitoring data is refreshed.
            </div>

        </div>
    </section>

    {{-- COMPANY SELECTOR --}}

    <section class="monitor-section">
        <div class="monitor-section-heading">
            <div>
                <h4>Company Selection</h4>
                <p>Select a registered company to load its separate operational data</p>
            </div>
            <span class="monitor-section-number">03 / COMPANY CONTEXT</span>
        </div>

        <div class="monitor-panel">
            <div class="monitor-panel-body">

                <form method="GET" action="{{ route('super-admin.system-monitoring.index') }}">
                    <div class="monitor-grid">

                        <div>
                            <label class="monitor-detail-label" for="monitorCompany">
                                Select Company
                            </label>

                            <select class="monitor-company-select"
                                    id="monitorCompany"
                                    name="company"
                                    required>
                                <option value="">Choose a registered company</option>

                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ $selected && $selected->id == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }} ({{ $company->company_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display:flex;align-items:end;gap:10px;flex-wrap:wrap;">

                            <button type="submit"
                                    class="monitor-select-btn"
                                    style="background:#17375C;color:#fff;border-color:#17375C;">
                                <i class="fas fa-chart-line"></i>
                                Load Monitoring
                            </button>

                            <a href="{{ route('super-admin.system-monitoring.index') }}"
                               class="monitor-refresh"
                               style="background:#EEF4FB;color:#24507F !important;border-color:#DCE8F4;">
                                Clear Selection
                            </a>

                        </div>
                    </div>
                </form>

            </div>

            @if($selected)
                <div class="monitor-footer-note">
                    Current monitoring context:
                    <strong>{{ $selected->company_name }}</strong>
                    &nbsp;·&nbsp; {{ $selected->company_code }}
                    &nbsp;·&nbsp; Registered {{ $formatDate($selected->created_at) }}
                </div>
            @else
                <div class="monitor-footer-note">
                    No company selected. The page currently displays platform-wide information only.
                </div>
            @endif

        </div>
    </section>

    @if($selected && $data)

        {{-- COMPANY IDENTITY --}}

        <section class="monitor-section">
            <div class="monitor-panel">
                <div class="monitor-panel-body">

                    <div class="monitor-company-identity">

                        <div>
                            <div class="monitor-hero-label" style="color:#8BA3BF;margin-bottom:5px;">
                                Selected Company
                            </div>

                            <h3 class="monitor-company-title">
                                {{ $selected->company_name }}
                            </h3>

                            <div class="monitor-company-meta">
                                Company Code:
                                <strong>{{ $selected->company_code }}</strong>
                                &nbsp;·&nbsp;
                                Registered: {{ $formatDate($selected->created_at) }}
                            </div>
                        </div>

                        <div>
                            <span class="monitor-status {{ $data['connected'] ? 'success' : 'danger' }}">
                                {{ $data['connected'] ? 'Operational Database Connected' : 'Connection Unavailable' }}
                            </span>

                            <div class="monitor-company-meta" style="margin-top:7px;text-align:right;">
                                Account: {{ ucfirst($selected->status) }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>

        @if(!$data['connected'])

            <div class="monitor-alert danger">
                <strong>
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Company data unavailable.
                </strong>

                {{ $companyError }}

                No operational figures are being presented as zero.
            </div>

            {{-- DATABASE CONNECTION FAILURE --}}

            <div class="monitor-panel monitor-database-panel">
                <div class="monitor-panel-header">
                    <div>
                        <h5>Database Health</h5>
                        <p>Selected company's operational database</p>
                    </div>

                    <span class="monitor-status danger">Unavailable</span>
                </div>

                <div class="monitor-panel-body">
                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Database Name</span>
                        <span class="monitor-detail-value">
                            {{ $selected->database_name ?: 'Not available' }}
                        </span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Connection Status</span>
                        <span class="monitor-detail-value">Connection failed</span>
                    </div>

                    <div class="monitor-database-note">
                        Database information could not be retrieved because the connection was unsuccessful.
                    </div>
                </div>
            </div>

        @else

            {{-- COMPANY TABS --}}

            <nav class="monitor-tabs" aria-label="Company monitoring sections">

                <button type="button" class="monitor-tab active" data-tab="health">
                    <i class="fas fa-heartbeat mr-1"></i>
                    Company Health
                </button>

                <button type="button" class="monitor-tab" data-tab="operations">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Operations
                </button>

                <button type="button" class="monitor-tab" data-tab="subscription">
                    <i class="fas fa-file-invoice-dollar mr-1"></i>
                    Subscription
                </button>

                <button type="button" class="monitor-tab" data-tab="activity">
                    <i class="fas fa-history mr-1"></i>
                    Activity
                </button>

            </nav>

            {{-- HEALTH TAB --}}

            <div class="monitor-tab-content active" id="tab-health">

                <section class="monitor-section">

                    <div class="monitor-section-heading">
                        <div>
                            <h4>Company Health</h4>
                            <p>User, branch and product account health</p>
                        </div>
                        <span class="monitor-section-number">04 / HEALTH</span>
                    </div>

                    <div class="monitor-metrics company-metrics">

                        <div class="monitor-metric">
                            <div class="monitor-metric-top">
                                <span class="monitor-metric-label">Total Users</span>
                                <span class="monitor-metric-icon">
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                            <div class="monitor-metric-value">
                                {{ $formatCount($data['total_users']) }}
                            </div>
                            <div class="monitor-metric-description">Registered company users</div>
                        </div>

                        <div class="monitor-metric">
                            <div class="monitor-metric-top">
                                <span class="monitor-metric-label">Active Users</span>
                                <span class="monitor-metric-icon">
                                    <i class="fas fa-user-check"></i>
                                </span>
                            </div>
                            <div class="monitor-metric-value">
                                {{ $formatCount($data['active_users']) }}
                            </div>
                            <div class="monitor-metric-description">Users marked active</div>
                        </div>

                        <div class="monitor-metric">
                            <div class="monitor-metric-top">
                                <span class="monitor-metric-label">Branches</span>
                                <span class="monitor-metric-icon">
                                    <i class="fas fa-store"></i>
                                </span>
                            </div>
                            <div class="monitor-metric-value">
                                {{ $formatCount($data['total_branches']) }}
                            </div>
                            <div class="monitor-metric-description">Registered company branches</div>
                        </div>

                        <div class="monitor-metric">
                            <div class="monitor-metric-top">
                                <span class="monitor-metric-label">Products</span>
                                <span class="monitor-metric-icon">
                                    <i class="fas fa-shoe-prints"></i>
                                </span>
                            </div>
                            <div class="monitor-metric-value">
                                {{ $formatCount($data['total_products']) }}
                            </div>
                            <div class="monitor-metric-description">Registered footwear products</div>
                        </div>

                    </div>

                </section>

                {{-- USER AND BRANCH HEALTH --}}

                <div class="monitor-grid">

                    <div class="monitor-panel">

                        <div class="monitor-panel-header">
                            <div>
                                <h5>User Account Health</h5>
                                <p>Account activation summary</p>
                            </div>
                            <i class="fas fa-user-shield text-muted"></i>
                        </div>

                        <div class="monitor-panel-body">

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Total Users</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['total_users']) }}
                                </span>
                            </div>

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Active Users</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['active_users']) }}
                                </span>
                            </div>

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Inactive Users</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['inactive_users']) }}
                                </span>
                            </div>

                        </div>

                    </div>

                    <div class="monitor-panel">

                        <div class="monitor-panel-header">
                            <div>
                                <h5>Branch and Product Health</h5>
                                <p>Operational setup summary</p>
                            </div>
                            <i class="fas fa-store-alt text-muted"></i>
                        </div>

                        <div class="monitor-panel-body">

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Total Branches</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['total_branches']) }}
                                </span>
                            </div>

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Active Branches</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['active_branches']) }}
                                </span>
                            </div>

                            <div class="monitor-detail-row">
                                <span class="monitor-detail-label">Active Products</span>
                                <span class="monitor-detail-value">
                                    {{ $formatCount($data['active_products']) }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- DATABASE HEALTH PANEL --}}

                <section class="monitor-section monitor-database-panel">

                    <div class="monitor-section-heading">
                        <div>
                            <h4>Database Health</h4>
                            <p>Technical information about the selected company's operational database</p>
                        </div>

                        <span class="monitor-section-number">05 / DATABASE</span>
                    </div>

                    <div class="monitor-panel">

                        <div class="monitor-panel-header">

                            <div>
                                <h5>
                                    <i class="fas fa-database mr-1"></i>
                                    Operational Database Information
                                </h5>
                                <p>Live information retrieved from the company database</p>
                            </div>

                            <span class="monitor-status success">
                                Connected
                            </span>

                        </div>

                        <div class="monitor-panel-body">

                            <div class="monitor-grid">

                                <div>
                                    <div class="monitor-detail-label" style="margin-bottom:8px;">
                                        Database Name
                                    </div>

                                    <div class="monitor-database-name">
                                        {{ $database['database_name'] ?? 'N/A' }}
                                    </div>

                                    <div class="monitor-database-note">
                                        Connected operational database
                                    </div>
                                </div>

                                <div>
                                    <div class="monitor-detail-label" style="margin-bottom:8px;">
                                        Database Server Version
                                    </div>

                                    <div class="monitor-database-name">
                                        {{ $database['server_version'] ?? 'N/A' }}
                                    </div>

                                    <div class="monitor-database-note">
                                        MySQL / MariaDB server version
                                    </div>
                                </div>

                            </div>

                            <div style="border-top:1px solid #EAF0F6;margin:18px 0;"></div>

                            <div class="monitor-grid">

                                <div>
                                    <div class="monitor-detail-label" style="margin-bottom:8px;">
                                        Database Size
                                    </div>

                                    <div class="monitor-database-size">
                                        {{ isset($database['size_mb']) ? number_format($database['size_mb'], 2) : 'N/A' }}
                                        <small>MB</small>
                                    </div>

                                    <div class="monitor-database-note">
                                        Combined table data and index storage
                                    </div>
                                </div>

                                <div>
                                    <div class="monitor-detail-label" style="margin-bottom:8px;">
                                        Database Size in GB
                                    </div>

                                    <div class="monitor-database-size">
                                        {{ isset($database['size_gb']) ? number_format($database['size_gb'], 3) : 'N/A' }}
                                        <small>GB</small>
                                    </div>

                                    <div class="monitor-database-note">
                                        Approximate database storage size
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="monitor-footer-note">
                            Database size is calculated using the table data and index sizes reported by information_schema.
                            It does not represent the entire MySQL server storage.
                        </div>

                    </div>

                </section>

            </div>

            {{-- OPERATIONS TAB --}}

            <div class="monitor-tab-content" id="tab-operations">

                <section class="monitor-section">

                    <div class="monitor-section-heading">
                        <div>
                            <h4>Business Operations</h4>
                            <p>Record counts from the selected company's operational database</p>
                        </div>
                        <span class="monitor-section-number">06 / OPERATIONS</span>
                    </div>

                    <div class="monitor-metrics company-metrics">

                        @foreach([
                            ['Products', $data['total_products'], 'fa-shoe-prints'],
                            ['Retail Sales', $data['retail_sales'], 'fa-shopping-bag'],
                            ['Wholesale Sales', $data['wholesale_sales'], 'fa-boxes'],
                            ['Purchases', $data['purchases'], 'fa-truck-loading'],
                            ['Stock Transfers', $data['stock_transfers'], 'fa-exchange-alt'],
                            ['Sales Returns', $data['sales_returns'], 'fa-undo'],
                            ['Expenses', $data['expenses'], 'fa-receipt'],
                            ['Suppliers', $data['suppliers'], 'fa-dolly'],
                            ['Customers', $data['customers'], 'fa-user-friends'],
                        ] as $metric)

                            <div class="monitor-metric">

                                <div class="monitor-metric-top">
                                    <span class="monitor-metric-label">{{ $metric[0] }}</span>
                                    <span class="monitor-metric-icon">
                                        <i class="fas {{ $metric[2] }}"></i>
                                    </span>
                                </div>

                                <div class="monitor-metric-value">
                                    {{ $formatCount($metric[1]) }}
                                </div>

                                <div class="monitor-metric-description">
                                    Total records
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            </div>

            {{-- SUBSCRIPTION TAB --}}

            <div class="monitor-tab-content" id="tab-subscription">

                <section class="monitor-section">

                    <div class="monitor-section-heading">
                        <div>
                            <h4>Subscription and Service Status</h4>
                            <p>Central subscription information for this company</p>
                        </div>
                        <span class="monitor-section-number">07 / SUBSCRIPTION</span>
                    </div>

                    <div class="monitor-panel">

                        <div class="monitor-panel-header">

                            <div>
                                <h5>Current Subscription</h5>
                                <p>Plan and billing information from the central platform</p>
                            </div>

                            @if($data['subscription'])
                                <span class="monitor-status {{ $data['subscription']->status === 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst($data['subscription']->status) }}
                                </span>
                            @else
                                <span class="monitor-status neutral">
                                    No Subscription
                                </span>
                            @endif

                        </div>

                        <div class="monitor-panel-body">

                            @if($data['subscription'])

                                <div class="monitor-grid">

                                    <div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Plan</span>
                                            <span class="monitor-detail-value">
                                                {{ $data['subscription']->plan_name ?? 'N/A' }}
                                            </span>
                                        </div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Billing Cycle</span>
                                            <span class="monitor-detail-value">
                                                {{ ucfirst($data['subscription']->billing_cycle) }}
                                            </span>
                                        </div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Subscription Amount</span>
                                            <span class="monitor-detail-value">
                                                ₹{{ number_format((float)$data['subscription']->subscription_amount, 2) }}
                                            </span>
                                        </div>

                                    </div>

                                    <div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Start Date</span>
                                            <span class="monitor-detail-value">
                                                {{ $formatDate($data['subscription']->start_date) }}
                                            </span>
                                        </div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Expiry Date</span>
                                            <span class="monitor-detail-value">
                                                {{ $formatDate($data['subscription']->expiry_date) }}
                                            </span>
                                        </div>

                                        <div class="monitor-detail-row">
                                            <span class="monitor-detail-label">Payment Status</span>
                                            <span class="monitor-detail-value">
                                                {{ ucfirst($data['subscription']->payment_status) }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="monitor-empty">
                                    No subscription record is currently assigned to this company.
                                </div>

                            @endif

                        </div>

                    </div>

                </section>

            </div>

            {{-- ACTIVITY TAB --}}

            <div class="monitor-tab-content" id="tab-activity">

                <section class="monitor-section">

                    <div class="monitor-section-heading">
                        <div>
                            <h4>Company Audit and Activity</h4>
                            <p>Recent recorded activity from the selected company</p>
                        </div>
                        <span class="monitor-section-number">08 / ACTIVITY</span>
                    </div>

                    <div class="monitor-panel">

                        <div class="monitor-panel-header">
                            <div>
                                <h5>Recent Company Activity</h5>
                                <p>Latest entries from the company's activity log</p>
                            </div>

                            <span class="monitor-status neutral">
                                {{ $data['activities']->count() }} Records
                            </span>
                        </div>

                        <div class="table-responsive">

                            <table class="monitor-table">

                                <thead>
                                    <tr>
                                        <th>Module</th>
                                        <th>Action</th>
                                        <th>Description</th>
                                        <th>User ID</th>
                                        <th>Branch ID</th>
                                        <th>Date &amp; Time</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($data['activities'] as $activity)

                                        <tr>
                                            <td>{{ $activity->module ?? '—' }}</td>
                                            <td>{{ $activity->action ?? '—' }}</td>
                                            <td>{{ $activity->description ?? '—' }}</td>
                                            <td>{{ $activity->user_id ?? '—' }}</td>
                                            <td>{{ $activity->branch_id ?? '—' }}</td>
                                            <td>{{ $formatDateTime($activity->created_at) }}</td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6" class="monitor-empty">
                                                No company activity records found.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <div class="monitor-footer-note">
                            Activity shown here is sourced from this company's activity_logs table.
                        </div>

                    </div>

                </section>

            </div>

        @endif

    @endif

    {{-- HOST INFRASTRUCTURE --}}

    <section class="monitor-section">

        <div class="monitor-section-heading">
            <div>
                <h4>Host Infrastructure and Application</h4>
                <p>Runtime and filesystem information for the platform host, not individual company servers</p>
            </div>
            <span class="monitor-section-number">09 / HOST</span>
        </div>

        <div class="monitor-grid">

            <div class="monitor-panel">

                <div class="monitor-panel-header">
                    <div>
                        <h5>Server Runtime</h5>
                        <p>PHP runtime and application host information</p>
                    </div>
                    <i class="fas fa-server text-muted"></i>
                </div>

                <div class="monitor-panel-body">

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">PHP Version</span>
                        <span class="monitor-detail-value">{{ $server['php_version'] }}</span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">PHP Memory Limit</span>
                        <span class="monitor-detail-value">
                            {{ $server['memory_limit'] ?: 'Not available' }}
                        </span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Disk Capacity</span>
                        <span class="monitor-detail-value">
                            {{ $diskTotal !== null ? $diskTotal . ' GB' : 'N/A' }}
                        </span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Available Storage</span>
                        <span class="monitor-detail-value">
                            {{ $diskFree !== null ? $diskFree . ' GB' : 'N/A' }}
                        </span>
                    </div>

                </div>

            </div>

            <div class="monitor-panel">

                <div class="monitor-panel-header">
                    <div>
                        <h5>Application Configuration</h5>
                        <p>Laravel runtime configuration</p>
                    </div>
                    <i class="fas fa-code text-muted"></i>
                </div>

                <div class="monitor-panel-body">

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Environment</span>
                        <span class="monitor-detail-value">{{ $environment }}</span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Debug Mode</span>
                        <span class="monitor-status {{ $application['debug_mode'] ? 'warning' : 'success' }}">
                            {{ $application['debug_mode'] ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Queue Driver</span>
                        <span class="monitor-detail-value">{{ $application['queue_driver'] }}</span>
                    </div>

                    <div class="monitor-detail-row">
                        <span class="monitor-detail-label">Cache Driver</span>
                        <span class="monitor-detail-value">{{ $application['cache_driver'] }}</span>
                    </div>

                </div>

                <div class="monitor-panel-body" style="border-top:1px solid #EAF0F6;">

                    <div class="monitor-storage-head">
                        <span>Host Volume Used</span>
                        <strong>{{ $diskUsage !== null ? $diskUsage . '%' : 'N/A' }}</strong>
                    </div>

                    <div class="monitor-progress">
                        <div class="monitor-progress-fill"
                             style="width:{{ $diskUsage !== null ? min(100, max(0, $diskUsage)) : 0 }}%;">
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- MONITORING HISTORY --}}

    @if($selected)

        <section class="monitor-section">

            <div class="monitor-section-heading">
                <div>
                    <h4>Monitoring History</h4>
                    <p>
                        Previous system health checks for
                        {{ $selected->company_name }}
                    </p>
                </div>

                <span class="monitor-section-number">
                    09 / MONITORING HISTORY
                </span>
            </div>

            <div class="monitor-panel">

                <div class="monitor-panel-header">
                    <div>
                        <h5>
                            <i class="fas fa-history mr-1"></i>
                            Health Check Records
                        </h5>
                        <p>Latest 10 saved monitoring records</p>
                    </div>

                    <span class="monitor-status neutral">
                        {{ $monitoringHistory->count() }} Records
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="monitor-table">

                        <thead>
                            <tr>
                                <th>Checked At</th>
                                <th>Overall Health</th>
                                <th>Database Status</th>
                                <th>Database Name</th>
                                <th>Server Version</th>
                                <th>Database Size</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($monitoringHistory as $history)

                                @php
                                    $healthClass = match($history->overall_status) {
                                        'healthy' => 'success',
                                        'warning' => 'warning',
                                        'critical' => 'danger',
                                        default => 'neutral',
                                    };
                                @endphp

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $formatDateTime($history->checked_at) }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="monitor-status {{ $healthClass }}">
                                            {{ ucfirst($history->overall_status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="monitor-status {{ $history->database_status === 'connected' ? 'success' : 'danger' }}">
                                            {{ ucfirst($history->database_status) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $history->database_name ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $history->database_version ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $history->database_size_mb !== null
                                            ? number_format((float) $history->database_size_mb, 2) . ' MB'
                                            : '—' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="monitor-empty">
                                        No monitoring history found.
                                        Refresh monitoring to generate the first record.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="monitor-footer-note">
                    Each refresh creates a new monitoring snapshot.
                    Records are stored in the central database.
                </div>

            </div>

        </section>

    @endif


    {{-- PLATFORM SUBSCRIPTION ACTIVITY --}}

    <section class="monitor-section">

        <div class="monitor-section-heading">
            <div>
                <h4>Platform Subscription Activity</h4>
                <p>Central subscription history across registered companies</p>
            </div>
            <span class="monitor-section-number">10 / PLATFORM ACTIVITY</span>
        </div>

        <div class="monitor-panel">

            <div class="table-responsive">

                <table class="monitor-table">

                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Company</th>
                            <th>Description</th>
                            <th>Date &amp; Time</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentActivities as $activity)

                            <tr>
                                <td>{{ ucfirst($activity->action) }}</td>

                                <td>
                                    <span class="monitor-company-name">
                                        {{ $activity->company_name ?? 'Platform' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $activity->remarks ?: 'No description available' }}
                                </td>

                                <td>
                                    {{ $formatDateTime($activity->created_at) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="monitor-empty">
                                    No platform subscription activity found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    {{-- COMPANY DIRECTORY --}}

    <section class="monitor-section">

        <div class="monitor-section-heading">
            <div>
                <h4>Registered Company Directory</h4>
                <p>Select any company to inspect its monitoring dashboard</p>
            </div>
            <span class="monitor-section-number">11 / DIRECTORY</span>
        </div>

        <div class="monitor-panel">

            <div class="monitor-toolbar">

                <div class="monitor-search">
                    <i class="fas fa-search"></i>
                    <input type="text"
                           id="companySearch"
                           placeholder="Search company or code...">
                </div>

                <select id="companyStatusFilter" class="monitor-filter">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>

            </div>

            <div class="table-responsive">

                <table class="monitor-table" id="companyTable">

                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Company Code</th>
                            <th>Registration Date</th>
                            <th>Account Status</th>
                            <th>Monitoring</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($companies as $company)

                            <tr class="company-row"
                                data-search="{{ strtolower($company->company_name . ' ' . $company->company_code) }}"
                                data-status="{{ strtolower($company->status ?? '') }}">

                                <td>
                                    <span class="monitor-company-name">
                                        {{ $company->company_name }}
                                    </span>
                                </td>

                                <td>{{ $company->company_code }}</td>

                                <td>{{ $formatDate($company->created_at) }}</td>

                                <td>
                                    <span class="monitor-status {{ $company->status === 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($company->status ?? 'Unknown') }}
                                    </span>
                                </td>

                                <td>
                                    <a class="monitor-select-link"
                                       href="{{ route('super-admin.system-monitoring.index', ['company' => $company->id]) }}">
                                        View Monitoring
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="monitor-empty">
                                    No registered companies found.
                                </td>
                            </tr>

                        @endforelse

                        <tr id="companyNoResults" style="display:none;">
                            <td colspan="5" class="monitor-empty">
                                No matching companies found.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="monitor-footer-note">
                {{ $companies->count() }} registered companies available in the central registry.
            </div>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // COMPANY DIRECTORY SEARCH AND STATUS FILTER

    const search = document.getElementById('companySearch');
    const filter = document.getElementById('companyStatusFilter');
    const rows = document.querySelectorAll('.company-row');
    const noResults = document.getElementById('companyNoResults');

    function filterCompanies() {

        if (!search || !filter) return;

        const searchValue = search.value.toLowerCase().trim();
        const statusValue = filter.value.toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {

            const companyText = row.dataset.search || '';
            const companyStatus = row.dataset.status || '';

            const visible =
                companyText.includes(searchValue) &&
                (!statusValue || companyStatus === statusValue);

            row.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    if (search) {
        search.addEventListener('input', filterCompanies);
    }

    if (filter) {
        filter.addEventListener('change', filterCompanies);
    }

    // COMPANY MONITORING TABS

    const tabs = document.querySelectorAll('.monitor-tab');
    const panels = document.querySelectorAll('.monitor-tab-content');

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            const target = tab.dataset.tab;

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            panels.forEach(function (panel) {
                panel.classList.remove('active');
            });

            tab.classList.add('active');

            const panel = document.getElementById('tab-' + target);

            if (panel) {
                panel.classList.add('active');
            }
        });

    });

});
</script>

@endsection
