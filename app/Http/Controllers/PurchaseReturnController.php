<?php

namespace App\Http\Controllers;

use App\Models\BranchStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\SupplierLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseReturnController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function purchaseQuery()
    {
        $query = Purchase::where('company_id', $this->companyId());

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function returnQuery()
    {
        $query = PurchaseReturn::where('company_id', $this->companyId())
            ->with(['branch', 'supplier', 'purchase', 'createdBy', 'items.productVariant.product']);

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public function index()
    {
        $returns = $this->returnQuery()
            ->latest()
            ->paginate(15);

        return view('purchase-returns.index', compact('returns'));
    }

    public function create()
    {
        $purchases = $this->purchaseQuery()
            ->whereIn('status', ['received', 'partially_received'])
            ->with(['supplier', 'branch', 'items.productVariant.product'])
            ->latest()
            ->get();

        return view('purchase-returns.create', compact('purchases'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_id' => ['required', 'integer'],
            'return_date' => ['required', 'date'],
            'return_type' => ['required', 'in:refund,credit_note,replacement'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_item_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.reason' => ['nullable', 'string', 'max:500'],
        ]);

        $purchase = $this->purchaseQuery()
            ->with('items')
            ->findOrFail($validated['purchase_id']);

        $return = DB::transaction(function () use ($validated, $purchase) {
            $return = PurchaseReturn::create([
                'company_id' => $this->companyId(),
                'branch_id' => $purchase->branch_id,
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'return_number' => 'PR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'return_date' => $validated['return_date'],
                'return_type' => $validated['return_type'],
                'status' => 'draft',
                'reason' => $validated['reason'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $subtotal = 0;
            $discountTotal = 0;
            $cgstTotal = 0;
            $sgstTotal = 0;
            $igstTotal = 0;
            $total = 0;

            foreach ($validated['items'] as $row) {
                $purchaseItem = $purchase->items
                    ->firstWhere('id', $row['purchase_item_id']);

                if (! $purchaseItem) {
                    abort(422, 'Invalid purchase item selected.');
                }

                $previousReturns = PurchaseReturnItem::where(
                    'purchase_item_id',
                    $purchaseItem->id
                )->whereHas('purchaseReturn', function ($query) {
                    $query->where('status', 'completed');
                })->sum('quantity');

                $returnable = (float) $purchaseItem->received_quantity
                    - (float) $previousReturns;

                $quantity = (float) $row['quantity'];

                if ($quantity > $returnable) {
                    abort(422, 'Return quantity exceeds the received quantity available for return.');
                }

                $originalQuantity = max((float) $purchaseItem->quantity, 0.001);
                $factor = $quantity / $originalQuantity;

                $unitPrice = (float) $purchaseItem->unit_price;
                $discount = (float) $purchaseItem->discount_amount * $factor;
                $taxable = (float) $purchaseItem->taxable_amount * $factor;
                $cgst = (float) $purchaseItem->cgst_amount * $factor;
                $sgst = (float) $purchaseItem->sgst_amount * $factor;
                $igst = (float) $purchaseItem->igst_amount * $factor;
                $lineTotal = $taxable + $cgst + $sgst + $igst;

                PurchaseReturnItem::create([
                    'purchase_return_id' => $return->id,
                    'purchase_item_id' => $purchaseItem->id,
                    'product_variant_id' => $purchaseItem->product_variant_id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_amount' => $discount,
                    'taxable_amount' => $taxable,
                    'gst_rate' => $purchaseItem->gst_rate,
                    'cgst_amount' => $cgst,
                    'sgst_amount' => $sgst,
                    'igst_amount' => $igst,
                    'total_amount' => $lineTotal,
                    'reason' => $row['reason'] ?? null,
                ]);

                $subtotal += $quantity * $unitPrice;
                $discountTotal += $discount;
                $cgstTotal += $cgst;
                $sgstTotal += $sgst;
                $igstTotal += $igst;
                $total += $lineTotal;
            }

            $return->update([
                'subtotal' => $subtotal,
                'discount_amount' => $discountTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,
                'total_amount' => $total,
            ]);
            if (in_array($return->return_type, ['refund', 'credit_note'], true)) {
    $supplier = Supplier::where('company_id', $return->company_id)
        ->whereKey($return->supplier_id)
        ->firstOrFail();

    app(SupplierLedgerService::class)->post(
        supplier: $supplier,
        branchId: (int) $return->branch_id,
        referenceType: PurchaseReturn::class,
        referenceId: (int) $return->id,
        description: 'Purchase return ' . $return->return_number,
        transactionDate: $return->return_date->toDateString(),
        debitAmount: 0,
        creditAmount: (float) $return->total_amount
    );
}

            return $return;
        });

        return redirect()
            ->route('purchase-returns.show', $return)
            ->with('success', 'Purchase return draft created successfully.');
    }

    public function show(PurchaseReturn $purchaseReturn)
    {
        $return = $this->returnQuery()
            ->with([
                'items.purchaseItem',
                'items.productVariant.product',
                'processedBy',
            ])
            ->findOrFail($purchaseReturn->id);

        return view('purchase-returns.show', compact('return'));
    }

    public function complete(PurchaseReturn $purchaseReturn)
    {
        $this->returnQuery()->findOrFail($purchaseReturn->id);

        DB::transaction(function () use ($purchaseReturn) {
            $return = PurchaseReturn::whereKey($purchaseReturn->id)
                ->lockForUpdate()
                ->with('items')
                ->firstOrFail();

            if ($return->status !== 'draft') {
                abort(422, 'Only draft purchase returns can be completed.');
            }

            foreach ($return->items as $item) {
                $purchaseItem = PurchaseItem::whereKey($item->purchase_item_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $previousReturns = PurchaseReturnItem::where(
                    'purchase_item_id',
                    $purchaseItem->id
                )->whereHas('purchaseReturn', function ($query) use ($return) {
                    $query->where('status', 'completed')
                        ->where('id', '!=', $return->id);
                })->sum('quantity');

                $returnable = (float) $purchaseItem->received_quantity
                    - (float) $previousReturns;

                if ((float) $item->quantity > $returnable) {
                    abort(422, 'Return quantity is no longer available.');
                }

                $stock = BranchStock::where('branch_id', $return->branch_id)
                    ->where('product_variant_id', $item->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (! $stock) {
                    abort(422, 'Stock record not found for a returned product.');
                }

                $available = (float) $stock->quantity
                    - (float) $stock->reserved_quantity;

                if ($available < (float) $item->quantity) {
                    abort(422, 'Insufficient available stock to complete this return.');
                }

                $stock->decrement('quantity', $item->quantity);
                $balance = (float) $stock->fresh()->quantity;

                StockMovement::create([
                    'branch_id' => $return->branch_id,
                    'product_variant_id' => $item->product_variant_id,
                    'movement_type' => 'purchase_return',
                    'reference_type' => PurchaseReturn::class,
                    'reference_id' => $return->id,
                    'quantity_in' => 0,
                    'quantity_out' => $item->quantity,
                    'balance_after' => $balance,
                    'unit_cost' => $item->unit_price,
                    'remarks' => 'Purchase return '.$return->return_number,
                    'created_by' => auth()->id(),
                ]);
            }

            $return->update([
                'status' => 'completed',
                'processed_by' => auth()->id(),
                'processed_at' => now(),
            ]);
        });

        return redirect()
            ->route('purchase-returns.show', $purchaseReturn)
            ->with('success', 'Purchase return completed and stock updated successfully.');
    }
}
