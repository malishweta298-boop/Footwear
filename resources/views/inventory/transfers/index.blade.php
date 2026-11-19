 @extends('layouts.admin')

@section('title', 'Stock Transfers')
@section('page-title', 'Stock Transfer Management')

@section('content')
<div class="container-fluid">

    <style>
        .transfer-page {
            color: #102542;
        }

        .transfer-page .transfer-card {
            background: #fff;
            border: 1px solid #e8e3d9;
            border-radius: 12px;
            padding: 22px;
        }

        .transfer-page .transfer-heading {
            font-weight: 700;
            color: #102542;
        }

        .transfer-page .btn-transfer {
            background: #102542;
            color: #fff;
            border-radius: 7px;
            padding: 9px 16px;
            text-decoration: none;
        }

        .transfer-page .btn-transfer:hover {
            background: #1e3a5f;
            color: #fff;
        }

        .transfer-page .table th {
            background: #f7f6f0;
            color: #102542;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .transfer-page .table td {
            vertical-align: middle;
            font-size: 13px;
        }

        .transfer-page .status-badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-draft { background: #eee; color: #555; }
        .status-approved { background: #dbeafe; color: #1d4ed8; }
        .status-dispatched { background: #fff0d5; color: #946200; }
        .status-partially_received { background: #f3e8ff; color: #7e22ce; }
        .status-received { background: #dcfce7; color: #15803d; }
    </style>

    <div class="transfer-page">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="transfer-heading mb-1">Stock Transfers</h4>
                <p class="text-muted mb-0">
                    Manage stock movement between branches.
                </p>
            </div>

            <a href="{{ route('inventory.transfers.create') }}" class="btn-transfer">
                <i class="fas fa-plus me-1"></i> New Stock Transfer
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

        <div class="transfer-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="transfer-heading mb-0">Transfer Records</h6>
                <span class="text-muted small">
                    Total: {{ $transfers->total() }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Transfer Number</th>
                            <th>From Branch</th>
                            <th>To Branch</th>
                           <th>Transfer Date</th>
<th>Requested By</th>
<th>Items</th>
<th>In Transit Qty</th>
<th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transfers as $transfer)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $transfer->transfer_number }}
                                </td>

                                <td>
                                    {{ $transfer->fromBranch->branch_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->toBranch->branch_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->transfer_date?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->requestedBy->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="status-badge status-{{ $transfer->status }}">
                                        {{ str_replace('_', ' ', $transfer->status) }}
                                    </span>
                                </td>
                                <td>
    {{ $transfer->items->count() }}
</td>

<td class="fw-semibold">
    {{ number_format(
        $transfer->items->sum(function ($item) {
            return max(
                0,
                (float) $item->dispatched_quantity -
                (float) $item->received_quantity
            );
        }),
        3
    ) }}
</td>

                                <td>
                                    <a href="{{ route('inventory.transfers.show', $transfer) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-truck-loading fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-2">No stock transfers found.</p>
                                    <a href="{{ route('inventory.transfers.create') }}"
                                       class="btn-transfer d-inline-block">
                                        Create Your First Transfer
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transfers->links() }}
            </div>

        </div>
    </div>
</div>
@endsection