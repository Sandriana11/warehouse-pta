@extends('layouts.app')

@section('title', 'Cancel Ticket')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Cancel Ticket</h2>
        <p class="text-muted mb-0">Please provide a clear reason before cancelling this ticket</p>
    </div>

    <a href="{{ route('tickets.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <strong>There are some errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card">
    <div class="alert alert-warning border-0 shadow-sm mb-4">
        <strong>Warning:</strong>
        Once cancelled, this ticket will no longer be processed by IT Support.
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Ticket Number</label>
        <div class="form-control bg-light">
            {{ $ticket->ticket_number ?? '-' }}
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Subject</label>
        <div class="form-control bg-light">
            {{ $ticket->title ?? '-' }}
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Current Status</label>
        <div>
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                {{ $ticket->status_label ?? 'Open' }}
            </span>
        </div>
    </div>

    <form action="{{ route('tickets.cancel', $ticket->id) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Cancellation Reason <span class="text-danger">*</span>
            </label>

            <textarea name="cancel_reason"
                      class="form-control"
                      rows="5"
                      minlength="10"
                      maxlength="2000"
                      placeholder="Example: The issue has been resolved by restarting the laptop, so this ticket is no longer needed."
                      required>{{ old('cancel_reason') }}</textarea>

            <small class="text-muted">
                Minimum 10 characters. Please explain why this ticket needs to be cancelled.
            </small>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('tickets.index') }}" class="btn btn-light">
                Back
            </a>

            <button type="submit"
                    class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to cancel this ticket?')">
                <i class="bi bi-x-circle"></i> Cancel Ticket
            </button>
        </div>
    </form>
</div>

@endsection