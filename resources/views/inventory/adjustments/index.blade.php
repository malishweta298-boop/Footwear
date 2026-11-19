
@extends('layouts.admin')

@section('title', 'Stock Adjustments')
@section('page-title', 'Stock Adjustments')

@section('content')

<div class="container-fluid">

    <style>
        .adjustment-page {
            color: #102542;
        }

        .adjustment-card {
            background: #fff;
            border: 1px solid #e8e3da;
            border-radius: 12px;
            padding: 20px;
        }

        .adjustment-table th {
            background: #f5f7fa;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 13px;
        }

        .adjustment-table td {
            padding: 13px;
            vertical-align: middle;
            font-size: 13px;
        }

        .adjustment-number {
            color: #102542;
            font-weight: 700;
        }

        .adjustment-muted {
            color: #8490a0;
            font-size: 12px;
        }

        .adjustment-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .adjustment-draft {
            background: #fff0d9;
            color: #a76812;
        }

        .adjustment-approved {
            background: #e8f5ed;
            color: #247443;
        }

        .adjustment-other {
            background: #edf2f8;
            color: #294867;
        }

        .adjustment-create-btn {
            background: #102542;
            border-color: #102542;
            color: #fff;
        }

        .adjustment-create-btn:hover {
            background: #1e3a5f;
            color: #fff;
        }
    </style>

    <div class="adjustment-page">

        {{-- Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h4 class="fw-bold mb-1">Stock Adjustments</h4>
                <p class="text-muted small mb-0">
                    Manage physical stock counts and inventory corrections.
                </p>
            </div>

            <a href="{{ route('inventory.adjustments.create') }}"
               class="btn adjustment-create-btn mt-2">
                <i class="fas fa-plus me-1"></i>
                Create Adjustment
            </a>

        </div>

        {{-- Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Adjustment Table --}}
        <div class="adjustment-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Adjustment Records</h6>
                    <div class="adjustment-muted">
                        {{ $adjustments->total() }} total adjustments
                    </div>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-hover adjustment-table mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Adjustment Number</th>
                            <th>Branch</th>
                            <th>Adjustment Date</th>
                            <th>Reason</th>
                            <th>Created By</th>
                            <th>Approved By</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($adjustments as $index => $adjustment)

                            <tr>

                                <td>
                                    {{ $adjustments->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="adjustment-number">
                                        {{ $adjustment->adjustment_number }}
                                    </div>
                                </td>

                                <td>
                                    {{ $adjustment->branch?->branch_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $adjustment->adjustment_date?->format('d M Y') }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($adjustment->reason, 45) }}
                                </td>

                                <td>
                                    {{ $adjustment->createdBy?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $adjustment->approvedBy?->name ?? '—' }}
                                </td>

                                <td>
                                    @if($adjustment->status === 'draft')
                                        <span class="adjustment-status adjustment-draft">
                                            Draft
                                        </span>
                                    @elseif($adjustment->status === 'approved')
                                        <span class="adjustment-status adjustment-approved">
                                            Approved
                                        </span>
                                    @else
                                        <span class="adjustment-status adjustment-other">
                                            {{ ucfirst($adjustment->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('inventory.adjustments.show', $adjustment) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                        View
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-clipboard-list fa-2x text-muted mb-3"></i>

                                    <div class="fw-semibold text-muted">
                                        No stock adjustments found
                                    </div>

                                    <div class="small text-muted mt-1">
                                        Create an adjustment when you need to record a physical stock count.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $adjustments->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
