<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CompanySubscription;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionPaymentController extends Controller
{
    // Payment Records
    public function index(Request $request)
    {
        $query = SubscriptionPayment::with([
            'subscription.company',
            'subscription.plan',
        ]);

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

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

    // Show payment entry form
    public function create()
    {
        $subscriptions = CompanySubscription::with([
            'company',
            'plan',
        ])->latest()->get();

        return view('super-admin.billing.payments.create', compact('subscriptions'));
    }

    // Save a new manual payment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_subscription_id' => ['required', 'integer'],
            'payment_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,bank_transfer,upi,cheque,other'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:5000'],
        ]);

        $subscription = CompanySubscription::findOrFail(
            $validated['company_subscription_id']
        );

        do {
            $reference = 'PAY-' . now()->format('Ymd') . '-'
                . strtoupper(Str::random(6));
        } while (
            SubscriptionPayment::where('payment_reference', $reference)->exists()
        );

        SubscriptionPayment::create([
            'company_subscription_id' => $subscription->id,
            'payment_reference' => $reference,
            'payment_date' => $validated['payment_date'] ?? null,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'] ?? null,
            'status' => 'pending',
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()
            ->route('super-admin.billing.payments.index')
            ->with('success', 'Payment recorded successfully and is awaiting verification.');
    }

    // Verify and complete a pending payment
    public function verify($id)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Only pending payments can be verified.');
        }

        $payment->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Payment verified and marked as completed.');
    }

    // Reject a pending payment
    public function reject(Request $request, $id)
    {
        $request->validate([
            'remarks' => ['nullable', 'string', 'max:5000'],
        ]);

        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Only pending payments can be rejected.');
        }

        $payment->update([
            'status' => 'failed',
            'remarks' => $request->filled('remarks')
                ? $request->remarks
                : $payment->remarks,
        ]);

        return back()->with('success', 'Payment rejected successfully.');
    }

    // Pending Payments
    public function pending(Request $request)
    {
        $query = SubscriptionPayment::with([
            'subscription.company',
            'subscription.plan',
        ])->where('status', 'pending');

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

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        $pendingPayments = SubscriptionPayment::where('status', 'pending')->count();
        $pendingAmount = SubscriptionPayment::where('status', 'pending')->sum('amount');

        return view('super-admin.billing.payments.pending', compact(
            'payments',
            'pendingPayments',
            'pendingAmount'
        ));
    }

    // Payment History: completed, failed and refunded transactions
    public function history(Request $request)
    {
        $query = SubscriptionPayment::with([
            'subscription.company',
            'subscription.plan',
        ])->whereIn('status', [
            'completed',
            'failed',
            'refunded',
        ]);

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        $completedPayments = SubscriptionPayment::where('status', 'completed')->count();
        $failedPayments = SubscriptionPayment::where('status', 'failed')->count();
        $refundedPayments = SubscriptionPayment::where('status', 'refunded')->count();

        $totalReceived = SubscriptionPayment::where('status', 'completed')
            ->sum('amount');

        return view('super-admin.billing.payments.history', compact(
            'payments',
            'completedPayments',
            'failedPayments',
            'refundedPayments',
            'totalReceived'
        ));
    }
}
