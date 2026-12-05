
@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.zap-ui {
    --navy:#12294A; --navy-2:#17375C; --royal:#24507F;
    --blue:#3F73AD; --sky:#8DB2DA; --sky-lt:#DCE8F4;
    --mist:#EEF4FB; --muted:#5F7592;
    --line:rgba(141,178,218,.35);
    --f-head:'Outfit',sans-serif; --f-body:'DM Sans',sans-serif;
    color:var(--navy-2); font-family:var(--f-body);
}
.zap-ui a { text-decoration:none; }
.zap-ui .zap-hero {
    display:flex; justify-content:space-between; align-items:center;
    flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem;
    margin-bottom:1.3rem; border-radius:28px;
    background:linear-gradient(135deg,#DCE8F4,#A9C5E6);
}
.zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
.zap-ui .zap-hero-ico {
    width:60px; height:60px; display:grid; place-items:center;
    border-radius:20px; background:#fff; color:var(--blue);
    font-size:1.5rem;
}
.zap-ui .zap-crumb {
    margin:0 0 4px; font-size:11px; font-weight:700;
    letter-spacing:.18em; text-transform:uppercase; color:var(--royal);
}
.zap-ui .zap-page-title {
    margin:0 0 3px; font-family:var(--f-head);
    font-size:clamp(1.4rem,2.3vw,1.9rem);
    font-weight:700; color:var(--navy);
}
.zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
.zap-ui .card {
    border:0; border-radius:24px; background:#fff;
    overflow:hidden; margin-bottom:1.3rem;
    box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
}
.zap-ui .card-header {
    padding:18px 24px; background:#fff;
    border-bottom:1px solid var(--line);
}
.zap-ui .card-header h5 {
    margin:0; font-family:var(--f-head);
    font-size:1.1rem; font-weight:700; color:var(--navy);
}
.zap-ui .card-body { padding:24px; }
.zap-ui .zap-title-ico {
    width:34px; height:34px; display:inline-grid;
    place-items:center; border-radius:11px;
    background:var(--sky-lt); color:var(--blue); margin-right:8px;
}
.zap-ui .form-label {
    font-size:12.5px; font-weight:700;
    color:var(--navy-2); margin-bottom:6px;
}
.zap-ui .form-control,.zap-ui .form-select {
    padding:10px 14px; border:1px solid var(--line);
    border-radius:12px; background:var(--mist);
    color:var(--navy-2); font-size:13px;
}
.zap-ui .form-control:focus,.zap-ui .form-select:focus {
    border-color:var(--blue); background:#fff;
    box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
}
.zap-ui .zap-filter {
    display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px; align-items:end;
}
.zap-ui .zap-btn {
    display:inline-flex; align-items:center; justify-content:center;
    gap:8px; padding:10px 20px; border:0; border-radius:999px;
    font:700 13px var(--f-body); cursor:pointer;
}
.zap-ui .zap-btn.is-primary {
    background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff;
}
.zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
.zap-ui .zap-count-pill {
    padding:6px 14px; border-radius:999px;
    background:var(--sky-lt); color:var(--royal);
    font-size:11.5px; font-weight:700;
}
.zap-ui .table {
    --bs-table-bg:transparent;
    --bs-table-hover-bg:var(--mist);
    color:var(--navy-2); margin:0;
}
.zap-ui .table thead th {
    padding:14px 16px; background:var(--mist);
    border-bottom:1px solid var(--line); color:var(--muted);
    font-size:11px; font-weight:700; letter-spacing:.07em;
    text-transform:uppercase; white-space:nowrap;
}
.zap-ui .table td {
    padding:15px 16px; border-bottom:1px solid rgba(141,178,218,.22);
    vertical-align:middle; font-size:13px; color:#17375C;
}
.zap-ui .zap-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:5px 11px; border-radius:999px;
    font-size:11px; font-weight:700; white-space:nowrap;
}
.zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
.zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }
.zap-ui .zap-description { min-width:190px; max-width:340px; white-space:normal; }
.zap-ui .zap-empty {
    padding:45px 20px!important; text-align:center; color:var(--muted);
}
.zap-ui .zap-empty i { display:block; font-size:34px; color:var(--sky); margin-bottom:12px; }
.zap-ui .zap-table-foot {
    padding:16px 24px; border-top:1px solid var(--line); background:var(--mist);
}
.zap-ui .pagination { margin:0; gap:4px; }
.zap-ui .page-link {
    border:0; border-radius:10px!important;
    background:#fff; color:var(--royal); font-weight:600;
}
.zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
.zap-ui .alert { border:0; border-radius:15px; }
@media(max-width:575px) {
    .zap-ui .zap-hero { padding:1.2rem; }
}
</style>

