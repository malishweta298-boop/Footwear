<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_if(! $companyId, 403, 'Company not assigned.');

        return (int) $companyId;
    }

    private function customerQuery()
    {
        return Customer::where('company_id', $this->companyId());
    }

    public function index(Request $request)
    {
        $customers = $this->customerQuery()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('customer_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('gst_number', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->when($request->filled('customer_type'), function ($query) use ($request) {
                $query->where('customer_type', $request->customer_type);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'nullable|string|max:50',
            'customer_name' => 'required|string|max:255',
            'customer_type' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'alternate_phone' => 'nullable|string|max:30',
            'gst_number' => 'nullable|string|max:30',
            'pan_number' => 'nullable|string|max:20',
            'billing_address' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:15',
            'credit_limit' => 'nullable|numeric|min:0',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['company_id'] = $this->companyId();
        $validated['customer_code'] = $validated['customer_code']
            ?: $this->generateCustomerCode();
        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $exists = $this->customerQuery()
            ->where('customer_code', $validated['customer_code'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors(['customer_code' => 'This customer code already exists.']);
        }

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer = $this->customerQuery()
            ->with(['sales', 'payments', 'ledgerEntries'])
            ->findOrFail($customer->id);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer = $this->customerQuery()->findOrFail($customer->id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer = $this->customerQuery()->findOrFail($customer->id);

        $validated = $request->validate([
            'customer_code' => 'required|string|max:50',
            'customer_name' => 'required|string|max:255',
            'customer_type' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'alternate_phone' => 'nullable|string|max:30',
            'gst_number' => 'nullable|string|max:30',
            'pan_number' => 'nullable|string|max:20',
            'billing_address' => 'nullable|string',
            'shipping_address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:15',
            'credit_limit' => 'nullable|numeric|min:0',
            'opening_balance' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $exists = $this->customerQuery()
            ->where('customer_code', $validated['customer_code'])
            ->where('id', '!=', $customer->id)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors(['customer_code' => 'This customer code already exists.']);
        }

        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer = $this->customerQuery()->findOrFail($customer->id);

        if (
            $customer->sales()->exists() ||
            $customer->payments()->exists() ||
            $customer->ledgerEntries()->exists()
        ) {
            return redirect()->route('customers.index')
                ->with('error', 'This customer has sales, payments or ledger records and cannot be deleted.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    private function generateCustomerCode(): string
    {
        do {
            $code = 'CUS-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while ($this->customerQuery()->where('customer_code', $code)->exists());

        return $code;
    }
}
