<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Branch;
use App\Models\BranchStock;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's sales
        $todaySales = Sale::whereDate('sale_date', today())
            ->whereNotNull('posted_at')
            ->sum('grand_total');

        // Total sales
        $totalSales = Sale::whereNotNull('posted_at')
            ->sum('grand_total');

        // Total purchases
        $totalPurchases = Purchase::whereNotNull('posted_at')
            ->sum('grand_total');

        // Master data counts
        $totalProducts = Product::where('is_active', true)->count();

        $totalCustomers = Customer::where('is_active', true)->count();

        $totalSuppliers = Supplier::where('is_active', true)->count();

        $totalBranches = Branch::where('is_active', true)->count();

        // Inventory summary
        $totalStock = BranchStock::sum('quantity');

        $lowStockProducts = BranchStock::whereColumn(
            'quantity',
            '<=',
            'minimum_stock'
        )->where('minimum_stock', '>', 0)->count();

        // Recent sales
        $recentSales = Sale::with('customer')
            ->whereNotNull('posted_at')
            ->latest('sale_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Recent purchases
        $recentPurchases = Purchase::with('supplier')
            ->whereNotNull('posted_at')
            ->latest('purchase_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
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
        ));
    }
}
