<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerOutstandingReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->company_id,
            403,
            'Company access required.'
        );

        $filters = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'branch_id' => ['nullable', 'integer'],
            'customer_id' => ['nullable', 'integer'],
            'customer_type' => ['nullable', 'string', 'max:50'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $companyId = (int) $user->company_id;

        /*
        |--------------------------------------------------------------------------
        | Branch filters
        |--------------------------------------------------------------------------
        */

        $branches = Branch::where('company_id', $companyId)
            ->where('is_active', true)
            ->when(
                $user->branch_id,
                fn ($query) => $query->where('id', $user->branch_id)
            )
            ->orderBy('branch_name')
            ->get();

        $selectedBranchId = $user->branch_id
            ?: ($filters['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403,
                'Invalid branch selection.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Customer filters
        |--------------------------------------------------------------------------
        */

        $customersList = Customer::where('company_id', $companyId)
            ->orderBy('customer_name')
            ->get([
                'id',
                'customer_name',
                'customer_code',
            ]);

        $selectedCustomerId = $filters['customer_id'] ?? null;

        if ($selectedCustomerId) {
            abort_unless(
                $customersList->contains('id', (int) $selectedCustomerId),
                403,
                'Invalid customer selection.'
            );
        }

        $fromDate = $filters['from_date'] ?? null;
        $toDate = $filters['to_date'] ?? null;
        $customerType = $filters['customer_type'] ?? null;
        $search = trim($filters['search'] ?? '');

        /*
        |--------------------------------------------------------------------------
        | Customer-wise completed sales summary
        |--------------------------------------------------------------------------
        */

        $salesSummaryQuery = DB::table('sales')
            ->selectRaw('
                customer_id,
                COUNT(*) as invoice_count,
                COALESCE(SUM(grand_total), 0) as total_sales,
                COALESCE(SUM(paid_amount), 0) as total_received,
                COALESCE(SUM(balance_amount), 0) as sales_outstanding
            ')
            ->where('company_id', $companyId)
            ->where('status', 'completed')
            ->whereNotNull('customer_id')
            ->when(
                $fromDate,
                fn ($query) => $query->whereDate('sale_date', '>=', $fromDate)
            )
            ->when(
                $toDate,
                fn ($query) => $query->whereDate('sale_date', '<=', $toDate)
            )
            ->when(
                $selectedBranchId,
                fn ($query) => $query->where('branch_id', $selectedBranchId)
            )
            ->groupBy('customer_id');

        /*
        |--------------------------------------------------------------------------
        | Main customer query
        |--------------------------------------------------------------------------
        */

        $customerQuery = Customer::query()
            ->where('customers.company_id', $companyId)
            ->leftJoinSub(
                $salesSummaryQuery,
                'sales_summary',
                function ($join) {
                    $join->on(
                        'customers.id',
                        '=',
                        'sales_summary.customer_id'
                    );
                }
            )
            ->select(
                'customers.*',
                DB::raw('COALESCE(sales_summary.invoice_count, 0) as invoice_count'),
                DB::raw('COALESCE(sales_summary.total_sales, 0) as total_sales'),
                DB::raw('COALESCE(sales_summary.total_received, 0) as total_received'),
                DB::raw('COALESCE(sales_summary.sales_outstanding, 0) as sales_outstanding')
            )
            ->when(
                $selectedCustomerId,
                fn ($query) => $query->where(
                    'customers.id',
                    $selectedCustomerId
                )
            )
            ->when(
                $customerType,
                fn ($query) => $query->where(
                    'customers.customer_type',
                    $customerType
                )
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('customers.customer_name', 'like', "%{$search}%")
                        ->orWhere('customers.customer_code', 'like', "%{$search}%")
                        ->orWhere('customers.phone', 'like', "%{$search}%");
                });
            });

        /*
        |--------------------------------------------------------------------------
        | Customer report totals
        |--------------------------------------------------------------------------
        | Get all matching customer rows first. This avoids MySQL error 1140,
        | which occurs when customers.* is selected with aggregate functions
        | without a GROUP BY clause.
        */

        $allCustomerRows = (clone $customerQuery)->get();

        $summary = (object) [
            'customer_count' => $allCustomerRows->count(),
            'opening_balance' => $allCustomerRows->sum('opening_balance'),
            'invoice_count' => $allCustomerRows->sum('invoice_count'),
            'total_sales' => $allCustomerRows->sum('total_sales'),
            'total_received' => $allCustomerRows->sum('total_received'),
            'sales_outstanding' => $allCustomerRows->sum('sales_outstanding'),
        ];

        $summary->total_outstanding =
            (float) $summary->opening_balance +
            (float) $summary->sales_outstanding;

        /*
        |--------------------------------------------------------------------------
        | Customer-wise pagination
        |--------------------------------------------------------------------------
        */

        $customers = (clone $customerQuery)
            ->orderBy('customers.customer_name')
            ->paginate(15, ['*'], 'customer_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Invoice-wise pending balances
        |--------------------------------------------------------------------------
        */

        $invoiceQuery = DB::table('sales')
            ->join(
                'customers',
                'customers.id',
                '=',
                'sales.customer_id'
            )
            ->leftJoin(
                'branches',
                'branches.id',
                '=',
                'sales.branch_id'
            )
            ->where('sales.company_id', $companyId)
            ->where('sales.status', 'completed')
            ->where('sales.balance_amount', '>', 0)
            ->when(
                $fromDate,
                fn ($query) => $query->whereDate(
                    'sales.sale_date',
                    '>=',
                    $fromDate
                )
            )
            ->when(
                $toDate,
                fn ($query) => $query->whereDate(
                    'sales.sale_date',
                    '<=',
                    $toDate
                )
            )
            ->when(
                $selectedBranchId,
                fn ($query) => $query->where(
                    'sales.branch_id',
                    $selectedBranchId
                )
            )
            ->when(
                $selectedCustomerId,
                fn ($query) => $query->where(
                    'sales.customer_id',
                    $selectedCustomerId
                )
            )
            ->when(
                $customerType,
                fn ($query) => $query->where(
                    'customers.customer_type',
                    $customerType
                )
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('customers.customer_name', 'like', "%{$search}%")
                        ->orWhere('customers.customer_code', 'like', "%{$search}%")
                        ->orWhere('customers.phone', 'like', "%{$search}%")
                        ->orWhere('sales.invoice_number', 'like', "%{$search}%");
                });
            })
            ->select(
                'sales.id',
                'sales.invoice_number',
                'sales.sale_date',
                'sales.due_date',
                'sales.grand_total',
                'sales.paid_amount',
                'sales.balance_amount',
                'customers.customer_name',
                'customers.customer_code',
                'customers.phone',
                'branches.branch_name'
            );

        /*
        |--------------------------------------------------------------------------
        | Pending invoice totals
        |--------------------------------------------------------------------------
        */

       
$invoiceSummary = (clone $invoiceQuery)
    ->reorder()
    ->select([])
    ->selectRaw('
        COUNT(*) as pending_invoice_count,
        COALESCE(SUM(sales.grand_total), 0) as pending_invoice_sales,
        COALESCE(SUM(sales.paid_amount), 0) as pending_invoice_received,
        COALESCE(SUM(sales.balance_amount), 0) as invoice_outstanding
    ')
    ->first();

        /*
        |--------------------------------------------------------------------------
        | Pending invoice pagination
        |--------------------------------------------------------------------------
        */

        $pendingInvoices = (clone $invoiceQuery)
            ->orderByRaw('sales.due_date IS NULL')
            ->orderBy('sales.due_date')
            ->orderByDesc('sales.sale_date')
            ->paginate(15, ['*'], 'invoice_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Report view
        |--------------------------------------------------------------------------
        */

        return view(
            'reports.financial.customer-outstanding',
            compact(
                'branches',
                'customersList',
                'customers',
                'pendingInvoices',
                'summary',
                'invoiceSummary',
                'fromDate',
                'toDate',
                'selectedBranchId',
                'selectedCustomerId',
                'customerType',
                'search'
            )
        );
    }
}
