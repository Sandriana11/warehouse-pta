@extends('layouts.app')

@section('title', 'Rack Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">
            {{ $rack->rack_name }}
        </h2>

        <p class="text-muted mb-0">
            Rack detail, bin structure, and stored items.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('racks.edit', $rack->id) }}"
           class="btn btn-warning text-white shadow-sm">
            <i class="bi bi-pencil"></i>
            Edit Rack
        </a>

        <a href="{{ route('racks.index') }}"
           class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- RACK INFORMATION --}}
    <div class="col-lg-4">
        <div class="dashboard-card h-100">

            <div class="section-title">
                <i class="bi bi-layout-three-columns"></i>
                Rack Information
            </div>

            <div class="detail-list">

                <div class="detail-item">
                    <span class="detail-label">Rack Code</span>
                    <span class="detail-value">
                        {{ $rack->rack_code }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Rack Name</span>
                    <span class="detail-value">
                        {{ $rack->rack_name }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Location</span>
                    <span class="detail-value">
                        {{ $rack->warehouse->location->name ?? '-' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Warehouse</span>
                    <span class="detail-value">
                        {{ $rack->warehouse->warehouse_name ?? '-' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">
                        @if($rack->is_active)
                            <span class="badge bg-success-subtle text-success">
                                Active
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">
                                Inactive
                            </span>
                        @endif
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Created At</span>
                    <span class="detail-value">
                        {{ optional($rack->created_at)->format('d M Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="detail-item detail-item-column">
                    <span class="detail-label">Description</span>
                    <span class="detail-value description-text">
                        {{ $rack->description ?: '-' }}
                    </span>
                </div>

            </div>

            <div class="hierarchy-box mt-4">
                <div class="fw-semibold mb-3">
                    Storage Hierarchy
                </div>

                <div class="hierarchy-flow">
                    <span>
                        {{ $rack->warehouse->location->name ?? 'Location' }}
                    </span>

                    <i class="bi bi-arrow-right"></i>

                    <span>
                        {{ $rack->warehouse->warehouse_name ?? 'Warehouse' }}
                    </span>

                    <i class="bi bi-arrow-right"></i>

                    <span class="active-step">
                        {{ $rack->rack_name }}
                    </span>

                    <i class="bi bi-arrow-right"></i>

                    <span>
                        Bin
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- KPI AND BIN LIST --}}
    <div class="col-lg-8">

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box"></i>
                    </div>

                    <div>
                        <div class="stat-value">
                            {{ $rack->bins->count() }}
                        </div>

                        <div class="stat-label">
                            Total Bin
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <div class="stat-value">
                            {{ $rack->assets->count() }}
                        </div>

                        <div class="stat-label">
                            Total Item
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div>
                        <div class="stat-value">
                            {{ $rack->bins->where('is_active', true)->count() }}
                        </div>

                        <div class="stat-label">
                            Active Bin
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="dashboard-card mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1">Bin List</h5>
                    <p class="text-muted mb-0 small">
                        Bins registered inside this rack.
                    </p>
                </div>

                <a href="{{ route('bins.create') }}"
                   class="btn btn-primary btn-sm shadow-sm">
                    <i class="bi bi-plus-circle"></i>
                    Add Bin
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle rack-detail-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bin Code</th>
                            <th>Bin Name</th>
                            <th>Total Item</th>
                            <th>Status</th>
                            <th>Description</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rack->bins as $bin)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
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
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $bin->assets_count ?? $bin->assets->count() }}
                                        Item
                                    </span>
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
                                    {{ \Illuminate\Support\Str::limit($bin->description ?? '-', 40) }}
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

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-box"
                                       style="font-size: 44px;">
                                    </i>

                                    <div class="fw-semibold mt-3 mb-2">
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

        </div>

        <div class="dashboard-card">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">Stored Items</h5>
                <p class="text-muted mb-0 small">
                    Items currently assigned to this rack.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table align-middle rack-detail-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Bin</th>
                            <th>Stock</th>
                            <th>Unit</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rack->assets as $asset)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <a href="{{ route('assets.show', $asset->id) }}"
                                       class="fw-bold text-decoration-none">
                                        {{ $asset->asset_code }}
                                    </a>
                                </td>

                                <td>
                                    {{ $asset->asset_name }}
                                </td>

                                <td>
                                    {{ $asset->bin->bin_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $asset->current_stock ?? 0 }}
                                </td>

                                <td>
                                    {{ $asset->unit->code ?? $asset->unit->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ ucwords(str_replace('_', ' ', $asset->status ?? '-')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-5 text-muted">
                                    No items are assigned to this rack.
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

@push('styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
        border-bottom: 1px solid #eef2f7;
    }

    .section-title i {
        color: #2563eb;
        font-size: 17px;
    }

    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        gap: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item-column {
        flex-direction: column;
        gap: 6px;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-value {
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
    }

    .detail-item-column .detail-value {
        text-align: left;
    }

    .description-text {
        line-height: 1.6;
        font-weight: 500;
    }

    .hierarchy-box {
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .hierarchy-flow {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .hierarchy-flow span {
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .hierarchy-flow .active-step {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .hierarchy-flow i {
        color: #94a3b8;
    }

    .stat-card {
        height: 100%;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 12px;
        font-size: 20px;
    }

    .stat-value {
        color: #0f172a;
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    .stat-label {
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .rack-detail-table thead th {
        background: #f8fafc;
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rack-detail-table tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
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

    .btn {
        border-radius: 10px;
    }
</style>
@endpush