
@extends('layouts.admin')

@section('title', 'Branch-wise Sales Report')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#102542;">Branch-wise Sales Report</h3>
            <p class="text-muted mb-0">Sales performance, collections and returns</p>
        </div>
        <span class="badge rounded-pill px-3 py-2"
              style="background:#D8C3A5;color:#102542;">
            SALES ANALYTICS
        </span>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.sales.index') }}">
                <div class="row g-3 align-items-end">

                    @if(auth()->user()->branch_id === null)
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string)$selectedBranchId === (string)$branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">From Date</label>
                        <input type="date" name="from_date"
                               class="form-control" value="{{ $fromDate }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">To Date</label>
                        <input type="date" name="to_date"
                               class="form-control" value="{{ $toDate }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Sale Type</label>
                        <select name="sale_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="retail" @selected(request('sale_type') === 'retail')>Retail</option>
                            <option value="wholesale" @selected(request('sale_type') === 'wholesale')>Wholesale</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button class="btn btn-primary flex-grow-1" type="submit">
                            <i class="bi bi-funnel me-1"></i> Apply
                        </button>
                        <a href="{{ route('reports.sales.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Posted Sales</div>
                    <h4 class="fw-bold mt-2 mb-0" style="color:#102542;">
                        {{ number_format($summary->sales_count ?? 0) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Gross Sales</div>
                    <h4 class="fw-bold mt-2 mb-0" style="color:#1E3A5F;">
                        ₹{{ number_format((float)($summary->gross_sales ?? 0), 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Amount Collected</div>
                    <h4 class="fw-bold mt-2 mb-0" style="color:#198754;">
                        ₹{{ number_format((float)($summary->paid_amount ?? 0), 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Outstanding</div>
                    <h4 class="fw-bold mt-2 mb-0" style="color:#b7791f;">
                        ₹{{ number_format((float)($summary->outstanding_amount ?? 0), 2) }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3">
                    Retail and Wholesale
                </div>
                <div class="card-body">
                    @forelse($typeSummary as $type)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-capitalize">{{ $type->sale_type }}</span>
                            <span class="fw-semibold">
                                {{ $type->sales_count }} sales ·
                                ₹{{ number_format((float)$type->total, 2) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No posted sales found for this period.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold py-3">
                    Payment Method Summary
                </div>
                <div class="card-body">
                    @forelse($paymentSummary as $payment)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-capitalize">
                                {{ str_replace('_', ' ', $payment->payment_method) }}
                            </span>
                            <span class="fw-semibold">
                                ₹{{ number_format((float)$payment->total, 2) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No payment records found for this period.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold py-3">
            Sales Returns
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Processed Returns</div>
                    <h5 class="fw-bold">{{ number_format($returnSummary->return_count ?? 0) }}</h5>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Returned Amount</div>
                    <h5 class="fw-bold">
                        ₹{{ number_format((float)($returnSummary->returned_amount ?? 0), 2) }}
                    </h5>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Refund Amount</div>
                    <h5 class="fw-bold">
                        ₹{{ number_format((float)($returnSummary->refund_amount ?? 0), 2) }}
                    </h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Sales Register</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#F4F1EB;">
                        <tr>
                            <th class="ps-3">Invoice</th>
                            <th>Date</th>
                            <th>Branch</th>
                            <th>Customer</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end pe-3">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $sale->invoice_number }}
                                </td>
                                <td>{{ $sale->sale_date?->format('d-m-Y') }}</td>
                                <td>{{ $sale->branch?->branch_name ?? '—' }}</td>
                                <td>{{ $sale->customer?->customer_name ?? 'Walk-in Customer' }}</td>
                                <td class="text-capitalize">{{ $sale->sale_type }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    ₹{{ number_format((float)$sale->grand_total, 2) }}
                                </td>
                                <td class="text-end">
                                    ₹{{ number_format((float)$sale->paid_amount, 2) }}
                                </td>
                                <td class="text-end pe-3">
                                    ₹{{ number_format((float)$sale->balance_amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                                    No posted sales found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sales->hasPages())
            <div class="card-footer bg-white">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

    <p class="small text-muted mt-3">
        Gross sales are based on posted invoices. Returns are displayed separately
        and are not deducted from gross sales in this report.
    </p>

</div>
@endsection
