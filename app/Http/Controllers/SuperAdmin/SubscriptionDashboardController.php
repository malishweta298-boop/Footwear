<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CentralCompany;
use App\Models\CompanySubscription;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Models\PlatformSetting;
use Carbon\Carbon;

class SubscriptionDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $sevenDays = $today->copy()->addDays(7);
        $thirtyDays = $today->copy()->addDays(30);

        /*
        |--------------------------------------------------------------------------
        | Platform Currency
        |--------------------------------------------------------------------------
        */

        $currency = PlatformSetting::where('setting_key', 'default_currency')
            ->value('setting_value') ?? 'INR';

        $currencySymbol = match (strtoupper($currency)) {
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'AED' => 'د.إ',
            default => $currency . ' ',
        };

        /*
        |--------------------------------------------------------------------------
        | Plan And Company Overview
        |--------------------------------------------------------------------------
        */

        $totalPlans = SubscriptionPlan::count();

        $activePlans = SubscriptionPlan::where('status', 'active')
            ->count();

        $totalCompanies = CentralCompany::count();

        /*
        |--------------------------------------------------------------------------
        | Subscription Overview
        |--------------------------------------------------------------------------
        */

        $totalSubscriptions = CompanySubscription::count();

        $activeSubscriptions = CompanySubscription::where('status', 'active')
            ->count();

        $expiredSubscriptions = CompanySubscription::where('status', 'expired')
            ->count();

        $suspendedSubscriptions = CompanySubscription::where('status', 'suspended')
            ->count();

        $cancelledSubscriptions = CompanySubscription::where('status', 'cancelled')
            ->count();

        $expiringInSevenDays = CompanySubscription::where('status', 'active')
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $sevenDays)
            ->count();

        $expiringInThirtyDays = CompanySubscription::where('status', 'active')
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $thirtyDays)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Payment Overview
        |--------------------------------------------------------------------------
        */

        $pendingPayments = SubscriptionPayment::where('status', 'pending')
            ->count();

        $completedPayments = SubscriptionPayment::where('status', 'completed')
            ->count();

        $failedPayments = SubscriptionPayment::where('status', 'failed')
            ->count();

        $refundedPayments = SubscriptionPayment::where('status', 'refunded')
            ->count();

        $overduePayments = CompanySubscription::where('payment_status', 'overdue')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Revenue Summary
        |--------------------------------------------------------------------------
        */

        $totalRevenue = SubscriptionPayment::where('status', 'completed')
            ->sum('amount');

        $monthlyRevenue = SubscriptionPayment::where('status', 'completed')
            ->whereBetween('payment_date', [
                $today->copy()->startOfMonth(),
                $today->copy()->endOfMonth(),
            ])
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Six-Month Revenue Trend
        |--------------------------------------------------------------------------
        */

        $revenueTrend = SubscriptionPayment::where('status', 'completed')
            ->whereNotNull('payment_date')
            ->whereDate(
                'payment_date',
                '>=',
                $today->copy()->subMonths(5)->startOfMonth()
            )
            ->selectRaw(
                'YEAR(payment_date) as year,
                 MONTH(payment_date) as month,
                 SUM(amount) as total'
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' .
                    str_pad($item->month, 2, '0', STR_PAD_LEFT);
            });

        $revenueLabels = [];
        $revenueValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $today->copy()
                ->startOfMonth()
                ->subMonths($i);

            $key = $month->format('Y-m');

            $revenueLabels[] = $month->format('M Y');

            $revenueValues[] = (float) (
                $revenueTrend[$key]->total ?? 0
            );
        }

        $revenueTrendMax = max(1, ...$revenueValues);

        /*
        |--------------------------------------------------------------------------
        | Upcoming Renewals
        |--------------------------------------------------------------------------
        */

        $upcomingRenewals = CompanySubscription::with([
                'company',
                'plan',
            ])
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $thirtyDays)
            ->orderBy('expiry_date')
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Subscription Activity
        |--------------------------------------------------------------------------
        */

        $recentSubscriptions = CompanySubscription::with([
                'company',
                'plan',
            ])
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Payment Activity
        |--------------------------------------------------------------------------
        */

        $recentPayments = SubscriptionPayment::with([
                'subscription.company',
            ])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('super-admin.subscriptions.dashboard', compact(
            'currency',
            'currencySymbol',

            'totalPlans',
            'activePlans',
            'totalCompanies',

            'totalSubscriptions',
            'activeSubscriptions',
            'expiredSubscriptions',
            'suspendedSubscriptions',
            'cancelledSubscriptions',
            'expiringInSevenDays',
            'expiringInThirtyDays',

            'pendingPayments',
            'completedPayments',
            'failedPayments',
            'refundedPayments',
            'overduePayments',

            'totalRevenue',
            'monthlyRevenue',

            'revenueLabels',
            'revenueValues',
            'revenueTrendMax',

            'upcomingRenewals',
            'recentSubscriptions',
            'recentPayments'
        ));
    }
}
