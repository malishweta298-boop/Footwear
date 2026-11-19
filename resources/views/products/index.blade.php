
@extends('layouts.admin')

@section('title', 'All Products')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">All Products</h3>
            <p class="text-muted mb-0">Manage your footwear product catalogue, prices and variants.</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
    </div>

    {{-- Notifications --}}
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

    {{-- Search and Filters --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('products.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="form-label">Search Products</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search name, product code, model, SKU or barcode..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Product Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Products Table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-shoe-prints me-2"></i> Product Catalogue
            </h5>
            <span class="badge bg-primary">
                {{ $products->total() }} Products
            </span>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="55">#</th>
                        <th width="85">Image</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Gender / Type</th>
                        <th>Purchase Price</th>
                        <th>Retail Price</th>
                        <th>Wholesale Price</th>
                        <th>Variants</th>
                        <th>Status</th>
                        <th width="145">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>

                            <td>
                                @if($product->image)
                                    <img
                                        src="{{ $product->image }}"
                                        alt="{{ $product->product_name }}"
                                        style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                                    >
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                         style="width:60px;height:60px;">
                                        <i class="fas fa-shoe-prints text-muted fa-lg"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $product->product_name }}</strong>
                                <div class="small text-muted">
                                    Code: {{ $product->product_code }}
                                </div>
                                @if($product->model_number)
                                    <div class="small text-muted">
                                        Model: {{ $product->model_number }}
                                    </div>
                                @endif
                            </td>

                            <td>{{ $product->category->category_name ?? '—' }}</td>

                            <td>{{ $product->brand->brand_name ?? '—' }}</td>

                            <td>
                                {{ $product->gender ?? '—' }}
                                <div class="small text-muted">{{ $product->shoe_type ?? '—' }}</div>
                            </td>

                            <td>₹{{ number_format((float) $product->default_purchase_price, 2) }}</td>

                            <td>₹{{ number_format((float) $product->default_selling_price, 2) }}</td>

                            <td>₹{{ number_format((float) $product->wholesale_selling_price, 2) }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $product->variants->count() }}
                                </span>
                            </td>

                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="btn btn-sm btn-info"
                                       title="View Product">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete Product">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-5">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <h5>No Products Found</h5>
                                <p class="text-muted mb-3">
                                    No products match your search. Add your first footwear product.
                                </p>
                                <a href="{{ route('products.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Add First Product
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="card-footer">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
