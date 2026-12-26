<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CompanySubscription;
use App\Models\SubscriptionHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubscriptionRenewalController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $days = (int) $request->input('days', 30);

        if (!in_array($days, [7, 15, 30])) {
            $days = 30;
        }

        // Renewal overview
        $totalRenewals = SubscriptionHistory::where('action', 'renewed')->count();

        $upcomingRenewalsCount = CompanySubscription::where('status', 'active')
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $today->copy()->addDays(30))
            ->count();

        $expiredSubscriptionsCount = CompanySubscription::where(function ($query) use ($today) {
                $query->where('status', 'expired')
                    ->orWhere(function ($subQuery) use ($today) {
                        $subQuery->whereDate('expiry_date', '<', $today)
                            ->where('status', 'active');
                    });
            })
            ->count();

        $overduePaymentsCount = CompanySubscription::where('payment_status', 'overdue')->count();

        // Upcoming renewals
        $upcomingRenewals = CompanySubscription::with(['company', 'plan'])
            ->where('status', 'active')
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $today->copy()->addDays($days))
            ->orderBy('expiry_date')
            ->paginate(10, ['*'], 'upcoming_page')
            ->withQueryString();

        // Expired subscriptions
        $expiredSubscriptions = CompanySubscription::with(['company', 'plan'])
            ->where(function ($query) use ($today) {
                $query->where('status', 'expired')
                    ->orWhere(function ($subQuery) use ($today) {
                        $subQuery->whereDate('expiry_date', '<', $today)
                            ->where('status', 'active');
                    });
            })
            ->orderByDesc('expiry_date')
            ->paginate(10, ['*'], 'expired_page')
            ->withQueryString();

        // Renewal history
        $renewalHistory = SubscriptionHistory::with([
                'company',
                'subscription',
                'previousPlan',
                'newPlan',
            ])
            ->where('action', 'renewed')
            ->latest()
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        return view('super-admin.subscriptions.renewals.index', compact(
            'totalRenewals',
            'upcomingRenewalsCount',
            'expiredSubscriptionsCount',
            'overduePaymentsCount',
            'upcomingRenewals',
            'expiredSubscriptions',
            'renewalHistory',
            'days'
        ));
    }
}