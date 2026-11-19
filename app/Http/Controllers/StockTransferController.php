<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class StockTransferController extends Controller
{
    private function branchesQuery()
    {
        $user = auth()->user();

        return Branch::query()
            ->where('company_id', $user->company_id);
    }

  
private function authorizeTransfer(StockTransfer $transfer, string $action): void
{
    $user = auth()->user();

    // Both branches must belong to the logged-in user's company.
    $allowed = $this->branchesQuery()
        ->whereIn('id', [
            $transfer->from_branch_id,
            $transfer->to_branch_id,
        ])
        ->count() === 2;

    abort_unless($allowed, 403);

    // Branch users can access only the permitted side of a transfer.
    if ($user->branch_id) {
        $allowedBranchIds = match ($action) {
            'source' => [(int) $transfer->from_branch_id],
            'destination' => [(int) $transfer->to_branch_id],
            'view' => [
                (int) $transfer->from_branch_id,
                (int) $transfer->to_branch_id,
            ],
            default => [],
        };

        abort_unless(
            in_array((int) $user->branch_id, $allowedBranchIds, true),
            403
        );
    }
}

    public function index()
    {
        $user = auth()->user();

        $transfers = StockTransfer::with([
            'fromBranch',
            'toBranch',
            'requestedBy',
            'approvedBy',
            'dispatchedBy',
            'receivedBy',
            'items',
        ])
            ->whereHas('fromBranch', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->whereHas('toBranch', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where(function ($branchQuery) use ($user) {
                    $branchQuery->where('from_branch_id', $user->branch_id)
                        ->orWhere('to_branch_id', $user->branch_id);
                });
            })
            ->latest()
            ->paginate(15);

        return view('inventory.transfers.index', compact('transfers'));
    }

    public function create()
    {
        $user = auth()->user();

        $branches = $this->branchesQuery()
            ->where('is_active', true)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        $destinationBranches = $this->branchesQuery()
            ->where('is_active', true)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', '!=', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        $variants = ProductVariant::with([
            'product',
            'size',
            'colour',
        ])
            ->where('is_active', true)
            ->whereHas('product', function ($query) use ($user) {
                $query->where('company_id', $user->company_id)
                    ->where('is_active', true);
            })
            ->orderBy('sku')
            ->get();

        return view('inventory.transfers.create', compact(
            'branches',
            'destinationBranches',
            'variants'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_branch_id' => ['required', 'integer'],
            'to_branch_id' => ['required', 'integer', 'different:from_branch_id'],
            'transfer_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer', 'distinct'],
            'items.*.requested_quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $fromBranch = $this->branchesQuery()
            ->where('is_active', true)
            ->findOrFail($validated['from_branch_id']);

        $toBranch = $this->branchesQuery()
            ->where('is_active', true)
            ->findOrFail($validated['to_branch_id']);

        if ($fromBranch->id === $toBranch->id) {
            throw ValidationException::withMessages([
                'to_branch_id' => 'Source and destination branches must be different.',
            ]);
        }

        if (auth()->user()->branch_id &&
            $fromBranch->id != auth()->user()->branch_id) {
            abort(403);
        }

        $variantIds = collect($validated['items'])
            ->pluck('product_variant_id')
            ->unique()
            ->values();

        $validCount = ProductVariant::query()
            ->whereIn('id', $variantIds)
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('company_id', auth()->user()->company_id)
                    ->where('is_active', true);
            })
            ->count();

        if ($validCount !== $variantIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'One or more selected product variants are invalid.',
            ]);
        }

        $transfer = DB::transaction(function () use (
            $validated,
            $fromBranch
        ) {
            $transfer = StockTransfer::create([
                'transfer_number' => $this->generateTransferNumber($fromBranch),
                'from_branch_id' => $fromBranch->id,
                'to_branch_id' => $validated['to_branch_id'],
                'transfer_date' => $validated['transfer_date'],
                'status' => 'draft',
                'remarks' => $validated['remarks'] ?? null,
                'requested_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                $variant = ProductVariant::findOrFail(
                    $item['product_variant_id']
                );

                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_variant_id' => $variant->id,
                    'requested_quantity' => $item['requested_quantity'],
                    'dispatched_quantity' => 0,
                    'received_quantity' => 0,
                    'unit_cost' => $variant->purchase_price ?? 0,
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            return $transfer;
        });

        return redirect()
            ->route('inventory.transfers.show', $transfer)
            ->with('success', 'Stock transfer request created successfully.');
    }

    public function show(StockTransfer $transfer)
    {
        $this->authorizeTransfer($transfer, 'view');

        $transfer->load([
            'fromBranch',
            'toBranch',
            'requestedBy',
            'approvedBy',
            'dispatchedBy',
            'receivedBy',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
        ]);

        return view('inventory.transfers.show', compact('transfer'));
    }

    public function approve(StockTransfer $transfer)
    {
        $this->authorizeTransfer($transfer, 'source');

        DB::transaction(function () use ($transfer) {
            $transfer = StockTransfer::whereKey($transfer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transfer->status !== 'draft') {
                throw ValidationException::withMessages([
                    'transfer' => 'Only draft transfers can be approved.',
                ]);
            }

            if (!$transfer->items()->exists()) {
                throw ValidationException::withMessages([
                    'transfer' => 'This transfer has no products.',
                ]);
            }

            $transfer->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return back()->with('success', 'Stock transfer approved successfully.');
    }

    public function dispatch(StockTransfer $transfer)
    {
        $this->authorizeTransfer($transfer, 'source');

        DB::transaction(function () use ($transfer) {
            $transfer = StockTransfer::whereKey($transfer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transfer->status !== 'approved') {
                throw ValidationException::withMessages([
                    'transfer' => 'Only approved transfers can be dispatched.',
                ]);
            }

            $items = StockTransferItem::where(
                'stock_transfer_id',
                $transfer->id
            )->get();

            foreach ($items as $item) {
                $stock = BranchStock::where('branch_id', $transfer->from_branch_id)
                    ->where('product_variant_id', $item->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {
                    throw ValidationException::withMessages([
                        'stock' => 'Insufficient source branch stock for variant ID '
                            . $item->product_variant_id,
                    ]);
                }

                $available = (float) $stock->quantity
                    - (float) $stock->reserved_quantity;

                $quantity = (float) $item->requested_quantity;

                if ($available < $quantity) {
                    throw ValidationException::withMessages([
                        'stock' => 'Insufficient available stock for variant ID '
                            . $item->product_variant_id,
                    ]);
                }

                $newBalance = round(
                    (float) $stock->quantity - $quantity,
                    3
                );

                $stock->update([
                    'quantity' => $newBalance,
                ]);

                $item->update([
                    'dispatched_quantity' => $quantity,
                ]);

                StockMovement::create([
                    'branch_id' => $transfer->from_branch_id,
                    'product_variant_id' => $item->product_variant_id,
                    'movement_type' => 'transfer_out',
                    'reference_type' => StockTransfer::class,
                    'reference_id' => $transfer->id,
                    'quantity_in' => 0,
                    'quantity_out' => $quantity,
                    'balance_after' => $newBalance,
                    'unit_cost' => $item->unit_cost,
                    'remarks' => 'Stock dispatched: ' . $transfer->transfer_number,
                    'created_by' => auth()->id(),
                ]);
            }

            $transfer->update([
                'status' => 'dispatched',
                'dispatched_by' => auth()->id(),
                'dispatched_at' => now(),
            ]);
        });

        return back()->with('success', 'Stock dispatched successfully.');
    }

    public function receive(Request $request, StockTransfer $transfer)
    {
        $this->authorizeTransfer($transfer, 'destination');

        $validated = $request->validate([
            'received_quantities' => ['required', 'array'],
            'received_quantities.*' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($transfer, $validated) {
            $transfer = StockTransfer::whereKey($transfer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($transfer->status, [
                'dispatched',
                'partially_received',
            ], true)) {
                throw ValidationException::withMessages([
                    'transfer' => 'This transfer is not available for receiving.',
                ]);
            }

            $items = StockTransferItem::where(
                'stock_transfer_id',
                $transfer->id
            )->lockForUpdate()->get();

            foreach ($items as $item) {
                $key = (string) $item->id;

                if (!array_key_exists($key, $validated['received_quantities'])) {
                    throw ValidationException::withMessages([
                        'received_quantities' => 'Enter a received quantity for every product.',
                    ]);
                }

                $oldReceived = (float) $item->received_quantity;
                $newReceived = (float) $validated['received_quantities'][$key];
                $dispatched = (float) $item->dispatched_quantity;

                if ($newReceived < $oldReceived || $newReceived > $dispatched) {
                    throw ValidationException::withMessages([
                        'received_quantities' => 'Received quantity must not be lower than the previous received quantity or higher than dispatched quantity.',
                    ]);
                }

                $difference = round($newReceived - $oldReceived, 3);

                if ($difference > 0) {
                    $stock = BranchStock::where('branch_id', $transfer->to_branch_id)
                        ->where('product_variant_id', $item->product_variant_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stock) {
                        $stock = BranchStock::create([
                            'branch_id' => $transfer->to_branch_id,
                            'product_variant_id' => $item->product_variant_id,
                            'quantity' => 0,
                            'reserved_quantity' => 0,
                            'minimum_stock' => 0,
                        ]);
                    }

                    $newBalance = round(
                        (float) $stock->quantity + $difference,
                        3
                    );

                    $stock->update([
                        'quantity' => $newBalance,
                    ]);

                    StockMovement::create([
                        'branch_id' => $transfer->to_branch_id,
                        'product_variant_id' => $item->product_variant_id,
                        'movement_type' => 'transfer_in',
                        'reference_type' => StockTransfer::class,
                        'reference_id' => $transfer->id,
                        'quantity_in' => $difference,
                        'quantity_out' => 0,
                        'balance_after' => $newBalance,
                        'unit_cost' => $item->unit_cost,
                        'remarks' => 'Stock received: ' . $transfer->transfer_number,
                        'created_by' => auth()->id(),
                    ]);
                }

                $item->update([
                    'received_quantity' => $newReceived,
                ]);
            }

            $allReceived = $items->every(function ($item) {
                $received = (float) $item->received_quantity;
                $dispatched = (float) $item->dispatched_quantity;

                return $received >= $dispatched;
            });

            $transfer->update([
                'status' => $allReceived ? 'received' : 'partially_received',
                'received_by' => auth()->id(),
                'received_at' => now(),
            ]);
        });

        return back()->with('success', 'Received stock quantities recorded successfully.');
    }

    private function generateTransferNumber(Branch $branch): string
    {
        do {
            $number = 'TRF-' . $branch->branch_code . '-'
                . now()->format('Ymd') . '-'
                . Str::upper(Str::random(5));
        } while (StockTransfer::where('transfer_number', $number)->exists());

        return $number;
    }
}
