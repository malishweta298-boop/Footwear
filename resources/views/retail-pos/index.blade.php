@extends('layouts.admin')

@section('title', 'Retail POS Billing')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .pos-page {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        --pos-offset:5.6rem;
        color:var(--navy-2);
        font-family:var(--f-body);
        height:calc(100vh - var(--pos-offset));
        min-height:600px;
    }

    .pos-page * { box-sizing:border-box; }
    body:has(.pos-page) .app-footer { display:none; }

    .pos-form { height:100%; margin:0; display:flex; flex-direction:column; gap:.75rem; }
    .pos-grid { flex:1; min-height:0; display:grid; grid-template-columns:minmax(0,1.5fr) minmax(0,1fr); gap:1rem; }

    /* ---------- Top bar ---------- */
    .pos-topbar {
        position:relative; overflow:hidden; flex:none; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:14px; padding:.8rem 1.3rem; border-radius:24px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .pos-topbar::before {
        content:""; position:absolute; right:-60px; top:-110px; width:260px; height:260px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .pos-topbar > * { position:relative; z-index:1; }
    .pos-top-main { display:flex; align-items:center; gap:14px; }
    .pos-top-ico { width:46px; height:46px; flex:none; display:grid; place-items:center; border-radius:15px; background:#fff; color:var(--blue); font-size:1.15rem; box-shadow:0 10px 18px -12px rgba(18,41,74,.6); }
    .pos-top-title { margin:0; font-family:var(--f-head); font-size:1.3rem; font-weight:700; letter-spacing:-.02em; color:var(--navy); line-height:1.1; }
    .pos-top-sub { margin:2px 0 0; font-size:12.5px; color:#34527A; }

    .pos-head-fields { display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap; }
    .pos-field label { display:block; margin:0 0 2px 4px; font-size:9.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--royal); }
    .pos-field .form-select, .pos-field .form-control {
        min-height:38px; padding:5px 12px; border:1px solid transparent;
        border-radius:12px; background-color:#fff; color:var(--navy-2);
        font-size:12.5px; font-weight:600; box-shadow:0 8px 16px -12px rgba(18,41,74,.5);
    }
    .pos-field .form-select { min-width:210px; }
    .pos-field .form-select:focus, .pos-field .form-control:focus,
    .pos-fields .form-select:focus, .pos-fields .form-control:focus {
        outline:none; border-color:var(--blue); background-color:#fff;
        box-shadow:0 0 0 .15rem rgba(63,115,173,.18);
    }

    /* ---------- Panels ---------- */
    .pos-panel {
        display:flex; flex-direction:column; min-height:0; background:#fff;
        border-radius:26px; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }
    .pos-panel-head {
        flex:none; display:flex; align-items:center; justify-content:space-between;
        gap:12px; flex-wrap:wrap; padding:.95rem 1.3rem .8rem;
        border-bottom:1px solid var(--line);
    }
    .pos-panel-head h5 { margin:0; font-family:var(--f-head); font-size:1.15rem; font-weight:700; color:var(--navy); }
    .pos-panel-head small { display:block; margin-top:2px; font-size:12.5px; color:var(--muted); }
    .pos-pill { padding:4px 12px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    .pos-scroll { flex:1; min-height:0; overflow:auto; scrollbar-width:thin; scrollbar-color:var(--sky-md) transparent; }

    /* ---------- Buttons ---------- */
    .pos-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 20px; border:0; border-radius:14px;
        font:700 13px var(--f-body); cursor:pointer; white-space:nowrap;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .pos-btn:hover { transform:translateY(-1px); }
    .pos-btn:focus-visible { outline:2px solid var(--royal); outline-offset:2px; }
    .pos-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .pos-btn.is-primary:hover { color:#fff; }
    .pos-btn.is-primary:disabled { opacity:.65; transform:none; cursor:not-allowed; }
    .pos-btn.is-soft { background:var(--sky-lt); color:var(--royal); }
    .pos-btn.is-soft:hover { background:var(--royal); color:#fff; }
    .pos-btn.is-line { background:#fff; border:1px solid var(--line); color:var(--royal); }
    .pos-btn.is-line:hover { background:var(--mist); }
    .pos-btn.sm { padding:5px 12px; font-size:12px; border-radius:10px; }

    /* ---------- Catalog ---------- */
    .pos-tools { flex:none; padding:.9rem 1.3rem .3rem; display:flex; flex-direction:column; gap:.7rem; }
    .pos-search { display:flex; gap:10px; }
    .pos-search-box { position:relative; flex:1; margin:0; }
    .pos-search-box i { position:absolute; left:15px; top:50%; transform:translateY(-50%); font-size:13px; color:var(--muted); pointer-events:none; }
    .pos-search-box input {
        width:100%; min-height:42px; padding:8px 14px 8px 40px;
        border:1px solid var(--line); border-radius:14px;
        background:var(--mist); color:var(--navy-2); font-size:13.5px;
    }
    .pos-search-box input:focus { outline:none; border-color:var(--blue); background:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }

    .pos-cats { display:flex; gap:8px; overflow-x:auto; padding-bottom:4px; scrollbar-width:thin; scrollbar-color:var(--sky-md) transparent; }
    .pos-cat { flex:none; padding:7px 16px; border:1px solid var(--line); border-radius:999px; background:#fff; color:var(--royal); font:600 12.5px var(--f-body); cursor:pointer; }
    .pos-cat:hover { background:var(--mist); }
    .pos-cat.active { background:var(--royal); border-color:var(--royal); color:#fff; }

    .pos-sub-row {
        flex:none; display:flex; align-items:center; justify-content:space-between;
        margin:.5rem 1.3rem 0; padding-top:.7rem; border-top:1px solid var(--line);
    }
    .pos-sub-row strong { font-family:var(--f-head); font-size:.95rem; color:var(--navy); }

    .pos-products { display:grid; grid-template-columns:repeat(auto-fill,minmax(190px,1fr)); gap:14px; padding:.8rem 1.3rem 1.3rem; align-content:start; }
    .pos-product {
        display:flex; flex-direction:column; padding:8px; border:1px solid var(--line);
        border-radius:20px; background:#fff; text-align:left; cursor:pointer;
        font-family:var(--f-body); color:inherit;
        transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .pos-product:hover { transform:translateY(-3px); border-color:var(--sky); box-shadow:0 16px 26px -20px rgba(18,41,74,.6); }
    .pos-product:focus-visible { outline:2px solid var(--blue); outline-offset:2px; }
    .pos-product:disabled { cursor:not-allowed; opacity:.6; transform:none; box-shadow:none; }
    .pos-product-img { position:relative; aspect-ratio:16/10; border-radius:14px; overflow:hidden; display:grid; place-items:center; background:var(--mist); color:var(--sky); font-size:30px; }
    .pos-product-img img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
    .pos-product-body { padding:10px 4px 4px; display:flex; flex-direction:column; gap:2px; }
    .pos-product-name { font-weight:700; font-size:13.5px; line-height:1.3; color:var(--navy); display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; overflow:hidden; }
    .pos-product-meta { font-size:11.5px; color:var(--muted); }
    .pos-product-foot { display:flex; align-items:center; justify-content:space-between; margin-top:6px; }
    .pos-price { font-family:var(--f-head); font-size:1.05rem; font-weight:700; color:var(--navy); }
    .pos-stock { padding:2px 9px; border-radius:999px; background:var(--ok-soft); color:var(--ok); font-size:10.5px; font-weight:700; }
    .pos-stock.out { background:var(--bad-soft); color:var(--bad); }

    .pos-empty { grid-column:1 / -1; padding:2.2rem 1rem; text-align:center; color:var(--muted); font-size:13px; }
    .pos-empty i { display:block; margin-bottom:10px; font-size:30px; color:var(--sky); }
    .pos-empty b { display:block; margin-bottom:2px; font-family:var(--f-head); font-size:.95rem; color:var(--navy); }

    /* ---------- Bill panel: scrolling steps + pinned footer ---------- */
    .pos-bill-body { flex:1; min-height:0; display:flex; flex-direction:column; overflow:hidden; }

    .pos-bill-content {
        flex:1; min-height:0; display:flex; flex-direction:column; gap:.75rem;
        padding:.9rem 1.3rem; overflow-y:auto; overflow-x:hidden;
        scrollbar-width:thin; scrollbar-color:var(--sky-md) transparent;
    }

    .pos-sec { flex:none; padding:12px 14px; border:1px solid var(--line); border-radius:18px; background:#fff; }
    .pos-step { display:flex; align-items:center; gap:9px; margin:0 0 10px; }
    .pos-step-no { width:22px; height:22px; flex:none; display:grid; place-items:center; border-radius:50%; background:var(--royal); color:#fff; font:700 11px var(--f-head); }
    .pos-step strong { font-family:var(--f-head); font-size:.92rem; color:var(--navy); }
    .pos-step .pos-step-meta { margin-left:auto; font-size:12px; font-weight:600; color:var(--muted); }

    .pos-fields { display:grid; grid-template-columns:1fr 1fr; gap:.55rem; }
    .pos-fields label, .pos-bill-discount label {
        display:block; margin:0 0 3px 2px; font-size:10.5px; font-weight:700;
        letter-spacing:.06em; text-transform:uppercase; color:var(--navy-2);
    }
    .pos-fields .form-select, .pos-fields .form-control,
    .pos-bill-discount .form-select, .pos-bill-discount .form-control {
        width:100%; min-height:38px; padding:6px 12px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:13px; font-weight:600;
    }
    .pos-bill-discount { display:grid; grid-template-columns:1fr 1fr; gap:.55rem; }
    .pos-bill-discount .form-select:focus, .pos-bill-discount .form-control:focus {
        outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .15rem rgba(63,115,173,.18);
    }

    /* Cart */
    .pos-cart-wrap { display:flex; flex-direction:column; min-height:120px; max-height:240px; flex:none; }
    .pos-cart-wrap > .pos-scroll { flex:1; min-height:0; overflow-y:auto; border:1.5px dashed var(--line); border-radius:16px; background:#fff; }
    .pos-cart-wrap.has-items > .pos-scroll { border-style:solid; background:transparent; border-color:transparent; }
    .pos-lines { padding:2px; display:flex; flex-direction:column; gap:8px; min-height:100%; }
    .pos-lines > .pos-empty { margin:auto; padding:1.4rem 1rem; }

    .pos-line { display:grid; grid-template-columns:1fr auto; gap:6px 10px; padding:10px 12px; border-radius:16px; background:var(--mist); }
    .pos-line-name { font-weight:700; font-size:13px; color:var(--navy); line-height:1.25; }
    .pos-line-meta { font-size:11.5px; color:var(--muted); }
    .pos-remove { width:28px; height:28px; display:grid; place-items:center; border:0; border-radius:9px; background:var(--bad-soft); color:var(--bad); font-size:11px; cursor:pointer; }
    .pos-remove:hover { background:var(--bad); color:#fff; }
    .pos-line-controls { grid-column:1 / -1; display:grid; grid-template-columns:auto auto 1fr; gap:10px; align-items:center; }
    .pos-inl { display:flex; align-items:center; gap:5px; margin:0; font-size:9.5px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; color:var(--muted); }
    .pos-inl .pos-mini { width:60px; }
    .pos-mini { width:100%; min-height:32px; padding:4px 10px; border:1px solid var(--line); border-radius:10px; background:#fff; color:var(--navy-2); font-size:13px; font-weight:600; }
    .pos-mini:focus { outline:none; border-color:var(--blue); box-shadow:0 0 0 .15rem rgba(63,115,173,.18); }
    .pos-line-total { text-align:right; font-family:var(--f-head); font-size:1.02rem; font-weight:700; color:var(--navy); }
    .pos-line-total small { display:block; font-family:var(--f-body); font-size:10.5px; font-weight:500; color:var(--muted); }

    /* Summary rows */
    .pos-totals { display:flex; flex-direction:column; font-size:13px; }
    .pos-totals div { display:flex; justify-content:space-between; gap:8px; padding:6px 0; border-bottom:1px dashed var(--line); }
    .pos-totals div:last-child { border-bottom:0; padding-bottom:0; }
    .pos-totals span { color:var(--muted); }
    .pos-totals strong { color:var(--navy); font-weight:700; }

    /* Payment */
    .pos-pay-sum { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:10px; }
    .pos-pay-sum > div { flex:1; min-width:120px; display:flex; justify-content:space-between; gap:8px; padding:7px 12px; border-radius:12px; background:var(--mist); font-size:12px; }
    .pos-pay-sum span { color:var(--muted); }
    .pos-pay-sum strong { color:var(--navy); }
    .pos-pay-sum .due { background:var(--bad-soft); }
    .pos-pay-sum .due strong { color:var(--bad); }
    .pos-pay-sum .clear { background:var(--ok-soft); }
    .pos-pay-sum .clear strong { color:var(--ok); }

    #paymentRows { display:flex; flex-direction:column; gap:6px; max-height:150px; overflow-y:auto; overflow-x:hidden; scrollbar-width:thin; }
    .pos-pay { display:grid; grid-template-columns:minmax(90px,118px) minmax(70px,1fr) 30px; gap:6px; align-items:center; }
    .pos-pay .pos-mini { min-height:34px; min-width:0; }
    .pos-pay .pos-ref { grid-column:1 / -1; }

    /* Pinned footer */
    .pos-bill-foot { flex:none; padding:.8rem 1.3rem 1rem; border-top:1px solid var(--line); background:#fff; }
    .pos-grand {
        display:flex; align-items:center; justify-content:space-between; margin-bottom:.7rem;
        padding:.65rem 1rem; border-radius:16px; background:linear-gradient(135deg,var(--navy),var(--royal)); color:#fff;
    }
    .pos-grand span { font-family:var(--f-head); font-weight:600; font-size:.95rem; letter-spacing:.02em; opacity:.92; }
    .pos-grand strong { font-family:var(--f-head); font-size:1.6rem; font-weight:800; color:#fff; }
    .pos-bill-actions { display:grid; grid-template-columns:.8fr 1.4fr; gap:10px; }
    .pos-bill-actions .pos-btn { min-height:44px; padding:11px 12px; }

    .pos-alert { flex:none; margin:0; padding:.55rem 1rem; border:0; border-radius:14px; font-size:13px; font-weight:600; max-height:84px; overflow:auto; }
    .pos-alert.ok { background:var(--ok-soft); color:var(--ok); }
    .pos-alert.bad { background:var(--bad-soft); color:var(--bad); }
    .pos-alert ul { margin:.2rem 0 0; padding-left:1.1rem; }

    @media (max-width:991.98px) {
        .pos-page { height:auto; min-height:0; }
        body:has(.pos-page) .app-footer { display:block; }
        .pos-form { height:auto; }
        .pos-grid { grid-template-columns:1fr; }
        .pos-catalog { max-height:600px; }
        .pos-bill { min-height:650px; }
        .pos-bill-body { min-height:600px; overflow:visible; }
        .pos-bill-content { overflow:visible; }
        .pos-cart-wrap { max-height:380px; }
        .pos-field .form-select { min-width:0; width:100%; }
        .pos-head-fields { width:100%; }
        .pos-head-fields .pos-field { flex:1; }
    }
    @media (max-width:575.98px) {
        .pos-products { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .pos-fields, .pos-bill-discount { grid-template-columns:1fr; }
        .pos-line-controls { grid-template-columns:auto auto; }
        .pos-line-total { grid-column:1 / -1; text-align:left; }
        .pos-search { flex-direction:column; }
    }
    @media (prefers-reduced-motion:reduce) {
        .pos-btn, .pos-product { transition:none; }
        .pos-btn:hover, .pos-product:hover { transform:none; }
    }
</style>

<div class="container-fluid pos-page">

    <form method="POST" action="{{ route('retail-pos.checkout') }}" id="posCheckoutForm" class="pos-form">
        @csrf

        {{-- TOP BAR: page title + billing details --}}
        <div class="pos-topbar">
            <div class="pos-top-main">
                <div class="pos-top-ico"><i class="fas fa-cash-register"></i></div>
                <div>
                    <h3 class="pos-top-title">Retail POS Billing</h3>
                    <p class="pos-top-sub">Select branch, add products and generate the invoice.</p>
                </div>
            </div>

            <div class="pos-head-fields">
                <div class="pos-field">
                    <label for="branch_id">Branch *</label>
                    <select name="branch_id" id="branch_id" class="form-select" required>
                        <option value="">Select branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ (string) old('branch_id', $selectedBranchId) === (string) $branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }} ({{ $branch->branch_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pos-field">
                    <label for="sale_date">Sale Date *</label>
                    <input type="date" name="sale_date" id="sale_date" class="form-control"
                           value="{{ old('sale_date', now()->format('Y-m-d')) }}" required>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="pos-alert ok alert alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="pos-alert bad">
                Please correct the following:
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="pos-grid">

            {{-- LEFT: PRODUCT CATALOG --}}
            <section class="pos-panel pos-catalog">

                <div class="pos-panel-head">
                    <div>
                        <h5>Product Catalog</h5>
                        <small>Search or browse by category, then tap a product to add it</small>
                    </div>
                    <span class="pos-pill" id="productCount">0 Products</span>
                </div>

                <div class="pos-tools">
                    <div class="pos-search">
                        <label class="pos-search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="productSearch" autocomplete="off"
                                   placeholder="Search product name, SKU or barcode...">
                        </label>

                        <button type="button" class="pos-btn is-primary" id="searchButton">
                            <i class="fas fa-barcode"></i> Scan Barcode
                        </button>
                    </div>

                    <div class="pos-cats" id="posCategoryButtons">
                        <button type="button" class="pos-cat active" data-category-id="">All Products</button>
                        @foreach($categories as $category)
                            <button type="button" class="pos-cat" data-category-id="{{ $category->id }}">
                                {{ $category->category_name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pos-sub-row">
                    <strong>Available Products</strong>
                </div>

                <div class="pos-scroll">
                    <div id="productResults" class="pos-products">
                        <div class="pos-empty">
                            <i class="fas fa-shoe-prints"></i>
                            Select a branch, then pick a category or search for a product.
                        </div>
                    </div>
                </div>
            </section>

            {{-- RIGHT: CURRENT BILL --}}
            <aside class="pos-panel pos-bill">

                <div class="pos-panel-head">
                    <div>
                        <h5>Current Bill</h5>
                        <small>New transaction</small>
                    </div>
                    <span class="pos-pill" id="cartCount">0 Items</span>
                </div>

                <div class="pos-bill-body">

                    {{-- STEPS (scrollable) --}}
                    <div class="pos-bill-content">

                        {{-- 1. Customer --}}
                        <div class="pos-sec">
                            <div class="pos-step">
                                <span class="pos-step-no">1</span>
                                <strong>Customer Details</strong>
                            </div>

                            <div class="pos-fields">
                                <div>
                                    <label for="customer_id">Customer</label>
                                    <select name="customer_id" id="customer_id" class="form-select">
                                        <option value="">Walk-in Customer</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}"
                                                {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>
                                                {{ $customer->customer_name }} - {{ $customer->phone }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="notes">Notes</label>
                                    <input type="text" name="notes" id="notes" class="form-control"
                                           value="{{ old('notes') }}" placeholder="Optional invoice notes">
                                </div>
                            </div>
                        </div>

                        {{-- 2. Cart --}}
                        <div class="pos-sec">
                            <div class="pos-step">
                                <span class="pos-step-no">2</span>
                                <strong>Cart Items</strong>
                            </div>

                            <div class="pos-cart-wrap" id="cartWrap">
                                <div class="pos-scroll">
                                    <div class="pos-lines" id="cartBody"></div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Bill discount --}}
                        <div class="pos-sec">
                            <div class="pos-step">
                                <span class="pos-step-no">3</span>
                                <strong>Bill Discount</strong>
                            </div>

                            <div class="pos-bill-discount">
                                <div>
                                    <label for="bill_discount_type">Discount Type</label>
                                    <select name="bill_discount_type" id="bill_discount_type" class="form-select">
                                        <option value="percentage" {{ old('bill_discount_type', 'percentage') === 'percentage' ? 'selected' : '' }}>
                                            Percentage (%)
                                        </option>
                                        <option value="fixed" {{ old('bill_discount_type') === 'fixed' ? 'selected' : '' }}>
                                            Fixed Amount (₹)
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label for="bill_discount_value">Discount Value</label>
                                    <input type="number"
                                           name="bill_discount_value"
                                           id="bill_discount_value"
                                           class="form-control"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('bill_discount_value', 0) }}"
                                           placeholder="Enter discount">
                                </div>
                            </div>
                        </div>

                        {{-- 4. Bill summary --}}
                        <div class="pos-sec">
                            <div class="pos-step">
                                <span class="pos-step-no">4</span>
                                <strong>Bill Summary</strong>
                            </div>

                            <div class="pos-totals">
                                <div><span>Subtotal</span><strong id="subtotalDisplay">₹0.00</strong></div>
                                <div><span>Item Discount</span><strong id="discountDisplay">₹0.00</strong></div>
                                <div><span>Bill Discount</span><strong id="billDiscountDisplay">₹0.00</strong></div>
                                <div><span>Taxable Amount</span><strong id="taxableDisplay">₹0.00</strong></div>
                                <div><span>GST</span><strong id="gstDisplay">₹0.00</strong></div>
                            </div>
                        </div>

                        {{-- 5. Payment --}}
                        <div class="pos-sec">
                            <div class="pos-step">
                                <span class="pos-step-no">5</span>
                                <strong>Payment</strong>

                                <button type="button" class="pos-btn is-soft sm pos-step-meta" id="addPaymentButton">
                                    <i class="fas fa-plus"></i> Add Payment
                                </button>
                            </div>

                            <div class="pos-pay-sum">
                                <div><span>Paid</span><strong id="paidDisplay">₹0.00</strong></div>
                                <div id="balanceWrap"><span>Balance</span><strong id="balanceDisplay">₹0.00</strong></div>
                            </div>

                            <div id="paymentRows"></div>
                        </div>

                    </div>

                    {{-- PINNED FOOTER: grand total + actions --}}
                    <div class="pos-bill-foot">
                        <div class="pos-grand">
                            <span>Grand Total</span>
                            <strong id="grandTotalDisplay">₹0.00</strong>
                        </div>

                        <div class="pos-bill-actions">
                            <button type="button" class="pos-btn is-line" id="clearBillButton">
                                <i class="fas fa-rotate-left"></i> Clear
                            </button>

                            <button type="submit" class="pos-btn is-primary" id="checkoutButton"
                                    title="Stock will be deducted after successful checkout">
                                <i class="fas fa-check-circle"></i> Generate Bill
                            </button>
                        </div>
                    </div>

                </div>
            </aside>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('productSearch');
    const searchButton = document.getElementById('searchButton');
    const resultsBox = document.getElementById('productResults');
    const branchSelect = document.getElementById('branch_id');
    const cartBody = document.getElementById('cartBody');
    const paymentRows = document.getElementById('paymentRows');
    const categoryBtns = document.getElementById('posCategoryButtons');
    const productCount = document.getElementById('productCount');

    const billDiscountType = document.getElementById('bill_discount_type');
    const billDiscountValue = document.getElementById('bill_discount_value');

    const taxPricingPolicy = @json($taxPricingPolicy ?? 'exclusive');

    let cart = [];
    let payments = [];
    let selectedCategoryId = '';
    let browsingCatalog = false;
    let searchTimer = null;
    let searchSeq = 0;

    const money = value => '₹' + Number(value || 0).toFixed(2);
    const roundMoney = value => Math.round((Number(value || 0) + Number.EPSILON) * 100) / 100;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[c]);
    }

    /* TOTAL CALCULATIONS */

    function lineBaseAmounts(item) {
        const lineSubtotal = roundMoney(item.price * item.quantity);
        const lineDiscount = roundMoney(lineSubtotal * item.discount / 100);
        const discounted = roundMoney(Math.max(0, lineSubtotal - lineDiscount));

        return { lineSubtotal, lineDiscount, discounted };
    }

    function billDiscountAmount(baseAmount) {
        const type = billDiscountType.value;
        const value = Math.max(0, Number(billDiscountValue.value) || 0);

        if (baseAmount <= 0 || value <= 0) return 0;

        if (type === 'percentage') {
            return roundMoney(baseAmount * Math.min(value, 100) / 100);
        }

        return roundMoney(Math.min(value, baseAmount));
    }

    function totals() {
        let subtotal = 0;
        let itemDiscount = 0;
        let discountBase = 0;

        const bases = cart.map(item => {
            const amounts = lineBaseAmounts(item);

            subtotal += amounts.lineSubtotal;
            itemDiscount += amounts.lineDiscount;
            discountBase += amounts.discounted;

            return { item, ...amounts };
        });

        subtotal = roundMoney(subtotal);
        itemDiscount = roundMoney(itemDiscount);
        discountBase = roundMoney(discountBase);

        const billDiscount = billDiscountAmount(discountBase);

        let taxable = 0;
        let gst = 0;
        let grand = 0;
        let allocatedBillDiscount = 0;

        bases.forEach((entry, index) => {
            let allocatedDiscount = 0;

            if (billDiscount > 0 && discountBase > 0) {
                if (index === bases.length - 1) {
                    allocatedDiscount = roundMoney(billDiscount - allocatedBillDiscount);
                } else {
                    allocatedDiscount = roundMoney(
                        billDiscount * entry.discounted / discountBase
                    );

                    allocatedBillDiscount = roundMoney(
                        allocatedBillDiscount + allocatedDiscount
                    );
                }
            }

            allocatedDiscount = Math.max(
                0,
                Math.min(entry.discounted, allocatedDiscount)
            );

            const discountedAfterBill = roundMoney(
                Math.max(0, entry.discounted - allocatedDiscount)
            );

            let lineTaxable;
            let lineGst;
            let lineTotal;

            if (taxPricingPolicy === 'inclusive') {
                lineTaxable = entry.item.gst > 0
                    ? roundMoney(discountedAfterBill / (1 + entry.item.gst / 100))
                    : discountedAfterBill;

                lineGst = roundMoney(discountedAfterBill - lineTaxable);
                lineTotal = discountedAfterBill;
            } else {
                lineTaxable = discountedAfterBill;
                lineGst = roundMoney(lineTaxable * entry.item.gst / 100);
                lineTotal = roundMoney(lineTaxable + lineGst);
            }

            taxable = roundMoney(taxable + lineTaxable);
            gst = roundMoney(gst + lineGst);
            grand = roundMoney(grand + lineTotal);
        });

        return {
            subtotal,
            discount: itemDiscount,
            billDiscount,
            taxable: roundMoney(taxable),
            gst: roundMoney(gst),
            grand: roundMoney(grand)
        };
    }

    /* CART */

    function renderCart() {
        if (!cart.length) {
            cartBody.innerHTML = `
                <div class="pos-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <b>Your cart is empty</b>
                    Select products from the catalog to start billing.
                </div>`;
        } else {
            cartBody.innerHTML = cart.map((item, index) => {
                const a = lineBaseAmounts(item);

                return `
                    <div class="pos-line">
                        <div>
                            <div class="pos-line-name">${escapeHtml(item.name)}</div>
                            <div class="pos-line-meta">
                                ${escapeHtml(item.sku || '')}
                                ${item.size ? ' · ' + escapeHtml(item.size) : ''}
                                ${item.colour ? ' · ' + escapeHtml(item.colour) : ''}
                                · Avail: ${item.stock}
                            </div>
                        </div>

                        <button type="button" class="pos-remove remove-item"
                                data-index="${index}" title="Remove" aria-label="Remove item">
                            <i class="fas fa-trash"></i>
                        </button>

                        <div class="pos-line-controls">
                            <label class="pos-inl">
                                <span>Qty</span>
                                <input type="number" class="pos-mini cart-quantity"
                                       data-index="${index}"
                                       name="items[${index}][quantity]"
                                       min="0.001" max="${item.stock}" step="0.001"
                                       value="${item.quantity}">
                            </label>

                            <label class="pos-inl">
                                <span>Disc %</span>
                                <input type="number" class="pos-mini cart-discount"
                                       data-index="${index}"
                                       name="items[${index}][discount_percentage]"
                                       min="0" max="100" step="0.01"
                                       value="${item.discount}">
                            </label>

                            <div class="pos-line-total">
                                ${money(a.discounted)}
                                <small>@ ${money(item.price)}</small>
                            </div>
                        </div>

                        <input type="hidden"
                               name="items[${index}][product_variant_id]"
                               value="${escapeHtml(item.id)}">
                    </div>`;
            }).join('');
        }

        document.getElementById('cartWrap')
            .classList.toggle('has-items', cart.length > 0);

        document.getElementById('cartCount').textContent =
            cart.length + (cart.length === 1 ? ' Item' : ' Items');

        updateSummary();
    }

    function updateSummary() {
        const t = totals();

        document.getElementById('subtotalDisplay').textContent = money(t.subtotal);
        document.getElementById('discountDisplay').textContent = money(t.discount);
        document.getElementById('billDiscountDisplay').textContent = money(t.billDiscount);
        document.getElementById('taxableDisplay').textContent = money(t.taxable);
        document.getElementById('gstDisplay').textContent = money(t.gst);
        document.getElementById('grandTotalDisplay').textContent = money(t.grand);

        updatePayments();
    }

    /* PAYMENTS */

    const methods = [
        ['cash', 'Cash'],
        ['card', 'Card'],
        ['upi', 'UPI'],
        ['bank_transfer', 'Bank Transfer']
    ];

    function paidTotal() {
        return payments.reduce((sum, payment) => {
            return sum + Math.max(0, Number(payment.amount) || 0);
        }, 0);
    }

    function updatePayments() {
        const grand = totals().grand;
        const paid = paidTotal();
        const balance = Math.max(0, grand - paid);

        document.getElementById('paidDisplay').textContent = money(paid);
        document.getElementById('balanceDisplay').textContent = money(balance);

        const wrap = document.getElementById('balanceWrap');

        wrap.classList.toggle('due', balance > 0.004);
        wrap.classList.toggle('clear', balance <= 0.004 && grand > 0);
    }

    function renderPayments() {
        paymentRows.innerHTML = '';

        payments.forEach((payment, index) => {
            const row = document.createElement('div');
            row.className = 'pos-pay payment-row';

            row.innerHTML = `
                <select class="pos-mini payment-method"
                        data-index="${index}"
                        name="payments[${index}][payment_method]"
                        aria-label="Payment method">

                    ${methods.map(method => `
                        <option value="${method[0]}"
                            ${payment.method === method[0] ? 'selected' : ''}>
                            ${method[1]}
                        </option>
                    `).join('')}

                </select>

                <input type="number"
                       class="pos-mini payment-amount"
                       data-index="${index}"
                       name="payments[${index}][amount]"
                       min="0"
                       step="0.01"
                       value="${escapeHtml(payment.amount)}"
                       placeholder="Amount"
                       aria-label="Amount">

                <button type="button"
                        class="pos-remove remove-payment"
                        data-index="${index}"
                        title="Remove payment"
                        aria-label="Remove payment">
                    <i class="fas fa-times"></i>
                </button>

                ${payment.method !== 'cash' ? `
                    <input type="text"
                           class="pos-mini pos-ref payment-reference"
                           data-index="${index}"
                           name="payments[${index}][transaction_reference]"
                           value="${escapeHtml(payment.reference)}"
                           placeholder="Reference / transaction ID (optional)">
                ` : ''}
            `;

            paymentRows.appendChild(row);
        });

        updatePayments();
    }

    function addPayment(amount = 0, method = 'cash') {
        payments.push({
            amount: Math.max(0, Number(amount) || 0).toFixed(2),
            method: method,
            reference: ''
        });

        renderPayments();
    }

    /* PRODUCT SEARCH */

    function emptyState(icon, text) {
        resultsBox.innerHTML = `
            <div class="pos-empty">
                <i class="fas ${icon}"></i>
                ${escapeHtml(text)}
            </div>`;
    }

    async function searchProducts(silent = false) {
        const query = searchInput.value.trim();
        const branchId = branchSelect.value;

        if (!query && !browsingCatalog) {
            emptyState('fa-shoe-prints', 'Select a branch, then pick a category or search for a product.');
            productCount.textContent = '0 Products';
            return;
        }

        if (!branchId) {
            if (!silent) alert('Please select a branch first.');
            return;
        }

        const seq = ++searchSeq;

        emptyState('fa-spinner fa-spin', 'Loading products...');

        try {
            const url = new URL(
                @json(route('retail-pos.product-lookup')),
                window.location.origin
            );

            url.searchParams.set('branch_id', branchId);

            if (query) {
                url.searchParams.set('q', query);
            } else if (selectedCategoryId) {
                url.searchParams.set('category_id', selectedCategoryId);
            }

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Product search failed.');
            }

            const products = await response.json();

            if (seq !== searchSeq) return;

            productCount.textContent =
                products.length + (products.length === 1 ? ' Product' : ' Products');

            if (!products.length) {
                emptyState('fa-box-open', 'No products found.');
                return;
            }

            resultsBox.innerHTML = '';

            products.forEach(product => {
                const out = Number(product.available_stock) <= 0;
                const card = document.createElement('button');

                card.type = 'button';
                card.className = 'pos-product';
                card.disabled = out;
                card.title = out ? 'Out of stock' : 'Add to bill';

                const image = product.image
                    ? `<i class="fas fa-shoe-prints"></i>
                       <img src="${escapeHtml(product.image)}"
                            alt=""
                            loading="lazy"
                            onerror="this.remove()">`
                    : '<i class="fas fa-shoe-prints"></i>';

                card.innerHTML = `
                    <div class="pos-product-img">${image}</div>

                    <div class="pos-product-body">
                        <div class="pos-product-name">
                            ${escapeHtml(product.product_name)}
                        </div>

                        <div class="pos-product-meta">
                            ${escapeHtml(product.size || '—')} ·
                            ${escapeHtml(product.colour || '—')}
                        </div>

                        <div class="pos-product-meta">
                            SKU: ${escapeHtml(product.sku || '—')}
                        </div>

                        <div class="pos-product-foot">
                            <span class="pos-price">
                                ${money(product.selling_price)}
                            </span>

                            <span class="pos-stock ${out ? 'out' : ''}">
                                ${out ? 'Out of stock' : 'Stock: ' + escapeHtml(product.available_stock)}
                            </span>
                        </div>
                    </div>`;

                card.addEventListener('click', () => addToCart(product));
                resultsBox.appendChild(card);
            });

        } catch (error) {
            console.error(error);

            if (seq === searchSeq) {
                emptyState('fa-triangle-exclamation', 'Unable to load products. Please try again.');
            }
        }
    }

    function addToCart(product) {
        if (Number(product.available_stock) <= 0) {
            alert('This product is out of stock in the selected branch.');
            return;
        }

        const existing = cart.find(item => String(item.id) === String(product.id));

        if (existing) {
            if (existing.quantity + 1 > Number(existing.stock)) {
                alert('Available stock limit reached.');
                return;
            }

            existing.quantity += 1;
        } else {
            cart.push({
                id: product.id,
                name: product.product_name,
                sku: product.sku,
                size: product.size,
                colour: product.colour,
                price: Number(product.selling_price),
                gst: Number(product.gst_rate),
                stock: Number(product.available_stock),
                quantity: 1,
                discount: 0
            });
        }

        renderCart();
    }

    /* BILL DISCOUNT EVENTS */

    function updateBillDiscountInput() {
        const isPercentage = billDiscountType.value === 'percentage';

        billDiscountValue.max = isPercentage ? '100' : '';
        billDiscountValue.placeholder = isPercentage
            ? 'Enter percentage'
            : 'Enter amount';

        const value = Number(billDiscountValue.value) || 0;

        if (isPercentage && value > 100) {
            billDiscountValue.value = '100';
        }

        updateSummary();
    }

    billDiscountType.addEventListener('change', function () {
        billDiscountValue.value = '0';
        updateBillDiscountInput();
    });

    billDiscountValue.addEventListener('input', function () {
        const value = Number(billDiscountValue.value);

        if (billDiscountType.value === 'percentage' && value > 100) {
            billDiscountValue.value = '100';
        }

        if (value < 0) {
            billDiscountValue.value = '0';
        }

        updateSummary();
    });

    /* SEARCH BUTTON */

    searchButton.addEventListener('click', function () {
        browsingCatalog = true;
        searchProducts();
    });

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(searchTimer);
            browsingCatalog = true;
            searchProducts();
        }
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            const query = searchInput.value.trim();

            if (query.length >= 2) {
                browsingCatalog = true;
                searchProducts(true);
            } else if (!query && browsingCatalog) {
                searchProducts(true);
            }
        }, 350);
    });

    /* CATEGORY FILTER */

    categoryBtns.addEventListener('click', function (event) {
        const button = event.target.closest('.pos-cat');

        if (!button) return;

        selectedCategoryId = button.dataset.categoryId || '';
        browsingCatalog = true;
        searchInput.value = '';

        categoryBtns.querySelectorAll('.pos-cat').forEach(item => {
            item.classList.remove('active');
        });

        button.classList.add('active');
        searchProducts();
    });

    /* CART INPUTS */

    cartBody.addEventListener('change', function (event) {
        const index = Number(event.target.dataset.index);

        if (Number.isNaN(index) || !cart[index]) return;

        if (event.target.classList.contains('cart-quantity')) {
            const quantity = Number(event.target.value);

            if (!quantity || quantity <= 0 || quantity > cart[index].stock) {
                alert('Enter a valid quantity within available stock.');
                event.target.value = cart[index].quantity;
                return;
            }

            cart[index].quantity = quantity;
            renderCart();
        }

        if (event.target.classList.contains('cart-discount')) {
            const discount = Number(event.target.value);

            if (Number.isNaN(discount) || discount < 0 || discount > 100) {
                alert('Discount must be between 0 and 100.');
                event.target.value = cart[index].discount;
                return;
            }

            cart[index].discount = discount;
            renderCart();
        }
    });

    /* REMOVE CART ITEM */

    cartBody.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (!button) return;

        const index = Number(button.dataset.index);

        if (Number.isNaN(index) || !cart[index]) return;

        cart.splice(index, 1);
        renderCart();
    });

    /* ADD PAYMENT */

    document.getElementById('addPaymentButton').addEventListener('click', function (event) {
        event.preventDefault();

        const remaining = Math.max(0, totals().grand - paidTotal());

        addPayment(remaining, 'cash');
    });

    /* PAYMENT INPUT */

    paymentRows.addEventListener('input', function (event) {
        const index = Number(event.target.dataset.index);

        if (Number.isNaN(index) || !payments[index]) return;

        if (event.target.classList.contains('payment-amount')) {
            payments[index].amount = event.target.value;
            updatePayments();
        }

        if (event.target.classList.contains('payment-reference')) {
            payments[index].reference = event.target.value;
        }
    });

    /* PAYMENT METHOD */

    paymentRows.addEventListener('change', function (event) {
        if (!event.target.classList.contains('payment-method')) return;

        const index = Number(event.target.dataset.index);

        if (Number.isNaN(index) || !payments[index]) return;

        payments[index].method = event.target.value;
        renderPayments();
    });

    /* REMOVE PAYMENT */

    paymentRows.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-payment');

        if (!button) return;

        const index = Number(button.dataset.index);

        if (Number.isNaN(index) || !payments[index]) return;

        payments.splice(index, 1);
        renderPayments();
    });

    /* BRANCH CHANGE */

    branchSelect.addEventListener('change', function () {
        cart = [];
        renderCart();

        browsingCatalog = Boolean(branchSelect.value);
        searchInput.value = '';

        searchSeq++;
        searchProducts(true);
    });

    /* CLEAR BILL */

    document.getElementById('clearBillButton').addEventListener('click', function () {
        if (cart.length && !confirm('Clear all items from this bill?')) {
            return;
        }

        cart = [];
        payments = [];

        billDiscountType.value = 'percentage';
        billDiscountValue.value = '0';
        updateBillDiscountInput();

        renderCart();
        addPayment(0, 'cash');
    });

    /* CHECKOUT */

    document.getElementById('posCheckoutForm').addEventListener('submit', function (event) {
        if (!cart.length) {
            event.preventDefault();
            alert('Please add at least one product.');
            return;
        }

        if (!branchSelect.value) {
            event.preventDefault();
            alert('Please select a branch.');
            return;
        }

        const discountValue = Number(billDiscountValue.value);

        if (!Number.isFinite(discountValue) || discountValue < 0) {
            event.preventDefault();
            alert('Enter a valid bill discount.');
            return;
        }

        if (billDiscountType.value === 'percentage' && discountValue > 100) {
            event.preventDefault();
            alert('Percentage discount cannot exceed 100%.');
            return;
        }

        const grand = totals().grand;
        const paid = paidTotal();

        if (paid > grand + 0.001) {
            event.preventDefault();
            alert('Payment cannot exceed the invoice total.');
            return;
        }

        if (paid < grand && !document.getElementById('customer_id').value) {
            event.preventDefault();
            alert('Select a customer when allowing an unpaid balance.');
            return;
        }

        if (paid <= 0) {
            event.preventDefault();
            alert('Please enter at least one payment.');
            return;
        }

        const validPayments = payments.every(payment => {
            return Number(payment.amount) > 0 &&
                methods.some(method => method[0] === payment.method);
        });

        if (!validPayments) {
            event.preventDefault();
            alert('Please enter a valid amount and payment method for every payment row.');
            return;
        }

        const button = document.getElementById('checkoutButton');

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    });

    /* INITIAL LOAD */

    renderCart();
    updateBillDiscountInput();
    addPayment(0, 'cash');

    if (branchSelect.value) {
        browsingCatalog = true;
        searchProducts(true);
    }

});
</script>

@endsection