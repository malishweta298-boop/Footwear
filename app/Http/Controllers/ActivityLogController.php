<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Branch;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer'],
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $branchesQuery = Branch::query()
            ->where('company_id', $user->company_id)
            ->where('is_active', true)
            ->orderBy('branch_name');

        if ($user->branch_id) {
            $branchesQuery->where('id', $user->branch_id);
        }

        $branches = $branchesQuery->get([
            'id',
            'branch_name',
            'branch_code',
        ]);

        $logsQuery = ActivityLog::query()
            ->with([
                'user:id,name',
                'branch:id,branch_name',
            ])
            ->where('company_id', $user->company_id);

        // Branch users can only see their own branch activities.
        if ($user->branch_id) {
            $logsQuery->where('branch_id', $user->branch_id);
        } elseif (!empty($validated['branch_id'])) {
            $logsQuery->where('branch_id', $validated['branch_id']);
        }

        if (!empty($validated['user_id'])) {
            $logsQuery->where('user_id', $validated['user_id']);
        }

        if (!empty($validated['module'])) {
            $logsQuery->where('module', $validated['module']);
        }

        if (!empty($validated['action'])) {
            $logsQuery->where('action', $validated['action']);
        }

        if (!empty($validated['from_date'])) {
            $logsQuery->whereDate('created_at', '>=', $validated['from_date']);
        }

        if (!empty($validated['to_date'])) {
            $logsQuery->whereDate('created_at', '<=', $validated['to_date']);
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $logsQuery->where(function ($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $logsQuery
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $modules = ActivityLog::query()
            ->where('company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $actions = ActivityLog::query()
            ->where('company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('activity-logs.index', compact(
            'logs',
            'branches',
            'modules',
            'actions',
            'validated'
        ));
    }
}
