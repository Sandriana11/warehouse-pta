@extends('layouts.app')

@section('title', 'Warehouses')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Warehouse Management</h2>
        <p class="text-muted mb-0">
            Manage warehouse locations and storage structure.
        </p>
    </div>

    <a href="{{ route('warehouses.create') }}"
       class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i>
        Add Warehouse
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="dashboard-card">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
        <div class="text-muted small">
            Showing
            <strong>{{ $warehouses->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $warehouses->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $warehouses->total() }}</strong>
            warehouses
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle warehouse-table mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Warehouse Code</th>
                    <th>Warehouse Name</th>
                    <th>Location</th>
                    <th>Total Rack</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($warehouses as $warehouse)
                    <tr>
                        <td>
                            {{ $warehouses->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-bold text-primary">
                                {{ $warehouse->warehouse_code }}
                            </span>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $warehouse->warehouse_name }}
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $warehouse->location->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info-subtle text-info">
                                {{ $warehouse->racks_count ?? 0 }} Rack
                            </span>
                        </td>

                        <td>
                            @if($warehouse->is_active)
                                <span class="badge bg-success-subtle text-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="text-muted">
                                {{ \Illuminate\Support\Str::limit($warehouse->description ?? '-', 50) }}
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons justify-content-center">

                                <a href="{{ route('warehouses.show', $warehouse->id) }}"
                                   class="btn btn-sm btn-info text-white shadow-sm"
                                   title="View Warehouse">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('warehouses.edit', $warehouse->id) }}"
                                   class="btn btn-sm btn-warning text-white shadow-sm"
                                   title="Edit Warehouse">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('warehouses.destroy', $warehouse->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this warehouse?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger shadow-sm"
                                            title="Delete Warehouse">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8"
                            class="text-center py-5 text-muted">

                            <div class="mb-3">
                                <i class="bi bi-building"
                                   style="font-size: 48px;">
                                </i>
                            </div>

                            <div class="fw-semibold mb-2">
                                No warehouse data found.
                            </div>

                            <a href="{{ route('warehouses.create') }}"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i>
                                Add First Warehouse
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="warehouse-pagination">

        <div class="text-muted small">
            Showing
            <strong>{{ $warehouses->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $warehouses->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $warehouses->total() }}</strong>
            results
        </div>

        <div>
            {{ $warehouses->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .warehouse-table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .warehouse-table tbody td {
        padding: 13px 12px;
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
        border-bottom: 1px solid #f1f5f9;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .action-buttons .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
    }

    .action-buttons form {
        margin: 0;
    }

    .warehouse-pagination {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .warehouse-pagination .pagination {
        margin-bottom: 0;
    }

    .warehouse-pagination .page-link {
        border-radius: 8px;
        margin: 0 3px;
        font-size: 13px;
        min-width: 34px;
        text-align: center;
    }

    .btn {
        border-radius: 10px;
    }
</style>
@endpush