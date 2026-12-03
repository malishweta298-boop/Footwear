<?php

namespace App\Services;

use App\Models\InvoiceSequence;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InvoiceNumberService
{
    public function generate(
        int $companyId,
        int $branchId,
        string $documentType,
        string $financialYear
    ): string {
        return DB::transaction(function () use (
            $companyId,
            $branchId,
            $documentType,
            $financialYear
        ) {
            $sequence = InvoiceSequence::query()
                ->where('company_id', $companyId)
                ->where('branch_id', $branchId)
                ->where('document_type', $documentType)
                ->where('financial_year', $financialYear)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                throw new RuntimeException(
                    "Invoice series not configured for {$documentType} ({$financialYear})."
                );
            }

            $sequence->last_number++;
            $sequence->save();

            $number = str_pad(
                (string) $sequence->last_number,
                $sequence->number_padding,
                '0',
                STR_PAD_LEFT
            );

            return ($sequence->prefix ?? '').$number;
        });
    }
}
