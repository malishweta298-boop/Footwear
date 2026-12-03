<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashFlowReportController extends Controller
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

        // Branch-assigned users can only view their own branch.
        $branchId = $user->branch_id ?: $request->input('branch_id');

        if ($branchId) {
            $validBranch = DB::table('branches')
                ->where('id', $branchId)
                ->where('company_id', $companyId)
                ->exists();

            abort_unless($validBranch, 403);
        }

        /*
        |--------------------------------------------------------------------------
        | CASH RECEIVED: SALE PAYMENTS
        |--------------------------------------------------------------------------
        */
        $salePayments = DB::table('sale_payments as sp')
            ->join('sales as s', 's.id', '=', 'sp.sale_id')
            ->where('s.company_id', $companyId)
            ->whereBetween('sp.payment_date', [$fromDate, $toDate])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('s.branch_id', $branchId);
            })
            ->select([
                'sp.payment_date as transaction_date',
                'sp.payment_number as reference',
                'sp.payment_method',
                'sp.amount',
                's.invoice_number',
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'date' => $row->transaction_date,
                    'reference' => $row->reference,
                    'description' => 'Sale receipt - ' . ($row->invoice_number ?? 'Sale'),
                    'payment_method' => $row->payment_method,
                    'cash_in' => (float) $row->amount,
                    'cash_out' => 0,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | CASH RECEIVED: CUSTOMER ACCOUNT PAYMENTS
        |--------------------------------------------------------------------------
        */
        $customerPayments = DB::table('customer_payments')
            ->where('company_id', $companyId)
            ->where('status', 'completed')
            ->whereBetween('payment_date', [$fromDate, $toDate])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->select([
                'payment_date as transaction_date',
                'payment_number as reference',
                'payment_method',
                'amount',
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'date' => $row->transaction_date,
                    'reference' => $row->reference,
                    'description' => 'Customer account receipt',
                    'payment_method' => $row->payment_method,
                    'cash_in' => (float) $row->amount,
                    'cash_out' => 0,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | CASH PAID: SUPPLIER PAYMENTS
        |--------------------------------------------------------------------------
        */
        $supplierPayments = DB::table('supplier_payments as sp')
            ->join('branches as b', 'b.id', '=', 'sp.branch_id')
            ->where('b.company_id', $companyId)
            ->whereBetween('sp.payment_date', [$fromDate, $toDate])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('sp.branch_id', $branchId);
            })
            ->select([
                'sp.payment_date as transaction_date',
                'sp.payment_number as reference',
                'sp.payment_method',
                'sp.amount',
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'date' => $row->transaction_date,
                    'reference' => $row->reference,
                    'description' => 'Supplier payment',
                    'payment_method' => $row->payment_method,
                    'cash_in' => 0,
                    'cash_out' => (float) $row->amount,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | CASH PAID: APPROVED EXPENSES
        |--------------------------------------------------------------------------
        */
        $expenses = DB::table('expenses')
            ->where('company_id', $companyId)
            ->where('status', 'approved')
            ->whereNull('deleted_at')
            ->whereBetween('expense_date', [$fromDate, $toDate])
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->select([
                'expense_date as transaction_date',
                'expense_number as reference',
                'expense_title',
                'payment_method',
                'total_amount',
            ])
            ->get()
            ->map(function ($row) {
                return [
                    'date' => $row->transaction_date,
                    'reference' => $row->reference,
                    'description' => $row->expense_title,
                    'payment_method' => $row->payment_method,
                    'cash_in' => 0,
                    'cash_out' => (float) $row->total_amount,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | COMBINE TRANSACTIONS
        |--------------------------------------------------------------------------
        */
        $transactions = $salePayments
            ->concat($customerPayments)
            ->concat($supplierPayments)
            ->concat($expenses)
            ->sortByDesc('date')
            ->values();

        $totalCashIn = $transactions->sum('cash_in');
        $totalCashOut = $transactions->sum('cash_out');
        $netCashFlow = $totalCashIn - $totalCashOut;

        /*
        |--------------------------------------------------------------------------
        | BRANCH DROPDOWN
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

        return view('reports.financial.cash-flow', compact(
            'fromDate',
            'toDate',
            'branchId',
            'branches',
            'transactions',
            'totalCashIn',
            'totalCashOut',
            'netCashFlow'
        ));
    }
}
