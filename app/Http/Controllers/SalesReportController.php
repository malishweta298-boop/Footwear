<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user->company_id, 403);

        $validated = $request->validate([
            'period' => ['nullable', 'in:daily,weekly,monthly'],
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'sale_type' => ['nullable', 'in:retail,wholesale'],
        ]);

        $period = $validated['period'] ?? 'daily';

        $fromDate = $validated['from_date']
            ?? match ($period) {
                'weekly' => now()->startOfWeek()->toDateString(),
                'monthly' => now()->startOfMonth()->toDateString(),
                default => now()->toDateString(),
            };

        $toDate = $validated['to_date'] ?? now()->toDateString();

        $branches = Branch::where('company_id', $user->company_id)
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

        $salesQuery = Sale::query()
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            });

        // Main sales summary
        $summary = (clone $salesQuery)
            ->selectRaw('
                COUNT(*) as invoice_count,
                COALESCE(SUM(sales.subtotal), 0) as subtotal,
                COALESCE(SUM(sales.discount_amount), 0) as discount_amount,
                COALESCE(SUM(sales.grand_total), 0) as gross_sales,
                COALESCE(SUM(sales.paid_amount), 0) as collected_amount,
                COALESCE(SUM(sales.balance_amount), 0) as outstanding_amount
            ')
            ->first();

        // Total quantity sold
        $unitsSold = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            })
            ->sum('sale_items.quantity');

        // Daily, weekly or monthly chart grouping
        if ($period === 'weekly') {
            $groupExpression = 'YEARWEEK(sales.sale_date, 1)';
            $labelExpression = "
                CONCAT(
                    DATE_FORMAT(MIN(sales.sale_date), '%d %b'),
                    ' - ',
                    DATE_FORMAT(MAX(sales.sale_date), '%d %b')
                )
            ";
        } elseif ($period === 'monthly') {
            $groupExpression = "DATE_FORMAT(sales.sale_date, '%Y-%m')";
            $labelExpression = "DATE_FORMAT(MIN(sales.sale_date), '%b %Y')";
        } else {
            $groupExpression = 'DATE(sales.sale_date)';
            $labelExpression = "DATE_FORMAT(MIN(sales.sale_date), '%d %b')";
        }

        $salesTrend = (clone $salesQuery)
            ->selectRaw("$labelExpression as period_label")
            ->selectRaw('COUNT(*) as invoice_count')
            ->selectRaw('COALESCE(SUM(sales.grand_total), 0) as total_sales')
            ->groupByRaw($groupExpression)
            ->orderByRaw('MIN(sales.sale_date)')
            ->get();

        // Sales register
        $sales = (clone $salesQuery)
            ->with([
                'branch:id,branch_name',
                'customer:id,customer_name',
            ])
            ->latest('sales.sale_date')
            ->latest('sales.id')
            ->paginate(15)
            ->withQueryString();

        // Retail and wholesale summary
        $typeSummary = (clone $salesQuery)
            ->select('sales.sale_type')
            ->selectRaw('COUNT(*) as sales_count')
            ->selectRaw('COALESCE(SUM(sales.grand_total), 0) as total')
            ->groupBy('sales.sale_type')
            ->get();

        // Collections by payment date
        $paymentSummary = DB::table('sale_payments')
            ->join('sales', 'sales.id', '=', 'sale_payments.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sale_payments.payment_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            })
            ->select('sale_payments.payment_method')
            ->selectRaw('COALESCE(SUM(sale_payments.amount), 0) as total')
            ->groupBy('sale_payments.payment_method')
            ->orderBy('sale_payments.payment_method')
            ->get();

        // Processed sales returns
        $returnSummary = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->where('sales_returns.status', 'processed')
            ->whereBetween('sales_returns.return_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales_returns.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            })
            ->selectRaw('
                COUNT(*) as return_count,
                COALESCE(SUM(sales_returns.total_amount), 0) as returned_amount,
                COALESCE(SUM(sales_returns.refund_amount), 0) as refund_amount
            ')
            ->first();

        return view('reports.sales', compact(
            'branches',
            'selectedBranchId',
            'period',
            'fromDate',
            'toDate',
            'sales',
            'summary',
            'unitsSold',
            'salesTrend',
            'typeSummary',
            'paymentSummary',
            'returnSummary'
        ));
    }
}
