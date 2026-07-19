@extends('layouts.app')

@section('title', 'Bins')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Bin Management</h2>
        <p class="text-muted mb-0">
            Manage storage bins inside each rack.
        </p>
    </div>

    <a href="{{ route('bins.create') }}"
       class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i>
        Add Bin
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
            <strong>{{ $bins->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $bins->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $bins->total() }}</strong>
            bins
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle bin-table mb-0">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Bin Code</th>
                    <th>Bin Name</th>
                    <th>Rack</th>
                    <th>Warehouse</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bins as $bin)
                    <tr>
                        <td>
                            {{ $bins->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="fw-bold text-primary">
                                {{ $bin->bin_code }}
                            </span>
                        </td>

                        <td>
                            {{ $bin->bin_name }}
                        </td>

                        <td>
                            {{ $bin->rack->rack_name ?? '-' }}
                        </td>

                        <td>
                            {{ $bin->rack->warehouse->warehouse_name ?? '-' }}
                        </td>

                        <td>
                            {{ $bin->rack->warehouse->location->name ?? '-' }}
                        </td>

                        <td>
                            @if($bin->is_active)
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
                            {{ \Illuminate\Support\Str::limit($bin->description ?? '-', 45) }}
                        </td>

                        <td>
                            <div class="action-buttons justify-content-center">

                                <a href="{{ route('bins.show', $bin->id) }}"
                                   class="btn btn-sm btn-info text-white shadow-sm"
                                   title="View Bin">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('bins.edit', $bin->id) }}"
                                   class="btn btn-sm btn-warning text-white shadow-sm"
                                   title="Edit Bin">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('bins.destroy', $bin->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this bin?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger shadow-sm"
                                            title="Delete Bin">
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
                                <i class="bi bi-box"
                                   style="font-size: 48px;">
                                </i>
                            </div>

                            <div class="fw-semibold mb-2">
                                No bin data found.
                            </div>

                            <a href="{{ route('bins.create') }}"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i>
                                Add First Bin
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="bin-pagination">

        <div class="text-muted small">
            Showing
            <strong>{{ $bins->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $bins->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $bins->total() }}</strong>
            results
        </div>

        <div>
            {{ $bins->links('pagination::bootstrap-5') }}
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

    .bin-table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .bin-table tbody td {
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

    .bin-pagination {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .bin-pagination .pagination {
        margin-bottom: 0;
    }

    .btn {
        border-radius: 10px;
    }
</style>
@endpush