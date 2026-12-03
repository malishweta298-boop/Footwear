
@extends('layouts.admin')

@section('title', 'Financial Reports')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.zap-ui {
    --navy:#12294A;
    --royal:#24507F;
    --blue:#3F73AD;
    --sky-lt:#DCE8F4;
    --mist:#EEF4FB;
    --muted:#5F7592;
    --line:rgba(141,178,218,.35);
    --f-head:'Outfit',system-ui,sans-serif;
    --f-body:'DM Sans',system-ui,sans-serif;
    color:var(--navy);
    font-family:var(--f-body);
}

.zap-ui a { text-decoration:none; }

.zap-toolbar-card {
    padding:20px 24px;
    margin-bottom:24px;
    border-radius:20px;
    background:#fff;
    box-shadow:0 8px 28px -22px rgba(18,41,74,.5);
}

.zap-page-title {
    margin:0;
    font-family:var(--f-head);
    font-size:1.4rem;
    font-weight:700;
}

.zap-page-sub {
    margin:4px 0 0;
    color:var(--muted);
    font-size:13px;
}

.zap-report-card {
    height:100%;
    display:flex;
    flex-direction:column;
    padding:24px;
    border-radius:20px;
    background:#fff;
    box-shadow:0 8px 28px -22px rgba(18,41,74,.5);
}

.zap-icon {
    width:50px;
    height:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:16px;
    margin-bottom:15px;
    font-size:21px;
}

.zap-icon.is-green {
    background:#E1F3EA;
    color:#2E8B63;
}

.zap-icon.is-blue {
    background:#DCE8F4;
    color:#24507F;
}

.zap-icon.is-purple {
    background:#F0E9FA;
    color:#7654A5;
}

.zap-card-title {
    margin:0 0 7px;
    font-family:var(--f-head);
    font-size:1.1rem;
    font-weight:700;
}

.zap-card-text {
    margin:0 0 18px;
    color:var(--muted);
    font-size:13px;
    line-height:1.6;
}

.zap-divider {
    border:0;
    height:1px;
    background:var(--line);
    margin:0 0 16px;
}

.zap-links {
    display:flex;
    flex-direction:column;
    gap:10px;
    margin-top:auto;
}

.zap-link {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:12px 15px;
    border-radius:12px;
    background:var(--sky-lt);
    color:var(--royal);
    font-size:13px;
    font-weight:700;
    border:0;
}

a.zap-link:hover {
    background:var(--royal);
    color:#fff;
}

.zap-link.is-disabled {
    background:var(--mist);
    color:var(--muted);
    cursor:not-allowed;
}

.zap-badge {
    padding:3px 9px;
    border-radius:20px;
    background:#FFF1D6;
    color:#9A6A12;
    font-size:10px;
    font-weight:700;
    white-space:nowrap;
}

.zap-note {
    margin-top:20px;
    padding:14px 18px;
    border-radius:14px;
    background:#F5F8FC;
    color:var(--muted);
    font-size:12px;
    line-height:1.6;
}

@media (max-width:767px) {
    .zap-report-card { margin-bottom:5px; }
}
</style>

<div class="container-fluid zap-ui">

    <div class="zap-toolbar-card">
        <h3 class="zap-page-title">Financial Reports</h3>
        <p class="zap-page-sub">
            Access financial reports that are separate from your existing sales, purchase and expense reports.
        </p>
    </div>

    <div class="row">

        {{-- OUTSTANDING --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-green">
                    <i class="fas fa-wallet"></i>
                </div>

                <h5 class="zap-card-title">Outstanding</h5>

                <p class="zap-card-text">
                    Monitor pending customer balances and supplier payments.
                </p>

                <hr class="zap-divider">

                <div class="zap-links">
    <a href="{{ route('reports.financial.customer-outstanding') }}" class="zap-link">
        Customer Outstanding
        <i class="fas fa-chevron-right"></i>
    </a>

    <a href="{{ route('reports.financial.supplier-outstanding') }}" class="zap-link">
        Supplier Outstanding
        <i class="fas fa-chevron-right"></i>
    </a>

    <a href="{{ route('reports.purchases.pending-payments') }}" class="zap-link">
        Pending Supplier Payments
        <i class="fas fa-chevron-right"></i>
    </a>
</div>
                </div>
            </div>
        </div>

        {{-- TAX & CASH FLOW --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-blue">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>

                <h5 class="zap-card-title">Tax &amp; Cash Flow</h5>

                <p class="zap-card-text">
                    Review GST reporting and the movement of business funds.
                </p>

                <hr class="zap-divider">

                <div class="zap-links">
                    <a href="{{ route('reports.financial.gst') }}" class="zap-link">
    GST Reports
    <i class="fas fa-chevron-right"></i>
</a>

<a href="{{ route('reports.financial.cash-flow') }}" class="zap-link">
    Cash Flow Summary
    <i class="fas fa-chevron-right"></i>
</a>

<a href="{{ route('reports.financial.profit-loss') }}" class="zap-link">
    Profit & Loss Report
    <i class="fas fa-chevron-right"></i>
</a>
                   
                </div>
            </div>
        </div>

        {{-- PROFITABILITY --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-purple">
                    <i class="fas fa-chart-pie"></i>
                </div>

                <h5 class="zap-card-title">Profitability</h5>

                <p class="zap-card-text">
                    A separate profitability report can be added if it provides calculations not already available in existing reports.
                </p>

                <hr class="zap-divider">

                <div class="zap-links">
                    <button type="button" class="zap-link is-disabled" disabled>
                        Profitability Report
                        <span class="zap-badge">Not Created</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div class="zap-note">
        <strong>Note:</strong> Existing Sales Reports, Purchase Reports and Expense Reports remain in their original locations. This dashboard does not duplicate those pages.
    </div>

</div>

@endsection
