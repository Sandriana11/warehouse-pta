@extends('layouts.app')

@section('title', 'Ticket Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">{{ $ticket->ticket_number }}</h2>
        <p class="text-muted mb-0">Ticket detail and progress information</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning text-white shadow-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>

        <a href="{{ route('tickets.index') }}" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="dashboard-card mb-4">
            <h4 class="fw-bold mb-3">{{ $ticket->title }}</h4>

            <p class="text-muted mb-4">{{ $ticket->description }}</p>

            <hr>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Related Asset</h6>
                    <h5>{{ $ticket->asset->asset_name ?? 'General IT Issue' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Asset Code</h6>
                    <h5>{{ $ticket->asset->asset_code ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Requester</h6>
                    <h5>{{ $ticket->user->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Assigned Technician</h6>
                    <h5>{{ $ticket->technician->name ?? 'Not Assigned' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Created At</h6>
                    <h5>{{ $ticket->created_at->format('d M Y H:i') }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Resolved At</h6>
                    <h5>{{ $ticket->resolved_at ? \Carbon\Carbon::parse($ticket->resolved_at)->format('d M Y H:i') : '-' }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card mb-4">
            <h5 class="fw-bold mb-3">Ticket Status</h5>

            @php
                $priorityClass = match($ticket->priority) {
                    'low' => 'bg-secondary-subtle text-secondary',
                    'medium' => 'bg-primary-subtle text-primary',
                    'high' => 'bg-warning-subtle text-warning',
                    'critical' => 'bg-danger-subtle text-danger',
                    default => 'bg-light text-dark',
                };

                $statusClass = match($ticket->status) {
                    'open' => 'bg-info-subtle text-info',
                    'in_progress' => 'bg-warning-subtle text-warning',
                    'pending' => 'bg-secondary-subtle text-secondary',
                    'resolved' => 'bg-success-subtle text-success',
                    'closed' => 'bg-dark text-white',
                    default => 'bg-light text-dark',
                };
            @endphp

            <div class="mb-3">
                <div class="text-muted mb-1">Priority</div>
                <span class="badge {{ $priorityClass }} px-3 py-2">
                    {{ ucfirst($ticket->priority) }}
                </span>
            </div>

            <div class="mb-3">
                <div class="text-muted mb-1">Status</div>
                <span class="badge {{ $statusClass }} px-3 py-2">
                    {{ ucwords(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>
        </div>
    </div>
</div>

@endsection