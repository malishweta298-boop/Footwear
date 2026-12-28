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

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui a { text-decoration:none; }

    /* ---------- Hero banner ---------- */
    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }
    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }
    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }
    .zap-ui .zap-hero > * { position:relative; z-index:1; }
    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }
    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .zap-ui .zap-crumb { margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zap-page-title { margin:0 0 3px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }
    .zap-ui .zap-hero-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }

    /* ---------- Buttons ---------- */
    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; margin:0;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }
    .zap-ui .zap-btn:hover { transform:translateY(-2px); }
    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zap-btn:disabled { opacity:.45; cursor:not-allowed; transform:none; box-shadow:none; }
    .zap-ui .zap-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zap-btn.is-white { background:#fff; color:var(--royal); box-shadow:0 10px 20px -14px rgba(18,41,74,.6); }
    .zap-ui .zap-btn.is-white:hover { background:var(--royal); color:#fff; }
    .zap-ui .zap-btn.is-ghost { background:var(--mist); color:var(--royal); border:1px solid var(--line); }
    .zap-ui .zap-btn.is-ghost:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-btn.is-soft { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zap-btn.is-soft:hover:not(:disabled) { background:var(--blue); color:#fff; }
    .zap-ui .zap-btn.is-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-btn.is-danger:hover:not(:disabled) { background:var(--bad); color:#fff; }
    .zap-ui .zap-btn.sm { padding:6px 14px; font-size:12.5px; }

    /* ---------- Alerts ---------- */
    .zap-ui .alert { border:0; border-radius:16px; font-weight:600; }
    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert ul { font-weight:500; }

    /* ---------- Section cards ---------- */
    .zap-ui .zap-card {
        background:#fff; border:0; border-radius:26px; padding:24px 26px; margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .zap-section-title {
        display:flex; align-items:center; gap:10px; margin:0 0 20px; padding-bottom:14px;
        border-bottom:1px solid var(--line); font-family:var(--f-head); font-size:1.12rem; font-weight:700; color:var(--navy);
    }
    .zap-ui .zap-title-ico { width:34px; height:34px; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }

    /* ---------- Forms ---------- */
    .zap-ui label { font-size:12.5px; font-weight:700; color:var(--navy-2); margin-bottom:6px; }
    .zap-ui .required { color:var(--bad); }
    .zap-ui .form-control, .zap-ui .form-select {
        min-height:42px; padding:10px 14px; border:1px solid var(--line); border-radius:12px; background-color:var(--mist); color:var(--navy-2); font-size:14px;
    }
    .zap-ui textarea.form-control { min-height:0; }
    .zap-ui .form-control::placeholder { color:#8CA0B8; }
    .zap-ui .form-control:focus, .zap-ui .form-select:focus { outline:none; border-color:var(--blue); background-color:#fff; box-shadow:0 0 0 .2rem rgba(63,115,173,.18); }
    .zap-ui .form-control:disabled, .zap-ui .form-select:disabled { opacity:.6; cursor:not-allowed; }
    .zap-ui select[multiple] { min-height:145px; padding:8px; }
    .zap-ui select[multiple] option { padding:6px 10px; border-radius:8px; }
    .zap-ui .help-text { margin-top:6px; font-size:12px; color:var(--muted); }

    /* ---------- Notes & variants ---------- */
    .zap-ui .zap-note {
        display:flex; align-items:flex-start; gap:10px; padding:12px 16px; border-radius:16px;
        background:var(--sky-lt); color:var(--royal); font-size:13px; line-height:1.5;
    }
    .zap-ui .zap-note i { margin-top:3px; color:var(--blue); }
    .zap-ui .variant-card { background:var(--mist); border:1px solid var(--line); border-radius:20px; padding:20px; margin-bottom:14px; }
    .zap-ui .variant-card h6 { display:flex; align-items:center; gap:8px; font-family:var(--f-head); font-weight:700; color:var(--navy); }
    .zap-ui .variant-card h6 i { color:var(--blue); }
    .zap-ui .variant-card .form-control, .zap-ui .variant-card .form-select { background-color:#fff; }
    .zap-ui .variant-title { font-family:var(--f-head); font-weight:700; color:var(--navy); }
    .zap-ui .generator-actions { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }

    .zap-ui #imagePreview {
        display:none; max-width:220px; max-height:220px; object-fit:contain; margin-top:14px;
        padding:8px; border:1px solid var(--line); border-radius:18px; background:#fff;
    }

    /* ---------- Sticky action bar ---------- */
    .zap-ui .bottom-actions {
        position:sticky; bottom:0; z-index:5; margin-top:20px; padding:14px 18px;
        background:rgba(255,255,255,.92); backdrop-filter:blur(8px);
        border:1px solid var(--line); border-radius:22px;
        box-shadow:0 -10px 30px -22px rgba(18,41,74,.6);
    }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .zap-card { padding:20px 18px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui product-page">

    {{-- Page Header --}}
    <div class="zap-hero">
        <div class="zap-hero-main">
            <div class="zap-hero-ico"><i class="fas fa-shoe-prints"></i></div>
            <div>
                <p class="zap-crumb">Product Management / All Products / Add Product</p>
                <h3 class="zap-page-title">Add New Product</h3>
                <p class="zap-page-sub">Create a product and configure its size and colour variants.</p>
            </div>
        </div>

        <div class="zap-hero-actions">
            <a href="{{ route('products.index') }}" class="zap-btn is-white">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        </div>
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
        <div class="zap-card">
            <div class="zap-section-title">
                <span class="zap-title-ico"><i class="fas fa-info-circle"></i></span> Basic Product Information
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

{{-- PRICING & GST --}}
<div class="zap-card">
    <div class="zap-section-title">
        <span class="zap-title-ico"><i class="fas fa-tags"></i></span>
        Product Pricing &amp; GST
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

        <div class="col-md-6 mb-3">
            <label>HSN Code <span class="required">*</span></label>
            <select name="hsn_code_id" id="hsnCodeSelect"
                    class="form-select" required>
                <option value="">Select HSN Code</option>
                @foreach($hsnCodes as $hsn)
                    <option value="{{ $hsn->id }}"
                            data-tax-rate="{{ $hsn->taxRate->tax_percentage }}"
                            @selected(old('hsn_code_id') == $hsn->id)>
                        {{ $hsn->hsn_code }} - {{ $hsn->description }}
                        ({{ $hsn->taxRate->tax_percentage }}%)
                    </option>
                @endforeach
            </select>
            <div class="help-text">
                GST rate is linked to the selected HSN code.
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label>GST Rate (%)</label>
            <input type="text" id="gstRateDisplay"
                   class="form-control" value="0.00%" readonly>
            <input type="hidden" name="gst_rate" id="gstRate"
                   value="{{ old('gst_rate', 0) }}">
            <div class="help-text">
                Automatically populated from HSN Tax Configuration.
            </div>
        </div>
    </div>

    @if($hsnCodes->isEmpty())
        <div class="zap-note">
            <i class="fas fa-circle-info"></i>
            <span>
                No active HSN codes with active tax rates are available.
                Add an HSN code and tax rate in GST Management before creating this product.
            </span>
        </div>
    @endif
</div>


        {{-- PRODUCT IMAGE --}}
        <div class="zap-card">
            <div class="zap-section-title">
                <span class="zap-title-ico"><i class="fas fa-image"></i></span> Product Image
            </div>

            <div class="row align-items-center">
                <div class="col-md-6 mb-3">
                    <label>Upload Product Image</label>
                    <input type="file" name="image"
                           id="productImage"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <div class="help-text">
                        Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 5 MB.
                    </div>

                    <img id="imagePreview" alt="Product image preview">
                </div>

                <div class="col-md-6 mb-3">
                    <div class="zap-note">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Product images are compressed and uploaded to your configured Cloudinary account.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- VARIANTS --}}
        <div class="zap-card">
            <div class="zap-section-title">
                <span class="zap-title-ico"><i class="fas fa-layer-group"></i></span> Product Variants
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

            <div class="zap-note mb-3">
                <i class="fas fa-circle-info"></i>
                <span>
                    Each size and colour combination has its own SKU and barcode.
                    Leave SKU or barcode blank to generate it automatically.
                    A single-variant product will still receive one default variant.
                </span>
            </div>

            {{-- AUTOMATIC VARIANT GENERATOR --}}
            <div class="variant-card mb-4" id="variantGenerator">

                <h6 class="mb-3">
                    <i class="fas fa-magic"></i>
                    Automatic Variant Generator
                </h6>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label>Select Sizes</label>
                        <select id="selectedSizes" class="form-select" multiple size="5">
                            @foreach($sizes as $size)
                                <option value="{{ $size->id }}">
                                    {{ $size->size_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="help-text">Hold Ctrl to select multiple sizes.</div>
                    </div>

                    <div class="col-md-5 mb-3">
                        <label>Select Colours</label>
                        <select id="selectedColours" class="form-select" multiple size="5">
                            @foreach($colours as $colour)
                                <option value="{{ $colour->id }}">
                                    {{ $colour->colour_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="help-text">Hold Ctrl to select multiple colours.</div>
                    </div>

                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="button" class="zap-btn is-primary w-100"
                                id="generateVariants">
                            <i class="fas fa-magic"></i> Generate
                        </button>
                    </div>
                </div>

                <div class="generator-actions">
                    <span class="help-text" id="generatorMessage">
                        Select sizes and colours, then generate combinations.
                    </span>
                </div>
            </div>

            <div id="variantContainer">
                @foreach($variantRows as $index => $variant)
                    <div class="variant-card variant-row">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong class="variant-title">Variant {{ $index + 1 }}</strong>

                            <button type="button"
                                    class="zap-btn is-danger sm remove-variant">
                                <i class="fas fa-trash"></i> Remove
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

            <button type="button" class="zap-btn is-soft" id="addVariant">
                <i class="fas fa-plus"></i> Add Another Variant
            </button>
        </div>

        {{-- STATUS --}}
        <div class="zap-card">
            <div class="zap-section-title">
                <span class="zap-title-ico"><i class="fas fa-toggle-on"></i></span> Product Status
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
                <a href="{{ route('products.index') }}" class="zap-btn is-ghost">
                    Cancel
                </a>

                <button type="submit" class="zap-btn is-primary" id="saveProduct">
                    <i class="fas fa-save"></i> Save Product
                </button>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

const hsnCodeSelect = document.getElementById('hsnCodeSelect');
const gstRate = document.getElementById('gstRate');
const gstRateDisplay = document.getElementById('gstRateDisplay');

function updateGstRate() {
    const selectedOption = hsnCodeSelect.selectedOptions[0];
    const rate = selectedOption?.dataset.taxRate ?? '0';

    gstRate.value = rate;
    gstRateDisplay.value = Number(rate).toFixed(2) + '%';
}

hsnCodeSelect.addEventListener('change', updateGstRate);
updateGstRate();
    const container = document.getElementById('variantContainer');
    const addButton = document.getElementById('addVariant');
    const hasVariants = document.getElementById('hasVariants');
    const generateButton = document.getElementById('generateVariants');
    const selectedSizes = document.getElementById('selectedSizes');
    const selectedColours = document.getElementById('selectedColours');
    const generator = document.getElementById('variantGenerator');
    const generatorMessage = document.getElementById('generatorMessage');

    const imageInput = document.getElementById('productImage');
    const imagePreview = document.getElementById('imagePreview');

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
        const rows = container.querySelectorAll('.variant-row');

        rows.forEach(function (row, index) {
            row.querySelector('.variant-title').textContent = 'Variant ' + (index + 1);
            row.querySelector('.remove-variant').disabled = rows.length === 1;
        });
    }

    function updateVariantMode() {
        const singleVariant = hasVariants.value === '0';

        generator.style.display = singleVariant ? 'none' : '';
        addButton.disabled = singleVariant;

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
    }

    function addVariantRow(data = {}) {
        const index = variantIndex++;

        const html = `
            <div class="variant-card variant-row">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong class="variant-title">Variant</strong>
                    <button type="button" class="zap-btn is-danger sm remove-variant">
                        <i class="fas fa-trash"></i> Remove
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

        const row = container.lastElementChild;
        row.querySelector('.variant-size').value = data.size_id || '';
        row.querySelector('.variant-colour').value = data.colour_id || '';
        row.querySelector('[name$="[sku]"]').value = data.sku || '';
        row.querySelector('[name$="[barcode]"]').value = data.barcode || '';
        row.querySelector('[name$="[purchase_price]"]').value = data.purchase_price || '';
        row.querySelector('[name$="[selling_price]"]').value = data.selling_price || '';
        row.querySelector('[name$="[mrp]"]').value = data.mrp || '';

        updateVariantTitles();
        updateVariantMode();

        return row;
    }

    function getCurrentVariants() {
        return Array.from(container.querySelectorAll('.variant-row')).map(function (row) {
            return {
                size_id: row.querySelector('.variant-size').value,
                colour_id: row.querySelector('.variant-colour').value,
                sku: row.querySelector('[name$="[sku]"]').value,
                barcode: row.querySelector('[name$="[barcode]"]').value,
                purchase_price: row.querySelector('[name$="[purchase_price]"]').value,
                selling_price: row.querySelector('[name$="[selling_price]"]').value,
                mrp: row.querySelector('[name$="[mrp]"]').value
            };
        });
    }

    function generateVariantCombinations() {
        if (hasVariants.value === '0') {
            return;
        }

        const sizeIds = Array.from(selectedSizes.selectedOptions).map(option => option.value);
        const colourIds = Array.from(selectedColours.selectedOptions).map(option => option.value);

        if (!sizeIds.length || !colourIds.length) {
            alert('Please select at least one size and one colour.');
            return;
        }

        const existingRows = getCurrentVariants();
        const existingMap = new Map();

        existingRows.forEach(function (variant) {
            if (variant.size_id && variant.colour_id) {
                existingMap.set(
                    `${variant.size_id}-${variant.colour_id}`,
                    variant
                );
            }
        });

        const combinations = [];

        sizeIds.forEach(function (sizeId) {
            colourIds.forEach(function (colourId) {
                const key = `${sizeId}-${colourId}`;

                combinations.push(
                    existingMap.get(key) || {
                        size_id: sizeId,
                        colour_id: colourId,
                        sku: '',
                        barcode: '',
                        purchase_price: '',
                        selling_price: '',
                        mrp: ''
                    }
                );
            });
        });

        if (!confirm(
            'Generate ' + combinations.length +
            ' size-colour combinations? Existing variant rows will be replaced, but matching variant details will be preserved.'
        )) {
            return;
        }

        container.innerHTML = '';
        variantIndex = 0;

        combinations.forEach(function (variant) {
            addVariantRow(variant);
        });

        generatorMessage.textContent =
            combinations.length + ' variants generated successfully. You can edit their details below.';

        updateVariantTitles();
    }

    addButton.addEventListener('click', function () {
        addVariantRow();
    });

    generateButton.addEventListener('click', generateVariantCombinations);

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

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            imagePreview.removeAttribute('src');
            imagePreview.style.display = 'none';
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, JPEG, PNG or WEBP image.');
            this.value = '';
            imagePreview.style.display = 'none';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Image size must not exceed 5 MB.');
            this.value = '';
            imagePreview.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            imagePreview.src = event.target.result;
            imagePreview.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });

    document.getElementById('productForm').addEventListener('submit', function () {
        if (hasVariants.value === '1') {
            const rows = container.querySelectorAll('.variant-row');

            rows.forEach(function (row) {
                row.querySelector('.variant-size').disabled = false;
                row.querySelector('.variant-colour').disabled = false;
            });
        }
    });

    updateVariantTitles();
    updateVariantMode();
});
</script>
@endsection