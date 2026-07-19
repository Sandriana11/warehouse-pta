@extends('layouts.app')

@section('title', 'Add Warehouse')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Add Warehouse</h2>
        <p class="text-muted mb-0">
            Create a new warehouse under a specific location.
        </p>
    </div>

    <a href="{{ route('warehouses.index') }}"
       class="btn btn-light shadow-sm">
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

    <form action="{{ route('warehouses.store') }}"
          method="POST">

        @csrf

        <div class="section-title">
            <i class="bi bi-building"></i>
            Warehouse Information
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Location <span class="text-danger">*</span>
                </label>

                <select name="location_id"
                        class="form-select @error('location_id') is-invalid @enderror"
                        required>

                    <option value="">Select Location</option>

                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}"
                            {{ old('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->code ? $location->code . ' - ' : '' }}
                            {{ $location->name }}
                        </option>
                    @endforeach

                </select>

                @error('location_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Select the site or office where this warehouse is located.
                </small>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Warehouse Code <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="warehouse_code"
                       class="form-control text-uppercase @error('warehouse_code') is-invalid @enderror"
                       value="{{ old('warehouse_code') }}"
                       placeholder="Example: WH-JKT-01"
                       maxlength="50"
                       required>

                @error('warehouse_code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Code must be unique within the selected location.
                </small>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Warehouse Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="warehouse_name"
                       class="form-control @error('warehouse_name') is-invalid @enderror"
                       value="{{ old('warehouse_name') }}"
                       placeholder="Example: Main Warehouse"
                       maxlength="255"
                       required>

                @error('warehouse_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div class="row">

            <div class="col-lg-8 mb-4">
                <label class="form-label fw-semibold">
                    Description
                </label>

                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4"
                          placeholder="Add warehouse description, storage function, or operational notes.">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-lg-4 mb-4">
                <label class="form-label fw-semibold d-block">
                    Status
                </label>

                <div class="status-box">
                    <div class="form-check form-switch">
                        <input type="hidden"
                               name="is_active"
                               value="0">

                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               name="is_active"
                               id="is_active"
                               value="1"
                               {{ old('is_active', 1) ? 'checked' : '' }}>

                        <label class="form-check-label fw-semibold"
                               for="is_active">
                            Active Warehouse
                        </label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Only active warehouses will appear in the Add Item form.
                    </small>
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('warehouses.index') }}"
               class="btn btn-light shadow-sm">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-primary shadow-sm">
                <i class="bi bi-save"></i>
                Save Warehouse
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

    .status-box {
        min-height: 110px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
    }

    .form-check-input {
        width: 42px;
        height: 22px;
        cursor: pointer;
    }

    .btn {
        border-radius: 10px;
    }
</style>
@endpush