<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GstReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->company_id, 403);

        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'branch_id' => ['nullable', 'integer'],
        ]);

        $fromDate = $validated['from_date']
            ?? Carbon::now()->startOfMonth()->toDateString();

        $toDate = $validated['to_date']
            ?? Carbon::now()->toDateString();

        // Company and branch access
        $branches = DB::table('branches')
            ->where('company_id', $user->company_id)
            ->whereNull('deleted_at')
            ->orderBy('branch_name')
            ->get();

        $selectedBranchId = $user->branch_id
            ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403
            );
        }

        $branchFilter = function ($query, $column) use ($selectedBranchId) {
            if ($selectedBranchId) {
                $query->where($column, $selectedBranchId);
            }

            return $query;
        };

        // -------------------------------------------------
        // SALES: OUTPUT GST
        // -------------------------------------------------

        $salesQuery = DB::table('sales')
            ->where('company_id', $user->company_id)
            ->where('status', 'completed')
            ->whereBetween('sale_date', [$fromDate, $toDate]);

        $branchFilter($salesQuery, 'branch_id');

        $salesSummary = $salesQuery->selectRaw("
            COUNT(*) as invoice_count,
            COALESCE(SUM(taxable_amount), 0) as taxable_amount,
            COALESCE(SUM(cgst_amount), 0) as cgst_amount,
            COALESCE(SUM(sgst_amount), 0) as sgst_amount,
            COALESCE(SUM(igst_amount), 0) as igst_amount
        ")->first();

        // -------------------------------------------------
        // SALES RETURNS: REDUCE OUTPUT GST
        // -------------------------------------------------

        $salesReturnsQuery = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales_returns.status', 'processed')
            ->whereBetween('sales_returns.return_date', [$fromDate, $toDate]);

        $branchFilter($salesReturnsQuery, 'sales_returns.branch_id');

        $salesReturns = $salesReturnsQuery->selectRaw("
            COUNT(*) as return_count,
            COALESCE(SUM(sales_returns.subtotal), 0) as taxable_amount,
            COALESCE(SUM(sales_returns.cgst_amount), 0) as cgst_amount,
            COALESCE(SUM(sales_returns.sgst_amount), 0) as sgst_amount,
            COALESCE(SUM(sales_returns.igst_amount), 0) as igst_amount,
            COALESCE(SUM(sales_returns.total_amount), 0) as total_amount
        ")->first();

        // -------------------------------------------------
        // PURCHASES: INPUT GST
        // -------------------------------------------------

        $purchasesQuery = DB::table('purchases')
            ->where('company_id', $user->company_id)
            ->whereIn('status', ['received', 'partially_received'])
            ->whereBetween('purchase_date', [$fromDate, $toDate]);

        $branchFilter($purchasesQuery, 'branch_id');

        $purchasesSummary = $purchasesQuery->selectRaw("
            COUNT(*) as invoice_count,
            COALESCE(SUM(taxable_amount), 0) as taxable_amount,
            COALESCE(SUM(cgst_amount), 0) as cgst_amount,
            COALESCE(SUM(sgst_amount), 0) as sgst_amount,
            COALESCE(SUM(igst_amount), 0) as igst_amount
        ")->first();

        // -------------------------------------------------
        // PURCHASE RETURNS: REDUCE INPUT GST
        // -------------------------------------------------

        $purchaseReturnsQuery = DB::table('purchase_returns')
            ->where('company_id', $user->company_id)
            ->where('status', 'completed')
            ->whereBetween('return_date', [$fromDate, $toDate]);

        $branchFilter($purchaseReturnsQuery, 'branch_id');

        $purchaseReturns = $purchaseReturnsQuery->selectRaw("
            COUNT(*) as return_count,
            COALESCE(SUM(subtotal - discount_amount), 0) as taxable_amount,
            COALESCE(SUM(CGST_amount), 0) as cgst_amount,
            COALESCE(SUM(SGST_amount), 0) as sgst_amount,
            COALESCE(SUM(IGST_amount), 0) as igst_amount,
            COALESCE(SUM(total_amount), 0) as total_amount
        ")->first();

        // -------------------------------------------------
        // NET GST SUMMARY
        // -------------------------------------------------

        $output = [
            'taxable' => (float) $salesSummary->taxable_amount
                - (float) $salesReturns->taxable_amount,
            'cgst' => (float) $salesSummary->cgst_amount
                - (float) $salesReturns->cgst_amount,
            'sgst' => (float) $salesSummary->sgst_amount
                - (float) $salesReturns->sgst_amount,
            'igst' => (float) $salesSummary->igst_amount
                - (float) $salesReturns->igst_amount,
        ];

        $output['gst'] = $output['cgst'] + $output['sgst'] + $output['igst'];

        $input = [
            'taxable' => (float) $purchasesSummary->taxable_amount
                - (float) $purchaseReturns->taxable_amount,
            'cgst' => (float) $purchasesSummary->cgst_amount
                - (float) $purchaseReturns->cgst_amount,
            'sgst' => (float) $purchasesSummary->sgst_amount
                - (float) $purchaseReturns->sgst_amount,
            'igst' => (float) $purchasesSummary->igst_amount
                - (float) $purchaseReturns->igst_amount,
        ];

        $input['gst'] = $input['cgst'] + $input['sgst'] + $input['igst'];

        $netGst = $output['gst'] - $input['gst'];

        // -------------------------------------------------
        // GST RATE SUMMARY - ORIGINAL INVOICES
        // Returns are shown separately above.
        // -------------------------------------------------

        $salesRatesQuery = DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate]);

        $branchFilter($salesRatesQuery, 'sales.branch_id');

        $salesRates = $salesRatesQuery
            ->selectRaw("
                sale_items.gst_rate,
                COALESCE(SUM(sale_items.taxable_amount), 0) as taxable,
                COALESCE(SUM(sale_items.cgst_amount), 0) as cgst,
                COALESCE(SUM(sale_items.sgst_amount), 0) as sgst,
                COALESCE(SUM(sale_items.igst_amount), 0) as igst
            ")
            ->groupBy('sale_items.gst_rate')
            ->get()
            ->keyBy('gst_rate');

        $purchaseRatesQuery = DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->where('purchases.company_id', $user->company_id)
            ->whereIn('purchases.status', ['received', 'partially_received'])
            ->whereBetween('purchases.purchase_date', [$fromDate, $toDate]);

        $branchFilter($purchaseRatesQuery, 'purchases.branch_id');

        $purchaseRates = $purchaseRatesQuery
            ->selectRaw("
                purchase_items.gst_rate,
                COALESCE(SUM(purchase_items.taxable_amount), 0) as taxable,
                COALESCE(SUM(purchase_items.CGST_amount), 0) as cgst,
                COALESCE(SUM(purchase_items.SGST_amount), 0) as sgst,
                COALESCE(SUM(purchase_items.IGST_amount), 0) as igst
            ")
            ->groupBy('purchase_items.gst_rate')
            ->get()
            ->keyBy('gst_rate');

        $allRates = $salesRates->keys()
            ->merge($purchaseRates->keys())
            ->unique()
            ->sort()
            ->values();

        $rateSummary = $allRates->map(function ($rate) use ($salesRates, $purchaseRates) {
            $sale = $salesRates->get($rate);
            $purchase = $purchaseRates->get($rate);

            return [
                'rate' => (float) $rate,
                'sales_taxable' => (float) ($sale->taxable ?? 0),
                'sales_gst' => (float) ($sale->cgst ?? 0)
                    + (float) ($sale->sgst ?? 0)
                    + (float) ($sale->igst ?? 0),
                'purchase_taxable' => (float) ($purchase->taxable ?? 0),
                'purchase_gst' => (float) ($purchase->cgst ?? 0)
                    + (float) ($purchase->sgst ?? 0)
                    + (float) ($purchase->igst ?? 0),
            ];
        });

        // -------------------------------------------------
        // SALES REGISTER
        // -------------------------------------------------

        $salesRegisterQuery = DB::table('sales')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->leftJoin('branches', 'branches.id', '=', 'sales.branch_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$fromDate, $toDate]);

        $branchFilter($salesRegisterQuery, 'sales.branch_id');

        $salesRegister = $salesRegisterQuery
            ->select(
                'sales.invoice_number',
                'sales.sale_date',
                'customers.customer_name as party_name',
                'customers.gst_number as party_gst',
                'branches.branch_name',
                'sales.taxable_amount',
                'sales.cgst_amount',
                'sales.sgst_amount',
                'sales.igst_amount',
                'sales.grand_total'
            )
            ->orderBy('sales.sale_date')
            ->orderBy('sales.id')
            ->get();

        // -------------------------------------------------
        // PURCHASE REGISTER
        // -------------------------------------------------

        $purchaseRegisterQuery = DB::table('purchases')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->leftJoin('branches', 'branches.id', '=', 'purchases.branch_id')
            ->where('purchases.company_id', $user->company_id)
            ->whereIn('purchases.status', ['received', 'partially_received'])
            ->whereBetween('purchases.purchase_date', [$fromDate, $toDate]);

        $branchFilter($purchaseRegisterQuery, 'purchases.branch_id');

        $purchaseRegister = $purchaseRegisterQuery
            ->select(
                'purchases.purchase_number',
                'purchases.supplier_invoice_number',
                'purchases.purchase_date',
                'suppliers.supplier_name as party_name',
                'suppliers.gst_number as party_gst',
                'branches.branch_name',
                'purchases.taxable_amount',
                'purchases.cgst_amount',
                'purchases.sgst_amount',
                'purchases.igst_amount',
                'purchases.grand_total'
            )
            ->orderBy('purchases.purchase_date')
            ->orderBy('purchases.id')
            ->get();

        // -------------------------------------------------
        // RETURN REGISTERS
        // -------------------------------------------------

        $salesReturnsRegisterQuery = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->where('sales.company_id', $user->company_id)
            ->where('sales_returns.status', 'processed')
            ->whereBetween('sales_returns.return_date', [$fromDate, $toDate]);

        $branchFilter($salesReturnsRegisterQuery, 'sales_returns.branch_id');

        $salesReturnsRegister = $salesReturnsRegisterQuery
            ->select(
                'sales_returns.return_number',
                'sales_returns.return_date',
                'customers.customer_name as party_name',
                'sales_returns.subtotal as taxable_amount',
                'sales_returns.cgst_amount',
                'sales_returns.sgst_amount',
                'sales_returns.igst_amount',
                'sales_returns.total_amount'
            )
            ->orderBy('sales_returns.return_date')
            ->get();

        $purchaseReturnsRegisterQuery = DB::table('purchase_returns')
            ->leftJoin('suppliers', 'suppliers.id', '=', 'purchase_returns.supplier_id')
            ->where('purchase_returns.company_id', $user->company_id)
            ->where('purchase_returns.status', 'completed')
            ->whereBetween('purchase_returns.return_date', [$fromDate, $toDate]);

        $branchFilter($purchaseReturnsRegisterQuery, 'purchase_returns.branch_id');

        $purchaseReturnsRegister = $purchaseReturnsRegisterQuery
            ->select(
                'purchase_returns.return_number',
                'purchase_returns.return_date',
                'suppliers.supplier_name as party_name',
                'purchase_returns.subtotal',
                'purchase_returns.discount_amount',
                'purchase_returns.CGST_amount as cgst_amount',
                'purchase_returns.SGST_amount as sgst_amount',
                'purchase_returns.IGST_amount as igst_amount',
                'purchase_returns.total_amount'
            )
            ->orderBy('purchase_returns.return_date')
            ->get();

        $company = DB::table('companies')
            ->where('id', $user->company_id)
            ->first();

        return view('reports.financial.gst', compact(
            'fromDate',
            'toDate',
            'branches',
            'selectedBranchId',
            'company',
            'salesSummary',
            'salesReturns',
            'purchasesSummary',
            'purchaseReturns',
            'output',
            'input',
            'netGst',
            'rateSummary',
            'salesRegister',
            'purchaseRegister',
            'salesReturnsRegister',
            'purchaseReturnsRegister'
        ));
    }
}
