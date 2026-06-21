@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')

@php
    $autoPriority = $autoPriority ?? auth()->user()->ticketPriorityByJobTitle();

    $priorityLabel = match($autoPriority) {
        'vip' => 'VIP - Director',
        'high' => 'High - Manager / SPV / Deputy',
        'medium' => 'Medium - Staff / Default',
        default => ucfirst($autoPriority),
    };

    $priorityClass = match($autoPriority) {
        'vip' => 'bg-primary-subtle text-primary',
        'high' => 'bg-danger-subtle text-danger',
        'medium' => 'bg-warning-subtle text-warning',
        default => 'bg-secondary-subtle text-secondary',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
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

@if(Auth::user()->role === 'user' && $assets->count() === 0)
    <div class="alert alert-warning border-0 shadow-sm">
        <strong>Asset belum tersedia.</strong>
        Saat ini belum ada asset yang di-assign ke akun Anda.
        Anda tetap bisa membuat ticket untuk general IT issue.
    </div>
@endif

<div class="dashboard-card">
    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="hardware" {{ old('category') == 'hardware' ? 'selected' : '' }}>Hardware</option>
                    <option value="software" {{ old('category') == 'software' ? 'selected' : '' }}>Software</option>
                    <option value="network" {{ old('category') == 'network' ? 'selected' : '' }}>Network</option>
                    <option value="account" {{ old('category') == 'account' ? 'selected' : '' }}>Account</option>
                    <option value="microsoft_365" {{ old('category') == 'microsoft_365' ? 'selected' : '' }}>Microsoft 365</option>
                    <option value="printer" {{ old('category') == 'printer' ? 'selected' : '' }}>Printer</option>
                    <option value="others" {{ old('category') == 'others' ? 'selected' : '' }}>Others</option>
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Priority</label>

                <div class="form-control bg-light d-flex align-items-center justify-content-between">
                    <span>{{ $priorityLabel }}</span>
                    <span class="badge {{ $priorityClass }} px-3 py-2">
                        {{ strtoupper($autoPriority) }}
                    </span>
                </div>

                <small class="text-muted">
    Priority is automatically assigned based on the requester's job level and cannot be modified manually.
</small>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Related Asset</label>
            <select name="asset_id" class="form-select">
                <option value="">General IT Issue / No Asset</option>

                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_code }} - {{ $asset->asset_name }}
                        @if($asset->assignedUser)
                            | Owner: {{ $asset->assignedUser->name }}
                        @endif
                    </option>
                @endforeach
            </select>

            @if(Auth::user()->role === 'user')
                <small class="text-muted">
                    Only assets assigned to your account are available for ticket creation.
                </small>
            @else
                <small class="text-muted">
                     IT Administrators can create tickets for all registered assets.
                </small>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Subject</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   placeholder="Example: Unable to connect to Wi-Fi"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Description <span class="text-danger">*</span>
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="5"
                      placeholder="Please describe the issue in detail..."
                      required>{{ old('description') }}</textarea>
        </div>

        @if(in_array(Auth::user()->role, ['super_admin', 'admin', 'it_support']))
            <div class="mb-4">
                <label class="form-label fw-semibold">Assign Technician</label>
                <select name="assigned_to" class="form-select">
                    <option value="">Not Assigned</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} - {{ ucwords(str_replace('_', ' ', $user->role)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="mb-4">
            <label class="form-label fw-semibold">Attachment</label>
            <input type="file"
                   name="attachment"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">

            <small class="text-muted">
                Optional. Upload screenshots, photos, or supporting documents. Maximum file size: 5 MB.
            </small>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('tickets.index') }}" class="btn btn-light">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Submit Ticket
            </button>
        </div>
    </form>
</div>

@endsection