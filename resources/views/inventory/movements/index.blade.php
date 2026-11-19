
@extends('layouts.admin')

@section('title', 'Stock Movement History')
@section('page-title', 'Stock Movement History')

@section('content')

<div class="container-fluid">

    <style>
        .movement-page {
            color: #102542;
        }

        .movement-card {
            background: #fff;
            border: 1px solid #e8e3da;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .movement-label {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 7px;
        }

        .movement-table th {
            background: #f5f7fa;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 13px;
        }

        .movement-table td {
            padding: 13px;
            vertical-align: middle;
            font-size: 13px;
        }

        .movement-product {
            font-weight: 600;
            color: #102542;
        }

        .movement-muted {
            font-size: 12px;
            color: #8490a0;
        }

        .movement-in {
            color: #198754;
            font-weight: 700;
        }

        .movement-out {
            color: #dc3545;
            font-weight: 700;
        }

        .movement-badge {
            display: inline-block;
            background: #edf2f8;
            color: #294867;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .movement-search-btn {
            background: #102542;
            border-color: #102542;
            color: #fff;
        }

        .movement-search-btn:hover {
            background: #1e3a5f;
            color: #fff;
        }
    </style>

    <div class="movement-page">

        {{-- Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h4 class="fw-bold mb-1">Stock Movement History</h4>
                <p class="text-muted small mb-0">
                    Track inventory received, issued and adjusted across branches.
                </p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="movement-card">

            <form method="GET" action="{{ route('inventory.stock-movements.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="movement-label">Branch</label>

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

                    <div class="col-md-3">
                        <label class="movement-label">Movement Type</label>

                        <select name="movement_type" class="form-select">
                            <option value="">All Movement Types</option>

                            @foreach($movementTypes as $type)
                                <option value="{{ $type }}"
                                    {{ $movementType === $type ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="movement-label">Search</label>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ $search }}"
                               placeholder="Product, SKU, barcode or remarks">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn movement-search-btn flex-fill">
                            <i class="fas fa-search me-1"></i> Filter
                        </button>

                        <a href="{{ route('inventory.stock-movements.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>

        {{-- Movement Table --}}
        <div class="movement-card">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <div>
                    <h6 class="fw-bold mb-1">Movement Records</h6>

                    <div class="small text-muted">
                        @if($selectedBranch)
                            {{ $selectedBranch->branch_name }}
                        @else
                            No branch selected
                        @endif
                    </div>
                </div>

                <span class="small text-muted mt-2">
                    {{ $movements->total() }} records
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-hover movement-table mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date & Time</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Movement Type</th>
                            <th class="text-end">Quantity In</th>
                            <th class="text-end">Quantity Out</th>
                            <th class="text-end">Balance After</th>
                            <th>Reference</th>
                            <th>Created By</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($movements as $index => $movement)

                            @php
                                $variant = $movement->productVariant;
                                $product = $variant?->product;
                            @endphp

                            <tr>

                                <td>
                                    {{ $movements->firstItem() + $index }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $movement->created_at?->format('d M Y') }}
                                    <div class="movement-muted">
                                        {{ $movement->created_at?->format('h:i A') }}
                                    </div>
                                </td>

                                <td>
                                    <div class="movement-product">
                                        {{ $product?->product_name ?? 'Product unavailable' }}
                                    </div>

                                    <div class="movement-muted">
                                        {{ $product?->product_code ?? '—' }}
                                        @if($variant?->size)
                                            | {{ $variant->size->size_name }}
                                        @endif
                                        @if($variant?->colour)
                                            | {{ $variant->colour->colour_name }}
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    {{ $variant?->sku ?? '—' }}
                                </td>

                                <td>
                                    <span class="movement-badge">
                                        {{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}
                                    </span>
                                </td>

                                <td class="text-end movement-in">
                                    {{ number_format((float) $movement->quantity_in, 3) }}
                                </td>

                                <td class="text-end movement-out">
                                    {{ number_format((float) $movement->quantity_out, 3) }}
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format((float) $movement->balance_after, 3) }}
                                </td>

                                <td>
                                    @if($movement->reference_type)
                                        {{ class_basename($movement->reference_type) }}
                                        @if($movement->reference_id)
                                            <div class="movement-muted">
                                                #{{ $movement->reference_id }}
                                            </div>
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    {{ $movement->createdBy?->name ?? 'System' }}
                                </td>

                                <td>
                                    {{ $movement->remarks ?: '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <i class="fas fa-history fa-2x text-muted mb-3"></i>

                                    <div class="fw-semibold text-muted">
                                        No stock movements found
                                    </div>

                                    <div class="small text-muted mt-1">
                                        Stock movement records will appear here when inventory transactions occur.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $movements->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
