
@extends('layouts.admin')

@section('title', 'Staff Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Staff Management</h3>
            <p class="text-muted mb-0">Manage your company staff members.</p>
        </div>

        <a href="{{ route('staff.create') }}" class="btn btn-warning">
            <i class="fas fa-user-plus me-1"></i> Add Staff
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

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('staff.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Search Staff</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by name or email"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Filter by Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->branch_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-dark">
                            <i class="fas fa-search me-1"></i> Search
                        </button>

                        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Staff Members</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Staff Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th>Joined Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($staff as $index => $member)
                            <tr>
                                <td>{{ $staff->firstItem() + $index }}</td>

                                <td>
                                    <strong>{{ $member->name }}</strong>
                                </td>

                                <td>{{ $member->email }}</td>

                                <td>{{ $member->company->name ?? 'N/A' }}</td>

                                <td>{{ $member->branch->branch_name ?? 'N/A' }}</td>

                                <td>{{ $member->created_at?->format('d M Y') }}</td>

                                <td class="text-center">
                                    <a href="{{ route('staff.edit', $member->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit Staff">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('staff.destroy', $member->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to remove this staff member?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Remove Staff">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <p class="mb-0">No staff members found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $staff->links() }}
        </div>
    </div>

</div>
@endsection
