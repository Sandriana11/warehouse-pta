@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')

@php
    $priorityLabel = match($ticket->priority) {
        'vip' => 'VIP',
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
        'critical' => 'Critical',
        default => '-',
    };

    $priorityClass = match($ticket->priority) {
        'vip' => 'bg-primary-subtle text-primary',
        'high' => 'bg-danger-subtle text-danger',
        'medium' => 'bg-warning-subtle text-warning',
        'low' => 'bg-success-subtle text-success',
        'critical' => 'bg-dark text-white',
        default => 'bg-secondary-subtle text-secondary',
    };
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Edit Ticket</h2>
        <p class="text-muted mb-0">Update ticket status, assignment, and resolution</p>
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
    <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="hardware" {{ old('category', $ticket->category) == 'hardware' ? 'selected' : '' }}>Hardware</option>
                    <option value="software" {{ old('category', $ticket->category) == 'software' ? 'selected' : '' }}>Software</option>
                    <option value="network" {{ old('category', $ticket->category) == 'network' ? 'selected' : '' }}>Network</option>
                    <option value="account" {{ old('category', $ticket->category) == 'account' ? 'selected' : '' }}>Account</option>
                    <option value="microsoft_365" {{ old('category', $ticket->category) == 'microsoft_365' ? 'selected' : '' }}>Microsoft 365</option>
                    <option value="printer" {{ old('category', $ticket->category) == 'printer' ? 'selected' : '' }}>Printer</option>
                    <option value="others" {{ old('category', $ticket->category) == 'others' ? 'selected' : '' }}>Others</option>
                </select>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Related Asset</label>
                <select name="asset_id" class="form-select">
                    <option value="">General IT Issue / No Asset</option>
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}" {{ old('asset_id', $ticket->asset_id) == $asset->id ? 'selected' : '' }}>
                            {{ $asset->asset_code }} - {{ $asset->asset_name }}
                            @if($asset->assignedUser)
                                | Owner: {{ $asset->assignedUser->name }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Subject</label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $ticket->title) }}"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="5"
                      required>{{ old('description', $ticket->description) }}</textarea>
        </div>

        @if(in_array(Auth::user()->role, ['super_admin', 'admin', 'it_support']))
            <hr class="my-4">

            <h5 class="fw-bold mb-3">IT Handling</h5>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Priority</label>
                    <select name="priority" class="form-select" required>
                        <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ old('priority', $ticket->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
                        <option value="vip" {{ old('priority', $ticket->priority) == 'vip' ? 'selected' : '' }}>VIP</option>
                    </select>
                    <small class="text-muted">
                        Priority awal dibuat otomatis berdasarkan jabatan requester. Admin / IT dapat override jika diperlukan.
                    </small>
                </div>

                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="pending" {{ old('status', $ticket->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="escalated" {{ old('status', $ticket->status) == 'escalated' ? 'selected' : '' }}>Escalated</option>
                        <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="cancelled" {{ old('status', $ticket->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Assign Technician</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">Not Assigned</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ ucwords(str_replace('_', ' ', $user->role)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Root Cause</label>
                <textarea name="root_cause"
                          class="form-control"
                          rows="3"
                          placeholder="Example: Driver printer corrupt / IP address incorrect / user forgot password">{{ old('root_cause', $ticket->root_cause) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Action Taken</label>
                <textarea name="action_taken"
                          class="form-control"
                          rows="4"
                          placeholder="Tuliskan tindakan teknis yang dilakukan">{{ old('action_taken', $ticket->action_taken) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Resolution Summary</label>
                <textarea name="resolution_summary"
                          class="form-control"
                          rows="3"
                          placeholder="Ringkasan hasil akhir penyelesaian ticket">{{ old('resolution_summary', $ticket->resolution_summary) }}</textarea>
            </div>

            <div class="form-check mb-4">
                <input type="hidden" name="user_confirmation" value="0">
                <input class="form-check-input"
                       type="checkbox"
                       name="user_confirmation"
                       value="1"
                       id="user_confirmation"
                       {{ old('user_confirmation', $ticket->user_confirmation) ? 'checked' : '' }}>

                <label class="form-check-label fw-semibold" for="user_confirmation">
                    User Confirmation
                </label>

                <div>
                    <small class="text-muted">
                        Centang jika user sudah mengonfirmasi bahwa issue sudah selesai.
                    </small>
                </div>
            </div>
        @else
            <div class="mb-4">
                <label class="form-label fw-semibold">Priority</label>
                <div class="form-control bg-light d-flex align-items-center justify-content-between">
                    <span>{{ $priorityLabel }}</span>
                    <span class="badge {{ $priorityClass }} px-3 py-2">
                        {{ strtoupper($ticket->priority) }}
                    </span>
                </div>
                <small class="text-muted">
                    Priority otomatis berdasarkan jabatan dan tidak dapat diubah manual.
                </small>
            </div>

            <input type="hidden" name="status" value="{{ $ticket->status }}">
        @endif

        <div class="mb-4">
            <label class="form-label fw-semibold">Attachment</label>
            <input type="file"
                   name="attachment"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">

            @if($ticket->attachment)
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $ticket->attachment) }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-paperclip"></i> View Current Attachment
                    </a>
                </div>
            @endif
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('tickets.index') }}" class="btn btn-light">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Ticket
            </button>
        </div>
    </form>
</div>

@endsection