@extends('layouts.app')

@section('title', 'Locations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Locations</h2>

        <p class="text-muted mb-0">
            Manage office & asset locations
        </p>
    </div>

    <a href="{{ route('locations.create') }}"
       class="btn btn-primary shadow-sm">

        <i class="bi bi-plus-circle"></i>

        Add Location

    </a>

</div>

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>

    </div>

@endif

<div class="dashboard-card">

    <div class="table-responsive">

        <table class="table align-middle enterprise-table">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th>Name</th>

                    <th>Code</th>

                    <th>Type</th>

                    <th>Address</th>

                    <th>Status</th>
                    <th>Users</th>
                    <th>Assets</th>

                    <th width="150">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($locations as $location)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $location->name }}</strong>
                        </td>
                        <td>{{ $location->users_count }}</td>
                        <td>{{ $location->assets_count }}</td>

                        <td>{{ $location->code }}</td>

                        <td>{{ $location->type }}</td>

                        <td>{{ $location->address }}</td>

                        <td>

                            @if($location->is_active)

                                <span class="badge bg-success-subtle text-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger-subtle text-danger">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('locations.edit', $location->id) }}"
                                   class="btn btn-sm btn-light">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('locations.destroy', $location->id) }}"
                                      method="POST">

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

                            <td colspan="9"
                            class="text-center py-5 text-muted">

                            No locations found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
