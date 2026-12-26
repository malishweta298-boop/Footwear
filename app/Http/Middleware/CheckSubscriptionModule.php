<?php

namespace App\Http\Middleware;

use App\Models\SubscriptionPlan;
use App\Services\SubscriptionModuleAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionModule
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->path(), '/');

        $modules = [
            'inventory/transfers' => 'STOCK_TRANSFERS',
            'shared/retail-invoice' => 'RETAIL_SALES',
            'purchase-returns' => 'PURCHASE_RETURNS',

            'dashboard' => 'DASHBOARD',
            'branches' => 'BRANCH_MANAGEMENT',

            'products' => 'PRODUCT_MANAGEMENT',
            'categories' => 'PRODUCT_MANAGEMENT',
            'brands' => 'PRODUCT_MANAGEMENT',
            'units' => 'PRODUCT_MANAGEMENT',
            'sizes' => 'PRODUCT_MANAGEMENT',
            'colours' => 'PRODUCT_MANAGEMENT',
            'barcodes' => 'PRODUCT_MANAGEMENT',
            'product-attributes' => 'PRODUCT_MANAGEMENT',

            'inventory' => 'INVENTORY',

            'purchases' => 'PURCHASES',
            'suppliers' => 'SUPPLIER_MANAGEMENT',

            'retail-pos' => 'RETAIL_SALES',
            'sales-returns' => 'SALES_RETURNS',
            'wholesale-sales' => 'WHOLESALE_SALES',
            'sales' => 'RETAIL_SALES',
            'customers' => 'RETAIL_SALES',

            'expenses' => 'EXPENSES',
            'reports' => 'REPORTS',
            'staff' => 'USER_MANAGEMENT',
            'roles' => 'ROLES_PERMISSIONS',
            'activity-logs' => 'ACTIVITY_LOGS',
            'session-management' => 'ACTIVITY_LOGS',
            'approval-requests' => 'ACTIVITY_LOGS',
        ];

        $moduleCode = null;

        foreach ($modules as $prefix => $code) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                $moduleCode = $code;
                break;
            }
        }

        if (!$moduleCode) {
            return $next($request);
        }

        if (!app(SubscriptionModuleAccess::class)->hasAccess($moduleCode)) {

            $plans = SubscriptionPlan::with('modules')
                ->where('status', 'active')
                ->orderBy('monthly_price')
                ->get();

            return response()->view('subscription.required', [
                'moduleName' => ucwords(
                    strtolower(str_replace('_', ' ', $moduleCode))
                ),
                'reason' => 'This module is not included in your current active subscription.',
                'plans' => $plans,
            ], 403);
        }

        return $next($request);
    }
}