<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use App\Models\CompanySubscription;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanySubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = CompanySubscription::with(['company', 'plan'])
            ->withCount('payments')
            ->latest()
            ->paginate(10);

        $totalSubscriptions = CompanySubscription::count();
        $activeSubscriptions = CompanySubscription::where('status', 'active')->count();
        $expiredSubscriptions = CompanySubscription::where('status', 'expired')->count();
        $suspendedSubscriptions = CompanySubscription::where('status', 'suspended')->count();

        $pendingPayments = CompanySubscription::whereIn(
            'payment_status',
            ['pending', 'partially_paid', 'overdue']
        )->count();

        return view('super-admin.subscriptions.records.index', compact(
            'subscriptions',
            'totalSubscriptions',
            'activeSubscriptions',
            'expiredSubscriptions',
            'suspendedSubscriptions',
            'pendingPayments'
        ));
    }

    public function create()
    {
        $companies = CentralCompany::where('status', 'active')
            ->orderBy('company_name')
            ->get();

        $plans = SubscriptionPlan::where('status', 'active')
            ->orderBy('plan_name')
            ->get();

        return view('super-admin.subscriptions.records.create', compact(
            'companies',
            'plans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'central_company_id' => 'required|exists:super_footwear.central_companies,id',
            'subscription_plan_id' => 'required|exists:super_footwear.subscription_plans,id',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly,custom',
            'start_date' => 'required|date',
            'expiry_date' => 'required|date|after_or_equal:start_date',
            'subscription_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,partially_paid,overdue',
            'status' => 'required|in:active,expired,suspended,cancelled',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $company = CentralCompany::findOrFail($validated['central_company_id']);
        $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);

        if ($company->status !== 'active') {
            return back()->withInput()
                ->withErrors(['central_company_id' => 'Please select an active company.']);
        }

        if ($plan->status !== 'active') {
            return back()->withInput()
                ->withErrors(['subscription_plan_id' => 'Please select an active plan.']);
        }

        $amount = $this->calculateAmount(
            $plan,
            $validated['billing_cycle'],
            $validated['subscription_amount'] ?? null
        );

        if ($amount === null) {
            return back()->withInput()
                ->withErrors(['subscription_amount' => 'Enter an amount for custom pricing.']);
        }

        DB::connection('super_footwear')->transaction(function () use ($validated, $amount) {
            $subscription = CompanySubscription::create([
                ...$validated,
                'subscription_amount' => $amount,
            ]);

            SubscriptionHistory::create([
                'company_subscription_id' => $subscription->id,
                'central_company_id' => $subscription->central_company_id,
                'previous_plan_id' => null,
                'new_plan_id' => $subscription->subscription_plan_id,
                'action' => 'assigned',
                'previous_expiry_date' => null,
                'new_expiry_date' => $subscription->expiry_date,
                'amount' => $amount,
                'changed_by' => Auth::guard('super_admin')->id(),
                'remarks' => 'New subscription assigned.',
            ]);
        });

        return redirect()
            ->route('super-admin.subscriptions.records.index')
            ->with('success', 'Subscription assigned successfully.');
    }

    public function show(CompanySubscription $record)
    {
        $record->load(['company', 'plan', 'payments', 'history']);

        return view('super-admin.subscriptions.records.show', compact('record'));
    }

    public function edit(CompanySubscription $record)
    {
        $companies = CentralCompany::orderBy('company_name')->get();
        $plans = SubscriptionPlan::orderBy('plan_name')->get();

        return view('super-admin.subscriptions.records.edit', compact(
            'record',
            'companies',
            'plans'
        ));
    }

public function update(Request $request, CompanySubscription $record)
{
    $validated = $request->validate([
        'central_company_id' => 'required|exists:super_footwear.central_companies,id',
        'subscription_plan_id' => 'required|exists:super_footwear.subscription_plans,id',
        'billing_cycle' => 'required|in:monthly,quarterly,yearly,custom',
        'start_date' => 'required|date',
        'expiry_date' => 'required|date|after_or_equal:start_date',
        'subscription_amount' => 'nullable|numeric|min:0',
        'payment_status' => 'required|in:pending,paid,partially_paid,overdue',
        'status' => 'required|in:active,expired,suspended,cancelled',
        'remarks' => 'nullable|string|max:2000',
    ]);

    $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);

    $company = CentralCompany::findOrFail($validated['central_company_id']);

    if ($company->status !== 'active') {
        return back()->withInput()
            ->withErrors(['central_company_id' => 'Please select an active company.']);
    }

    if ($plan->status !== 'active') {
        return back()->withInput()
            ->withErrors(['subscription_plan_id' => 'Please select an active plan.']);
    }

    $amount = $this->calculateAmount(
        $plan,
        $validated['billing_cycle'],
        $validated['subscription_amount'] ?? null
    );

    if ($amount === null) {
        return back()->withInput()
            ->withErrors(['subscription_amount' => 'Enter an amount for custom pricing.']);
    }

    // Capture previous values before updating.
    $oldPlanId = $record->subscription_plan_id;
    $oldExpiryDate = $record->expiry_date?->format('Y-m-d');
    $oldStatus = $record->status;
    $oldAmount = (float) $record->subscription_amount;

    DB::connection('super_footwear')->transaction(function () use (
        $record,
        $validated,
        $amount,
        $oldPlanId,
        $oldExpiryDate,
        $oldStatus,
        $oldAmount
    ) {
        $record->update([
            ...$validated,
            'subscription_amount' => $amount,
        ]);

        $newPlanId = $record->subscription_plan_id;
        $newExpiryDate = $record->expiry_date?->format('Y-m-d');
        $newStatus = $record->status;

        $action = null;
        $historyRemarks = null;

        // Status changes.
        if ($oldStatus !== $newStatus) {
            if ($newStatus === 'suspended') {
                $action = 'suspended';
                $historyRemarks = 'Subscription suspended.';
            } elseif ($newStatus === 'cancelled') {
                $action = 'cancelled';
                $historyRemarks = 'Subscription cancelled.';
            }
        }

        // Plan changes.
        if (!$action && $oldPlanId != $newPlanId) {
            $action = (float) $amount >= $oldAmount
                ? 'upgraded'
                : 'downgraded';

            $historyRemarks = 'Subscription plan changed.';
        }

        // Expiry extension.
        if (
            !$action &&
            $oldExpiryDate &&
            $newExpiryDate &&
            $newExpiryDate > $oldExpiryDate
        ) {
            $action = 'renewed';
            $historyRemarks = 'Subscription renewed with an extended expiry date.';
        }

        // Record only meaningful subscription events.
        // Amount-only and remarks-only edits do not create false history events.
        if ($action) {
            SubscriptionHistory::create([
                'company_subscription_id' => $record->id,
                'central_company_id' => $record->central_company_id,
                'previous_plan_id' => $oldPlanId,
                'new_plan_id' => $newPlanId,
                'action' => $action,
                'previous_expiry_date' => $oldExpiryDate,
                'new_expiry_date' => $newExpiryDate,
                'amount' => $amount,
                'changed_by' => Auth::guard('super_admin')->id(),
                'remarks' => $historyRemarks,
            ]);
        }
    });

    return redirect()
        ->route('super-admin.subscriptions.records.index')
        ->with('success', 'Subscription updated successfully.');
}


    public function destroy(CompanySubscription $record)
    {
        if ($record->payments()->exists()) {
            return back()->with(
                'error',
                'This subscription has payment records and cannot be deleted.'
            );
        }

        DB::connection('super_footwear')->transaction(function () use ($record) {
            $record->history()->delete();
            $record->delete();
        });

        return redirect()
            ->route('super-admin.subscriptions.records.index')
            ->with('success', 'Subscription deleted successfully.');
    }

    private function calculateAmount($plan, $billingCycle, $customAmount = null)
    {
        return match ($billingCycle) {
            'monthly' => $plan->monthly_price,
            'quarterly' => $plan->quarterly_price,
            'yearly' => $plan->yearly_price,
            'custom' => $customAmount,
            default => null,
        };
    }
}
