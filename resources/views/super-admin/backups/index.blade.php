@extends('super-admin.layouts.app')

@section('title', 'Backup & Recovery')
@section('page-heading', 'Backup & Recovery')
@section('page-description', 'Centralized backup administration and company database protection.')

@section('content')

<style>
.backup-page {
    /* Teal theme matching sidebar */
    --teal-dark: #0F3A4A;
    --teal: #164A5C;
    --teal-mid: #1E5A6E;
    --accent: #3A8BA3;
    --sky: #7EB8C9;
    --mist: #E8F2F5;
    --card: #FFFFFF;
    --line: #D4E4EA;
    --muted: #5E7A85;
    --text: #1F3A45;
    --green: #2A8B6A;
    --green-bg: #E6F5EF;
    --red: #C0524F;
    --red-bg: #FCECEC;
    --amber: #9A6A12;
    --amber-bg: #FFF4DF;

    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    font-size: 13px;
}

.backup-page * { box-sizing: border-box; }
.backup-page a { text-decoration: none; }

/* ========== INTRO ========== */
.bk-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 22px 24px;
    margin-bottom: 20px;
    border-radius: 16px;
    background: linear-gradient(120deg, var(--teal-dark), var(--teal-mid));
    color: #fff;
    box-shadow: 0 8px 24px rgba(15, 58, 74, 0.18);
}

.bk-intro-main {
    display: flex;
    align-items: center;
    gap: 16px;
}

.bk-intro-icon {
    width: 52px;
    height: 52px;
    flex: 0 0 52px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: rgba(255,255,255,0.12);
    color: var(--sky);
    font-size: 20px;
}

.bk-intro h3 {
    margin: 0 0 5px;
    font-family: 'Outfit', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
}

.bk-intro p {
    margin: 0;
    color: rgba(255,255,255,0.78);
    font-size: 12.5px;
    line-height: 1.55;
    max-width: 480px;
}

.bk-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 10px 18px;
    border: 0;
    border-radius: 9px;
    background: #fff;
    color: var(--teal-dark);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.bk-primary-btn:hover {
    background: var(--mist);
    color: var(--teal-dark);
}

/* ========== SECTION HEADING ========== */
.bk-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 22px 0 12px;
}

.bk-section-heading h5 {
    margin: 0;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--teal-dark);
}

.bk-section-heading p {
    margin: 4px 0 0;
    color: var(--muted);
    font-size: 12px;
}

/* ========== SUMMARY CARDS ========== */
.bk-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 8px;
}

.bk-summary-card {
    padding: 18px;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(15, 58, 74, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.bk-summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 58, 74, 0.08);
}

.bk-summary-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.bk-summary-label {
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.bk-summary-icon {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: var(--mist);
    color: var(--accent);
    font-size: 14px;
}

.bk-summary-value {
    display: block;
    margin-top: 14px;
    font-family: 'Outfit', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--teal-dark);
    line-height: 1.1;
}

.bk-summary-note {
    display: block;
    margin-top: 6px;
    color: #7A93A0;
    font-size: 11px;
}

/* ========== PANEL / CARD ========== */
.bk-panel {
    margin-bottom: 18px;
    overflow: hidden;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(15, 58, 74, 0.04);
}

.bk-panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--line);
    background: #F7FBFC;
}

.bk-panel-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.bk-panel-heading-icon {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: var(--mist);
    color: var(--accent);
    font-size: 14px;
}

.bk-panel-header h5 {
    margin: 0;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--teal-dark);
}

.bk-panel-header p {
    margin: 3px 0 0;
    color: var(--muted);
    font-size: 12px;
}

.bk-panel-body {
    padding: 20px;
}

.bk-record-count {
    padding: 6px 12px;
    border-radius: 20px;
    background: var(--mist);
    color: var(--teal-mid);
    font-size: 11px;
    font-weight: 800;
}

/* ========== FILTERS ========== */
.bk-filter-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
}

.bk-field {
    min-width: 0;
}

.bk-field label {
    display: block;
    margin-bottom: 7px;
    color: #4A6A75;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.bk-field .form-control {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #D0E0E6;
    border-radius: 9px;
    background: #fff;
    color: var(--text);
    font-size: 13px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.bk-field .form-control:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(58, 139, 163, 0.15);
}

