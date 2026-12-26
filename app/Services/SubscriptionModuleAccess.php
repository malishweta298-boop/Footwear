<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SubscriptionModuleAccess
{
    private array $accessCache = [];

    public function hasAccess(string $moduleCode, ?int $companyId = null): bool
    {
        $companyId = $companyId ?? session('central_company_id');
        $cacheKey = ($companyId ?? 0) . ':' . strtoupper($moduleCode);
        if (array_key_exists($cacheKey, $this->accessCache)) return $this->accessCache[$cacheKey];

        if (!$companyId) {
            return false;
        }

        return $this->accessCache[$cacheKey] = DB::connection('super_footwear')
            ->table('company_subscriptions as cs')
            ->join('subscription_plans as sp', 'sp.id', '=', 'cs.subscription_plan_id')
            ->join('plan_module as pm', 'pm.subscription_plan_id', '=', 'sp.id')
            ->join('subscription_modules as sm', 'sm.id', '=', 'pm.subscription_module_id')
            ->where('cs.central_company_id', $companyId)
            ->where('cs.status', 'active')
            ->where('cs.payment_status', 'paid')
            ->whereDate('cs.start_date', '<=', today())
            ->whereDate('cs.expiry_date', '>=', today())
            ->where('sp.status', 'active')
            ->where('sm.module_code', strtoupper($moduleCode))
            ->where('sm.is_active', true)
            ->exists();
    }
}

