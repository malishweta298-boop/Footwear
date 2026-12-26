<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Colour;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\Size;
use App\Models\StockAdjustment;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Unit;
use App\Models\User;
use App\Observers\LowStockObserver;
use App\Models\Company;
use App\Observers\ActivityObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void

    {
BranchStock::observe(LowStockObserver::class);
        $models = [
            Branch::class,
            BranchStock::class,
            Brand::class,
            Category::class,
            Colour::class,
            Customer::class,
            Purchase::class,
            PurchaseReturn::class,
            Role::class,
            Sale::class,
            SalePayment::class,
            Size::class,
            StockAdjustment::class,
            StockMovement::class,
            StockTransfer::class,
            Supplier::class,
            SupplierPayment::class,
            Unit::class,
            User::class,
            Company::class,
        ];

        foreach ($models as $model) {
            $model::observe(ActivityObserver::class);
        }

        View::composer([
            'layouts.admin',
            'dashboard',
            'reports.sales',
            'reports.expenses',
            'reports.branch-overview',
        ], function ($view) {
            $user = auth()->user();

            $company = $user && $user->company_id
                ? Company::find($user->company_id)
                : null;

            $view->with('company', $company);
        });
    }
}
