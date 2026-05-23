@extends('layouts.app')

@section('title', 'Divisions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Divisions</h2>
        <p class="text-muted mb-0">Manage division data under each department.</p>
    </div>

    <a href="{{ route('divisions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Division
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Department</th>
                        <th>Division</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($divisions as $division)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $division->department->name ?? '-' }}</td>
                            <td class="fw-semibold">{{ $division->name }}</td>
                            <td>
                                <span class="badge {{ $division->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $division->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('divisions.edit', $division->id) }}" class="btn btn-sm btn-light">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('divisions.destroy', $division->id) }}" method="POST" onsubmit="return confirm('Delete this division?')">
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
                            <td colspan="5" class="text-center text-muted py-4">No division found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection