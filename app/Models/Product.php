<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'category_id',
        'brand_id',
        'unit_id',
        'hsn_code_id',
        'product_code',
        'model_number',
        'product_name',
        'description',
        'gender',
        'shoe_type',
        'material',
        'default_purchase_price',
        'default_selling_price',
        'wholesale_selling_price',
        'default_mrp',
        'gst_rate',
        'minimum_stock',
        'image',
        'cloudinary_public_id',
        'has_variants',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_purchase_price' => 'decimal:2',
            'default_selling_price' => 'decimal:2',
            'wholesale_selling_price' => 'decimal:2',
            'default_mrp' => 'decimal:2',
            'gst_rate' => 'decimal:2',
            'minimum_stock' => 'integer',
            'has_variants' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function hsnCode(): BelongsTo
    {
        return $this->belongsTo(HsnCode::class, 'hsn_code_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
