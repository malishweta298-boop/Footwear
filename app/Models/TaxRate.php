<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxRate extends Model
{
    protected $table = 'tax_rates';

    protected $fillable = [
        'company_id',
        'tax_name',
        'tax_code',
        'tax_type',
        'tax_percentage',
        'cgst_percentage',
        'sgst_percentage',
        'igst_percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tax_percentage' => 'decimal:2',
            'cgst_percentage' => 'decimal:2',
            'sgst_percentage' => 'decimal:2',
            'igst_percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
