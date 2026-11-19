<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'sale_type' => ['nullable', 'in:retail,wholesale'],
        ]);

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

$selectedBranchId = $user->branch_id ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403
            );
        }

        $fromDate = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $validated['to_date'] ?? now()->toDateString();

        $salesQuery = Sale::query()
            ->with(['branch:id,branch_name', 'customer:id,customer_name'])
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'posted')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            });

        $summary = (clone $salesQuery)
            ->selectRaw('
                COUNT(*) as sales_count,
                COALESCE(SUM(grand_total), 0) as gross_sales,
                COALESCE(SUM(paid_amount), 0) as paid_amount,
                COALESCE(SUM(balance_amount), 0) as outstanding_amount
            ')
            ->first();

        $sales = (clone $salesQuery)
            ->latest('sales.sale_date')
            ->latest('sales.id')
            ->paginate(15)
            ->withQueryString();

        $typeSummary = (clone $salesQuery)
            ->selectRaw('
                sale_type,
                COUNT(*) as sales_count,
                COALESCE(SUM(grand_total), 0) as total
            ')
            ->groupBy('sale_type')
            ->get();

        $paymentQuery = DB::table('sale_payments')
            ->join('sales', 'sales.id', '=', 'sale_payments.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'posted')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales.branch_id', $selectedBranchId);
            })
            ->when($validated['sale_type'] ?? null, function ($query, $type) {
                $query->where('sales.sale_type', $type);
            });

        $paymentSummary = (clone $paymentQuery)
            ->select('sale_payments.payment_method')
            ->selectRaw('COALESCE(SUM(sale_payments.amount), 0) as total')
            ->groupBy('sale_payments.payment_method')
            ->orderBy('sale_payments.payment_method')
            ->get();

        $returnSummary = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'posted')
            ->where('sales_returns.status', 'processed')
            ->whereBetween('sales_returns.return_date', [$fromDate, $toDate])
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where('sales_returns.branch_id', $selectedBranchId);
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
            'fromDate',
            'toDate',
            'sales',
            'summary',
            'typeSummary',
            'paymentSummary',
            'returnSummary'
        ));
    }
}
