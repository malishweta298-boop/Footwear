<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'status' => ['nullable', 'in:draft,approved,cancelled'],
            'category_id' => ['nullable', 'integer'],
            'payment_method' => ['nullable', 'in:cash,bank,upi,cheque,other'],
        ]);

        $branches = DB::table('branches')
            ->where('company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        if (
            $user->branch_id &&
            isset($validated['branch_id']) &&
            (int) $validated['branch_id'] !== (int) $user->branch_id
        ) {
            abort(403);
        }

        $selectedBranchId = $user->branch_id
            ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403
            );
        }

        $fromDate = $validated['from_date']
            ?? now()->startOfMonth()->toDateString();

        $toDate = $validated['to_date']
            ?? now()->toDateString();

        $categories = DB::table('expense_categories')
            ->where('company_id', $user->company_id)
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->orderBy('category_name')
            ->get();

        if (isset($validated['category_id'])) {
            abort_unless(
                $categories->contains('id', (int) $validated['category_id']),
                403
            );
        }

        $expenseQuery = DB::table('expenses')
            ->join(
                'branches',
                'branches.id',
                '=',
                'expenses.branch_id'
            )
            ->join(
                'expense_categories',
                'expense_categories.id',
                '=',
                'expenses.expense_category_id'
            )
            ->where('expenses.company_id', $user->company_id)
            ->whereNull('expenses.deleted_at')
            ->whereBetween('expenses.expense_date', [
                $fromDate,
                $toDate
            ])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('expenses.branch_id', $selectedBranchId);
            })
            ->when($validated['status'] ?? null, function ($query, $status) {
                $query->where('expenses.status', $status);
            })
            ->when($validated['category_id'] ?? null, function ($query, $categoryId) {
                $query->where('expenses.expense_category_id', $categoryId);
            })
            ->when($validated['payment_method'] ?? null, function ($query, $method) {
                $query->where('expenses.payment_method', $method);
            });

        $summary = (clone $expenseQuery)
            ->selectRaw("
                COUNT(*) as expense_count,
                COALESCE(SUM(expenses.total_amount), 0) as total_expenses,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'approved'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as approved_amount,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'draft'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as draft_amount,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'cancelled'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as cancelled_amount
            ")
            ->first();

        $isPrint = $request->boolean('print');

$expensesQuery = (clone $expenseQuery)
    ->select(
        'expenses.*',
        'branches.branch_name',
        'expense_categories.category_name'
    )
    ->orderByDesc('expenses.expense_date')
    ->orderByDesc('expenses.id');

$expenses = $isPrint
    ? $expensesQuery->get()
    : $expensesQuery->paginate(15)->withQueryString();

        $categorySummary = (clone $expenseQuery)
            ->select('expense_categories.category_name')
            ->selectRaw('
                COUNT(*) as expense_count,
                COALESCE(SUM(expenses.total_amount), 0) as total
            ')
            ->groupBy('expense_categories.id', 'expense_categories.category_name')
            ->orderByDesc('total')
            ->get();

        $paymentSummary = (clone $expenseQuery)
            ->select('expenses.payment_method')
            ->selectRaw('
                COUNT(*) as expense_count,
                COALESCE(SUM(expenses.total_amount), 0) as total
            ')
            ->groupBy('expenses.payment_method')
            ->orderByDesc('total')
            ->get();

        $branchSummary = (clone $expenseQuery)
            ->select('branches.branch_name')
            ->selectRaw('
                COUNT(*) as expense_count,
                COALESCE(SUM(expenses.total_amount), 0) as total
            ')
            ->groupBy('branches.id', 'branches.branch_name')
            ->orderByDesc('total')
            ->get();

        return view('reports.expenses', compact(
            'branches',
            'categories',
            'selectedBranchId',
            'fromDate',
            'toDate',
            'expenses',
            'summary',
            'categorySummary',
            'paymentSummary',
            'branchSummary',
            'validated',
'isPrint'
        ));
    }
}
