
@extends('layouts.admin')

@section('title', 'Branch Reports Dashboard')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#102542;">
                Branch Reports Dashboard
            </h3>
            <p class="text-muted mb-0">
                Combined sales and expense performance across branches.
            </p>
        </div>

        <span class="badge px-3 py-2"
              style="background:#D8C3A5;color:#102542;">
            BUSINESS OVERVIEW
        </span>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold" style="color:#102542;">
                Report Filters
            </h5>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('reports.branches.index') }}">
                <div class="row g-3">

                    @if(auth()->user()->branch_id === null)
                        <div class="col-md-4">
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

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">From Date</label>
                        <input type="date" name="from_date"
                               value="{{ $fromDate }}" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">To Date</label>
                        <input type="date" name="to_date"
                               value="{{ $toDate }}" class="form-control">
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn px-3"
                                style="background:#102542;color:white;">
                            <i class="fas fa-filter me-1"></i> Apply
                        </button>

                        <a href="{{ route('reports.branches.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Sales and Expense KPI Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Posted Sales</p>
                    <h4 class="fw-bold mb-1" style="color:#102542;">
                        ₹{{ number_format($salesSummary->total_sales ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">
                        {{ $salesSummary->sales_count ?? 0 }} invoices
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Amount Collected</p>
                    <h4 class="fw-bold mb-1 text-success">
                        ₹{{ number_format($salesSummary->collected_amount ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">Against posted sales</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Approved Expenses</p>
                    <h4 class="fw-bold mb-1 text-danger">
                        ₹{{ number_format($expenseSummary->approved_expenses ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">Approved expense amount</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Operating Balance</p>
                    <h4 class="fw-bold mb-1"
                        style="color:#C79C5A;">
                        ₹{{ number_format($operatingBalance, 2) }}
                    </h4>
                    <small class="text-muted">
                        Sales minus approved expenses
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Additional Summary --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Outstanding Sales</p>
                    <h5 class="fw-bold mb-0" style="color:#102542;">
                        ₹{{ number_format($salesSummary->outstanding_amount ?? 0, 2) }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Draft Expenses</p>
                    <h5 class="fw-bold mb-0" style="color:#C79C5A;">
                        ₹{{ number_format($expenseSummary->draft_expenses ?? 0, 2) }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <p class="text-muted mb-1">Cancelled Expenses</p>
                    <h5 class="fw-bold mb-0 text-danger">
                        ₹{{ number_format($expenseSummary->cancelled_expenses ?? 0, 2) }}
                    </h5>
                </div>
            </div>
        </div>

    </div>

    {{-- Branch Comparison --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#102542;">
                Branch Performance Comparison
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#F3F0EA;">
                        <tr>
                            <th class="px-3">Branch</th>
                            <th>Sales Invoices</th>
                            <th>Total Sales</th>
                            <th>Expense Records</th>
                            <th>Approved Expenses</th>
                            <th class="text-end px-3">Operating Balance</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($branchSummary as $branch)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ $branch->branch_name }}
                                </td>
                                <td>{{ $branch->sales_count }}</td>
                                <td>
                                    ₹{{ number_format($branch->total_sales, 2) }}
                                </td>
                                <td>{{ $branch->expense_count }}</td>
                                <td>
                                    ₹{{ number_format($branch->approved_expenses, 2) }}
                                </td>
                                <td class="text-end px-3 fw-semibold">
                                    ₹{{ number_format($branch->operating_balance, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No branch records available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Monthly Trend --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#102542;">
                Monthly Sales and Approved Expenses
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#F3F0EA;">
                        <tr>
                            <th class="px-3">Month</th>
                            <th>Sales</th>
                            <th>Approved Expenses</th>
                            <th class="text-end px-3">Difference</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($monthlySummary as $month)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $month->month)->format('F Y') }}
                                </td>
                                <td>
                                    ₹{{ number_format($month->sales, 2) }}
                                </td>
                                <td>
                                    ₹{{ number_format($month->expenses, 2) }}
                                </td>
                                <td class="text-end px-3 fw-semibold">
                                    ₹{{ number_format($month->sales - $month->expenses, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No monthly transaction data available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="alert alert-light border small text-muted mb-0">
        <strong>Note:</strong> Operating balance is a simple comparison of
        posted sales and approved expenses. It is not net profit or a
        complete accounting balance. Sales returns, cost of goods sold,
        taxes and other financial adjustments are not deducted here.
    </div>

</div>
@endsection
