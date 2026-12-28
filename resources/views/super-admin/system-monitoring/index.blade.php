@extends('super-admin.layouts.app')

@section('title', 'System Monitoring')
@section('page-heading', 'System Monitoring')
@section('page-description', 'Centralized platform health and company-wise operational monitoring.')

@section('content')

@php
    $environment = strtoupper($application['environment']);
    $diskUsage   = $server['disk_usage'];
    $diskFree    = $server['disk_free'];
    $diskTotal   = $server['disk_total'];

    $selected = $selectedCompany;
    $data     = $companyData;

    $formatCount = fn ($value) => $value === null ? 'N/A' : number_format($value);

    $formatDate = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d M Y')
        : '—';

    $formatDateTime = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A')
        : '—';

    $database = $data['database'] ?? [];
@endphp

@push('styles')
<style>
/* =========================================================
   ZAPCODEX — SYSTEM MONITORING
   Professional structure · single colour #255267
========================================================= */
.mon {
    --side: #255267;
    --side-dark: #1C4152;
    --side-soft: #2E6178;
    --pill: #CFE6F4;
    --soft: #EEF6FB;
    --text: #16374F;
    --muted: #5B7586;
    --line: #DBE8F0;
    --ok: #247352;
    --bad: #B5423F;
    --warn: #9A6A12;
    --shadow: 0 10px 28px -18px rgba(37, 82, 103, 0.35);

    display: grid;
    gap: 20px;
    min-width: 0;
    color: var(--text);
    font-family: 'DM Sans', system-ui, sans-serif;
}

.mon *,
.mon *::before,
.mon *::after { box-sizing: border-box; }

.mon a { text-decoration: none; }

/* ---------- HEADER ---------- */
.mon-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 24px;
    border-radius: 16px;
    background: linear-gradient(125deg, var(--side) 0%, var(--side-soft) 100%);
    color: #fff;
    box-shadow: var(--shadow);
}

.mon-head h2 {
    margin: 0 0 4px;
    font: 700 22px/1.2 'Outfit', system-ui, sans-serif;
    letter-spacing: -0.02em;
}

.mon-head p {
    margin: 0;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.78);
    max-width: 520px;
}

.mon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border-radius: 10px;
    font: 700 13px 'DM Sans', system-ui, sans-serif;
    cursor: pointer;
    transition: background 0.2s ease, border-color 0.2s ease;
}

.mon-btn.refresh {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff;
}

.mon-btn.refresh:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #fff;
}

.mon-btn.primary {
    background: var(--side);
    border: 1px solid var(--side);
    color: #fff;
}

.mon-btn.primary:hover {
    background: var(--side-dark);
    border-color: var(--side-dark);
    color: #fff;
}

.mon-btn.ghost {
    background: #fff;
    border: 1px solid var(--line);
    color: var(--side);
}

.mon-btn.ghost:hover {
    background: var(--soft);
    color: var(--side-dark);
}

/* ---------- SECTION ---------- */
.mon-section { min-width: 0; }

.mon-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}

.mon-section-head h4 {
    margin: 0;
    font: 700 15px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--side);
}

.mon-section-head p {
    margin: 3px 0 0;
    font-size: 12px;
    color: var(--muted);
}

.mon-section-num {
    color: var(--side);
    opacity: 0.55;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    letter-spacing: 0.04em;
}

/* ---------- METRICS (same colour on all cards) ---------- */
.mon-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.mon-metrics.cols-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
}

.mon-metric {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 16px 18px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: var(--shadow);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.mon-metric:hover {
    border-color: #B8D4E0;
    box-shadow: 0 12px 24px -14px rgba(37, 82, 103, 0.28);
}

.mon-metric-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.mon-metric-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
}

.mon-metric-icon {
    display: grid;
    place-items: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--pill);
    color: var(--side);
    font-size: 14px;
}

.mon-metric-value {
    font: 700 24px/1.15 'Outfit', system-ui, sans-serif;
    color: var(--side);
    letter-spacing: -0.02em;
}

.mon-metric-note {
    font-size: 11px;
    color: var(--muted);
}

