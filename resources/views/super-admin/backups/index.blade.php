
@extends('super-admin.layouts.app')

@section('title', 'Backup & Recovery')
@section('page-heading', 'Backup & Recovery')
@section('page-description', 'Centralized backup administration and company database protection.')

@section('content')

<style>
.backup-page {
    --navy:#12294A;
    --blue:#24507F;
    --primary:#3F73AD;
    --light:#EEF4FB;
    --line:#E3EAF2;
    --muted:#718198;
    --text:#30445D;
    --green:#23865B;
    --red:#C34B4B;
    font-family:'DM Sans',sans-serif;
    color:var(--text);
    font-size:13px;
}
.backup-page * { box-sizing:border-box; }
.bk-intro {
    display:flex;justify-content:space-between;align-items:center;gap:20px;
    padding:23px 25px;margin-bottom:20px;
    border:1px solid #DCE6F1;border-radius:13px;
    background:linear-gradient(110deg,#fff,#F2F7FD);
}
.bk-intro-main {display:flex;align-items:center;gap:16px}
.bk-intro-icon {
    width:53px;height:53px;flex:0 0 53px;display:grid;place-items:center;
    border-radius:13px;background:var(--navy);color:#fff;font-size:21px;
}
.bk-intro h3 {margin:0 0 5px;color:var(--navy);font-family:'Outfit',sans-serif;font-size:20px;font-weight:700}
.bk-intro p {margin:0;color:var(--muted);font-size:12px;line-height:1.6}
.bk-primary-btn,.bk-btn,.bk-download {
    display:inline-flex;justify-content:center;align-items:center;gap:8px;
    border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;text-decoration:none;
}
.bk-primary-btn {
    min-height:40px;padding:10px 16px;border:1px solid var(--navy);
    background:var(--navy);color:#fff;
}
.bk-primary-btn:hover,.bk-btn-primary:hover {background:var(--blue);color:#fff}
.bk-section-heading {display:flex;justify-content:space-between;align-items:center;margin:23px 0 12px}
.bk-section-heading h5 {margin:0;color:var(--navy);font-family:'Outfit',sans-serif;font-size:15px;font-weight:700}
.bk-section-heading p {margin:4px 0 0;color:var(--muted);font-size:11px}
.bk-summary {display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
.bk-summary-card {padding:17px 18px;background:#fff;border:1px solid var(--line);border-radius:10px}
.bk-summary-top {display:flex;justify-content:space-between;align-items:center;gap:10px}
.bk-summary-label {color:var(--muted);font-size:11px;font-weight:600}
.bk-summary-icon {width:32px;height:32px;display:grid;place-items:center;border-radius:8px;background:var(--light);color:var(--blue)}
.bk-summary-value {display:block;margin-top:13px;color:var(--navy);font-family:'Outfit',sans-serif;font-size:25px;font-weight:700}
.bk-summary-note {display:block;margin-top:6px;color:#8A98A9;font-size:10px}
.bk-panel {margin-bottom:17px;overflow:hidden;background:#fff;border:1px solid var(--line);border-radius:10px}
.bk-panel-header {display:flex;justify-content:space-between;align-items:center;gap:14px;padding:16px 19px;border-bottom:1px solid var(--line)}
.bk-panel-heading {display:flex;align-items:center;gap:11px}
.bk-panel-heading-icon {width:34px;height:34px;display:grid;place-items:center;border-radius:8px;background:var(--light);color:var(--blue)}
.bk-panel-header h5 {margin:0;color:var(--navy);font-family:'Outfit',sans-serif;font-size:14px;font-weight:700}
.bk-panel-header p {margin:3px 0 0;color:var(--muted);font-size:10.5px}
.bk-panel-body {padding:19px}
.bk-filter-grid {display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px}
.bk-field {min-width:0}
.bk-field label {display:block;margin-bottom:7px;color:#42556E;font-size:11px;font-weight:700}
.bk-field .form-control {
    width:100%;height:39px;padding:7px 10px;border:1px solid #D9E2ED;
    border-radius:6px;background:#fff;color:var(--text);font-size:11.5px;
}
.bk-field .form-control:focus {border-color:var(--primary);outline:none;box-shadow:0 0 0 3px rgba(63,115,173,.10)}
.bk-filter-actions {display:flex;justify-content:flex-end;gap:8px;margin-top:17px;padding-top:15px;border-top:1px solid #EDF1F6}
.bk-btn {min-height:36px;padding:8px 13px;border:1px solid #DCE5EF;background:#fff;color:var(--blue)}
.bk-btn-primary {background:var(--navy);border-color:var(--navy);color:#fff}
.bk-btn:disabled {opacity:.5;cursor:not-allowed}
.bk-record-count {padding:6px 10px;border-radius:5px;background:var(--light);color:var(--blue);font-size:10px;font-weight:700}
.bk-bulk-toolbar {display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:13px 19px;background:#FAFCFE;border-bottom:1px solid var(--line)}
.bk-bulk-help {display:flex;align-items:center;gap:8px;color:var(--muted);font-size:11px}
.bk-table-wrap {width:100%;overflow-x:auto}
.bk-table {width:100%;min-width:1080px;border-collapse:collapse}
.bk-table thead th {padding:12px 13px;background:#F5F8FC;border-bottom:1px solid var(--line);color:var(--muted);font-size:9.5px;font-weight:800;letter-spacing:.5px;text-align:left;text-transform:uppercase;white-space:nowrap}
.bk-table tbody td {padding:14px 13px;border-bottom:1px solid #EDF1F6;color:#455A72;font-size:11.5px;vertical-align:middle}
.bk-table tbody tr:last-child td {border-bottom:0}
.bk-table tbody tr:hover {background:#F8FBFF}
.bk-check {width:15px;height:15px;accent-color:var(--blue);cursor:pointer}
.bk-company {display:block;color:var(--navy);font-size:12px;font-weight:700}
.bk-subtext {display:block;margin-top:4px;color:#8A98A9;font-size:10px}
.bk-reference {color:var(--blue);font-size:10.5px;font-weight:800}
.bk-type {display:inline-block;padding:5px 8px;border:1px solid var(--line);border-radius:5px;background:#F7F9FC;color:#53677E;font-size:9.5px;font-weight:700}
.bk-status {display:inline-flex;align-items:center;gap:6px;padding:5px 8px;border-radius:5px;font-size:9px;font-weight:800;text-transform:uppercase;white-space:nowrap}
.bk-status:before {width:6px;height:6px;border-radius:50%;background:currentColor;content:''}
.bk-status.success {background:#EAF6EF;color:var(--green)}
.bk-status.failed {background:#FFF0F0;color:var(--red)}
.bk-status.in_progress {background:#FFF5E5;color:#A96D13}
.bk-download {padding:7px 10px;border:1px solid #D7E4F1;background:var(--light);color:var(--blue)}
.bk-empty {padding:45px 20px;text-align:center}
.bk-empty-icon {width:55px;height:55px;display:grid;place-items:center;margin:0 auto 13px;border-radius:13px;background:var(--light);color:#7096BE;font-size:22px}
.bk-empty h6 {margin:0 0 6px;color:var(--navy);font-family:'Outfit',sans-serif;font-size:15px}
.bk-empty p {margin:0;color:var(--muted);font-size:11px}
.bk-pagination {padding:13px 19px;border-top:1px solid var(--line)}
.bk-pagination nav {display:flex;justify-content:flex-end}
.bk-alert {display:flex;align-items:flex-start;gap:10px;padding:12px 15px;margin-bottom:15px;border:1px solid transparent;border-radius:7px;font-size:12px}
.bk-alert-success {background:#EFF9F3;border-color:#D4ECDD;color:#237A50}
.bk-alert-danger {background:#FFF3F3;border-color:#F2D7D7;color:#B93F3F}

/* Modal */
.bk-modal {
    display:none;position:fixed;inset:0;z-index:99999;width:100%;height:100%;
    padding:20px;overflow-y:auto;background:rgba(10,25,45,.65);
    align-items:center;justify-content:center;
}
.bk-modal.is-open {display:flex}
.bk-modal-dialog {width:100%;max-width:520px;margin:auto}
.bk-modal-content {overflow:hidden;background:#fff;border:1px solid #DCE5EF;border-radius:12px;box-shadow:0 20px 60px rgba(18,41,74,.25)}
.bk-modal-header {display:flex;align-items:center;justify-content:space-between;padding:18px 21px;background:var(--navy);color:#fff}
.bk-modal-header h5 {margin:0;font-family:'Outfit',sans-serif;font-size:16px;font-weight:700}
.bk-modal-close {width:32px;height:32px;border:0;border-radius:6px;background:rgba(255,255,255,.12);color:#fff;font-size:20px;cursor:pointer}
.bk-modal-body {padding:22px}
.bk-modal-footer {display:flex;justify-content:flex-end;gap:9px;padding:14px 21px;background:#F8FAFD;border-top:1px solid var(--line)}
.bk-modal-info {display:flex;align-items:flex-start;gap:10px;padding:12px;margin-top:16px;border:1px solid #DCE8F4;border-radius:7px;background:#F1F6FC;color:#526D8B;font-size:11px;line-height:1.6}
.bk-modal .bk-field {margin-bottom:14px}
.bk-progress {display:none;margin-top:12px;color:var(--blue);font-size:11px}
.bk-progress.show {display:block}
@media(max-width:1100px) {
    .bk-filter-grid {grid-template-columns:repeat(3,minmax(0,1fr))}
    .bk-summary {grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:767px) {
    .bk-intro {align-items:flex-start;flex-direction:column}
    .bk-intro .bk-primary-btn {width:100%}
    .bk-filter-grid {grid-template-columns:repeat(2,minmax(0,1fr))}
    .bk-panel-header,.bk-panel-body {padding:14px}
}
@media(max-width:480px) {
    .bk-filter-grid {grid-template-columns:1fr}
    .bk-filter-actions {flex-direction:column-reverse}
    .bk-filter-actions .bk-btn {width:100%}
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
                <div><h5>Search & Filters</h5><p>Refine the backup repository records.</p></div>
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
                <h5><i class="fas fa-database mr-2"></i> Create Company Backup</h5>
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
                <div class="bk-modal-footer">
                    <button type="button" class="bk-btn" id="cancelBackupModal">Cancel</button>
                    <button type="submit" class="bk-btn bk-btn-primary">
                        <i class="fas fa-database"></i> Create Backup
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
                <h5><i class="fas fa-shield-halved mr-2"></i> Verify Super Admin Password</h5>
                <button type="button" class="bk-modal-close" id="closeRestorePasswordModal">&times;</button>
            </div>
            <form id="restorePasswordForm">
                @csrf
                <div class="bk-modal-body">
                    <p style="font-size:12px;color:#52677F;margin-bottom:15px">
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
                <h5><i class="fas fa-file-zipper mr-2"></i> Upload Backup & Restore</h5>
                <button type="button" class="bk-modal-close" id="closeRestoreUploadModal">&times;</button>
            </div>
            <form id="restoreUploadForm" enctype="multipart/form-data">
                @csrf
                <div class="bk-modal-body">
                    <div style="padding:12px;background:#F1F6FC;border:1px solid #DCE8F4;border-radius:7px;margin-bottom:16px">
                        <div style="font-size:10px;color:#718198;font-weight:700">SELECTED BACKUP</div>
                        <strong id="restoreSelectedReference" style="display:block;color:#12294A;margin-top:5px"></strong>
                        <span id="restoreSelectedCompany" style="display:block;color:#526D8B;margin-top:5px;font-size:11px"></span>
                        <span id="restoreSelectedDatabase" style="display:block;color:#526D8B;margin-top:3px;font-size:11px"></span>
                    </div>

                    <input type="hidden" id="restoreUploadBackupId">
                    <input type="hidden" id="restoreToken">

                    <div class="bk-field">
                        <label for="restoreBackupFile">Backup ZIP File</label>
                        <input type="file" id="restoreBackupFile" name="backup_file"
                               class="form-control" accept=".zip,application/zip" required>
                        <small style="display:block;margin-top:6px;color:#718198">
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
                <div class="bk-modal-footer">
                    <button type="button" class="bk-btn" id="cancelRestoreUploadModal">Cancel</button>
                    <button type="submit" class="bk-btn bk-btn-primary" id="restoreDatabaseButton">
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

    // RESTORE: CLICK -> VERIFY BACKUP -> PASSWORD -> UPLOAD ZIP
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

    // VERIFY SUPER ADMIN PASSWORD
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
                throw new Error('Password verified, but the server did not return a restore authorization token. Check the controller response.');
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

    // UPLOAD ZIP AND RESTORE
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

            const restoreUrl = routeRestoreTemplate.replace(
                '__BACKUP_ID__',
                encodeURIComponent(selectedBackup.id)
            );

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

            // Refresh repository after the server has returned success.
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

    // BULK DOWNLOAD CHECKBOXES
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

    // Close modals by clicking outside or pressing Escape.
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
