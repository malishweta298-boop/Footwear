@extends('layouts.admin')

@section('title', 'Branch Management')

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
    .zap-ui .zap-btn.sm { padding:6px 14px; font-size:12.5px; }

    .zap-ui .zap-actions { display:flex; align-items:center; gap:6px; flex-wrap:nowrap; }
    .zap-ui .zap-actions.end { justify-content:flex-end; }
    .zap-ui .zap-actions.center { justify-content:center; }
    .zap-ui .zap-actions form { margin:0; display:inline-flex; }
    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center; border:1px solid transparent;
        border-radius:11px; font-size:13px; cursor:pointer; padding:0;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }
    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-icon-btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
    .zap-ui .zap-icon-btn.is-view { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-icon-btn.is-view:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-icon-btn.is-invoice { background:transparent; border-color:var(--sky); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-invoice:hover { background:var(--blue); border-color:var(--blue); color:#fff; }
    .zap-ui .zap-icon-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-icon-btn.is-toggle { background:transparent; border-color:var(--line); color:var(--muted); }
    .zap-ui .zap-icon-btn.is-toggle:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-icon-btn.is-delete { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-icon-btn.is-delete:hover { background:var(--bad); color:#fff; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title, .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-body.flush, .zap-ui .zap-card-body { padding:0 !important; }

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

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); --bs-table-hover-color:var(--navy-2); margin-bottom:0; color:var(--navy-2); }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.05em; }

    .zap-ui .zap-logo { position:relative; width:46px; height:46px; border-radius:14px; display:grid; place-items:center; background:var(--sky-lt); color:var(--blue); overflow:hidden; }
    .zap-ui .zap-logo img { position:absolute; inset:0; width:100%; height:100%; object-fit:contain; background:#fff; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }
    .zap-ui .zap-badge.is-main { padding:2px 10px; background:var(--royal); color:#fff; font-size:10.5px; letter-spacing:.06em; text-transform:uppercase; }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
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
        .zap-ui .zap-btn, .zap-ui .zap-icon-btn, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-icon-btn:hover { transform:none; }
    }

    .zap-branches .zap-branch-cell { display:flex; flex-direction:column; gap:5px; min-width:190px; }
    .zap-branches .zap-branch-top { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
    .zap-branches .zap-branch-name { font-weight:700; font-size:14px; color:var(--navy); }
    .zap-branches .zap-manager { display:flex; align-items:center; gap:12px; min-width:210px; }
    .zap-branches .zap-avatar { width:38px; height:38px; flex:none; display:grid; place-items:center; border-radius:50%; background:linear-gradient(145deg,var(--sky),var(--blue)); color:#fff; font-family:var(--f-head); font-size:14px; font-weight:700; }
    .zap-branches .zap-avatar.is-empty { background:var(--sky-lt); color:var(--muted); font-size:13px; }
    .zap-branches .zap-manager-name { display:block; font-weight:600; color:var(--navy-2); line-height:1.3; }
    .zap-branches .zap-manager-mail { display:block; font-size:12px; color:var(--muted); }
    .zap-branches .zap-loc { min-width:150px; }
    .zap-branches .zap-loc-city { display:block; font-weight:600; color:var(--navy-2); }
    .zap-branches .zap-loc-city i { margin-right:6px; font-size:11px; color:var(--blue); }
    .zap-branches .zap-loc-date { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
</style>

<div class="container-fluid zap-ui zap-branches">

    {{-- Page header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-store"></i></div>
            <div>
                <p class="zap-crumb">Master Management</p>
                <h3 class="zap-page-title">Branch Management</h3>
                <p class="zap-page-sub">
                    {{ auth()->user()->branch_id ? 'View your assigned branch' : 'Manage all company branches' }}
                </p>
            </div>
        </div>

        @if(auth()->user()->branch_id === null)
            <div class="zap-hero-actions">
                <a href="{{ route('branches.create') }}" class="zap-btn is-primary">
                    <i class="fas fa-plus"></i> Add New Branch
                </a>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0"><span class="zap-title-ico"><i class="fas fa-store"></i></span> {{ auth()->user()->branch_id ? 'Assigned Branch' : 'All Branches' }}</h5>

                <div class="zap-toolbar-right">
                    <label class="zap-search mb-0">
                        <i class="fas fa-search"></i>
                        <input type="search"
                               id="zapBranchSearch"
                               placeholder="Search this page..."
                               aria-label="Search branches on this page"
                               autocomplete="off">
                    </label>
                    <span class="zap-count-pill">{{ $branches->total() }} total</span>
                </div>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0" id="zapBranchTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch</th>
                        <th>Company</th>
                        <th>Manager</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th style="min-width: 190px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $branch)
                        <tr data-search="{{ mb_strtolower(trim(
                            $branch->branch_code . ' ' . $branch->branch_name . ' ' .
                            ($branch->company->name ?? '') . ' ' .
                            ($branch->manager->name ?? '') . ' ' .
                            ($branch->manager->email ?? '') . ' ' .
                            ($branch->city ?? '')
                        )) }}">

                            <td class="zap-index">{{ $branches->firstItem() + $loop->index }}</td>

                            {{-- Branch: code, name, main badge --}}
                            <td>
                                <div class="zap-branch-cell">
                                    <div class="zap-branch-top">
                                        <span class="zap-branch-name">{{ $branch->branch_name }}</span>
                                        @if($branch->is_main_branch)
                                            <span class="zap-badge is-main">Main</span>
                                        @endif
                                    </div>
                                    <span class="zap-code">{{ $branch->branch_code }}</span>
                                </div>
                            </td>

                            <td>{{ $branch->company->name ?? '-' }}</td>

                            {{-- Manager: avatar, name, email --}}
                            <td>
                                @if($branch->manager)
                                    <div class="zap-manager">
                                        <span class="zap-avatar">{{ strtoupper(mb_substr($branch->manager->name, 0, 1)) }}</span>
                                        <div>
                                            <span class="zap-manager-name">{{ $branch->manager->name }}</span>
                                            <span class="zap-manager-mail">{{ $branch->manager->email }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="zap-manager">
                                        <span class="zap-avatar is-empty"><i class="fas fa-user"></i></span>
                                        <span class="zap-badge is-muted">Not Assigned</span>
                                    </div>
                                @endif
                            </td>

                            {{-- Location: city + opening date --}}
                            <td class="zap-loc">
                                <span class="zap-loc-city">
                                    <i class="fas fa-location-dot"></i>{{ $branch->city ?? '-' }}
                                </span>
                                <span class="zap-loc-date">
                                    Opened
                                    {{ $branch->opening_date
                                        ? \Carbon\Carbon::parse($branch->opening_date)->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                @if($branch->is_active)
                                    <span class="zap-badge has-dot is-active">Active</span>
                                @else
                                    <span class="zap-badge has-dot is-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">
                                    <a href="{{ route('branches.show', $branch->id) }}"
                                       class="zap-icon-btn is-view"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if(auth()->user()->branch_id === null)
                                        <a href="{{ route('branches.invoice-sequences.index', $branch->id) }}"
                                           class="zap-icon-btn is-invoice"
                                           title="Invoice Series">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>

                                        <a href="{{ route('branches.edit', $branch->id) }}"
                                           class="zap-icon-btn is-edit"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('branches.toggle-status', $branch->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="zap-icon-btn is-toggle"
                                                    title="Change Status">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('branches.destroy', $branch->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this branch?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="zap-icon-btn is-delete"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="zap-empty">
                                <i class="fas fa-store"></i>
                                No branches found.
                            </td>
                        </tr>
                    @endforelse

                    {{-- Shown by the search box when nothing matches --}}
                    <tr id="zapNoMatch" style="display: none;">
                        <td colspan="7" class="zap-empty">
                            <i class="fas fa-magnifying-glass"></i>
                            No branches on this page match your search.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($branches->hasPages())
            <div class="zap-table-foot">
                {{ $branches->links() }}
            </div>
        @endif
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('zapBranchSearch');
        if (!input) return;

        var rows = document.querySelectorAll('#zapBranchTable tbody tr[data-search]');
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