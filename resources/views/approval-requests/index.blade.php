
@extends('layouts.admin')

@section('title', 'Approval Requests')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.approval-page {
    --navy: #17375C;
    --blue: #2865A5;
    --blue-light: #EAF3FC;
    --blue-border: #D7E6F5;
    --text: #304761;
    --muted: #71849A;
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
}

.approval-header {
    background: linear-gradient(120deg, #FFFFFF, #EAF3FC);
    border: 1px solid var(--blue-border);
    border-radius: 18px;
    padding: 24px 28px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.approval-header-icon {
    width: 54px;
    height: 54px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    background: var(--blue);
    color: white;
    font-size: 23px;
}

.approval-header h3 {
    margin: 0;
    color: var(--navy);
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    font-size: 25px;
}

.approval-header p {
    margin: 5px 0 0;
    color: var(--muted);
    font-size: 13px;
}

.approval-card {
    background: white;
    border: 1px solid var(--blue-border);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 22px rgba(23,55,92,.06);
}

.approval-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid var(--blue-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.approval-card-title {
    margin: 0;
    color: var(--navy);
    font-family: 'Outfit', sans-serif;
    font-size: 18px;
    font-weight: 700;
}

.approval-count {
    background: var(--blue-light);
    color: var(--blue);
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.approval-search {
    border: 1px solid var(--blue-border);
    background: #F8FBFF;
    border-radius: 9px;
    padding: 9px 13px;
    width: 230px;
    outline: none;
}

.approval-search:focus {
    border-color: var(--blue);
}

.approval-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}

.approval-table thead th {
    background: #F1F6FC;
    color: #637A94;
    padding: 15px 16px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    border-bottom: 1px solid var(--blue-border);
}

.approval-table tbody td {
    padding: 16px;
    font-size: 13px;
    color: var(--text);
    border-bottom: 1px solid #EDF2F8;
    vertical-align: middle;
}

.approval-table tbody tr:hover {
    background: #F8FBFF;
}

.request-id {
    background: var(--blue-light);
    color: var(--blue);
    padding: 5px 10px;
    border-radius: 7px;
    font-weight: 700;
}

.request-main {
    display: block;
    color: var(--navy);
    font-weight: 700;
}

.request-sub {
    display: block;
    color: var(--muted);
    font-size: 12px;
    margin-top: 4px;
}

.request-amount {
    display: block;
    color: var(--navy);
    font-weight: 700;
    margin-top: 5px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.status-pending {
    color: #946313;
    background: #FFF4D9;
}

.status-approved {
    color: #218052;
    background: #E4F5EC;
}

.status-rejected {
    color: #B74747;
    background: #FCEAEA;
}

.status-neutral {
    color: #60758C;
    background: #EDF2F7;
}

.approval-actions {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}

.approval-actions form {
    margin: 0;
}

.approval-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 13px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    white-space: nowrap;
}

.approval-btn:hover {
    transform: translateY(-1px);
}

.btn-approve {
    background: #2865A5;
    color: white;
}

.btn-approve:hover {
    background: #173F70;
    color: white;
}

.btn-reject {
    background: #FCEAEA;
    color: #B74747;
}

.btn-reject:hover {
    background: #B74747;
    color: white;
}

.approval-alert {
    padding: 13px 16px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-weight: 600;
    font-size: 13px;
}

.approval-success {
    background: #E4F5EC;
    color: #218052;
}

.approval-error {
    background: #FCEAEA;
    color: #B74747;
}

.approval-empty {
    padding: 45px 15px !important;
    text-align: center;
    color: var(--muted) !important;
}

.approval-pagination {
    padding: 15px 20px;
    background: #F8FBFF;
    border-top: 1px solid var(--blue-border);
}

.approval-pagination .pagination {
    margin: 0;
}

@media(max-width: 767px) {
    .approval-header {
        padding: 18px;
    }

    .approval-header h3 {
        font-size: 21px;
    }

    .approval-search {
        width: 100%;
    }
}
</style>

<div class="container-fluid approval-page">

    {{-- HEADER --}}
    <div class="approval-header">
        <div class="approval-header-icon">
            <i class="fas fa-clipboard-check"></i>
        </div>

        <div>
            <h3>Approval Requests</h3>
            <p>Review pending requests and manage approval decisions.</p>
        </div>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="approval-alert approval-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="approval-alert approval-error">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="approval-alert approval-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- APPROVAL REQUESTS TABLE --}}
    <div class="approval-card">

        <div class="approval-card-header">
            <h5 class="approval-card-title">
                <i class="fas fa-list-check mr-2" style="color:#2865A5;"></i>
                All Requests
            </h5>

            <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
                <input type="search"
                       id="approvalSearch"
                       class="approval-search"
                       placeholder="Search requests...">

                <span class="approval-count">
                    {{ $requests->total() }} Requests
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="approval-table" id="approvalTable">

                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Module / Action</th>
                        <th>Request Details</th>
                        <th>Requested By</th>
                        <th>Branch</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Reviewed By</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($requests as $item)

                    @php
                        $requestData = $item->request_data ?? [];
                        $isExpense = $item->module_name === 'Expenses';
                    @endphp

                    <tr data-search="{{ mb_strtolower(
                        $item->id . ' ' .
                        $item->module_name . ' ' .
                        $item->action_name . ' ' .
                        $item->reason . ' ' .
                        ($item->requester->name ?? '') . ' ' .
                        ($item->branch->branch_name ?? '') . ' ' .
                        $item->status
                    ) }}">

                        <td>
                            <span class="request-id">
                                #{{ $item->id }}
                            </span>
                        </td>

                        <td>
                            <span class="request-main">
                                {{ $item->module_name }}
                            </span>
                            <span class="request-sub">
                                {{ $item->action_name }}
                            </span>
                        </td>

                        <td>
                            @if($isExpense)

                                <span class="request-main">
                                    {{ $requestData['expense_number'] ?? 'Expense Request' }}
                                </span>

                                @if(isset($requestData['total_amount']))
                                    <span class="request-amount">
                                        ₹{{ number_format((float)$requestData['total_amount'], 2) }}
                                    </span>
                                @endif

                            @endif

                            <span class="request-sub">
                                {{ $item->reason }}
                            </span>
                        </td>

                        <td>
                            <span class="request-main">
                                {{ $item->requester->name ?? 'N/A' }}
                            </span>
                        </td>

                        <td>
                            {{ $item->branch->branch_name ?? 'N/A' }}
                        </td>

                        <td style="white-space:nowrap;">
                            {{ $item->created_at->format('d-m-Y') }}
                            <span class="request-sub">
                                {{ $item->created_at->format('h:i A') }}
                            </span>
                        </td>

                        <td>
                            @if($item->status === 'pending')
                                <span class="status-badge status-pending">
                                    Pending
                                </span>
                            @elseif($item->status === 'approved')
                                <span class="status-badge status-approved">
                                    Approved
                                </span>
                            @else
                                <span class="status-badge status-rejected">
                                    Rejected
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $item->reviewer->name ?? '—' }}
                        </td>

                        <td>
                            @if($item->status === 'pending')

                                @if($item->requested_by != auth()->id())

                                    <div class="approval-actions">

                                        <form method="POST"
                                              action="{{ route('approval-requests.approve', $item->id) }}"
                                              onsubmit="return confirm('Are you sure you want to approve this request?');">
                                            @csrf

                                            <button type="submit" class="approval-btn btn-approve">
                                                <i class="fas fa-check"></i>
                                                Approve
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('approval-requests.reject', $item->id) }}"
                                              onsubmit="return confirm('Are you sure you want to reject this request?');">
                                            @csrf

                                            <button type="submit" class="approval-btn btn-reject">
                                                <i class="fas fa-times"></i>
                                                Reject
                                            </button>
                                        </form>

                                    </div>

                                @else

                                    <span class="status-badge status-neutral">
                                        Your Request
                                    </span>

                                @endif

                            @else

                                <span class="request-sub">
                                    {{ $item->reviewed_at?->format('d-m-Y h:i A') ?? 'Completed' }}
                                </span>

                                @if($item->review_remarks)
                                    <span class="request-sub">
                                        {{ $item->review_remarks }}
                                    </span>
                                @endif

                            @endif
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="approval-empty">
                            <i class="fas fa-inbox fa-2x mb-3"></i>
                            <div>No approval requests available.</div>
                        </td>
                    </tr>

                @endforelse

                <tr id="approvalNoMatch" style="display:none;">
                    <td colspan="9" class="approval-empty">
                        No matching requests found.
                    </td>
                </tr>

                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="approval-pagination">
                {{ $requests->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('approvalSearch');
    const rows = document.querySelectorAll(
        '#approvalTable tbody tr[data-search]'
    );
    const noMatch = document.getElementById('approvalNoMatch');

    if (!search) return;

    search.addEventListener('input', function () {

        const keyword = this.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {

            const matches = row.dataset.search.includes(keyword);

            row.style.display = matches ? '' : 'none';

            if (matches) visibleCount++;
        });

        if (noMatch) {
            noMatch.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';
        }
    });

});
</script>

@endsection
