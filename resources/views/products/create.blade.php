
@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
@php
    $variantRows = old('variants', [[
        'size_id' => '',
        'colour_id' => '',
        'sku' => '',
        'barcode' => '',
        'purchase_price' => '',
        'selling_price' => '',
        'mrp' => '',
    ]]);
@endphp

<style>
    .product-page {
        --navy: #102542;
        --sapphire: #1E3A5F;
        --champagne: #D8C3A5;
        --ivory: #FAF8F5;
        --brass: #C79C5A;
        color: var(--navy);
    }

    .product-page .page-heading {
        background: linear-gradient(120deg, #102542, #1E3A5F);
        color: #fff;
        padding: 25px 28px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .product-page .page-heading h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .product-page .page-heading p {
        margin: 0;
        color: #e1e8f0;
    }

    .product-page .form-card {
        background: #fff;
        border: 1px solid #e9e4dc;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 3px 14px rgba(16,37,66,.04);
    }

    .product-page .section-heading {
        font-size: 17px;
        font-weight: 700;
        color: var(--sapphire);
        border-bottom: 1px solid #eee8df;
        padding-bottom: 13px;
        margin-bottom: 20px;
    }

    .product-page .section-heading i {
        color: var(--brass);
        margin-right: 8px;
    }

    .product-page label {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 7px;
        color: #34465c;
    }

    .product-page .form-control,
    .product-page .form-select {
        border: 1px solid #dedfe3;
        border-radius: 7px;
        min-height: 42px;
        font-size: 14px;
    }

    .product-page .form-control:focus,
    .product-page .form-select:focus {
        border-color: var(--brass);
        box-shadow: 0 0 0 .15rem rgba(199,156,90,.15);
    }

    .product-page .required {
        color: #dc3545;
    }

    .product-page .variant-card {
        background: var(--ivory);
        border: 1px solid #e8e0d5;
        border-radius: 9px;
        padding: 18px;
        margin-bottom: 14px;
    }

    .product-page .btn-sapphire {
        background: var(--sapphire);
        color: #fff;
        border: 1px solid var(--sapphire);
    }

    .product-page .btn-sapphire:hover {
        background: var(--navy);
        color: #fff;
    }

    .product-page .btn-brass {
        background: var(--brass);
        color: #fff;
        border: 1px solid var(--brass);
    }

    .product-page .help-text {
        color: #788493;
        font-size: 12px;
        margin-top: 5px;
    }

    .product-page .image-note {
        background: #f7f4ef;
        border-left: 3px solid var(--brass);
        padding: 11px 14px;
        border-radius: 5px;
        font-size: 13px;
        color: #526174;
    }

    .product-page .bottom-actions {
        position: sticky;
        bottom: 0;
        z-index: 5;
        background: rgba(250,248,245,.96);
        border-top: 1px solid #e8e0d5;
        padding: 15px 0;
        margin-top: 20px;
    }
</style>

<div class="container-fluid product-page">

    <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="small mb-2">
                PRODUCT MANAGEMENT / ALL PRODUCTS / ADD PRODUCT
            </div>
            <h3><i class="fas fa-shoe-prints me-2"></i>Add New Product</h3>
            <p>Create a product and configure its size and colour variants.</p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-light">
            <i class="fas fa-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="productForm">

        @csrf

        {{-- BASIC INFORMATION --}}
        <div class="form-card">
            <div class="section-heading">
                <i class="fas fa-info-circle"></i> Basic Product Information
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Product Name <span class="required">*</span></label>
                    <input type="text" name="product_name"
                           class="form-control"
                           value="{{ old('product_name') }}"
                           placeholder="Enter product name" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Product Code / SKU <span class="required">*</span></label>
                    <input type="text" name="product_code"
                           class="form-control"
                           value="{{ old('product_code') }}"
                           placeholder="Example: ZAP-SHOE-001" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Model Number</label>
                    <input type="text" name="model_number"
                           class="form-control"
                           value="{{ old('model_number') }}"
                           placeholder="Enter model number">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Category <span class="required">*</span></label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            @php
                                $parent = $categories->firstWhere('id', $category->parent_id);
                            @endphp
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $parent ? $parent->category_name . ' → ' : '' }}{{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="help-text">Subcategories appear under their parent category.</div>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Brand</label>
                    <select name="brand_id" class="form-select">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected(old('brand_id') == $brand->id)>
                                {{ $brand->brand_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Unit <span class="required">*</span></label>
                    <select name="unit_id" class="form-select" required>
                        <option value="">Select Unit</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}"
                                @selected(old('unit_id') == $unit->id)>
                                {{ $unit->unit_name }} ({{ $unit->symbol }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        @foreach(['Men','Women','Kids','Unisex'] as $gender)
                            <option value="{{ $gender }}"
                                @selected(old('gender') == $gender)>
                                {{ $gender }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Footwear Type</label>
                    <select name="shoe_type" class="form-select">
                        <option value="">Select Type</option>
                        @foreach(['Shoes','Sandals','Slippers','Sports','Formal','School'] as $type)
                            <option value="{{ $type }}"
                                @selected(old('shoe_type') == $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Material</label>
                    <input type="text" name="material"
                           class="form-control"
                           value="{{ old('material') }}"
                           placeholder="Example: Leather, Mesh">
                </div>

                <div class="col-md-3 mb-3">
                    <label>Minimum Stock</label>
                    <input type="number" name="minimum_stock"
                           class="form-control"
                           min="0"
                           value="{{ old('minimum_stock', 0) }}" required>
                </div>

                <div class="col-12 mb-3">
                    <label>Product Description</label>
                    <textarea name="description" class="form-control"
                              rows="3"
                              placeholder="Enter product description">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        {{-- PRICING --}}
        <div class="form-card">
            <div class="section-heading">
                <i class="fas fa-tags"></i> Product Pricing & GST
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label>Purchase Price <span class="required">*</span></label>
                    <input type="number" name="default_purchase_price"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('default_purchase_price', 0) }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Retail Selling Price <span class="required">*</span></label>
                    <input type="number" name="default_selling_price"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('default_selling_price', 0) }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Wholesale Selling Price <span class="required">*</span></label>
                    <input type="number" name="wholesale_selling_price"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('wholesale_selling_price', 0) }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>MRP <span class="required">*</span></label>
                    <input type="number" name="default_mrp"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('default_mrp', 0) }}" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label>GST Rate (%) <span class="required">*</span></label>
                    <select name="gst_rate" class="form-select" required>
                        <option value="">Select GST Rate</option>
                        @foreach([0,5,12,18,28] as $rate)
                            <option value="{{ $rate }}"
                                @selected((string)old('gst_rate') === (string)$rate)>
                                {{ $rate }}%
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- PRODUCT IMAGE --}}
        <div class="form-card">
            <div class="section-heading">
                <i class="fas fa-image"></i> Product Image
            </div>

            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <label>Upload Product Image</label>
                    <input type="file" name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <div class="help-text">Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 5 MB.</div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="image-note">
                        <i class="fas fa-cloud-upload-alt me-2"></i>
                        Product images are uploaded to your configured Cloudinary account.
                    </div>
                </div>
            </div>
        </div>

        {{-- VARIANTS --}}
        <div class="form-card">
            <div class="section-heading">
                <i class="fas fa-layer-group"></i> Product Variants
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Does this product have size/colour variants?</label>
                    <select name="has_variants" id="hasVariants" class="form-select">
                        <option value="1" @selected(old('has_variants', '1') == '1')>Yes</option>
                        <option value="0" @selected(old('has_variants') == '0')>No - Single Variant</option>
                    </select>
                </div>
            </div>

            <div class="image-note mb-3">
                Each size and colour combination has its own SKU and barcode.
                Leave SKU or barcode blank to generate it automatically.
                A single-variant product will still receive one default variant.
            </div>

            <div id="variantContainer">
                @foreach($variantRows as $index => $variant)
                    <div class="variant-card variant-row">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong class="variant-title">Variant {{ $index + 1 }}</strong>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger remove-variant">
                                <i class="fas fa-trash me-1"></i> Remove
                            </button>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label>Size</label>
                                <select name="variants[{{ $index }}][size_id]"
                                        class="form-select variant-size">
                                    <option value="">Select Size</option>
                                    @foreach($sizes as $size)
                                        <option value="{{ $size->id }}"
                                            @selected(($variant['size_id'] ?? '') == $size->id)>
                                            {{ $size->size_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Colour</label>
                                <select name="variants[{{ $index }}][colour_id]"
                                        class="form-select variant-colour">
                                    <option value="">Select Colour</option>
                                    @foreach($colours as $colour)
                                        <option value="{{ $colour->id }}"
                                            @selected(($variant['colour_id'] ?? '') == $colour->id)>
                                            {{ $colour->colour_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Variant SKU</label>
                                <input type="text"
                                       name="variants[{{ $index }}][sku]"
                                       class="form-control"
                                       value="{{ $variant['sku'] ?? '' }}"
                                       placeholder="Auto-generated if blank">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label>Barcode</label>
                                <input type="text"
                                       name="variants[{{ $index }}][barcode]"
                                       class="form-control"
                                       value="{{ $variant['barcode'] ?? '' }}"
                                       placeholder="Auto-generated if blank">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label>Purchase Price</label>
                                <input type="number"
                                       name="variants[{{ $index }}][purchase_price]"
                                       class="form-control"
                                       min="0" step="0.01"
                                       value="{{ $variant['purchase_price'] ?? '' }}"
                                       placeholder="Use product default">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label>Selling Price</label>
                                <input type="number"
                                       name="variants[{{ $index }}][selling_price]"
                                       class="form-control"
                                       min="0" step="0.01"
                                       value="{{ $variant['selling_price'] ?? '' }}"
                                       placeholder="Use product default">
                            </div>

                            <div class="col-md-4 mb-2">
                                <label>MRP</label>
                                <input type="number"
                                       name="variants[{{ $index }}][mrp]"
                                       class="form-control"
                                       min="0" step="0.01"
                                       value="{{ $variant['mrp'] ?? '' }}"
                                       placeholder="Use product default">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-outline-primary" id="addVariant">
                <i class="fas fa-plus me-1"></i> Add Another Variant
            </button>
        </div>

        {{-- STATUS --}}
        <div class="form-card">
            <div class="section-heading">
                <i class="fas fa-toggle-on"></i> Product Status
            </div>

            <div class="row">
                <div class="col-md-4">
                    <label>Product Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" @selected(old('is_active', '1') == '1')>Active</option>
                        <option value="0" @selected(old('is_active') == '0')>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bottom-actions">
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-sapphire px-4" id="saveProduct">
                    <i class="fas fa-save me-1"></i> Save Product
                </button>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('variantContainer');
    const addButton = document.getElementById('addVariant');
    const hasVariants = document.getElementById('hasVariants');

    const sizes = @json($sizes->map(fn($item) => [
        'id' => $item->id,
        'name' => $item->size_name
    ])->values());

    const colours = @json($colours->map(fn($item) => [
        'id' => $item->id,
        'name' => $item->colour_name
    ])->values());

    let variantIndex = {{ count($variantRows) }};

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function makeOptions(items, placeholder) {
        let html = `<option value="">${placeholder}</option>`;

        items.forEach(function (item) {
            html += `<option value="${item.id}">${escapeHtml(item.name)}</option>`;
        });

        return html;
    }

    function updateVariantTitles() {
        container.querySelectorAll('.variant-row').forEach(function (row, index) {
            row.querySelector('.variant-title').textContent = 'Variant ' + (index + 1);
        });

        const rows = container.querySelectorAll('.variant-row');

        rows.forEach(function (row) {
            const removeButton = row.querySelector('.remove-variant');
            removeButton.disabled = rows.length === 1;
        });
    }

    function updateVariantMode() {
        const singleVariant = hasVariants.value === '0';

        container.querySelectorAll('.variant-row').forEach(function (row) {
            const size = row.querySelector('.variant-size');
            const colour = row.querySelector('.variant-colour');

            size.disabled = singleVariant;
            colour.disabled = singleVariant;

            if (singleVariant) {
                size.value = '';
                colour.value = '';
            }
        });

        addButton.disabled = singleVariant;
    }

    function addVariantRow() {
        const index = variantIndex++;

        const html = `
            <div class="variant-card variant-row">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong class="variant-title">Variant</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-variant">
                        <i class="fas fa-trash me-1"></i> Remove
                    </button>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Size</label>
                        <select name="variants[${index}][size_id]" class="form-select variant-size">
                            ${makeOptions(sizes, 'Select Size')}
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Colour</label>
                        <select name="variants[${index}][colour_id]" class="form-select variant-colour">
                            ${makeOptions(colours, 'Select Colour')}
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Variant SKU</label>
                        <input type="text" name="variants[${index}][sku]"
                               class="form-control" placeholder="Auto-generated if blank">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Barcode</label>
                        <input type="text" name="variants[${index}][barcode]"
                               class="form-control" placeholder="Auto-generated if blank">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Purchase Price</label>
                        <input type="number" name="variants[${index}][purchase_price]"
                               class="form-control" min="0" step="0.01"
                               placeholder="Use product default">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Selling Price</label>
                        <input type="number" name="variants[${index}][selling_price]"
                               class="form-control" min="0" step="0.01"
                               placeholder="Use product default">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>MRP</label>
                        <input type="number" name="variants[${index}][mrp]"
                               class="form-control" min="0" step="0.01"
                               placeholder="Use product default">
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
        updateVariantTitles();
        updateVariantMode();
    }

    addButton.addEventListener('click', addVariantRow);

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-variant');

        if (!removeButton) {
            return;
        }

        if (container.querySelectorAll('.variant-row').length > 1) {
            removeButton.closest('.variant-row').remove();
            updateVariantTitles();
        }
    });

    hasVariants.addEventListener('change', updateVariantMode);

    updateVariantTitles();
    updateVariantMode();
});
</script>
@endsection
