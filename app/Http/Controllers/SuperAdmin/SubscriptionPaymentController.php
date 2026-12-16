<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;

class SubscriptionPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = SubscriptionPayment::with([
            'subscription.company',
            'subscription.plan',
        ]);

        // Search payment reference, transaction ID and company.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhere('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('subscription.company', function ($companyQuery) use ($search) {
                        $companyQuery->where('company_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by payment status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method.
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by payment date.
        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        // Overall payment statistics.
        $totalPayments = SubscriptionPayment::count();

        $pendingPayments = SubscriptionPayment::where('status', 'pending')->count();

        $completedPayments = SubscriptionPayment::where('status', 'completed')->count();

        $totalReceived = SubscriptionPayment::where('status', 'completed')
            ->sum('amount');

        return view('super-admin.billing.payments.index', compact(
            'payments',
            'totalPayments',
            'pendingPayments',
            'completedPayments',
            'totalReceived'
        ));
    }
}
