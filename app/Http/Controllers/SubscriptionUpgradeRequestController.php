<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\SubscriptionUpgradeRequest;
use Illuminate\Http\Request;

class SubscriptionUpgradeRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_plan_id' => 'required|integer',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly',
        ]);

        $companyId = session('central_company_id');

        if (!$companyId) {
            abort(403, 'Company session not found.');
        }

        $plan = SubscriptionPlan::where('status', 'active')
            ->findOrFail($validated['subscription_plan_id']);

        $cycle = $validated['billing_cycle'];

        $amount = match ($cycle) {
            'monthly' => $plan->monthly_price,
            'quarterly' => $plan->quarterly_price,
            'yearly' => $plan->yearly_price,
        };

        if ($amount === null || (float) $amount <= 0) {
            return back()->withErrors([
                'billing_cycle' => 'This billing cycle is not available.',
            ]);
        }

        $existing = SubscriptionUpgradeRequest::where(
            'central_company_id',
            $companyId
        )->where('status', 'pending')->exists();

        if ($existing) {
            return back()->with(
                'error',
                'You already have a pending subscription request.'
            );
        }

        SubscriptionUpgradeRequest::create([
            'central_company_id' => $companyId,
            'subscription_plan_id' => $plan->id,
            'billing_cycle' => $cycle,
            'requested_amount' => $amount,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Your subscription request has been submitted successfully.'
        );
    }
}
