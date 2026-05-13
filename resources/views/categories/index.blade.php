@extends('layouts.app')

@section('title', 'Categories')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Categories</h2>

        <p class="text-muted mb-0">
            Manage asset categories
        </p>
    </div>

    <a href="{{ route('categories.create') }}"
       class="btn btn-primary shadow-sm">

        <i class="bi bi-plus-circle"></i>

        Add Category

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

                    <th>Description</th>

                    <th>Status</th>

                    <th width="150">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse ($categories as $category)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>

                        <td>
                            {{ $category->code }}
                        </td>

                        <td>
                            {{ $category->description }}
                        </td>

                        <td>

                            @if($category->is_active)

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

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="btn btn-sm btn-light">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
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

                        <td colspan="6"
                            class="text-center py-5 text-muted">

                            No categories found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection