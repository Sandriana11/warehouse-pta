@extends('layouts.app')

@section('title', 'Brands')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Brands</h2>

        <p class="text-muted mb-0">
            Manage asset brands
        </p>
    </div>

    <a href="{{ route('brands.create') }}"
       class="btn btn-primary shadow-sm">

        <i class="bi bi-plus-circle"></i>

        Add Brand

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

                @forelse ($brands as $brand)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>{{ $brand->name }}</strong>
                        </td>

                        <td>
                            {{ $brand->code }}
                        </td>

                        <td>
                            {{ $brand->description }}
                        </td>

                        <td>

                            @if($brand->is_active)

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

                                <a href="{{ route('brands.edit', $brand->id) }}"
                                   class="btn btn-sm btn-light">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('brands.destroy', $brand->id) }}"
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

                            No brands found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection