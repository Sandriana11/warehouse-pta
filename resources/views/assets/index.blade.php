@extends('layouts.app')

@section('title', 'Assets')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Asset Management</h2>
        <p class="text-muted mb-0">Manage company assets & inventory</p>
    </div>

    <a href="{{ route('assets.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle"></i> Add Asset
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
                    <th>Asset Code</th>
                    <th>Asset Name</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Department</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($assets as $asset)
                    <tr>
                        <td>
                            <strong>{{ $asset->asset_code }}</strong>
                        </td>

                        <td>{{ $asset->asset_name }}</td>

                        <td>{{ $asset->category->name ?? '-' }}</td>

                        <td>{{ $asset->brand->name ?? '-' }}</td>

                        <td>{{ $asset->department->name ?? '-' }}</td>

                        <td>{{ $asset->location->name ?? '-' }}</td>

                        <td>
                            @php
                                $statusClass = match($asset->status) {
                                    'active' => 'bg-success-subtle text-success',
                                    'idle' => 'bg-secondary-subtle text-secondary',
                                    'borrowed' => 'bg-info-subtle text-info',
                                    'under_maintenance' => 'bg-warning-subtle text-warning',
                                    'damaged' => 'bg-danger-subtle text-danger',
                                    'lost' => 'bg-dark text-white',
                                    'disposal' => 'bg-secondary text-white',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <span class="badge {{ $statusClass }}">
                                {{ ucwords(str_replace('_', ' ', $asset->status)) }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('assets.show', $asset->id) }}"
                                   class="btn btn-sm btn-info text-white"
                                   title="View Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('assets.label', $asset->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-dark"
                                   title="Print QR Label">
                                    <i class="bi bi-qr-code"></i>
                                </a>

                                <a href="{{ route('assets.edit', $asset->id) }}"
                                   class="btn btn-sm btn-light"
                                   title="Edit Asset">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('assets.destroy', $asset->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this asset?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Delete Asset">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            No assets found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>

@endsection