<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Expense;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $requests = ApprovalRequest::with(['requester', 'reviewer', 'branch'])
            ->where('company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->latest()
            ->paginate(15);

        return view('approval-requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_name' => 'required|string|max:100',
            'action_name' => 'required|string|max:150',
            'reason' => 'required|string|max:2000',
            'request_data' => 'nullable|array',
        ]);

        $user = auth()->user();

        ApprovalRequest::create([
            'company_id' => $user->company_id,
            'branch_id' => $user->branch_id,
            'requested_by' => $user->id,
            'module_name' => $validated['module_name'],
            'action_name' => $validated['action_name'],
            'reason' => $validated['reason'],
            'request_data' => $validated['request_data'] ?? null,
        ]);

        return back()->with('success', 'Approval request submitted successfully.');
    }

    public function approve(ApprovalRequest $approvalRequest)
    {
        return $this->review($approvalRequest, 'approved');
    }

    public function reject(ApprovalRequest $approvalRequest)
    {
        return $this->review($approvalRequest, 'rejected');
    }

    private function review(ApprovalRequest $approvalRequest, string $status)
    {
        $user = auth()->user();

        abort_unless(
            $approvalRequest->company_id == $user->company_id &&
            (!$user->branch_id || $approvalRequest->branch_id == $user->branch_id),
            404
        );

        if ($approvalRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been reviewed.');
        }

        if ($approvalRequest->requested_by == $user->id) {
            return back()->with('error', 'You cannot review your own request.');
        }

        $result = DB::transaction(function () use ($approvalRequest, $status, $user) {

            $approvalRequest = ApprovalRequest::whereKey($approvalRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($approvalRequest->status !== 'pending') {
                return 'already_reviewed';
            }

            if ($approvalRequest->module_name === 'Expenses') {

                $expenseId = $approvalRequest->request_data['expense_id'] ?? null;

                if (!$expenseId) {
                    return 'expense_missing';
                }

                $expense = Expense::where('company_id', $user->company_id)
                    ->where('branch_id', $approvalRequest->branch_id)
                    ->whereKey($expenseId)
                    ->lockForUpdate()
                    ->first();

                if (!$expense || $expense->status !== 'draft') {
                    return 'expense_unavailable';
                }

                if ($status === 'approved') {

                    // Deduct only expenses paid through a bank account.
                    if ($expense->payment_method === 'bank') {

                        $bankAccount = BankAccount::where('company_id', $user->company_id)
                            ->whereKey($expense->bank_account_id)
                            ->lockForUpdate()
                            ->first();

                        if (!$bankAccount) {
                            return 'bank_account_missing';
                        }

                        $balanceInPaise = (int) round(
                            (float) $bankAccount->current_balance * 100
                        );

                        $expenseInPaise = (int) round(
                            (float) $expense->total_amount * 100
                        );

                        if ($balanceInPaise < $expenseInPaise) {
                            return 'insufficient_balance';
                        }

                        $bankAccount->decrement(
                            'current_balance',
                            $expense->total_amount
                        );
                    }

                    $expense->update([
                        'status' => 'approved',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                    ]);
                }
            }

            $approvalRequest->update([
                'status' => $status,
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_remarks' => request('review_remarks'),
            ]);

            return 'success';
        });

        if ($result === 'already_reviewed') {
            return back()->with('error', 'This request has already been reviewed.');
        }

        if ($result === 'expense_missing') {
            return back()->with('error', 'The expense linked to this request could not be found.');
        }

        if ($result === 'expense_unavailable') {
            return back()->with('error', 'The linked expense is unavailable or is no longer a draft.');
        }

        if ($result === 'bank_account_missing') {
            return back()->with('error', 'The selected bank account could not be found.');
        }

        if ($result === 'insufficient_balance') {
            return back()->with('error', 'Insufficient bank balance. Expense was not approved.');
        }

        return back()->with(
            'success',
            $status === 'approved'
                ? 'Request approved successfully.'
                : 'Request rejected successfully.'
        );
    }
}
