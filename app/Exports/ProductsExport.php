<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    private int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection(): Collection
    {
        $products = Product::with([
            'category',
            'brand',
            'unit',
            'variants.size',
            'variants.colour',
        ])
            ->where('company_id', $this->companyId)
            ->orderBy('product_name')
            ->get();

        $rows = collect();

        foreach ($products as $product) {
            foreach ($product->variants as $variant) {
                $rows->push([
                    'product_code' => $product->product_code,
                    'product_name' => $product->product_name,
                    'category_code' => $product->category?->category_code,
                    'brand_code' => $product->brand?->brand_code,
                    'unit_code' => $product->unit?->unit_code,
                    'model_number' => $product->model_number,
                    'gender' => $product->gender,
                    'shoe_type' => $product->shoe_type,
                    'material' => $product->material,
                    'description' => $product->description,
                    'purchase_price' => $variant->purchase_price,
                    'selling_price' => $variant->selling_price,
                    'wholesale_selling_price' => $product->wholesale_selling_price,
                    'mrp' => $variant->mrp,
                    'gst_rate' => $product->gst_rate,
                    'minimum_stock' => $product->minimum_stock,
                    'size_code' => $variant->size?->size_code,
                    'colour_code' => $variant->colour?->colour_code,
                    'sku' => $variant->sku,
                    'barcode' => $variant->barcode,
                    'is_active' => $product->is_active ? 1 : 0,
                ]);
            }
        }

        return $rows;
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