<div class="container-fluid zap-ui">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-history"></i>
            </div>
            <div>
                <p class="zap-crumb">System Monitoring</p>
                <h3 class="zap-page-title">Activity Logs</h3>
                <p class="zap-page-sub">Track user activities and important system changes.</p>
            </div>
        </div>

        <span class="zap-count-pill">
            {{ $logs->total() }} Recorded Activities
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Filters --}}
    <div class="card">
        <div class="card-header">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-filter"></i></span>
                Search & Filter Activities
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('activity-logs.index') }}">
                <div class="zap-filter">

                    <div>
                        <label class="form-label">Search</label>
                        <input type="text" name="search"
                               class="form-control"
                               placeholder="Search activity..."
                               value="{{ $validated['search'] ?? '' }}">
                    </div>

                    <div>
                        <label class="form-label">Module</label>
                        <select name="module" class="form-select">
                            <option value="">All Modules</option>
                            @foreach($modules as $module)
                                <option value="{{ $module }}"
                                    {{ ($validated['module'] ?? '') === $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Action</label>
                        <select name="action" class="form-select">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}"
                                    {{ ($validated['action'] ?? '') === $action ? 'selected' : '' }}>
                                    {{ $action }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">User ID</label>
                        <input type="number" name="user_id"
                               class="form-control" min="1"
                               placeholder="Enter user ID"
                               value="{{ $validated['user_id'] ?? '' }}">
                    </div>

                    @if(!auth()->user()->branch_id)
                        <div>
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}"
                                        {{ (string)($validated['branch_id'] ?? '') === (string)$branch->id ? 'selected' : '' }}>
                                        {{ $branch->branch_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date"
                               class="form-control"
                               value="{{ $validated['from_date'] ?? '' }}">
                    </div>

                    <div>
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date"
                               class="form-control"
                               value="{{ $validated['to_date'] ?? '' }}">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Apply
                        </button>
                        <a href="{{ route('activity-logs.index') }}"
                           class="zap-btn is-edit">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Activity table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-list"></i></span>
                Activity History
            </h5>
            <span class="zap-count-pill">{{ $logs->total() }} Total Records</span>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date & Time</th>
                        <th>User</th>
                        <th>Branch</th>
                        <th>Module</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $index => $log)
                        <tr>
                            <td>{{ $logs->firstItem() + $index }}</td>

                            <td class="text-nowrap">
                                <strong>{{ $log->created_at?->format('d M Y') }}</strong>
                                <div class="text-muted small">
                                    {{ $log->created_at?->format('h:i:s A') }}
                                </div>
                            </td>

                            <td>
                                @if($log->user)
                                    <strong>{{ $log->user->name }}</strong>
                                    <div class="text-muted small">ID: {{ $log->user_id }}</div>
                                @else
                                    <span class="zap-badge is-muted">Deleted User</span>
                                @endif
                            </td>

                            <td>
                                {{ $log->branch?->branch_name ?? '—' }}
                            </td>

                            <td>
                                <span class="zap-badge is-info">
                                    {{ $log->module ?: 'General' }}
                                </span>
                            </td>

                            <td>
                                <span class="zap-badge is-muted">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td class="zap-description">
                                {{ $log->description ?: 'No description available' }}
                            </td>

                            <td class="text-nowrap">
                                {{ $log->ip_address ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="zap-empty">
                                <i class="fas fa-clipboard-list"></i>
                                <h5>No Activity Records Found</h5>
                                <p class="mb-0">
                                    Activities will appear here once the recording system is enabled.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="zap-table-foot">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
