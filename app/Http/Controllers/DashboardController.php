<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $last = microtime(true);

        $mark = function ($step) use (&$last) {
            Log::info('Dashboard timing', [
                'step' => $step,
                'seconds' => round(microtime(true) - $last, 3),
            ]);

            $last = microtime(true);
        };

        Log::info('Dashboard started');

        // Today's sales
        $todaySales = Sale::whereDate('sale_date', today())
            ->whereNotNull('posted_at')
            ->sum('grand_total');
        $mark('Today sales');

        // Total sales
        $totalSales = Sale::whereNotNull('posted_at')
            ->sum('grand_total');
        $mark('Total sales');

        // Total purchases
        $totalPurchases = Purchase::whereNotNull('posted_at')
            ->sum('grand_total');
        $mark('Total purchases');

        // Master data counts
        $totalProducts = Product::where('is_active', true)->count();
        $mark('Total products');

        $totalCustomers = Customer::where('is_active', true)->count();
        $mark('Total customers');

        $totalSuppliers = Supplier::where('is_active', true)->count();
        $mark('Total suppliers');

        $totalBranches = Branch::where('is_active', true)->count();
        $mark('Total branches');

        // Inventory summary
        $totalStock = BranchStock::sum('quantity');
        $mark('Total stock');

        $lowStockProducts = BranchStock::whereColumn(
            'quantity',
            '<=',
            'minimum_stock'
        )
            ->where('minimum_stock', '>', 0)
            ->count();
        $mark('Low stock');

        // Recent sales
        $recentSales = Sale::with('customer')
            ->whereNotNull('posted_at')
            ->latest('sale_date')
            ->latest('id')
            ->take(5)
            ->get();
        $mark('Recent sales');

        // Recent purchases
        $recentPurchases = Purchase::with('supplier')
            ->whereNotNull('posted_at')
            ->latest('purchase_date')
            ->latest('id')
            ->take(5)
            ->get();
        $mark('Recent purchases');

        Log::info('Dashboard starting Blade render');

        $html = view('dashboard', compact(
            'todaySales',
            'totalSales',
            'totalPurchases',
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalBranches',
            'totalStock',
            'lowStockProducts',
            'recentSales',
            'recentPurchases'
        ))->render();

        Log::info('Dashboard Blade rendered successfully');

        return response($html);
    }
}
