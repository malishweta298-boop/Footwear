@extends('layouts.admin')

@section('title', 'Wholesale Billing')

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

    /* ---------- Hero ---------- */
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
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; white-space:nowrap;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-edit { background:var(--mist); color:var(--blue); }
    .zap-ui .zap-btn.is-edit:hover { background:var(--blue); color:#fff; }
    .zap-ui .zap-btn.sm { padding:7px 16px; font-size:12.5px; }
    .zap-ui .zap-icon-btn {
        width:34px; height:34px; flex:none; display:inline-grid; place-items:center; border:1px solid transparent;
        border-radius:11px; font-size:13px; cursor:pointer; padding:0; background:var(--bad-soft); color:var(--bad);
        transition:background .2s ease, color .2s ease, transform .2s ease;
    }
    .zap-ui .zap-icon-btn:hover { background:var(--bad); color:#fff; transform:translateY(-2px); }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert-danger ul { font-weight:500; padding-left:1.2rem; }

    /* ---------- Card ---------- */
    .zap-ui .card {
        border:0; border-radius:26px; background:#fff !important; overflow:hidden; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 24px; background:#fff !important; border-bottom:1px solid var(--line); }
    .zap-ui .card-title { margin:0; font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:10px; }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .card-body { padding:24px; background:#fff !important; }
    .zap-ui .zap-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zap-count-pill { padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal); font-size:11.5px; font-weight:700; white-space:nowrap; }

    /* ---------- Form ---------- */
    .zap-ui .zap-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:18px; }
    .zap-ui .form-label { display:block; font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .req { color:var(--bad); }
    .zap-ui .form-control, .zap-ui .form-select {
        width:100%; padding:10px 14px; border:1px solid var(--line); border-radius:12px;
        background-color:var(--mist) !important; color:var(--navy-2) !important; font-size:14px;
    }
    .zap-ui .form-control::placeholder { color:#8FA3BA; }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff !important; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .zap-hint { margin-top:5px; font-size:11.5px; color:var(--muted); }

    /* ---------- Steps (Category -> Products) ---------- */
    .zap-ui .zap-steps { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:16px; }
    .zap-ui .zap-step { display:inline-flex; align-items:center; gap:8px; padding:6px 14px; border-radius:999px; background:var(--mist); color:var(--muted); font-size:12px; font-weight:700; }
    .zap-ui .zap-step b { width:20px; height:20px; display:grid; place-items:center; border-radius:50%; background:#fff; color:var(--muted); font-size:11px; }
    .zap-ui .zap-step.on { background:var(--navy); color:#fff; }
    .zap-ui .zap-step.on b { background:var(--sky); color:var(--navy); }
    .zap-ui .zap-step.done { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-step.done b { background:var(--ok); color:#fff; }
    .zap-ui .zap-step-line { width:26px; height:2px; background:var(--line); }

    /* ---------- Category tiles ---------- */
    .zap-ui .zap-cats { display:grid; grid-template-columns:repeat(auto-fill,minmax(170px,1fr)); gap:12px; margin-bottom:16px; }
    .zap-ui .zap-cat {
        display:flex; align-items:center; gap:12px; padding:14px 16px; border:1px solid var(--line); border-radius:18px;
        background:#fff; color:var(--navy); text-align:left; cursor:pointer;
        transition:transform .2s ease, background .2s ease, border-color .2s ease, color .2s ease;
    }
    .zap-ui .zap-cat i { width:38px; height:38px; flex:none; display:grid; place-items:center; border-radius:12px; background:var(--sky-lt); color:var(--blue); transition:background .2s, color .2s; }
    .zap-ui .zap-cat span { display:block; font-weight:700; font-size:13.5px; line-height:1.25; }
    .zap-ui .zap-cat small { display:block; font-size:11.5px; color:var(--muted); font-weight:500; }
    .zap-ui .zap-cat:hover { transform:translateY(-3px); background:var(--mist); border-color:var(--sky); }
    .zap-ui .zap-cat:focus-visible { outline:2px solid var(--royal); outline-offset:2px; }
    .zap-ui .zap-cat.active { background:var(--navy); border-color:var(--navy); color:#fff; }
    .zap-ui .zap-cat.active small { color:var(--sky-md); }
    .zap-ui .zap-cat.active i { background:rgba(255,255,255,.16); color:#fff; }

    .zap-ui .zap-pickbar { display:none; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:12px; padding:10px 14px; border-radius:16px; background:var(--mist); }
    .zap-ui .zap-pickbar.show { display:flex; }
    .zap-ui .zap-pickbar strong { color:var(--navy); }
    .zap-ui .zap-pickbar span { font-size:13px; color:var(--muted); font-weight:600; }

    .zap-ui .zap-note-box { padding:26px 16px; text-align:center; border:1px dashed var(--sky-md); border-radius:18px; color:var(--muted); font-weight:600; margin-bottom:16px; }
    .zap-ui .zap-note-box i { display:block; margin-bottom:8px; font-size:26px; color:var(--sky); }
    .zap-ui .zap-note-box.err { color:var(--bad); border-color:var(--bad); }

    /* ---------- Product search ---------- */
    .zap-ui .zap-searchbar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px; }
    .zap-ui .zap-searchwrap { position:relative; flex:1; min-width:240px; }
    .zap-ui .zap-searchwrap i { position:absolute; left:15px; top:50%; transform:translateY(-50%); font-size:13px; color:var(--muted); pointer-events:none; }
    .zap-ui .zap-searchwrap input { padding-left:40px; border-radius:999px; }

    .zap-ui .zap-results { display:none; margin-bottom:18px; border:1px solid var(--line); border-radius:18px; overflow:hidden; background:#fff; max-height:320px; overflow-y:auto; }
    .zap-ui .zap-results.show { display:block; }
    .zap-ui .zap-result {
        width:100%; display:flex; align-items:center; justify-content:space-between; gap:14px; padding:12px 18px;
        border:0; border-bottom:1px solid rgba(141,178,218,.22); background:#fff; text-align:left; cursor:pointer; color:var(--navy-2);
        transition:background .15s ease;
    }
    .zap-ui .zap-result:last-child { border-bottom:0; }
    .zap-ui .zap-result:hover, .zap-ui .zap-result:focus-visible { background:var(--mist); outline:none; }
    .zap-ui .zap-result-name { display:block; font-weight:700; color:var(--navy); font-size:14px; }
    .zap-ui .zap-result-sku { display:block; font-size:12px; color:var(--muted); }
    .zap-ui .zap-result-meta { display:flex; align-items:center; gap:10px; flex:none; }
    .zap-ui .zap-result-price { font-weight:700; color:var(--navy); white-space:nowrap; }
    .zap-ui .zap-result-add { width:30px; height:30px; display:grid; place-items:center; border-radius:10px; background:var(--sky-lt); color:var(--blue); font-size:12px; }
    .zap-ui .zap-result:hover .zap-result-add { background:var(--blue); color:#fff; }
    .zap-ui .zap-result-note { padding:14px 18px; font-size:13px; color:var(--muted); }
    .zap-ui .zap-result-note.err { color:var(--bad); font-weight:600; }

    /* ---------- Badges ---------- */
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; white-space:nowrap; }
    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }

    /* ---------- Cart table (forced light, overrides dark admin theme) ---------- */
    .zap-ui .zap-table-wrap { border:1px solid var(--line); border-radius:18px; overflow:hidden; background:#fff !important; }
    .zap-ui .table,
    .zap-ui .table > :not(caption) > * > *,
    .zap-ui .table tbody,
    .zap-ui .table tbody tr,
    .zap-ui .table tbody td {
        background-color:#fff !important; color:#000 !important; box-shadow:none !important; --bs-table-bg:#fff; --bs-table-accent-bg:transparent;
    }
    .zap-ui .table { margin:0; width:100%; border-color:transparent; }
    .zap-ui .table thead th {
        padding:13px 16px; background-color:var(--mist) !important; border-bottom:1px solid var(--line); color:var(--muted) !important;
        font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;
    }
    .zap-ui .table td { padding:12px 16px; border-bottom:1px solid rgba(141,178,218,.22); vertical-align:middle; font-size:14px; }
    .zap-ui .table tbody tr:last-child td { border-bottom:0; }
    .zap-ui .table tbody tr:hover td { background-color:var(--mist) !important; }
    .zap-ui .table td .form-control { padding:8px 12px; border-radius:10px; }
    .zap-ui .zap-r { text-align:right !important; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .zap-ui .zap-c { text-align:center !important; }
    .zap-ui .zap-strong { display:block; font-weight:700; color:var(--navy) !important; }
    .zap-ui .zap-sub { display:block; font-size:12px; color:var(--muted) !important; }
    .zap-ui .table td.zap-empty, .zap-ui .table td.zap-empty * { color:var(--muted) !important; }
    .zap-ui .zap-empty { padding:40px 16px !important; text-align:center; }
    .zap-ui .zap-empty i { display:block; margin-bottom:10px; font-size:30px; color:var(--sky) !important; }

    /* ---------- Bill summary ---------- */
    .zap-ui .zap-summary-wrap { display:flex; justify-content:flex-end; margin-top:20px; }
    .zap-ui .zap-summary { width:100%; max-width:380px; padding:20px; border-radius:22px; background:var(--mist); border:1px solid var(--line); }
    .zap-ui .zap-summary .row2 { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:7px 0; font-size:13.5px; font-weight:600; color:var(--navy-2); }
    .zap-ui .zap-summary .row2 strong { color:var(--navy); font-variant-numeric:tabular-nums; }
    .zap-ui .zap-summary .row2.total { margin-top:8px; padding:13px 16px; border-radius:14px; background:var(--navy); color:#fff; font-family:var(--f-head); font-size:15px; }
    .zap-ui .zap-summary .row2.total strong { color:#fff; font-size:17px; }

    /* ---------- Sticky action bar ---------- */
    .zap-ui .zap-action-bar {
        position:sticky; bottom:12px; z-index:5; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; padding:12px 18px; border-radius:999px; background:#fff;
        border:1px solid var(--line); box-shadow:0 14px 34px -18px rgba(18,41,74,.55); margin-bottom:1.3rem;
    }
    .zap-ui .zap-action-info { font-size:13px; font-weight:600; color:var(--muted); padding-left:8px; }
    .zap-ui .zap-action-info strong { color:var(--navy); }

    @media (max-width:767.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-body { padding:18px; }
        .zap-ui .zap-action-bar { border-radius:22px; }
        .zap-ui .zap-table-wrap { overflow-x:auto; }
        .zap-ui .table { min-width:720px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn, .zap-ui .zap-icon-btn, .zap-ui .zap-cat { transition:none; }
        .zap-ui .zap-btn:hover, .zap-ui .zap-icon-btn:hover, .zap-ui .zap-cat:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-file-invoice"></i></div>
            <div>
                <p class="zap-crumb">Business Operations</p>
                <h3 class="zap-page-title">Wholesale Billing</h3>
                <p class="zap-page-sub">Create wholesale invoices and manage customer credit sales.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('wholesale-sales.checkout') }}" id="wholesaleForm">
        @csrf

        {{-- Invoice details --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <span class="zap-title-ico"><i class="fas fa-file-lines"></i></span> Invoice Details
                </h5>
            </div>

            <div class="card-body">
                <div class="zap-grid">

                    <div>
                        <label class="form-label" for="branch_id">Branch <span class="req">*</span></label>
                        <select name="branch_id" id="branch_id" class="form-select" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ (string) old('branch_id', $branches->first()->id ?? '') === (string) $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name ?? $branch->name ?? ('Branch '.$branch->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="customer_id">Wholesale Customer <span class="req">*</span></label>
                        <select name="customer_id" id="customer_id" class="form-select" required>
                            <option value="">Select customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->customer_name }} ({{ $customer->customer_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="sale_date">Invoice Date <span class="req">*</span></label>
                        <input type="date" name="sale_date" id="sale_date" class="form-control"
                               value="{{ old('sale_date', date('Y-m-d')) }}" required>
                    </div>

                    <div>
                        <label class="form-label" for="due_date">Due Date</label>
                        <input type="date" name="due_date" id="due_date" class="form-control"
                               value="{{ old('due_date') }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- Products --}}
        <div class="card">
            <div class="card-header">
                <div class="zap-toolbar">
                    <h5 class="card-title mb-0">
                        <span class="zap-title-ico"><i class="fas fa-boxes-stacked"></i></span> Add Products
                    </h5>
                    <span class="zap-count-pill"><span id="itemCount">0</span> items</span>
                </div>
            </div>

            <div class="card-body">

                {{-- Step indicator --}}
                <div class="zap-steps" id="zapSteps">
                    <span class="zap-step on" id="step1"><b>1</b> Select Category</span>
                    <span class="zap-step-line"></span>
                    <span class="zap-step" id="step2"><b>2</b> Select Products</span>
                </div>

                {{-- Step 1: categories --}}
                <div id="categoryArea">
                    <div class="zap-cats" id="categoryGrid"></div>
                </div>

                {{-- Selected category bar --}}
                <div class="zap-pickbar" id="pickBar">
                    <span>Category: <strong id="pickName"></strong></span>
                    <button type="button" class="zap-btn is-edit sm" id="changeCategory">
                        <i class="fas fa-arrow-left"></i> Change Category
                    </button>
                </div>

                {{-- Step 2: search + results --}}
                <div id="productArea" style="display:none;">
                    <div class="zap-searchbar">
                        <div class="zap-searchwrap">
                            <i class="fas fa-search"></i>
                            <input type="text" id="productSearch" class="form-control"
                                   placeholder="Filter by product name, code, SKU or barcode..." autocomplete="off">
                        </div>
                        <button type="button" id="searchButton" class="zap-btn is-primary">
                            <i class="fas fa-search"></i> Search Products
                        </button>
                    </div>

                    <div id="searchResults" class="zap-results"></div>
                </div>

                <div class="zap-table-wrap">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="zap-r" style="width:140px;">Wholesale Price</th>
                                <th style="width:120px;">Quantity</th>
                                <th style="width:130px;">Discount %</th>
                                <th class="zap-r" style="width:140px;">Amount</th>
                                <th class="zap-c" style="width:80px;">Remove</th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr id="emptyCart">
                                <td colspan="6" class="zap-empty">
                                    <i class="fas fa-cart-shopping"></i>
                                    No products added yet. Choose a category to add items.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="zap-summary-wrap">
                    <div class="zap-summary">
                        <div class="zap-grid" style="grid-template-columns:1fr 1fr; gap:12px;">
                            <div>
                                <label class="form-label" for="bill_discount_type">Bill Discount</label>
                                <select name="bill_discount_type" id="bill_discount_type" class="form-select">
                                    <option value="fixed" {{ old('bill_discount_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    <option value="percentage" {{ old('bill_discount_type') === 'percentage' ? 'selected' : '' }}>Percentage</option>
                                </select>
                            </div>

                            <div>
                                <label class="form-label" for="bill_discount_value">Value</label>
                                <input type="number" min="0" step="0.01" name="bill_discount_value"
                                       id="bill_discount_value" class="form-control"
                                       value="{{ old('bill_discount_value', 0) }}">
                            </div>
                        </div>

                        <div style="margin-top:14px;">
                            <div class="row2"><span>Items Subtotal</span><strong id="itemsSubtotal">₹0.00</strong></div>
                            <div class="row2"><span>Bill Discount</span><strong id="billDiscountDisplay">- ₹0.00</strong></div>
                            <div class="row2 total"><span>Estimated Subtotal</span><strong id="subtotalDisplay">₹0.00</strong></div>
                        </div>

                        <div class="zap-hint">Final GST and invoice totals are calculated securely by the server.</div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Payment --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <span class="zap-title-ico"><i class="fas fa-wallet"></i></span> Payment (Optional for Credit Sales)
                </h5>
            </div>

            <div class="card-body">
                <div class="zap-grid">

                    <div>
                        <label class="form-label" for="pay_amount">Amount Received</label>
                        <input type="number" id="pay_amount" name="payments[0][amount]" min="0" step="0.01"
                               class="form-control" value="{{ old('payments.0.amount') }}"
                               placeholder="Enter 0 for unpaid sale">
                    </div>

                    <div>
                        <label class="form-label" for="pay_method">Payment Method</label>
                        <select id="pay_method" name="payments[0][payment_method]" class="form-select">
                            @foreach(['cash' => 'Cash', 'upi' => 'UPI', 'card' => 'Card', 'bank_transfer' => 'Bank Transfer', 'cheque' => 'Cheque'] as $value => $label)
                                <option value="{{ $value }}" {{ old('payments.0.payment_method') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="pay_ref">Transaction Reference</label>
                        <input type="text" id="pay_ref" name="payments[0][transaction_reference]"
                               class="form-control" value="{{ old('payments.0.transaction_reference') }}"
                               placeholder="Optional reference">
                    </div>

                </div>

                <div style="margin-top:18px;">
                    <label class="form-label" for="notes">Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="2"
                              placeholder="Optional invoice notes">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Sticky action bar --}}
        <div class="zap-action-bar">
            <div class="zap-action-info">
                <strong id="barItems">0</strong> items · Estimated <strong id="barTotal">₹0.00</strong>
            </div>

            <button type="submit" class="zap-btn is-primary"
                    onclick="return confirm('Create this wholesale invoice and update stock?')">
                <i class="fas fa-file-invoice"></i> Create Wholesale Invoice
            </button>
        </div>

    </form>
</div>

<script>

(function () {
    const searchInput  = document.getElementById('productSearch');
    const searchButton = document.getElementById('searchButton');
    const results      = document.getElementById('searchResults');
    const cartBody     = document.getElementById('cartBody');
    const branchSelect = document.getElementById('branch_id');
    const customerSelect = document.getElementById('customer_id');
    const discType     = document.getElementById('bill_discount_type');
    const discValue    = document.getElementById('bill_discount_value');

    const categoryArea = document.getElementById('categoryArea');
    const categoryGrid = document.getElementById('categoryGrid');
    const productArea  = document.getElementById('productArea');
    const pickBar      = document.getElementById('pickBar');
    const pickName     = document.getElementById('pickName');
    const step1        = document.getElementById('step1');
    const step2        = document.getElementById('step2');

    const CATEGORY_URL = @json(\Illuminate\Support\Facades\Route::has('wholesale-sales.category-lookup') ? route('wholesale-sales.category-lookup') : null);
    const PRODUCT_URL  = @json(route('wholesale-sales.product-lookup'));

    let cartIndex = 0;
    let selectedCategory = null;
    let requestNumber = 0;

    const cart = new Map();

    const EMPTY_ROW = '<tr id="emptyCart"><td colspan="6" class="zap-empty"><i class="fas fa-cart-shopping"></i>No products added yet. Choose a category to add items.</td></tr>';

    function money(value) {
        return '₹' + Number(value || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function hasSelections() {
        return branchSelect.value !== '' && customerSelect.value !== '';
    }

    /* ---------------- Cart ---------------- */

    function updateSubtotal() {
        let subtotal = 0;
        let count = 0;

        cartBody.querySelectorAll('tr[data-row]').forEach(row => {
            const price = Number(row.dataset.price);
            const qty = Number(row.querySelector('.cart-qty').value || 0);
            const discount = Math.min(
                Math.max(Number(row.querySelector('.cart-discount').value || 0), 0),
                100
            );

            const amount = price * qty * (1 - discount / 100);

            row.querySelector('.cart-amount').textContent = money(amount);

            subtotal += amount;
            count++;
        });

        let billDiscount = Number(discValue.value || 0);

        billDiscount = discType.value === 'percentage'
            ? subtotal * Math.min(Math.max(billDiscount, 0), 100) / 100
            : Math.min(Math.max(billDiscount, 0), subtotal);

        const estimated = subtotal - billDiscount;

        document.getElementById('itemsSubtotal').textContent = money(subtotal);
        document.getElementById('billDiscountDisplay').textContent = '- ' + money(billDiscount);
        document.getElementById('subtotalDisplay').textContent = money(estimated);
        document.getElementById('itemCount').textContent = count;
        document.getElementById('barItems').textContent = count;
        document.getElementById('barTotal').textContent = money(estimated);
    }

    function clearCart() {
        cart.clear();
        cartIndex = 0;
        cartBody.innerHTML = EMPTY_ROW;
        updateSubtotal();
    }

    function addProduct(product) {
        const key = String(product.id);

        if (cart.has(key)) {
            const qty = cart.get(key).querySelector('.cart-qty');
            qty.value = Number(qty.value || 0) + 1;
            updateSubtotal();
            return;
        }

        document.getElementById('emptyCart')?.remove();

        const index = cartIndex++;
        const row = document.createElement('tr');

        row.dataset.row = '1';
        row.dataset.price = product.price;

        row.innerHTML = `
            <td>
                <span class="zap-strong"></span>
                <span class="zap-sub"></span>
                <input type="hidden"
                       name="items[${index}][product_variant_id]"
                       value="${Number(product.id)}">
            </td>
            <td class="zap-r">${money(product.price)}</td>
            <td>
                <input class="form-control cart-qty"
                       type="number" min="1" step="1"
                       name="items[${index}][quantity]"
                       value="1" required>
            </td>
            <td>
                <input class="form-control cart-discount"
                       type="number" min="0" max="100"
                       step="0.01"
                       name="items[${index}][discount_percentage]"
                       value="0">
            </td>
            <td class="zap-r cart-amount">
                <strong>${money(product.price)}</strong>
            </td>
            <td class="zap-c">
                <button type="button" class="zap-icon-btn remove-row" title="Remove">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        row.querySelector('.zap-strong').textContent = product.name;
        row.querySelector('.zap-sub').textContent = product.sku || product.barcode || '';

        cartBody.appendChild(row);
        cart.set(key, row);

        row.querySelector('.cart-qty').addEventListener('input', updateSubtotal);
        row.querySelector('.cart-discount').addEventListener('input', updateSubtotal);

        row.querySelector('.remove-row').addEventListener('click', () => {
            row.remove();
            cart.delete(key);

            if (!cart.size) {
                cartBody.innerHTML = EMPTY_ROW;
            }

            updateSubtotal();
        });

        updateSubtotal();
    }

    /* ---------------- Steps ---------------- */

    function setStep(number) {
        step1.className = 'zap-step ' + (number === 1 ? 'on' : 'done');
        step2.className = 'zap-step ' + (number === 2 ? 'on' : '');
    }

    function showNote(text, isError) {
        results.classList.add('show');
        results.innerHTML = '';

        const note = document.createElement('div');
        note.className = 'zap-result-note' + (isError ? ' err' : '');
        note.textContent = text;

        results.appendChild(note);
    }

    function gridNote(icon, text, isError) {
        categoryGrid.innerHTML = '';

        const box = document.createElement('div');
        box.className = 'zap-note-box' + (isError ? ' err' : '');
        box.style.gridColumn = '1 / -1';
        box.innerHTML = '<i class="fas ' + icon + '"></i>';
        box.appendChild(document.createTextNode(text));

        categoryGrid.appendChild(box);
    }

    function resetProductSelection() {
        requestNumber++;

        selectedCategory = null;

        results.innerHTML = '';
        results.classList.remove('show');

        searchInput.value = '';

        productArea.style.display = 'none';
        pickBar.classList.remove('show');

        setStep(1);
    }

    /* ---------------- Categories ---------------- */

    async function loadCategories() {
        resetProductSelection();

        if (!hasSelections()) {
            categoryArea.style.display = 'none';
            categoryGrid.innerHTML = '';
            return;
        }

        categoryArea.style.display = '';

        // Fallback if category route is unavailable.
        if (!CATEGORY_URL) {
            categoryArea.style.display = 'none';
            document.getElementById('zapSteps').style.display = 'none';
            productArea.style.display = '';
            return;
        }

        const currentRequest = ++requestNumber;

        gridNote('fa-spinner fa-spin', 'Loading categories...', false);

        try {
            const url = new URL(CATEGORY_URL, window.location.origin);

            url.searchParams.set('branch_id', branchSelect.value);
            url.searchParams.set('customer_id', customerSelect.value);

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            if (currentRequest !== requestNumber) return;

            if (!response.ok) {
                throw new Error(data.message || 'Could not load categories.');
            }

            const categories = Array.isArray(data)
                ? data
                : (data.categories || []);

            if (!categories.length) {
                gridNote('fa-folder-open', 'No categories with stock found for this branch.', false);
                return;
            }

            categoryGrid.innerHTML = '';

            categories.forEach(cat => {
                const btn = document.createElement('button');

                btn.type = 'button';
                btn.className = 'zap-cat';

                btn.innerHTML = '<i class="fas fa-folder"></i><div><span></span><small></small></div>';

                btn.querySelector('span').textContent = cat.name;

                btn.querySelector('small').textContent =
                    cat.products_count !== undefined && cat.products_count !== null
                        ? cat.products_count + ' products'
                        : 'View products';

                btn.addEventListener('click', () => selectCategory(cat));

                categoryGrid.appendChild(btn);
            });

        } catch (error) {
            if (currentRequest !== requestNumber) return;
            gridNote('fa-circle-exclamation', error.message, true);
        }
    }

    function selectCategory(cat) {
        selectedCategory = cat;

        pickName.textContent = cat.name;

        categoryArea.style.display = 'none';
        pickBar.classList.add('show');
        productArea.style.display = '';

        searchInput.value = '';

        setStep(2);
        searchProducts();
    }

    function showCategoriesAgain() {
        resetProductSelection();

        if (hasSelections()) {
            categoryArea.style.display = '';
            loadCategories();
        }
    }

    /* ---------------- Products ---------------- */

    async function searchProducts() {
        if (!hasSelections()) {
            showNote('Please select a branch and wholesale customer first.', true);
            return;
        }

        const q = searchInput.value.trim();

        if (!q && !selectedCategory) {
            showNote('Enter a product name or code.', false);
            return;
        }

        const currentRequest = ++requestNumber;

        showNote('Loading products...', false);

        try {
            const url = new URL(PRODUCT_URL, window.location.origin);

            url.searchParams.set('branch_id', branchSelect.value);
            url.searchParams.set('customer_id', customerSelect.value);
            url.searchParams.set('q', q);

            if (selectedCategory) {
                url.searchParams.set('category_id', selectedCategory.id);
            }

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' }
            });

            const data = await response.json();

            if (currentRequest !== requestNumber) return;

            if (!response.ok) {
                throw new Error(data.message || 'Product search failed.');
            }

            const products = Array.isArray(data)
                ? data
                : (data.products || []);

            if (!products.length) {
                showNote('No matching products found.', false);
                return;
            }

            results.innerHTML = '';
            results.classList.add('show');

            products.forEach(product => {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'zap-result';

                const left = document.createElement('span');

                const name = document.createElement('span');
                name.className = 'zap-result-name';
                name.textContent = product.name;

                const sku = document.createElement('span');
                sku.className = 'zap-result-sku';
                sku.textContent = product.sku || product.barcode || '';

                left.appendChild(name);
                left.appendChild(sku);

                const right = document.createElement('span');
                right.className = 'zap-result-meta';

                const stock = document.createElement('span');

                const inStock =
                    product.stock === undefined ||
                    product.stock === null ||
                    Number(product.stock) > 0;

                stock.className = 'zap-badge ' + (inStock ? 'is-active' : 'is-inactive');
                stock.textContent = 'Stock: ' + (product.stock ?? '—');

                const price = document.createElement('span');
                price.className = 'zap-result-price';
                price.textContent = money(product.price);

                const add = document.createElement('span');
                add.className = 'zap-result-add';
                add.innerHTML = '<i class="fas fa-plus"></i>';

                right.appendChild(stock);
                right.appendChild(price);
                right.appendChild(add);

                button.appendChild(left);
                button.appendChild(right);

                button.addEventListener('click', () => addProduct(product));

                results.appendChild(button);
            });

        } catch (error) {
            if (currentRequest !== requestNumber) return;
            showNote(error.message, true);
        }
    }

    /* ---------------- Events ---------------- */

    searchButton.addEventListener('click', searchProducts);

    searchInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchProducts();
        }
    });

    document.getElementById('changeCategory').addEventListener('click', showCategoriesAgain);

    // Both selections control category loading.
    branchSelect.addEventListener('change', () => {
        clearCart();
        loadCategories();
    });

    customerSelect.addEventListener('change', () => {
        clearCart();
        loadCategories();
    });

    discType.addEventListener('change', updateSubtotal);
    discValue.addEventListener('input', updateSubtotal);

    // Initial page state: wait until branch and customer are selected.
    categoryArea.style.display = 'none';
    productArea.style.display = 'none';
    pickBar.classList.remove('show');

    setStep(1);
    updateSubtotal();

    // Supports old form values after validation errors.
    if (hasSelections()) {
        loadCategories();
    }
})();

</script>

@endsection