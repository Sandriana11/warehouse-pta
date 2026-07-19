@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">
            User Management
        </h2>

        <p class="text-muted mb-0">
            Manage system users, roles, department, division, and job title.
        </p>
    </div>

    <a href="{{ route('users.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>
        Add User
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Division</th>
                        <th>Job Title</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td class="fw-semibold">
                                {{ $user->first_name ?? '-' }}
                            </td>

                            <td class="fw-semibold">
                                {{ $user->last_name ?? '-' }}
                            </td>

                            <td>
                                {{ $user->username ?? '-' }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ ucwords(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>

                            <td>
                                {{ $user->department->name ?? '-' }}
                            </td>

                            <td>
                                {{ $user->division->name ?? '-' }}
                            </td>

                            <td>
                                {{ $user->jobTitle->name ?? '-' }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-sm btn-light"
                                       title="Edit User">

                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Delete User"
                                                {{ auth()->id() === $user->id ? 'disabled' : '' }}>

                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="10"
                                class="text-center text-muted py-4">

                                No users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection