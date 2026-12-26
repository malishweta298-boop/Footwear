<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\CompanySubscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = SubscriptionPlan::withCount('modules')
            ->withCount('subscriptions');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('plan_name', 'like', "%{$search}%")
                  ->orWhere('plan_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $plans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Plan portfolio summary
        $totalPlans = SubscriptionPlan::count();

        $activePlans = SubscriptionPlan::where('status', 'active')
            ->count();

        $inactivePlans = SubscriptionPlan::where('status', 'inactive')
            ->count();

        // Count distinct plans assigned to company subscriptions
        $assignedPlans = CompanySubscription::whereNotNull('subscription_plan_id')
            ->distinct()
            ->count('subscription_plan_id');

        return view('super-admin.subscriptions.plans.index', compact(
            'plans',
            'totalPlans',
            'activePlans',
            'inactivePlans',
            'assignedPlans'
        ));
    }

    public function create()
    {
        return view('super-admin.subscriptions.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_name' => ['required', 'string', 'max:255'],
            'plan_code' => ['required', 'string', 'max:100', 'unique:super_footwear.subscription_plans,plan_code'],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'quarterly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'max_users' => ['required', 'integer', 'min:1'],
            'max_branches' => ['required', 'integer', 'min:1'],
            'is_custom_pricing' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['is_custom_pricing'] = $request->boolean('is_custom_pricing');

        SubscriptionPlan::create($validated);

        return redirect()
            ->route('super-admin.subscriptions.plans.index')
            ->with('success', 'Subscription plan created successfully.');
    }

    public function show(SubscriptionPlan $plan)
    {
        return redirect()->route('super-admin.subscriptions.plans.edit', $plan);
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('super-admin.subscriptions.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'plan_name' => ['required', 'string', 'max:255'],
            'plan_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('super_footwear.subscription_plans', 'plan_code')->ignore($plan->id),
            ],
            'description' => ['nullable', 'string'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'quarterly_price' => ['required', 'numeric', 'min:0'],
            'yearly_price' => ['required', 'numeric', 'min:0'],
            'max_users' => ['required', 'integer', 'min:1'],
            'max_branches' => ['required', 'integer', 'min:1'],
            'is_custom_pricing' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $validated['is_custom_pricing'] = $request->boolean('is_custom_pricing');

        $plan->update($validated);

        return redirect()
            ->route('super-admin.subscriptions.plans.index')
            ->with('success', 'Subscription plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        if ($plan->subscriptions()->exists()) {
            return back()->with(
                'error',
                'This plan cannot be deleted because it is assigned to a company subscription.'
            );
        }

        $plan->delete();

        return redirect()
            ->route('super-admin.subscriptions.plans.index')
            ->with('success', 'Subscription plan deleted successfully.');
    }
}
