
@extends('layouts.admin')

@section('title', 'Size Management')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A;
        --navy-2:#17375C;
        --royal:#24507F;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --sky-md:#B9D0EA;
        --sky-lt:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63;
        --ok-soft:#E1F3EA;
        --bad:#C0524F;
        --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif;
        --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2);
        font-family:var(--f-body);
    }

    .zap-ui a { text-decoration:none; }

    .zap-ui .zap-hero {
        position:relative;
        overflow:hidden;
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:16px;
        padding:1.4rem 1.8rem;
        margin-bottom:1.3rem;
        border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:"";
        position:absolute;
        right:-70px;
        top:-120px;
        width:320px;
        height:320px;
        border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:"";
        position:absolute;
        left:42%;
        bottom:-130px;
        width:210px;
        height:210px;
        border-radius:50%;
        background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * { position:relative; z-index:1; }

    .zap-ui .zap-hero-main {
        display:flex;
        align-items:center;
        gap:16px;
    }

    .zap-ui .zap-hero-ico {
        width:60px;
        height:60px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:20px;
        background:#fff;
        color:var(--blue);
        font-size:1.5rem;
        box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.18em;
        text-transform:uppercase;
        color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px;
        font-family:var(--f-head);
        font-weight:700;
        letter-spacing:-.02em;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
        line-height:1.1;
    }

    .zap-ui .zap-page-sub {
        margin:0;
        font-size:13.5px;
        color:#34527A;
    }

    .zap-ui .zap-hero-actions {
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 22px;
        border:0;
        border-radius:999px;
        font:700 13.5px var(--f-body);
        cursor:pointer;
        transition:transform .2s ease,box-shadow .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn:focus-visible {
        outline:2px solid var(--royal);
        outline-offset:3px;
    }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
        box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover {
        color:#fff;
        box-shadow:0 16px 26px -14px rgba(36,80,127,1);
    }

    .zap-ui .zap-actions {
        display:flex;
        align-items:center;
        gap:6px;
        flex-wrap:nowrap;
    }

    .zap-ui .zap-actions.end { justify-content:flex-end; }
    .zap-ui .zap-actions form { margin:0; display:inline-flex; }

    .zap-ui .zap-icon-btn {
        width:34px;
        height:34px;
        flex:none;
        display:inline-grid;
        place-items:center;
        border:1px solid transparent;
        border-radius:11px;
        font-size:13px;
        cursor:pointer;
        padding:0;
        transition:background .2s ease,color .2s ease,transform .2s ease;
    }

    .zap-ui .zap-icon-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-icon-btn:focus-visible {
        outline:2px solid var(--blue);
        outline-offset:2px;
    }

    .zap-ui .zap-icon-btn.is-edit {
        background:var(--mist);
        color:var(--blue);
    }

    .zap-ui .zap-icon-btn.is-edit:hover {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .zap-icon-btn.is-delete {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-ui .zap-icon-btn.is-delete:hover {
        background:var(--bad);
        color:#fff;
    }

    .zap-ui .alert {
        border:0;
        border-radius:16px;
        font-weight:600;
    }

    .zap-ui .alert-success {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .alert-danger {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-ui .card {
        border:0;
        border-radius:26px;
        background:#fff;
        overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 24px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-title,
    .zap-ui .card-header h5 {
        margin:0;
        font-family:var(--f-head);
        font-size:1.12rem;
        font-weight:700;
        color:var(--navy);
        display:flex;
        align-items:center;
        gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px;
        height:34px;
        display:inline-grid;
        place-items:center;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
        font-size:.9rem;
    }

    .zap-ui .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    .zap-ui .zap-count-pill {
        padding:6px 14px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        white-space:nowrap;
    }

    /* Table */
    .zap-ui .table {
        --bs-table-bg:transparent;
        --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2);
        margin-bottom:0;
        color:var(--navy-2);
        min-width:950px;
    }

    .zap-ui .table thead th {
        padding:14px 20px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:var(--muted);
        font-size:11.5px;
        font-weight:700;
        letter-spacing:.08em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-ui .table td {
        padding:15px 20px;
        border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle;
        font-size:14px;
        color:var(--navy-2);
    }

    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr { transition:background .15s ease; }
    .zap-ui .zap-index { width:56px; color:var(--muted); font-weight:600; }
    .zap-ui .zap-strong { font-weight:700; color:var(--navy); }

    .zap-ui .zap-code {
        display:inline-block;
        padding:4px 11px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        letter-spacing:.05em;
    }

    /* Always-visible value badges */
    .zap-ui .zap-badge {
        display:inline-flex !important;
        align-items:center;
        justify-content:center;
        gap:6px;
        padding:6px 12px;
        border-radius:999px;
        font-size:12px;
        font-weight:700;
        white-space:nowrap;
        opacity:1 !important;
        visibility:visible !important;
    }

    .zap-ui .zap-badge.is-active {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .zap-badge.is-inactive {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-ui .zap-badge.is-info {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .zap-badge.is-muted {
        background:var(--mist);
        color:var(--muted);
    }

    .zap-ui .zap-size-system {
        display:inline-flex !important;
        align-items:center;
        justify-content:center;
        padding:6px 12px;
        border-radius:9px;
        background:#EAF1FA;
        color:#24507F;
        border:1px solid #DCE8F4;
        font-size:12px;
        font-weight:700;
        white-space:nowrap;
        opacity:1 !important;
        visibility:visible !important;
    }

    .zap-ui .zap-sort-order {
        display:inline-flex !important;
        align-items:center;
        justify-content:center;
        min-width:38px;
        padding:6px 11px;
        border-radius:9px;
        background:#F0F3F8;
        color:#17375C;
        border:1px solid #DCE8F4;
        font-size:12px;
        font-weight:800;
        font-variant-numeric:tabular-nums;
        opacity:1 !important;
        visibility:visible !important;
    }

    .zap-ui .zap-empty {
        padding:48px 20px !important;
        text-align:center;
        color:var(--muted);
    }

    .zap-ui .zap-empty i.big {
        display:block;
        margin-bottom:12px;
        font-size:34px;
        color:var(--sky);
    }

    .zap-ui .zap-empty h6 {
        font-family:var(--f-head);
        font-weight:700;
        color:var(--navy);
        font-size:1.05rem;
    }

    .zap-ui .zap-table-foot {
        padding:16px 24px;
        border-top:1px solid var(--line);
        background:var(--mist);
    }

    .zap-ui .pagination { margin:0; gap:4px; }

    .zap-ui .page-link {
        border:0;
        border-radius:10px !important;
        background:#fff;
        color:var(--royal);
        font-weight:600;
    }

    .zap-ui .page-link:hover {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .page-item.active .page-link {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .page-item.disabled .page-link {
        background:transparent;
        color:var(--muted);
    }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-header { padding:16px; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn,
        .zap-ui .zap-icon-btn,
        .zap-ui .table tbody tr { transition:none; }

        .zap-ui .zap-btn:hover,
        .zap-ui .zap-icon-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui zap-sizes">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-ruler"></i>
            </div>

            <div>
                <p class="zap-crumb">Master Management</p>
                <h3 class="zap-page-title">Size Management</h3>
                <p class="zap-page-sub">Manage footwear sizes and size systems.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('sizes.create') }}" class="zap-btn is-primary">
                <i class="fas fa-plus"></i> Add New Size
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

    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico">
                        <i class="fas fa-ruler"></i>
                    </span>
                    Available Sizes
                </h5>

                <span class="zap-count-pill">{{ $sizes->total() }} total</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Size Name</th>
                            <th>Size Code</th>
                            <th>Size System</th>
                            <th>Sort Order</th>
                            <th>Variants</th>
                            <th>Status</th>
                            <th class="text-end" style="min-width:120px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sizes as $size)
                            <tr>
                                <td class="zap-index">
                                    {{ $sizes->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="zap-strong">
                                        {{ $size->size_name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="zap-code">
                                        {{ $size->size_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="zap-size-system">
                                        <i class="fas fa-globe"></i>
                                        {{ $size->size_system ?: 'Not Set' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="zap-sort-order">
                                        {{ $size->sort_order ?? 0 }}
                                    </span>
                                </td>

                                <td>
                                    <span class="zap-badge is-info">
                                        {{ $size->variants_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($size->is_active)
                                        <span class="zap-badge is-active">
                                            <i class="fas fa-check-circle"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="zap-badge is-inactive">
                                            <i class="fas fa-times-circle"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="zap-actions end">
                                        <a href="{{ route('sizes.edit', $size) }}"
                                           class="zap-icon-btn is-edit"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('sizes.destroy', $size) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this size?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="zap-icon-btn is-delete"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="zap-empty">
                                    <i class="fas fa-ruler big"></i>
                                    <h6>No Sizes Found</h6>
                                    <p class="mb-3">
                                        No sizes found. Add your first footwear size.
                                    </p>

                                    <a href="{{ route('sizes.create') }}" class="zap-btn is-primary">
                                        <i class="fas fa-plus"></i> Add New Size
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sizes->hasPages())
            <div class="zap-table-foot">
                {{ $sizes->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
