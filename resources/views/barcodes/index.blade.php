
@extends('layouts.admin')

@section('title', 'Barcode Management')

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

    .zap-ui a {
        text-decoration:none;
    }

    /* Hero banner */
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

    .zap-ui .zap-hero > * {
        position:relative;
        z-index:1;
    }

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

    /* Buttons */
    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding:10px 22px;
        border:0;
        border-radius:999px;
        font:700 13.5px var(--f-body);
        cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover {
        transform:translateY(-2px);
    }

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

    .zap-ui .zap-btn.is-ghost {
        background:var(--mist);
        color:var(--royal);
        border:1px solid var(--line);
    }

    .zap-ui .zap-btn.is-ghost:hover {
        background:var(--sky-lt);
        color:var(--royal);
    }

    /* Cards */
    .zap-ui .card {
        border:0;
        border-radius:26px;
        background:#fff;
        overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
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

    .zap-ui .card-body {
        padding:24px;
    }

    .zap-ui .card-body.flush,
    .zap-ui .zap-card-body {
        padding:0 !important;
    }

    .zap-ui .zap-filter-card {
        margin-bottom:1.3rem;
    }

    .zap-ui .zap-filter-card .card-body {
        padding:20px 24px;
    }

    .zap-ui .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    /* Forms */
    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 14px;
        border:1px solid var(--line);
        border-radius:12px;
        background-color:var(--mist);
        color:var(--navy-2);
        font-size:14px;
    }

    .zap-ui .form-control::placeholder {
        color:#8CA0B8;
    }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        outline:none;
        border-color:var(--blue);
        background-color:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .form-control-sm {
        padding:6px 10px;
        border-radius:10px;
        font-size:13px;
    }

    .zap-ui .form-control:disabled {
        opacity:.5;
        cursor:not-allowed;
        background-color:var(--mist);
    }

    .zap-ui .zap-input-ico {
        position:relative;
    }

    .zap-ui .zap-input-ico i {
        position:absolute;
        left:14px;
        top:50%;
        transform:translateY(-50%);
        font-size:12px;
        color:var(--muted);
        pointer-events:none;
    }

    .zap-ui .zap-input-ico .form-control {
        padding-left:38px;
    }

    .zap-ui .form-check-input {
        width:18px;
        height:18px;
        margin:0;
        border:1.5px solid var(--sky);
        border-radius:6px;
        cursor:pointer;
    }

    .zap-ui .form-check-input:checked {
        background-color:var(--blue);
        border-color:var(--blue);
    }

    .zap-ui .form-check-input:focus {
        border-color:var(--blue);
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    /* Table */
    .zap-ui .table {
        --bs-table-bg:transparent;
        --bs-table-hover-bg:var(--mist);
        --bs-table-hover-color:var(--navy-2);
        margin-bottom:0;
        color:var(--navy-2);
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
    }

    .zap-ui .table tbody tr:last-child td {
        border-bottom:0;
    }

    .zap-ui .table tbody tr {
        transition:background .15s ease;
    }

    .zap-ui .zap-strong {
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .zap-code {
        display:inline-block;
        padding:2px 10px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
        letter-spacing:.05em;
    }

    .zap-ui .zap-sub {
        display:block;
        margin-top:3px;
        font-size:12px;
        color:var(--muted);
    }

    .zap-ui .zap-price {
        font-family:var(--f-head);
        font-weight:600;
        color:var(--royal);
        white-space:nowrap;
    }

    .zap-ui .zap-barcode {
        font-family:ui-monospace,SFMono-Regular,Menlo,monospace;
        font-size:12.5px;
        color:var(--navy-2);
        letter-spacing:.03em;
    }

    .zap-ui .zap-copies {
        width:90px;
    }

    /* Empty state and footer */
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

    .zap-ui .pagination {
        margin:0;
        gap:4px;
    }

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
        .zap-ui .zap-hero {
            padding:1.2rem;
        }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn,
        .zap-ui .table tbody tr {
            transition:none;
        }

        .zap-ui .zap-btn:hover {
            transform:none;
        }
    }
</style>

<div class="container-fluid zap-ui zap-barcodes">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-barcode"></i>
            </div>

            <div>
                <p class="zap-crumb">Product Management</p>
                <h3 class="zap-page-title">Barcode Management</h3>
                <p class="zap-page-sub">
                    Select product variants and print barcode stickers.
                </p>
            </div>
        </div>
    </div>

    {{-- Search --}}
    <div class="card zap-filter-card">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('barcodes.index') }}"
                  class="row g-2">

                <div class="col-md-9">
                    <div class="zap-input-ico">
                        <i class="fas fa-search"></i>

                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               class="form-control"
                               placeholder="Search product name, product code, SKU or barcode...">
                    </div>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit"
                            class="zap-btn is-primary flex-grow-1">
                        <i class="fas fa-search"></i>
                        Search
                    </button>

                    <a href="{{ route('barcodes.index') }}"
                       class="zap-btn is-ghost">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Variants and Print --}}
    <form method="POST"
          action="{{ route('barcodes.print') }}"
          target="_blank">

        @csrf

        <div class="card">

            <div class="card-header">
                <div class="zap-toolbar">

                    <h5 class="card-title mb-0">
                        <span class="zap-title-ico">
                            <i class="fas fa-barcode"></i>
                        </span>
                        Product Variants
                    </h5>

                    <button type="submit" class="zap-btn is-primary">
                        <i class="fas fa-print"></i>
                        Print Selected Barcodes
                    </button>

                </div>
            </div>

            <div class="card-body zap-card-body table-responsive">

                @if($variants->count())

                    <table class="table table-hover align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Select</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Barcode</th>
                                <th>Retail Price</th>
                                <th>Copies</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($variants as $variant)

                                <tr>

                                    <td>
                                        <input type="checkbox"
                                               class="form-check-input variant-check"
                                               data-quantity="quantity-{{ $variant->id }}">
                                    </td>

                                    <td>
                                        <span class="zap-strong">
                                            {{ $variant->product->product_name }}
                                        </span>

                                        <span class="zap-sub">
                                            {{ $variant->product->product_code }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="zap-code">
                                            {{ $variant->sku }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="zap-barcode">
                                            {{ $variant->barcode }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="zap-price">
                                            ₹{{ number_format((float)$variant->selling_price, 2) }}
                                        </span>
                                    </td>

                                    <td class="zap-copies">
                                        <input type="number"
                                               id="quantity-{{ $variant->id }}"
                                               name="quantities[{{ $variant->id }}]"
                                               class="form-control form-control-sm copy-quantity"
                                               value="1"
                                               min="1"
                                               max="100"
                                               disabled>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @else

                    <div class="zap-empty">
                        <i class="fas fa-barcode big"></i>

                        <h6>No barcode variants found</h6>

                        <p class="mb-0">
                            Create products with variants and barcodes first.
                        </p>
                    </div>

                @endif

            </div>

            @if($variants->count() && $variants->hasPages())

                <div class="zap-table-foot">
                    {{ $variants->links() }}
                </div>

            @endif

        </div>

    </form>

</div>

<script>
document.querySelectorAll('.variant-check').forEach(function (checkbox) {

    checkbox.addEventListener('change', function () {

        const quantity = document.getElementById(this.dataset.quantity);

        if (quantity) {
            quantity.disabled = !this.checked;
        }

    });

});
</script>

@endsection