.bk-filter-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #E8F0F3;
}

.bk-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border: 1px solid #D0E0E6;
    border-radius: 9px;
    background: #fff;
    color: var(--teal-mid);
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.bk-btn:hover {
    background: var(--mist);
    border-color: var(--sky);
    color: var(--teal-dark);
}

.bk-btn-primary {
    background: var(--teal-dark);
    border-color: var(--teal-dark);
    color: #fff;
}

.bk-btn-primary:hover {
    background: var(--teal-mid);
    border-color: var(--teal-mid);
    color: #fff;
}

.bk-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* ========== BULK TOOLBAR ========== */
.bk-bulk-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 20px;
    background: #F7FBFC;
    border-bottom: 1px solid var(--line);
}

.bk-bulk-help {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--muted);
    font-size: 12px;
}

/* ========== TABLE ========== */
.bk-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.bk-table {
    width: 100%;
    min-width: 1080px;
    border-collapse: collapse;
}

.bk-table thead th {
    padding: 13px 14px;
    background: #F3F8FA;
    border-bottom: 1px solid var(--line);
    color: var(--muted);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.bk-table tbody td {
    padding: 15px 14px;
    border-bottom: 1px solid #E8F0F3;
    color: #3D5A66;
    font-size: 12.5px;
    vertical-align: middle;
}

.bk-table tbody tr:last-child td {
    border-bottom: 0;
}

.bk-table tbody tr:hover {
    background: #F5FAFB;
}

.bk-check {
    width: 15px;
    height: 15px;
    accent-color: var(--accent);
    cursor: pointer;
}

.bk-company {
    display: block;
    color: var(--teal-dark);
    font-size: 13px;
    font-weight: 700;
}

.bk-subtext {
    display: block;
    margin-top: 4px;
    color: #7A93A0;
    font-size: 11px;
}

.bk-reference {
    color: var(--accent);
    font-size: 12px;
    font-weight: 800;
}

.bk-type {
    display: inline-block;
    padding: 5px 9px;
    border: 1px solid var(--line);
    border-radius: 6px;
    background: #F7FBFC;
    color: #4A6A75;
    font-size: 10.5px;
    font-weight: 700;
}

.bk-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 9px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    white-space: nowrap;
}

.bk-status:before {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    content: '';
}

.bk-status.success {
    background: var(--green-bg);
    color: var(--green);
}

.bk-status.failed {
    background: var(--red-bg);
    color: var(--red);
}

.bk-status.in_progress {
    background: var(--amber-bg);
    color: var(--amber);
}

.bk-download {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border: 1px solid #C5DCE3;
    border-radius: 7px;
    background: var(--mist);
    color: var(--teal-mid);
    font-size: 11px;
    font-weight: 700;
    transition: all 0.2s ease;
}

.bk-download:hover {
    background: #D6EBF0;
    color: var(--teal-dark);
}

/* ========== EMPTY ========== */
.bk-empty {
    padding: 48px 20px;
    text-align: center;
}

.bk-empty-icon {
    width: 56px;
    height: 56px;
    display: grid;
    place-items: center;
    margin: 0 auto 14px;
    border-radius: 14px;
    background: var(--mist);
    color: var(--sky);
    font-size: 22px;
}

.bk-empty h6 {
    margin: 0 0 6px;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    color: var(--teal-dark);
}

.bk-empty p {
    margin: 0;
    color: var(--muted);
    font-size: 12.5px;
}

/* ========== PAGINATION ========== */
.bk-pagination {
    padding: 14px 20px;
    border-top: 1px solid var(--line);
}

.bk-pagination nav {
    display: flex;
    justify-content: flex-end;
}

/* ========== ALERTS ========== */
.bk-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 16px;
    margin-bottom: 16px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 13px;
}

.bk-alert-success {
    background: var(--green-bg);
    border-color: #C5E6D6;
    color: var(--green);
}

.bk-alert-danger {
    background: var(--red-bg);
    border-color: #F0C9C9;
    color: var(--red);
}

/* ========== MODALS ========== */
.bk-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 99999;
    width: 100%;
    height: 100%;
    padding: 20px;
    overflow-y: auto;
    background: rgba(10, 35, 45, 0.6);
    align-items: center;
    justify-content: center;
}

