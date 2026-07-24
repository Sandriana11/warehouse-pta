@extends('layouts.app')

@section('title', 'Items')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Item Management</h2>
        <p class="text-muted mb-0">Manage warehouse inventory, item stock, and item movement.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->hasGlobalLocationAccess())
            <a href="{{ route('assets.create') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Add Item
            </a>
        @endif

        @if(auth()->user()->role !== 'user')
            <a href="{{ route('assets.download', request()->query()) }}" class="btn btn-info text-white shadow-sm">
                <i class="bi bi-download"></i> Download CSV
            </a>

            <a href="{{ route('assets.export-pdf', request()->query()) }}" class="btn btn-danger shadow-sm">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="dashboard-card mb-4">
    <form action="{{ route('assets.index') }}" method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Category</label>
                <select name="category_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Location</label>
                <select name="location_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All Location</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Item Type</label>
                <select name="item_type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Type</option>
                    <option value="consumable" {{ request('item_type') == 'consumable' ? 'selected' : '' }}>Consumable</option>
                    <option value="borrowable" {{ request('item_type') == 'borrowable' ? 'selected' : '' }}>Borrowable</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Search</label>
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search item..."
                           value="{{ request('search') }}">

                    <button class="btn btn-dark" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="dashboard-card">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
        <div class="text-muted small">
            Showing
            <strong>{{ $assets->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $assets->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $assets->total() }}</strong>
            entries
        </div>

        <a href="{{ route('assets.index') }}" class="btn btn-light shadow-sm">
            Reset Filter
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle inventory-table mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Item Code</th>
                    <th>Photo</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Current Stock</th>
                    <th>Min Stock</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Stock Status</th>
                    <th>Status</th>
                    <th>Documents</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($assets as $asset)
                    @php
                        $stock = auth()->user()->hasGlobalLocationAccess()
                            ? (int) ($asset->current_stock ?? 0)
                            : (int) $asset->locations->sum(fn ($location) => $location->pivot->quantity ?? 0);
                        $minimumStock = (int) ($asset->minimum_stock ?? 0);

                        $isOutOfStock = $stock <= 0;
                        $isLowStock = !$isOutOfStock && $minimumStock > 0 && $stock <= $minimumStock;

                        $stockClass = $isOutOfStock
                            ? 'bg-dark text-white'
                            : ($isLowStock ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success');

                        $stockLabel = $isOutOfStock
                            ? 'Out of Stock'
                            : ($isLowStock ? 'Low Stock' : 'Available');

                        $statusClass = match($asset->status) {
                            'active' => 'bg-success-subtle text-success',
                            'idle' => 'bg-secondary-subtle text-secondary',
                            'borrowed' => 'bg-info-subtle text-info',
                            'under_maintenance' => 'bg-warning-subtle text-warning',
                            'damaged' => 'bg-danger-subtle text-danger',
                            'lost' => 'bg-dark text-white',
                            'disposal' => 'bg-secondary text-white',
                            default => 'bg-light text-dark',
                        };

                        $typeClass = $asset->item_type === 'borrowable'
                            ? 'bg-primary-subtle text-primary'
                            : 'bg-success-subtle text-success';
                    @endphp

                    <tr>
                        <td>{{ $assets->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $asset->asset_code }}</strong>
                        </td>

                        <td>
                            @if($asset->photo)
                                <img src="{{ asset('storage/' . $asset->photo) }}"
                                     alt="Item Photo"
                                     width="48"
                                     height="48"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.hidden=true;this.nextElementSibling?.classList.remove('d-none')"
                                     class="item-photo">
                                <div class="item-photo-placeholder d-none"><i class="bi bi-box-seam"></i></div>
                            @else
                                <div class="item-photo-placeholder">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="fw-semibold">{{ $asset->asset_name }}</div>
                            @if($asset->model)
                                <small class="text-muted">{{ $asset->model }}</small>
                            @endif
                        </td>

                        <td>{{ $asset->category->name ?? '-' }}</td>

                        <td>
                            {{ $asset->unit->code ?? '-' }}
                        </td>

                        <td>
                            <strong>{{ $stock }}</strong>
                        </td>

                        <td>
                            {{ $minimumStock }}
                        </td>

                        <td>{{ $asset->locations->pluck('name')->join(', ') ?: ($asset->location->name ?? '-') }}</td>

                        <td>
                            <span class="badge {{ $typeClass }}">
                                {{ ucwords($asset->item_type ?? 'consumable') }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $stockClass }}">
                                {{ $stockLabel }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $statusClass }}">
                                {{ ucwords(str_replace('_', ' ', $asset->status)) }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-1 document-buttons">
                                @if($asset->reference_file_path)
                                    <a target="_blank" rel="noopener" href="{{ route('assets.reference', $asset) }}" class="btn btn-sm btn-outline-primary" title="{{ $asset->reference_file_original_name }}">
                                        <i class="bi bi-paperclip me-1"></i>Reference
                                    </a>
                                @endif
                                @if($asset->po_file_path)
                                    <a target="_blank" rel="noopener" href="{{ route('assets.document', [$asset, 'po']) }}" class="btn btn-sm btn-outline-success" title="{{ $asset->po_file_original_name }}">
                                        <i class="bi bi-file-earmark-text me-1"></i>PO
                                    </a>
                                @endif
                                @if($asset->do_file_path)
                                    <a target="_blank" rel="noopener" href="{{ route('assets.document', [$asset, 'do']) }}" class="btn btn-sm btn-outline-warning" title="{{ $asset->do_file_original_name }}">
                                        <i class="bi bi-file-earmark-check me-1"></i>DO
                                    </a>
                                @endif
                                @if(!$asset->reference_file_path && !$asset->po_file_path && !$asset->do_file_path)
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>

                        <td>
                            <div class="action-buttons justify-content-center">
                                <a href="{{ route('assets.show', $asset->id) }}"
                                   class="btn btn-sm btn-info text-white shadow-sm"
                                   title="View Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('assets.label', $asset->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-dark shadow-sm"
                                   title="Print QR Label">
                                    <i class="bi bi-qr-code"></i>
                                </a>

                                <a href="{{ route('assets.edit', $asset->id) }}"
                                   class="btn btn-sm btn-light shadow-sm"
                                   title="Edit Item">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('assets.destroy', $asset->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this item?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger shadow-sm"
                                            title="Delete Item">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="text-center py-5 text-muted">
                            No item data found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="asset-pagination">
        <div class="text-muted small">
            Showing
            <strong>{{ $assets->firstItem() ?? 0 }}</strong>
            to
            <strong>{{ $assets->lastItem() ?? 0 }}</strong>
            of
            <strong>{{ $assets->total() }}</strong>
            results
        </div>

        <div>
            {{ $assets->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .inventory-table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
        padding: 14px 12px;
    }

    .inventory-table tbody td {
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        padding: 13px 12px;
        white-space: nowrap;
    }

    .dashboard-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 24px;
        border: 1px solid #eef2f7;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .form-select,
    .form-control {
        border-radius: 12px;
        font-size: 14px;
        min-height: 42px;
    }

    .btn {
        border-radius: 10px;
    }

    .item-photo,
    .item-photo-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
    }

    .item-photo-placeholder {
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .action-buttons .btn {
        width: 31px;
        height: 31px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .action-buttons form {
        margin: 0;
    }

    .document-buttons {
        min-width: 145px;
    }

    .document-buttons .btn {
        white-space: nowrap;
    }

    .asset-pagination {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .asset-pagination .pagination {
        margin-bottom: 0;
    }

    .asset-pagination .page-link {
        border-radius: 8px;
        margin: 0 3px;
        font-size: 13px;
        min-width: 34px;
        text-align: center;
    }

    .asset-pagination svg {
        width: 14px !important;
        height: 14px !important;
    }
</style>
@endpush
