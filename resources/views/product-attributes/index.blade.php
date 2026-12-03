
@extends('layouts.admin')

@section('title', 'Size & Colour Management')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Size & Colour Management</h3>
        <p class="text-muted mb-0">Manage footwear sizes and product colours in one place.</p>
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

    {{-- SIZE MANAGEMENT --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Size Management</h5>
                <small class="text-muted">Manage UK, US, EU and other size systems.</small>
            </div>

            <a href="{{ route('sizes.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add Size
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Size Name</th>
                        <th>Code</th>
                        <th>System</th>
                        <th>Variants</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sizes as $size)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $size->size_name }}</td>
                            <td>{{ $size->size_code }}</td>
                            <td>{{ $size->size_system }}</td>
                            <td>{{ $size->variants_count }}</td>
                            <td>
                                <span class="badge {{ $size->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $size->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('sizes.edit', $size) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('sizes.destroy', $size) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this size?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No sizes found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sizes->hasPages())
            <div class="card-footer bg-white">
                {{ $sizes->links() }}
            </div>
        @endif
    </div>

    {{-- COLOUR MANAGEMENT --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Colour Management</h5>
                <small class="text-muted">Manage product colours and HEX codes.</small>
            </div>

            <a href="{{ route('colours.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add Colour
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Colour</th>
                        <th>Colour Code</th>
                        <th>HEX Code</th>
                        <th>Variants</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($colours as $colour)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="border rounded-circle"
                                          style="width:25px;height:25px;display:inline-block;background:{{ $colour->hex_code ?: '#ffffff' }};">
                                    </span>
                                    <strong>{{ $colour->colour_name }}</strong>
                                </div>
                            </td>
                            <td>{{ $colour->colour_code }}</td>
                            <td>{{ $colour->hex_code ?: '—' }}</td>
                            <td>{{ $colour->variants_count }}</td>
                            <td>
                                <span class="badge {{ $colour->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $colour->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('colours.edit', $colour) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('colours.destroy', $colour) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this colour?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No colours found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($colours->hasPages())
            <div class="card-footer bg-white">
                {{ $colours->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
