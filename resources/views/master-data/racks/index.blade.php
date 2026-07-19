@extends('layouts.app')

@section('title', 'Racks')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Rack Management</h2>
        <p class="text-muted mb-0">
            Manage rack structures inside each warehouse.
        </p>
    </div>

    <a href="{{ route('racks.create') }}"
       class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i>
        Add Rack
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
            <strong>{{ $racks->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $racks->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $racks->total() }}</strong>
            racks
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle rack-table mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Rack Code</th>
                    <th>Rack Name</th>
                    <th>Warehouse</th>
                    <th>Location</th>
                    <th>Total Bin</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($racks as $rack)
                    <tr>
                        <td>
                            {{ $racks->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-bold text-primary">
                                {{ $rack->rack_code }}
                            </span>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $rack->rack_name }}
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-building me-1"></i>
                                {{ $rack->warehouse->warehouse_name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $rack->warehouse->location->name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info-subtle text-info">
                                {{ $rack->bins_count ?? 0 }} Bin
                            </span>
                        </td>

                        <td>
                            @if($rack->is_active)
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
                                {{ \Illuminate\Support\Str::limit($rack->description ?? '-', 45) }}
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons justify-content-center">

                                <a href="{{ route('racks.show', $rack->id) }}"
                                   class="btn btn-sm btn-info text-white shadow-sm"
                                   title="View Rack">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('racks.edit', $rack->id) }}"
                                   class="btn btn-sm btn-warning text-white shadow-sm"
                                   title="Edit Rack">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('racks.destroy', $rack->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this rack?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger shadow-sm"
                                            title="Delete Rack">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9"
                            class="text-center py-5 text-muted">

                            <div class="mb-3">
                                <i class="bi bi-layout-three-columns"
                                   style="font-size: 48px;">
                                </i>
                            </div>

                            <div class="fw-semibold mb-2">
                                No rack data found.
                            </div>

                            <a href="{{ route('racks.create') }}"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i>
                                Add First Rack
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="rack-pagination">

        <div class="text-muted small">
            Showing
            <strong>{{ $racks->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $racks->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $racks->total() }}</strong>
            results
        </div>

        <div>
            {{ $racks->links('pagination::bootstrap-5') }}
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

    .rack-table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .rack-table tbody td {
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

    .rack-pagination {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .rack-pagination .pagination {
        margin-bottom: 0;
    }

    .rack-pagination .page-link {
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