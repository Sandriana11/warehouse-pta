@extends('layouts.app')

@section('title', 'Ticket Detail')

@section('content')

@php
    $priorityClass = match($ticket->priority) {
        'low' => 'bg-success-subtle text-success',
        'medium' => 'bg-warning-subtle text-warning',
        'high' => 'bg-danger-subtle text-danger',
        'critical' => 'bg-dark text-white',
        'vip' => 'bg-primary-subtle text-primary',
        default => 'bg-secondary-subtle text-secondary',
    };

    $statusClass = match($ticket->status) {
        'open' => 'bg-primary-subtle text-primary',
        'in_progress' => 'bg-info-subtle text-info',
        'pending' => 'bg-warning-subtle text-warning',
        'escalated' => 'bg-danger-subtle text-danger',
        'resolved' => 'bg-success-subtle text-success',
        'closed' => 'bg-secondary-subtle text-secondary',
        'cancelled' => 'bg-dark text-white',
        default => 'bg-light text-dark',
    };

    $steps = [
        'open' => 'Open',
        'in_progress' => 'In Progress',
        'pending' => 'Pending',
        'escalated' => 'Escalated',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    $statusOrder = array_keys($steps);
    $currentIndex = array_search($ticket->status, $statusOrder);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">{{ $ticket->ticket_number }}</h2>
        <p class="text-muted mb-0">Ticket detail, issue analysis, asset information, and closure status</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->role === 'user')
            @if($ticket->user_id === auth()->id() && $ticket->canBeCancelledByUser())
                <a href="{{ route('tickets.cancel-form', $ticket->id) }}" class="btn btn-danger shadow-sm">
                    <i class="bi bi-x-circle"></i> Cancel Ticket
                </a>
            @endif
        @else
            <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning text-white shadow-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
        @endif

        <a href="{{ route('tickets.index') }}" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">

        <div class="dashboard-card mb-4">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                <div>
                    <h4 class="fw-bold mb-2">{{ $ticket->title }}</h4>

                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-light text-dark border px-3 py-2">
                            Category: {{ $ticket->category_label }}
                        </span>

                        <span class="badge {{ $priorityClass }} px-3 py-2">
                            Priority: {{ $ticket->priority_label }}
                        </span>

                        <span class="badge {{ $statusClass }} px-3 py-2">
                            Status: {{ $ticket->status_label }}
                        </span>
                    </div>
                </div>

                <div class="text-end">
                    <small class="text-muted d-block">Created At</small>
                    <strong>{{ optional($ticket->created_at)->format('d M Y H:i') }}</strong>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold mb-2">Issue Description</h6>

            @if($ticket->description)
                <p class="text-muted mb-0" style="white-space: pre-line;">{{ $ticket->description }}</p>
            @else
                <p class="text-muted mb-0">No description provided.</p>
            @endif
        </div>

        @if($ticket->status === 'cancelled')
            <div class="dashboard-card mb-4 border border-danger-subtle">
                <h5 class="fw-bold mb-4 text-danger">
                    <i class="bi bi-x-circle"></i> Cancellation Information
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="text-muted small mb-1">Cancelled By</div>
                        <h6 class="fw-bold mb-0">{{ $ticket->canceller->name ?? '-' }}</h6>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="text-muted small mb-1">Cancelled At</div>
                        <h6 class="fw-bold mb-0">{{ optional($ticket->cancelled_at)->format('d M Y H:i') ?? '-' }}</h6>
                    </div>
                </div>

                <div>
                    <div class="text-muted small mb-1">Cancellation Reason</div>
                    <div class="fw-semibold" style="white-space: pre-line;">
                        {{ $ticket->cancel_reason ?: '-' }}
                    </div>
                </div>
            </div>
        @endif

        <div class="dashboard-card mb-4">
            <h5 class="fw-bold mb-4">Analysis & Action</h5>

            <div class="mb-4">
                <div class="text-muted small mb-1">Root Cause</div>
                <div class="fw-semibold" style="white-space: pre-line;">
                    {{ $ticket->root_cause ?: '-' }}
                </div>
            </div>

            <div class="mb-4">
                <div class="text-muted small mb-1">Action Taken</div>
                <div class="fw-semibold" style="white-space: pre-line;">
                    {{ $ticket->action_taken ?: '-' }}
                </div>
            </div>

            <div>
                <div class="text-muted small mb-1">Resolution Summary</div>
                <div class="fw-semibold" style="white-space: pre-line;">
                    {{ $ticket->resolution_summary ?: '-' }}
                </div>
            </div>
        </div>

        <div class="dashboard-card mb-4">
            <h5 class="fw-bold mb-4">Related Asset</h5>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Asset Name</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->asset_name ?? 'General IT Issue' }}</h6>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Asset Code</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->asset_code ?? '-' }}</h6>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Serial Number</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->serial_number ?? '-' }}</h6>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Assigned Owner</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->assignedUser->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Department</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->department->name ?? '-' }}</h6>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="text-muted small mb-1">Location</div>
                    <h6 class="fw-bold mb-0">{{ $ticket->asset->location->name ?? '-' }}</h6>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <h5 class="fw-bold mb-4">Attachment</h5>

            @if(!empty($ticket->attachment))
                <a href="{{ asset('storage/' . $ticket->attachment) }}"
                   target="_blank"
                   class="btn btn-outline-primary">
                    <i class="bi bi-paperclip"></i> View Attachment
                </a>

                <div class="text-muted small mt-2">
                    File uploaded by requester or IT support.
                </div>
            @else
                <div class="text-muted">No attachment uploaded.</div>
            @endif
        </div>

    </div>

    <div class="col-xl-4">

        <div class="dashboard-card mb-4">
            <h5 class="fw-bold mb-4">Ticket Information</h5>

            <div class="info-row">
                <span>Requester</span>
                <strong>{{ $ticket->user->name ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Requester Email</span>
                <strong>{{ $ticket->user->email ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Job Title</span>
                <strong>{{ $ticket->user->jobTitle->name ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Department</span>
                <strong>{{ $ticket->user->department->name ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Technician</span>
                <strong>{{ $ticket->technician->name ?? 'Not Assigned' }}</strong>
            </div>

            <div class="info-row">
                <span>Created</span>
                <strong>{{ optional($ticket->created_at)->format('d M Y H:i') }}</strong>
            </div>

            <div class="info-row">
                <span>Last Updated</span>
                <strong>{{ optional($ticket->updated_at)->format('d M Y H:i') }}</strong>
            </div>

            <div class="info-row">
                <span>Resolved</span>
                <strong>{{ optional($ticket->resolved_at)->format('d M Y H:i') ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Closed</span>
                <strong>{{ optional($ticket->closed_at)->format('d M Y H:i') ?? '-' }}</strong>
            </div>

            <div class="info-row">
                <span>Closed By</span>
                <strong>{{ $ticket->closer->name ?? '-' }}</strong>
            </div>

            @if($ticket->status === 'cancelled')
                <div class="info-row">
                    <span>Cancelled</span>
                    <strong>{{ optional($ticket->cancelled_at)->format('d M Y H:i') ?? '-' }}</strong>
                </div>

                <div class="info-row">
                    <span>Cancelled By</span>
                    <strong>{{ $ticket->canceller->name ?? '-' }}</strong>
                </div>
            @endif

            <div class="info-row">
                <span>Resolution Time</span>
                <strong>{{ $ticket->resolution_time }}</strong>
            </div>

            <div class="info-row">
                <span>User Confirmation</span>
                <strong>{{ $ticket->user_confirmation ? 'Yes' : 'No' }}</strong>
            </div>
        </div>

        <div class="dashboard-card">
            <h5 class="fw-bold mb-4">Progress Timeline</h5>

            @if($ticket->status === 'cancelled')
                <div class="timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-dot">
                            <i class="bi bi-check"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Open</div>
                            <small class="text-muted">Ticket was submitted</small>
                        </div>
                    </div>

                    <div class="timeline-item cancelled current">
                        <div class="timeline-dot">
                            <i class="bi bi-x"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">Cancelled</div>
                            <small class="text-muted">Cancelled by requester</small>
                        </div>
                    </div>
                </div>
            @else
                <div class="timeline">
                    @foreach($steps as $key => $label)
                        @php
                            $stepIndex = array_search($key, $statusOrder);
                            $isCompleted = $currentIndex !== false && $stepIndex <= $currentIndex;
                            $isCurrent = $ticket->status === $key;
                        @endphp

                        <div class="timeline-item {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'current' : '' }}">
                            <div class="timeline-dot">
                                @if($isCompleted)
                                    <i class="bi bi-check"></i>
                                @endif
                            </div>

                            <div>
                                <div class="fw-semibold">{{ $label }}</div>

                                @if($isCurrent)
                                    <small class="text-muted">Current status</small>
                                @else
                                    <small class="text-muted">
                                        {{ $isCompleted ? 'Passed' : 'Waiting' }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row span {
        color: #6b7280;
        font-size: 13px;
    }

    .info-row strong {
        font-size: 13px;
        text-align: right;
    }

    .timeline {
        position: relative;
    }

    .timeline-item {
        display: flex;
        gap: 14px;
        position: relative;
        padding-bottom: 24px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-item::before {
        content: "";
        position: absolute;
        left: 13px;
        top: 28px;
        width: 2px;
        height: calc(100% - 18px);
        background: #e5e7eb;
    }

    .timeline-item:last-child::before {
        display: none;
    }

    .timeline-dot {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #e5e7eb;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        flex-shrink: 0;
        font-size: 16px;
    }

    .timeline-item.completed .timeline-dot {
        background: #22c55e;
    }

    .timeline-item.current .timeline-dot {
        background: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
    }

    .timeline-item.cancelled .timeline-dot {
        background: #dc2626;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.15);
    }
</style>
@endpush