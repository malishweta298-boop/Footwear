
@extends('layouts.admin')

@section('title', 'Backup Management')

@section('content')

@php
    $successCount = \App\Models\Backup::where('status', 'success')->count();
    $failedCount = \App\Models\Backup::where('status', 'failed')->count();
    $latestCompleted = \App\Models\Backup::latest()->value('completed_at');
    $storageMb = \App\Models\Backup::where('status', 'success')->sum('file_size') / 1048576;
@endphp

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

    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px;
        border-radius:50%; background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px;
        border-radius:50%; background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }

    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em;
        text-transform:uppercase; color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em;
        font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .zap-ui .zap-hero-actions form { margin:0; }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }

    .zap-ui .zap-btn.is-danger {
        background:var(--bad); color:#fff;
        box-shadow:0 10px 20px -14px rgba(192,82,79,.8);
    }

    .zap-ui .zap-btn.is-danger:hover { background:#A9413F; color:#fff; }
    .zap-ui .zap-btn:disabled { opacity:.45; cursor:not-allowed; transform:none; box-shadow:none; }

    .zap-ui .zap-actions { display:flex; align-items:center; gap:6px; flex-wrap:nowrap; }
    .zap-ui .zap-actions form { margin:0; display:inline-flex; }

    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center;
        border:1px solid transparent; border-radius:11px; font-size:13px; cursor:pointer; padding:0;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }

    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-icon-btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
    .zap-ui .zap-icon-btn.is-view { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-icon-btn.is-view:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-icon-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-icon-btn.is-delete { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-icon-btn.is-delete:hover { background:var(--bad); color:#fff; }

    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert ul { font-weight:500; }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }

    .zap-ui .card-title, .zap-ui .card-header h5 {
        margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700;
        color:var(--navy); display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }

    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }
    .zap-ui .zap-section { margin-bottom:1.3rem; }

    .zap-ui .zap-toolbar {
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
    }

    .zap-ui .zap-head-sub {
        display:block; margin-top:2px; font-family:var(--f-body);
        font-size:12.5px; font-weight:500; color:var(--muted);
    }

    .zap-ui .zap-count-pill {
        padding:6px 14px; border-radius:999px; background:var(--sky-lt);
        color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-kpi { height:100%; border-radius:24px; }
    .zap-ui .zap-kpi .card-body {
        display:flex; align-items:flex-start; justify-content:space-between; gap:12px; padding:20px 22px;
    }

    .zap-ui .zap-kpi-label {
        margin:0 0 6px; font-size:11.5px; font-weight:700;
        letter-spacing:.08em; text-transform:uppercase; color:var(--muted);
    }

    .zap-ui .zap-kpi-value {
        margin:0; font-family:var(--f-head); font-size:1.55rem;
        font-weight:700; letter-spacing:-.01em; color:var(--navy); line-height:1.15;
    }

    .zap-ui .zap-kpi-value.is-ok { color:var(--ok); }
    .zap-ui .zap-kpi-value.is-bad { color:var(--bad); }
    .zap-ui .zap-kpi-value.is-small { font-size:1.02rem; line-height:1.35; }
    .zap-ui .zap-kpi-value small { font-family:var(--f-body); font-size:.8rem; font-weight:600; color:var(--muted); }

    .zap-ui .zap-kpi-ico {
        width:42px; height:42px; flex:none; display:grid; place-items:center;
        border-radius:14px; background:var(--sky-lt); color:var(--blue); font-size:1rem;
    }

    .zap-ui .zap-kpi-ico.is-ok { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-kpi-ico.is-bad { background:var(--bad-soft); color:var(--bad); }

    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }

    .zap-ui .form-control, .zap-ui .form-select {
        min-height:42px; padding:10px 14px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }

    .zap-ui .form-control:focus, .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .form-control:disabled, .zap-ui .form-select:disabled {
        background-color:#F5F8FC; color:var(--muted); opacity:1; cursor:not-allowed;
    }

    .zap-ui .help-text { display:block; margin-top:6px; font-size:12px; color:var(--muted); }

    .zap-ui .table {
        --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2);
    }

    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line);
        color:var(--muted); font-size:11.5px; font-weight:700;
        letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }

    .zap-ui .table td {
        padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle; font-size:14px;
    }

    .zap-ui .table tbody tr:last-child td { border-bottom:0; }

    .zap-ui .table > tbody > tr > td,
    .zap-ui .table > tbody > tr > th { color:var(--navy-2); }

    .zap-ui .table-hover > tbody > tr:hover > td,
    .zap-ui .table-hover > tbody > tr:hover > th {
        color:var(--navy-2) !important; background-color:var(--mist) !important;
        --bs-table-color-state:var(--navy-2); --bs-table-bg-state:var(--mist);
    }

    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code {
        display:inline-block; padding:2px 10px; border-radius:8px;
        background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700;
    }

    .zap-ui .zap-badge {
        display:inline-flex; align-items:center; gap:6px; padding:4px 12px;
        border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-badge.has-dot::before {
        content:""; width:6px; height:6px; border-radius:50%; background:currentColor;
    }

    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-warn { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }

    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-empty h6 { font-family:var(--f-head); font-weight:700; color:var(--navy); font-size:1.05rem; }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    /* Bulk selection */
    .zap-ui .zap-check {
        width:18px; height:18px; accent-color:var(--blue); cursor:pointer;
        vertical-align:middle;
    }

    .zap-ui .zap-select-cell { width:48px; text-align:center; }
    .zap-ui .zap-bulk-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .zap-ui .zap-selected-count { color:var(--muted); font-size:12px; font-weight:600; }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-icon-btn { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-icon-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-backups">

    {{-- PAGE HEADER --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-database"></i></div>
            <div>
                <p class="zap-crumb">System</p>
                <h3 class="zap-page-title">Backup Management</h3>
                <p class="zap-page-sub">Manage database backups, automatic schedules and restoration.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <form action="{{ route('backups.store') }}" method="POST">
                @csrf
                <button type="submit" class="zap-btn is-primary">
                    <i class="fas fa-plus"></i> Create New Backup
                </button>
            </form>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- OVERVIEW CARDS --}}
    <div class="row g-3 zap-section">

        <div class="col-xl col-md-4 col-6">
            <div class="card zap-kpi"><div class="card-body">
                <div>
                    <p class="zap-kpi-label">Total Backups</p>
                    <h3 class="zap-kpi-value">{{ $backups->total() }}</h3>
                </div>
                <span class="zap-kpi-ico"><i class="fas fa-layer-group"></i></span>
            </div></div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="card zap-kpi"><div class="card-body">
                <div>
                    <p class="zap-kpi-label">Successful</p>
                    <h3 class="zap-kpi-value is-ok">{{ $successCount }}</h3>
                </div>
                <span class="zap-kpi-ico is-ok"><i class="fas fa-circle-check"></i></span>
            </div></div>
        </div>

        <div class="col-xl col-md-4 col-6">
            <div class="card zap-kpi"><div class="card-body">
                <div>
                    <p class="zap-kpi-label">Failed</p>
                    <h3 class="zap-kpi-value is-bad">{{ $failedCount }}</h3>
                </div>
                <span class="zap-kpi-ico is-bad"><i class="fas fa-circle-xmark"></i></span>
            </div></div>
        </div>

        <div class="col-xl col-md-6 col-6">
            <div class="card zap-kpi"><div class="card-body">
                <div>
                    <p class="zap-kpi-label">Latest Backup</p>
                    <h6 class="zap-kpi-value is-small">
                        {{ $latestCompleted ? \Carbon\Carbon::parse($latestCompleted)->format('d M Y, h:i A') : 'Not available' }}
                    </h6>
                </div>
                <span class="zap-kpi-ico"><i class="fas fa-clock-rotate-left"></i></span>
            </div></div>
        </div>

        <div class="col-xl col-md-6 col-12">
            <div class="card zap-kpi"><div class="card-body">
                <div>
                    <p class="zap-kpi-label">Storage Used</p>
                    <h3 class="zap-kpi-value">{{ number_format($storageMb, 2) }} <small>MB</small></h3>
                </div>
                <span class="zap-kpi-ico"><i class="fas fa-hard-drive"></i></span>
            </div></div>
        </div>

    </div>

    {{-- BACKUP HISTORY --}}
    <div class="card zap-section">

        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-clock-rotate-left"></i></span>
                    <span>
                        Backup History
                        <span class="zap-head-sub">All manual and automatic database backups.</span>
                    </span>
                </h5>

                <div class="zap-bulk-actions">
                    <form id="bulkDeleteForm"
                          action="{{ route('backups.bulk-destroy') }}"
                          method="POST"
                          onsubmit="return confirmBulkDelete()">
                        @csrf
                        @method('DELETE')

                        <button type="submit" id="bulkDeleteBtn" class="zap-btn is-danger" disabled>
                            <i class="fas fa-trash"></i> Delete Selected
                        </button>
                    </form>

                    <span id="selectedBackupCount" class="zap-selected-count">0 selected</span>
                    <span class="zap-count-pill">{{ $backups->total() }} total</span>
                </div>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="zap-select-cell">
                            <input type="checkbox" id="selectAllBackups" class="zap-check" title="Select all backups on this page" aria-label="Select all backups">
                        </th>
                        <th>Backup ID</th>
                        <th>Backup Name</th>
                        <th>Type</th>
                        <th>Date &amp; Time</th>
                        <th>File Size</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th style="min-width: 130px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($backups as $backup)
                        <tr>
                            <td class="zap-select-cell">
                                @if($backup->status !== 'in_progress')
                                    <input type="checkbox"
                                           class="backup-checkbox zap-check"
                                           name="backup_ids[]"
                                           value="{{ $backup->id }}"
                                           form="bulkDeleteForm"
                                           aria-label="Select backup {{ $backup->id }}">
                                @else
                                    <span title="Cannot delete a backup in progress">—</span>
                                @endif
                            </td>

                            <td><span class="zap-code">#{{ $backup->id }}</span></td>
                            <td><span class="zap-strong">{{ $backup->backup_name }}</span></td>
                            <td><span class="zap-badge is-info">{{ ucfirst($backup->backup_type) }}</span></td>

                            <td class="text-nowrap">
                                {{ $backup->started_at?->format('d M Y, h:i A') ?? '-' }}
                            </td>

                            <td class="text-nowrap">
                                {{ number_format($backup->file_size / 1048576, 2) }} MB
                            </td>

                            <td>{{ $backup->creator?->name ?? 'System' }}</td>

                            <td>
                                @if($backup->status === 'success')
                                    <span class="zap-badge has-dot is-active">Success</span>
                                @elseif($backup->status === 'failed')
                                    <span class="zap-badge has-dot is-inactive">Failed</span>
                                @else
                                    <span class="zap-badge has-dot is-warn">In Progress</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                  @if($backup->status === 'success')
    <a href="{{ route('backups.download', $backup) }}"
       class="zap-icon-btn is-view" title="Download">
        <i class="fas fa-download"></i>
    </a>

    <form action="{{ route('backups.restore', $backup) }}"
          method="POST"
          onsubmit="return confirmRestorePassword(this)">
        @csrf
        <input type="hidden" name="password">

        <button type="submit"
                class="zap-icon-btn is-edit"
                title="Restore">
            <i class="fas fa-rotate-left"></i>
        </button>
    </form>
@endif

                                    @if($backup->status === 'failed')
                                        <button type="button"
                                                class="zap-icon-btn is-edit"
                                                title="Error details"
                                                onclick="alert(@js($backup->error_message ?? 'No error details available.'))">
                                            <i class="fas fa-info-circle"></i>
                                        </button>
                                    @endif

                                    <form action="{{ route('backups.destroy', $backup) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this backup permanently?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="zap-icon-btn is-delete" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-database big"></i>
                                <h6>No backups created yet</h6>
                                <p class="mb-0">Click Create New Backup to create your first backup.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($backups->hasPages())
            <div class="zap-table-foot">
                {{ $backups->links() }}
            </div>
        @endif

    </div>

    {{-- AUTOMATIC BACKUP SETTINGS --}}
    <div class="card">

        <div class="card-header">
            <h5 class="card-title mb-0">
                <span class="zap-title-ico"><i class="fas fa-clock"></i></span>
                <span>
                    Automatic Backup Settings
                    <span class="zap-head-sub">Configure the daily automatic database backup schedule.</span>
                </span>
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('backups.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-4">
                        <label class="form-label">Automatic Backup</label>
                        <select name="automatic_backup_enabled" class="form-select" required>
                            <option value="1" {{ $settings?->automatic_backup_enabled ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ !$settings?->automatic_backup_enabled ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Backup Frequency</label>
                        <input type="text" class="form-control" value="Daily" disabled>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Backup Time</label>
                        <input type="time" name="backup_time" class="form-control"
                               value="{{ $settings?->backup_time ?? '02:00' }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Retention Period (Days)</label>
                        <input type="number" name="retention_days" class="form-control"
                               min="1" max="365" value="{{ $settings?->retention_days ?? 30 }}" required>
                        <small class="help-text">Backups older than this are removed automatically.</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Storage Location</label>
                        <input type="text" class="form-control" value="Private Server Storage" disabled>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-save"></i> Save Backup Settings
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
    function updateBulkDeleteState() {
        const checkboxes = document.querySelectorAll('.backup-checkbox');
        const checked = document.querySelectorAll('.backup-checkbox:checked');
        const selectAll = document.getElementById('selectAllBackups');
        const deleteButton = document.getElementById('bulkDeleteBtn');
        const selectedCount = document.getElementById('selectedBackupCount');

        if (!selectAll || !deleteButton || !selectedCount) return;

        deleteButton.disabled = checked.length === 0;
        selectedCount.textContent = checked.length + ' selected';

        selectAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
        selectAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAllBackups');

        selectAll?.addEventListener('change', function () {
            document.querySelectorAll('.backup-checkbox').forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });

            updateBulkDeleteState();
        });

        document.querySelectorAll('.backup-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', updateBulkDeleteState);
        });

        updateBulkDeleteState();
    });

    function confirmBulkDelete() {
        const count = document.querySelectorAll('.backup-checkbox:checked').length;

        if (count === 0) {
            alert('Please select at least one backup.');
            return false;
        }

        return confirm('Are you sure you want to permanently delete ' + count + ' selected backup(s)? This will also delete their backup files.');
    }

    function confirmRestorePassword(form) {
    const password = prompt('Enter your Backup Restore Password:');

    if (password === null || password.trim() === '') {
        return false;
    }

    form.querySelector('input[name="password"]').value = password;
    return confirm('Are you sure you want to continue with this restore?');
}
</script>

@endsection