.bk-modal.is-open {
    display: flex;
}

.bk-modal-dialog {
    width: 100%;
    max-width: 520px;
    margin: auto;
}

.bk-modal-content {
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    box-shadow: 0 24px 60px rgba(15, 58, 74, 0.28);
}

.bk-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px;
    background: var(--teal-dark);
    color: #fff;
}

.bk-modal-header h5 {
    margin: 0;
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    font-weight: 700;
}

.bk-modal-close {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 8px;
    background: rgba(255,255,255,0.12);
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.bk-modal-close:hover {
    background: rgba(255,255,255,0.2);
}

.bk-modal-body {
    padding: 22px;
}

.bk-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 22px;
    background: #F7FBFC;
    border-top: 1px solid var(--line);
}

.bk-modal-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px;
    margin-top: 16px;
    border: 1px solid #D0E4EA;
    border-radius: 9px;
    background: var(--mist);
    color: #4A6A75;
    font-size: 12px;
    line-height: 1.55;
}

.bk-modal .bk-field {
    margin-bottom: 14px;
}

.bk-progress {
    display: none;
    margin-top: 12px;
    color: var(--accent);
    font-size: 12px;
}

.bk-progress.show {
    display: block;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1100px) {
    .bk-filter-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .bk-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 767px) {
    .bk-intro {
        align-items: flex-start;
        flex-direction: column;
    }
    .bk-intro .bk-primary-btn {
        width: 100%;
    }
    .bk-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .bk-panel-header,
    .bk-panel-body {
        padding: 16px;
    }
}

