<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\SupplierLedgerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupplierController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403, 'Company access is required.');

        return (int) $companyId;
    }

    private function supplierQuery()
    {
        return Supplier::where('company_id', $this->companyId());
    }

    public function index(Request $request)
    {
        $suppliers = $this->supplierQuery()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('supplier_code', 'like', "%{$search}%")
                        ->orWhere('supplier_name', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('gst_number', 'like', "%{$search}%");
                });
            })
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        // Normalize GSTIN and PAN before validation.
        $gstNumber = trim((string) $request->input('gst_number'));
        $panNumber = trim((string) $request->input('pan_number'));

        $request->merge([
            'gst_number' => $gstNumber === '' ? null : strtoupper($gstNumber),
            'pan_number' => $panNumber === '' ? null : strtoupper($panNumber),
        ]);

        $data = $request->validate([
            'supplier_code' => ['nullable', 'string', 'max:50'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],

            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{10,15}$/'],
            'alternate_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{10,15}$/'],

            'gst_number' => [
                'nullable',
                'string',
                'size:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/',
            ],

            'pan_number' => [
                'nullable',
                'string',
                'size:10',
                'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            ],

            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'digits:6'],

            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'opening_balance_type' => ['required', 'in:payable,receivable'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'supplier_name.required' => 'Please enter the supplier name.',
            'supplier_name.max' => 'Supplier name cannot exceed 255 characters.',
            'email.email' => 'Please enter a valid email address.',

            'phone.regex' => 'Please enter a valid phone number.',
            'alternate_phone.regex' => 'Please enter a valid alternate phone number.',

            'gst_number.size' => 'GSTIN must contain exactly 15 characters.',
            'gst_number.regex' => 'Please enter a valid GSTIN.',

            'pan_number.size' => 'PAN must contain exactly 10 characters.',
            'pan_number.regex' => 'Please enter a valid PAN number.',

            'pincode.digits' => 'PIN code must contain exactly 6 digits.',

            'opening_balance.numeric' => 'Opening balance must be a valid amount.',
            'opening_balance.min' => 'Opening balance cannot be negative.',
            'opening_balance_type.required' => 'Please select a balance type.',
            'opening_balance_type.in' => 'Please select a valid balance type.',
        ]);

        $data['company_id'] = $this->companyId();
        $data['supplier_code'] = $data['supplier_code'] ?: $this->generateSupplierCode();
        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $exists = $this->supplierQuery()
            ->where('supplier_code', $data['supplier_code'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors([
                    'supplier_code' => 'This supplier code already exists.',
                ]);
        }

       DB::transaction(function () use ($data) {
    $supplier = Supplier::create($data);

    app(SupplierLedgerService::class)
        ->syncOpeningBalance($supplier);
});

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

   
public function show(Supplier $supplier)
{
    $supplier = $this->supplierQuery()
        ->with([
            'purchases',
            'payments',
            'ledger' => function ($query) {
                $query->orderBy('transaction_date')
                    ->orderBy('id');
            },
        ])
        ->whereKey($supplier->id)
        ->firstOrFail();

    return view('suppliers.show', compact('supplier'));
}


    public function edit(Supplier $supplier)
    {
        $supplier = $this->supplierQuery()
            ->whereKey($supplier->id)
            ->firstOrFail();

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier = $this->supplierQuery()
            ->whereKey($supplier->id)
            ->firstOrFail();

        // Normalize GSTIN and PAN before validation.
        $gstNumber = trim((string) $request->input('gst_number'));
        $panNumber = trim((string) $request->input('pan_number'));

        $request->merge([
            'gst_number' => $gstNumber === '' ? null : strtoupper($gstNumber),
            'pan_number' => $panNumber === '' ? null : strtoupper($panNumber),
        ]);

        $data = $request->validate([
            'supplier_code' => ['required', 'string', 'max:50'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],

            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{10,15}$/'],
            'alternate_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9\s-]{10,15}$/'],

            'gst_number' => [
                'nullable',
                'string',
                'size:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/',
            ],

            'pan_number' => [
                'nullable',
                'string',
                'size:10',
                'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            ],

            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'digits:6'],

            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'opening_balance_type' => ['required', 'in:payable,receivable'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'supplier_code.required' => 'Please enter the supplier code.',
            'supplier_name.required' => 'Please enter the supplier name.',
            'supplier_name.max' => 'Supplier name cannot exceed 255 characters.',
            'email.email' => 'Please enter a valid email address.',

            'phone.regex' => 'Please enter a valid phone number.',
            'alternate_phone.regex' => 'Please enter a valid alternate phone number.',

            'gst_number.size' => 'GSTIN must contain exactly 15 characters.',
            'gst_number.regex' => 'Please enter a valid GSTIN.',

            'pan_number.size' => 'PAN must contain exactly 10 characters.',
            'pan_number.regex' => 'Please enter a valid PAN number.',

            'pincode.digits' => 'PIN code must contain exactly 6 digits.',

            'opening_balance.numeric' => 'Opening balance must be a valid amount.',
            'opening_balance.min' => 'Opening balance cannot be negative.',
            'opening_balance_type.required' => 'Please select a balance type.',
            'opening_balance_type.in' => 'Please select a valid balance type.',
        ]);

        $exists = $this->supplierQuery()
            ->where('supplier_code', $data['supplier_code'])
            ->where('id', '!=', $supplier->id)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors([
                    'supplier_code' => 'This supplier code already exists.',
                ]);
        }

        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

       DB::transaction(function () use ($supplier, $data) {
    $supplier->update($data);

    app(SupplierLedgerService::class)
        ->syncOpeningBalance($supplier);
});

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier = $this->supplierQuery()
            ->whereKey($supplier->id)
            ->firstOrFail();

     if (
    $supplier->purchases()->exists()
    || $supplier->payments()->exists()
    || $supplier->ledger()->exists()
) {
            return back()->with(
                'error',
                'This supplier has purchase or payment records and cannot be deleted.'
            );
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }

    private function generateSupplierCode(): string
    {
        do {
            $code = 'SUP-' . now()->format('ymd') . '-' . Str::upper(Str::random(4));
        } while ($this->supplierQuery()->where('supplier_code', $code)->exists());

        return $code;
    }
}
