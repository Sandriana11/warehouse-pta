@extends('layouts.app')

@section('title', 'Edit Maintenance')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Maintenance</h2>
        <p class="text-muted mb-0">Update maintenance record</p>
    </div>

    <a href="{{ route('maintenances.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>There are some errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card">
    <form action="{{ route('maintenances.update', $maintenance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="form-label fw-semibold">Asset</label>
            <select name="asset_id" class="form-select" required>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}" {{ old('asset_id', $maintenance->asset_id) == $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_code }} - {{ $asset->asset_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $maintenance->title) }}" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Maintenance Date</label>
                <input type="date" name="maintenance_date" class="form-control"
                       value="{{ old('maintenance_date', $maintenance->maintenance_date) }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Type</label>
                <select name="type" class="form-select" required>
                    <option value="preventive" {{ old('type', $maintenance->type) == 'preventive' ? 'selected' : '' }}>Preventive</option>
                    <option value="corrective" {{ old('type', $maintenance->type) == 'corrective' ? 'selected' : '' }}>Corrective</option>
                    <option value="inspection" {{ old('type', $maintenance->type) == 'inspection' ? 'selected' : '' }}>Inspection</option>
                    <option value="repair" {{ old('type', $maintenance->type) == 'repair' ? 'selected' : '' }}>Repair</option>
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="scheduled" {{ old('status', $maintenance->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="in_progress" {{ old('status', $maintenance->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ old('status', $maintenance->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $maintenance->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Vendor</label>
                <select name="vendor_id" class="form-select">
                    <option value="">No Vendor</option>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $maintenance->vendor_id) == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Handled By</label>
                <select name="handled_by" class="form-select">
                    <option value="">Not Assigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('handled_by', $maintenance->handled_by) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Cost</label>
            <input type="number" name="cost" class="form-control"
                   value="{{ old('cost', $maintenance->cost) }}">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $maintenance->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Notes</label>
            <textarea name="notes" class="form-control" rows="4">{{ old('notes', $maintenance->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Maintenance
        </button>
    </form>
</div>

@endsection