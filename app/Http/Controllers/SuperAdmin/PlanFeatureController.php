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
        // Show all modules so existing inactive assignments remain visible.
        $modules = SubscriptionModule::orderBy('module_name')->get();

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

        $requestedIds = $validated['modules'] ?? [];

        // Existing inactive assignments must be preserved.
        $existingInactiveIds = $plan->modules()
            ->where('subscription_modules.is_active', false)
            ->pluck('subscription_modules.id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $activeRequestedIds = SubscriptionModule::where('is_active', true)
            ->whereIn('id', $requestedIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (count($activeRequestedIds) !== count($requestedIds)) {
            return back()
                ->withErrors([
                    'modules' => 'One or more selected modules are inactive or unavailable.',
                ])
                ->withInput();
        }

        $finalModuleIds = array_values(array_unique(array_merge(
            $activeRequestedIds,
            $existingInactiveIds
        )));

        DB::connection('super_footwear')->transaction(function () use ($plan, $finalModuleIds) {
            $plan->modules()->sync($finalModuleIds);
        });

        return redirect()
            ->route('super-admin.subscriptions.features.index')
            ->with('success', 'Plan features updated successfully.');
    }
}
