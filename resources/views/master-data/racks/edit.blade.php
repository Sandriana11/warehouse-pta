@extends('layouts.app')

@section('title', 'Edit Rack')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Edit Rack</h2>
        <p class="text-muted mb-0">
            Update rack information and warehouse placement.
        </p>
    </div>

    <a href="{{ route('racks.index') }}"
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

    <form action="{{ route('racks.update', $rack->id) }}"
          method="POST"
          id="rackForm">

        @csrf
        @method('PUT')

        <div class="section-title">
            <i class="bi bi-layout-three-columns"></i>
            Rack Information
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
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
                            {{ old('warehouse_id', $rack->warehouse_id) == $warehouse->id ? 'selected' : '' }}>

                            {{ $warehouse->warehouse_code }}
                            -
                            {{ $warehouse->warehouse_name }}

                            @if($warehouse->location)
                                ({{ $warehouse->location->name }})
                            @endif
                        </option>
                    @endforeach

                </select>

                @error('warehouse_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Select the warehouse where this rack is located.
                </small>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Rack Code <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="rack_code"
                       class="form-control text-uppercase @error('rack_code') is-invalid @enderror"
                       value="{{ old('rack_code', $rack->rack_code) }}"
                       placeholder="Example: RACK-A01"
                       maxlength="50"
                       required>

                @error('rack_code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <small class="text-muted">
                    Rack Code must be unique inside the selected warehouse.
                </small>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <label class="form-label fw-semibold">
                    Rack Name <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="rack_name"
                       class="form-control @error('rack_name') is-invalid @enderror"
                       value="{{ old('rack_name', $rack->rack_name) }}"
                       placeholder="Example: Rack A - Electrical Parts"
                       maxlength="255"
                       required>

                @error('rack_name')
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
                          placeholder="Add rack description, storage category, or operational notes.">{{ old('description', $rack->description) }}</textarea>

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
                               {{ old('is_active', $rack->is_active) ? 'checked' : '' }}>

                        <label class="form-check-label fw-semibold"
                               for="is_active">
                            Active Rack
                        </label>

                    </div>

                    <small class="text-muted d-block mt-2">
                        Inactive racks will not appear in the Add Item form.
                    </small>

                </div>
            </div>

        </div>

        <div class="info-box mb-4">
            <div class="d-flex align-items-start gap-3">

                <div class="info-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <div class="fw-semibold mb-1">
                        Current Storage Hierarchy
                    </div>

                    <div class="hierarchy-flow mt-3">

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

        <div class="d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('racks.index') }}"
               class="btn btn-light shadow-sm">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-primary shadow-sm"
                    id="submitButton">

                <i class="bi bi-save"></i>
                Update Rack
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

    .info-box {
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .info-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .hierarchy-flow {
        display: flex;
        align-items: center;
        gap: 9px;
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

    .btn {
        border-radius: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rackForm = document.getElementById('rackForm');
        const submitButton = document.getElementById('submitButton');

        rackForm.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';
        });
    });
</script>
@endpush