@extends('layouts.app')

@section('title', 'Vendors')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Vendors</h2>
        <p class="text-muted mb-0">Manage vendor and supplier data</p>
    </div>

    <a href="{{ route('vendors.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Add Vendor
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle enterprise-table">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($vendors as $vendor)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $vendor->name }}</strong></td>
                        <td>{{ $vendor->code }}</td>
                        <td>{{ $vendor->contact_person }}</td>
                        <td>{{ $vendor->phone }}</td>
                        <td>{{ $vendor->email }}</td>
                        <td>
                            @if($vendor->is_active)
                                <span class="badge bg-success-subtle text-success">Active</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            No vendors found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection