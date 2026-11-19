<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Get active branches belonging to the logged-in user's company.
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
        $movementType = $request->input('movement_type', '');

        $movements = StockMovement::query()
            ->with([
                'branch',
                'productVariant.product',
                'productVariant.size',
                'productVariant.colour',
                'createdBy',
            ])
            ->whereHas('branch', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);

                if ($user->branch_id) {
                    $query->where('id', $user->branch_id);
                }
            })
            ->when($selectedBranch, function ($query) use ($selectedBranch) {
                $query->where('branch_id', $selectedBranch->id);
            })
            ->when(!$selectedBranch, function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($movementQuery) use ($search) {
                    $movementQuery
                        ->where('remarks', 'like', "%{$search}%")
                        ->orWhere('reference_type', 'like', "%{$search}%")
                        ->orWhereHas('productVariant', function ($variantQuery) use ($search) {
                            $variantQuery
                                ->where('sku', 'like', "%{$search}%")
                                ->orWhere('barcode', 'like', "%{$search}%")
                                ->orWhereHas('product', function ($productQuery) use ($search) {
                                    $productQuery
                                        ->where('product_name', 'like', "%{$search}%")
                                        ->orWhere('product_code', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->when($movementType !== '', function ($query) use ($movementType) {
                $query->where('movement_type', $movementType);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $movementTypes = StockMovement::query()
            ->whereHas('branch', function ($query) use ($user) {
                $query->where('company_id', $user->company_id);

                if ($user->branch_id) {
                    $query->where('id', $user->branch_id);
                }
            })
            ->when($selectedBranch, function ($query) use ($selectedBranch) {
                $query->where('branch_id', $selectedBranch->id);
            })
            ->distinct()
            ->orderBy('movement_type')
            ->pluck('movement_type');

        return view('inventory.movements.index', compact(
            'branches',
            'selectedBranch',
            'movements',
            'movementTypes',
            'search',
            'movementType'
        ));
    }
}
