 @extends('layouts.admin')

@section('title', 'Stock Transfer Details')
@section('page-title', 'Stock Transfer Details')

@section('content')
<div class="container-fluid">

    <style>
        .transfer-details {
            color: #102542;
        }

        .transfer-details .detail-card {
            background: #fff;
            border: 1px solid #e8e3d9;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .transfer-details .section-title {
            color: #102542;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .transfer-details .detail-label {
            color: #777;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .transfer-details .detail-value {
            font-weight: 600;
            color: #102542;
        }

        .transfer-details .table th {
            background: #f7f6f0;
            color: #102542;
            font-size: 12px;
            white-space: nowrap;
        }

        .transfer-details .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .transfer-details .status-badge {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-draft { background: #eee; color: #555; }
        .status-approved { background: #dbeafe; color: #1d4ed8; }
        .status-dispatched { background: #fff0d5; color: #946200; }
        .status-partially_received { background: #f3e8ff; color: #7e22ce; }
        .status-received { background: #dcfce7; color: #15803d; }

        .transfer-details .action-btn {
            border-radius: 7px;
            padding: 9px 16px;
        }
    </style>

    <div class="transfer-details">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Transfer Details</h4>
                <p class="text-muted mb-0">
                    {{ $transfer->transfer_number }}
                </p>
            </div>

            <a href="{{ route('inventory.transfers.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Transfers
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="detail-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h6 class="section-title mb-0">Transfer Information</h6>

                <span class="status-badge status-{{ $transfer->status }}">
                    {{ str_replace('_', ' ', $transfer->status) }}
                </span>
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="detail-label">Transfer Number</div>
                    <div class="detail-value">{{ $transfer->transfer_number }}</div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Transfer Date</div>
                    <div class="detail-value">
                        {{ $transfer->transfer_date?->format('d M Y') }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Source Branch</div>
                    <div class="detail-value">
                        {{ $transfer->fromBranch->branch_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Destination Branch</div>
                    <div class="detail-value">
                        {{ $transfer->toBranch->branch_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Requested By</div>
                    <div class="detail-value">
                        {{ $transfer->requestedBy->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Approved By</div>
                    <div class="detail-value">
                        {{ $transfer->approvedBy->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Dispatched By</div>
                    <div class="detail-value">
                        {{ $transfer->dispatchedBy->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="detail-label">Received By</div>
                    <div class="detail-value">
                        {{ $transfer->receivedBy->name ?? '-' }}
                    </div>
                </div>

                @if($transfer->remarks)
                    <div class="col-12">
                        <div class="detail-label">Remarks</div>
                        <div class="detail-value">{{ $transfer->remarks }}</div>
                    </div>
                @endif

            </div>
        </div>

        <div class="detail-card">
            <h6 class="section-title">Transfer Products</h6>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>Requested</th>
                            <th>Dispatched</th>
                            <th>Received</th>
                            <th>Pending</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transfer->items as $item)
                            @php
                                $variant = $item->productVariant;
                                $pending = (float) $item->dispatched_quantity
                                    - (float) $item->received_quantity;
                            @endphp

                            <tr>
                                <td>
                                    {{ $variant->product->product_name ?? '-' }}
                                </td>

                                <td>{{ $variant->sku ?? '-' }}</td>

                                <td>{{ $variant->size->size_name ?? '-' }}</td>

                                <td>{{ $variant->colour->colour_name ?? '-' }}</td>

                                <td>{{ number_format((float) $item->requested_quantity, 3) }}</td>

                                <td>{{ number_format((float) $item->dispatched_quantity, 3) }}</td>

                                <td>{{ number_format((float) $item->received_quantity, 3) }}</td>

                                <td>
                                    <span class="{{ $pending > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                        {{ number_format(max(0, $pending), 3) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No products found in this transfer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Transfer Actions --}}

        @if($transfer->status === 'draft')
            <div class="detail-card">
                <h6 class="section-title">Approve Transfer</h6>

                <p class="text-muted">
                    Approve this request before dispatching the products.
                </p>

                <form method="POST"
                      action="{{ route('inventory.transfers.approve', $transfer) }}"
                      onsubmit="return confirm('Are you sure you want to approve this transfer?');">
                    @csrf

                    <button type="submit" class="btn btn-primary action-btn">
                        <i class="fas fa-check me-1"></i> Approve Transfer
                    </button>
                </form>
            </div>
        @endif

        @if($transfer->status === 'approved')
            <div class="detail-card">
                <h6 class="section-title">Dispatch Stock</h6>

                <p class="text-muted">
                    Dispatching will reduce the available stock at the source branch.
                </p>

                <form method="POST"
                      action="{{ route('inventory.transfers.dispatch', $transfer) }}"
                      onsubmit="return confirm('Dispatch all requested products from the source branch?');">
                    @csrf

                    <button type="submit" class="btn btn-warning action-btn">
                        <i class="fas fa-truck me-1"></i> Dispatch Stock
                    </button>
                </form>
            </div>
        @endif

        @if(in_array($transfer->status, ['dispatched', 'partially_received'], true))
            <div class="detail-card">
                <h6 class="section-title">Receive Stock</h6>

                <p class="text-muted">
                    Enter the cumulative quantity received for each product.
                    Previously received quantities are shown automatically.
                </p>

                <form method="POST"
                      action="{{ route('inventory.transfers.receive', $transfer) }}"
                      onsubmit="return confirm('Save the received quantities?');">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Dispatched Quantity</th>
                                    <th>Previously Received</th>
                                    <th>New Total Received</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($transfer->items as $item)
                                    <tr>
                                        <td>
                                            {{ $item->productVariant->product->product_name ?? '-' }}
                                            <small class="d-block text-muted">
                                                {{ $item->productVariant->sku ?? '' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ number_format((float) $item->dispatched_quantity, 3) }}
                                        </td>

                                        <td>
                                            {{ number_format((float) $item->received_quantity, 3) }}
                                        </td>

                                        <td style="min-width:180px;">
                                            <input type="number"
                                                   name="received_quantities[{{ $item->id }}]"
                                                   class="form-control"
                                                   min="{{ $item->received_quantity }}"
                                                   max="{{ $item->dispatched_quantity }}"
                                                   step="0.001"
                                                   value="{{ $item->received_quantity }}"
                                                   required>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-success action-btn">
                        <i class="fas fa-box-open me-1"></i> Save Received Stock
                    </button>
                </form>
            </div>
        @endif

    </div>
</div>
@endsection