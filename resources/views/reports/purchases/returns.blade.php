
@extends('layouts.admin')

@section('content')
@php
    $company = auth()->user()->company ?? null;

    $money = fn ($value) => number_format((float) $value, 2);

    $returnCount = $summary->return_count ?? 0;
    $subtotal = $summary->subtotal ?? 0;
    $discount = $summary->discount_amount ?? 0;
    $returnTotal = $summary->return_total ?? 0;
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap');

    .purchase-return-page {
        --ink: #263b55;
        --muted: #718096;
        --pink: #fce8f1;
        --sky: #e7f3ff;
        --paper: #ffffff;
        --line: #e5edf5;
        font-family: 'DM Sans', sans-serif;
        color: var(--ink);
    }

    .purchase-return-page h2,
    .purchase-return-page h3,
    .purchase-return-page h4 {
        font-family: 'Outfit', sans-serif;
    }

    .return-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .return-heading h2 {
        font-weight: 800;
        margin: 0;
        font-size: 25px;
    }

    .return-heading p {
        color: var(--muted);
        margin: 5px 0 0;
        font-size: 13px;
    }

    .return-card {
        background: white;
        border: 1px solid var(--line);
        border-radius: 15px;
        padding: 19px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(35, 65, 100, .04);
    }

    .return-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .return-stat small {
        color: var(--muted);
        font-weight: 600;
    }

    .return-stat h3 {
        font-size: 23px;
        font-weight: 800;
        margin: 8px 0 0;
    }

    .return-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .return-icon.pink { background: var(--pink); color: #bd648c; }
    .return-icon.sky { background: var(--sky); color: #4386bd; }
    .return-icon.lilac { background: #f0eaff; color: #8068c4; }
    .return-icon.mint { background: #e6f7ef; color: #419b70; }

    .return-panel {
        background: white;
        border: 1px solid var(--line);
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .return-panel h4 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 17px;
    }

    .return-panel label {
        color: #52647b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .return-panel .form-control,
    .return-panel .form-select {
        border: 1px solid #dfe8f1;
        border-radius: 9px;
        min-height: 40px;
        font-size: 13px;
    }

    .return-btn {
        border: 0;
        border-radius: 9px;
        padding: 10px 17px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .return-btn.primary {
        background: #dceeff;
        color: #315f8e;
    }

    .return-btn.light {
        background: #f5e9ef;
        color: #965b77;
    }

    .return-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .return-table thead th {
        background: #edf5fd;
        color: #4a6683;
        padding: 13px 11px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .35px;
        white-space: nowrap;
    }

    .return-table tbody td {
        border-bottom: 1px solid #edf1f6;
        padding: 13px 11px;
        font-size: 12px;
        vertical-align: middle;
    }

    .return-table tbody tr:hover {
        background: #fff9fc;
    }

    .return-number {
        font-weight: 800;
        color: #477eae;
    }

    .return-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .status-approved,
    .status-completed {
        background: #e5f6ed;
        color: #34845d;
    }

    .status-draft {
        background: #fff3dc;
        color: #a47732;
    }

    .status-cancelled {
        background: #fce8ed;
        color: #b75a70;
    }

    .return-empty {
        padding: 45px 15px;
        text-align: center;
        color: var(--muted);
    }

    .return-empty i {
        font-size: 35px;
        color: #b8cde1;
        margin-bottom: 12px;
    }

    .return-pagination {
        padding-top: 17px;
    }

    .return-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .return-print {
        display: none;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            background: white !important;
        }

        body * {
            visibility: hidden !important;
        }

        .return-print,
        .return-print * {
            visibility: visible !important;
        }

        .return-print {
            display: block !important;
            position: absolute;
            inset: 0;
            width: 100%;
            color: #172b43;
            font-family: Arial, sans-serif;
        }

        .return-screen {
            display: none !important;
        }

        .print-letterhead {
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 2px solid #294d73;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .print-letterhead img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .print-letterhead h2 {
            font-size: 21px;
            margin: 0 0 5px;
        }

        .print-letterhead p {
            margin: 2px 0;
            font-size: 10px;
        }

        .print-title {
            text-align: center;
            margin: 15px 0;
        }

        .print-title h3 {
            font-size: 17px;
            margin: 0;
        }

        .print-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .return-table {
            min-width: 0;
        }

        .return-table thead th {
            background: #e8eff7 !important;
            color: #172b43 !important;
            border: 1px solid #b9c8d8;
            padding: 8px 5px;
            font-size: 9px;
        }

        .return-table tbody td {
            border: 1px solid #d5dee8;
            padding: 7px 5px;
            font-size: 9px;
        }

        .return-status {
            background: none !important;
            color: #172b43 !important;
            padding: 0;
        }

        .print-footer {
            margin-top: 35px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
        }
    }
</style>

<div class="purchase-return-page">

    <div class="return-screen">

        <div class="return-heading">
            <div>
                <h2>Purchase Return Report</h2>
                <p>Track supplier returns, return values and processing status.</p>
            </div>

            <button type="button" class="return-btn primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Report
            </button>
        </div>

        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="return-card">
                    <div class="return-stat">
                        <div>
                            <small>Total Returns</small>
                            <h3>{{ number_format($returnCount) }}</h3>
                        </div>
                        <div class="return-icon pink">
                            <i class="fas fa-undo"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="return-card">
                    <div class="return-stat">
                        <div>
                            <small>Subtotal</small>
                            <h3>₹{{ $money($subtotal) }}</h3>
                        </div>
                        <div class="return-icon sky">
                            <i class="fas fa-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="return-card">
                    <div class="return-stat">
                        <div>
                            <small>Total Discount</small>
                            <h3>₹{{ $money($discount) }}</h3>
                        </div>
                        <div class="return-icon lilac">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="return-card">
                    <div class="return-stat">
                        <div>
                            <small>Total Return Value</small>
                            <h3>₹{{ $money($returnTotal) }}</h3>
                        </div>
                        <div class="return-icon mint">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="return-panel">
            <h4><i class="fas fa-filter me-2"></i>Filter Purchase Returns</h4>

            <form method="GET" action="{{ route('reports.purchases.returns') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-2 col-md-6">
                        <label>From Date</label>
                        <input type="date" name="from_date"
                               class="form-control"
                               value="{{ request('from_date', $fromDate ?? '') }}">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label>To Date</label>
                        <input type="date" name="to_date"
                               class="form-control"
                               value="{{ request('to_date', $toDate ?? '') }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Supplier</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">All Suppliers</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    @selected((string) $selectedSupplierId === (string) $supplier->id)>
                                    {{ $supplier->supplier_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    @selected((string) $selectedBranchId === (string) $branch->id)>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="return-btn primary">
                            <i class="fas fa-search"></i> Apply
                        </button>

                        <a href="{{ route('reports.purchases.returns') }}"
                           class="return-btn light">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <div class="return-panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Purchase Return Details</h4>
                    <small class="text-muted">
                        Showing {{ $returns->firstItem() ?? 0 }}
                        to {{ $returns->lastItem() ?? 0 }}
                        of {{ $returns->total() }} returns
                    </small>
                </div>
            </div>

            <div class="table-responsive">
                <table class="return-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Return Number</th>
                            <th>Return Date</th>
                            <th>Purchase Number</th>
                            <th>Supplier</th>
                            <th>Branch</th>
                            <th>Return Type</th>
                            <th>Status</th>
                            <th>Subtotal</th>
                            <th>Discount</th>
                            <th>Return Amount</th>
                            <th>Reason</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($returns as $index => $return)
                            <tr>
                                <td>{{ $returns->firstItem() + $index }}</td>

                                <td class="return-number">
                                    {{ $return->return_number }}
                                </td>

                                <td>
                                    {{ $return->return_date?->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $return->purchase?->purchase_number ?? '—' }}
                                </td>

                                <td>
                                    {{ $return->supplier?->supplier_name ?? '—' }}
                                </td>

                                <td>
                                    {{ $return->branch?->branch_name ?? '—' }}
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $return->return_type)) }}
                                </td>

                                <td>
                                    <span class="return-status status-{{ $return->status }}">
                                        {{ ucfirst($return->status) }}
                                    </span>
                                </td>

                                <td>₹{{ $money($return->subtotal) }}</td>
                                <td>₹{{ $money($return->discount_amount) }}</td>
                                <td><strong>₹{{ $money($return->total_amount) }}</strong></td>

                                <td>{{ $return->reason ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12">
                                    <div class="return-empty">
                                        <i class="fas fa-undo-alt d-block"></i>
                                        <strong>No purchase returns found</strong>
                                        <p class="mb-0 mt-1">Try changing your date or supplier filters.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="return-pagination">
                {{ $returns->links() }}
            </div>

        </div>

    </div>

    {{-- Print-only report --}}
    <div class="return-print">

        <div class="print-letterhead">
            @if($company?->logo)
                <img src="{{ $company->logo }}" alt="Company Logo">
            @endif

            <div>
                <h2>{{ $company?->company_name ?? $company?->name ?? config('app.name') }}</h2>

                @if($company?->address)
                    <p>{{ $company->address }}</p>
                @endif

                @if($company?->phone)
                    <p>Phone: {{ $company->phone }}</p>
                @endif

                @if($company?->email)
                    <p>Email: {{ $company->email }}</p>
                @endif
            </div>
        </div>

        <div class="print-title">
            <h3>PURCHASE RETURN REPORT</h3>
            <p>
                Period:
                {{ $fromDate ?? '—' }} to {{ $toDate ?? '—' }}
            </p>
        </div>

        <div class="print-summary">
            <strong>Total Returns: {{ number_format($returnCount) }}</strong>
            <strong>Subtotal: ₹{{ $money($subtotal) }}</strong>
            <strong>Discount: ₹{{ $money($discount) }}</strong>
            <strong>Return Value: ₹{{ $money($returnTotal) }}</strong>
        </div>

        <table class="return-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Return Number</th>
                    <th>Date</th>
                    <th>Purchase Number</th>
                    <th>Supplier</th>
                    <th>Branch</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Return Amount</th>
                    <th>Reason</th>
                </tr>
            </thead>

            <tbody>
                @forelse($returns as $index => $return)
                    <tr>
                        <td>{{ $returns->firstItem() + $index }}</td>
                        <td>{{ $return->return_number }}</td>
                        <td>{{ $return->return_date?->format('d-m-Y') }}</td>
                        <td>{{ $return->purchase?->purchase_number ?? '—' }}</td>
                        <td>{{ $return->supplier?->supplier_name ?? '—' }}</td>
                        <td>{{ $return->branch?->branch_name ?? '—' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $return->return_type)) }}</td>
                        <td>{{ ucfirst($return->status) }}</td>
                        <td>₹{{ $money($return->subtotal) }}</td>
                        <td>₹{{ $money($return->discount_amount) }}</td>
                        <td>₹{{ $money($return->total_amount) }}</td>
                        <td>{{ $return->reason ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12">No purchase returns found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="print-footer">
            <span>Generated on: {{ now()->format('d-m-Y h:i A') }}</span>
            <span>Authorized Signature: ____________________</span>
        </div>

    </div>

</div>
@endsection
