<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BranchStockController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $branchesQuery = Branch::query()
            ->where('company_id', $user->company_id)
            ->where('is_active', true)
            ->orderBy('branch_name');

        if ($user->branch_id) {
            $branchesQuery->where('id', $user->branch_id);
        }

        $branches = $branchesQuery->get([
            'id',
            'branch_name',
            'branch_code',
        ]);

        $requestedBranchId = $request->input('branch_id');

        $selectedBranch = $branches->firstWhere(
            'id',
            (int) $requestedBranchId
        );

        if (!$selectedBranch) {
            $selectedBranch = $branches->first();
        }

        $search = trim($request->input('search', ''));

        $stocks = BranchStock::query()
            ->with([
                'productVariant.product',
                'productVariant.size',
                'productVariant.colour',
            ])
            ->when($selectedBranch, function ($query) use ($selectedBranch) {
                $query->where('branch_id', $selectedBranch->id);
            })
            ->when(!$selectedBranch, function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('productVariant', function ($variantQuery) use ($search) {
                    $variantQuery->where(function ($variantSearch) use ($search) {
                        $variantSearch
                            ->where('sku', 'like', "%{$search}%")
                            ->orWhere('barcode', 'like', "%{$search}%");
                    })
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery
                            ->where('product_name', 'like', "%{$search}%")
                            ->orWhere('product_code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('size', function ($sizeQuery) use ($search) {
                        $sizeQuery->where('size_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('colour', function ($colourQuery) use ($search) {
                        $colourQuery->where('colour_name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('inventory.stock.index', compact(
            'branches',
            'selectedBranch',
            'stocks',
            'search'
        ));
    }

    public function updateStock(Request $request, BranchStock $stock)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:add,remove,correct'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = auth()->user();

        $requiredPermission = match ($validated['action']) {
            'add' => 'INVENTORY_ADD_STOCK',
            'remove' => 'INVENTORY_REMOVE_STOCK',
            'correct' => 'INVENTORY_CORRECT_STOCK',
        };

        if (!$user->hasPermission($requiredPermission)) {
            abort(403, 'You do not have permission to perform this stock action.');
        }

        if (
            $validated['action'] !== 'correct'
            && (float) $validated['quantity'] <= 0
        ) {
            return back()
                ->withErrors(['quantity' => 'Enter a quantity greater than zero.'])
                ->withInput();
        }

        $changed = DB::transaction(function () use ($stock, $validated, $user) {
            $lockedStock = BranchStock::query()
                ->whereKey($stock->id)
                ->whereHas('branch', function ($query) use ($user) {
                    $query->where('company_id', $user->company_id);

                    if ($user->branch_id) {
                        $query->where('id', $user->branch_id);
                    }
                })
                ->lockForUpdate()
                ->firstOrFail();

            $oldQuantity = (float) $lockedStock->quantity;
            $enteredQuantity = round((float) $validated['quantity'], 3);

            if ($validated['action'] === 'add') {
                $newQuantity = $oldQuantity + $enteredQuantity;
                $description = 'Manual stock addition';
            } elseif ($validated['action'] === 'remove') {
                $newQuantity = $oldQuantity - $enteredQuantity;
                $description = 'Manual stock removal';
            } else {
                $newQuantity = $enteredQuantity;
                $description = 'Manual stock correction';
            }

            $newQuantity = round($newQuantity, 3);

            if ($newQuantity < (float) $lockedStock->reserved_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock cannot be lower than the reserved quantity.',
                ]);
            }

            $difference = round($newQuantity - $oldQuantity, 3);

            if (abs($difference) < 0.001) {
                return false;
            }

            $lockedStock->quantity = $newQuantity;
            $lockedStock->save();

            StockMovement::create([
                'branch_id' => $lockedStock->branch_id,
                'product_variant_id' => $lockedStock->product_variant_id,
                'movement_type' => $difference > 0 ? 'adjustment_in' : 'adjustment_out',
                'reference_type' => 'manual_stock_update',
                'reference_id' => null,
                'quantity_in' => $difference > 0 ? $difference : 0,
                'quantity_out' => $difference < 0 ? abs($difference) : 0,
                'balance_after' => $newQuantity,
                'unit_cost' => 0,
                'remarks' => $description . (
                    !empty($validated['remarks'])
                        ? ': ' . $validated['remarks']
                        : ''
                ),
                'created_by' => $user->id,
            ]);

            return true;
        });

        return back()->with(
            'success',
            $changed
                ? 'Stock updated successfully.'
                : 'Stock quantity is unchanged.'
        );
    }

    public function updateMinimumStock(Request $request, BranchStock $stock)
    {
        $validated = $request->validate([
            'minimum_stock' => ['required', 'numeric', 'min:0', 'max:999999999'],
        ]);

        $user = auth()->user();

        $lockedStock = BranchStock::query()
            ->whereKey($stock->id)
            ->whereHas('branch', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);

                if ($user->branch_id) {
                    $query->where('id', $user->branch_id);
                }
            })
            ->firstOrFail();

        $lockedStock->minimum_stock = round((float) $validated['minimum_stock'], 3);
        $lockedStock->save();

        return back()->with('success', 'Minimum stock level updated successfully.');
    }
}
