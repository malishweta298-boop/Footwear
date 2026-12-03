<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Colour;
use App\Models\Product;
use App\Models\Size;
use App\Models\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToCollection, WithHeadingRow
{
    private int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function collection(Collection $rows)
    {
        $products = [];
        $seenSkus = [];
        $seenBarcodes = [];

        foreach ($rows as $index => $row) {

            $data = $row->toArray();

            if (empty($data['product_code']) && empty($data['product_name'])) {
                continue;
            }

            /*
             * Convert Excel codes to strings.
             * This handles numeric values read from Excel.
             */
            $stringFields = [
                'product_code',
                'category_code',
                'unit_code',
                'brand_code',
                'model_number',
                'size_code',
                'colour_code',
                'sku',
                'barcode',
                'gender',
                'shoe_type',
                'material',
                'description',
            ];

            foreach ($stringFields as $field) {
                if (isset($data[$field]) && is_scalar($data[$field])) {
                    $data[$field] = trim((string) $data[$field]);
                }
            }

            /*
             * Convert empty optional values to null.
             */
            $optionalFields = [
                'brand_code',
                'model_number',
                'gender',
                'shoe_type',
                'material',
                'description',
                'wholesale_selling_price',
                'mrp',
                'minimum_stock',
                'size_code',
                'colour_code',
                'barcode',
            ];

            foreach ($optionalFields as $field) {
                if (($data[$field] ?? null) === '') {
                    $data[$field] = null;
                }
            }

            /*
             * Normalize product status.
             */
            $status = strtolower(trim((string) ($data['is_active'] ?? '1')));

            $data['is_active'] = match ($status) {
                'yes', 'true', '1' => 1,
                'no', 'false', '0' => 0,
                default => $data['is_active'] ?? 1,
            };

            /*
             * Validate Excel row.
             */
            $validator = Validator::make($data, [
                'product_code' => 'required|string|max:100',
                'product_name' => 'required|string|max:255',
                'category_code' => 'required|string|max:100',
                'unit_code' => 'required|string|max:50',
                'brand_code' => 'nullable|string|max:100',
                'model_number' => 'nullable|string|max:100',

                // Accept the values supplied by the Excel file.
                'gender' => 'nullable|string|max:50',
                'shoe_type' => 'nullable|string|max:100',

                'material' => 'nullable|string|max:255',
                'description' => 'nullable|string',

                'purchase_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'wholesale_selling_price' => 'nullable|numeric|min:0',
                'mrp' => 'nullable|numeric|min:0',
                'gst_rate' => 'required|numeric|min:0|max:100',
                'minimum_stock' => 'nullable|integer|min:0',

                'size_code' => 'nullable|string|max:50',
                'colour_code' => 'nullable|string|max:50',

                'sku' => 'required|string|max:100',

                // Barcode is optional because it can be generated.
                'barcode' => 'nullable|string|max:100',

                'is_active' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).': '.
                        implode(', ', $validator->errors()->all()),
                ]);
            }

            $data = $validator->validated();

            /*
             * Find company-specific master records.
             */
            $category = Category::where('company_id', $this->companyId)
                ->where('category_code', $data['category_code'])
                ->first();

            $unit = Unit::where('company_id', $this->companyId)
                ->where('unit_code', $data['unit_code'])
                ->first();

            $brand = ! empty($data['brand_code'])
                ? Brand::where('company_id', $this->companyId)
                    ->where('brand_code', $data['brand_code'])
                    ->first()
                : null;

            $size = ! empty($data['size_code'])
                ? Size::where('company_id', $this->companyId)
                    ->where('size_code', $data['size_code'])
                    ->first()
                : null;

            $colour = ! empty($data['colour_code'])
                ? Colour::where('company_id', $this->companyId)
                    ->where('colour_code', $data['colour_code'])
                    ->first()
                : null;

            if (
                ! $category ||
                ! $unit ||
                (! empty($data['brand_code']) && ! $brand) ||
                (! empty($data['size_code']) && ! $size) ||
                (! empty($data['colour_code']) && ! $colour)
            ) {
                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).
                        ': Category, unit, brand, size or colour code was not found.',
                ]);
            }

            /*
             * Check SKU uniqueness.
             */
            $sku = $data['sku'];

            if (isset($seenSkus[$sku])) {
                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).
                        ': Duplicate SKU in the Excel file: '.$sku,
                ]);
            }

            if (
                DB::table('product_variants')
                    ->where('sku', $sku)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).
                        ': SKU already exists: '.$sku,
                ]);
            }

            $seenSkus[$sku] = true;

            /*
             * Generate barcode automatically when blank.
             */
            $barcode = $data['barcode'] ?? null;

            if (empty($barcode)) {
                $barcode = $this->generateUniqueBarcode($seenBarcodes);
            } else {

                if (isset($seenBarcodes[$barcode])) {
                    throw ValidationException::withMessages([
                        'excel' => 'Excel row '.($index + 2).
                            ': Duplicate barcode in the Excel file: '.$barcode,
                    ]);
                }

                if (
                    DB::table('product_variants')
                        ->where('barcode', $barcode)
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        'excel' => 'Excel row '.($index + 2).
                            ': Barcode already exists: '.$barcode,
                    ]);
                }
            }

            $seenBarcodes[$barcode] = true;

            /*
             * Prepare product master details.
             */
            $productCode = $data['product_code'];

            $master = [
                'product_name' => $data['product_name'],
                'category_id' => $category->id,
                'brand_id' => $brand?->id,
                'unit_id' => $unit->id,
                'model_number' => $data['model_number'] ?? null,
                'gender' => $data['gender'] ?? null,
                'shoe_type' => $data['shoe_type'] ?? null,
                'material' => $data['material'] ?? null,
                'description' => $data['description'] ?? null,
                'wholesale_selling_price' => $data['wholesale_selling_price'] ?? 0,
                'gst_rate' => $data['gst_rate'],
                'minimum_stock' => $data['minimum_stock'] ?? 0,
                'is_active' => (bool) $data['is_active'],
            ];

            if (! isset($products[$productCode])) {

                if (
                    Product::where('company_id', $this->companyId)
                        ->where('product_code', $productCode)
                        ->exists()
                ) {
                    throw ValidationException::withMessages([
                        'excel' => 'Excel row '.($index + 2).
                            ': Product code already exists: '.$productCode,
                    ]);
                }

                $products[$productCode] = [
                    'master' => $master,
                    'variants' => [],
                    'combinations' => [],
                ];

            } elseif ($products[$productCode]['master'] !== $master) {

                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).
                        ': Product details must be the same for every row with product code '.
                        $productCode.'.',
                ]);
            }

            /*
             * Check duplicate size and colour combinations.
             */
            $combination = ($size?->id ?? 'null').'|'.($colour?->id ?? 'null');

            if (isset($products[$productCode]['combinations'][$combination])) {
                throw ValidationException::withMessages([
                    'excel' => 'Excel row '.($index + 2).
                        ': Duplicate size and colour combination for product '.
                        $productCode.'.',
                ]);
            }

            $products[$productCode]['combinations'][$combination] = true;

            /*
             * Store variant details.
             */
            $products[$productCode]['variants'][] = [
                'size_id' => $size?->id,
                'colour_id' => $colour?->id,
                'sku' => $sku,
                'barcode' => $barcode,
                'purchase_price' => $data['purchase_price'],
                'selling_price' => $data['selling_price'],
                'mrp' => $data['mrp'] ?? 0,
                'is_active' => (bool) $data['is_active'],
            ];
        }

        /*
         * Create products and variants inside one transaction.
         */
        DB::transaction(function () use ($products) {

            foreach ($products as $productCode => $productData) {

                $master = $productData['master'];

                $product = Product::create([
                    'company_id' => $this->companyId,
                    'product_code' => $productCode,
                    'product_name' => $master['product_name'],
                    'category_id' => $master['category_id'],
                    'brand_id' => $master['brand_id'],
                    'unit_id' => $master['unit_id'],
                    'model_number' => $master['model_number'],
                    'gender' => $master['gender'],
                    'shoe_type' => $master['shoe_type'],
                    'material' => $master['material'],
                    'description' => $master['description'],
                    'default_purchase_price' => $productData['variants'][0]['purchase_price'],
                    'default_selling_price' => $productData['variants'][0]['selling_price'],
                    'wholesale_selling_price' => $master['wholesale_selling_price'],
                    'default_mrp' => $productData['variants'][0]['mrp'],
                    'gst_rate' => $master['gst_rate'],
                    'minimum_stock' => $master['minimum_stock'],
                    'has_variants' => true,
                    'is_active' => $master['is_active'],
                ]);

                foreach ($productData['variants'] as $variant) {
                    $product->variants()->create($variant);
                }
            }
        });
    }

    /**
     * Generate a unique numeric EAN-13 barcode.
     */
    private function generateUniqueBarcode(array $seenBarcodes): string
    {
        do {
            $base = (string) random_int(100000000000, 999999999999);

            $sum = 0;

            for ($i = 0; $i < 12; $i++) {
                $digit = (int) $base[$i];

                $sum += ($i % 2 === 0)
                    ? $digit
                    : $digit * 3;
            }

            $checkDigit = (10 - ($sum % 10)) % 10;

            $barcode = $base.$checkDigit;

            $exists = isset($seenBarcodes[$barcode]) ||
                DB::table('product_variants')
                    ->where('barcode', $barcode)
                    ->exists();

        } while ($exists);

        return $barcode;
    }
}
