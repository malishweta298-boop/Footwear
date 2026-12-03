@extends('layouts.admin')

@section('title', 'Purchase Returns')

@section('content')
<div class="container-fluid purchase-returns-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">Purchase Returns</h3>
            <p class="text-muted mb-0">Manage products returned to suppliers.</p>
        </div>

        <a href="{{ route('purchase-returns.create') }}" class="btn btn-return">
            <i class="fas fa-plus me-1"></i> Create Purchase Return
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
            <strong>Please check:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-pink">
            <h5 class="mb-0">Purchase Return Register</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Return Number</th>
                            <th>Purchase Number</th>
                            <th>Return Date</th>
                            <th>Return Type</th>
                            <th class="text-end">Total Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $return)
                            <tr>
                                <td class="fw-semibold">{{ $return->return_number }}</td>
                                <td>{{ $return->purchase->purchase_number ?? '—' }}</td>
                                <td>{{ $return->return_date?->format('d-m-Y') }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $return->return_type)) }}</td>
                                <td class="text-end">₹{{ number_format((float) $return->total_amount, 2) }}</td>
                                <td>
                                    <span class="status-badge status-{{ $return->status }}">
                                        {{ ucwords(str_replace('_', ' ', $return->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('purchase-returns.show', $return) }}"
                                       class="btn btn-sm btn-view">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-rotate-left fa-2x mb-3 d-block"></i>
                                    No purchase returns found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $returns->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.purchase-returns-page {
    --return-pink: #FCE4EC;
    --return-sky: #E1F3FA;
    --return-peach: #FFF1E6;
    --return-text: #51464b;
    color: var(--return-text);
}

.purchase-returns-page .bg-pink {
    background: var(--return-pink);
    color: var(--return-text);
}

.purchase-returns-page .btn-return {
    background: #F8D7E2;
    color: #754c5d;
    border: 1px solid #efc4d2;
}

.purchase-returns-page .btn-return:hover {
    background: #f4c6d5;
    color: #684153;
}

.purchase-returns-page .btn-view {
    background: var(--return-sky);
    color: #496675;
    border: 1px solid #cce8f2;
}

.purchase-returns-page .table thead th {
    background: #FFF1E6;
    color: #66534a;
    white-space: nowrap;
}

.purchase-returns-page .status-badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: #f1f1f1;
}

.purchase-returns-page .status-draft {
    background: #FFF8E1;
    color: #8a6b25;
}

.purchase-returns-page .status-completed {
    background: #E8F5E9;
    color: #47734b;
}

.purchase-returns-page .status-cancelled {
    background: #FCE4EC;
    color: #96556b;
}
</style>
@endsection
