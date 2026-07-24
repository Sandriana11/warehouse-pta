@extends('layouts.app')

@section('title', 'Add Item')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Add Item</h2>
        <p class="text-muted mb-0">
            Add a new item to the warehouse inventory.
        </p>
    </div>

    <a href="{{ route('assets.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>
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

    <form action="{{ route('assets.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="itemForm">

        @csrf

        {{-- ITEM INFORMATION --}}
        <div class="section-title">
            <i class="bi bi-box-seam"></i>
            Item Information
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Code
                </label>

                <input type="text"
                       name="asset_code"
                       class="form-control @error('asset_code') is-invalid @enderror"
                       value="{{ old('asset_code') }}"
                       placeholder="Auto-generated if empty">

                @error('asset_code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Leave blank to generate automatically.
                </small>
            </div>

            <div class="col-lg-6 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="asset_name"
                       class="form-control @error('asset_name') is-invalid @enderror"
                       value="{{ old('asset_name') }}"
                       placeholder="Example: Safety Helmet, Printer Ink, Bolt M12"
                       required>

                @error('asset_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Initial Quantity <span class="text-danger">*</span>
                </label>

                <input type="number"
                       name="quantity"
                       class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', 0) }}"
                       min="0"
                       max="1000000"
                       required>

                @error('quantity')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Initial stock when the item is created.
                </small>
            </div>
        </div>

        {{-- MASTER DATA --}}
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

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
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

                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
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

                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}"
                            {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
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

                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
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

                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}"
                            {{ old('location_id') == $location->id ? 'selected' : '' }}>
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
                @foreach($locations as $location)
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input class="form-check-input mt-0" type="checkbox" name="location_ids[]" value="{{ $location->id }}" @checked(in_array($location->id, old('location_ids', [])))>
                        </div>
                        <span class="input-group-text flex-grow-1 justify-content-start">{{ $location->name }}</span>
                        <input type="number" min="0" step="1" name="allocation_quantities[{{ $location->id }}]" value="{{ old('allocation_quantities.'.$location->id, 0) }}" class="form-control" aria-label="Quantity at {{ $location->name }}">
                    </div>
                @endforeach
                @error('location_ids')<div class="text-danger small">{{ $message }}</div>@enderror
                @error('allocation_quantities')<div class="text-danger small">{{ $message }}</div>@enderror
                <small class="text-muted">Select at least one location and enter its quantity. Total stock is calculated automatically.</small>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Warehouse <span class="text-danger">*</span>
                </label>

                <select name="warehouse_id"
                        id="warehouse_id"
                        class="form-select @error('warehouse_id') is-invalid @enderror"
                        required
                        disabled>

                    <option value="">Select Location First</option>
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
                        required
                        disabled>

                    <option value="">Select Warehouse First</option>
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
                        required
                        disabled>

                    <option value="">Select Rack First</option>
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
                    Minimum Stock
                </label>

                <input type="number"
                       name="minimum_stock"
                       class="form-control @error('minimum_stock') is-invalid @enderror"
                       value="{{ old('minimum_stock', 0) }}"
                       min="0"
                       max="1000000">

                @error('minimum_stock')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Used as the low-stock threshold.
                </small>
            </div>
            <div class="col-lg-6 mb-4"><label class="form-label fw-semibold">Reference File</label><input type="file" name="reference_file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="form-control @error('reference_file') is-invalid @enderror">@error('reference_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">PDF, JPG, JPEG, or PNG. Maximum 15 MB.</small></div>
            <div class="col-lg-6 mb-4"><label class="form-label fw-semibold">Purchase Order (PO)</label><input type="file" name="po_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control @error('po_file') is-invalid @enderror">@error('po_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">PDF max 20 MB; JPG/PNG/WEBP max 10 MB.</small></div>
            <div class="col-lg-6 mb-4"><label class="form-label fw-semibold">Delivery Order (DO)</label><input type="file" name="do_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control @error('do_file') is-invalid @enderror">@error('do_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">PDF max 20 MB; JPG/PNG/WEBP max 10 MB.</small></div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Type <span class="text-danger">*</span>
                </label>

                <select name="item_type"
                        class="form-select @error('item_type') is-invalid @enderror"
                        required>

                    <option value="consumable"
                        {{ old('item_type', 'consumable') === 'consumable' ? 'selected' : '' }}>
                        Consumable
                    </option>

                    <option value="borrowable"
                        {{ old('item_type') === 'borrowable' ? 'selected' : '' }}>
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

                    <option value="active"
                        {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="idle"
                        {{ old('status') === 'idle' ? 'selected' : '' }}>
                        Idle
                    </option>

                    <option value="borrowed"
                        {{ old('status') === 'borrowed' ? 'selected' : '' }}>
                        Borrowed
                    </option>

                    <option value="under_maintenance"
                        {{ old('status') === 'under_maintenance' ? 'selected' : '' }}>
                        Under Maintenance
                    </option>

                    <option value="damaged"
                        {{ old('status') === 'damaged' ? 'selected' : '' }}>
                        Damaged
                    </option>

                    <option value="lost"
                        {{ old('status') === 'lost' ? 'selected' : '' }}>
                        Lost
                    </option>

                    <option value="disposal"
                        {{ old('status') === 'disposal' ? 'selected' : '' }}>
                        Disposal
                    </option>
                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Condition <span class="text-danger">*</span>
                </label>

                <select name="condition"
                        class="form-select @error('condition') is-invalid @enderror"
                        required>

                    <option value="good"
                        {{ old('condition', 'good') === 'good' ? 'selected' : '' }}>
                        Good
                    </option>

                    <option value="minor_issue"
                        {{ old('condition') === 'minor_issue' ? 'selected' : '' }}>
                        Minor Issue
                    </option>

                    <option value="damaged"
                        {{ old('condition') === 'damaged' ? 'selected' : '' }}>
                        Damaged
                    </option>
                </select>

                @error('condition')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        {{-- PROCUREMENT INFORMATION --}}
        <div class="section-title mt-2">
            <i class="bi bi-receipt"></i>
            Procurement Information
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold" for="po_number">
                    PO Number
                </label>

                <input type="text"
                       name="po_number"
                       id="po_number"
                       class="form-control @error('po_number') is-invalid @enderror"
                       value="{{ old('po_number') }}"
                       maxlength="100"
                       placeholder="Example: PO/PTA/2026/001">

                @error('po_number')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold" for="purchase_date">
                    Purchase Date
                </label>

                <input type="date"
                       name="purchase_date"
                       id="purchase_date"
                       class="form-control @error('purchase_date') is-invalid @enderror"
                       value="{{ old('purchase_date') }}">

                @error('purchase_date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold" for="purchase_price">
                    Purchase Price
                </label>

                <div class="input-group">
                    <span class="input-group-text">Rp</span>

                    <input type="number"
                           name="purchase_price"
                           id="purchase_price"
                           class="form-control @error('purchase_price') is-invalid @enderror"
                           value="{{ old('purchase_price', 0) }}"
                           min="0"
                           step="1"
                           max="999999999999"
                           placeholder="0">
                </div>

                @error('purchase_price')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Enter the purchase price without separators.
                </small>
            </div>
        </div>

        {{-- ADDITIONAL INFORMATION --}}
        <div class="section-title mt-2">
            <i class="bi bi-card-text"></i>
            Additional Information
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <label class="form-label fw-semibold">
                    Model / Specification
                </label>

                <input type="text"
                       name="model"
                       class="form-control @error('model') is-invalid @enderror"
                       value="{{ old('model') }}"
                       placeholder="Example: Logitech M331 / A4 80gsm / M12 x 50mm">

                @error('model')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-6 mb-4">
                <label class="form-label fw-semibold">
                    Item Photo
                </label>

                <input type="file"
                       name="photo"
                       id="photo"
                       class="form-control @error('photo') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                @error('photo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    JPG, JPEG, PNG, or WEBP. Maximum 10 MB.
                </small>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Description
            </label>

            <textarea name="description"
                      class="form-control @error('description') is-invalid @enderror"
                      rows="4"
                      placeholder="Add item description, detailed specification, or storage notes.">{{ old('description') }}</textarea>

            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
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
                Save Item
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
        margin-bottom: 18px;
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
    .form-select,
    .input-group-text {
        min-height: 44px;
        font-size: 14px;
    }

    .form-control,
    .form-select {
        border-radius: 11px;
    }

    .input-group > .input-group-text {
        border-radius: 11px 0 0 11px;
    }

    .input-group > .form-control {
        border-radius: 0 11px 11px 0;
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

        const oldWarehouseId = @json(old('warehouse_id'));
        const oldRackId = @json(old('rack_id'));
        const oldBinId = @json(old('bin_id'));

        const warehouseUrlTemplate = @json(
            route('ajax.warehouses-by-location', ['location' => '__LOCATION__'])
        );

        const rackUrlTemplate = @json(
            route('ajax.racks-by-warehouse', ['warehouse' => '__WAREHOUSE__'])
        );

        const binUrlTemplate = @json(
            route('ajax.bins-by-rack', ['rack' => '__RACK__'])
        );

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            select.disabled = true;
        }

        function setLoading(select, text) {
            select.innerHTML = `<option value="">${text}</option>`;
            select.disabled = true;
        }

        function showSelectError(select, text) {
            select.innerHTML = `<option value="">${text}</option>`;
            select.disabled = true;
        }

        async function fetchData(url) {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            return await response.json();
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

                const warehouses = await fetchData(url);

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
                    showSelectError(
                        warehouseSelect,
                        'No warehouse available'
                    );
                }

                if (selectedId) {
                    await loadRacks(selectedId, oldRackId);
                }
            } catch (error) {
                console.error(error);

                showSelectError(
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

                const racks = await fetchData(url);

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
                    showSelectError(
                        rackSelect,
                        'No rack available'
                    );
                }

                if (selectedId) {
                    await loadBins(selectedId, oldBinId);
                }
            } catch (error) {
                console.error(error);

                showSelectError(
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

                const bins = await fetchData(url);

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
                    showSelectError(
                        binSelect,
                        'No bin available'
                    );
                }
            } catch (error) {
                console.error(error);

                showSelectError(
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

        itemForm.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
        });

        if (locationSelect.value) {
            loadWarehouses(
                locationSelect.value,
                oldWarehouseId
            );
        }
    });
</script>
@endpush
