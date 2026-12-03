
@extends('layouts.admin')

@section('title', 'Product Details')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-1" style="color:#102542;font-weight:700;">
                Product Details
            </h3>
            <p class="text-muted mb-0">View complete product information and variants.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('products.edit', $product->id) }}"
               class="btn text-white"
               style="background:#1E3A5F;">
                <i class="fas fa-edit me-1"></i> Edit Product
            </a>
        </div>
    </div>

    {{-- Product Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-box me-2"></i>Basic Information
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-3 text-center">
                    @if($product->image)
                        <img src="{{ $product->image }}"
                             alt="{{ $product->product_name }}"
                             class="img-fluid rounded border"
                             style="max-height:220px;object-fit:contain;">
                    @else
                        <div class="border rounded d-flex align-items-center justify-content-center"
                             style="height:200px;background:#FAF8F5;">
                            <div class="text-muted">
                                <i class="fas fa-image fa-3x mb-2"></i>
                                <p class="mb-0">No product image</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-9">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Product Name</small>
                            <h5 class="fw-bold">{{ $product->product_name }}</h5>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Product Code / SKU</small>
                            <div class="fw-semibold">{{ $product->product_code }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Model Number</small>
                            <div>{{ $product->model_number ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Category</small>
                            <div>{{ $product->category?->category_name ?? '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Brand</small>
                            <div>{{ $product->brand?->brand_name ?? '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Unit</small>
                            <div>{{ $product->unit?->unit_name ?? '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Gender</small>
                            <div>{{ $product->gender ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Product Type</small>
                            <div>{{ $product->shoe_type ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Material</small>
                            <div>{{ $product->material ?: '—' }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Minimum Stock</small>
                            <div>{{ $product->minimum_stock }}</div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Status</small>
                            @if($product->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Description</small>
                            <p class="mb-0">{{ $product->description ?: 'No description available.' }}</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Pricing Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-tags me-2"></i>Pricing Information
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <small class="text-muted">Default Purchase Price</small>
                    <h5 class="fw-bold">₹{{ number_format((float)$product->default_purchase_price, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Retail Selling Price</small>
                    <h5 class="fw-bold">₹{{ number_format((float)$product->default_selling_price, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Wholesale Selling Price</small>
                    <h5 class="fw-bold">₹{{ number_format((float)$product->wholesale_selling_price, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">MRP</small>
                    <h5 class="fw-bold">₹{{ number_format((float)$product->default_mrp, 2) }}</h5>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">GST Rate</small>
                    <h5 class="fw-bold">{{ number_format((float)$product->gst_rate, 2) }}%</h5>
                </div>

            </div>
        </div>
    </div>

    {{-- Product Variants --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-layer-group me-2"></i>Product Variants
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead style="background:#FAF8F5;">
                        <tr>
                            <th>#</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>Variant SKU</th>
                            <th>Barcode</th>
                            <th>Purchase Price</th>
                            <th>Selling Price</th>
                            <th>MRP</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($product->variants as $index => $variant)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $variant->size?->size_name ?? '—' }}</td>
                                <td>{{ $variant->colour?->colour_name ?? '—' }}</td>
                                <td>{{ $variant->sku }}</td>
                                <td>{{ $variant->barcode }}</td>
                                <td>₹{{ number_format((float)$variant->purchase_price, 2) }}</td>
                                <td>₹{{ number_format((float)$variant->selling_price, 2) }}</td>
                                <td>₹{{ number_format((float)$variant->mrp, 2) }}</td>
                                <td>
                                    @if($variant->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No product variants found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    
    </div>

    {{-- Branch-wise Stock --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-store me-2"></i>Branch-wise Stock
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead style="background:#FAF8F5;">
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Variant SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>Quantity</th>
                            <th>Reserved</th>
                            <th>Available</th>
                            <th>Minimum Stock</th>
                            <th>Maximum Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $stockIndex = 0; @endphp

                        @foreach($product->variants as $variant)
                            @foreach($variant->branchStocks as $stock)
                                <tr>
                                    <td>{{ ++$stockIndex }}</td>
                                    <td>
                                        {{ $stock->branch?->branch_name ?? 'Unknown Branch' }}
                                    </td>
                                    <td>{{ $variant->sku }}</td>
                                    <td>{{ $variant->size?->size_name ?? '—' }}</td>
                                    <td>{{ $variant->colour?->colour_name ?? '—' }}</td>
                                    <td>{{ number_format((float)$stock->quantity, 3) }}</td>
                                    <td>{{ number_format((float)$stock->reserved_quantity, 3) }}</td>
                                    <td class="fw-bold">
                                        {{ number_format((float)$stock->quantity - (float)$stock->reserved_quantity, 3) }}
                                    </td>
                                    <td>{{ number_format((float)$stock->minimum_stock, 3) }}</td>
                                    <td>{{ $stock->maximum_stock !== null ? number_format((float)$stock->maximum_stock, 3) : '—' }}</td>
                                </tr>
                            @endforeach
                        @endforeach

                        @if($stockIndex === 0)
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No branch stock records found for this product.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Product Sales History --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-shopping-cart me-2"></i>Sales History
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead style="background:#FAF8F5;">
                        <tr>
                            <th>#</th>
                            <th>Invoice Number</th>
                            <th>Date</th>
                            <th>Branch</th>
                            <th>Variant SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>Quantity</th>
                            <th>Unit Price (INR)</th>
                            <th>Total (INR)</th>
                            <th>Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesHistory as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->sale?->invoice_number ?? '—' }}</td>
                                <td>{{ $item->sale?->sale_date?->format('d-m-Y') ?? '—' }}</td>
                                <td>{{ $item->sale?->branch?->branch_name ?? '—' }}</td>
                                <td>{{ $item->productVariant?->sku ?? $item->sku ?? '—' }}</td>
                                <td>{{ $item->productVariant?->size?->size_name ?? '—' }}</td>
                                <td>{{ $item->productVariant?->colour?->colour_name ?? '—' }}</td>
                                <td>{{ number_format((float)$item->quantity, 3) }}</td>
                                <td>{{ number_format((float)$item->unit_price, 2) }}</td>
                                <td class="fw-bold">{{ number_format((float)$item->total_amount, 2) }}</td>
                                <td>{{ $item->sale?->status ?? '—' }}</td>
                                <td>{{ $item->sale?->payment_status ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    No sales history found for this product.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Product Purchase History --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0" style="color:#102542;font-weight:700;">
                <i class="fas fa-truck-loading me-2"></i>Purchase History
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead style="background:#FAF8F5;">
                        <tr>
                            <th>#</th>
                            <th>Purchase Number</th>
                            <th>Supplier Invoice</th>
                            <th>Date</th>
                            <th>Branch</th>
                            <th>Variant SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th>Ordered Qty</th>
                            <th>Received Qty</th>
                            <th>Unit Price (INR)</th>
                            <th>Total (INR)</th>
                            <th>Status</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchaseHistory as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->purchase?->purchase_number ?? '—' }}</td>
                                <td>{{ $item->purchase?->supplier_invoice_number ?? '—' }}</td>
                                <td>{{ $item->purchase?->purchase_date?->format('d-m-Y') ?? '—' }}</td>
                                <td>{{ $item->purchase?->branch?->branch_name ?? '—' }}</td>
                                <td>{{ $item->productVariant?->sku ?? '—' }}</td>
                                <td>{{ $item->productVariant?->size?->size_name ?? '—' }}</td>
                                <td>{{ $item->productVariant?->colour?->colour_name ?? '—' }}</td>
                                <td>{{ number_format((float)$item->quantity, 3) }}</td>
                                <td>{{ number_format((float)$item->received_quantity, 3) }}</td>
                                <td>{{ number_format((float)$item->unit_price, 2) }}</td>
                                <td class="fw-bold">{{ number_format((float)$item->total_amount, 2) }}</td>
                                <td>{{ $item->purchase?->status ?? '—' }}</td>
                                <td>{{ $item->purchase?->payment_status ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center text-muted py-4">
                                    No purchase history found for this product.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div>
@endsection

