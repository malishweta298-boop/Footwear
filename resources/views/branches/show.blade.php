
@extends('layouts.admin')

@section('title', 'Branch Details')
@section('page-title', 'Branch Details')

@section('content')

<div class="container-fluid">

    <style>
        .branch-details {
            background: #fff;
            border: 1px solid #E8E3D9;
            border-radius: 12px;
            padding: 24px;
        }

        .branch-details .detail-label {
            color: #777;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 6px;
        }

        .branch-details .detail-value {
            color: #252525;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 22px;
            overflow-wrap: anywhere;
        }

        .branch-details .section-title {
            color: #252525;
            font-size: 16px;
            font-weight: 700;
            border-bottom: 1px solid #E8E3D9;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .branch-details .btn-gold {
            background: #D6A84F;
            border-color: #D6A84F;
            color: #252525;
            font-weight: 600;
        }

        .branch-details .btn-gold:hover {
            background: #C3973F;
            border-color: #C3973F;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

        <div>
            <h4 class="fw-bold mb-1">Branch Information</h4>
            <p class="text-muted mb-0">View complete branch details.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('branches.index') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('branches.edit', $branch) }}"
               class="btn btn-gold">
                <i class="fas fa-edit me-1"></i> Edit Branch
            </a>
        </div>

    </div>

    <div class="branch-details">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    {{ $branch->branch_name }}
                </h4>

                <span class="text-muted">
                    Branch Code: {{ $branch->branch_code }}
                </span>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                @if($branch->is_main_branch)
                    <span class="badge bg-warning text-dark p-2">
                        Main Branch
                    </span>
                @endif

                @if($branch->is_active)
                    <span class="badge bg-success p-2">Active</span>
                @else
                    <span class="badge bg-danger p-2">Inactive</span>
                @endif

            </div>

        </div>

        <h5 class="section-title">Company Information</h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Company Name</div>
                <div class="detail-value">
                    {{ $branch->company->name ?? 'Not available' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Branch Code</div>
                <div class="detail-value">
                    {{ $branch->branch_code }}
                </div>
            </div>

        </div>

        <h5 class="section-title">Branch Manager Information</h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Manager Name</div>
                <div class="detail-value">
                    {{ $branch->manager->name ?? 'Not Assigned' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Manager Email</div>
                <div class="detail-value">
                    {{ $branch->manager->email ?? 'Not available' }}
                </div>
            </div>

        </div>

        <h5 class="section-title">Contact Information</h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Email Address</div>
                <div class="detail-value">
                    {{ $branch->email ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Phone Number</div>
                <div class="detail-value">
                    {{ $branch->phone ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">GST Number</div>
                <div class="detail-value">
                    {{ $branch->gst_number ?: 'Not provided' }}
                </div>
            </div>

        </div>

        <h5 class="section-title">Address Information</h5>

        <div class="row">

            <div class="col-md-12">
                <div class="detail-label">Full Address</div>
                <div class="detail-value">
                    {{ $branch->address ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-label">City</div>
                <div class="detail-value">
                    {{ $branch->city ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-label">State</div>
                <div class="detail-value">
                    {{ $branch->state ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="detail-label">Pincode</div>
                <div class="detail-value">
                    {{ $branch->pincode ?: 'Not provided' }}
                </div>
            </div>

        </div>

        <h5 class="section-title">Branch Settings</h5>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-label">Branch Type</div>
                <div class="detail-value">
                    {{ $branch->is_main_branch ? 'Main Branch' : 'Regular Branch' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    {{ $branch->is_active ? 'Active' : 'Inactive' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Opening Date</div>
                <div class="detail-value">
                    {{ $branch->opening_date
                        ? \Carbon\Carbon::parse($branch->opening_date)->format('d M Y')
                        : 'Not provided' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Created At</div>
                <div class="detail-value">
                    {{ $branch->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-label">Last Updated</div>
                <div class="detail-value">
                    {{ $branch->updated_at?->format('d M Y, h:i A') ?? 'Not available' }}
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
