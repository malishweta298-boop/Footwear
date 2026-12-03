<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Services\SupplierLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403, 'Company access required.');

        return (int) $companyId;
    }

    private function branchQuery()
    {
        $user = auth()->user();

        return Branch::where('company_id', $this->companyId())
            ->where('is_active', true)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            });
    }

    private function purchaseQuery()
    {
        $user = auth()->user();

        return Purchase::with([
            'supplier',
            'branch',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
        ])
            ->where('company_id', $this->companyId())
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            });
    }

    private function formData(): array
    {
        $companyId = $this->companyId();

        return [
            'branches' => $this->branchQuery()
                ->orderBy('branch_name')
                ->get(),

            'suppliers' => Supplier::where('company_id', $companyId)
                ->where('is_active', true)
                ->orderBy('supplier_name')
                ->get(),

            'products' => Product::where('company_id', $companyId)
                ->where('is_active', true)
                ->with([
                    'variants' => function ($query) {
                        $query->where('is_active', true)
                            ->with(['size', 'colour']);
                    },
                    'category',
                    'brand',
                ])
                ->orderBy('product_name')
                ->get(),
        ];
    }

    public function index(Request $request)
    {
        $purchases = $this->purchaseQuery()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('purchase_number', 'like', "%{$search}%")
                        ->orWhere('supplier_invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($supplier) use ($search) {
                            $supplier->where('supplier_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->branch_id, fn ($q, $branchId) => $q->where('branch_id', $branchId))
            ->latest('purchase_date')
            ->paginate(15)
            ->withQueryString();

        return view('purchases.index', [
            'purchases' => $purchases,
            'branches' => $this->branchQuery()->get(),
        ]);
    }

    public function create()
    {
        return view('purchases.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer'],
            'supplier_id' => ['required', 'integer'],
            'supplier_invoice_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:purchase_date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'other_charges' => ['nullable', 'numeric', 'min:0'],
            'round_off' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $companyId = $this->companyId();

        abort_unless(
            $this->branchQuery()->whereKey($data['branch_id'])->exists(),
            403,
            'Invalid branch.'
        );

        abort_unless(
            Supplier::where('company_id', $companyId)
                ->whereKey($data['supplier_id'])
                ->where('is_active', true)
                ->exists(),
            422,
            'Invalid supplier.'
        );

        $variantIds = collect($data['items'])
            ->pluck('product_variant_id')
            ->unique();

        $variants = ProductVariant::with('product')
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->whereHas('product', function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->where('is_active', true);
            })
            ->get()
            ->keyBy('id');

        abort_if(
            $variants->count() !== $variantIds->count(),
            422,
            'One or more selected product variants are invalid.'
        );

        DB::transaction(function () use ($data, $companyId) {
            $subtotal = 0;
            $discountTotal = 0;
            $taxableTotal = 0;
            $cgstTotal = 0;
            $sgstTotal = 0;
            $igstTotal = 0;
            $preparedItems = [];

            foreach ($data['items'] as $item) {
                $quantity = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $discountPercentage = (float) ($item['discount_percentage'] ?? 0);
                $gstRate = (float) $item['gst_rate'];

                $gross = $quantity * $price;
                $discount = round($gross * $discountPercentage / 100, 2);
                $taxable = round($gross - $discount, 2);

                $branch = Branch::findOrFail($data['branch_id']);
                $supplier = Supplier::findOrFail($data['supplier_id']);

                $sameState = strcasecmp(
                    trim((string) $branch->state),
                    trim((string) $supplier->state)
                ) === 0;

                $tax = round($taxable * $gstRate / 100, 2);
                $cgst = $sameState ? round($tax / 2, 2) : 0;
                $sgst = $sameState ? $tax - $cgst : 0;
                $igst = $sameState ? 0 : $tax;

                $total = round($taxable + $tax, 2);

                $subtotal += $gross;
                $discountTotal += $discount;
                $taxableTotal += $taxable;
                $cgstTotal += $cgst;
                $sgstTotal += $sgst;
                $igstTotal += $igst;

                $preparedItems[] = [
                    'product_variant_id' => $item['product_variant_id'],
                    'quantity' => $quantity,
                    'received_quantity' => 0,
                    'unit_price' => $price,
                    'discount_percentage' => $discountPercentage,
                    'discount_amount' => $discount,
                    'taxable_amount' => $taxable,
                    'gst_rate' => $gstRate,
                    'cgst_amount' => $cgst,
                    'sgst_amount' => $sgst,
                    'igst_amount' => $igst,
                    'total_amount' => $total,
                ];
            }

            $otherCharges = (float) ($data['other_charges'] ?? 0);
            $roundOff = (float) ($data['round_off'] ?? 0);

            $grandTotal = round(
                $taxableTotal + $cgstTotal + $sgstTotal +
                $igstTotal + $otherCharges + $roundOff,
                2
            );

            $purchase = Purchase::create([
                'company_id' => $companyId,
                'branch_id' => $data['branch_id'],
                'supplier_id' => $data['supplier_id'],
                'purchase_number' => 'PUR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'supplier_invoice_number' => $data['supplier_invoice_number'] ?? null,
                'purchase_date' => $data['purchase_date'],
                'due_date' => $data['due_date'] ?? null,
                'status' => 'draft',
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'discount_amount' => $discountTotal,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'other_charges' => $otherCharges,
                'round_off' => $roundOff,
                'grand_total' => $grandTotal,
                'paid_amount' => 0,
                'balance_amount' => $grandTotal,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($preparedItems as $preparedItem) {
                $purchase->items()->create($preparedItem);
            }
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase saved as draft successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase = $this->purchaseQuery()
            ->whereKey($purchase->id)
            ->firstOrFail();

        $purchase->load(['payments.createdBy']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        $purchase = $this->purchaseQuery()
            ->whereKey($purchase->id)
            ->firstOrFail();

        abort_unless($purchase->status === 'draft', 403, 'Only draft purchases can be edited.');

        return view('purchases.edit', array_merge(
            $this->formData(),
            compact('purchase')
        ));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $purchase = $this->purchaseQuery()
            ->whereKey($purchase->id)
            ->firstOrFail();

        abort_unless($purchase->status === 'draft', 403);

        $data = $request->validate([
            'branch_id' => ['required', 'integer'],
            'supplier_id' => ['required', 'integer'],
            'supplier_invoice_number' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:purchase_date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'other_charges' => ['nullable', 'numeric', 'min:0'],
            'round_off' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        abort_unless(
            $this->branchQuery()->whereKey($data['branch_id'])->exists(),
            403
        );

        $companyId = $this->companyId();

        abort_unless(
            Supplier::where('company_id', $companyId)
                ->whereKey($data['supplier_id'])
                ->where('is_active', true)
                ->exists(),
            422
        );

        $variantIds = collect($data['items'])
            ->pluck('product_variant_id')
            ->unique();

        $variants = ProductVariant::with('product')
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->whereHas('product', fn ($q) => $q->where('company_id', $companyId)->where('is_active', true))
            ->get()
            ->keyBy('id');

        abort_if($variants->count() !== $variantIds->count(), 422);

        DB::transaction(function () use ($purchase, $data) {
            $purchase->items()->delete();

            $subtotal = $discountTotal = $taxableTotal = 0;
            $cgstTotal = $sgstTotal = $igstTotal = 0;

            $branch = Branch::findOrFail($data['branch_id']);
            $supplier = Supplier::findOrFail($data['supplier_id']);

            foreach ($data['items'] as $item) {
                $quantity = (float) $item['quantity'];
                $price = (float) $item['unit_price'];
                $discountPercentage = (float) ($item['discount_percentage'] ?? 0);
                $gstRate = (float) $item['gst_rate'];

                $gross = $quantity * $price;
                $discount = round($gross * $discountPercentage / 100, 2);
                $taxable = round($gross - $discount, 2);

                $sameState = strcasecmp(
                    trim((string) $branch->state),
                    trim((string) $supplier->state)
                ) === 0;

                $tax = round($taxable * $gstRate / 100, 2);
                $cgst = $sameState ? round($tax / 2, 2) : 0;
                $sgst = $sameState ? $tax - $cgst : 0;
                $igst = $sameState ? 0 : $tax;

                $total = round($taxable + $tax, 2);

                $subtotal += $gross;
                $discountTotal += $discount;
                $taxableTotal += $taxable;
                $cgstTotal += $cgst;
                $sgstTotal += $sgst;
                $igstTotal += $igst;

                $purchase->items()->create([
                    'product_variant_id' => $item['product_variant_id'],
                    'quantity' => $quantity,
                    'received_quantity' => 0,
                    'unit_price' => $price,
                    'discount_percentage' => $discountPercentage,
                    'discount_amount' => $discount,
                    'taxable_amount' => $taxable,
                    'gst_rate' => $gstRate,
                    'cgst_amount' => $cgst,
                    'sgst_amount' => $sgst,
                    'igst_amount' => $igst,
                    'total_amount' => $total,
                ]);
            }

            $otherCharges = (float) ($data['other_charges'] ?? 0);
            $roundOff = (float) ($data['round_off'] ?? 0);

            $grandTotal = round(
                $taxableTotal + $cgstTotal + $sgstTotal +
                $igstTotal + $otherCharges + $roundOff,
                2
            );

            $purchase->update([
                'branch_id' => $data['branch_id'],
                'supplier_id' => $data['supplier_id'],
                'supplier_invoice_number' => $data['supplier_invoice_number'] ?? null,
                'purchase_date' => $data['purchase_date'],
                'due_date' => $data['due_date'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discountTotal,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'other_charges' => $otherCharges,
                'round_off' => $roundOff,
                'grand_total' => $grandTotal,
                'balance_amount' => $grandTotal,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Draft purchase updated successfully.');
    }

    public function receive(Request $request, Purchase $purchase)
    {
        $purchase = $this->purchaseQuery()
            ->whereKey($purchase->id)
            ->firstOrFail();

        abort_unless(in_array($purchase->status, ['draft', 'partially_received']), 403);

        $data = $request->validate([
            'received' => ['required', 'array', 'min:1'],
            'received.*' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($purchase, $data) {
            $purchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            $receivedAny = false;

            foreach ($purchase->items as $item) {
                $newQuantity = (float) ($data['received'][$item->id] ?? 0);

                if ($newQuantity <= 0) {
                    continue;
                }

                $remaining = (float) $item->quantity - (float) $item->received_quantity;

                abort_if($newQuantity > $remaining, 422, 'Received quantity exceeds pending quantity.');

                $stock = BranchStock::where('branch_id', $purchase->branch_id)
                    ->where('product_variant_id', $item->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (! $stock) {
                    $stock = BranchStock::create([
                        'branch_id' => $purchase->branch_id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => 0,
                        'reserved_quantity' => 0,
                        'minimum_stock' => 0,
                    ]);
                }

                $stock->quantity = (float) $stock->quantity + $newQuantity;
                $stock->save();

                $item->received_quantity =
                    (float) $item->received_quantity + $newQuantity;
                $item->save();

                StockMovement::create([
                    'branch_id' => $purchase->branch_id,
                    'product_variant_id' => $item->product_variant_id,
                    'movement_type' => 'purchase',
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'quantity_in' => $newQuantity,
                    'quantity_out' => 0,
                    'balance_after' => $stock->quantity,
                    'unit_cost' => $item->unit_price,
                    'remarks' => 'Purchase ' . $purchase->purchase_number,
                    'created_by' => auth()->id(),
                ]);

                $receivedAny = true;
            }

            abort_unless($receivedAny, 422, 'Enter at least one received quantity.');

            $purchase->load('items');

            $allReceived = $purchase->items->every(
                fn ($item) => (float) $item->received_quantity >= (float) $item->quantity
            );

            $purchase->update([
                'status' => $allReceived ? 'received' : 'partially_received',
                'posted_by' => auth()->id(),
                'posted_at' => now(),
            ]);

            // Record the full purchase invoice in Supplier Ledger.
            // The same reference prevents duplicate entries on later partial receipts.

            $supplier = Supplier::where('company_id', $purchase->company_id)
                ->whereKey($purchase->supplier_id)
                ->firstOrFail();

            app(SupplierLedgerService::class)->post(
                supplier: $supplier,
                branchId: (int) $purchase->branch_id,
                referenceType: Purchase::class,
                referenceId: (int) $purchase->id,
                description: 'Purchase invoice ' . $purchase->purchase_number,
                transactionDate: $purchase->getRawOriginal('purchase_date'),
                debitAmount: (float) $purchase->grand_total,
                creditAmount: 0
            );
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Received quantities and branch stock updated successfully.');
    }

    public function payment(Request $request, Purchase $purchase)
    {
        $purchase = $this->purchaseQuery()
            ->whereKey($purchase->id)
            ->firstOrFail();

        abort_unless(
            $purchase->status !== 'draft',
            403,
            'Receive the purchase before recording payment.'
        );

        $data = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'transaction_reference' => ['nullable', 'string', 'max:150'],
            'remarks' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($purchase, $data) {
            $purchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            $balance = (float) $purchase->grand_total - (float) $purchase->paid_amount;

            abort_if(
                (float) $data['amount'] > $balance,
                422,
                'Payment exceeds the outstanding balance.'
            );

            $supplierPayment = SupplierPayment::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'branch_id' => $purchase->branch_id,
                'payment_number' => 'SP-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'payment_date' => $data['payment_date'],
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $paid = (float) $purchase->paid_amount + (float) $data['amount'];
            $remaining = max(0, (float) $purchase->grand_total - $paid);

            $purchase->update([
                'paid_amount' => $paid,
                'balance_amount' => $remaining,
                'payment_status' => $remaining <= 0 ? 'paid' : 'partial',
            ]);

            // Record supplier payment as a credit in Supplier Ledger.

            $supplier = Supplier::where('company_id', $purchase->company_id)
                ->whereKey($purchase->supplier_id)
                ->firstOrFail();

            app(SupplierLedgerService::class)->post(
                supplier: $supplier,
                branchId: (int) $purchase->branch_id,
                referenceType: SupplierPayment::class,
                referenceId: (int) $supplierPayment->id,
                description: 'Payment ' . $supplierPayment->payment_number,
                transactionDate: $data['payment_date'],
                debitAmount: 0,
                creditAmount: (float) $supplierPayment->amount
            );
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Supplier payment recorded successfully.');
    }
}