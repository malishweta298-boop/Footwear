
@extends('layouts.admin')

@section('title', 'Branch Stock')
@section('page-title', 'Branch Stock')

@section('content')

<div class="container-fluid">

    <style>
        .stock-page {
            color: #102542;
        }

        .stock-card {
            background: #fff;
            border: 1px solid #e8e3da;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .stock-filter-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 7px;
        }

        .stock-table th {
            background: #f5f7fa;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 13px;
        }

        .stock-table td {
            padding: 13px;
            vertical-align: middle;
            font-size: 13px;
        }

        .stock-product-name {
            font-weight: 600;
            color: #102542;
        }

        .stock-muted {
            color: #8490a0;
            font-size: 12px;
        }

        .stock-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .stock-normal {
            background: #e8f5ed;
            color: #247443;
        }

        .stock-low {
            background: #fff0d9;
            color: #a76812;
        }

        .stock-zero {
            background: #fde8e8;
            color: #b42318;
        }

        .stock-filter-btn {
            background: #102542;
            border-color: #102542;
            color: #fff;
        }

        .stock-filter-btn:hover {
            background: #1e3a5f;
            color: #fff;
        }

        .stock-summary {
            font-size: 13px;
            color: #64748b;
        }
    </style>

    <div class="stock-page">

        {{-- Page Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h4 class="mb-1 fw-bold">Branch-wise Stock</h4>
                <div class="text-muted small">
                    View product inventory and available quantities by branch.
                </div>
            </div>

            @if($selectedBranch)
                <span class="badge bg-light text-dark border p-2 mt-2">
                    {{ $selectedBranch->branch_name }}
                    ({{ $selectedBranch->branch_code }})
                </span>
            @endif
        </div>

        {{-- Filters --}}
        <div class="stock-card">

            <form method="GET" action="{{ route('inventory.stock.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="stock-filter-label">Select Branch</label>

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
                        <label class="stock-filter-label">Search Product</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ $search }}"
                               placeholder="Product name, code, SKU, barcode, size or colour">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn stock-filter-btn flex-fill">
                            <i class="fas fa-search me-1"></i> Search
                        </button>

                        <a href="{{ route('inventory.stock.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>

        {{-- Stock Table --}}
        <div class="stock-card">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <div>
                    <h6 class="fw-bold mb-1">Stock Details</h6>
                    <div class="stock-summary">
                        @if($selectedBranch)
                            Branch: {{ $selectedBranch->branch_name }}
                        @else
                            No branch selected
                        @endif
                    </div>
                </div>

                <span class="stock-summary mt-2">
                    {{ $stocks->total() }} stock records
                </span>
            </div>

            <div class="table-responsive">

                <table class="table stock-table table-hover mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU / Barcode</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Reserved</th>
                            <th class="text-end">Available</th>
                            <th class="text-end">Minimum</th>
                            <th class="text-end">Maximum</th>
                            <th>Status</th>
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

                                <td>
                                    {{ $stocks->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="stock-product-name">
                                        {{ $product?->product_name ?? 'Product unavailable' }}
                                    </div>

                                    <div class="stock-muted">
                                        {{ $product?->product_code ?? '—' }}
                                    </div>
                                </td>

                                <td>
                                    <div>{{ $variant?->sku ?? '—' }}</div>
                                    <div class="stock-muted">
                                        {{ $variant?->barcode ?? '—' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $variant?->size?->size_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $variant?->colour?->colour_name ?? '—' }}
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($quantity, 3) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($reserved, 3) }}
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format($available, 3) }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($minimum, 3) }}
                                </td>

                                <td class="text-end">
                                    {{ $stock->maximum_stock !== null
                                        ? number_format((float) $stock->maximum_stock, 3)
                                        : '—' }}
                                </td>

                                <td>
                                    @if($available <= 0)
                                        <span class="stock-badge stock-zero">
                                            Out of Stock
                                        </span>
                                    @elseif($available <= $minimum)
                                        <span class="stock-badge stock-low">
                                            Low Stock
                                        </span>
                                    @else
                                        <span class="stock-badge stock-normal">
                                            In Stock
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <i class="fas fa-box-open fa-2x text-muted mb-3"></i>

                                    <div class="fw-semibold text-muted">
                                        No stock records found
                                    </div>

                                    <div class="small text-muted mt-1">
                                        Stock will appear here when inventory records are created.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $stocks->links() }}
            </div>

        </div>

    </div>

</div>

@endsection


