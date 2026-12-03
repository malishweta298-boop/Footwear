<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BranchReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $branches = DB::table('branches')
            ->where('branches.company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branches.id', $user->branch_id);
            })
            ->orderBy('branches.branch_name')
            ->get();

        if (
            $user->branch_id &&
            isset($validated['branch_id']) &&
            (int) $validated['branch_id'] !== (int) $user->branch_id
        ) {
            abort(403, 'You are not allowed to view another branch report.');
        }

        $selectedBranchId = $validated['branch_id'] ?? null;

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403
            );
        }

        $fromDate = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $validated['to_date'] ?? now()->toDateString();

        // Base sales query
        $salesQuery = DB::table('sales')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            });

        // Sales summary
        $salesSummary = (clone $salesQuery)
            ->selectRaw('
                COUNT(*) as sales_count,
                COALESCE(SUM(sales.grand_total), 0) as total_sales,
                COALESCE(SUM(sales.paid_amount), 0) as collected_amount,
                COALESCE(SUM(sales.balance_amount), 0) as outstanding_amount
            ')
            ->first();

        // Base expenses query
        $expenseQuery = DB::table('expenses')
            ->where('expenses.company_id', $user->company_id)
            ->whereNull('expenses.deleted_at')
            ->whereBetween('expenses.expense_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('expenses.branch_id', $selectedBranchId);
            });

        // Expense summary
        $expenseSummary = (clone $expenseQuery)
            ->selectRaw("
                COUNT(*) as expense_count,
                COALESCE(SUM(expenses.total_amount), 0) as total_expenses,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'approved'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as approved_expenses,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'draft'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as draft_expenses,
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'cancelled'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as cancelled_expenses
            ")
            ->first();

        // Branch-wise sales
        $branchSales = (clone $salesQuery)
            ->join('branches', 'branches.id', '=', 'sales.branch_id')
            ->select('branches.id', 'branches.branch_name')
            ->selectRaw('
                COUNT(sales.id) as sales_count,
                COALESCE(SUM(sales.grand_total), 0) as total_sales
            ')
            ->groupBy('branches.id', 'branches.branch_name')
            ->get()
            ->keyBy('id');

        // Branch-wise expenses
        $branchExpenses = (clone $expenseQuery)
            ->join('branches', 'branches.id', '=', 'expenses.branch_id')
            ->select('branches.id', 'branches.branch_name')
            ->selectRaw("
                COALESCE(SUM(
                    CASE WHEN expenses.status = 'approved'
                    THEN expenses.total_amount ELSE 0 END
                ), 0) as approved_expenses,
                COUNT(expenses.id) as expense_count
            ")
            ->groupBy('branches.id', 'branches.branch_name')
            ->get()
            ->keyBy('id');

        // Combine branch-wise results
        $branchSummary = $branches->map(function ($branch) use ($branchSales, $branchExpenses) {
            $sales = $branchSales->get($branch->id);
            $expenses = $branchExpenses->get($branch->id);

            $totalSales = $sales->total_sales ?? 0;
            $approvedExpenses = $expenses->approved_expenses ?? 0;

            return (object) [
                'id' => $branch->id,
                'branch_name' => $branch->branch_name,
                'sales_count' => $sales->sales_count ?? 0,
                'total_sales' => $totalSales,
                'approved_expenses' => $approvedExpenses,
                'expense_count' => $expenses->expense_count ?? 0,
                'operating_balance' => $totalSales - $approvedExpenses,
            ];
        });

        // Monthly sales
        $monthlySales = (clone $salesQuery)
            ->selectRaw("
                DATE_FORMAT(sales.sale_date, '%Y-%m') as report_month,
                COALESCE(SUM(sales.grand_total), 0) as total
            ")
            ->groupBy('report_month')
            ->orderBy('report_month')
            ->get()
            ->keyBy('report_month');

        // Monthly approved expenses
        $monthlyExpenses = (clone $expenseQuery)
            ->where('expenses.status', 'approved')
            ->selectRaw("
                DATE_FORMAT(expenses.expense_date, '%Y-%m') as report_month,
                COALESCE(SUM(expenses.total_amount), 0) as total
            ")
            ->groupBy('report_month')
            ->orderBy('report_month')
            ->get()
            ->keyBy('report_month');

        // Combine monthly data
        $monthlyLabels = collect(
            $monthlySales->keys()
        )->merge(
            $monthlyExpenses->keys()
        )->unique()->sort()->values();

        $monthlySummary = $monthlyLabels->map(function ($month) use ($monthlySales, $monthlyExpenses) {
            return (object) [
                'month' => $month,
                'sales' => $monthlySales->get($month)->total ?? 0,
                'expenses' => $monthlyExpenses->get($month)->total ?? 0,
            ];
        });

        $operatingBalance = (float) ($salesSummary->total_sales ?? 0)
            - (float) ($expenseSummary->approved_expenses ?? 0);

        return view('reports.branch-overview', compact(
            'branches',
            'selectedBranchId',
            'fromDate',
            'toDate',
            'salesSummary',
            'expenseSummary',
            'branchSummary',
            'monthlySummary',
            'operatingBalance'
        ));
    }
}
