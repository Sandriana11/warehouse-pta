<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Stock In</title>
    @include('layouts.partials.favicon')

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Add Stock In</h3>

            <p class="text-secondary mb-0">
                Record incoming stock and update the current item quantity.
            </p>
        </div>

        <a
            href="{{ route('stock-ins.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-circle me-1"></i>
                Please check the following input:
            </div>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('stock-ins.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-box-seam me-1"></i>
                    Stock Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-8">
                        <label for="asset_id" class="form-label">
                            Item <span class="text-danger">*</span>
                        </label>

                        <select
                            name="asset_id"
                            id="asset_id"
                            class="form-select @error('asset_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Item</option>

                            @foreach($assets as $asset)
                                @php
                                    $unitName =
                                        $asset->unit?->name
                                        ?? $asset->unit?->unit_name
                                        ?? '';
                                @endphp

                                <option
                                    value="{{ $asset->id }}"
                                    data-code="{{ $asset->asset_code }}"
                                    data-name="{{ $asset->asset_name }}"
                                    data-stock="{{ $asset->current_stock ?? 0 }}"
                                    data-unit="{{ $unitName }}"
                                    data-locations='@json($asset->locations->map->only(["id", "name"]))'
                                    {{ old('asset_id') == $asset->id ? 'selected' : '' }}
                                >
                                    {{ $asset->asset_code }}
                                    —
                                    {{ $asset->asset_name }}
                                    (Stock: {{ number_format($asset->current_stock ?? 0) }}
                                    {{ $unitName }})
                                </option>
                            @endforeach
                        </select>

                        @error('asset_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if($assets->isEmpty())
                            <div class="form-text text-danger">
                                Belum ada item. Tambahkan item terlebih dahulu.
                            </div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                        <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required><option value="">Select item first</option></select>
                        @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label for="quantity" class="form-label">
                            Quantity <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                class="form-control @error('quantity') is-invalid @enderror"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="1000000"
                                required
                            >

                            <span
                                class="input-group-text"
                                id="selected-unit"
                            >
                                Unit
                            </span>

                            @error('quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div
                            id="item-information"
                            class="alert alert-info mb-0 d-none"
                        >
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-secondary d-block">
                                        Item Code
                                    </small>

                                    <span
                                        id="selected-code"
                                        class="fw-semibold"
                                    >
                                        -
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-secondary d-block">
                                        Current Stock
                                    </small>

                                    <span
                                        id="current-stock"
                                        class="fw-semibold"
                                    >
                                        0
                                    </span>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-secondary d-block">
                                        Stock After
                                    </small>

                                    <span
                                        id="stock-after"
                                        class="fw-bold text-success"
                                    >
                                        0
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-truck me-1"></i>
                    Receipt Information
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="supplier_id" class="form-label">
                            Supplier
                        </label>

                        <select
                            name="supplier_id"
                            id="supplier_id"
                            class="form-select @error('supplier_id') is-invalid @enderror"
                        >
                            <option value="">Select Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}
                                >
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
                    <div class="col-md-6"><label class="form-label">Purchase Order (PO)</label><input type="file" name="po_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control @error('po_file') is-invalid @enderror">@error('po_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">PDF max 20 MB; image max 10 MB.</small></div><div class="col-md-6"><label class="form-label">Delivery Order (DO)</label><input type="file" name="do_file" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control @error('do_file') is-invalid @enderror">@error('do_file')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">PDF max 20 MB; image max 10 MB.</small></div>

                    <div class="col-md-6">
                        <label for="movement_date" class="form-label">
                            Receipt Date <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="movement_date"
                            id="movement_date"
                            class="form-control @error('movement_date') is-invalid @enderror"
                            value="{{ old('movement_date', now()->format('Y-m-d')) }}"
                            required
                        >

                        @error('movement_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="reference_number" class="form-label">
                            Reference Number
                        </label>

                        <input
                            type="text"
                            name="reference_number"
                            id="reference_number"
                            class="form-control @error('reference_number') is-invalid @enderror"
                            value="{{ old('reference_number') }}"
                            maxlength="255"
                            placeholder="PO, invoice, or delivery note number"
                        >

                        @error('reference_number')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="purpose" class="form-label">
                            Purpose
                        </label>

                        <input
                            type="text"
                            name="purpose"
                            id="purpose"
                            class="form-control @error('purpose') is-invalid @enderror"
                            value="{{ old('purpose', 'Stock receipt') }}"
                            maxlength="1000"
                            placeholder="Purpose of stock receipt"
                        >

                        @error('purpose')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">
                            Notes
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            class="form-control @error('notes') is-invalid @enderror"
                            rows="4"
                            maxlength="5000"
                            placeholder="Additional information"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a
                href="{{ route('stock-ins.index') }}"
                class="btn btn-outline-secondary px-4"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn btn-primary px-4"
                {{ $assets->isEmpty() ? 'disabled' : '' }}
            >
                <i class="bi bi-check-circle me-1"></i>
                Save Stock In
            </button>
        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const assetSelect = document.getElementById('asset_id');
        const quantityInput = document.getElementById('quantity');
        const locationSelect = document.getElementById('location_id');
        const oldLocation = @json(old('location_id'));

        const informationBox =
            document.getElementById('item-information');

        const codeElement =
            document.getElementById('selected-code');

        const stockElement =
            document.getElementById('current-stock');

        const stockAfterElement =
            document.getElementById('stock-after');

        const unitElement =
            document.getElementById('selected-unit');

        function updateStockInformation() {
            const selectedOption =
                assetSelect.options[assetSelect.selectedIndex];
            let locations = [];
            try { locations = JSON.parse(selectedOption?.dataset.locations || '[]'); } catch (error) {}
            locationSelect.innerHTML = '<option value="">Select location</option>' + locations.map(location => `<option value="${location.id}">${location.name}</option>`).join('');
            if (oldLocation) locationSelect.value = String(oldLocation);

            if (!selectedOption || !selectedOption.value) {
                informationBox.classList.add('d-none');
                unitElement.textContent = 'Unit';
                return;
            }

            const itemCode =
                selectedOption.dataset.code || '-';

            const currentStock =
                parseInt(selectedOption.dataset.stock || '0', 10);

            const quantity =
                parseInt(quantityInput.value || '0', 10);

            const unit =
                selectedOption.dataset.unit || 'Unit';

            codeElement.textContent = itemCode;
            stockElement.textContent =
                currentStock.toLocaleString('en-US');

            stockAfterElement.textContent =
                (currentStock + quantity).toLocaleString('en-US');

            unitElement.textContent = unit;

            informationBox.classList.remove('d-none');
        }

        assetSelect.addEventListener(
            'change',
            updateStockInformation
        );

        quantityInput.addEventListener(
            'input',
            updateStockInformation
        );

        updateStockInformation();
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
