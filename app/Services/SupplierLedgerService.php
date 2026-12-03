<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Supplier;
use App\Models\SupplierLedger;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SupplierLedgerService
{
    /**
     * Post or update a supplier ledger transaction.
     *
     * Debit  = increases payable.
     * Credit = decreases payable.
     */
    public function post(
        Supplier $supplier,
        ?int $branchId,
        string $referenceType,
        int $referenceId,
        string $description,
        string $transactionDate,
        float $debitAmount = 0,
        float $creditAmount = 0
    ): SupplierLedger {

        if ($debitAmount < 0 || $creditAmount < 0) {
            throw new InvalidArgumentException(
                'Ledger amounts cannot be negative.'
            );
        }

        if ($debitAmount > 0 && $creditAmount > 0) {
            throw new InvalidArgumentException(
                'A ledger entry cannot have both debit and credit amounts.'
            );
        }

        return DB::transaction(function () use (
            $supplier,
            $branchId,
            $referenceType,
            $referenceId,
            $description,
            $transactionDate,
            $debitAmount,
            $creditAmount
        ) {
            $lockedSupplier = Supplier::where('company_id', $supplier->company_id)
                ->whereKey($supplier->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($branchId !== null) {
                $branchExists = Branch::where('company_id', $lockedSupplier->company_id)
                    ->whereKey($branchId)
                    ->exists();

                abort_unless($branchExists, 422, 'Invalid supplier ledger branch.');
            }

            $entry = SupplierLedger::updateOrCreate(
                [
                    'company_id' => $lockedSupplier->company_id,
                    'supplier_id' => $lockedSupplier->id,
                    'branch_id' => $branchId,
                    'reference_type' => $referenceType,
                    'reference_id' => $referenceId,
                ],
                [
                    'transaction_date' => $transactionDate,
                    'description' => $description,
                    'debit_amount' => number_format($debitAmount, 2, '.', ''),
                    'credit_amount' => number_format($creditAmount, 2, '.', ''),
                    'created_by' => auth()->id(),
                ]
            );

            $this->recalculateBalance($lockedSupplier);

            return $entry->fresh();
        });
    }

    /**
     * Synchronize the supplier's company-level opening balance.
     */
    public function syncOpeningBalance(Supplier $supplier): void
    {
        DB::transaction(function () use ($supplier) {
            $lockedSupplier = Supplier::where('company_id', $supplier->company_id)
                ->whereKey($supplier->id)
                ->lockForUpdate()
                ->firstOrFail();

            $amount = (float) $lockedSupplier->opening_balance;

            $query = SupplierLedger::where('company_id', $lockedSupplier->company_id)
                ->where('supplier_id', $lockedSupplier->id)
                ->whereNull('branch_id')
                ->where('reference_type', 'opening_balance')
                ->where('reference_id', $lockedSupplier->id);

            if ($amount <= 0) {
                $query->delete();

                $this->recalculateBalance($lockedSupplier);

                return;
            }

            $debit = $lockedSupplier->opening_balance_type === 'payable'
                ? $amount
                : 0;

            $credit = $lockedSupplier->opening_balance_type === 'receivable'
                ? $amount
                : 0;

           SupplierLedger::updateOrCreate([
    'company_id' => $lockedSupplier->company_id,
    'supplier_id' => $lockedSupplier->id,
    'branch_id' => null,
    'reference_type' => 'opening_balance',
    'reference_id' => $lockedSupplier->id,
], [
                
                    'transaction_date' => $lockedSupplier->created_at->toDateString(),
                    'description' => 'Supplier opening balance',
                    'debit_amount' => number_format($debit, 2, '.', ''),
                    'credit_amount' => number_format($credit, 2, '.', ''),
                    'created_by' => auth()->id(),
                ]
            );

            $this->recalculateBalance($lockedSupplier);
        });
    }

    /**
     * Recalculate running balance across all branches
     * for this supplier and company.
     */
    public function recalculateBalance(Supplier $supplier): void
    {
        $entries = SupplierLedger::where('company_id', $supplier->company_id)
            ->where('supplier_id', $supplier->id)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $balanceInPaise = 0;

        foreach ($entries as $entry) {
            $debitInPaise = (int) round(
                (float) $entry->debit_amount * 100
            );

            $creditInPaise = (int) round(
                (float) $entry->credit_amount * 100
            );

            $balanceInPaise += $debitInPaise - $creditInPaise;

            $entry->update([
                'balance' => number_format(
                    $balanceInPaise / 100,
                    2,
                    '.',
                    ''
                ),
            ]);
        }
    }
}
