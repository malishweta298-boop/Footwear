 @extends('layouts.admin')

@section('title', 'Reports Dashboard')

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
.zap-ui a {text-decoration:none;}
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
    width:50px;height:50px;
    display:flex;align-items:center;justify-content:center;
    border-radius:16px;margin-bottom:15px;font-size:21px;
}
.zap-icon.is-green {background:#E1F3EA;color:#2E8B63;}
.zap-icon.is-blue {background:#DCE8F4;color:#24507F;}
.zap-icon.is-purple {background:#F0E9FA;color:#7654A5;}
.zap-card-title {
    margin:0 0 7px;
    font-family:var(--f-head);
    font-size:1.1rem;font-weight:700;
}
.zap-card-text {
    margin:0 0 18px;color:var(--muted);
    font-size:13px;line-height:1.6;
}
.zap-divider {
    border:0;height:1px;background:var(--line);margin:0 0 16px;
}
.zap-links {
    display:flex;flex-direction:column;gap:10px;margin-top:auto;
}
.zap-link {
    display:flex;align-items:center;justify-content:space-between;
    gap:10px;padding:12px 15px;border-radius:12px;
    background:var(--sky-lt);color:var(--royal);
    font-size:13px;font-weight:700;border:0;
}
a.zap-link:hover {background:var(--royal);color:#fff;}
.zap-note {
    margin-top:20px;padding:14px 18px;border-radius:14px;
    background:#F5F8FC;color:var(--muted);
    font-size:12px;line-height:1.6;
}
@media(max-width:767px) {
    .zap-report-card {margin-bottom:5px;}
}
</style>

<div class="container-fluid zap-ui">

    <div class="zap-toolbar-card">
        <h3 class="zap-page-title">Reports Dashboard</h3>
        <p class="zap-page-sub">
            View sales, purchases, inventory, financial and branch-wise business reports.
        </p>
    </div>

    <div class="row">

        {{-- SALES REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-green">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h5 class="zap-card-title">Sales Reports</h5>
                <p class="zap-card-text">
                    Analyse sales performance, transactions and customer sales.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.sales.index') }}" class="zap-link">
                        Sales Report <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- PURCHASE REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-blue">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h5 class="zap-card-title">Purchase Reports</h5>
                <p class="zap-card-text">
                    Review purchase registers, supplier transactions and returns.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.purchases.index') }}" class="zap-link">
                        Purchase Register <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('reports.purchases.supplier-wise') }}" class="zap-link">
                        Supplier-wise Purchases <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('reports.purchases.returns') }}" class="zap-link">
                        Purchase Returns <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('reports.purchases.pending-payments') }}" class="zap-link">
                        Pending Payments <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- INVENTORY REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-purple">
                    <i class="fas fa-boxes"></i>
                </div>
                <h5 class="zap-card-title">Inventory Reports</h5>
                <p class="zap-card-text">
                    Monitor branch stock, stock distribution and stock exceptions.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.inventory.stock-summary') }}" class="zap-link">
                        Stock Summary <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('reports.inventory.stock-distribution') }}" class="zap-link">
                        Stock Distribution <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('reports.inventory.stock-exceptions') }}" class="zap-link">
                        Stock Exceptions <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- BRANCH REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-green">
                    <i class="fas fa-store"></i>
                </div>
                <h5 class="zap-card-title">Branch Reports</h5>
                <p class="zap-card-text">
                    Review branch-wise business performance and operations.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.branches.index') }}" class="zap-link">
                        Branch Reports <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- EXPENSE REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-blue">
                    <i class="fas fa-receipt"></i>
                </div>
                <h5 class="zap-card-title">Expense Reports</h5>
                <p class="zap-card-text">
                    Track business expenses and review expense transactions.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.expenses.index') }}" class="zap-link">
                        Expense Report <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- FINANCIAL REPORTS --}}
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="zap-report-card">
                <div class="zap-icon is-purple">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h5 class="zap-card-title">Financial Reports</h5>
                <p class="zap-card-text">
                    View profitability, GST, cash flow and outstanding balances.
                </p>
                <hr class="zap-divider">
                <div class="zap-links">
                    <a href="{{ route('reports.financial.index') }}" class="zap-link">
                        Financial Reports <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="zap-note">
        <strong>Note:</strong> Reports are displayed according to your company and branch access permissions.
    </div>

</div>

@endsection