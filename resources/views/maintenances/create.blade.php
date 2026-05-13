@extends('layouts.app')

@section('title', 'Add Maintenance')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add Maintenance</h2>
        <p class="text-muted mb-0">Create new maintenance record</p>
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
    <form action="{{ route('maintenances.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-semibold">Asset</label>
            <select name="asset_id" class="form-select" required>
                <option value="">Select Asset</option>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}">
                        {{ $asset->asset_code }} - {{ $asset->asset_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Example: Printer Service" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Maintenance Date</label>
                <input type="date" name="maintenance_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Type</label>
                <select name="type" class="form-select" required>
                    <option value="preventive">Preventive</option>
                    <option value="corrective">Corrective</option>
                    <option value="inspection">Inspection</option>
                    <option value="repair">Repair</option>
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="scheduled">Scheduled</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Vendor</label>
                <select name="vendor_id" class="form-select">
                    <option value="">No Vendor</option>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Handled By</label>
                <select name="handled_by" class="form-select">
                    <option value="">Not Assigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Cost</label>
            <input type="number" name="cost" class="form-control" placeholder="Example: 500000">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Notes</label>
            <textarea name="notes" class="form-control" rows="4"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Save Maintenance
        </button>
    </form>
</div>

@endsection