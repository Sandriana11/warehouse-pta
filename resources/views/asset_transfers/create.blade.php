@extends('layouts.app')

@section('title', 'Create Asset Transfer')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Create Asset Transfer</h2>
        <p class="text-muted mb-0">Move asset ownership, department, or location</p>
    </div>

    <a href="{{ route('asset-transfers.index') }}" class="btn btn-light shadow-sm">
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
    <form action="{{ route('asset-transfers.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-semibold">Asset</label>
            <select name="asset_id" class="form-select" required>
                <option value="">Select Asset</option>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}">
                        {{ $asset->asset_code }} - {{ $asset->asset_name }}
                        | Current User: {{ $asset->assignedUser->name ?? '-' }}
                        | Location: {{ $asset->location->name ?? '-' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">New Assigned User</label>
                <select name="to_user_id" class="form-select">
                    <option value="">No User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->email }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">New Department</label>
                <select name="to_department_id" class="form-select">
                    <option value="">No Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">New Location</label>
                <select name="to_location_id" class="form-select">
                    <option value="">No Location</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Transfer Date</label>
            <input type="date" name="transfer_date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Notes</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Reason or additional information"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Save Transfer
        </button>
    </form>
</div>

@endsection