<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $companyId = $user->company_id;

       $mainBranch = Branch::where('company_id', $companyId)
    ->where('is_active', true)
    ->when($user->branch_id, function ($query) use ($user) {
        $query->where('id', $user->branch_id);
    })
    ->first();

        $todaySales = 0;
        $totalProducts = Product::where('company_id', $companyId)
            ->where('is_active', true)
            ->count();

        $totalStock = 0;
        $lowStockProducts = 0;

        $recentSales = collect();
        $recentPurchases = collect();

        $salesChart = [
            'labels' => [],
            'sales' => [],
            'purchases' => [],
        ];

        $revenueChart = [
            'labels' => [],
            'sales' => [],
            'purchases' => [],
        ];

        $orderStatusChart = [
            'labels' => ['Paid', 'Partially Paid', 'Unpaid'],
            'data' => [0, 0, 0],
        ];

        $salesBreakdownChart = [
            'labels' => ['Retail', 'Wholesale'],
            'data' => [0, 0],
        ];

        if ($mainBranch) {
            $branchId = $mainBranch->id;

            // Today's posted sales.
            $todaySales = Sale::where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->whereDate('sale_date', today())
                ->whereNotNull('posted_at')
                ->sum('grand_total');

            // Main Branch stock.
            $totalStock = BranchStock::where('branch_id', $branchId)
                ->sum('quantity');

            $lowStockProducts = BranchStock::where('branch_id', $branchId)
                ->whereColumn('quantity', '<=', 'minimum_stock')
                ->where('minimum_stock', '>', 0)
                ->count();

            // Recent sales.
            $recentSales = Sale::with('customer')
                ->where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->whereNotNull('posted_at')
                ->latest('sale_date')
                ->latest('id')
                ->take(5)
                ->get();

            // Recent purchases.
            $recentPurchases = Purchase::with('supplier')
                ->where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->whereNotNull('posted_at')
                ->latest('purchase_date')
                ->latest('id')
                ->take(5)
                ->get();

            // Last 7 days sales vs purchases.
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dateValue = $date->toDateString();

                $salesChart['labels'][] = $date->format('d M');

                $salesChart['sales'][] = (float) Sale::where('company_id', $companyId)
                    ->where('branch_id', $branchId)
                    ->whereDate('sale_date', $dateValue)
                    ->whereNotNull('posted_at')
                    ->sum('grand_total');

                $salesChart['purchases'][] = (float) Purchase::where('company_id', $companyId)
                    ->where('branch_id', $branchId)
                    ->whereDate('purchase_date', $dateValue)
                    ->whereNotNull('posted_at')
                    ->sum('grand_total');
            }

            // Revenue Overview: last 6 months.
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::today()->startOfMonth()->subMonths($i);

                $revenueChart['labels'][] = $month->format('M Y');

                $revenueChart['sales'][] = (float) Sale::where('company_id', $companyId)
                    ->where('branch_id', $branchId)
                    ->whereYear('sale_date', $month->year)
                    ->whereMonth('sale_date', $month->month)
                    ->whereNotNull('posted_at')
                    ->sum('grand_total');

                $revenueChart['purchases'][] = (float) Purchase::where('company_id', $companyId)
                    ->where('branch_id', $branchId)
                    ->whereYear('purchase_date', $month->year)
                    ->whereMonth('purchase_date', $month->month)
                    ->whereNotNull('posted_at')
                    ->sum('grand_total');
            }

            // Orders Overview: payment status of posted sales.
            $paymentStatuses = Sale::where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->whereNotNull('posted_at')
                ->selectRaw('payment_status, COUNT(*) as total')
                ->groupBy('payment_status')
                ->pluck('total', 'payment_status');

            $orderStatusChart['data'] = [
                (int) ($paymentStatuses['paid'] ?? 0),
                (int) ($paymentStatuses['partial'] ?? 0),
                (int) ($paymentStatuses['unpaid'] ?? 0),
            ];

            // Sales Breakdown: Retail vs Wholesale revenue.
            $salesTypes = Sale::where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->whereNotNull('posted_at')
                ->selectRaw('sale_type, SUM(grand_total) as total')
                ->groupBy('sale_type')
                ->pluck('total', 'sale_type');

            $salesBreakdownChart['data'] = [
                (float) ($salesTypes['retail'] ?? 0),
                (float) ($salesTypes['wholesale'] ?? 0),
            ];
        }

        return view('dashboard', compact(
            'mainBranch',
            'todaySales',
            'totalProducts',
            'totalStock',
            'lowStockProducts',
            'recentSales',
            'recentPurchases',
            'salesChart',
            'revenueChart',
            'orderStatusChart',
            'salesBreakdownChart'
        ));
    }
}
