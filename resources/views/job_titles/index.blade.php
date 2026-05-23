@extends('layouts.app')

@section('title', 'Job Titles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Job Titles</h2>
        <p class="text-muted mb-0">Manage job title / jabatan under each division.</p>
    </div>

    <a href="{{ route('job-titles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Job Title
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
                        <th>Job Title</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobTitles as $jobTitle)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $jobTitle->division->department->name ?? '-' }}</td>
                            <td>{{ $jobTitle->division->name ?? '-' }}</td>
                            <td class="fw-semibold">{{ $jobTitle->name }}</td>
                            <td>
                                <span class="badge {{ $jobTitle->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $jobTitle->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('job-titles.edit', $jobTitle->id) }}" class="btn btn-sm btn-light">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('job-titles.destroy', $jobTitle->id) }}" method="POST" onsubmit="return confirm('Delete this job title?')">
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
                            <td colspan="6" class="text-center text-muted py-4">No job title found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection