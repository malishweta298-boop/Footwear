<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Exports\ProductsTemplateExport;
use App\Imports\ProductsImport;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\BranchStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Maatwebsite\Excel\Facades\Excel;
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

'hsnCodes' => \App\Models\HsnCode::with('taxRate')
    ->where('company_id', $companyId)
    ->where('is_active', true)
    ->whereHas('taxRate')
    ->orderBy('hsn_code')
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
    $publicId = null;

    try {
        $compressedPath = null;

        if ($request->hasFile('image')) {
            $compressedPath = $this->compressProductImage(
                $request->file('image')
            );

            try {
                $uploadedImage = cloudinary()->uploadApi()->upload(
                    $compressedPath,
                    [
                        'folder' => 'zap-footwear/products',
                        'resource_type' => 'image',
                    ]
                );
            } finally {
                if ($compressedPath && file_exists($compressedPath)) {
                    unlink($compressedPath);
                }
            }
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

            // Get all active branches belonging to this company.
            $branches = Branch::query()
                ->where('company_id', $companyId)
                ->where('is_active', true)
                ->get(['id']);

            foreach ($data['variants'] as $variantData) {
                $size = !empty($variantData['size_id'])
                    ? DB::table('sizes')
                        ->where('id', $variantData['size_id'])
                        ->first()
                    : null;

                $colour = !empty($variantData['colour_id'])
                    ? DB::table('colours')
                        ->where('id', $variantData['colour_id'])
                        ->first()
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
    if (!auth()->user()->hasPermission('BARCODE_MANAGEMENT_GENERATE')) {
        abort(403, 'You do not have permission to generate barcodes.');
    }

    $barcode = $this->generateBarcode();
}

                $variant = ProductVariant::create([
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

                // Initialize zero stock for this variant in every active branch.
                foreach ($branches as $branch) {
                    BranchStock::firstOrCreate(
                        [
                            'branch_id' => $branch->id,
                            'product_variant_id' => $variant->id,
                        ],
                        [
                            'quantity' => 0,
                            'reserved_quantity' => 0,
                            'minimum_stock' => $data['minimum_stock'],
                            'maximum_stock' => null,
                        ]
                    );
                }
            }
        });

        $product = Product::where('company_id', $companyId)
            ->where('product_code', trim($data['product_code']))
            ->first();

        if ($product) {
            app(ActivityLogger::class)->log(
                'Products',
                'Created',
                'Product '.$product->product_name.
                ' ('.$product->product_code.') created with '.
                count($data['variants']).' variant(s).',
                $product
            );
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');

    } catch (Throwable $e) {
        if ($publicId) {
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

        if (! $category) {
            throw ValidationException::withMessages([
                'category_id' => 'Please select a valid category.',
            ]);
        }

        if (! empty($data['brand_id'])) {
            $brandExists = DB::table('brands')
                ->where('id', $data['brand_id'])
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->exists();

            if (! $brandExists) {
                throw ValidationException::withMessages([
                    'brand_id' => 'Please select a valid brand.',
                ]);
            }
        }

        $unitExists = DB::table('units')
            ->where('id', $data['unit_id'])
            ->where('company_id', $companyId)
            ->exists();

        if (! $unitExists) {
            throw ValidationException::withMessages([
                'unit_id' => 'Please select a valid unit.',
            ]);
        }

        if (! empty($category->parent_id)) {
            $parentExists = DB::table('categories')
                ->where('id', $category->parent_id)
                ->where('company_id', $companyId)
                ->whereNull('deleted_at')
                ->exists();

            if (! $parentExists) {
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

                if (! $exists) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.{$field}" => 'The selected option is invalid.',
                    ]);
                }
            }

            if (! empty($variant['sku']) &&
                DB::table('product_variants')->where('sku', $variant['sku'])->exists()) {
                throw ValidationException::withMessages([
                    "variants.{$index}.sku" => 'This SKU is already in use.',
                ]);
            }

            if (! empty($variant['barcode']) &&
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
            $productCode.'-'.($sizeCode ?: 'STD').'-'.($colourCode ?: 'STD'),
            '-'
        ));

        $sku = $base;
        $counter = 1;

        while (DB::table('product_variants')->where('sku', $sku)->exists()) {
            $sku = $base.'-'.$counter++;
        }

        return $sku;
    }

    private function generateBarcode(): string
    {
        do {
            $firstTwelve = '2'.str_pad(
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
            $barcode = $firstTwelve.$checkDigit;
        } while (DB::table('product_variants')->where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);

        $product->load([
            'category',
            'brand',
            'unit',
            'variants.size',
            'variants.colour',
            'variants.branchStocks.branch',
        ]);

        $companyId = $this->companyId();
        $variantIds = $product->variants->pluck('id');

        $salesHistory = SaleItem::query()
            ->whereIn('product_variant_id', $variantIds)
            ->whereHas('sale', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with([
                'sale.branch',
                'productVariant.size',
                'productVariant.colour',
            ])
            ->latest()
            ->get();

        $purchaseHistory = PurchaseItem::query()
            ->whereIn('product_variant_id', $variantIds)
            ->whereHas('purchase', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with([
                'purchase.branch',
                'productVariant.size',
                'productVariant.colour',
            ])
            ->latest()
            ->get();

        return view('products.show', compact(
            'product',
            'salesHistory',
            'purchaseHistory'
        ));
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

        $companyId = $this->companyId();

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'product_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'product_code')
                    ->where('company_id', $companyId)
                    ->ignore($product->id),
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
            'wholesale_selling_price' => ['nullable', 'numeric', 'min:0'],
            'default_mrp' => ['nullable', 'numeric', 'min:0'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],

            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer', 'distinct'],
            'variants.*.size_id' => ['required', 'integer'],
            'variants.*.colour_id' => ['required', 'integer'],
            'variants.*.sku' => ['nullable', 'string', 'max:255', 'distinct'],
            'variants.*.barcode' => ['nullable', 'string', 'max:255', 'distinct'],
            'variants.*.purchase_price' => ['required', 'numeric', 'min:0'],
            'variants.*.selling_price' => ['required', 'numeric', 'min:0'],
            'variants.*.mrp' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->validateMasterRecords($validated, $companyId);

        $existingVariants = $product->variants()->get()->keyBy('id');

        $submittedIds = collect($validated['variants'])
            ->pluck('id')
            ->filter()
            ->map(fn ($id) => (int) $id);

        // Ensure submitted variant IDs belong to this product.
        foreach ($submittedIds as $id) {
            if (! $existingVariants->has($id)) {
                throw ValidationException::withMessages([
                    'variants' => 'An invalid product variant was submitted.',
                ]);
            }
        }

        // Validate variant master records and uniqueness.
        foreach ($validated['variants'] as $index => $variantData) {
            foreach ([
                'size_id' => 'sizes',
                'colour_id' => 'colours',
            ] as $field => $table) {
                $exists = DB::table($table)
                    ->where('id', $variantData[$field])
                    ->where('company_id', $companyId)
                    ->where('is_active', true)
                    ->exists();

                if (! $exists) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.{$field}" => 'The selected option is invalid.',
                    ]);
                }
            }

            $variantId = $variantData['id'] ?? null;

            if (! empty($variantData['sku'])) {
                $duplicateSku = DB::table('product_variants')
                    ->where('sku', $variantData['sku'])
                    ->when($variantId, fn ($query) => $query->where('id', '!=', $variantId))
                    ->exists();

                if ($duplicateSku) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.sku" => 'This SKU is already in use.',
                    ]);
                }
            }

            if (! empty($variantData['barcode'])) {
                $duplicateBarcode = DB::table('product_variants')
                    ->where('barcode', $variantData['barcode'])
                    ->when($variantId, fn ($query) => $query->where('id', '!=', $variantId))
                    ->exists();

                if ($duplicateBarcode) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.barcode" => 'This barcode is already in use.',
                    ]);
                }
            }

            $duplicateCombination = DB::table('product_variants')
                ->where('product_id', $product->id)
                ->where('size_id', $variantData['size_id'])
                ->where('colour_id', $variantData['colour_id'])
                ->when($variantId, fn ($query) => $query->where('id', '!=', $variantId))
                ->exists();

            if ($duplicateCombination) {
                throw ValidationException::withMessages([
                    "variants.{$index}.size_id" => 'This size and colour combination already exists.',
                ]);
            }
        }

