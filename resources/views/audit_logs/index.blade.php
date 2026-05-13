@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Audit Logs</h2>
        <p class="text-muted mb-0">Track user activities and system changes</p>
    </div>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle enterprise-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Activity</th>
                    <th>Model</th>
                    <th>Event</th>
                    <th>Changes</th>
                </tr>
            </thead>

            <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td>{{ $activity->created_at->format('d M Y H:i') }}</td>

                        <td>{{ $activity->causer->name ?? 'System' }}</td>

                        <td>
                            <strong>{{ $activity->description }}</strong>
                        </td>

                        <td>
                            {{ class_basename($activity->subject_type) }}
                            #{{ $activity->subject_id }}
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $activity->event ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <pre class="mb-0 small bg-light p-2 rounded">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            No audit logs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection