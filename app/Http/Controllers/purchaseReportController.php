<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseReportController extends Controller
{
    private function filters(Request $request): array
    {
        $user = auth()->user();

        abort_unless($user->company_id, 403, 'Company access required.');

        $data = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'branch_id' => ['nullable', 'integer'],
            'supplier_id' => ['nullable', 'integer'],
        ]);

        $fromDate = $data['from_date'] ?? now()->startOfMonth()->toDateString();
        $toDate = $data['to_date'] ?? now()->toDateString();

        $branches = Branch::where('company_id', $user->company_id)
            ->where('is_active', true)
            ->when($user->branch_id, fn ($q) => $q->where('id', $user->branch_id)
            )
            ->orderBy('branch_name')
            ->get();

        $suppliers = Supplier::where('company_id', $user->company_id)
            ->orderBy('supplier_name')
            ->get();

        if ($user->branch_id && isset($data['branch_id'])) {
            abort_unless(
                (int) $data['branch_id'] === (int) $user->branch_id,
                403
            );
        }

        $selectedBranchId = $user->branch_id
            ?: ($data['branch_id'] ?? null);

        if ($selectedBranchId) {
            abort_unless(
                $branches->contains('id', (int) $selectedBranchId),
                403
            );
        }

        if (! empty($data['supplier_id'])) {
            abort_unless(
                $suppliers->contains('id', (int) $data['supplier_id']),
                403
            );
        }

        return [
            'companyId' => (int) $user->company_id,
            'branches' => $branches,
            'suppliers' => $suppliers,
            'selectedBranchId' => $selectedBranchId,
            'selectedSupplierId' => $data['supplier_id'] ?? null,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ];
    }

    private function purchaseQuery(array $filters)
    {
        return Purchase::query()
            ->with([
                'supplier',
                'branch',
                'items.productVariant.product',
                'items.productVariant.size',
                'items.productVariant.colour',
            ])
            ->where('purchases.company_id', $filters['companyId'])
            ->where('purchases.status', '!=', 'draft')
            ->whereBetween('purchases.purchase_date', [
                $filters['fromDate'],
                $filters['toDate'],
            ])
            ->when($filters['selectedBranchId'], fn ($q, $id) => $q->where('purchases.branch_id', $id)
            )
            ->when($filters['selectedSupplierId'], fn ($q, $id) => $q->where('purchases.supplier_id', $id)
            );
    }

    private function returnQuery(array $filters)
    {
        return PurchaseReturn::query()
            ->with([
                'supplier',
                'branch',
                'purchase',
                'items.productVariant.product',
                'items.productVariant.size',
                'items.productVariant.colour',
            ])
            ->where('company_id', $filters['companyId'])
            ->whereBetween('return_date', [
                $filters['fromDate'],
                $filters['toDate'],
            ])
            ->when($filters['selectedBranchId'], fn ($q, $id) => $q->where('branch_id', $id)
            )
            ->when($filters['selectedSupplierId'], fn ($q, $id) => $q->where('supplier_id', $id)
            );
    }

    // 1. Purchase Register
    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $query = $this->purchaseQuery($filters);

        $summary = (clone $query)
            ->selectRaw('
                COUNT(*) as invoice_count,
                COALESCE(SUM(subtotal), 0) as subtotal,
                COALESCE(SUM(discount_amount), 0) as discount_amount,
                COALESCE(SUM(grand_total), 0) as purchase_total,
                COALESCE(SUM(paid_amount), 0) as paid_amount,
                COALESCE(SUM(balance_amount), 0) as balance_amount
            ')
            ->first()
->toArray();

        $purchases = (clone $query)
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $unitsPurchased = DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->where('purchases.company_id', $filters['companyId'])
            ->where('purchases.status', '!=', 'draft')
            ->whereBetween('purchases.purchase_date', [
                $filters['fromDate'],
                $filters['toDate'],
            ])
            ->when($filters['selectedBranchId'], fn ($q, $id) => $q->where('purchases.branch_id', $id)
            )
            ->when($filters['selectedSupplierId'], fn ($q, $id) => $q->where('purchases.supplier_id', $id)
            )
            ->sum('purchase_items.quantity');

        return view('reports.purchases.register', array_merge(
            $filters,
            compact('purchases', 'summary', 'unitsPurchased')
        ));
    }

    // 2. Supplier-wise Purchase

    // 2. Supplier-wise Purchase
    public function supplierWise(Request $request)
    {
        $filters = $this->filters($request);

        $baseQuery = $this->purchaseQuery($filters);

        $summary = (clone $baseQuery)
            ->selectRaw('
            COUNT(*) as invoice_count,
            COALESCE(SUM(purchases.grand_total), 0) as purchase_total,
            COALESCE(SUM(purchases.paid_amount), 0) as paid_amount,
            COALESCE(SUM(purchases.balance_amount), 0) as balance_amount
        ')
            ->first();

        $supplierPurchases = (clone $baseQuery)
            ->join('suppliers', 'suppliers.id', '=', 'purchases.supplier_id')
            ->select(
                'suppliers.id',
                'suppliers.supplier_code',
                'suppliers.supplier_name',
                'suppliers.phone'
            )
            ->selectRaw('COUNT(purchases.id) as invoice_count')
            ->selectRaw('COALESCE(SUM(purchases.grand_total), 0) as purchase_total')
            ->selectRaw('COALESCE(SUM(purchases.paid_amount), 0) as paid_amount')
            ->selectRaw('COALESCE(SUM(purchases.balance_amount), 0) as balance_amount')
            ->groupBy(
                'suppliers.id',
                'suppliers.supplier_code',
                'suppliers.supplier_name',
                'suppliers.phone'
            )
            ->orderByDesc('purchase_total')
            ->paginate(15)
            ->withQueryString();

        return view('reports.purchases.supplier-wise', array_merge(
            $filters,
            compact('supplierPurchases', 'summary')
        ));
    }

    // 3. Purchase Return
    public function returns(Request $request)
    {
        $filters = $this->filters($request);

        $query = $this->returnQuery($filters);

        $summary = (clone $query)
            ->selectRaw('
                COUNT(*) as return_count,
                COALESCE(SUM(subtotal), 0) as subtotal,
                COALESCE(SUM(discount_amount), 0) as discount_amount,
                COALESCE(SUM(total_amount), 0) as return_total
            ')
            ->first();

        $returns = (clone $query)
            ->latest('return_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('reports.purchases.returns', array_merge(
            $filters,
            compact('returns', 'summary')
        ));
    }

    // 4. Pending Supplier Payments
    public function pendingPayments(Request $request)
    {
        $filters = $this->filters($request);

        $query = $this->purchaseQuery($filters)
            ->where('balance_amount', '>', 0);

        $summary = (clone $query)
            ->selectRaw('
                COUNT(*) as pending_count,
                COALESCE(SUM(grand_total), 0) as purchase_total,
                COALESCE(SUM(paid_amount), 0) as paid_amount,
                COALESCE(SUM(balance_amount), 0) as pending_amount
            ')
            ->first();

        $overdueAmount = (clone $query)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->sum('balance_amount');

        $pendingPayments = (clone $query)
            ->with(['payments'])
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->latest('purchase_date')
            ->paginate(15)
            ->withQueryString();

        return view('reports.purchases.pending-payments', array_merge(
            $filters,
            compact(
                'pendingPayments',
                'summary',
                'overdueAmount'
            )
        ));
    }
}
