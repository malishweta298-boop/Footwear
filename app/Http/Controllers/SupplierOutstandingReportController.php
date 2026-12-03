<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierOutstandingReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        abort_unless($user, 403);

        $companyId = $user->company_id;

        $filters = $request->validate([
            'branch_id' => ['nullable', 'integer'],
            'supplier_id' => ['nullable', 'integer'],
            'as_of_date' => ['nullable', 'date'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $selectedBranchId = $filters['branch_id'] ?? null;
        $selectedSupplierId = $filters['supplier_id'] ?? null;
        $asOfDate = $filters['as_of_date'] ?? now()->toDateString();
        $search = $filters['search'] ?? '';

        if ($user->branch_id) {
            $selectedBranchId = $user->branch_id;
        }

        $ledgerSummary = DB::table('supplier_ledger')
            ->selectRaw('
                supplier_id,
                SUM(debit_amount) as total_debit,
                SUM(credit_amount) as total_credit
            ')
            ->where('company_id', $companyId)
            ->whereDate('transaction_date', '<=', $asOfDate)
            ->when($selectedBranchId, function ($query) use ($selectedBranchId) {
                $query->where(function ($branchQuery) use ($selectedBranchId) {
                    $branchQuery->where('branch_id', $selectedBranchId)
                        ->orWhereNull('branch_id');
                });
            })
            ->groupBy('supplier_id');

        $supplierQuery = Supplier::query()
            ->where('suppliers.company_id', $companyId)
            ->leftJoinSub($ledgerSummary, 'ledger_summary', function ($join) {
                $join->on('suppliers.id', '=', 'ledger_summary.supplier_id');
            })
            ->select(
                'suppliers.id',
                'suppliers.supplier_name',
                'suppliers.supplier_code',
                'suppliers.phone'
            )
            ->selectRaw('COALESCE(ledger_summary.total_debit, 0) as total_debit')
            ->selectRaw('COALESCE(ledger_summary.total_credit, 0) as total_credit')
            ->selectRaw('
                COALESCE(ledger_summary.total_debit, 0)
                - COALESCE(ledger_summary.total_credit, 0) as outstanding
            ')
            ->whereRaw('
                ABS(
                    COALESCE(ledger_summary.total_debit, 0)
                    - COALESCE(ledger_summary.total_credit, 0)
                ) > 0.009
            ')
            ->when($selectedSupplierId, function ($query) use ($selectedSupplierId) {
                $query->where('suppliers.id', $selectedSupplierId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('suppliers.supplier_name', 'like', "%{$search}%")
                        ->orWhere('suppliers.supplier_code', 'like', "%{$search}%")
                        ->orWhere('suppliers.phone', 'like', "%{$search}%");
                });
            });

        $allRows = (clone $supplierQuery)->get();

        $totalDebit = $allRows->sum('total_debit');
        $totalCredit = $allRows->sum('total_credit');

        $payable = $allRows->where('outstanding', '>', 0)->sum('outstanding');

        $receivable = abs(
            $allRows->where('outstanding', '<', 0)->sum('outstanding')
        );

        $summary = [
            'supplier_count' => $allRows->count(),
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'payable' => $payable,
            'receivable' => $receivable,
            'net_outstanding' => $payable - $receivable,
        ];

        $suppliers = (clone $supplierQuery)
            ->orderBy('suppliers.supplier_name')
            ->paginate(15)
            ->withQueryString();

        $branches = Branch::where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        if ($user->branch_id) {
            $branches = $branches->where('id', $user->branch_id);
        }

        $suppliersList = Supplier::where('company_id', $companyId)
            ->orderBy('supplier_name')
            ->get(['id', 'supplier_name']);

        return view('reports.financial.supplier-outstanding', compact(
            'branches',
            'suppliersList',
            'suppliers',
            'summary',
            'selectedBranchId',
            'selectedSupplierId',
            'asOfDate',
            'search'
        ));
    }
}