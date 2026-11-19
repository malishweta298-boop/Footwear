<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceSequence extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'document_type',
        'prefix',
        'financial_year',
        'last_number',
        'number_padding',
    ];

    protected function casts(): array
    {
        return [
            'last_number' => 'integer',
            'number_padding' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
