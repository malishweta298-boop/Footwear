
@extends('layouts.admin')

@section('title', 'Expense Details')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD;
        --sky:#8DB2DA; --sky-lt:#DCE8F4; --mist:#EEF4FB;
        --muted:#5F7592; --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --warn:#9A6A12; --warn-soft:#FFF1D6;
        font-family:'DM Sans',sans-serif; color:var(--navy-2);
    }
    .zap-ui .zap-hero {
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;
        padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4,#A9C5E6);
    }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:58px; height:58px; display:grid; place-items:center; flex:none;
        border-radius:19px; background:#fff; color:var(--blue); font-size:1.45rem;
    }
    .zap-ui .zap-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zap-page-title { margin:0 0 3px; font:700 1.8rem 'Outfit',sans-serif; color:var(--navy); }
    .zap-ui .zap-page-sub { margin:0; color:#34527A; font-size:13.5px; }
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 19px; border:0; border-radius:999px;
        font:700 13px 'DM Sans',sans-serif; text-decoration:none; cursor:pointer;
    }
    .zap-ui .is-primary { color:#fff; background:linear-gradient(145deg,var(--blue),var(--royal)); }
    .zap-ui .is-ghost { color:var(--royal); background:var(--mist); border:1px solid var(--line); }
    .zap-ui .is-danger { color:#fff; background:#B94B49; }
    .zap-ui .is-success { color:#fff; background:#2E8B63; }
    .zap-ui .card {
        border:0; border-radius:24px; overflow:hidden; background:#fff;
        box-shadow:0 1px 0 rgba(18,41,74,.06),0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .card-header { padding:18px 23px; background:#fff; border-bottom:1px solid var(--line); }
    .zap-ui .card-body { padding:23px; }
    .zap-ui .section-title {
        display:flex; align-items:center; gap:10px; margin:0;
        font:700 1.05rem 'Outfit',sans-serif; color:var(--navy);
    }
    .zap-ui .section-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue);
    }
    .zap-ui .detail-label { margin-bottom:5px; color:var(--muted); font-size:11px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
    .zap-ui .detail-value { color:var(--navy); font-size:14px; font-weight:700; overflow-wrap:anywhere; }
    .zap-ui .detail-item { min-height:65px; padding:4px 0 12px; border-bottom:1px solid rgba(141,178,218,.22); }
    .zap-ui .zap-code { display:inline-block; padding:5px 11px; border-radius:8px; background:var(--sky-lt); color:var(--royal); font-size:12px; font-weight:700; }
    .zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 13px; border-radius:999px; font-size:11.5px; font-weight:700; }
    .zap-ui .zap-badge::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .is-approved { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .is-draft { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .is-cancelled { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .amount-panel { padding:20px; border-radius:17px; background:var(--mist); border:1px solid var(--line); }
    .zap-ui .amount-row { display:flex; justify-content:space-between; gap:15px; padding:8px 0; color:var(--muted); font-size:13px; }
    .zap-ui .amount-row strong { color:var(--navy); }
    .zap-ui .amount-total { margin-top:8px; padding-top:15px; border-top:1px solid var(--line); }
    .zap-ui .amount-total strong { font:700 1.55rem 'Outfit',sans-serif; color:var(--navy); }
    .zap-ui .alert { border:0; border-radius:15px; }
    .zap-ui .action-note { color:var(--muted); font-size:12px; }
    @media(max-width:575px) { .zap-ui .zap-hero { padding:1.2rem; } .zap-ui .card-body { padding:18px; } }
</style>

<div class="container-fluid zap-ui">

    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-receipt"></i></div>
            <div>
                <p class="zap-crumb">Finance / Expenses / Details</p>
                <h3 class="zap-page-title">Expense Details</h3>
                <p class="zap-page-sub">
                    Record:
                    <strong>{{ $expense->expense_number }}</strong>
                </p>
            </div>
        </div>

        <a href="{{ route('expenses.index') }}" class="zap-btn is-ghost">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">

        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="section-title">
                        <span class="section-ico"><i class="fas fa-file-invoice"></i></span>
                        Expense Information
                    </h5>

                    @if($expense->status === 'approved')
                        <span class="zap-badge is-approved">Approved</span>
                    @elseif($expense->status === 'cancelled')
                        <span class="zap-badge is-cancelled">Cancelled</span>
                    @else
                        <span class="zap-badge is-draft">Draft</span>
                    @endif
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Expense Number</div>
                                <div class="detail-value"><span class="zap-code">{{ $expense->expense_number }}</span></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Expense Date</div>
                                <div class="detail-value">{{ $expense->expense_date?->format('d M Y') ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Expense Title</div>
                                <div class="detail-value">{{ $expense->expense_title }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Category</div>
                                <div class="detail-value">{{ $expense->category->category_name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Branch</div>
                                <div class="detail-value">{{ $expense->branch->branch_name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Payment Method</div>
                                <div class="detail-value">{{ strtoupper($expense->payment_method) }}</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Bank Account</div>
                                <div class="detail-value">
                                    {{ $expense->bankAccount ? $expense->bankAccount->account_name . ' - ' . $expense->bankAccount->bank_name : '—' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label">Reference Number</div>
                                <div class="detail-value">{{ $expense->reference_number ?: '—' }}</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="detail-item">
                                <div class="detail-label">Description</div>
                                <div class="detail-value" style="font-weight:500; white-space:pre-line;">
                                    {{ $expense->description ?: 'No description provided.' }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="section-title">
                        <span class="section-ico"><i class="fas fa-paperclip"></i></span>
                        Supporting Attachment
                    </h5>
                </div>
                <div class="card-body">
                    @if($expense->attachment)
                        <a href="{{ asset('storage/' . $expense->attachment) }}"
                           target="_blank" rel="noopener"
                           class="zap-btn is-ghost">
                            <i class="fas fa-file-arrow-down"></i> View / Download Attachment
                        </a>
                    @else
                        <span class="action-note">No attachment uploaded for this expense.</span>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="section-title">
                        <span class="section-ico"><i class="fas fa-user-check"></i></span>
                        Record Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="detail-label">Created By</div>
                            <div class="detail-value">{{ $expense->creator->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Created At</div>
                            <div class="detail-value">{{ $expense->created_at?->format('d M Y, h:i A') ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Approved By</div>
                            <div class="detail-value">{{ $expense->approver->name ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Approved At</div>
                            <div class="detail-value">{{ $expense->approved_at?->format('d M Y, h:i A') ?? '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="section-title">
                        <span class="section-ico"><i class="fas fa-calculator"></i></span>
                        Amount Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="amount-panel">
                        <div class="amount-row">
                            <span>Base Amount</span>
                            <strong>₹{{ number_format((float)$expense->amount, 2) }}</strong>
                        </div>
                        <div class="amount-row">
                            <span>Tax Amount</span>
                            <strong>₹{{ number_format((float)$expense->tax_amount, 2) }}</strong>
                        </div>
                        <div class="amount-row amount-total">
                            <span><strong>Total Expense</strong></span>
                            <strong>₹{{ number_format((float)$expense->total_amount, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="section-title">
                        <span class="section-ico"><i class="fas fa-sliders"></i></span>
                        Expense Actions
                    </h5>
                </div>
                <div class="card-body d-grid gap-2">

                    @if($expense->status === 'draft')

                        @can('EXPENSES_EDIT')
                            <a href="{{ route('expenses.edit', $expense) }}" class="zap-btn is-ghost">
                                <i class="fas fa-pen"></i> Edit Expense
                            </a>
                        @endcan

                        @can('EXPENSES_APPROVE')
                            <form action="{{ route('expenses.approve', $expense) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to approve this expense?');">
                                @csrf
                                <button type="submit" class="zap-btn is-success w-100">
                                    <i class="fas fa-check"></i> Approve Expense
                                </button>
                            </form>
                        @endcan

                        @can('EXPENSES_DELETE')
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST"
                                  onsubmit="return confirm('Delete this draft expense permanently from the active register?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="zap-btn is-danger w-100">
                                    <i class="fas fa-trash"></i> Delete Draft
                                </button>
                            </form>
                        @endcan

                    @elseif($expense->status === 'approved')

                        @can('EXPENSES_APPROVE')
                            <form action="{{ route('expenses.cancel', $expense) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to cancel this approved expense?');">
                                @csrf
                                <button type="submit" class="zap-btn is-danger w-100">
                                    <i class="fas fa-ban"></i> Cancel Expense
                                </button>
                            </form>
                        @endcan

                    @else
                        <p class="action-note mb-0">
                            This expense is cancelled. No further actions are available.
                        </p>
                    @endif

                    <a href="{{ route('expenses.index') }}" class="zap-btn is-ghost">
                        <i class="fas fa-list"></i> Expense Register
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
