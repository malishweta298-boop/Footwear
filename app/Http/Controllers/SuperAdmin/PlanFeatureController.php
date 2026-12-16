<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanFeatureController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::withCount('modules')
            ->with('modules')
            ->orderBy('plan_name')
            ->get();

        return view('super-admin.subscriptions.features.index', compact('plans'));
    }

    public function edit(SubscriptionPlan $plan)
    {
        $modules = SubscriptionModule::where('is_active', true)
            ->orderBy('module_name')
            ->get();

        $selectedModules = $plan->modules()
            ->pluck('subscription_modules.id')
            ->toArray();

        return view(
            'super-admin.subscriptions.features.edit',
            compact('plan', 'modules', 'selectedModules')
        );
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'modules' => ['nullable', 'array'],
            'modules.*' => [
                'integer',
                'distinct',
                'exists:super_footwear.subscription_modules,id',
            ],
        ]);

        $moduleIds = $validated['modules'] ?? [];

        $activeModuleIds = SubscriptionModule::where('is_active', true)
            ->whereIn('id', $moduleIds)
            ->pluck('id')
            ->toArray();

        if (count($activeModuleIds) !== count($moduleIds)) {
            return back()
                ->withErrors(['modules' => 'One or more selected modules are unavailable.'])
                ->withInput();
        }

        DB::connection('super_footwear')->transaction(function () use ($plan, $moduleIds) {
            $plan->modules()->sync($moduleIds);
        });

        return redirect()
            ->route('super-admin.subscriptions.features.index')
            ->with('success', 'Plan features updated successfully.');
    }
}
