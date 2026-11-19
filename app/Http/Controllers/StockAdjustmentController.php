<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\ProductVariant;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class StockAdjustmentController extends Controller
{
    private function branchesQuery()
    {
        $user = auth()->user();

        $query = Branch::query()
            ->where('company_id', $user->company_id);

        if ($user->branch_id) {
            $query->where('id', $user->branch_id);
        }

        return $query;
    }

    public function index()
    {
        $adjustments = StockAdjustment::with([
            'branch',
            'createdBy',
            'approvedBy',
        ])
            ->whereHas('branch', function ($query) {
                $query->where('company_id', auth()->user()->company_id);

                if (auth()->user()->branch_id) {
                    $query->where('id', auth()->user()->branch_id);
                }
            })
            ->latest()
            ->paginate(15);

        return view('inventory.adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $branches = $this->branchesQuery()
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        $variants = ProductVariant::with([
            'product',
            'size',
            'colour',
        ])
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('company_id', auth()->user()->company_id)
                    ->where('is_active', true);
            })
            ->orderBy('sku')
            ->get();

        return view('inventory.adjustments.create', compact(
            'branches',
            'variants'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'adjustment_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
            'remarks' => ['nullable', 'string', 'max:2000'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer', 'distinct'],
            'items.*.counted_quantity' => ['required', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $branch = $this->branchesQuery()
            ->where('is_active', true)
            ->findOrFail($validated['branch_id']);

        $variantIds = collect($validated['items'])
            ->pluck('product_variant_id')
            ->unique()
            ->values();

        $validVariantCount = ProductVariant::query()
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('company_id', auth()->user()->company_id)
                    ->where('is_active', true);
            })
            ->count();

        if ($validVariantCount !== $variantIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected product variants are invalid.',
            ]);
        }

        $adjustment = DB::transaction(function () use ($validated, $branch) {

            $adjustment = StockAdjustment::create([
                'branch_id' => $branch->id,
                'adjustment_number' => $this->generateAdjustmentNumber($branch),
                'adjustment_date' => $validated['adjustment_date'],
                'adjustment_type' => 'physical_count',
                'status' => 'draft',
                'reason' => $validated['reason'],
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {

                $variant = ProductVariant::findOrFail(
                    $item['product_variant_id']
                );

                $stock = BranchStock::where('branch_id', $branch->id)
                    ->where('product_variant_id', $variant->id)
                    ->first();

                $systemQuantity = (float) ($stock?->quantity ?? 0);
                $countedQuantity = (float) $item['counted_quantity'];

                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'product_variant_id' => $variant->id,
                    'system_quantity' => $systemQuantity,
                    'counted_quantity' => $countedQuantity,
                    'difference_quantity' => $countedQuantity - $systemQuantity,
                    'unit_cost' => $variant->purchase_price ?? 0,
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            return $adjustment;
        });

        return redirect()
            ->route('inventory.adjustments.show', $adjustment)
            ->with('success', 'Stock adjustment created successfully. It is waiting for approval.');
    }

    public function show(StockAdjustment $adjustment)
    {
        $this->authorizeAdjustment($adjustment);

        $adjustment->load([
            'branch',
            'createdBy',
            'approvedBy',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
        ]);

        return view('inventory.adjustments.show', compact('adjustment'));
    }

    public function approve(StockAdjustment $adjustment)
    {
        $this->authorizeAdjustment($adjustment);

        if ($adjustment->status !== 'draft') {
            return back()->with('error', 'Only draft adjustments can be approved.');
        }

        DB::transaction(function () use ($adjustment) {

            $adjustment = StockAdjustment::whereKey($adjustment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($adjustment->status !== 'draft') {
                throw ValidationException::withMessages([
                    'adjustment' => 'This adjustment has already been processed.',
                ]);
            }

            $items = StockAdjustmentItem::where(
                'stock_adjustment_id',
                $adjustment->id
            )->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'adjustment' => 'This adjustment has no items.',
                ]);
            }

            foreach ($items as $item) {

                $stock = BranchStock::where('branch_id', $adjustment->branch_id)
                    ->where('product_variant_id', $item->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {
                    $stock = BranchStock::create([
                        'branch_id' => $adjustment->branch_id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => 0,
                        'reserved_quantity' => 0,
                        'minimum_stock' => 0,
                    ]);
                }

                $oldQuantity = (float) $stock->quantity;
                $newQuantity = (float) $item->counted_quantity;
                $reservedQuantity = (float) $stock->reserved_quantity;

                if ($newQuantity < $reservedQuantity) {
                    throw ValidationException::withMessages([
                        'adjustment' => 'Counted stock cannot be lower than reserved stock for variant ID ' . $item->product_variant_id . '.',
                    ]);
                }

                $difference = $newQuantity - $oldQuantity;

                $stock->update([
                    'quantity' => $newQuantity,
                ]);

                if (abs($difference) > 0.0001) {
                    StockMovement::create([
                        'branch_id' => $adjustment->branch_id,
                        'product_variant_id' => $item->product_variant_id,
                        'movement_type' => $difference > 0
                            ? 'adjustment_in'
                            : 'adjustment_out',
                        'reference_type' => StockAdjustment::class,
                        'reference_id' => $adjustment->id,
                        'quantity_in' => max($difference, 0),
                        'quantity_out' => max(-$difference, 0),
                        'balance_after' => $newQuantity,
                        'unit_cost' => $item->unit_cost,
                        'remarks' => 'Approved stock adjustment: ' . $adjustment->adjustment_number,
                        'created_by' => auth()->id(),
                    ]);
                }

                $item->update([
                    'system_quantity' => $oldQuantity,
                    'difference_quantity' => $difference,
                ]);
            }

            $adjustment->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('inventory.adjustments.show', $adjustment)
            ->with('success', 'Stock adjustment approved and branch stock updated successfully.');
    }

    private function authorizeAdjustment(StockAdjustment $adjustment): void
    {
        $allowed = $this->branchesQuery()
            ->whereKey($adjustment->branch_id)
            ->exists();

        abort_unless($allowed, 403);
    }

    private function generateAdjustmentNumber(Branch $branch): string
    {
        do {
            $number = 'ADJ-' . $branch->branch_code . '-'
                . now()->format('Ymd') . '-'
                . Str::upper(Str::random(5));
        } while (StockAdjustment::where('adjustment_number', $number)->exists());

        return $number;
    }
}
