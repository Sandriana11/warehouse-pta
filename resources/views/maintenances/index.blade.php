@extends('layouts.app')

@section('title', 'Maintenance')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Maintenance</h2>
        <p class="text-muted mb-0">Track asset maintenance, service, and repair activities</p>
    </div>

    <a href="{{ route('maintenances.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Add Maintenance
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table align-middle enterprise-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Asset</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Vendor</th>
                    <th>Cost</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($maintenances as $maintenance)
                    <tr>
                        <td>{{ $maintenance->maintenance_date }}</td>

                        <td>
                            <strong>{{ $maintenance->asset->asset_code ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $maintenance->asset->asset_name ?? '-' }}</small>
                        </td>

                        <td>{{ $maintenance->title }}</td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ ucwords(str_replace('_', ' ', $maintenance->type)) }}
                            </span>
                        </td>

                        <td>
                            @php
                                $statusClass = match($maintenance->status) {
                                    'scheduled' => 'bg-info-subtle text-info',
                                    'in_progress' => 'bg-warning-subtle text-warning',
                                    'completed' => 'bg-success-subtle text-success',
                                    'cancelled' => 'bg-danger-subtle text-danger',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <span class="badge {{ $statusClass }}">
                                {{ ucwords(str_replace('_', ' ', $maintenance->status)) }}
                            </span>
                        </td>

                        <td>{{ $maintenance->vendor->name ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($maintenance->cost ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('maintenances.show', $maintenance->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('maintenances.edit', $maintenance->id) }}"
                                   class="btn btn-sm btn-light">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('maintenances.destroy', $maintenance->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this maintenance record?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            No maintenance records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection