<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProfitLossReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $companyId = $user->company_id;

        $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'branch_id' => ['nullable', 'integer'],
        ]);

        $fromDate = $request->input(
            'from_date',
            Carbon::now()->startOfMonth()->toDateString()
        );

        $toDate = $request->input(
            'to_date',
            Carbon::now()->toDateString()
        );

        $branchId = $user->branch_id ?: $request->input('branch_id');

        if ($branchId) {
            $validBranch = DB::table('branches')
                ->where('id', $branchId)
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->exists();

            abort_unless($validBranch, 403);
        }

        /*
        |--------------------------------------------------------------------------
        | SALES REVENUE
        |--------------------------------------------------------------------------
        */

        $salesQuery = DB::table('sales')
            ->where('company_id', $companyId)
            ->whereBetween('sale_date', [$fromDate, $toDate])
            ->whereNotIn('status', ['draft', 'cancelled'])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            });

        $totalSales = (float) (clone $salesQuery)
            ->sum('taxable_amount');

        $totalDiscount = (float) (clone $salesQuery)
            ->sum('discount_amount');

        /*
        |--------------------------------------------------------------------------
        | COST OF GOODS SOLD
        |--------------------------------------------------------------------------
        */

        $costQuery = DB::table('sale_items as si')
            ->join('sales as s', 's.id', '=', 'si.sale_id')
            ->where('s.company_id', $companyId)
            ->whereBetween('s.sale_date', [$fromDate, $toDate])
            ->whereNotIn('s.status', ['draft', 'cancelled'])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('s.branch_id', $branchId);
            });

        $costOfGoodsSold = (float) $costQuery
            ->selectRaw('COALESCE(SUM(si.quantity * si.unit_cost), 0) as total')
            ->value('total');

        $grossProfit = $totalSales - $costOfGoodsSold;

        /*
        |--------------------------------------------------------------------------
        | APPROVED OPERATING EXPENSES
        |--------------------------------------------------------------------------
        */

        $expenseQuery = DB::table('expenses')
            ->where('company_id', $companyId)
            ->where('status', 'approved')
            ->whereNull('deleted_at')
            ->whereBetween('expense_date', [$fromDate, $toDate])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            });

        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');

        $expenseDetails = (clone $expenseQuery)
            ->selectRaw('expense_title, SUM(amount) as total_amount')
            ->groupBy('expense_title')
            ->orderBy('expense_title')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NET PROFIT
        |--------------------------------------------------------------------------
        */

        $netProfit = $grossProfit - $totalExpenses;

        $profitMargin = $totalSales > 0
            ? ($netProfit / $totalSales) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | BRANCHES
        |--------------------------------------------------------------------------
        */

        $branches = DB::table('branches')
            ->where('company_id', $companyId)
            ->whereNull('deleted_at')
            ->orderBy('branch_name')
            ->get()
            ->map(function ($branch) {
                $branch->name = $branch->branch_name;
                return $branch;
            });

        $selectedBranch = $branches->first(function ($branch) use ($branchId) {
            return $branchId && $branch->id == $branchId;
        });

        $company = \App\Models\Company::find($companyId);
        $companyName = $company->name ?? 'Company';
        $companyLogo = $company->logo ?? null;

        return view('reports.financial.profit-loss', compact(
            'fromDate',
            'toDate',
            'branchId',
            'branches',
            'selectedBranch',
            'companyName',
            'companyLogo',
            'totalSales',
            'totalDiscount',
            'costOfGoodsSold',
            'grossProfit',
            'totalExpenses',
            'expenseDetails',
            'netProfit',
            'profitMargin'
        ));
    }
}
