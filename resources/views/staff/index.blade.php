
@extends('layouts.admin')

@section('title', 'User Management')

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

    /* Hero */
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

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em;
        font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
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
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }

    .zap-ui .zap-btn.is-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-btn.is-danger:hover { background:var(--bad); color:#fff; }

    .zap-ui .zap-btn.is-confirm { background:var(--bad); color:#fff; }
    .zap-ui .zap-btn.is-confirm:hover { background:#a9403d; color:#fff; }

    .zap-ui .zap-actions { display:flex; align-items:center; gap:6px; flex-wrap:nowrap; }
    .zap-ui .zap-actions.center { justify-content:center; }
    .zap-ui .zap-actions form { margin:0; display:inline-flex; }

    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center; border:1px solid transparent;
        border-radius:11px; font-size:13px; cursor:pointer; padding:0;
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }

    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-icon-btn:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
    .zap-ui .zap-icon-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-icon-btn.is-delete { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-icon-btn.is-delete:hover { background:var(--bad); color:#fff; }

    /* Alerts */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }

    /* Cards */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }

    .zap-ui .card-title, .zap-ui .card-header h5 {
        margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy);
        display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px;
        background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }

    .zap-ui .card-body { padding:24px; }
    .zap-ui .zap-card-body { padding:0 !important; }

    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-toolbar-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }

    .zap-ui .zap-count-pill {
        padding:6px 14px; border-radius:999px; background:var(--sky-lt);
        color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-search { position:relative; margin:0; }

    .zap-ui .zap-search i {
        position:absolute; left:14px; top:50%; transform:translateY(-50%);
        font-size:12px; color:var(--muted); pointer-events:none;
    }

    .zap-ui .zap-search input {
        width:250px; max-width:100%; padding:9px 14px 9px 36px;
        border:1px solid var(--line); border-radius:999px;
        background:var(--mist); color:var(--navy-2); font-size:13px;
    }

    .zap-ui .zap-search input:focus {
        outline:none; border-color:var(--blue); background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    /* Forms */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }

    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }

    .zap-ui .form-control:focus, .zap-ui .form-select:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .zap-filter { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; align-items:end; }
    .zap-ui .zap-filter-actions { display:flex; gap:8px; }

    /* Table */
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
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .nowrap { white-space:nowrap; }
    .zap-ui .table tbody td { color:#000; }
    .zap-ui .table tbody td.zap-index { color:var(--muted); }
    .zap-ui .table tbody td.zap-empty, .zap-ui .table tbody td.zap-empty * { color:var(--muted); }

    .zap-ui .zap-user { display:flex; align-items:center; gap:12px; min-width:190px; }

    .zap-ui .zap-avatar {
        width:38px; height:38px; flex:none; display:grid; place-items:center; border-radius:50%;
        background:linear-gradient(145deg,var(--sky),var(--blue)); color:#fff;
        font-family:var(--f-head); font-size:14px; font-weight:700;
    }

    .zap-ui .zap-user-name { display:block; font-weight:700; color:var(--navy); line-height:1.3; }

    .zap-ui .zap-user-me {
        display:inline-block; margin-left:6px; padding:1px 8px; border-radius:999px;
        background:var(--royal); color:#fff; font-size:10px; font-weight:700;
        letter-spacing:.06em; text-transform:uppercase; vertical-align:middle;
    }

    .zap-ui .zap-roles { display:flex; flex-wrap:wrap; gap:6px; min-width:140px; }

    /* Badges */
    .zap-ui .zap-badge {
        display:inline-flex; align-items:center; gap:6px; padding:4px 12px;
        border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* Bulk delete */
    .zap-ui .bulk-select-cell { display:none; width:48px; text-align:center; }
    .zap-ui.bulk-mode .bulk-select-cell { display:table-cell; }

    .zap-ui .zap-check {
        width:17px; height:17px; accent-color:var(--blue);
        cursor:pointer; vertical-align:middle;
    }

    .zap-ui .bulk-instruction {
        display:none; padding:15px 18px; margin:0 0 14px;
        border:1px solid var(--line); border-radius:14px;
        background:var(--mist); color:var(--navy-2);
        font-size:13px; font-weight:600;
    }

    .zap-ui.bulk-mode .bulk-instruction { display:block; }

    .zap-ui .bulk-selection-actions {
        display:none; align-items:center; gap:9px; flex-wrap:wrap;
    }

    .zap-ui.bulk-mode .bulk-selection-actions { display:flex; }

    .zap-ui.bulk-mode #deleteUsersButton { display:none; }

    .zap-ui .bulk-selected-count {
        color:var(--royal); font-size:12px; font-weight:700;
    }

    .zap-ui .bulk-delete-form { display:none; }

    /* Empty state & footer */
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
</style>

<div class="container-fluid zap-ui" id="zapUserManagement">

    {{-- Page header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-users"></i></div>
            <div>
                <p class="zap-crumb">Master Management</p>
                <h3 class="zap-page-title">User Management</h3>
                <p class="zap-page-sub">Manage user accounts, roles and branch access.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <button type="button" class="zap-btn is-danger" id="deleteUsersButton">
                <i class="fas fa-trash-alt"></i> Delete Users
            </button>

            <a href="{{ route('staff.create') }}" class="zap-btn is-primary">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>
    </div>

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
        <div class="alert alert-danger alert-dismissible fade show">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <span class="zap-title-ico"><i class="fas fa-filter"></i></span> Search &amp; Filter
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('staff.index') }}">
                <div class="zap-filter">

                    <div>
                        <label class="form-label">Search Users</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by name or email"
                               value="{{ request('search') }}">
                    </div>

                    <div>
                        <label class="form-label">Filter by Branch</label>
                        <select name="branch_id" class="form-select form-control">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string) request('branch_id') === (string) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="zap-filter-actions">
                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('staff.index') }}" class="zap-btn is-edit">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Users table --}}
    <div class="card">
        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-users"></i></span> System Users
                </h5>

                <div class="zap-toolbar-right">
                    <label class="zap-search mb-0">
                        <i class="fas fa-search"></i>
                        <input type="search"
                               id="zapUserSearch"
                               placeholder="Search this page..."
                               aria-label="Search users on this page"
                               autocomplete="off">
                    </label>

                    <span class="zap-count-pill">{{ $staff->total() }} total</span>
                </div>
            </div>

            <div class="bulk-instruction mt-3" id="bulkInstruction">
                <i class="fas fa-info-circle mr-1"></i>
                Select the users you want to permanently delete. Your account and Super Admin accounts cannot be selected.
            </div>

            <div class="bulk-selection-actions mt-3" id="bulkSelectionActions">
                <button type="button" class="zap-btn is-confirm" id="deleteSelectedButton">
                    <i class="fas fa-trash-alt"></i> Delete Selected
                </button>

                <button type="button" class="zap-btn is-edit" id="cancelBulkDeleteButton">
                    Cancel
                </button>

                <span class="bulk-selected-count" id="bulkSelectedCount">
                    0 users selected
                </span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">
            <table class="table table-hover align-middle mb-0" id="zapUserTable">
                <thead>
                    <tr>
                        <th class="bulk-select-cell">
                            <input type="checkbox"
                                   class="zap-check"
                                   id="selectAllUsers"
                                   aria-label="Select all available users">
                        </th>
                        <th>#</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Branch</th>
                        <th>Assigned Role</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $index => $member)
                        @php
                            $isProtectedUser = auth()->id() === $member->id
                                || $member->roles->contains('role_code', 'SUPER_ADMIN');
                        @endphp

                        <tr data-search="{{ mb_strtolower(trim(
                            $member->name . ' ' . $member->email . ' ' .
                            ($member->branch->branch_name ?? 'all branches') . ' ' .
                            $member->roles->pluck('role_name')->implode(' ')
                        )) }}">

                            <td class="bulk-select-cell">
                                @unless($isProtectedUser)
                                    <input type="checkbox"
                                           class="zap-check user-select-checkbox"
                                           value="{{ $member->id }}"
                                           aria-label="Select {{ $member->name }}">
                                @else
                                    <i class="fas fa-lock text-muted" title="Protected account"></i>
                                @endunless
                            </td>

                            <td class="zap-index">{{ $staff->firstItem() + $index }}</td>

                            <td>
                                <div class="zap-user">
                                    <span class="zap-avatar">{{ strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                                    <span class="zap-user-name">
                                        {{ $member->name }}

                                        @if(auth()->id() === $member->id)
                                            <span class="zap-user-me">You</span>
                                        @endif
                                    </span>
                                </div>
                            </td>

                            <td>{{ $member->email }}</td>

                            <td>
                                @if($member->branch)
                                    {{ $member->branch->branch_name }}
                                @else
                                    <span class="zap-badge is-info">All Branches</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-roles">
                                    @forelse($member->roles as $role)
                                        <span class="zap-badge is-info">{{ $role->role_name }}</span>
                                    @empty
                                        <span class="zap-badge is-muted">Not Assigned</span>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                @if($member->is_active)
                                    <span class="zap-badge has-dot is-active">Active</span>
                                @else
                                    <span class="zap-badge has-dot is-inactive">Inactive</span>
                                @endif
                            </td>

                            <td class="nowrap">{{ $member->created_at?->format('d M Y') }}</td>

                            <td>
                                <div class="zap-actions center">
                                    <a href="{{ route('staff.edit', $member->id) }}"
                                       class="zap-icon-btn is-edit"
                                       title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if(auth()->id() !== $member->id)
                                        <form action="{{ route('staff.destroy', $member->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to deactivate this user?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="zap-icon-btn is-delete"
                                                    title="Deactivate User">
                                                <i class="fas fa-user-slash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="zap-empty">
                                <i class="fas fa-users big"></i>
                                <h6>No users found.</h6>
                                Try changing your search or branch filter.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="zapNoMatch" style="display:none;">
                        <td colspan="9" class="zap-empty">
                            <i class="fas fa-magnifying-glass big"></i>
                            No users on this page match your search.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if($staff->hasPages())
            <div class="zap-table-foot">
                {{ $staff->links() }}
            </div>
        @endif
    </div>

    {{-- Hidden bulk delete form --}}
    <form id="bulkDeleteForm"
          class="bulk-delete-form"
          action="{{ route('staff.bulkDestroy') }}"
          method="POST">
        @csrf
        <div id="selectedUserInputs"></div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const wrapper = document.getElementById('zapUserManagement');
    const deleteUsersButton = document.getElementById('deleteUsersButton');
    const deleteSelectedButton = document.getElementById('deleteSelectedButton');
    const cancelBulkDeleteButton = document.getElementById('cancelBulkDeleteButton');
    const selectAllUsers = document.getElementById('selectAllUsers');
    const selectedCount = document.getElementById('bulkSelectedCount');
    const bulkDeleteForm = document.getElementById('bulkDeleteForm');
    const selectedUserInputs = document.getElementById('selectedUserInputs');

    const checkboxes = Array.from(
        document.querySelectorAll('.user-select-checkbox')
    );

    const searchInput = document.getElementById('zapUserSearch');
    const rows = document.querySelectorAll('#zapUserTable tbody tr[data-search]');
    const noMatch = document.getElementById('zapNoMatch');

    function getSelectedCheckboxes() {
        return checkboxes.filter(function (checkbox) {
            return checkbox.checked;
        });
    }

    function updateSelectedCount() {
        const count = getSelectedCheckboxes().length;

        selectedCount.textContent = count + (count === 1 ? ' user selected' : ' users selected');

        if (selectAllUsers) {
            const visibleCheckboxes = checkboxes.filter(function (checkbox) {
                return checkbox.closest('tr').style.display !== 'none';
            });

            const visibleSelected = visibleCheckboxes.filter(function (checkbox) {
                return checkbox.checked;
            });

            selectAllUsers.checked =
                visibleCheckboxes.length > 0 &&
                visibleSelected.length === visibleCheckboxes.length;

            selectAllUsers.indeterminate =
                visibleSelected.length > 0 &&
                visibleSelected.length < visibleCheckboxes.length;
        }
    }

    function exitBulkMode() {
        wrapper.classList.remove('bulk-mode');

        checkboxes.forEach(function (checkbox) {
            checkbox.checked = false;
        });

        if (selectAllUsers) {
            selectAllUsers.checked = false;
            selectAllUsers.indeterminate = false;
        }

        updateSelectedCount();
    }

    deleteUsersButton.addEventListener('click', function () {
        wrapper.classList.add('bulk-mode');
        updateSelectedCount();
    });

    cancelBulkDeleteButton.addEventListener('click', function () {
        exitBulkMode();
    });

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    if (selectAllUsers) {
        selectAllUsers.addEventListener('change', function () {
            checkboxes.forEach(function (checkbox) {
                const row = checkbox.closest('tr');

                if (row && row.style.display !== 'none') {
                    checkbox.checked = selectAllUsers.checked;
                }
            });

            updateSelectedCount();
        });
    }

    deleteSelectedButton.addEventListener('click', function () {
        const selected = getSelectedCheckboxes();

        if (selected.length === 0) {
            alert('Please select at least one user first.');
            return;
        }

        const confirmed = confirm(
            'Are you sure you want to permanently delete ' +
            selected.length +
            ' selected user(s)? This action cannot be undone.'
        );

        if (!confirmed) {
            return;
        }

        selectedUserInputs.innerHTML = '';

        selected.forEach(function (checkbox) {
            const hiddenInput = document.createElement('input');

            hiddenInput.type = 'hidden';
            hiddenInput.name = 'user_ids[]';
            hiddenInput.value = checkbox.value;

            selectedUserInputs.appendChild(hiddenInput);
        });

        bulkDeleteForm.submit();
    });

    // Search current page
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim().toLowerCase();
            let shown = 0;

            rows.forEach(function (row) {
                const match = row.getAttribute('data-search').indexOf(query) !== -1;

                row.style.display = match ? '' : 'none';

                if (!match) {
                    const checkbox = row.querySelector('.user-select-checkbox');

                    if (checkbox) {
                        checkbox.checked = false;
                    }
                }

                if (match) {
                    shown++;
                }
            });

            if (noMatch) {
                noMatch.style.display = (rows.length && shown === 0) ? '' : 'none';
            }

            updateSelectedCount();
        });
    }

});
</script>

@endsection