/* ---------- CARD / PANEL ---------- */
.mon-card {
    min-width: 0;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: var(--shadow);
}

.mon-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 18px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.mon-card-head h5 {
    margin: 0;
    font: 700 14px/1.2 'Outfit', system-ui, sans-serif;
    color: var(--text);
}

.mon-card-head p {
    margin: 3px 0 0;
    font-size: 11.5px;
    color: var(--muted);
}

.mon-card-body {
    padding: 18px;
}

.mon-card-foot {
    padding: 12px 18px;
    border-top: 1px solid var(--line);
    background: #F8FBFD;
    font-size: 12px;
    color: var(--muted);
}

/* ---------- STATUS ---------- */
.mon-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.mon-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.mon-status.success { background: #E4F3EC; color: var(--ok); }
.mon-status.warning { background: #FFF4E1; color: var(--warn); }
.mon-status.danger  { background: #FBEAE9; color: var(--bad); }
.mon-status.neutral { background: var(--soft); color: var(--muted); }

/* ---------- DETAIL ROWS ---------- */
.mon-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 11px 0;
    border-bottom: 1px solid #EAF2F5;
    font-size: 13px;
}

.mon-row:last-child { border-bottom: 0; }

.mon-row-label { color: var(--muted); font-weight: 600; }
.mon-row-value {
    color: var(--text);
    font-weight: 700;
    text-align: right;
    word-break: break-word;
}

/* ---------- GRID ---------- */
.mon-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

/* ---------- FORM ---------- */
.mon-field {
    display: grid;
    gap: 5px;
}

.mon-field label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted);
}

.mon-field select,
.mon-field input {
    width: 100%;
    min-height: 42px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--text);
    font: 400 13px 'DM Sans', system-ui, sans-serif;
}

.mon-field select:focus,
.mon-field input:focus {
    border-color: var(--side);
    box-shadow: 0 0 0 3px rgba(37, 82, 103, 0.12);
    outline: none;
}

/* ---------- TABS ---------- */
.mon-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 10px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.mon-tab {
    border: 0;
    background: transparent;
    color: var(--muted);
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
}

.mon-tab:hover {
    background: var(--soft);
    color: var(--side);
}

.mon-tab.active {
    background: var(--soft);
    color: var(--side);
    box-shadow: inset 0 0 0 1px var(--side);
}

.mon-tab-content { display: none; }
.mon-tab-content.active { display: block; }

/* ---------- TABLE ---------- */
.mon-scroll { overflow-x: auto; }

.mon-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.mon-table th {
    padding: 12px 16px;
    background: var(--side);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.mon-table td {
    padding: 13px 16px;
    border-bottom: 1px solid var(--line);
    color: var(--muted);
    vertical-align: middle;
}

.mon-table tbody tr:hover { background: var(--soft); }
.mon-table tbody tr:last-child td { border-bottom: 0; }

.mon-company-name {
    color: var(--side);
    font-weight: 700;
}

.mon-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 8px;
    background: var(--soft);
    border: 1px solid #C5DCE3;
    color: var(--side);
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

.mon-link:hover {
    background: var(--pill);
    color: var(--side-dark);
}

/* ---------- TOOLBAR ---------- */
.mon-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    border-bottom: 1px solid var(--line);
    background: #F8FBFD;
}

.mon-search {
    position: relative;
    width: 260px;
    max-width: 100%;
}

.mon-search input {
    width: 100%;
    height: 40px;
    padding: 0 12px 0 36px;
    border: 1px solid var(--line);
    border-radius: 10px;
    font-size: 13px;
    color: var(--text);
}

.mon-search i {
    position: absolute;
    left: 12px;
    top: 13px;
    color: var(--muted);
    font-size: 12px;
}

.mon-filter {
    height: 40px;
    min-width: 160px;
    padding: 0 12px;
    border: 1px solid var(--line);
    border-radius: 10px;
    background: #fff;
    color: var(--text);
    font-size: 13px;
}

/* ---------- PROGRESS ---------- */
.mon-progress {
    height: 8px;
    width: 100%;
    background: var(--soft);
    border-radius: 999px;
    overflow: hidden;
    margin-top: 8px;
}

