
@extends('layouts.admin')

@section('title', 'Branch Stock')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A;
        --navy-2:#17375C;
        --royal:#24507F;
        --blue:#3F73AD;
        --sky:#8DB2DA;
        --sky-lt:#DCE8F4;
        --mist:#EEF4FB;
        --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63;
        --ok-soft:#E1F3EA;
        --bad:#C0524F;
        --bad-soft:#FBE6E5;
        --warn:#A76812;
        --warn-soft:#FFF0D9;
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
        border-radius:26px;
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
        width:58px;
        height:58px;
        flex:none;
        display:grid;
        place-items:center;
        border-radius:18px;
        background:#fff;
        color:var(--blue);
        font-size:1.5rem;
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px;
        font-size:11px;
        font-weight:700;
        letter-spacing:.15em;
        text-transform:uppercase;
        color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px;
        font-family:var(--f-head);
        font-weight:700;
        font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy);
    }

    .zap-ui .zap-page-sub {
        margin:0;
        font-size:13px;
        color:#34527A;
    }

    .zap-ui .zap-hero-actions {
        display:flex;
        align-items:center;
        gap:10px;
        flex-wrap:wrap;
    }

    .zap-ui .zap-hero-chip {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:9px 16px;
        border-radius:999px;
        background:#fff;
        color:var(--royal);
        font-size:13px;
        font-weight:700;
    }

    .zap-ui .zap-btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        padding:9px 15px;
        border:0;
        border-radius:999px;
        font:700 12.5px var(--f-body);
        cursor:pointer;
        transition:.2s ease;
        white-space:nowrap;
    }

    .zap-ui .zap-btn:hover {
        transform:translateY(-1px);
        filter:brightness(.97);
    }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff;
    }

    .zap-ui .zap-btn.is-line {
        background:#fff;
        border:1px solid var(--line);
        color:var(--royal);
    }

    .zap-ui .zap-btn.is-soft {
        background:var(--sky-lt);
        color:var(--royal);
    }

    .zap-ui .zap-btn.is-add {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .zap-btn.is-correct {
        background:var(--warn-soft);
        color:var(--warn);
    }

    .zap-ui .card {
        border:0;
        border-radius:24px;
        background:#fff;
        overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 22px;
        background:#fff;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-body { padding:22px; }

    .zap-ui .card-title {
        margin:0;
        font-family:var(--f-head);
        font-size:1.08rem;
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .zap-title-ico {
        width:34px;
        height:34px;
        display:inline-grid;
        place-items:center;
        margin-right:8px;
        border-radius:11px;
        background:var(--sky-lt);
        color:var(--blue);
    }

    .zap-ui .zap-filter label {
        display:block;
        margin:0 0 6px 2px;
        font-size:10.5px;
        font-weight:700;
        letter-spacing:.08em;
        text-transform:uppercase;
        color:var(--muted);
    }

    .zap-ui .form-control,
    .zap-ui .form-select {
        padding:10px 13px;
        border:1px solid var(--line);
        border-radius:12px;
        background-color:var(--mist);
        color:var(--navy-2);
        font-size:13px;
    }

    .zap-ui .form-control:focus,
    .zap-ui .form-select:focus {
        border-color:var(--blue);
        background:#fff;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.15);
    }

    .zap-ui .zap-toolbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        flex-wrap:wrap;
        gap:12px;
    }

    .zap-ui .zap-count-pill {
        padding:6px 13px;
        border-radius:999px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11.5px;
        font-weight:700;
    }

    .zap-ui .zap-table-sub {
        font-size:12px;
        color:var(--muted);
    }

    .zap-ui .table {
        --bs-table-bg:#fff;
        --bs-table-color:#17375C;
        --bs-table-hover-bg:#EEF4FB;
        --bs-table-hover-color:#12294A;
        --bs-table-border-color:rgba(141,178,218,.25);
        margin-bottom:0;
    }

    .zap-ui .table thead th {
        padding:13px 15px;
        background:var(--mist);
        border-bottom:1px solid var(--line);
        color:#34527A;
        font-size:10.5px;
        font-weight:700;
        letter-spacing:.06em;
        text-transform:uppercase;
        white-space:nowrap;
    }

    .zap-ui .table td {
        padding:13px 15px;
        border-bottom:1px solid rgba(141,178,218,.22);
        vertical-align:middle;
        font-size:13px;
        color:#17375C;
    }

    .zap-ui .table tbody tr:last-child td { border-bottom:0; }

    .zap-ui .zap-strong {
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .zap-muted {
        color:var(--muted);
        font-size:11.5px;
    }

    .zap-ui .zap-code {
        display:inline-block;
        padding:3px 9px;
        border-radius:8px;
        background:var(--sky-lt);
        color:var(--royal);
        font-size:11px;
        font-weight:700;
    }

    .zap-ui .zap-num {
        text-align:right;
        font-variant-numeric:tabular-nums;
        white-space:nowrap;
    }

    .zap-ui .zap-badge {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:5px 10px;
        border-radius:999px;
        font-size:10.5px;
        font-weight:700;
        white-space:nowrap;
    }

    .zap-ui .zap-badge::before {
        content:"";
        width:6px;
        height:6px;
        border-radius:50%;
        background:currentColor;
    }

    .zap-ui .is-active {
        background:var(--ok-soft);
        color:var(--ok);
    }

    .zap-ui .is-inactive {
        background:var(--bad-soft);
        color:var(--bad);
    }

    .zap-ui .is-warn {
        background:var(--warn-soft);
        color:var(--warn);
    }

    .zap-ui .zap-actions {
        display:flex;
        align-items:center;
        gap:7px;
        flex-wrap:nowrap;
        min-width:190px;
    }

    .zap-ui .zap-actions .zap-btn {
        padding:8px 11px;
        font-size:11.5px;
        border-radius:9px;
    }

    .zap-ui .zap-empty {
        padding:45px 20px !important;
        text-align:center;
        color:var(--muted);
    }

    .zap-ui .zap-empty i {
        display:block;
        margin-bottom:12px;
        font-size:32px;
        color:var(--sky);
    }

    .zap-ui .zap-table-foot {
        padding:15px 22px;
        border-top:1px solid var(--line);
        background:var(--mist);
    }

    .zap-ui .pagination { margin:0; gap:4px; }

    .zap-ui .page-link {
        border:0;
        border-radius:9px !important;
        background:#fff;
        color:var(--royal);
        font-weight:600;
    }

    .zap-ui .page-item.active .page-link {
        background:var(--blue);
        color:#fff;
    }

    .zap-ui .alert {
        border:0;
        border-radius:14px;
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

    .zap-ui .modal-content {
        border:0;
        border-radius:22px;
        overflow:hidden;
        box-shadow:0 20px 60px rgba(18,41,74,.2);
    }

    .zap-ui .modal-header {
        background:var(--mist);
        border-bottom:1px solid var(--line);
        padding:18px 22px;
    }

    .zap-ui .modal-title {
        font-family:var(--f-head);
        font-weight:700;
        color:var(--navy);
    }

    .zap-ui .modal-body { padding:22px; }

    .zap-ui .modal-footer {
        border-top:1px solid var(--line);
        padding:15px 22px;
    }

    .zap-ui .form-text {
        color:var(--muted);
        font-size:11.5px;
    }

    .zap-ui .field-help {
        padding:10px 12px;
        background:var(--mist);
        border-radius:10px;
        color:var(--muted);
        font-size:11.5px;
    }

    @media(max-width:767px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-hero-actions { width:100%; }
        .zap-ui .zap-actions { min-width:180px; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- Page Heading --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-boxes-stacked"></i>
            </div>

            <div>
                <p class="zap-crumb">Inventory Management</p>
                <h3 class="zap-page-title">Branch-wise Stock</h3>
                <p class="zap-page-sub">
                    Manage stock quantities, minimum levels and product availability.
                </p>
            </div>
        </div>

        <div class="zap-hero-actions">
            @if($selectedBranch)
                <span class="zap-hero-chip">
                    <i class="fas fa-store"></i>
                    {{ $selectedBranch->branch_name }}
                    ({{ $selectedBranch->branch_code }})
                </span>
            @endif

            <a href="{{ route('inventory.stock-movements.index') }}"
               class="zap-btn is-primary">
                <i class="fas fa-clock-rotate-left"></i>
                Stock History
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success mb-3">
            <i class="fas fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <div class="fw-bold mb-1">Please check the following:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filters --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('inventory.stock.index') }}"
                  class="zap-filter">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label>Select Branch</label>
                        <select name="branch_id" class="form-select">
                            @forelse($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ $selectedBranch && $selectedBranch->id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }} ({{ $branch->branch_code }})
                                </option>
                            @empty
                                <option value="">No active branches available</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label>Search Product</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="Product, code, SKU, barcode, size or colour"
                        >
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="zap-btn is-primary flex-fill">
                            <i class="fas fa-search"></i> Search
                        </button>

                        <a href="{{ route('inventory.stock.index') }}"
                           class="zap-btn is-line">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Stock Table --}}
    <div class="card">

        <div class="card-header">
            <div class="zap-toolbar">
                <div>
                    <h5 class="card-title">
                        <span class="zap-title-ico">
                            <i class="fas fa-layer-group"></i>
                        </span>
                        Stock Details
                    </h5>

                    <div class="zap-table-sub mt-1">
                        {{ $selectedBranch ? 'Branch: '.$selectedBranch->branch_name : 'No branch selected' }}
                    </div>
                </div>

                <span class="zap-count-pill">
                    {{ $stocks->total() }} stock records
                </span>
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Colour</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Reserved</th>
                        <th class="text-end">Available</th>
                        <th class="text-end">Minimum</th>
                        <th>Status</th>
                        <th>Stock Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($stocks as $index => $stock)

                        @php
                            $variant = $stock->productVariant;
                            $product = $variant?->product;

                            $quantity = (float) $stock->quantity;
                            $reserved = (float) $stock->reserved_quantity;
                            $available = $quantity - $reserved;
                            $minimum = (float) $stock->minimum_stock;
                        @endphp

                        <tr>
                            <td class="text-muted">
                                {{ $stocks->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="zap-strong">
                                    {{ $product?->product_name ?? 'Product unavailable' }}
                                </div>
                                <div class="zap-muted">
                                    {{ $product?->product_code ?? '—' }}
                                </div>
                            </td>

                            <td>
                                <span class="zap-code">
                                    {{ $variant?->sku ?? '—' }}
                                </span>
                                <div class="zap-muted mt-1">
                                    {{ $variant?->barcode ?? '—' }}
                                </div>
                            </td>

                            <td>{{ $variant?->size?->size_name ?? '—' }}</td>

                            <td>{{ $variant?->colour?->colour_name ?? '—' }}</td>

                            <td class="zap-num fw-bold">
                                {{ number_format($quantity, 3) }}
                            </td>

                            <td class="zap-num">
                                {{ number_format($reserved, 3) }}
                            </td>

                            <td class="zap-num fw-semibold">
                                {{ number_format($available, 3) }}
                            </td>

                            <td class="zap-num">
                                {{ number_format($minimum, 3) }}
                            </td>

                            <td>
                                @if($quantity <= 0)
                                    <span class="zap-badge is-inactive">Out of Stock</span>
                                @elseif($quantity <= $minimum)
                                    <span class="zap-badge is-warn">Low Stock</span>
                                @else
                                    <span class="zap-badge is-active">In Stock</span>
                                @endif
                            </td>

                            <td>
                                <div class="zap-actions">

                                    {{-- Add Stock --}}
                                    <button
                                        type="button"
                                        class="zap-btn is-add"
                                        data-bs-toggle="modal"
                                        data-bs-target="#stockActionModal"
                                        data-stock-url="{{ route('inventory.stock.update', $stock->id) }}"
                                        data-stock-action="add"
                                        data-product-name="{{ $product?->product_name ?? 'Selected product' }}"
                                        data-current-quantity="{{ $quantity }}"
                                        data-current-minimum="{{ $minimum }}"
                                    >
                                        <i class="fas fa-plus"></i> Add
                                    </button>

                                    {{-- Correct Stock --}}
                                    <button
                                        type="button"
                                        class="zap-btn is-correct"
                                        data-bs-toggle="modal"
                                        data-bs-target="#stockActionModal"
                                        data-stock-url="{{ route('inventory.stock.update', $stock->id) }}"
                                        data-stock-action="correct"
                                        data-product-name="{{ $product?->product_name ?? 'Selected product' }}"
                                        data-current-quantity="{{ $quantity }}"
                                        data-current-minimum="{{ $minimum }}"
                                    >
                                        <i class="fas fa-rotate"></i> Correct
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="11" class="zap-empty">
                                <i class="fas fa-box-open"></i>
                                <h6 class="fw-bold">No stock records found</h6>
                                <div class="small">
                                    Stock will appear here when inventory records are created.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($stocks->hasPages())
            <div class="zap-table-foot">
                {{ $stocks->links() }}
            </div>
        @endif

    </div>
</div>

{{-- Add / Correct Stock Modal --}}
<div class="modal fade" id="stockActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" id="stockActionForm">
                @csrf

                <input type="hidden" name="action" id="stockActionType">

                <div class="modal-header">
                    <h5 class="modal-title" id="stockActionTitle">Update Stock</h5>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <div class="zap-muted">Selected product</div>
                        <div class="zap-strong" id="stockProductName">Product</div>

                        <div class="zap-muted mt-1">
                            Current quantity:
                            <strong id="stockCurrentQuantity">0</strong>
                        </div>
                    </div>

                    {{-- Quantity --}}
                    <div class="mb-3">
                        <label for="stockActionQuantity"
                               class="form-label fw-bold"
                               id="stockQuantityLabel">
                            Quantity
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            id="stockActionQuantity"
                            class="form-control"
                            min="0.001"
                            step="0.001"
                            required
                        >

                        <div class="form-text" id="stockQuantityHelp"></div>
                    </div>

                    {{-- Minimum Stock: shown only when adding stock --}}
                    <div class="mb-3" id="minimumStockOnAddWrapper">
                        <label for="minimumStockOnAdd"
                               class="form-label fw-bold">
                            Minimum Stock Level
                        </label>

                        <input
                            type="number"
                            name="minimum_stock"
                            id="minimumStockOnAdd"
                            class="form-control"
                            min="0"
                            step="0.001"
                            value="0"
                        >

                        <div class="form-text">
                            Set the minimum quantity for this product. The system will
                            show Low Stock when the stock reaches this level.
                        </div>
                    </div>

                    {{-- Remarks --}}
                    <div class="mb-2">
                        <label for="stockActionRemarks"
                               class="form-label fw-bold">
                            Remarks (optional)
                        </label>

                        <textarea
                            name="remarks"
                            id="stockActionRemarks"
                            class="form-control"
                            rows="2"
                            maxlength="1000"
                            placeholder="Enter reason for this stock change"
                        ></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="zap-btn is-line"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="zap-btn is-primary"
                            id="stockSaveButton">
                        <i class="fas fa-check"></i> Save Stock
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- Minimum Stock Modal --}}
<div class="modal fade" id="minimumStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">

            <form method="POST" id="minimumStockForm">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Minimum Stock Level</h5>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="zap-muted mb-1">Selected product</div>
                    <div class="zap-strong mb-3" id="minimumProductName">
                        Product
                    </div>

                    <label for="minimumStockInput"
                           class="form-label fw-bold">
                        Minimum Quantity
                    </label>

                    <input
                        type="number"
                        name="minimum_stock"
                        id="minimumStockInput"
                        class="form-control"
                        min="0"
                        step="0.001"
                        required
                    >

                    <div class="form-text">
                        Stock at or below this level will show Low Stock,
                        unless the quantity is zero.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="zap-btn is-line"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="zap-btn is-primary">
                        Save Minimum
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const stockModal = document.getElementById('stockActionModal');

    if (stockModal) {
        stockModal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            const url = button.getAttribute('data-stock-url');
            const action = button.getAttribute('data-stock-action');
            const productName = button.getAttribute('data-product-name');
            const currentQuantity = button.getAttribute('data-current-quantity');
            const currentMinimum = button.getAttribute('data-current-minimum');

            const form = document.getElementById('stockActionForm');
            const quantityInput = document.getElementById('stockActionQuantity');
            const minimumInput = document.getElementById('minimumStockOnAdd');
            const minimumWrapper = document.getElementById('minimumStockOnAddWrapper');

            form.action = url;

            document.getElementById('stockActionType').value = action;
            document.getElementById('stockProductName').textContent = productName;
            document.getElementById('stockCurrentQuantity').textContent = currentQuantity;

            quantityInput.value = '';
            document.getElementById('stockActionRemarks').value = '';

            const title = document.getElementById('stockActionTitle');
            const label = document.getElementById('stockQuantityLabel');
            const help = document.getElementById('stockQuantityHelp');
            const saveButton = document.getElementById('stockSaveButton');

            if (action === 'add') {

                title.textContent = 'Add Stock';
                label.textContent = 'Quantity to Add';
                help.textContent = 'This quantity will be added to the current stock.';

                quantityInput.min = '0.001';

                minimumWrapper.style.display = '';
                minimumInput.disabled = false;
                minimumInput.value = currentMinimum ?? 0;

                saveButton.innerHTML = '<i class="fas fa-plus"></i> Add Stock';

            } else {

                title.textContent = 'Correct Stock';
                label.textContent = 'Actual Physical Quantity';
                help.textContent = 'Enter the total quantity physically counted. This replaces the current stock quantity.';

                quantityInput.min = '0';

                minimumWrapper.style.display = 'none';
                minimumInput.disabled = true;

                saveButton.innerHTML = '<i class="fas fa-check"></i> Save Correction';
            }
        });
    }

    const minimumModal = document.getElementById('minimumStockModal');

    if (minimumModal) {
        minimumModal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            document.getElementById('minimumStockForm').action =
                button.getAttribute('data-minimum-url');

            document.getElementById('minimumProductName').textContent =
                button.getAttribute('data-product-name');

            document.getElementById('minimumStockInput').value =
                button.getAttribute('data-minimum');
        });
    }

});
</script>

@endsection
