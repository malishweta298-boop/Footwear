<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'product_code',
            'product_name',
            'category_code',
            'brand_code',
            'unit_code',
            'model_number',
            'gender',
            'shoe_type',
            'material',
            'description',
            'purchase_price',
            'selling_price',
            'wholesale_selling_price',
            'mrp',
            'gst_rate',
            'minimum_stock',
            'size_code',
            'colour_code',
            'sku',
            'barcode',
            'is_active',
        ];
    }
}
