@extends('layouts.app')

@section('title', 'Helpdesk Ticketing')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Helpdesk Ticketing</h2>
        <p class="text-muted mb-0">Manage user issues and asset-related tickets</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        @if(auth()->user()->role !== 'user')
            <a href="{{ route('tickets.export.excel', request()->query()) }}" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>

            <a href="{{ route('tickets.export.pdf', request()->query()) }}" class="btn btn-danger shadow-sm">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        @endif

        <a href="{{ route('tickets.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Create Ticket
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle enterprise-table mb-0">
            <thead>
                <tr>
                    <th>Ticket No</th>
                    <th>Subject</th>
                    <th>Category</th>
                    <th>Requester</th>
                    <th>Asset</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Resolution Time</th>
                    <th>Created</th>
                    <th width="170" class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tickets as $ticket)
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
                    @endphp

                    <tr>
                        <td>
                            <strong>{{ $ticket->ticket_number ?? '-' }}</strong>
                        </td>

                        <td>
                            <div class="fw-semibold">{{ $ticket->title ?? '-' }}</div>
                            <small class="text-muted">
                                {{ \Illuminate\Support\Str::limit($ticket->description ?? '-', 50) }}
                            </small>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border px-3 py-2">
                                {{ $ticket->category_label }}
                            </span>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $ticket->user->name ?? '-' }}
                            </div>
                            <small class="text-muted">
                                {{ $ticket->user->department->name ?? '-' }}
                            </small>
                        </td>

                        <td>
                            @if($ticket->asset)
                                <strong>{{ $ticket->asset->asset_code ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $ticket->asset->asset_name ?? '-' }}
                                </small>
                            @else
                                <span class="text-muted">General IT Issue</span>
                            @endif
                        </td>

                        <td>
                            <span class="badge {{ $priorityClass }} px-3 py-2">
                                {{ $ticket->priority_label }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $statusClass }} px-3 py-2">
                                {{ $ticket->status_label }}
                            </span>

                            @if($ticket->status === 'cancelled')
                                <div>
                                    <small class="text-muted">
                                        Cancelled by {{ $ticket->canceller->name ?? '-' }}
                                    </small>
                                </div>
                            @endif
                        </td>

                        <td>
                            {{ $ticket->technician->name ?? '-' }}
                        </td>

                        <td>
                            {{ $ticket->resolution_time ?? '-' }}
                        </td>

                        <td>
                            <div>{{ optional($ticket->created_at)->format('d M Y') }}</div>
                            <small class="text-muted">
                                {{ optional($ticket->created_at)->format('H:i') }}
                            </small>
                        </td>

                        <td>
                            <div class="ticket-action-buttons justify-content-center">
                                <a href="{{ route('tickets.show', $ticket->id) }}"
                                   class="btn btn-sm btn-info text-white shadow-sm"
                                   title="View Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if(auth()->user()->role === 'user')
                                    @if($ticket->user_id === auth()->id() && $ticket->canBeCancelledByUser())
                                        <a href="{{ route('tickets.cancel-form', $ticket->id) }}"
                                           class="btn btn-sm btn-danger shadow-sm"
                                           title="Cancel Ticket">
                                            <i class="bi bi-x-circle"></i>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('tickets.edit', $ticket->id) }}"
                                       class="btn btn-sm btn-light shadow-sm"
                                       title="Edit Ticket">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('tickets.destroy', $ticket->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger shadow-sm"
                                                title="Delete Ticket">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            No tickets found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('styles')
<style>
    .enterprise-table thead th {
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
        padding: 14px 12px;
    }

    .enterprise-table tbody td {
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        padding: 13px 12px;
        white-space: nowrap;
    }

    .ticket-action-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .ticket-action-buttons .btn {
        width: 31px;
        height: 31px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .ticket-action-buttons form {
        margin: 0;
    }
</style>
@endpush