@media (max-width: 480px) {
    .bk-filter-grid {
        grid-template-columns: 1fr;
    }
    .bk-filter-actions {
        flex-direction: column-reverse;
    }
    .bk-filter-actions .bk-btn {
        width: 100%;
    }
    .bk-summary {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="backup-page">

    <div id="backupPageMessage"></div>

    @if(session('success'))
        <div class="bk-alert bk-alert-success">
            <i class="fas fa-circle-check"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="bk-alert bk-alert-danger">
            <i class="fas fa-circle-exclamation"></i>
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    {{-- INTRO --}}
    <div class="bk-intro">
        <div class="bk-intro-main">
            <div class="bk-intro-icon"><i class="fas fa-database"></i></div>
            <div>
                <h3>Central Backup Repository</h3>
                <p>Manage independent database backups for all registered companies from one centralized administration panel.</p>
            </div>
        </div>
        <button type="button" class="bk-primary-btn" id="openCreateBackupModal">
            <i class="fas fa-plus"></i> Create Company Backup
        </button>
    </div>

    {{-- SUMMARY --}}
    <div class="bk-section-heading">
        <div>
            <h5>Repository Overview</h5>
            <p>Current backup repository statistics.</p>
        </div>
    </div>

    <div class="bk-summary">
        <div class="bk-summary-card">
            <div class="bk-summary-top">
                <span class="bk-summary-label">Total Backup Records</span>
                <span class="bk-summary-icon"><i class="fas fa-layer-group"></i></span>
            </div>
            <strong class="bk-summary-value">{{ number_format($summary['total']) }}</strong>
            <span class="bk-summary-note">Registered backup records</span>
        </div>
        <div class="bk-summary-card">
            <div class="bk-summary-top">
                <span class="bk-summary-label">Successful Backups</span>
                <span class="bk-summary-icon"><i class="fas fa-check"></i></span>
            </div>
            <strong class="bk-summary-value">{{ number_format($summary['successful']) }}</strong>
            <span class="bk-summary-note">Successful backup records</span>
        </div>
        <div class="bk-summary-card">
            <div class="bk-summary-top">
                <span class="bk-summary-label">Failed Backups</span>
                <span class="bk-summary-icon"><i class="fas fa-triangle-exclamation"></i></span>
            </div>
            <strong class="bk-summary-value">{{ number_format($summary['failed']) }}</strong>
            <span class="bk-summary-note">Backups requiring attention</span>
        </div>
        <div class="bk-summary-card">
            <div class="bk-summary-top">
                <span class="bk-summary-label">Repository Storage</span>
                <span class="bk-summary-icon"><i class="fas fa-hard-drive"></i></span>
            </div>
            <strong class="bk-summary-value">
                {{ number_format($summary['storage'] / 1048576, 2) }}
                <small style="font-size:13px">MB</small>
            </strong>
            <span class="bk-summary-note">Total recorded backup size</span>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="bk-section-heading">
        <div>
            <h5>Repository Management</h5>
            <p>Find and manage backups using company, status and date filters.</p>
        </div>
    </div>

    <div class="bk-panel">
        <div class="bk-panel-header">
            <div class="bk-panel-heading">
                <div class="bk-panel-heading-icon"><i class="fas fa-sliders"></i></div>
                <div>
                    <h5>Search & Filters</h5>
                    <p>Refine the backup repository records.</p>
                </div>
            </div>
        </div>
        <div class="bk-panel-body">
            <form method="GET" action="{{ route('super-admin.backups.index') }}">
                <div class="bk-filter-grid">
                    <div class="bk-field">
                        <label for="bkCompany">Company</label>
                        <select name="company" id="bkCompany" class="form-control">
                            <option value="">All Companies</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" @selected((string)request('company') === (string)$company->id)>
                                    {{ $company->company_name }} ({{ $company->company_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bk-field">
                        <label for="bkSearch">Search Records</label>
                        <input type="text" name="search" id="bkSearch" class="form-control"
                               value="{{ request('search') }}" placeholder="Reference or database...">
                    </div>
                    <div class="bk-field">
                        <label for="bkStatus">Backup Status</label>
                        <select name="status" id="bkStatus" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="success" @selected(request('status') === 'success')>Successful</option>
                            <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                        </select>
                    </div>
                    <div class="bk-field">
                        <label for="bkType">Backup Type</label>
                        <select name="backup_type" id="bkType" class="form-control">
                            <option value="">All Types</option>
                            <option value="manual" @selected(request('backup_type') === 'manual')>Manual</option>
                            <option value="safety" @selected(request('backup_type') === 'safety')>Safety</option>
                            <option value="pre_restore" @selected(request('backup_type') === 'pre_restore')>Pre-Restore</option>
                        </select>
                    </div>
                    <div class="bk-field">
                        <label for="bkFrom">From Date</label>
                        <input type="date" name="from_date" id="bkFrom" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="bk-field">
                        <label for="bkTo">To Date</label>
                        <input type="date" name="to_date" id="bkTo" class="form-control" value="{{ request('to_date') }}">
                    </div>
                </div>
                <div class="bk-filter-actions">
                    <a href="{{ route('super-admin.backups.index') }}" class="bk-btn">
                        <i class="fas fa-rotate-left"></i> Reset Filters
                    </a>
                    <button type="submit" class="bk-btn bk-btn-primary">
                        <i class="fas fa-magnifying-glass"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- REPOSITORY TABLE --}}
    <div class="bk-panel">
        <div class="bk-panel-header">
            <div class="bk-panel-heading">
                <div class="bk-panel-heading-icon"><i class="fas fa-server"></i></div>
                <div>
                    <h5>Backup Repository</h5>
                    <p>
                        @if($selectedCompany)
                            Company-wise backup history for {{ $selectedCompany->company_name }}.
                        @else
                            Backup history across all registered companies.
                        @endif
                    </p>
                </div>
            </div>
            <span class="bk-record-count">{{ number_format($backups->total()) }} Records</span>
        </div>

        <form method="POST" action="{{ route('super-admin.backups.bulk-download') }}" id="bulkDownloadForm">
            @csrf
            <div class="bk-bulk-toolbar">
                <div class="bk-bulk-help">
                    <i class="fas fa-circle-info"></i>
                    Select successful backups to download them in one ZIP archive.
                </div>
                <button type="submit" class="bk-btn bk-btn-primary" id="bulkDownloadButton" disabled>
                    <i class="fas fa-file-zipper"></i> Download Selected ZIP
                </button>
            </div>

            <div class="bk-table-wrap">
                <table class="bk-table">
                    <thead>
                        <tr>
                            <th style="width:45px"><input type="checkbox" class="bk-check" id="selectAllBackups"></th>
                            <th>Company</th>
                            <th>Backup Reference</th>
                            <th>Database</th>
                            <th>Backup Type</th>
                            <th>Created At</th>
                            <th>File Size</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                            <tr>
                                <td>
                                    @if($backup->status === 'success')
                                        <input type="checkbox" class="bk-check backup-checkbox"
                                               name="backup_ids[]" value="{{ $backup->id }}">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>
                                    <span class="bk-company">{{ $backup->company->company_name ?? 'Unknown Company' }}</span>
                                    <span class="bk-subtext">{{ $backup->company->company_code ?? '—' }}</span>
                                </td>
                                <td>
                                    <span class="bk-reference">{{ $backup->backup_reference }}</span>
                                    <span class="bk-subtext">{{ $backup->file_name }}</span>
                                </td>
                                <td>{{ $backup->database_name }}</td>
                                <td><span class="bk-type">{{ ucfirst(str_replace('_', ' ', $backup->backup_type)) }}</span></td>
                                <td>
                                    {{ $backup->started_at?->format('d M Y') ?? '—' }}
                                    <span class="bk-subtext">{{ $backup->started_at?->format('h:i A') ?? '' }}</span>
                                </td>
                                <td>{{ number_format(($backup->file_size ?? 0) / 1024, 2) }} KB</td>
                                <td><span class="bk-status {{ $backup->status }}">{{ str_replace('_', ' ', $backup->status) }}</span></td>
                                <td>
                                    @if($backup->status === 'success')
                                        <div style="display:flex;gap:7px;flex-wrap:wrap">
                                            <a href="{{ route('super-admin.backups.download', $backup) }}" class="bk-download">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                            <button type="button" class="bk-btn bk-btn-primary open-restore-modal"
                                                    data-backup-id="{{ $backup->id }}"
                                                    data-backup-reference="{{ $backup->backup_reference }}"
                                                    data-company="{{ $backup->company->company_name ?? 'Unknown Company' }}"
                                                    data-database="{{ $backup->database_name }}">
                                                <i class="fas fa-rotate"></i> Restore
                                            </button>
                                        </div>
                                    @else
                                        <span style="color:#A0AAB6">Unavailable</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="bk-empty">
                                        <div class="bk-empty-icon"><i class="fas fa-database"></i></div>
                                        <h6>No Backup Records Found</h6>
                                        <p>No records match your current filters. Create a company backup to populate the repository.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
        <div class="bk-pagination">{{ $backups->links() }}</div>
    </div>
</div>

{{-- CREATE BACKUP MODAL --}}
<div class="bk-modal" id="createBackupModal" aria-hidden="true">
    <div class="bk-modal-dialog">
        <div class="bk-modal-content">
            <div class="bk-modal-header">
                <h5><i class="fas fa-database" style="margin-right:8px"></i> Create Company Backup</h5>
                <button type="button" class="bk-modal-close" id="closeBackupModal">&times;</button>
            </div>
            <form method="POST" action="{{ route('super-admin.backups.store') }}">
                @csrf
                <div class="bk-modal-body">
                    <div class="bk-field">
                        <label for="backupCompany">Company</label>
                        <select name="company_id" id="backupCompany" class="form-control" required>
                            <option value="">Choose a company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    @selected((string)request('company') === (string)$company->id)
                                    {{ $company->status !== 'active' ? 'disabled' : '' }}>
                                    {{ $company->company_name }} ({{ $company->company_code }})
                                    {{ $company->status !== 'active' ? '- Inactive' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="bk-modal-info">
                        <i class="fas fa-shield-halved"></i>
                        The selected company's database will be backed up independently in the central private repository.
                    </div>
                </div>
               <div class="bk-modal-footer" style="display:flex !important; justify-content:flex-end !important; align-items:center !important; gap:12px !important;">

    <button type="button"
            class="bk-btn"
            id="cancelBackupModal">
        Cancel
    </button>

    <button type="submit"
            id="submitCreateBackup"
            class="bk-btn bk-btn-primary"
            style="display:inline-flex !important; visibility:visible !important; opacity:1 !important; background:#0F3A4A !important; border:1px solid #0F3A4A !important; color:#FFFFFF !important; min-height:42px !important; padding:0 18px !important; align-items:center !important; justify-content:center !important; gap:8px !important;">
        <i class="fas fa-database"></i>
        Create Backup
    </button>

</div>
            </form>
        </div>
    </div>
</div>

{{-- RESTORE PASSWORD MODAL --}}
<div class="bk-modal" id="restorePasswordModal" aria-hidden="true">
    <div class="bk-modal-dialog">
        <div class="bk-modal-content">
            <div class="bk-modal-header">
                <h5><i class="fas fa-shield-halved" style="margin-right:8px"></i> Verify Super Admin Password</h5>
                <button type="button" class="bk-modal-close" id="closeRestorePasswordModal">&times;</button>
            </div>
            <form id="restorePasswordForm">
                @csrf
                <div class="bk-modal-body">
                    <p style="font-size:13px;color:#4A6A75;margin-bottom:16px">
                        Enter your current Super Admin login password to authorize restoration.
                    </p>
                    <div class="bk-field">
                        <label for="restorePassword">Super Admin Password</label>
                        <input type="password" id="restorePassword" class="form-control"
                               autocomplete="current-password" placeholder="Enter your login password" required>
                    </div>
                    <div id="restorePasswordError" class="bk-alert bk-alert-danger" style="display:none"></div>
                    <div class="bk-modal-info">
                        <i class="fas fa-circle-info"></i>
                        Password verification is required before the backup ZIP can be uploaded.
                    </div>
                </div>
                <div class="bk-modal-footer">
                    <button type="button" class="bk-btn" id="cancelRestorePasswordModal">Cancel</button>
                    <button type="submit" class="bk-btn bk-btn-primary" id="verifyRestorePasswordButton">
                        <i class="fas fa-lock"></i> Verify Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- UPLOAD BACKUP ZIP MODAL --}}
<div class="bk-modal" id="restoreUploadModal" aria-hidden="true">
    <div class="bk-modal-dialog">
        <div class="bk-modal-content">
            <div class="bk-modal-header">
                <h5><i class="fas fa-file-zipper" style="margin-right:8px"></i> Upload Backup & Restore</h5>
                <button type="button" class="bk-modal-close" id="closeRestoreUploadModal">&times;</button>
            </div>
            <form id="restoreUploadForm" enctype="multipart/form-data">
                @csrf
                <div class="bk-modal-body">
                    <div style="padding:13px 14px;background:var(--mist);border:1px solid #D0E4EA;border-radius:9px;margin-bottom:16px">
                        <div style="font-size:10px;color:var(--muted);font-weight:800;letter-spacing:.4px;text-transform:uppercase">Selected Backup</div>
                        <strong id="restoreSelectedReference" style="display:block;color:var(--teal-dark);margin-top:6px;font-size:14px"></strong>
                        <span id="restoreSelectedCompany" style="display:block;color:#4A6A75;margin-top:5px;font-size:12px"></span>
                        <span id="restoreSelectedDatabase" style="display:block;color:#4A6A75;margin-top:3px;font-size:12px"></span>
                    </div>

                    <input type="hidden" id="restoreUploadBackupId">
                    <input type="hidden" id="restoreToken">

                    <div class="bk-field">
                        <label for="restoreBackupFile">Backup ZIP File</label>
                        <input type="file" id="restoreBackupFile" name="backup_file"
                               class="form-control" accept=".zip,application/zip" required>
                        <small style="display:block;margin-top:6px;color:var(--muted)">
                            Select the ZIP file downloaded from this backup record.
                        </small>
                    </div>

                    <div id="restoreUploadError" class="bk-alert bk-alert-danger" style="display:none"></div>
                    <div id="restoreUploadProgress" class="bk-progress">
                        <i class="fas fa-spinner fa-spin"></i>
                        Uploading and restoring database. Please do not close this page.
                    </div>

                    <div class="bk-modal-info">
                        <i class="fas fa-triangle-exclamation"></i>
                        Restoring replaces data in the selected company's database. A safety backup is created before the restore begins. Make sure you selected the correct company and ZIP file.
                    </div>
                </div>
                <div class="bk-modal-footer" style="display:flex !important; visibility:visible !important; opacity:1 !important; justify-content:flex-end !important; align-items:center !important; gap:12px !important; width:100% !important;">
                    <button type="button"
                            class="bk-btn"
                            id="cancelRestoreUploadModal"
                            style="display:inline-flex !important; visibility:visible !important; opacity:1 !important;">
                        Cancel
                    </button>

                    <button type="submit"
                            class="bk-btn bk-btn-primary"
                            id="restoreDatabaseButton"
                            style="display:inline-flex !important; visibility:visible !important; opacity:1 !important; position:relative !important; background:#0F3A4A !important; border:1px solid #0F3A4A !important; color:#FFFFFF !important; min-height:42px !important; padding:0 20px !important; align-items:center !important; justify-content:center !important; gap:8px !important; cursor:pointer !important;">
                        <i class="fas fa-rotate"></i> Restore
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || document.querySelector('input[name="_token"]')?.value
        || '';

    const routeVerifyPassword = @json(route('super-admin.backups.verify-password'));
    const routeVerifyBackupTemplate = @json(route('super-admin.backups.verify', ['backup' => '__BACKUP_ID__']));
    const routeRestoreTemplate = @json(route('super-admin.backups.restore', ['backup' => '__BACKUP_ID__']));

    const createModal = document.getElementById('createBackupModal');
    const passwordModal = document.getElementById('restorePasswordModal');
    const uploadModal = document.getElementById('restoreUploadModal');

    let selectedBackup = null;

    function openModal(modal) {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.bk-modal.is-open')) {
            document.body.style.overflow = '';
        }
    }

    function showMessage(message, type) {
        const box = document.getElementById('backupPageMessage');
        box.innerHTML = '';
        const alert = document.createElement('div');
        alert.className = 'bk-alert ' + (type === 'success' ? 'bk-alert-success' : 'bk-alert-danger');
        alert.textContent = message;
        box.appendChild(alert);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function postJson(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw new Error(result.message || 'The request could not be completed.');
        }
        return result;
    }

    // CREATE BACKUP MODAL
    document.getElementById('openCreateBackupModal').addEventListener('click', () => openModal(createModal));
    document.getElementById('closeBackupModal').addEventListener('click', () => closeModal(createModal));
    document.getElementById('cancelBackupModal').addEventListener('click', () => closeModal(createModal));

    // RESTORE FLOW
    document.querySelectorAll('.open-restore-modal').forEach(button => {
        button.addEventListener('click', async function () {
            selectedBackup = {
                id: this.dataset.backupId,
                reference: this.dataset.backupReference,
                company: this.dataset.company,
                database: this.dataset.database
            };

            const passwordError = document.getElementById('restorePasswordError');
            passwordError.style.display = 'none';

            const passwordInput = document.getElementById('restorePassword');
            passwordInput.value = '';

            const passwordButton = document.getElementById('verifyRestorePasswordButton');
            passwordButton.disabled = true;
            passwordButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking Backup...';

            openModal(passwordModal);

            try {
                const verifyUrl = routeVerifyBackupTemplate.replace('__BACKUP_ID__', encodeURIComponent(selectedBackup.id));
                await postJson(verifyUrl, {});
                passwordButton.disabled = false;
                passwordButton.innerHTML = '<i class="fas fa-lock"></i> Verify Password';
                passwordInput.focus();
            } catch (error) {
                closeModal(passwordModal);
                showMessage(error.message, 'error');
                passwordButton.disabled = false;
                passwordButton.innerHTML = '<i class="fas fa-lock"></i> Verify Password';
            }
        });
    });

    document.getElementById('restorePasswordForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        const errorBox = document.getElementById('restorePasswordError');
        const passwordButton = document.getElementById('verifyRestorePasswordButton');

        errorBox.style.display = 'none';
        passwordButton.disabled = true;
        passwordButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';

        try {
            const result = await postJson(routeVerifyPassword, {
                backup_id: selectedBackup.id,
                password: document.getElementById('restorePassword').value
            });

            const token = result.restore_token || result.token;
            if (!token) {
                throw new Error('Password verified, but the server did not return a restore authorization token.');
            }

            document.getElementById('restoreUploadBackupId').value = selectedBackup.id;
            document.getElementById('restoreToken').value = token;
            document.getElementById('restoreSelectedReference').textContent = selectedBackup.reference;
            document.getElementById('restoreSelectedCompany').textContent = 'Company: ' + selectedBackup.company;
            document.getElementById('restoreSelectedDatabase').textContent = 'Database: ' + selectedBackup.database;

            document.getElementById('restoreBackupFile').value = '';
            document.getElementById('restoreUploadError').style.display = 'none';

            closeModal(passwordModal);
            openModal(uploadModal);
        } catch (error) {
            errorBox.textContent = error.message;
            errorBox.style.display = 'flex';
        } finally {
            passwordButton.disabled = false;
            passwordButton.innerHTML = '<i class="fas fa-lock"></i> Verify Password';
        }
    });

    document.getElementById('closeRestorePasswordModal').addEventListener('click', () => closeModal(passwordModal));
    document.getElementById('cancelRestorePasswordModal').addEventListener('click', () => closeModal(passwordModal));

    document.getElementById('restoreUploadForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        const fileInput = document.getElementById('restoreBackupFile');
        const errorBox = document.getElementById('restoreUploadError');
        const restoreButton = document.getElementById('restoreDatabaseButton');
        const progress = document.getElementById('restoreUploadProgress');

        errorBox.style.display = 'none';

        if (!fileInput.files.length) {
            errorBox.textContent = 'Please select the backup ZIP file.';
            errorBox.style.display = 'flex';
            return;
        }

        const file = fileInput.files[0];
        if (!file.name.toLowerCase().endsWith('.zip')) {
            errorBox.textContent = 'Please select a ZIP backup file.';
            errorBox.style.display = 'flex';
            return;
        }

        const confirmed = window.confirm(
            'You are about to restore company "' + selectedBackup.company +
            '" using backup "' + selectedBackup.reference +
            '". The selected company database will be overwritten. Continue?'
        );
        if (!confirmed) return;

        restoreButton.disabled = true;
        restoreButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Restoring...';
        progress.classList.add('show');

        try {
            const formData = new FormData();
            formData.append('backup_file', file);
            formData.append('restore_token', document.getElementById('restoreToken').value);
            formData.append('_token', csrf);

            const restoreUrl = routeRestoreTemplate.replace('__BACKUP_ID__', encodeURIComponent(selectedBackup.id));

            const response = await fetch(restoreUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const result = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(result.message || 'The database restore failed.');
            }

            closeModal(uploadModal);
            showMessage(result.message || 'Database restored successfully.', 'success');
            setTimeout(() => window.location.reload(), 1800);
        } catch (error) {
            errorBox.textContent = error.message + ' For security, start the Restore process again before retrying.';
            errorBox.style.display = 'flex';
            document.getElementById('restoreToken').value = '';
        } finally {
            restoreButton.disabled = false;
            restoreButton.innerHTML = '<i class="fas fa-rotate"></i> Restore';
            progress.classList.remove('show');
        }
    });

    document.getElementById('closeRestoreUploadModal').addEventListener('click', () => {
        document.getElementById('restoreToken').value = '';
        closeModal(uploadModal);
    });
    document.getElementById('cancelRestoreUploadModal').addEventListener('click', () => {
        document.getElementById('restoreToken').value = '';
        closeModal(uploadModal);
    });

    // BULK DOWNLOAD
    const selectAll = document.getElementById('selectAllBackups');
    const checkboxes = Array.from(document.querySelectorAll('.backup-checkbox'));
    const downloadButton = document.getElementById('bulkDownloadButton');

    function updateSelection() {
        const selected = checkboxes.filter(item => item.checked).length;
        const total = checkboxes.length;
        downloadButton.disabled = selected === 0;
        downloadButton.innerHTML = '<i class="fas fa-file-zipper"></i> Download Selected ZIP (' + selected + ')';
        if (selectAll) {
            selectAll.checked = total > 0 && selected === total;
            selectAll.indeterminate = selected > 0 && selected < total;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(item => item.checked = selectAll.checked);
            updateSelection();
        });
    }

    checkboxes.forEach(item => item.addEventListener('change', updateSelection));

    document.getElementById('bulkDownloadForm').addEventListener('submit', function (event) {
        if (!checkboxes.some(item => item.checked)) {
            event.preventDefault();
            alert('Please select at least one successful backup.');
        }
    });

    document.querySelectorAll('.bk-modal').forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                modal.querySelectorAll('input[type="password"]').forEach(input => input.value = '');
                closeModal(modal);
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.bk-modal.is-open').forEach(closeModal);
        }
    });

    updateSelection();
})();
</script>

@endsection