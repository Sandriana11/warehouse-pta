@extends('layouts.app')

@section('title', 'Create Ticket')

@section('content')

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
    <div class="alert alert-warning">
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
                <select name="priority" class="form-select" required>
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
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
                    Asset yang muncul hanya asset yang terdaftar atas nama Anda.
                </small>
            @else
                <small class="text-muted">
                    Admin / IT dapat membuat ticket untuk seluruh asset.
                </small>
            @endif
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Subject</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   placeholder="Example: Laptop tidak bisa connect WiFi"
                   required>
        </div>

       <div class="mb-4">
    <label class="form-label fw-semibold">
        Description <span class="text-danger">*</span>
    </label>

    <textarea name="description"
              class="form-control"
              rows="5"
              placeholder="Jelaskan kendala yang terjadi secara detail..."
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
                Optional. Upload screenshot, photo, or supporting document. Max 5MB.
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