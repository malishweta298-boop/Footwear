
@extends('layouts.admin')

@section('title', 'Stock Adjustment Details')
@section('page-title', 'Stock Adjustment Details')

@section('content')

<div class="container-fluid">

    <style>
        .adjustment-details {
            color: #102542;
        }

        .details-card {
            background: #fff;
            border: 1px solid #e8e3da;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .detail-label {
            color: #8490a0;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 600;
            font-size: 14px;
            color: #102542;
        }

        .details-table th {
            background: #f5f7fa;
            color: #475569;
            font-size: 12px;
            padding: 13px;
            white-space: nowrap;
        }

        .details-table td {
            padding: 13px;
            vertical-align: middle;
            font-size: 13px;
        }

        .status-draft {
            background: #fff0d9;
            color: #a76812;
        }

        .status-approved {
            background: #e8f5ed;
            color: #247443;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .adjustment-primary-btn {
            background: #102542;
            border-color: #102542;
            color: white;
        }

        .adjustment-primary-btn:hover {
            background: #1e3a5f;
            color: white;
        }
    </style>

    <div class="adjustment-details">

        {{-- Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h4 class="fw-bold mb-1">Stock Adjustment Details</h4>
                <p class="text-muted small mb-0">
                    {{ $adjustment->adjustment_number }}
                </p>
            </div>

            <a href="{{ route('inventory.adjustments.index') }}"
               class="btn btn-outline-secondary mt-2">
                <i class="fas fa-arrow-left me-1"></i>
                Back
            </a>

        </div>

        {{-- Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Basic Information --}}
        <div class="details-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold mb-0">Adjustment Information</h6>

                @if($adjustment->status === 'draft')
                    <span class="status-badge status-draft">Draft</span>
                @elseif($adjustment->status === 'approved')
                    <span class="status-badge status-approved">Approved</span>
                @else
                    <span class="status-badge status-draft">
                        {{ ucfirst($adjustment->status) }}
                    </span>
                @endif
            </div>

            <div class="row">

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Adjustment Number</div>
                    <div class="detail-value">
                        {{ $adjustment->adjustment_number }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Branch</div>
                    <div class="detail-value">
                        {{ $adjustment->branch?->branch_name ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Adjustment Date</div>
                    <div class="detail-value">
                        {{ $adjustment->adjustment_date?->format('d M Y') }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Adjustment Type</div>
                    <div class="detail-value">
                        {{ ucfirst(str_replace('_', ' ', $adjustment->adjustment_type)) }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="detail-label">Reason</div>
                    <div class="detail-value">
                        {{ $adjustment->reason }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="detail-label">Additional Remarks</div>
                    <div class="detail-value">
                        {{ $adjustment->remarks ?: '—' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Created By</div>
                    <div class="detail-value">
                        {{ $adjustment->createdBy?->name ?? '—' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Approved By</div>
                    <div class="detail-value">
                        {{ $adjustment->approvedBy?->name ?? 'Not Approved' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="detail-label">Approved At</div>
                    <div class="detail-value">
                        {{ $adjustment->approved_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>

            </div>

        </div>

        {{-- Product Details --}}
        <div class="details-card">

            <h6 class="fw-bold mb-3">Product Stock Details</h6>

            <div class="table-responsive">

                <table class="table table-bordered details-table mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>System Quantity</th>
                            <th>Counted Quantity</th>
                            <th>Difference</th>
                            <th>Unit Cost</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($adjustment->items as $index => $item)

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $item->productVariant?->product?->product_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $item->productVariant?->sku ?? '—' }}
                                </td>

                                <td>
                                    {{ $item->productVariant?->size?->size_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $item->productVariant?->colour?->colour_name ?? '—' }}
                                </td>

                                <td>
                                    {{ number_format((float) $item->system_quantity, 3) }}
                                </td>

                                <td>
                                    {{ number_format((float) $item->counted_quantity, 3) }}
                                </td>

                                <td class="fw-bold {{ (float) $item->difference_quantity < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format((float) $item->difference_quantity, 3) }}
                                </td>

                                <td>
                                    ₹{{ number_format((float) $item->unit_cost, 2) }}
                                </td>

                                <td>
                                    {{ $item->remarks ?: '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    No product items found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- Approval --}}
        @if($adjustment->status === 'draft')

            <div class="details-card">

                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    This adjustment is awaiting approval. Branch stock will be updated only after approval.
                </div>

                <form action="{{ route('inventory.adjustments.approve', $adjustment) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to approve this stock adjustment and update branch stock?');">

                    @csrf

                    <div class="d-flex justify-content-end">

                        <button type="submit"
                                class="btn btn-success">
                            <i class="fas fa-check-circle me-1"></i>
                            Approve Adjustment
                        </button>

                    </div>

                </form>

            </div>

        @endif

    </div>

</div>

@endsection
