
@extends('layouts.admin')

@section('title', 'Sales History')

@section('content')
<div class="container-fluid py-4 zap-ui">

    <style>
        .zap-ui {
            --navy:#12294A;
            --navy-2:#17375C;
            --royal:#24507F;
            --blue:#3F73AD;
            --sky:#8DB2DA;
            --sky-md:#B9D0EA;
            --sky-lt:#DCE8F4;
            --mist:#EEF4FB;
            --muted:#5F7592;
            --line:rgba(141,178,218,.35);
            font-family:'DM Sans',sans-serif;
        }

        .zap-ui h3,.zap-ui h5 {
            font-family:'Outfit',sans-serif;
        }

        .zap-hero {
            position:relative;
            overflow:hidden;
            padding:27px 30px;
            border-radius:28px;
            background:linear-gradient(120deg,#DCE8F4,#A9C5E6);
            margin-bottom:25px;
        }

        .zap-hero::before,.zap-hero::after {
            content:"";
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,.24);
            pointer-events:none;
        }

        .zap-hero::before {
            width:190px;
            height:190px;
            right:8%;
            top:-105px;
        }

        .zap-hero::after {
            width:130px;
            height:130px;
            right:25%;
            bottom:-85px;
        }

        .zap-hero-content {
            position:relative;
            z-index:1;
        }

        .zap-breadcrumb {
            color:var(--royal);
            font-size:11px;
            font-weight:800;
            letter-spacing:1.5px;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .zap-hero h3 {
            color:var(--navy);
            font-size:27px;
            font-weight:800;
            margin:0 0 5px;
        }

        .zap-hero p {
            color:var(--muted);
            margin:0;
            font-size:13px;
        }

        .zap-hero-icon {
            width:54px;
            height:54px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:17px;
            background:rgba(255,255,255,.85);
            color:var(--royal);
            font-size:22px;
            box-shadow:0 5px 15px rgba(18,41,74,.08);
        }

        .zap-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            padding:10px 18px;
            border-radius:50px;
            font-size:12px;
            font-weight:700;
            text-decoration:none;
            transition:.2s ease;
            border:1px solid transparent;
            white-space:nowrap;
        }

        .zap-btn-primary {
            color:#fff;
            background:linear-gradient(135deg,#24507F,#3F73AD);
            box-shadow:0 5px 13px rgba(36,80,127,.18);
        }

        .zap-btn-primary:hover {
            color:#fff;
            transform:translateY(-1px);
            box-shadow:0 7px 17px rgba(36,80,127,.25);
        }

        .zap-btn-light {
            color:var(--royal);
            background:var(--mist);
            border-color:var(--line);
        }

        .zap-btn-light:hover {
            color:var(--navy);
            background:var(--sky-lt);
        }

        .zap-card {
            background:#fff;
            border:1px solid var(--line);
            border-radius:24px;
            padding:23px;
            margin-bottom:22px;
            box-shadow:0 5px 22px rgba(18,41,74,.045);
        }

        .zap-card-heading {
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:20px;
        }

        .zap-section-icon {
            width:40px;
            height:40px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
            border-radius:13px;
            background:var(--sky-lt);
            color:var(--royal);
        }

        .zap-card-heading h5 {
            color:var(--navy);
            font-size:16px;
            font-weight:800;
            margin:0;
        }

        .zap-card-heading small {
            color:var(--muted);
            font-size:11px;
        }

        .zap-label {
            display:block;
            color:var(--navy-2);
            font-size:12px;
            font-weight:800;
            margin-bottom:8px;
        }

        .zap-control {
            width:100%;
            min-height:43px;
            padding:10px 12px;
            border:1px solid #DCE8F4;
            border-radius:12px;
            background:#F8FAFD;
            color:var(--navy);
            font-family:'DM Sans',sans-serif;
            font-size:12px;
            transition:.2s ease;
        }

        .zap-control:focus {
            outline:none;
            border-color:var(--blue);
            background:#fff;
            box-shadow:0 0 0 3px rgba(63,115,173,.12);
        }

        .zap-table-wrap {
            overflow-x:auto;
            border:1px solid var(--line);
            border-radius:16px;
        }

        .zap-table {
            width:100%;
            min-width:1100px;
            border-collapse:separate;
            border-spacing:0;
            margin:0;
        }

        .zap-table th {
            padding:14px 13px;
            background:var(--mist);
            color:var(--royal);
            font-size:10px;
            font-weight:800;
            letter-spacing:.7px;
            text-transform:uppercase;
            white-space:nowrap;
            border-bottom:1px solid var(--line);
        }

        .zap-table td {
            padding:14px 13px;
            color:var(--navy-2);
            font-size:12px;
            border-bottom:1px solid #EAF0F7;
            vertical-align:middle;
            white-space:nowrap;
        }

        .zap-table tbody tr:last-child td {
            border-bottom:0;
        }

        .zap-table tbody tr:hover {
            background:#F7FAFE;
        }

        .zap-invoice {
            color:var(--royal);
            font-weight:800;
        }

        .zap-amount {
            font-weight:700;
            color:var(--navy);
        }

        .zap-status {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:6px 11px;
            border-radius:30px;
            font-size:10px;
            font-weight:800;
            text-transform:capitalize;
            background:var(--mist);
            color:var(--royal);
        }

        .zap-status-paid {
            background:#E7F5EE;
            color:#2E8B63;
        }

        .zap-status-partial {
            background:#FFF3DE;
            color:#A87535;
        }

        .zap-status-unpaid {
            background:#FCEDEC;
            color:#C0524F;
        }

        .zap-type {
            display:inline-flex;
            padding:5px 10px;
            border-radius:20px;
            font-size:10px;
            font-weight:800;
            text-transform:capitalize;
            background:#EAF2FC;
            color:#3F73AD;
        }

        .zap-type-wholesale {
            background:#F0EBFA;
            color:#7657A6;
        }

        .zap-empty {
            padding:45px 20px !important;
            text-align:center;
            color:var(--muted) !important;
        }

        .zap-empty i {
            display:block;
            font-size:30px;
            color:var(--sky);
            margin-bottom:12px;
        }

        .zap-card-top {
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:12px;
            margin-bottom:20px;
        }

        .zap-count {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:8px 13px;
            border-radius:30px;
            background:var(--mist);
            color:var(--royal);
            font-size:11px;
            font-weight:800;
        }

        .zap-print-btn {
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:8px 13px;
            border:1px solid var(--line);
            border-radius:10px;
            background:#fff;
            color:var(--royal);
            font-size:11px;
            font-weight:800;
            text-decoration:none;
            transition:.2s ease;
        }

        .zap-print-btn:hover {
            color:#fff;
            background:var(--royal);
            border-color:var(--royal);
        }

        .zap-pagination {
            margin-top:20px;
        }

        .zap-pagination nav p {
            color:var(--muted);
            font-size:12px;
        }

        .zap-pagination .pagination {
            gap:5px;
            flex-wrap:wrap;
        }

        .zap-pagination .page-link {
            border:1px solid var(--line);
            border-radius:9px !important;
            color:var(--royal);
            font-size:12px;
            background:#fff;
        }

        .zap-pagination .page-item.active .page-link {
            background:var(--royal);
            border-color:var(--royal);
            color:#fff;
        }

        .zap-alert {
            border-radius:14px;
            font-size:13px;
            border:1px solid #CDE9D9;
            background:#EFF9F3;
            color:#2E8B63;
            padding:14px 18px;
            margin-bottom:20px;
        }

        @media(max-width:767px) {
            .zap-hero {
                padding:22px;
            }

            .zap-hero h3 {
                font-size:23px;
            }

            .zap-card {
                padding:17px;
            }

            .zap-card-top {
                align-items:flex-start;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            .zap-ui * {
                transition:none !important;
            }
        }
    </style>

    {{-- Hero --}}
    <div class="zap-hero">
        <div class="zap-hero-content d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="zap-hero-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <div class="zap-breadcrumb">Sales / Transaction Records</div>
                    <h3>Sales History</h3>
                    <p>View completed sales, search invoices and reprint receipts.</p>
                </div>
            </div>

            <a href="{{ route('retail-pos.index') }}" class="zap-btn zap-btn-primary">
                <i class="fas fa-cash-register"></i>
                New Retail Sale
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="zap-alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Filters --}}
    <div class="zap-card">
        <div class="zap-card-heading">
            <div class="zap-section-icon">
                <i class="fas fa-filter"></i>
            </div>
            <div>
                <h5>Search & Filter Sales</h5>
                <small>Find invoices using customer, payment and date details</small>
            </div>
        </div>

        <form method="GET" action="{{ route('sales.index') }}">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="zap-label">Search Invoice / Customer</label>
                    <input type="text" name="search" class="zap-control"
                           value="{{ request('search') }}"
                           placeholder="Invoice number, customer name or phone">
                </div>

                <div class="col-md-2">
                    <label class="zap-label">Payment Status</label>
                    <select name="payment_status" class="zap-control">
                        <option value="">All</option>
                        @foreach(['paid','partial','unpaid'] as $status)
                            <option value="{{ $status }}" @selected(request('payment_status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="zap-label">Sale Type</label>
                    <select name="sale_type" class="zap-control">
                        <option value="">All</option>
                        <option value="retail" @selected(request('sale_type') === 'retail')>Retail</option>
                        <option value="wholesale" @selected(request('sale_type') === 'wholesale')>Wholesale</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="zap-label">From Date</label>
                    <input type="date" name="from_date" class="zap-control"
                           value="{{ request('from_date') }}">
                </div>

                <div class="col-md-2">
                    <label class="zap-label">To Date</label>
                    <input type="date" name="to_date" class="zap-control"
                           value="{{ request('to_date') }}">
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                    <button class="zap-btn zap-btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                        Search Sales
                    </button>

                    <a href="{{ route('sales.index') }}" class="zap-btn zap-btn-light">
                        <i class="fas fa-rotate-left"></i>
                        Reset Filters
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Invoice Records --}}
    <div class="zap-card">

        <div class="zap-card-top">
            <div class="zap-card-heading mb-0">
                <div class="zap-section-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h5>Invoice Records</h5>
                    <small>All available sales transactions</small>
                </div>
            </div>

            <span class="zap-count">
                <i class="fas fa-file-invoice-dollar"></i>
                {{ $sales->total() }} Invoices
            </span>
        </div>

        <div class="zap-table-wrap">
            <table class="zap-table">
                <thead>
                    <tr>
                        <th>Invoice No.</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Type</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>
                                <span class="zap-invoice">
                                    {{ $sale->invoice_number }}
                                </span>
                            </td>

                            <td>
                                {{ $sale->sale_date?->format('d-m-Y') }}
                            </td>

                            <td>
                                <strong>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</strong>
                            </td>

                            <td>
                                {{ $sale->branch->branch_name ?? '-' }}
                            </td>

                            <td>
                                <span class="zap-type {{ $sale->sale_type === 'wholesale' ? 'zap-type-wholesale' : '' }}">
                                    {{ ucfirst($sale->sale_type) }}
                                </span>
                            </td>

                            <td class="zap-amount">
                                ₹{{ number_format((float)$sale->grand_total,2) }}
                            </td>

                            <td>
                                ₹{{ number_format((float)$sale->paid_amount,2) }}
                            </td>

                            <td>
                                ₹{{ number_format((float)$sale->balance_amount,2) }}
                            </td>

                            <td>
                                <span class="zap-status zap-status-{{ strtolower($sale->payment_status) }}">
                                    {{ ucfirst($sale->payment_status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('retail-pos.invoice', $sale->id) }}"
                                   class="zap-print-btn" target="_blank">
                                    <i class="fas fa-print"></i>
                                    View / Print
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="zap-empty">
                                <i class="fas fa-receipt"></i>
                                <strong>No sales invoices found.</strong>
                                <div class="mt-1">Try changing your search or filter criteria.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="zap-pagination">
            {{ $sales->links() }}
        </div>

    </div>
</div>
@endsection
