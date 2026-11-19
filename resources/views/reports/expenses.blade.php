
@extends('layouts.admin')

@section('title', 'Branch-wise Expenses Report')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#102542;">
                Branch-wise Expenses Report
            </h3>
            <p class="text-muted mb-0">
                Monitor expenses, categories and payment methods across branches.
            </p>
        </div>
        <span class="badge px-3 py-2"
              style="background:#D8C3A5;color:#102542;">
            EXPENSE ANALYTICS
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
            <form method="GET" action="{{ route('reports.expenses.index') }}">
                <div class="row g-3">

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
                               value="{{ $fromDate }}" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">To Date</label>
                        <input type="date" name="to_date"
                               value="{{ $toDate }}" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach(['draft', 'approved', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(($validated['status'] ?? '') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((string)($validated['category_id'] ?? '') === (string)$category->id)>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All Payment Methods</option>
                            @foreach(['cash', 'bank', 'upi', 'cheque', 'other'] as $method)
                                <option value="{{ $method }}"
                                    @selected(($validated['payment_method'] ?? '') === $method)>
                                    {{ strtoupper($method) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-9 d-flex align-items-end gap-2">
                        <button type="submit" class="btn px-4"
                                style="background:#102542;color:white;">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>

                        <a href="{{ route('reports.expenses.index') }}"
                           class="btn btn-outline-secondary px-4">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Expenses</p>
                    <h4 class="fw-bold mb-1" style="color:#102542;">
                        ₹{{ number_format($summary->total_expenses ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">
                        {{ $summary->expense_count ?? 0 }} records
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Approved Expenses</p>
                    <h4 class="fw-bold mb-1 text-success">
                        ₹{{ number_format($summary->approved_amount ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">Approved amount</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Draft Expenses</p>
                    <h4 class="fw-bold mb-1" style="color:#C79C5A;">
                        ₹{{ number_format($summary->draft_amount ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">Awaiting approval</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Cancelled Expenses</p>
                    <h4 class="fw-bold mb-1 text-danger">
                        ₹{{ number_format($summary->cancelled_amount ?? 0, 2) }}
                    </h4>
                    <small class="text-muted">Cancelled amount</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Branch, Category and Payment Summaries --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0" style="color:#102542;">
                        Branch-wise Expenses
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($branchSummary as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $item->branch_name }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No expense records found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0" style="color:#102542;">
                        Category-wise Expenses
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($categorySummary as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $item->category_name }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No category records found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0" style="color:#102542;">
                        Payment Method Summary
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($paymentSummary as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ strtoupper($item->payment_method) }}</span>
                            <strong>₹{{ number_format($item->total, 2) }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No payment records found.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Expense Register --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color:#102542;">
                Expense Register
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#F3F0EA;">
                        <tr>
                            <th class="px-3">Expense No.</th>
                            <th>Date</th>
                            <th>Branch</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end px-3">Total Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($expenses as $expense)
                            <tr>
                                <td class="px-3 fw-semibold">
                                    {{ $expense->expense_number }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($expense->expense_date)->format('d-m-Y') }}
                                </td>
                                <td>{{ $expense->branch_name }}</td>
                                <td>{{ $expense->expense_title }}</td>
                                <td>{{ $expense->category_name }}</td>
                                <td>{{ strtoupper($expense->payment_method) }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'approved' => 'success',
                                            'draft' => 'warning',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$expense->status] ?? 'secondary' }}">
                                        {{ ucfirst($expense->status) }}
                                    </span>
                                </td>
                                <td class="text-end px-3 fw-semibold">
                                    ₹{{ number_format($expense->total_amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-receipt fa-2x text-muted mb-3"></i>
                                    <h6 class="text-muted">No expenses found</h6>
                                    <p class="text-muted mb-0">
                                        No expense records match the selected filters.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($expenses->hasPages())
            <div class="card-footer bg-white">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>

    <div class="text-muted small mt-3">
        Report period: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
        to {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}.
        Cancelled and draft expenses are shown separately from approved expenses.
    </div>

</div>
@endsection