$oldValues = $product->only([
    'product_name',
    'product_code',
    'model_number',
    'category_id',
    'brand_id',
    'unit_id',
    'default_purchase_price',
    'default_selling_price',
    'wholesale_selling_price',
    'default_mrp',
    'gst_rate',
    'minimum_stock',
    'is_active',
]);
        $newPublicId = null;
        $uploadedImage = null;

        try {
            // Upload replacement image only when a new image is selected.
            if ($request->hasFile('image')) {
                $compressedPath = $this->compressProductImage(
                    $request->file('image')
                );

                try {
                    $uploadedImage = cloudinary()->uploadApi()->upload(
                        $compressedPath,
                        [
                            'folder' => 'zap-footwear/products',
                            'resource_type' => 'image',
                        ]
                    );
                } finally {
                    if (file_exists($compressedPath)) {
                        unlink($compressedPath);
                    }
                }

                $newPublicId = $uploadedImage['public_id'];
            }

            DB::transaction(function () use (
                $product,
                $validated,
                $existingVariants,
                $submittedIds,
                $uploadedImage
            ) {
                $productData = [
                    'product_name' => trim($validated['product_name']),
                    'product_code' => trim($validated['product_code']),
                    'model_number' => $validated['model_number'] ?? null,
                    'category_id' => $validated['category_id'],
                    'brand_id' => $validated['brand_id'] ?? null,
                    'unit_id' => $validated['unit_id'],
                    'description' => $validated['description'] ?? null,
                    'gender' => $validated['gender'] ?? null,
                    'shoe_type' => $validated['shoe_type'] ?? null,
                    'material' => $validated['material'] ?? null,
                    'default_purchase_price' => $validated['default_purchase_price'],
                    'default_selling_price' => $validated['default_selling_price'],
                    'wholesale_selling_price' => $validated['wholesale_selling_price'] ?? 0,
                    'default_mrp' => $validated['default_mrp'] ?? 0,
                    'gst_rate' => $validated['gst_rate'],
                    'minimum_stock' => $validated['minimum_stock'] ?? 0,
                    'is_active' => $validated['is_active'],
                ];

                if ($uploadedImage) {
                    $productData['image'] = $uploadedImage['secure_url'];
                    $productData['cloudinary_public_id'] = $uploadedImage['public_id'];
                }

                $product->update($productData);

                foreach ($validated['variants'] as $variantData) {
                    $variant = ! empty($variantData['id'])
                        ? $existingVariants->get((int) $variantData['id'])
                        : null;

                    $size = DB::table('sizes')
                        ->where('id', $variantData['size_id'])
                        ->first();

                    $colour = DB::table('colours')
                        ->where('id', $variantData['colour_id'])
                        ->first();

                    $sku = trim($variantData['sku'] ?? '');

                    if ($sku === '') {
                        $sku = $this->generateSku(
                            $validated['product_code'],
                            $size?->size_code,
                            $colour?->colour_code
                        );
                    }

                    $barcode = trim($variantData['barcode'] ?? '');

                    if ($barcode === '') {
                        $barcode = $this->generateBarcode();
                    }

                    $variantDataToSave = [
                        'size_id' => $variantData['size_id'],
                        'colour_id' => $variantData['colour_id'],
                        'sku' => $sku,
                        'barcode' => $barcode,
                        'purchase_price' => $variantData['purchase_price'],
                        'selling_price' => $variantData['selling_price'],
                        'mrp' => $variantData['mrp'] ?? 0,
                    ];

                    if ($variant) {
                        $variant->update($variantDataToSave);
                    } else {
                        $product->variants()->create(
                            $variantDataToSave + ['is_active' => true]
                        );
                    }
                }

                // Removed variants may only be deleted if they have no history.
                foreach ($existingVariants as $id => $variant) {
                    if ($submittedIds->contains((int) $id)) {
                        continue;
                    }

                    if (
                        $variant->branchStocks()->exists() ||
                        $variant->stockMovements()->exists()
                    ) {
                        throw ValidationException::withMessages([
                            'variants' => 'A variant with stock or movement history cannot be removed.',
                        ]);
                    }

                    $variant->delete();
                }
            });

            $product->refresh();

$newValues = $product->only([
    'product_name',
    'product_code',
    'model_number',
    'category_id',
    'brand_id',
    'unit_id',
    'default_purchase_price',
    'default_selling_price',
    'wholesale_selling_price',
    'default_mrp',
    'gst_rate',
    'minimum_stock',
    'is_active',
]);

app(ActivityLogger::class)->log(
    'Products',
    'Updated',
    'Product '.$product->product_name.' ('.$product->product_code.') updated.',
    $product,
    $oldValues,
    $newValues
);

            // Remove the previous Cloudinary image after successful database update.
            if ($uploadedImage && $oldPublicId) {
                try {
                    cloudinary()->uploadApi()->destroy($oldPublicId);
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            return redirect()
                ->route('products.show', $product->id)
                ->with('success', 'Product updated successfully.');

        } catch (Throwable $e) {
            // Clean up a newly uploaded image if the database update failed.
            if ($newPublicId) {
                try {
                    cloudinary()->uploadApi()->destroy($newPublicId);
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            report($e);

            if ($e instanceof ValidationException) {
                throw $e;
            }

            return back()
                ->withInput()
                ->with('error', 'Product could not be updated. Please check the details and try again.');
        }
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

    private function compressProductImage($file): string
    {
        $manager = new ImageManager(new Driver);

        $maxBytes = 250 * 1024;

        $dimensions = [1600, 1400, 1200, 1000, 800, 600, 400];
        $qualities = [85, 75, 65, 55, 45, 35];

        $compressedPath = sys_get_temp_dir()
            .DIRECTORY_SEPARATOR
            .'zap-product-'.Str::uuid().'.webp';

        foreach ($dimensions as $dimension) {
            foreach ($qualities as $quality) {

                $image = $manager->read($file->getRealPath());

                $image->scaleDown(
                    width: $dimension,
                    height: $dimension
                );

                $image->encode(
                    new WebpEncoder(quality: $quality)
                )->save($compressedPath);

                if (filesize($compressedPath) <= $maxBytes) {
                    return $compressedPath;
                }
            }
        }

        if (file_exists($compressedPath)) {
            unlink($compressedPath);
        }

        throw ValidationException::withMessages([
            'image' => 'Unable to compress the image below 250 KB. Please choose another image.',
        ]);
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new ProductsTemplateExport,
            'zap-footwear-product-import-template.xlsx'
        );
    }

    public function export()
    {
        return Excel::download(
            new ProductsExport($this->companyId()),
            'zap-footwear-products.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(
                new ProductsImport($this->companyId()),
                $request->file('file')
            );

            return redirect()
                ->route('products.index')
                ->with('success', 'Products imported successfully.');

        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Product import failed. Please check the Excel file and try again.'
            );
        }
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
