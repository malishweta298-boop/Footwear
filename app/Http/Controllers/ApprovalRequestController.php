<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use Illuminate\Http\Request;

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

        $approvalRequest->update([
            'status' => $status,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
            'review_remarks' => request('review_remarks'),
        ]);

        return back()->with('success', 'Request ' . $status . ' successfully.');
    }
}
