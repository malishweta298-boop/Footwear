@extends('layouts.admin')

@section('title', 'All Products')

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
    .zap-ui .zap-hero-actions form { margin:0; position:relative; }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; margin:0;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-ghost { background:var(--mist); color:var(--royal); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }

    .zap-ui .zap-actions { display:flex; align-items:center; gap:6px; flex-wrap:nowrap; }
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
    .zap-ui .zap-icon-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-icon-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-icon-btn.is-delete { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-icon-btn.is-delete:hover { background:var(--bad); color:#fff; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert ul { font-weight:500; }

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
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    /* ---------- Forms ---------- */
    .zap-ui .form-label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .form-control, .zap-ui .form-select {
        padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .zap-filter-card { margin-bottom:1.3rem; }
    .zap-ui .zap-filter-card .card-body { padding:20px 24px; }
    .zap-ui .zap-input-ico { position:relative; }
    .zap-ui .zap-input-ico i { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:12px; color:var(--muted); pointer-events:none; }
    .zap-ui .zap-input-ico .form-control { padding-left:38px; }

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

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.has-dot::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-badge.is-muted { background:var(--mist); color:var(--muted); }

    /* ---------- Empty state & footer ---------- */
    .zap-ui .zap-empty { padding:48px 20px !important; text-align:center; color:var(--muted); }
    .zap-ui .zap-empty i.big { display:block; margin-bottom:12px; font-size:34px; color:var(--sky); }
    .zap-ui .zap-empty h6 { font-family:var(--f-head); font-weight:700; color:var(--navy); font-size:1.05rem; }
    .zap-ui .zap-table-foot { padding:16px 24px; border-top:1px solid var(--line); background:var(--mist); }
    .zap-ui .pagination { margin:0; gap:4px; }
    .zap-ui .page-link { border:0; border-radius:10px !important; background:#fff; color:var(--royal); font-weight:600; }
    .zap-ui .page-link:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .page-item.active .page-link { background:var(--blue); color:#fff; }
    .zap-ui .page-item.disabled .page-link { background:transparent; color:var(--muted); }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-icon-btn, .zap-ui .table tbody tr { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-icon-btn:hover { transform:none; }
    }

    /* ---------- Products page specifics ---------- */
    .zap-products .zap-thumb { position:relative; width:56px; height:56px; border-radius:16px; display:grid; place-items:center; background:var(--sky-lt); color:var(--blue); font-size:1.15rem; overflow:hidden; }
    .zap-products .zap-thumb img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; background:#fff; }
    .zap-products .zap-prod-cell { display:flex; flex-direction:column; gap:4px; min-width:200px; }
    .zap-products .zap-prod-name { font-weight:700; font-size:14px; color:var(--navy); line-height:1.25; }
    .zap-products .zap-prod-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
    .zap-products .zap-model { font-size:12px; color:var(--muted); }
    .zap-products .zap-sub { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
    .zap-products .zap-price { font-family:var(--f-head); font-weight:600; color:var(--navy); white-space:nowrap; }
    .zap-products .zap-price.is-retail { color:var(--royal); }
    .zap-products .zap-hero-actions input[type="file"] { position:absolute; width:1px; height:1px; opacity:0; overflow:hidden; z-index:-1; }
</style>

<div class="container-fluid zap-ui zap-products">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-shoe-prints"></i></div>
            <div>
                <p class="zap-crumb">Master Management</p>
                <h3 class="zap-page-title">All Products</h3>
                <p class="zap-page-sub">Manage your footwear product catalogue, prices and variants.</p>
            </div>
        </div>

        <div class="zap-hero-actions">

            {{-- Export Excel --}}
            <a href="{{ route('products.export') }}" class="zap-btn is-white">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>

            {{-- Download Template --}}
            <a href="{{ route('products.import-template') }}" class="zap-btn is-white">
                <i class="fas fa-download"></i> Download Template
            </a>

            {{-- Import Excel: Single Button --}}
            <form
                id="productImportForm"
                action="{{ route('products.import') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <input
                    type="file"
                    name="file"
                    id="productImportFile"
                    accept=".xlsx,.xls,.csv"
                    required
                    onchange="if(this.files.length){this.form.submit();}"
                >

                <label for="productImportFile" class="zap-btn is-white" id="productImportButton">
                    <i class="fas fa-file-import"></i> Import Excel
                </label>
            </form>

            {{-- Add Product --}}
            <a href="{{ route('products.create') }}" class="zap-btn is-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
    </div>

    {{-- Notifications --}}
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

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="card zap-filter-card">
        <div class="card-body">

            <form action="{{ route('products.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="form-label">Search Products</label>

                        <div class="zap-input-ico">
                            <i class="fas fa-search"></i>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search name, product code, model, SKU or barcode..."
                                value="{{ request('search') }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Product Status</label>

                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="zap-btn is-primary flex-grow-1 justify-content-center">
                            <i class="fas fa-search"></i> Search
                        </button>

                        <a href="{{ route('products.index') }}" class="zap-btn is-ghost" title="Reset Filters">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Products Table --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">
                <h5 class="card-title mb-0">
                    <span class="zap-title-ico"><i class="fas fa-shoe-prints"></i></span>
                    Product Catalogue
                </h5>

                <span class="zap-count-pill">{{ $products->total() }} Products</span>
            </div>
        </div>

        <div class="card-body zap-card-body table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Gender / Type</th>
                        <th>Purchase Price</th>
                        <th>Retail Price</th>
                        <th>Wholesale Price</th>
                        <th>Variants</th>
                        <th>Status</th>
                        <th style="min-width: 130px;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            {{-- Serial Number --}}
                            <td class="zap-index">{{ $products->firstItem() + $loop->index }}</td>

                            {{-- Product Image --}}
                            <td>
                                <div class="zap-thumb">
                                    <i class="fas fa-shoe-prints"></i>
                                    @if($product->image)
                                        <img src="{{ $product->image }}" alt="{{ $product->product_name }}">
                                    @endif
                                </div>
                            </td>

                            {{-- Product Details --}}
                            <td>
                                <div class="zap-prod-cell">
                                    <span class="zap-prod-name">{{ $product->product_name }}</span>

                                    <div class="zap-prod-meta">
                                        <span class="zap-code">{{ $product->product_code }}</span>

                                        @if($product->model_number)
                                            <span class="zap-model">Model: {{ $product->model_number }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

{{-- Category --}}
<td>
    @if($product->category)
        <span class="zap-badge is-info">
            <i class="fas fa-layer-group"></i>
            {{ $product->category->category_name }}
        </span>
    @else
        <span class="text-muted">Not assigned</span>
    @endif
</td>

{{-- Brand --}}
<td>
    @if($product->brand)
        <span class="zap-badge is-muted">
            <i class="fas fa-tag"></i>
            {{ $product->brand->brand_name }}
        </span>
    @else
        <span class="text-muted">Not assigned</span>
    @endif
</td>

                            {{-- Gender and Type --}}
                            <td>
                                <span class="zap-strong">{{ $product->gender ?? '—' }}</span>
                                <span class="zap-sub">{{ $product->shoe_type ?? '—' }}</span>
                            </td>

                            {{-- Purchase Price --}}
                            <td><span class="zap-price">₹{{ number_format((float) $product->default_purchase_price, 2) }}</span></td>

                            {{-- Retail Price --}}
                            <td><span class="zap-price is-retail">₹{{ number_format((float) $product->default_selling_price, 2) }}</span></td>

                            {{-- Wholesale Price --}}
                            <td><span class="zap-price">₹{{ number_format((float) $product->wholesale_selling_price, 2) }}</span></td>

                            {{-- Variants --}}
                            <td>
                                <span class="zap-badge is-info">{{ $product->variants->count() }}</span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($product->is_active)
                                    <span class="zap-badge has-dot is-active">Active</span>
                                @else
                                    <span class="zap-badge has-dot is-inactive">Inactive</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="zap-actions">

                                    {{-- View --}}
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="zap-icon-btn is-view"
                                       title="View Product">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="zap-icon-btn is-edit"
                                       title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="zap-icon-btn is-delete"
                                                title="Delete Product">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12" class="zap-empty">
                                <i class="fas fa-box-open big"></i>

                                <h6>No Products Found</h6>

                                <p class="mb-3">
                                    No products match your search.
                                    Add your first footwear product.
                                </p>

                                <a href="{{ route('products.create') }}" class="zap-btn is-primary">
                                    <i class="fas fa-plus"></i> Add First Product
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="zap-table-foot">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection