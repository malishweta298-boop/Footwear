
@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
@php
    $variantRows = old('variants', $product->variants->map(function ($variant) {
        return [
            'id' => $variant->id,
            'size_id' => $variant->size_id,
            'colour_id' => $variant->colour_id,
            'sku' => $variant->sku,
            'barcode' => $variant->barcode,
            'purchase_price' => $variant->purchase_price,
            'selling_price' => $variant->selling_price,
            'mrp' => $variant->mrp,
        ];
    })->toArray());
@endphp

<style>
    .product-page {
        color: #102542;
        padding-bottom: 30px;
    }

    .product-hero {
        background: linear-gradient(120deg, #102542, #1E3A5F);
        color: #fff;
        padding: 25px 30px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .product-hero h3 {
        margin: 0 0 6px;
        font-weight: 700;
    }

    .product-hero p {
        margin: 0;
        color: #D8C3A5;
    }

    .product-card {
        background: #fff;
        border: 1px solid #e8e4dd;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .product-card-header {
        background: #FAF8F5;
        border-bottom: 1px solid #eee8df;
        padding: 16px 22px;
        font-weight: 700;
        color: #102542;
    }

    .product-card-body {
        padding: 22px;
    }

    .product-page label {
        font-weight: 600;
        color: #263b50;
        margin-bottom: 7px;
    }

    .product-page .form-control,
    .product-page .form-select {
        border: 1px solid #d9dfe7;
        border-radius: 7px;
        min-height: 42px;
    }

    .product-page .form-control:focus,
    .product-page .form-select:focus {
        border-color: #C79C5A;
        box-shadow: 0 0 0 3px rgba(199,156,90,.12);
    }

    .required-star {
        color: #dc3545;
    }

    .variant-row {
        border: 1px solid #e5e8ed;
        border-radius: 9px;
        padding: 16px;
        margin-bottom: 14px;
        background: #fff;
    }

    .variant-heading {
        color: #1E3A5F;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .btn-sapphire {
        background: #1E3A5F;
        color: #fff;
        border: 0;
    }

    .btn-sapphire:hover {
        background: #102542;
        color: #fff;
    }

    .btn-brass {
        background: #C79C5A;
        color: #102542;
        border: 0;
        font-weight: 600;
    }

    .btn-brass:hover {
        background: #b88a49;
        color: #102542;
    }

    .current-image {
        max-width: 150px;
        max-height: 130px;
        object-fit: contain;
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 5px;
        margin-bottom: 10px;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
</style>

<div class="product-page">

    <div class="product-hero">
        <h3><i class="fas fa-edit me-2"></i>Edit Product</h3>
        <p>Products / Edit Product / {{ $product->product_name }}</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- BASIC PRODUCT DETAILS --}}
        <div class="product-card">
            <div class="product-card-header">
                <i class="fas fa-box me-2"></i>Basic Product Details
            </div>

            <div class="product-card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Product Name <span class="required-star">*</span></label>
                        <input type="text" name="product_name"
                               class="form-control"
                               value="{{ old('product_name', $product->product_name) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label>Product Code <span class="required-star">*</span></label>
                        <input type="text" name="product_code"
                               class="form-control"
                               value="{{ old('product_code', $product->product_code) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label>Model Number</label>
                        <input type="text" name="model_number"
                               class="form-control"
                               value="{{ old('model_number', $product->model_number) }}">
                    </div>

                    <div class="col-md-6">
                        <label>Category <span class="required-star">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Brand</label>
                        <select name="brand_id" class="form-select">
                            <option value="">Select Brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    @selected(old('brand_id', $product->brand_id) == $brand->id)>
                                    {{ $brand->brand_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Unit <span class="required-star">*</span></label>
                        <select name="unit_id" class="form-select" required>
                            <option value="">Select Unit</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}"
                                    @selected(old('unit_id', $product->unit_id) == $unit->id)>
                                    {{ $unit->unit_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select Gender</option>
                            @foreach (['Men', 'Women', 'Kids', 'Unisex'] as $gender)
                                <option value="{{ $gender }}"
                                    @selected(old('gender', $product->gender) == $gender)>
                                    {{ $gender }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Shoe Type</label>
                        <select name="shoe_type" class="form-select">
                            <option value="">Select Shoe Type</option>
                            @foreach (['Shoes', 'Sandals', 'Slippers', 'Sports', 'Formal', 'School'] as $type)
                                <option value="{{ $type }}"
                                    @selected(old('shoe_type', $product->shoe_type) == $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Material</label>
                        <input type="text" name="material" class="form-control"
                               value="{{ old('material', $product->material) }}">
                    </div>

                    <div class="col-md-12">
                        <label>Description</label>
                        <textarea name="description" class="form-control"
                                  rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- PRICING --}}
        <div class="product-card">
            <div class="product-card-header">
                <i class="fas fa-indian-rupee-sign me-2"></i>Pricing Details
            </div>

            <div class="product-card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label>Purchase Price <span class="required-star">*</span></label>
                        <input type="number" step="0.01" min="0"
                               name="default_purchase_price" class="form-control"
                               value="{{ old('default_purchase_price', $product->default_purchase_price) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label>Selling Price <span class="required-star">*</span></label>
                        <input type="number" step="0.01" min="0"
                               name="default_selling_price" class="form-control"
                               value="{{ old('default_selling_price', $product->default_selling_price) }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label>Wholesale Selling Price</label>
                        <input type="number" step="0.01" min="0"
                               name="wholesale_selling_price" class="form-control"
                               value="{{ old('wholesale_selling_price', $product->wholesale_selling_price) }}">
                    </div>

                    <div class="col-md-4">
                        <label>MRP</label>
                        <input type="number" step="0.01" min="0"
                               name="default_mrp" class="form-control"
                               value="{{ old('default_mrp', $product->default_mrp) }}">
                    </div>

                  <div class="col-md-4">
    <label>HSN Code <span class="required-star">*</span></label>
    <select name="hsn_code_id" id="hsnCodeSelect"
            class="form-select" required>
        <option value="">Select HSN Code</option>

        @foreach ($hsnCodes as $hsn)
            <option value="{{ $hsn->id }}"
                    data-tax-rate="{{ $hsn->taxRate->tax_percentage }}"
                @selected(old('hsn_code_id', $product->hsn_code_id) == $hsn->id)>
                {{ $hsn->hsn_code }} - {{ $hsn->description }}
                ({{ $hsn->taxRate->tax_percentage }}%)
            </option>
        @endforeach
    </select>
</div>

<div class="col-md-4">
    <label>GST Rate (%)</label>
    <input type="text" id="gstRateDisplay"
           class="form-control" readonly
           value="{{ old('hsn_code_id') ? optional($hsnCodes->firstWhere('id', old('hsn_code_id'))?->taxRate)->tax_percentage : ($product->gst_rate ?? 0) }}%">
    <input type="hidden" name="gst_rate"
           id="gstRateHidden"
           value="{{ $product->gst_rate }}">
</div>

                    <div class="col-md-4">
                        <label>Minimum Stock</label>
                        <input type="number" min="0"
                               name="minimum_stock" class="form-control"
                               value="{{ old('minimum_stock', $product->minimum_stock) }}">
                    </div>

                </div>
            </div>
        </div>

        {{-- PRODUCT IMAGE --}}
        <div class="product-card">
            <div class="product-card-header">
                <i class="fas fa-image me-2"></i>Product Image
            </div>

            <div class="product-card-body">
                @if ($product->image)
                    <div>
                        <label>Current Image</label><br>
                        <img src="{{ $product->image }}"
                             alt="Product Image" class="current-image">
                    </div>
                @endif

                <label>Upload Replacement Image</label>
                <input type="file" name="image" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-muted">
                    Leave empty to keep the current image.
                </small>
            </div>
        </div>

        {{-- PRODUCT VARIANTS --}}
        <div class="product-card">
            <div class="product-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="fas fa-shoe-prints me-2"></i>Size and Colour Variants</span>
                <button type="button" class="btn btn-sm btn-sapphire" id="addVariant">
                    <i class="fas fa-plus me-1"></i>Add Variant
                </button>
            </div>

            <div class="product-card-body">
                <div id="variantContainer">
                    @foreach ($variantRows as $index => $variant)
                        <div class="variant-row">
                            <div class="variant-heading">
                                Variant {{ $index + 1 }}
                            </div>

                            <input type="hidden"
                                   name="variants[{{ $index }}][id]"
                                   value="{{ $variant['id'] ?? '' }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label>Size <span class="required-star">*</span></label>
                                    <select name="variants[{{ $index }}][size_id]"
                                            class="form-select" required>
                                        <option value="">Select Size</option>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}"
                                                @selected(($variant['size_id'] ?? '') == $size->id)>
                                                {{ $size->size_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>Colour <span class="required-star">*</span></label>
                                    <select name="variants[{{ $index }}][colour_id]"
                                            class="form-select" required>
                                        <option value="">Select Colour</option>
                                        @foreach ($colours as $colour)
                                            <option value="{{ $colour->id }}"
                                                @selected(($variant['colour_id'] ?? '') == $colour->id)>
                                                {{ $colour->colour_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>SKU</label>
                                    <input type="text"
                                           name="variants[{{ $index }}][sku]"
                                           class="form-control"
                                           value="{{ $variant['sku'] ?? '' }}">
                                </div>

                                <div class="col-md-6">
                                    <label>Barcode</label>
                                    <input type="text"
                                           name="variants[{{ $index }}][barcode]"
                                           class="form-control"
                                           value="{{ $variant['barcode'] ?? '' }}">
                                </div>

                                <div class="col-md-4">
                                    <label>Purchase Price</label>
                                    <input type="number" step="0.01" min="0"
                                           name="variants[{{ $index }}][purchase_price]"
                                           class="form-control"
                                           value="{{ $variant['purchase_price'] ?? 0 }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label>Selling Price</label>
                                    <input type="number" step="0.01" min="0"
                                           name="variants[{{ $index }}][selling_price]"
                                           class="form-control"
                                           value="{{ $variant['selling_price'] ?? 0 }}"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label>MRP</label>
                                    <input type="number" step="0.01" min="0"
                                           name="variants[{{ $index }}][mrp]"
                                           class="form-control"
                                           value="{{ $variant['mrp'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <small class="text-muted">
                    Existing variants are loaded above. Use Add Variant to add another size and colour combination.
                </small>
            </div>
        </div>

        {{-- STATUS --}}
        <div class="product-card">
            <div class="product-card-header">
                <i class="fas fa-toggle-on me-2"></i>Product Status
            </div>

            <div class="product-card-body">
                <label>Status</label>
                <select name="is_active" class="form-select" required>
                    <option value="1"
                        @selected((string) old('is_active', (int) $product->is_active) === '1')>
                        Active
                    </option>
                    <option value="0"
                        @selected((string) old('is_active', (int) $product->is_active) === '0')>
                        Inactive
                    </option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('products.index') }}" class="btn btn-light border">
                <i class="fas fa-arrow-left me-1"></i>Back
            </a>

            <button type="submit" class="btn btn-brass px-4">
                <i class="fas fa-save me-1"></i>Update Product
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('variantContainer');
    const addButton = document.getElementById('addVariant');

    const hsnSelect = document.getElementById('hsnCodeSelect');
const gstRateDisplay = document.getElementById('gstRateDisplay');
const gstRateHidden = document.getElementById('gstRateHidden');

hsnSelect.addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const rate = selectedOption.dataset.taxRate || '';

    gstRateDisplay.value = rate ? rate + '%' : '';
    gstRateHidden.value = rate;
});

    let variantIndex = {{ count($variantRows) }};

    const sizes = @json($sizes->map(fn($size) => [
        'id' => $size->id,
        'name' => $size->size_name
    ])->values());

    const colours = @json($colours->map(fn($colour) => [
        'id' => $colour->id,
        'name' => $colour->colour_name
    ])->values());

    function makeOptions(items) {
        return items.map(item =>
            `<option value="${item.id}">${item.name}</option>`
        ).join('');
    }

    addButton.addEventListener('click', function () {
        const index = variantIndex++;

        const row = document.createElement('div');
        row.className = 'variant-row';

        row.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="variant-heading mb-0">New Variant</div>
                <button type="button" class="btn btn-sm btn-outline-danger remove-variant">
                    <i class="fas fa-times me-1"></i>Remove
                </button>
            </div>

            <input type="hidden" name="variants[${index}][id]" value="">

            <div class="row g-3">
                <div class="col-md-6">
                    <label>Size *</label>
                    <select name="variants[${index}][size_id]" class="form-select" required>
                        <option value="">Select Size</option>
                        ${makeOptions(sizes)}
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Colour *</label>
                    <select name="variants[${index}][colour_id]" class="form-select" required>
                        <option value="">Select Colour</option>
                        ${makeOptions(colours)}
                    </select>
                </div>

                <div class="col-md-6">
                    <label>SKU</label>
                    <input type="text" name="variants[${index}][sku]" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Barcode</label>
                    <input type="text" name="variants[${index}][barcode]" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Purchase Price</label>
                    <input type="number" step="0.01" min="0"
                           name="variants[${index}][purchase_price]"
                           class="form-control" value="0" required>
                </div>

                <div class="col-md-4">
                    <label>Selling Price</label>
                    <input type="number" step="0.01" min="0"
                           name="variants[${index}][selling_price]"
                           class="form-control" value="0" required>
                </div>

                <div class="col-md-4">
                    <label>MRP</label>
                    <input type="number" step="0.01" min="0"
                           name="variants[${index}][mrp]" class="form-control">
                </div>
            </div>
        `;

        container.appendChild(row);
    });

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-variant');

        if (removeButton) {
            removeButton.closest('.variant-row').remove();
        }
    });
});
</script>
@endsection