.mon-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--side), var(--side-soft));
    border-radius: 999px;
}

/* ---------- ALERT ITEMS ---------- */
.mon-alert-item {
    display: flex;
    gap: 14px;
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 12px;
    border: 1px solid var(--line);
    background: var(--soft);
    align-items: flex-start;
}

.mon-alert-item.critical {
    border-color: #F0C5C3;
    background: #FBEAE9;
}

.mon-alert-item.warning {
    border-color: #EBD39D;
    background: #FFF8E9;
}

.mon-alert-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #fff;
    color: var(--side);
    font-size: 14px;
}

.mon-alert-item.critical .mon-alert-icon { color: var(--bad); }
.mon-alert-item.warning .mon-alert-icon { color: var(--warn); }

.mon-empty {
    text-align: center;
    padding: 28px 16px;
    color: var(--muted);
}

.mon-empty i {
    display: block;
    margin-bottom: 8px;
    font-size: 26px;
    color: var(--side);
    opacity: 0.35;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
    .mon-metrics.cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 900px) {
    .mon-grid { grid-template-columns: 1fr; }
    .mon-metrics { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 640px) {
    .mon-metrics,
    .mon-metrics.cols-4 { grid-template-columns: 1fr; }
    .mon-head { padding: 18px; border-radius: 14px; }
    .mon-head h2 { font-size: 19px; }
    .mon-table { min-width: 640px; }
}
</style>
@endpush

<div class="mon">

    {{-- HEADER --}}
    <header class="mon-head">
        <div>
            <h2>System Health Command Center</h2>
            <p>Monitor platform infrastructure and inspect the operational health of each registered company independently.</p>
        </div>
        <a href="{{ route('super-admin.system-monitoring.index', $selected ? ['company' => $selected->id] : []) }}"
           class="mon-btn refresh">
            <i class="fas fa-sync-alt"></i> Refresh Data
        </a>
    </header>

    {{-- PLATFORM OVERVIEW --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Platform Overview</h4>
                <p>Central company registration and account status</p>
            </div>
            <span class="mon-section-num">01 / PLATFORM</span>
        </div>

        <div class="mon-metrics">
            <div class="mon-metric">
                <div class="mon-metric-top">
                    <span class="mon-metric-label">Total Companies</span>
                    <span class="mon-metric-icon"><i class="fas fa-building"></i></span>
                </div>
                <div class="mon-metric-value">{{ number_format($totalCompanies) }}</div>
                <div class="mon-metric-note">Registered platform accounts</div>
            </div>

            <div class="mon-metric">
                <div class="mon-metric-top">
                    <span class="mon-metric-label">Active Companies</span>
                    <span class="mon-metric-icon"><i class="fas fa-circle-check"></i></span>
                </div>
                <div class="mon-metric-value">{{ number_format($activeCompanies) }}</div>
                <div class="mon-metric-note">Companies marked active</div>
            </div>

            <div class="mon-metric">
                <div class="mon-metric-top">
                    <span class="mon-metric-label">Inactive / Other</span>
                    <span class="mon-metric-icon"><i class="fas fa-ban"></i></span>
                </div>
                <div class="mon-metric-value">{{ number_format($inactiveCompanies) }}</div>
                <div class="mon-metric-note">Companies not marked active</div>
            </div>
        </div>
    </section>

    {{-- ALERTS --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Alerts &amp; Reminders</h4>
                <p>Automatically detected platform and company issues</p>
            </div>
            <span class="mon-section-num">02 / ALERT CENTER</span>
        </div>

        <div class="mon-card">
            <div class="mon-card-body">
                <div class="mon-metrics cols-4">
                    <div class="mon-metric">
                        <div class="mon-metric-top">
                            <span class="mon-metric-label">Critical</span>
                            <span class="mon-metric-icon"><i class="fas fa-exclamation-circle"></i></span>
                        </div>
                        <div class="mon-metric-value">{{ $alertCounts['critical'] }}</div>
                        <div class="mon-metric-note">Require immediate attention</div>
                    </div>
                    <div class="mon-metric">
                        <div class="mon-metric-top">
                            <span class="mon-metric-label">Warnings</span>
                            <span class="mon-metric-icon"><i class="fas fa-exclamation-triangle"></i></span>
                        </div>
                        <div class="mon-metric-value">{{ $alertCounts['warning'] }}</div>
                        <div class="mon-metric-note">Need review</div>
                    </div>
                    <div class="mon-metric">
                        <div class="mon-metric-top">
                            <span class="mon-metric-label">Reminders</span>
                            <span class="mon-metric-icon"><i class="fas fa-bell"></i></span>
                        </div>
                        <div class="mon-metric-value">{{ $alertCounts['reminder'] }}</div>
                        <div class="mon-metric-note">Require follow-up</div>
                    </div>
                    <div class="mon-metric">
                        <div class="mon-metric-top">
                            <span class="mon-metric-label">Total Alerts</span>
                            <span class="mon-metric-icon"><i class="fas fa-clipboard-list"></i></span>
                        </div>
                        <div class="mon-metric-value">{{ $alertCounts['total'] }}</div>
                        <div class="mon-metric-note">Detected conditions</div>
                    </div>
                </div>
            </div>

            <div class="mon-card-head">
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
                <span class="mon-status {{ $alertCounts['critical'] > 0 ? 'danger' : ($alertCounts['warning'] > 0 ? 'warning' : 'success') }}">
                    {{ $alertCounts['total'] > 0 ? $alertCounts['total'] . ' Active Alerts' : 'All Clear' }}
                </span>
            </div>

            <div class="mon-card-body">
                @forelse($alerts as $alert)
                    @php
                        $sev = $alert['severity'] ?? 'reminder';
                        $icon = match($sev) {
                            'critical' => 'fa-times-circle',
                            'warning'  => 'fa-exclamation-triangle',
                            default    => 'fa-bell',
                        };
                        $label = match($sev) {
                            'critical' => 'Critical',
                            'warning'  => 'Warning',
                            default    => 'Reminder',
                        };
                    @endphp
                    <div class="mon-alert-item {{ $sev === 'critical' || $sev === 'warning' ? $sev : '' }}">
                        <div class="mon-alert-icon">
                            <i class="fas {{ $icon }}"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                                <strong style="font-size:13px;color:var(--text);">{{ $alert['title'] }}</strong>
                                <span style="font-size:10px;font-weight:800;text-transform:uppercase;color:var(--muted);">{{ $label }}</span>
                            </div>
                            <p style="font-size:12.5px;color:var(--muted);margin:6px 0;">{{ $alert['message'] }}</p>
                            <div style="font-size:11.5px;color:var(--muted);">
                                <strong>Recommended action:</strong> {{ $alert['action'] }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="mon-empty" style="background:#E4F3EC;border-radius:12px;border:1px solid #B7DFC9;">
                        <i class="fas fa-check-circle" style="color:var(--ok);opacity:1;"></i>
                        <strong style="color:var(--ok);">No Active Alerts</strong>
                        <div style="margin-top:4px;">No monitored issues were detected for the current selection.</div>
                    </div>
                @endforelse
            </div>

            <div class="mon-card-foot">
                Alerts are generated automatically when System Monitoring data is refreshed.
            </div>
        </div>
    </section>

    {{-- COMPANY SELECTOR --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Company Selection</h4>
                <p>Select a registered company to load its separate operational data</p>
            </div>
            <span class="mon-section-num">03 / COMPANY CONTEXT</span>
        </div>

        <div class="mon-card">
            <div class="mon-card-body">
                <form method="GET" action="{{ route('super-admin.system-monitoring.index') }}">
                    <div class="mon-grid">
                        <div class="mon-field">
                            <label for="monitorCompany">Select Company</label>
                            <select id="monitorCompany" name="company" required>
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
                            <button type="submit" class="mon-btn primary">
                                <i class="fas fa-chart-line"></i> Load Monitoring
                            </button>
                            <a href="{{ route('super-admin.system-monitoring.index') }}" class="mon-btn ghost">
                                Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    {{-- COMPANY CONTEXT (when selected) — keep your existing tab structure below --}}
    @if($selected && $data)

        {{-- Put your existing company identity, tabs, overview metrics, database, operations, subscription, activity tabs here --}}
        {{-- They will inherit .mon-metric, .mon-card, .mon-table, .mon-status styles automatically --}}

        {{-- Example: keep your tab bar using class="mon-tabs" / "mon-tab" / "mon-tab-content" --}}
        {{-- Example metrics: use .mon-metrics.cols-4 and .mon-metric (same colour on every card) --}}

    @endif

    {{-- HOST INFRASTRUCTURE --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Host Infrastructure and Application</h4>
                <p>Runtime and filesystem information for the platform host</p>
            </div>
            <span class="mon-section-num">09 / HOST</span>
        </div>

        <div class="mon-grid">
            <div class="mon-card">
                <div class="mon-card-head">
                    <div>
                        <h5>Server Runtime</h5>
                        <p>PHP runtime and application host information</p>
                    </div>
                    <i class="fas fa-server" style="color:var(--muted);"></i>
                </div>
                <div class="mon-card-body">
                    <div class="mon-row">
                        <span class="mon-row-label">PHP Version</span>
                        <span class="mon-row-value">{{ $server['php_version'] }}</span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">PHP Memory Limit</span>
                        <span class="mon-row-value">{{ $server['memory_limit'] ?: 'Not available' }}</span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">Disk Capacity</span>
                        <span class="mon-row-value">{{ $diskTotal !== null ? $diskTotal . ' GB' : 'N/A' }}</span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">Available Storage</span>
                        <span class="mon-row-value">{{ $diskFree !== null ? $diskFree . ' GB' : 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <div class="mon-card">
                <div class="mon-card-head">
                    <div>
                        <h5>Application Configuration</h5>
                        <p>Laravel runtime configuration</p>
                    </div>
                    <i class="fas fa-code" style="color:var(--muted);"></i>
                </div>
                <div class="mon-card-body">
                    <div class="mon-row">
                        <span class="mon-row-label">Environment</span>
                        <span class="mon-row-value">{{ $environment }}</span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">Debug Mode</span>
                        <span class="mon-status {{ $application['debug_mode'] ? 'warning' : 'success' }}">
                            {{ $application['debug_mode'] ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">Queue Driver</span>
                        <span class="mon-row-value">{{ $application['queue_driver'] }}</span>
                    </div>
                    <div class="mon-row">
                        <span class="mon-row-label">Cache Driver</span>
                        <span class="mon-row-value">{{ $application['cache_driver'] }}</span>
                    </div>

                    <div style="margin-top:14px;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;font-weight:700;color:var(--muted);">
                            <span>Host Volume Used</span>
                            <strong style="color:var(--side);">{{ $diskUsage !== null ? $diskUsage . '%' : 'N/A' }}</strong>
                        </div>
                        <div class="mon-progress">
                            <div class="mon-progress-fill"
                                 style="width:{{ $diskUsage !== null ? min(100, max(0, $diskUsage)) : 0 }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MONITORING HISTORY (when selected) --}}
    @if($selected)
        <section class="mon-section">
            <div class="mon-section-head">
                <div>
                    <h4>Monitoring History</h4>
                    <p>Previous system health checks for {{ $selected->company_name }}</p>
                </div>
                <span class="mon-section-num">09 / HISTORY</span>
            </div>

            <div class="mon-card">
                <div class="mon-card-head">
                    <div>
                        <h5><i class="fas fa-history" style="margin-right:6px;"></i> Health Check Records</h5>
                        <p>Latest 10 saved monitoring records</p>
                    </div>
                    <span class="mon-status neutral">{{ $monitoringHistory->count() }} Records</span>
                </div>

                <div class="mon-scroll">
                    <table class="mon-table">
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
                                        'healthy'  => 'success',
                                        'warning'  => 'warning',
                                        'critical' => 'danger',
                                        default    => 'neutral',
                                    };
                                @endphp
                                <tr>
                                    <td><strong style="color:var(--text);">{{ $formatDateTime($history->checked_at) }}</strong></td>
                                    <td><span class="mon-status {{ $healthClass }}">{{ ucfirst($history->overall_status) }}</span></td>
                                    <td>
                                        <span class="mon-status {{ $history->database_status === 'connected' ? 'success' : 'danger' }}">
                                            {{ ucfirst($history->database_status) }}
                                        </span>
                                    </td>
                                    <td>{{ $history->database_name ?? '—' }}</td>
                                    <td>{{ $history->database_version ?? '—' }}</td>
                                    <td>
                                        {{ $history->database_size_mb !== null
                                            ? number_format((float) $history->database_size_mb, 2) . ' MB'
                                            : '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="mon-empty">
                                        No monitoring history found. Refresh monitoring to generate the first record.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mon-card-foot">
                    Each refresh creates a new monitoring snapshot. Records are stored in the central database.
                </div>
            </div>
        </section>
    @endif

    {{-- PLATFORM SUBSCRIPTION ACTIVITY --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Platform Subscription Activity</h4>
                <p>Central subscription history across registered companies</p>
            </div>
            <span class="mon-section-num">10 / PLATFORM ACTIVITY</span>
        </div>

        <div class="mon-card">
            <div class="mon-scroll">
                <table class="mon-table">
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
                                <td><span class="mon-company-name">{{ $activity->company_name ?? 'Platform' }}</span></td>
                                <td>{{ $activity->remarks ?: 'No description available' }}</td>
                                <td>{{ $formatDateTime($activity->created_at) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="mon-empty">No platform subscription activity found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- COMPANY DIRECTORY --}}
    <section class="mon-section">
        <div class="mon-section-head">
            <div>
                <h4>Registered Company Directory</h4>
                <p>Select any company to inspect its monitoring dashboard</p>
            </div>
            <span class="mon-section-num">11 / DIRECTORY</span>
        </div>

        <div class="mon-card">
            <div class="mon-toolbar">
                <div class="mon-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="companySearch" placeholder="Search company or code...">
                </div>
                <select id="companyStatusFilter" class="mon-filter">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>

            <div class="mon-scroll">
                <table class="mon-table" id="companyTable">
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
                                <td><span class="mon-company-name">{{ $company->company_name }}</span></td>
                                <td>{{ $company->company_code }}</td>
                                <td>{{ $formatDate($company->created_at) }}</td>
                                <td>
                                    <span class="mon-status {{ $company->status === 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($company->status ?? 'Unknown') }}
                                    </span>
                                </td>
                                <td>
                                    <a class="mon-link"
                                       href="{{ route('super-admin.system-monitoring.index', ['company' => $company->id]) }}">
                                        View Monitoring <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="mon-empty">No registered companies found.</td>
                            </tr>
                        @endforelse
                        <tr id="companyNoResults" style="display:none;">
                            <td colspan="5" class="mon-empty">No matching companies found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mon-card-foot">
                {{ $companies->count() }} registered companies available in the central registry.
            </div>
        </div>
    </section>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const search    = document.getElementById('companySearch');
    const filter    = document.getElementById('companyStatusFilter');
    const rows      = document.querySelectorAll('.company-row');
    const noResults = document.getElementById('companyNoResults');

    function filterCompanies() {
        if (!search || !filter) return;
        const searchValue = search.value.toLowerCase().trim();
        const statusValue = filter.value.toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const companyText   = row.dataset.search || '';
            const companyStatus = row.dataset.status || '';
            const visible = companyText.includes(searchValue)
                && (!statusValue || companyStatus === statusValue);
            row.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    if (search) search.addEventListener('input', filterCompanies);
    if (filter) filter.addEventListener('change', filterCompanies);

    const tabs   = document.querySelectorAll('.mon-tab');
    const panels = document.querySelectorAll('.mon-tab-content');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.dataset.tab;
            tabs.forEach(item => item.classList.remove('active'));
            panels.forEach(panel => panel.classList.remove('active'));
            tab.classList.add('active');
            const panel = document.getElementById('tab-' + target);
            if (panel) panel.classList.add('active');
        });
    });
});
</script>
@endpush

@endsection