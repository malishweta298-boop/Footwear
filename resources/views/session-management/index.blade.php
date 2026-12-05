@extends('layouts.admin')

@section('title', 'Session Management')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }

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

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border:0; border-radius:999px;
        font:700 12.5px var(--f-body); cursor:pointer; white-space:nowrap;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-btn.is-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-btn.is-danger:hover { background:var(--bad); color:#fff; }

    .zap-ui .zap-actions { display:flex; flex-direction:column; align-items:flex-start; gap:8px; min-width:190px; }
    .zap-ui .zap-actions form { margin:0; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    /* ---------- Stat cards ---------- */
    .zap-ui .zap-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:16px; margin-bottom:1.3rem; }
    .zap-ui .zap-stat {
        display:flex; align-items:center; gap:14px; padding:18px 20px; border-radius:26px; background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
        transition:transform .25s ease;
    }
    .zap-ui .zap-stat:hover { transform:translateY(-3px); }
    .zap-ui .zap-stat-ico {
        width:48px; height:48px; flex:none; display:grid; place-items:center; border-radius:16px; color:#fff; font-size:1.05rem;
        background:linear-gradient(145deg,#3FAE82,var(--ok)); box-shadow:0 12px 22px -14px rgba(46,139,99,.9);
    }
    .zap-ui .zap-stat-ico.is-blue { background:linear-gradient(145deg,var(--blue),var(--royal)); box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-stat-label { font-size:12px; font-weight:600; color:var(--muted); }
    .zap-ui .zap-stat-value { margin-top:2px; font-family:var(--f-head); font-size:1.5rem; font-weight:700; color:var(--navy); letter-spacing:-.01em; }
    .zap-ui .zap-stat-note { font-size:11.5px; color:var(--muted); }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .zap-title-sub { display:block; margin-top:2px; font-family:var(--f-body); font-size:12px; font-weight:500; color:var(--muted); }
    .zap-ui .zap-card-body { padding:0 !important; }

    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-toolbar-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-search { position:relative; margin:0; }
    .zap-ui .zap-search i { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:12px; color:var(--muted); pointer-events:none; }
    .zap-ui .zap-search input {
        width:250px; max-width:100%; padding:9px 14px 9px 36px; border:1px solid var(--line); border-radius:999px;
        background:var(--mist); color:var(--navy-2); font-size:13px;
    }
    .zap-ui .zap-search input:focus { outline:none; border-color:var(--blue); background:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); margin-bottom:0; color:var(--navy-2); }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; color:#000; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr.is-current td { background:#F5FAF7; }
    .zap-ui .zap-index { width:56px; color:var(--muted) !important; font-weight:600; }
    .zap-ui .zap-sub { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
    .zap-ui .zap-user { display:flex; align-items:center; gap:12px; min-width:190px; }
    .zap-ui .zap-avatar { width:38px; height:38px; flex:none; display:grid; place-items:center; border-radius:50%; background:linear-gradient(145deg,var(--sky),var(--blue)); color:#fff; font-family:var(--f-head); font-size:14px; font-weight:700; }
    .zap-ui .zap-user-name { display:block; font-weight:700; color:var(--navy); line-height:1.3; }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.04em; }
    .zap-ui .zap-agent { min-width:160px; max-width:240px; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-main { background:var(--royal); color:#fff; }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted) !important; }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-empty h6 { font-family:var(--f-head); font-weight:700; color:var(--navy); }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-search, .zap-ui .zap-search input { width:100%; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-stat { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-stat:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-desktop"></i></div>
            <div>
                <p class="zap-crumb">Master Management / Security</p>
                <h3 class="zap-page-title">Session Management</h3>
                <p class="zap-page-sub">Monitor active user sessions and manage login access securely.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Stat cards --}}
    <div class="zap-stats">
        <div class="zap-stat">
            <div class="zap-stat-ico"><i class="fas fa-signal"></i></div>
            <div>
                <div class="zap-stat-label">Active Sessions</div>
                <div class="zap-stat-value">{{ $activeCount }}</div>
                <div class="zap-stat-note">Currently active login sessions</div>
            </div>
        </div>

        <div class="zap-stat">
            <div class="zap-stat-ico is-blue"><i class="fas fa-users"></i></div>
            <div>
                <div class="zap-stat-label">Logged-in Users</div>
                <div class="zap-stat-value">{{ $userCount }}</div>
                <div class="zap-stat-note">Unique users with active sessions</div>
            </div>
        </div>
    </div>

    {{-- Sessions table --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-shield-halved"></i></span>
                    <span>
                        Active Sessions
                        <span class="zap-title-sub">Review and terminate login sessions.</span>
                    </span>
                </h5>

                <div class="zap-toolbar-right">
                    <label class="zap-search mb-0">
                        <i class="fas fa-search"></i>
                        <input type="search" id="zapSessionSearch" placeholder="Search this page..."
                               aria-label="Search sessions on this page" autocomplete="off">
                    </label>
                    <span class="zap-badge has-dot is-active">{{ $activeCount }} Active</span>
                </div>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0" id="zapSessionTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Branch</th>
                        <th>IP Address</th>
                        <th>Browser / Device</th>
                        <th>Last Activity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sessions as $index => $log)
                        @php
                            $isCurrent = $log->session_id === session()->getId();
                            $lastActive = \Carbon\Carbon::createFromTimestamp($log->last_activity);
                        @endphp

                        <tr class="{{ $isCurrent ? 'is-current' : '' }}"
                            data-search="{{ mb_strtolower(trim(
                                $log->user_name . ' ' . $log->user_id . ' ' . ($log->branch_name ?? '') . ' ' .
                                ($log->ip_address ?? '') . ' ' . ($log->user_agent ?? '')
                            )) }}">

                            <td class="zap-index">{{ $sessions->firstItem() + $index }}</td>

                            <td>
                                <div class="zap-user">
                                    <span class="zap-avatar">{{ strtoupper(mb_substr($log->user_name, 0, 1)) }}</span>
                                    <div>
                                        <span class="zap-user-name">{{ $log->user_name }}</span>
                                        <span class="zap-sub">User ID: {{ $log->user_id }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $log->branch_name ?? '—' }}</td>

                            <td>
                                @if($log->ip_address)
                                    <span class="zap-code">{{ $log->ip_address }}</span>
                                @else
                                    —
                                @endif
                            </td>

                            <td class="zap-agent">
                                <span title="{{ $log->user_agent }}">
                                    {{ \Illuminate\Support\Str::limit($log->user_agent ?? 'Unknown', 55) }}
                                </span>
                            </td>

                            <td style="white-space:nowrap;">
                                {{ $lastActive->format('d M Y, h:i A') }}
                                <span class="zap-sub">{{ $lastActive->diffForHumans() }}</span>
                            </td>

                            <td>
                                @if($isCurrent)
                                    <span class="zap-badge has-dot is-main">Current Session</span>
                                @else
                                    <span class="zap-badge has-dot is-active">Active</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                    @if(!$isCurrent)
                                        <form method="POST"
                                              action="{{ route('session-management.destroy', $log->session_id) }}"
                                              onsubmit="return confirm('Terminate this session?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="zap-btn is-danger">
                                                <i class="fas fa-sign-out-alt"></i> Terminate
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('session-management.user.destroy', $log->user_id) }}"
                                          onsubmit="return confirm('Terminate all other sessions of this user?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="zap-btn is-edit">
                                            <i class="fas fa-users-slash"></i> Logout Other Sessions
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="zap-empty">
                                <i class="fas fa-desktop big"></i>
                                <h6>No Active Sessions Found</h6>
                                Active database sessions will appear here after login.
                            </td>
                        </tr>
                    @endforelse

                    {{-- Shown by the search box when nothing matches --}}
                    <tr id="zapNoMatch" style="display:none;">
                        <td colspan="8" class="zap-empty">
                            <i class="fas fa-magnifying-glass big"></i>
                            No sessions on this page match your search.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="zap-table-foot">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('zapSessionSearch');
        if (!input) return;

        var rows = document.querySelectorAll('#zapSessionTable tbody tr[data-search]');
        var none = document.getElementById('zapNoMatch');

        input.addEventListener('input', function () {
            var q = input.value.trim().toLowerCase();
            var shown = 0;

            rows.forEach(function (row) {
                var match = row.getAttribute('data-search').indexOf(q) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) shown++;
            });

            if (none) none.style.display = (rows.length && shown === 0) ? '' : 'none';
        });
    });
</script>

@endsection