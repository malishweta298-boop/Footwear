@extends('layouts.admin')

@section('title', 'Approval Requests')

@section('content')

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
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; white-space:nowrap;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; }
    .zap-ui .zap-btn.sm { padding:7px 14px; font-size:12.5px; }
    .zap-ui .zap-btn.is-ok { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-btn.is-ok:hover { background:var(--ok); color:#fff; }
    .zap-ui .zap-btn.is-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-btn.is-danger:hover { background:var(--bad); color:#fff; }

    .zap-ui .zap-decide { display:flex; gap:8px; flex-wrap:wrap; min-width:170px; }
    .zap-ui .zap-decide form { margin:0; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    /* ---------- Cards ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-title { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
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

    /* ---------- Form ---------- */
    .zap-ui .form-label { display:block; font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .req { color:var(--bad); }
    .zap-ui .form-control {
        width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control::placeholder { color:#8FA3BA; }
    .zap-ui .form-control:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .zap-form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
    .zap-ui .zap-form-grid .full { grid-column:1 / -1; }
    .zap-ui .zap-form-foot { display:flex; justify-content:flex-end; margin-top:22px; padding-top:18px; border-top:1px solid var(--line); }

    /* ---------- Table ---------- */
    .zap-ui .table { --bs-table-bg:transparent; --bs-table-hover-bg:var(--mist); margin-bottom:0; color:var(--navy-2); }
    .zap-ui .table thead th {
        padding:14px 20px; background:var(--mist); border-bottom:1px solid var(--line); color:var(--muted);
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:15px 20px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; color:#000; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .zap-strong { display:block; font-weight:700; color:var(--navy); }
    .zap-ui .zap-sub { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
    .zap-ui .zap-code { display:inline-block; padding:2px 10px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; letter-spacing:.04em; }
    .zap-ui .zap-reason { min-width:200px; max-width:300px; }
    .zap-ui .nowrap { white-space:nowrap; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-warn { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted) !important; }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    @media (max-width:767.98px) {
        .zap-ui .zap-form-grid { grid-template-columns:1fr; }
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-search, .zap-ui .zap-search input { width:100%; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-clipboard-check"></i></div>
            <div>
                <p class="zap-crumb">Master Management / Security</p>
                <h3 class="zap-page-title">Approval Requests</h3>
                <p class="zap-page-sub">Review and manage sensitive action requests.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Submit request --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-paper-plane"></i></span> Submit New Request
            </h5>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('approval-requests.store') }}">
                @csrf

                <div class="zap-form-grid">

                    <div>
                        <label class="form-label" for="module_name">Module <span class="req">*</span></label>
                        <select name="module_name" id="module_name" class="form-control" required>
                            <option value="">Select Module</option>
                            @foreach(['Sales', 'Inventory', 'Stock Transfer', 'Sales Return', 'Expenses'] as $module)
                                <option value="{{ $module }}" {{ old('module_name') === $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="action_name">Action <span class="req">*</span></label>
                        <input type="text" name="action_name" id="action_name"
                               class="form-control"
                               value="{{ old('action_name') }}"
                               placeholder="e.g. Invoice Cancellation"
                               maxlength="150" required>
                    </div>

                    <div class="full">
                        <label class="form-label" for="reason">Reason for Approval <span class="req">*</span></label>
                        <textarea name="reason" id="reason" class="form-control"
                                  rows="3" maxlength="2000"
                                  placeholder="Explain why approval is required..."
                                  required>{{ old('reason') }}</textarea>
                    </div>

                </div>

                <div class="zap-form-foot">
                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Requests table --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-list-check"></i></span> All Approval Requests
                </h5>

                <div class="zap-toolbar-right">
                    <label class="zap-search mb-0">
                        <i class="fas fa-search"></i>
                        <input type="search" id="zapReqSearch" placeholder="Search this page..."
                               aria-label="Search requests on this page" autocomplete="off">
                    </label>
                    <span class="zap-count-pill">{{ $requests->total() }} total</span>
                </div>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0" id="zapReqTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Module / Action</th>
                        <th>Reason</th>
                        <th>Requested By</th>
                        <th>Branch</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Reviewed By</th>
                        <th>Decision</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($requests as $item)
                        <tr data-search="{{ mb_strtolower(trim(
                            $item->id . ' ' . $item->module_name . ' ' . $item->action_name . ' ' . $item->reason . ' ' .
                            ($item->requester->name ?? '') . ' ' . ($item->branch->branch_name ?? '') . ' ' . $item->status
                        )) }}">

                            <td><span class="zap-code">#{{ $item->id }}</span></td>

                            <td>
                                <span class="zap-strong">{{ $item->module_name }}</span>
                                <span class="zap-sub">{{ $item->action_name }}</span>
                            </td>

                            <td class="zap-reason">{{ $item->reason }}</td>

                            <td>{{ $item->requester->name ?? 'N/A' }}</td>

                            <td>{{ $item->branch->branch_name ?? 'N/A' }}</td>

                            <td class="nowrap">{{ $item->created_at->format('d-m-Y h:i A') }}</td>

                            <td>
                                @if($item->status === 'pending')
                                    <span class="zap-badge has-dot is-warn">Pending</span>
                                @elseif($item->status === 'approved')
                                    <span class="zap-badge has-dot is-active">Approved</span>
                                @else
                                    <span class="zap-badge has-dot is-inactive">Rejected</span>
                                @endif
                            </td>

                            <td>{{ $item->reviewer->name ?? '—' }}</td>

                            <td>
                                @if($item->status === 'pending')
                                    @if($item->requested_by != auth()->id())
                                        <div class="zap-decide">
                                            <form method="POST"
                                                  action="{{ route('approval-requests.approve', $item->id) }}">
                                                @csrf
                                                <button type="submit" class="zap-btn sm is-ok"
                                                        onclick="return confirm('Approve this request?')">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('approval-requests.reject', $item->id) }}">
                                                @csrf
                                                <button type="submit" class="zap-btn sm is-danger"
                                                        onclick="return confirm('Reject this request?')">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="zap-badge is-muted">Your request</span>
                                    @endif
                                @else
                                    <span class="zap-sub nowrap" style="margin-top:0;">
                                        {{ $item->reviewed_at?->format('d-m-Y h:i A') }}
                                    </span>
                                    @if($item->review_remarks)
                                        <span class="zap-sub">{{ $item->review_remarks }}</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-clipboard-check big"></i>
                                No approval requests found.
                            </td>
                        </tr>
                    @endforelse

                    {{-- Shown by the search box when nothing matches --}}
                    <tr id="zapNoMatch" style="display:none;">
                        <td colspan="9" class="zap-empty">
                            <i class="fas fa-magnifying-glass big"></i>
                            No requests on this page match your search.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="zap-table-foot">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('zapReqSearch');
        if (!input) return;

        var rows = document.querySelectorAll('#zapReqTable tbody tr[data-search]');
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