<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use App\Models\CompanySubscription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;

class SubscriptionDashboardController extends Controller
{
    public function index()
    {
        $totalPlans = SubscriptionPlan::count();

        $activePlans = SubscriptionPlan::where('status', 'active')->count();

        $totalCompanies = CentralCompany::count();

        $totalSubscriptions = CompanySubscription::count();

        $activeSubscriptions = CompanySubscription::where('status', 'active')->count();

        $expiredSubscriptions = CompanySubscription::where('status', 'expired')->count();

        $suspendedSubscriptions = CompanySubscription::where('status', 'suspended')->count();

        $pendingPayments = SubscriptionPayment::where('status', 'pending')->count();

        $completedPayments = SubscriptionPayment::where('status', 'completed')->count();

        $totalRevenue = SubscriptionPayment::where('status', 'completed')->sum('amount');

        $recentSubscriptions = CompanySubscription::with(['company', 'plan'])
            ->latest()
            ->take(8)
            ->get();

        $recentPayments = SubscriptionPayment::with('subscription.company')
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.subscriptions.dashboard', compact(
            'totalPlans',
            'activePlans',
            'totalCompanies',
            'totalSubscriptions',
            'activeSubscriptions',
            'expiredSubscriptions',
            'suspendedSubscriptions',
            'pendingPayments',
            'completedPayments',
            'totalRevenue',
            'recentSubscriptions',
            'recentPayments'
        ));
    }
}
