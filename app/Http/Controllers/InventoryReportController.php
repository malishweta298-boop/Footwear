<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryReportController extends Controller
{
    /**
     * STOCK SUMMARY
     */
    public function stockSummary(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'stock_status' => ['nullable', 'in:all,low,out'],
        ]);

        $branches = DB::table('branches')
            ->where('company_id', $user->company_id)
            ->whereNull('deleted_at')
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        if (
            $user->branch_id &&
            isset($validated['branch_id']) &&
            (int) $validated['branch_id'] !== (int) $user->branch_id
        ) {
            abort(403, 'You are not allowed to view another branch inventory.');
        }

        $selectedBranchId = $user->branch_id
            ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless($branches->contains('id', (int) $selectedBranchId), 403);
        }

        $batchCosts = DB::table('stock_batches')
            ->where('status', 'active')
            ->where('remaining_quantity', '>', 0)
            ->groupBy('branch_id', 'product_variant_id')
            ->select('branch_id', 'product_variant_id')
            ->selectRaw('
                SUM(remaining_quantity) as batch_quantity,
                SUM(remaining_quantity * unit_cost) as batch_value,
                SUM(remaining_quantity * unit_cost)
                    / NULLIF(SUM(remaining_quantity), 0) as average_cost
            ');

        $makeQuery = function () use ($user, $selectedBranchId, $batchCosts) {
            return DB::table('branch_stocks as bs')
                ->join('branches as br', 'br.id', '=', 'bs.branch_id')
                ->join('product_variants as pv', 'pv.id', '=', 'bs.product_variant_id')
                ->join('products as p', 'p.id', '=', 'pv.product_id')
                ->leftJoin('sizes as sz', 'sz.id', '=', 'pv.size_id')
                ->leftJoin('colours as co', 'co.id', '=', 'pv.colour_id')
                ->leftJoin('brands as bd', 'bd.id', '=', 'p.brand_id')
                ->leftJoinSub(clone $batchCosts, 'bc', function ($join) {
                    $join->on('bc.branch_id', '=', 'bs.branch_id')
                        ->on('bc.product_variant_id', '=', 'bs.product_variant_id');
                })
                ->where('br.company_id', $user->company_id)
                ->where('p.company_id', $user->company_id)
                ->whereNull('br.deleted_at')
                ->whereNull('p.deleted_at')
                ->whereNull('pv.deleted_at')
                ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                    $query->where('bs.branch_id', $selectedBranchId);
                });
        };

        $summary = $makeQuery()
            ->selectRaw('
                COUNT(*) as variant_count,
                COALESCE(SUM(bs.quantity), 0) as physical_quantity,
                COALESCE(SUM(bs.reserved_quantity), 0) as reserved_quantity,
                COALESCE(SUM(bs.quantity - bs.reserved_quantity), 0) as available_quantity,

                COALESCE(SUM(
                    CASE WHEN bs.quantity - bs.reserved_quantity <= 0
                    THEN 1 ELSE 0 END
                ), 0) as out_of_stock_count,

                COALESCE(SUM(
                    CASE
                        WHEN bs.quantity - bs.reserved_quantity > 0
                         AND bs.quantity - bs.reserved_quantity <= bs.minimum_stock
                        THEN 1 ELSE 0
                    END
                ), 0) as low_stock_count,

                COALESCE(SUM(
                    CASE WHEN bc.average_cost IS NOT NULL
                    THEN bs.quantity * bc.average_cost ELSE 0 END
                ), 0) as stock_value,

                COALESCE(SUM(
                    CASE WHEN bc.average_cost IS NULL THEN 1 ELSE 0 END
                ), 0) as unvalued_count
            ')
            ->first();

        $stockQuery = $makeQuery()
            ->select([
                'bs.branch_id',
                'bs.quantity',
                'bs.reserved_quantity',
                'bs.minimum_stock',
                'br.branch_name',
                'p.product_name',
                'p.product_code',
                'bd.brand_name',
                'pv.sku',
                'pv.barcode',
                'sz.size_name',
                'co.colour_name',
            ])
            ->selectRaw('
                (bs.quantity - bs.reserved_quantity) as available_quantity,
                bc.batch_quantity,
                bc.average_cost,
                CASE
                    WHEN bc.average_cost IS NOT NULL
                    THEN bs.quantity * bc.average_cost
                    ELSE NULL
                END as stock_value
            ');

        $stockStatus = $validated['stock_status'] ?? 'all';

        if ($stockStatus === 'low') {
            $stockQuery->whereRaw('
                bs.quantity - bs.reserved_quantity > 0
                AND bs.quantity - bs.reserved_quantity <= bs.minimum_stock
            ');
        } elseif ($stockStatus === 'out') {
            $stockQuery->whereRaw('bs.quantity - bs.reserved_quantity <= 0');
        }

        $printStockItems = (clone $stockQuery)
            ->orderBy('br.branch_name')
            ->orderBy('p.product_name')
            ->orderBy('sz.sort_order')
            ->get();

        $stockItems = $stockQuery
            ->orderBy('br.branch_name')
            ->orderBy('p.product_name')
            ->orderBy('sz.sort_order')
            ->paginate(20)
            ->withQueryString();

        return view('reports.inventory.stock-summary', compact(
            'branches',
            'selectedBranchId',
            'stockStatus',
            'summary',
            'stockItems',
            'printStockItems'
        ));
    }

    /**
     * STOCK DISTRIBUTION
     */
    public function stockDistribution(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'view' => ['nullable', 'in:size,colour'],
        ]);

        $branches = DB::table('branches')
            ->where('company_id', $user->company_id)
            ->whereNull('deleted_at')
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        if (
            $user->branch_id &&
            isset($validated['branch_id']) &&
            (int) $validated['branch_id'] !== (int) $user->branch_id
        ) {
            abort(403, 'You are not allowed to view another branch inventory.');
        }

        $selectedBranchId = $user->branch_id
            ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless($branches->contains('id', (int) $selectedBranchId), 403);
        }

        $makeQuery = function () use ($user, $selectedBranchId) {
            return DB::table('branch_stocks as bs')
                ->join('branches as br', 'br.id', '=', 'bs.branch_id')
                ->join('product_variants as pv', 'pv.id', '=', 'bs.product_variant_id')
                ->join('products as p', 'p.id', '=', 'pv.product_id')
                ->leftJoin('sizes as sz', function ($join) use ($user) {
                    $join->on('sz.id', '=', 'pv.size_id')
                        ->where('sz.company_id', '=', $user->company_id);
                })
                ->leftJoin('colours as co', function ($join) use ($user) {
                    $join->on('co.id', '=', 'pv.colour_id')
                        ->where('co.company_id', '=', $user->company_id);
                })
                ->where('br.company_id', $user->company_id)
                ->where('p.company_id', $user->company_id)
                ->whereNull('br.deleted_at')
                ->whereNull('p.deleted_at')
                ->whereNull('pv.deleted_at')
                ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                    $query->where('bs.branch_id', $selectedBranchId);
                });
        };

        $totals = $makeQuery()
            ->selectRaw('
                COALESCE(SUM(bs.quantity), 0) as physical_quantity,
                COALESCE(SUM(bs.reserved_quantity), 0) as reserved_quantity,
                COALESCE(SUM(bs.quantity - bs.reserved_quantity), 0) as available_quantity,
                COUNT(DISTINCT pv.id) as variant_count
            ')
            ->first();

        $sizeRows = $makeQuery()
            ->selectRaw("
                COALESCE(sz.size_name, 'Unassigned') as distribution_name,
                COUNT(DISTINCT pv.id) as variant_count,
                COUNT(DISTINCT bs.branch_id) as branch_count,
                COALESCE(SUM(bs.quantity), 0) as physical_quantity,
                COALESCE(SUM(bs.reserved_quantity), 0) as reserved_quantity,
                COALESCE(SUM(bs.quantity - bs.reserved_quantity), 0) as available_quantity
            ")
            ->groupBy('sz.id', 'sz.size_name', 'sz.sort_order')
            ->orderByRaw('sz.sort_order IS NULL')
            ->orderBy('sz.sort_order')
            ->orderBy('sz.size_name')
            ->get();

        $colourRows = $makeQuery()
            ->selectRaw("
                COALESCE(co.colour_name, 'Unassigned') as distribution_name,
                co.hex_code,
                COUNT(DISTINCT pv.id) as variant_count,
                COUNT(DISTINCT bs.branch_id) as branch_count,
                COALESCE(SUM(bs.quantity), 0) as physical_quantity,
                COALESCE(SUM(bs.reserved_quantity), 0) as reserved_quantity,
                COALESCE(SUM(bs.quantity - bs.reserved_quantity), 0) as available_quantity
            ")
            ->groupBy('co.id', 'co.colour_name', 'co.hex_code')
            ->orderBy('co.colour_name')
            ->get();

        $activeTab = $validated['view'] ?? 'size';

        return view('reports.inventory.stock-distribution', compact(
            'branches',
            'selectedBranchId',
            'totals',
            'sizeRows',
            'colourRows',
            'activeTab'
        ));
    }

    /**
     * STOCK EXCEPTIONS
     */
    public function stockExceptions(Request $request)
    {
        $user = auth()->user();

        abort_unless($user && $user->company_id, 403);

        $validated = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'tab' => ['nullable', 'in:low,out,damaged'],
        ]);

        $branches = DB::table('branches')
            ->where('company_id', $user->company_id)
            ->whereNull('deleted_at')
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        if (
            $user->branch_id &&
            isset($validated['branch_id']) &&
            (int) $validated['branch_id'] !== (int) $user->branch_id
        ) {
            abort(403, 'You are not allowed to view another branch inventory.');
        }

        $selectedBranchId = $user->branch_id
            ?: ($validated['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless($branches->contains('id', (int) $selectedBranchId), 403);
        }

        $makeQuery = function () use ($user, $selectedBranchId) {
            return DB::table('branch_stocks as bs')
                ->join('branches as br', 'br.id', '=', 'bs.branch_id')
                ->join('product_variants as pv', 'pv.id', '=', 'bs.product_variant_id')
                ->join('products as p', 'p.id', '=', 'pv.product_id')
                ->leftJoin('sizes as sz', function ($join) use ($user) {
                    $join->on('sz.id', '=', 'pv.size_id')
                        ->where('sz.company_id', '=', $user->company_id);
                })
                ->leftJoin('colours as co', function ($join) use ($user) {
                    $join->on('co.id', '=', 'pv.colour_id')
                        ->where('co.company_id', '=', $user->company_id);
                })
                ->where('br.company_id', $user->company_id)
                ->where('p.company_id', $user->company_id)
                ->whereNull('br.deleted_at')
                ->whereNull('p.deleted_at')
                ->whereNull('pv.deleted_at')
                ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                    $query->where('bs.branch_id', $selectedBranchId);
                });
        };

        $totals = $makeQuery()
            ->selectRaw('
                COUNT(*) as variant_count,
                COALESCE(SUM(
                    CASE
                        WHEN bs.quantity - bs.reserved_quantity > 0
                         AND bs.quantity - bs.reserved_quantity <= bs.minimum_stock
                        THEN 1 ELSE 0
                    END
                ), 0) as low_stock_count,
                COALESCE(SUM(
                    CASE
                        WHEN bs.quantity - bs.reserved_quantity <= 0
                        THEN 1 ELSE 0
                    END
                ), 0) as out_of_stock_count
            ')
            ->first();

        $activeTab = $validated['tab'] ?? 'low';

        $stockQuery = $makeQuery()
            ->select([
                'bs.branch_id',
                'bs.quantity',
                'bs.reserved_quantity',
                'bs.minimum_stock',
                'br.branch_name',
                'p.product_name',
                'p.product_code',
                'pv.sku',
                'pv.barcode',
                'sz.size_name',
                'co.colour_name',
            ])
            ->selectRaw('(bs.quantity - bs.reserved_quantity) as available_quantity');

        if ($activeTab === 'low') {
            $stockQuery->whereRaw('
                bs.quantity - bs.reserved_quantity > 0
                AND bs.quantity - bs.reserved_quantity <= bs.minimum_stock
            ');
        } elseif ($activeTab === 'out') {
            $stockQuery->whereRaw('bs.quantity - bs.reserved_quantity <= 0');
        }

        if ($activeTab === 'damaged') {
            $stockItems = collect();
            $printStockItems = collect();
        } else {
            $printStockItems = (clone $stockQuery)
                ->orderBy('br.branch_name')
                ->orderBy('p.product_name')
                ->orderBy('sz.sort_order')
                ->get();

            $stockItems = $stockQuery
                ->orderBy('br.branch_name')
                ->orderBy('p.product_name')
                ->orderBy('sz.sort_order')
                ->paginate(20)
                ->withQueryString();
        }

        return view('reports.inventory.stock-exceptions', compact(
            'branches',
            'selectedBranchId',
            'activeTab',
            'totals',
            'stockItems',
            'printStockItems'
        ));
    }
}
