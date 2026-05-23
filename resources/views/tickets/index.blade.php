@extends('layouts.app')

@section('title', 'Helpdesk Ticketing')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Helpdesk Ticketing</h2>
        <p class="text-muted mb-0">
            Manage user issues and asset-related tickets
        </p>
    </div>

    <a href="{{ route('tickets.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Create Ticket
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="dashboard-card">

    <div class="table-responsive">

        <table class="table align-middle enterprise-table">

            <thead>
                <tr>
                    <th>Ticket No</th>
                    <th>Title</th>
                    <th>Asset</th>
                    <th>Asset Owner</th>
                    <th>Requester</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Attachment</th>
                    <th>Created</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tickets as $ticket)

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

                    <tr>

                        <td>
                            <strong>{{ $ticket->ticket_number }}</strong>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $ticket->title }}
                            </div>

                            <small class="text-muted">
                                {{ \Illuminate\Support\Str::limit($ticket->description, 45) }}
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
                            {{ $ticket->asset->assignedUser->name ?? '-' }}
                        </td>

                        <td>
                            {{ $ticket->user->name ?? '-' }}
                        </td>

                        <td>
                            <span class="badge {{ $priorityClass }} px-3 py-2">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </td>

                        <td>
                            <span class="badge {{ $statusClass }} px-3 py-2">
                                {{ ucwords(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                        </td>

                        <td>
                            {{ $ticket->technician->name ?? '-' }}
                        </td>

                        <td>
                            @if(!empty($ticket->attachment))
                                <a href="{{ asset('storage/' . $ticket->attachment) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-paperclip"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            {{ optional($ticket->created_at)->format('d M Y') }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('tickets.show', $ticket->id) }}"
                                   class="btn btn-sm btn-info text-white"
                                   title="View Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if(Auth::user()->role !== 'user' || $ticket->user_id === Auth::id())
                                    <a href="{{ route('tickets.edit', $ticket->id) }}"
                                       class="btn btn-sm btn-light"
                                       title="Edit Ticket">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                @if(Auth::user()->role !== 'user')
                                    <form action="{{ route('tickets.destroy', $ticket->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger"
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