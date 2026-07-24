@extends('layouts.app')

@section('title', 'Edit Item')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Edit Item</h2>
        <p class="text-muted mb-0">
            Update item information, stock, and storage position.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('assets.show', $asset->id) }}"
           class="btn btn-info text-white shadow-sm">
            <i class="bi bi-eye"></i>
            View Detail
        </a>

        <a href="{{ route('assets.index') }}"
           class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
        <strong>There are some errors:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="dashboard-card">

    <form action="{{ route('assets.update', $asset->id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="itemForm">

        @csrf
        @method('PUT')

        {{-- ITEM INFORMATION --}}
        <div class="section-title">
            <i class="bi bi-box-seam"></i>
            Item Information
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Code <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="asset_code"
                       class="form-control @error('asset_code') is-invalid @enderror"
                       value="{{ old('asset_code', $asset->asset_code) }}"
                       maxlength="255"
                       required>

                @error('asset_code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-5 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="asset_name"
                       class="form-control @error('asset_name') is-invalid @enderror"
                       value="{{ old('asset_name', $asset->asset_name) }}"
                       maxlength="255"
                       required>

                @error('asset_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Model / Specification
                </label>

                <input type="text"
                       name="model"
                       class="form-control @error('model') is-invalid @enderror"
                       value="{{ old('model', $asset->model) }}"
                       placeholder="Example: Logitech M331"
                       maxlength="255">

                @error('model')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- CLASSIFICATION --}}
        <div class="section-title mt-2">
            <i class="bi bi-database"></i>
            Item Classification
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Category <span class="text-danger">*</span>
                </label>

                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror"
                        required>

                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ (string) old('category_id', $asset->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Brand
                </label>

                <select name="brand_id"
                        class="form-select @error('brand_id') is-invalid @enderror">

                    <option value="">No Brand</option>

                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ (string) old('brand_id', $asset->brand_id) === (string) $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach

                </select>

                @error('brand_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Unit <span class="text-danger">*</span>
                </label>

                <select name="unit_id"
                        class="form-select @error('unit_id') is-invalid @enderror"
                        required>

                    <option value="">Select Unit</option>

                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}"
                            {{ (string) old('unit_id', $asset->unit_id) === (string) $unit->id ? 'selected' : '' }}>

                            {{ $unit->name }}

                            @if($unit->code)
                                ({{ $unit->code }})
                            @endif
                        </option>
                    @endforeach

                </select>

                @error('unit_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Supplier
                </label>

                <select name="supplier_id"
                        class="form-select @error('supplier_id') is-invalid @enderror">

                    <option value="">No Supplier</option>

                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ (string) old('supplier_id', $asset->supplier_id) === (string) $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach

                </select>

                @error('supplier_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- STORAGE LOCATION --}}
        <div class="section-title mt-2">
            <i class="bi bi-geo-alt"></i>
            Storage Location
        </div>

        <div class="storage-flow mb-4">
            <span>Location</span>
            <i class="bi bi-arrow-right"></i>
            <span>Warehouse</span>
            <i class="bi bi-arrow-right"></i>
            <span>Rack</span>
            <i class="bi bi-arrow-right"></i>
            <span>Bin</span>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Location <span class="text-danger">*</span>
                </label>

                <select name="location_id"
                        id="location_id"
                        class="form-select @error('location_id') is-invalid @enderror"
                        required>

                    <option value="">Select Location</option>

                    @foreach($locations as $location)
                        <option value="{{ $location->id }}"
                            {{ (string) old('location_id', $asset->location_id) === (string) $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach

                </select>

                @error('location_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col-lg-6 mb-4">
                <label class="form-label fw-semibold">Location Allocation <span class="text-danger">*</span></label>
                @php($assigned = old('location_ids', $asset->locations->pluck('id')->all()))
                @foreach($locations as $location)
                    @php($pivot = $asset->locations->firstWhere('id', $location->id)?->pivot)
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input class="form-check-input mt-0" type="checkbox" name="location_ids[]" value="{{ $location->id }}" @checked(in_array($location->id, $assigned))>
                        </div>
                        <span class="input-group-text flex-grow-1 justify-content-start">{{ $location->name }}</span>
                        <input type="number" min="0" step="1" name="allocation_quantities[{{ $location->id }}]" value="{{ old('allocation_quantities.'.$location->id, $pivot?->quantity ?? 0) }}" class="form-control" aria-label="Quantity at {{ $location->name }}">
                    </div>
                @endforeach
                @error('location_ids')<div class="text-danger small">{{ $message }}</div>@enderror
                <small class="text-muted">Total quantity is synchronized from these allocations. Locations with reserved or borrowed stock cannot be removed.</small>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Warehouse <span class="text-danger">*</span>
                </label>

                <select name="warehouse_id"
                        id="warehouse_id"
                        class="form-select @error('warehouse_id') is-invalid @enderror"
                        required>

                    <option value="">Select Warehouse</option>

                    @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}"
                            {{ (string) old('warehouse_id', $asset->warehouse_id) === (string) $warehouse->id ? 'selected' : '' }}>
                            {{ $warehouse->warehouse_code }}
                            -
                            {{ $warehouse->warehouse_name }}
                        </option>
                    @endforeach

                </select>

                @error('warehouse_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Rack <span class="text-danger">*</span>
                </label>

                <select name="rack_id"
                        id="rack_id"
                        class="form-select @error('rack_id') is-invalid @enderror"
                        required>

                    <option value="">Select Rack</option>

                    @foreach($racks as $rack)
                        <option value="{{ $rack->id }}"
                            {{ (string) old('rack_id', $asset->rack_id) === (string) $rack->id ? 'selected' : '' }}>
                            {{ $rack->rack_code }}
                            -
                            {{ $rack->rack_name }}
                        </option>
                    @endforeach

                </select>

                @error('rack_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Bin <span class="text-danger">*</span>
                </label>

                <select name="bin_id"
                        id="bin_id"
                        class="form-select @error('bin_id') is-invalid @enderror"
                        required>

                    <option value="">Select Bin</option>

                    @foreach($bins as $bin)
                        <option value="{{ $bin->id }}"
                            {{ (string) old('bin_id', $asset->bin_id) === (string) $bin->id ? 'selected' : '' }}>
                            {{ $bin->bin_code }}
                            -
                            {{ $bin->bin_name }}
                        </option>
                    @endforeach

                </select>

                @error('bin_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- STOCK INFORMATION --}}
        <div class="section-title mt-2">
            <i class="bi bi-bar-chart"></i>
            Stock Information
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Current Quantity
                </label>

                <div class="form-control bg-light mb-2" aria-label="Current quantity">
                    {{ number_format((int) $asset->current_stock) }}
                </div>

                <label for="quantity" class="form-label fw-semibold">
                    New Quantity
                </label>
                <input type="number"
                       id="quantity"
                       name="quantity"
                       class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', $asset->current_stock ?? 0) }}"
                       min="0"
                       max="1000000"
                       step="1"
                       required
                       data-current-quantity="{{ (int) $asset->current_stock }}">

                @error('quantity')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Perubahan quantity akan dicatat sebagai penyesuaian stok.
                </small>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Minimum Stock
                </label>

                <input type="number"
                       name="minimum_stock"
                       class="form-control @error('minimum_stock') is-invalid @enderror"
                       value="{{ old('minimum_stock', $asset->minimum_stock ?? 0) }}"
                       min="0"
                       max="1000000">

                @error('minimum_stock')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Threshold for low-stock notification.
                </small>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Type <span class="text-danger">*</span>
                </label>

                <select name="item_type"
                        class="form-select @error('item_type') is-invalid @enderror"
                        required>

                    <option value="consumable"
                        {{ old('item_type', $asset->item_type) === 'consumable' ? 'selected' : '' }}>
                        Consumable
                    </option>

                    <option value="borrowable"
                        {{ old('item_type', $asset->item_type) === 'borrowable' ? 'selected' : '' }}>
                        Borrowable
                    </option>

                </select>

                @error('item_type')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Status <span class="text-danger">*</span>
                </label>

                <select name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>

                    @foreach([
                        'active' => 'Active',
                        'idle' => 'Idle',
                        'borrowed' => 'Borrowed',
                        'under_maintenance' => 'Under Maintenance',
                        'damaged' => 'Damaged',
                        'lost' => 'Lost',
                        'disposal' => 'Disposal',
                    ] as $statusValue => $statusLabel)

                        <option value="{{ $statusValue }}"
                            {{ old('status', $asset->status) === $statusValue ? 'selected' : '' }}>
                            {{ $statusLabel }}
                        </option>

                    @endforeach

                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Condition <span class="text-danger">*</span>
                </label>

                <select name="condition"
                        class="form-select @error('condition') is-invalid @enderror"
                        required>

                    <option value="good"
                        {{ old('condition', $asset->condition) === 'good' ? 'selected' : '' }}>
                        Good
                    </option>

                    <option value="minor_issue"
                        {{ old('condition', $asset->condition) === 'minor_issue' ? 'selected' : '' }}>
                        Minor Issue
                    </option>

                    <option value="damaged"
                        {{ old('condition', $asset->condition) === 'damaged' ? 'selected' : '' }}>
                        Damaged
                    </option>

                </select>

                @error('condition')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-9 mb-4">
                <label class="form-label fw-semibold">
                    Description
                </label>

                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4"
                          placeholder="Add item notes, detailed specification, or storage information.">{{ old('description', $asset->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- PHOTO --}}
        <div class="section-title mt-2">
            <i class="bi bi-image"></i>
            Item Photo
        </div>

        <div class="row align-items-start">

            <div class="col-lg-4 mb-4">
                <div class="current-photo-box">

                    @if($asset->photo)
                        <img src="{{ asset('storage/' . $asset->photo) }}"
                             alt="{{ $asset->asset_name }}"
                             class="current-photo" loading="lazy"
                             onerror="this.hidden=true;this.nextElementSibling?.classList.remove('d-none')">
                        <div class="photo-placeholder d-none"><i class="bi bi-image"></i><span>Image unavailable</span></div>
                    @else
                        <div class="photo-placeholder">
                            <i class="bi bi-image"></i>
                            <span>No Image</span>
                        </div>
                    @endif

                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <label class="form-label fw-semibold">
                    Replace Photo
                </label>

                <input type="file"
                       name="photo"
                       class="form-control @error('photo') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                @error('photo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted d-block mt-2">
                    Leave this field empty to keep the current photo.
                    Allowed formats: JPG, JPEG, PNG, WEBP. Maximum 10 MB.
                </small>
            </div>
            <div class="col-lg-8 mb-4"><label class="form-label fw-semibold">Reference File</label>@if($asset->reference_file_path)<div class="mb-2"><a target="_blank" rel="noopener noreferrer" href="{{ route('assets.reference',$asset) }}" class="btn btn-sm btn-outline-primary">View Current Reference</a> <small>{{ $asset->reference_file_original_name }}</small></div>@endif<input type="file" name="reference_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="form-control @error('reference_file') is-invalid @enderror">@error('reference_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">Leave empty to retain the current file. PDF, JPG, JPEG, or PNG; maximum 15 MB.</small></div>
            @foreach(['po' => 'Purchase Order (PO)', 'do' => 'Delivery Order (DO)'] as $type => $label)<div class="col-lg-6 mb-4"><label class="form-label fw-semibold">{{ $label }}</label>@if($asset->{"{$type}_file_path"})<div class="mb-2"><a target="_blank" href="{{ route('assets.document',[$asset,$type]) }}" class="btn btn-sm btn-outline-primary">View Current {{ strtoupper($type) }}</a> <small>{{ $asset->{"{$type}_file_original_name"} }}</small></div>@endif<input type="file" name="{{ $type }}_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control @error($type.'_file') is-invalid @enderror">@error($type.'_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">Leave empty to retain current file. PDF max 20 MB; image max 10 MB.</small></div>@endforeach

        </div>

        <div class="d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('assets.index') }}"
               class="btn btn-light shadow-sm">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-primary shadow-sm"
                    id="submitButton">

                <i class="bi bi-save"></i>
                Update Item
            </button>

        </div>

    </form>

</div>

@endsection

@push('styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 26px;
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

    .form-control,
    .form-select {
        min-height: 44px;
        border-radius: 11px;
        font-size: 14px;
    }

    textarea.form-control {
        min-height: 110px;
    }

    .storage-flow {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 12px 16px;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .storage-flow i {
        color: #94a3b8;
    }

    .current-photo-box {
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .current-photo {
        display: block;
        width: 100%;
        height: 220px;
        object-fit: contain;
        background: #ffffff;
        border-radius: 10px;
    }

    .photo-placeholder {
        height: 220px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #94a3b8;
        font-size: 14px;
    }

    .photo-placeholder i {
        font-size: 48px;
    }

    .btn {
        border-radius: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const locationSelect = document.getElementById('location_id');
        const warehouseSelect = document.getElementById('warehouse_id');
        const rackSelect = document.getElementById('rack_id');
        const binSelect = document.getElementById('bin_id');
        const itemForm = document.getElementById('itemForm');
        const submitButton = document.getElementById('submitButton');

        const selectedWarehouseId = @json(old('warehouse_id', $asset->warehouse_id));
        const selectedRackId = @json(old('rack_id', $asset->rack_id));
        const selectedBinId = @json(old('bin_id', $asset->bin_id));

        const warehouseUrlTemplate = @json(
            route('ajax.warehouses-by-location', [
                'location' => '__LOCATION__'
            ])
        );

        const rackUrlTemplate = @json(
            route('ajax.racks-by-warehouse', [
                'warehouse' => '__WAREHOUSE__'
            ])
        );

        const binUrlTemplate = @json(
            route('ajax.bins-by-rack', [
                'rack' => '__RACK__'
            ])
        );

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = true;
        }

        function setLoading(select, label) {
            select.innerHTML = `<option value="">${label}</option>`;
            select.disabled = true;
        }

        function setError(select, label) {
            select.innerHTML = `<option value="">${label}</option>`;
            select.disabled = true;
        }

        async function fetchJson(url) {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error ${response.status}`);
            }

            return response.json();
        }

        async function loadWarehouses(locationId, selectedId = null) {
            resetSelect(rackSelect, 'Select Warehouse First');
            resetSelect(binSelect, 'Select Rack First');

            if (!locationId) {
                resetSelect(warehouseSelect, 'Select Location First');
                return;
            }

            setLoading(warehouseSelect, 'Loading warehouses...');

            try {
                const url = warehouseUrlTemplate.replace(
                    '__LOCATION__',
                    encodeURIComponent(locationId)
                );

                const warehouses = await fetchJson(url);

                warehouseSelect.innerHTML =
                    '<option value="">Select Warehouse</option>';

                warehouses.forEach(function (warehouse) {
                    const option = document.createElement('option');

                    option.value = warehouse.id;
                    option.textContent =
                        `${warehouse.warehouse_code} - ${warehouse.warehouse_name}`;

                    if (
                        selectedId &&
                        String(selectedId) === String(warehouse.id)
                    ) {
                        option.selected = true;
                    }

                    warehouseSelect.appendChild(option);
                });

                warehouseSelect.disabled = warehouses.length === 0;

                if (warehouses.length === 0) {
                    setError(
                        warehouseSelect,
                        'No warehouse available'
                    );
                    return;
                }

                if (selectedId) {
                    await loadRacks(selectedId, selectedRackId);
                }
            } catch (error) {
                console.error(error);

                setError(
                    warehouseSelect,
                    'Failed to load warehouses'
                );
            }
        }

        async function loadRacks(warehouseId, selectedId = null) {
            resetSelect(binSelect, 'Select Rack First');

            if (!warehouseId) {
                resetSelect(rackSelect, 'Select Warehouse First');
                return;
            }

            setLoading(rackSelect, 'Loading racks...');

            try {
                const url = rackUrlTemplate.replace(
                    '__WAREHOUSE__',
                    encodeURIComponent(warehouseId)
                );

                const racks = await fetchJson(url);

                rackSelect.innerHTML =
                    '<option value="">Select Rack</option>';

                racks.forEach(function (rack) {
                    const option = document.createElement('option');

                    option.value = rack.id;
                    option.textContent =
                        `${rack.rack_code} - ${rack.rack_name}`;

                    if (
                        selectedId &&
                        String(selectedId) === String(rack.id)
                    ) {
                        option.selected = true;
                    }

                    rackSelect.appendChild(option);
                });

                rackSelect.disabled = racks.length === 0;

                if (racks.length === 0) {
                    setError(
                        rackSelect,
                        'No rack available'
                    );
                    return;
                }

                if (selectedId) {
                    await loadBins(selectedId, selectedBinId);
                }
            } catch (error) {
                console.error(error);

                setError(
                    rackSelect,
                    'Failed to load racks'
                );
            }
        }

        async function loadBins(rackId, selectedId = null) {
            if (!rackId) {
                resetSelect(binSelect, 'Select Rack First');
                return;
            }

            setLoading(binSelect, 'Loading bins...');

            try {
                const url = binUrlTemplate.replace(
                    '__RACK__',
                    encodeURIComponent(rackId)
                );

                const bins = await fetchJson(url);

                binSelect.innerHTML =
                    '<option value="">Select Bin</option>';

                bins.forEach(function (bin) {
                    const option = document.createElement('option');

                    option.value = bin.id;
                    option.textContent =
                        `${bin.bin_code} - ${bin.bin_name}`;

                    if (
                        selectedId &&
                        String(selectedId) === String(bin.id)
                    ) {
                        option.selected = true;
                    }

                    binSelect.appendChild(option);
                });

                binSelect.disabled = bins.length === 0;

                if (bins.length === 0) {
                    setError(
                        binSelect,
                        'No bin available'
                    );
                }
            } catch (error) {
                console.error(error);

                setError(
                    binSelect,
                    'Failed to load bins'
                );
            }
        }

        locationSelect.addEventListener('change', function () {
            loadWarehouses(this.value);
        });

        warehouseSelect.addEventListener('change', function () {
            loadRacks(this.value);
        });

        rackSelect.addEventListener('change', function () {
            loadBins(this.value);
        });

        itemForm.addEventListener('submit', function (event) {
            const quantityInput = document.getElementById('quantity');
            const currentQuantity = Number(quantityInput.dataset.currentQuantity);
            const newQuantity = Number(quantityInput.value);

            if (
                Number.isInteger(newQuantity) &&
                newQuantity < currentQuantity &&
                !window.confirm(`Quantity akan dikurangi dari ${currentQuantity} menjadi ${newQuantity}. Apakah Anda yakin?`)
            ) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';
        });

        /*
         * Memastikan cascading dropdown dimuat ulang menggunakan nilai lama.
         * Ini penting untuk item lama dan saat validasi gagal.
         */
        if (locationSelect.value) {
            loadWarehouses(
                locationSelect.value,
                selectedWarehouseId
            );
        }
    });
</script>
@endpush
