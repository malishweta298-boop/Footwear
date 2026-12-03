@extends('layouts.admin')

@section('title', 'View Category')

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
    .zap-ui .zap-btn.is-ghost { background:transparent; color:var(--muted); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--mist); color:var(--navy); }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-header h5 { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; }
    .zap-ui .card-footer { padding:16px 24px; background:var(--mist); border-top:1px solid var(--line); }

    /* ---------- Detail items ---------- */
    .zap-ui .zap-detail-label {
        display:block; font-size:11.5px; font-weight:700; letter-spacing:.04em;
        text-transform:uppercase; color:var(--muted); margin-bottom:4px;
    }
    .zap-ui .zap-detail-value {
        font-size:15px; font-weight:600; color:var(--navy); margin:0;
    }
    .zap-ui .zap-detail-value.muted { color:var(--muted); font-weight:500; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge {
        display:inline-flex; align-items:center; gap:6px; padding:4px 12px;
        border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap;
    }
    .zap-ui .zap-badge.has-dot::before {
        content:""; width:6px; height:6px; border-radius:50%; background:currentColor;
    }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }
    .zap-ui .zap-code {
        display:inline-block; padding:2px 10px; border-radius:8px;
        background:var(--sky-lt); color:var(--royal); font-size:12px; font-weight:700; letter-spacing:.05em;
    }

    /* ---------- Subcategories list ---------- */
    .zap-ui .zap-sub-list { list-style:none; padding:0; margin:0; }
    .zap-ui .zap-sub-list li { margin-bottom:8px; }
    .zap-ui .zap-sub-list li:last-child { margin-bottom:0; }
    .zap-ui .zap-sub-item {
        display:flex; align-items:center; justify-content:space-between;
        padding:12px 16px; border-radius:12px; background:var(--mist);
        color:var(--navy); font-weight:600; font-size:14px;
        transition:background .2s ease, transform .15s ease;
    }
    .zap-ui .zap-sub-item:hover {
        background:var(--sky-lt); color:var(--royal); transform:translateX(3px);
    }
    .zap-ui .zap-sub-item i { color:var(--muted); font-size:12px; }

    /* ---------- Page header ---------- */
    .zap-ui .zap-page-head {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:1.3rem;
    }
    .zap-ui .zap-page-head h2 {
        margin:0 0 4px; font-family:var(--f-head); font-weight:700;
        font-size:1.5rem; color:var(--navy); letter-spacing:-.02em;
    }
    .zap-ui .zap-page-head p { margin:0; font-size:13.5px; color:var(--muted); }

    .zap-ui .zap-section-title {
        font-family:var(--f-head); font-size:1rem; font-weight:700;
        color:var(--navy); margin:0 0 14px; display:flex; align-items:center; gap:8px;
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-sub-item { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-sub-item:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui py-3">

    {{-- Simple page header --}}
    <div class="zap-page-head">
        <div>
            <h2>Category Details</h2>
            <p>View category and subcategory information.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="zap-btn is-white">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    {{-- Main Card --}}
    <div class="card">
        <div class="card-header">
            <h5>
                <span class="zap-title-ico"><i class="fas fa-tags"></i></span>
                {{ $category->category_name }}
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <span class="zap-detail-label">Category Name</span>
                    <p class="zap-detail-value">{{ $category->category_name }}</p>
                </div>

                <div class="col-md-6">
                    <span class="zap-detail-label">Category Code</span>
                    <p class="zap-detail-value">
                        <span class="zap-code">{{ $category->category_code }}</span>
                    </p>
                </div>

                <div class="col-md-6">
                    <span class="zap-detail-label">Parent Category</span>
                    <p class="zap-detail-value">
                        @if($category->parent)
                            {{ $category->parent->category_name }}
                        @else
                            <span class="zap-badge is-muted">Main Category</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <span class="zap-detail-label">Status</span>
                    <p class="zap-detail-value">
                        @if($category->is_active)
                            <span class="zap-badge has-dot is-active">Active</span>
                        @else
                            <span class="zap-badge has-dot is-inactive">Inactive</span>
                        @endif
                    </p>
                </div>

                <div class="col-12">
                    <span class="zap-detail-label">Description</span>
                    <p class="zap-detail-value {{ $category->description ? '' : 'muted' }}">
                        {{ $category->description ?: 'No description available.' }}
                    </p>
                </div>
            </div>

            @if($category->children->isNotEmpty())
                <hr style="border-color: var(--line); margin: 28px 0 20px;">

                <h6 class="zap-section-title">
                    <i class="fas fa-sitemap" style="color:var(--blue)"></i>
                    Subcategories
                </h6>

                <ul class="zap-sub-list">
                    @foreach($category->children as $child)
                        <li>
                            <a href="{{ route('categories.show', $child->id) }}" class="zap-sub-item">
                                <span>{{ $child->category_name }}</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('categories.index') }}" class="zap-btn is-ghost">
                Cancel
            </a>
            <a href="{{ route('categories.edit', $category->id) }}" class="zap-btn is-primary">
                <i class="fas fa-edit"></i> Edit Category
            </a>
        </div>
    </div>
</div>
@endsection