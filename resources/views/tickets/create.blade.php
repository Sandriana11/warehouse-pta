@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Create Ticket</h2>
        <p class="text-muted mb-0">Report asset issue or IT support request</p>
    </div>

    <a href="{{ route('tickets.index') }}" class="btn btn-light shadow-sm">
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
    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-semibold">Related Asset</label>
            <select name="asset_id" class="form-select">
                <option value="">General IT Issue / No Asset</option>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_code }} - {{ $asset->asset_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ticket Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title') }}"
                   placeholder="Example: Laptop tidak bisa connect WiFi" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Priority</label>
                <select name="priority" class="form-select" required>
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Assign Technician</label>
                <select name="assigned_to" class="form-select">
                    <option value="">Not Assigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Submit Ticket
        </button>
    </form>
</div>

@endsection