<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use Illuminate\Http\Request;

class BranchStockController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Show only branches belonging to the logged-in user's company.
        $branchesQuery = Branch::query()
            ->where('company_id', $user->company_id)
            ->where('is_active', true)
            ->orderBy('branch_name');

        // A branch-assigned user can only see their own branch.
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

        // Default to the assigned branch or the first available branch.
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
                        $productQuery->where('product_name', 'like', "%{$search}%")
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
}
