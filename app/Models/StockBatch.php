<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBatch extends Model
{
    protected $fillable = [
        'branch_id',
        'product_variant_id',
        'batch_number',
        'purchase_date',
        'manufacturing_date',
        'expiry_date',
        'received_quantity',
        'remaining_quantity',
        'unit_cost',
        'reference_type',
        'reference_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'manufacturing_date' => 'date',
            'expiry_date' => 'date',
            'received_quantity' => 'decimal:3',
            'remaining_quantity' => 'decimal:3',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}

