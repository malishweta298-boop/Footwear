
@extends('layouts.admin')

@section('title', 'Branch Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Branch Management</h3>
            <p class="text-muted mb-0">
                {{ auth()->user()->branch_id ? 'View your assigned branch' : 'Manage all company branches' }}
            </p>
        </div>

        @if(auth()->user()->branch_id === null)
            <a href="{{ route('branches.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Branch
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                {{ auth()->user()->branch_id ? 'Assigned Branch' : 'All Branches' }}
            </h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Branch Code</th>
                        <th>Branch Name</th>
                        <th>Company</th>
                        <th>Branch Manager</th>
                        <th>City</th>
                        <th>Opening Date</th>
                        <th>Main Branch</th>
                        <th>Status</th>
                        <th width="190">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>{{ $branches->firstItem() + $loop->index }}</td>

                            <td>{{ $branch->branch_code }}</td>

                            <td>{{ $branch->branch_name }}</td>

                            <td>{{ $branch->company->name ?? '-' }}</td>

                            <td>
                                @if($branch->manager)
                                    <strong>{{ $branch->manager->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $branch->manager->email }}
                                    </small>
                                @else
                                    <span class="badge bg-secondary">Not Assigned</span>
                                @endif
                            </td>

                            <td>{{ $branch->city ?? '-' }}</td>

                            <td>
                                {{ $branch->opening_date
                                    ? \Carbon\Carbon::parse($branch->opening_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($branch->is_main_branch)
                                    <span class="badge bg-primary">Main</span>
                                @else
                                    <span class="badge bg-secondary">Branch</span>
                                @endif
                            </td>

                            <td>
                                @if($branch->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('branches.show', $branch->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if(auth()->user()->branch_id === null)
                                    <a href="{{ route('branches.invoice-sequences.index', $branch->id) }}"
                                       class="btn btn-sm btn-dark"
                                       title="Invoice Series">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>

                                    <a href="{{ route('branches.edit', $branch->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('branches.toggle-status', $branch->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-secondary"
                                                title="Change Status">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('branches.destroy', $branch->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this branch?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No branches found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $branches->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
