<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless($companyId, 403, 'Company access is required.');

        return (int) $companyId;
    }

    private function productQuery()
    {
        return Product::where('company_id', $this->companyId())
            ->with(['category', 'brand', 'unit', 'variants.size', 'variants.colour']);
    }

    private function formData(): array
    {
        $companyId = $this->companyId();

        return [
            'categories' => DB::table('categories')
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->orderBy('category_name')
                ->get(),

            'brands' => DB::table('brands')
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->orderBy('brand_name')
                ->get(),

            'sizes' => DB::table('sizes')
                ->where('company_id', $companyId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('size_name')
                ->get(),

            'colours' => DB::table('colours')
                ->where('company_id', $companyId)
                ->where('is_active', true)
                ->orderBy('colour_name')
                ->get(),

            'units' => DB::table('units')
                ->where('company_id', $companyId)
                ->where('is_active', true)
                ->orderBy('unit_name')
                ->get(),
        ];
    }

    public function index(Request $request)
    {
        $products = $this->productQuery()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', "%{$search}%")
                        ->orWhere('product_code', 'like', "%{$search}%")
                        ->orWhere('model_number', 'like', "%{$search}%")
                        ->orWhereHas('variants', function ($variantQuery) use ($search) {
                            $variantQuery->where('sku', 'like', "%{$search}%")
                                ->orWhere('barcode', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', $this->formData());
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'product_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'product_code')
                    ->where('company_id', $companyId),
            ],
            'model_number' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer'],
            'brand_id' => ['nullable', 'integer'],
            'unit_id' => ['required', 'integer'],
            'description' => ['nullable', 'string'],
            'gender' => ['nullable', Rule::in(['Men', 'Women', 'Kids', 'Unisex'])],
            'shoe_type' => ['nullable', Rule::in([
                'Shoes', 'Sandals', 'Slippers', 'Sports', 'Formal', 'School',
            ])],
            'material' => ['nullable', 'string', 'max:255'],
            'default_purchase_price' => ['required', 'numeric', 'min:0'],
            'default_selling_price' => ['required', 'numeric', 'min:0'],
            'wholesale_selling_price' => ['required', 'numeric', 'min:0'],
            'default_mrp' => ['required', 'numeric', 'min:0'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'has_variants' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size_id' => ['nullable', 'integer'],
            'variants.*.colour_id' => ['nullable', 'integer'],
            'variants.*.sku' => ['nullable', 'string', 'max:255', 'distinct'],
            'variants.*.barcode' => ['nullable', 'string', 'max:255', 'distinct'],
            'variants.*.purchase_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.selling_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.mrp' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->validateMasterRecords($data, $companyId);
        $this->validateVariantRecords($data['variants'], $companyId);

        $uploadedImage = null;

        try {
            if ($request->hasFile('image')) {
                $uploadedImage = cloudinary()->uploadApi()->upload(
                    $request->file('image')->getRealPath(),
                    [
                        'folder' => 'zap-footwear/products',
                        'resource_type' => 'image',
                    ]
                );
            }

            $imageUrl = $uploadedImage
                ? $uploadedImage['secure_url']
                : null;

            $publicId = $uploadedImage
                ? $uploadedImage['public_id']
                : null;

            DB::transaction(function () use (
                $data,
                $companyId,
                $imageUrl,
                $publicId
            ) {
                $product = Product::create([
                    'company_id' => $companyId,
                    'category_id' => $data['category_id'],
                    'brand_id' => $data['brand_id'] ?? null,
                    'unit_id' => $data['unit_id'],
                    'product_code' => trim($data['product_code']),
                    'model_number' => $data['model_number'] ?? null,
                    'product_name' => trim($data['product_name']),
                    'description' => $data['description'] ?? null,
                    'gender' => $data['gender'] ?? null,
                    'shoe_type' => $data['shoe_type'] ?? null,
                    'material' => $data['material'] ?? null,
                    'default_purchase_price' => $data['default_purchase_price'],
                    'default_selling_price' => $data['default_selling_price'],
                    'wholesale_selling_price' => $data['wholesale_selling_price'],
                    'default_mrp' => $data['default_mrp'],
                    'gst_rate' => $data['gst_rate'],
                    'minimum_stock' => $data['minimum_stock'],
                    'image' => $imageUrl,
                    'cloudinary_public_id' => $publicId,
                    'has_variants' => $data['has_variants'],
                    'is_active' => $data['is_active'],
                ]);

                foreach ($data['variants'] as $variantData) {
                    $size = !empty($variantData['size_id'])
                        ? DB::table('sizes')->where('id', $variantData['size_id'])->first()
                        : null;

                    $colour = !empty($variantData['colour_id'])
                        ? DB::table('colours')->where('id', $variantData['colour_id'])->first()
                        : null;

                    $sku = trim($variantData['sku'] ?? '');

                    if ($sku === '') {
                        $sku = $this->generateSku(
                            $data['product_code'],
                            $size?->size_code,
                            $colour?->colour_code
                        );
                    }

                    $barcode = trim($variantData['barcode'] ?? '');

                    if ($barcode === '') {
                        $barcode = $this->generateBarcode();
                    }

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size_id' => $variantData['size_id'] ?? null,
                        'colour_id' => $variantData['colour_id'] ?? null,
                        'sku' => $sku,
                        'barcode' => $barcode,
                        'purchase_price' => $variantData['purchase_price']
                            ?? $data['default_purchase_price'],
                        'selling_price' => $variantData['selling_price']
                            ?? $data['default_selling_price'],
                        'mrp' => $variantData['mrp']
                            ?? $data['default_mrp'],
                        'is_active' => true,
                    ]);
                }
            });

            return redirect()
                ->route('products.index')
                ->with('success', 'Product created successfully.');
        } catch (Throwable $e) {
            if ($publicId ?? false) {
                try {
                    cloudinary()->uploadApi()->destroy($publicId);
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Product could not be saved. Please check the entered details and try again.');
        }
    }

    private function validateMasterRecords(array $data, int $companyId): void
    {
        $category = DB::table('categories')
            ->where('id', $data['category_id'])
            ->where('company_id', $companyId)
            ->whereNull('deleted_at')
            ->first();

        if (!$category) {
            throw ValidationException::withMessages([
                'category_id' => 'Please select a valid category.',
            ]);
        }

        if (!empty($data['brand_id'])) {
            $brandExists = DB::table('brands')
                ->where('id', $data['brand_id'])
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->exists();

            if (!$brandExists) {
                throw ValidationException::withMessages([
                    'brand_id' => 'Please select a valid brand.',
                ]);
            }
        }

        $unitExists = DB::table('units')
            ->where('id', $data['unit_id'])
            ->where('company_id', $companyId)
            ->exists();

        if (!$unitExists) {
            throw ValidationException::withMessages([
                'unit_id' => 'Please select a valid unit.',
            ]);
        }

        if (!empty($category->parent_id)) {
            $parentExists = DB::table('categories')
                ->where('id', $category->parent_id)
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->exists();

            if (!$parentExists) {
                throw ValidationException::withMessages([
                    'category_id' => 'The selected subcategory is invalid.',
                ]);
            }
        }
    }

    private function validateVariantRecords(array $variants, int $companyId): void
    {
        foreach ($variants as $index => $variant) {
            foreach (['size_id' => 'sizes', 'colour_id' => 'colours'] as $field => $table) {
                if (empty($variant[$field])) {
                    continue;
                }

                $exists = DB::table($table)
                    ->where('id', $variant[$field])
                    ->where('company_id', $companyId)
                    ->where('is_active', true)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.{$field}" => 'The selected option is invalid.',
                    ]);
                }
            }

            if (!empty($variant['sku']) &&
                DB::table('product_variants')->where('sku', $variant['sku'])->exists()) {
                throw ValidationException::withMessages([
                    "variants.{$index}.sku" => 'This SKU is already in use.',
                ]);
            }

            if (!empty($variant['barcode']) &&
                DB::table('product_variants')->where('barcode', $variant['barcode'])->exists()) {
                throw ValidationException::withMessages([
                    "variants.{$index}.barcode" => 'This barcode is already in use.',
                ]);
            }
        }
    }

    private function generateSku(
        string $productCode,
        ?string $sizeCode,
        ?string $colourCode
    ): string {
        $base = Str::upper(Str::slug(
            $productCode . '-' . ($sizeCode ?: 'STD') . '-' . ($colourCode ?: 'STD'),
            '-'
        ));

        $sku = $base;
        $counter = 1;

        while (DB::table('product_variants')->where('sku', $sku)->exists()) {
            $sku = $base . '-' . $counter++;
        }

        return $sku;
    }

    private function generateBarcode(): string
    {
        do {
            $firstTwelve = '2' . str_pad(
                (string) random_int(0, 99999999999),
                11,
                '0',
                STR_PAD_LEFT
            );

            $sum = 0;

            for ($i = 0; $i < 12; $i++) {
                $sum += (int) $firstTwelve[$i] * ($i % 2 === 0 ? 1 : 3);
            }

            $checkDigit = (10 - ($sum % 10)) % 10;
            $barcode = $firstTwelve . $checkDigit;
        } while (DB::table('product_variants')->where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);

        $product->load(['category', 'brand', 'unit', 'variants.size', 'variants.colour']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        $product->load(['variants.size', 'variants.colour']);

        return view('products.edit', array_merge(
            $this->formData(),
            compact('product')
        ));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        return back()->with(
            'error',
            'Product editing will be enabled after the variant update form is connected.'
        );
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        DB::transaction(function () use ($product) {
            $product->variants()->delete();
            $product->delete();
        });

        if ($product->cloudinary_public_id) {
            try {
                cloudinary()->uploadApi()->destroy($product->cloudinary_public_id);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function authorizeProduct(Product $product): void
    {
        abort_unless(
            (int) $product->company_id === $this->companyId(),
            403,
            'You are not allowed to access this product.'
        );
    }
}
