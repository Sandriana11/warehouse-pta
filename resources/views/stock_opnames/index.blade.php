@extends('layouts.app')

@section('title', 'Stock Opname')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Stock Opname</h2>

        <p class="text-muted mb-0">
            Physical asset verification & inventory audit
        </p>
    </div>

    <a href="{{ route('stock-opnames.create') }}"
       class="btn btn-primary shadow-sm">

        <i class="bi bi-plus-circle"></i>

        New Opname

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

                    <th>Date</th>

                    <th>Asset</th>

                    <th>Checker</th>

                    <th>Physical</th>

                    <th>Condition</th>

                    <th width="140">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($stockOpnames as $opname)

                    <tr>

                        <td>{{ $opname->opname_date }}</td>

                        <td>
                            <strong>
                                {{ $opname->asset->asset_code ?? '-' }}
                            </strong>

                            <br>

                            <small class="text-muted">
                                {{ $opname->asset->asset_name ?? '-' }}
                            </small>
                        </td>

                        <td>
                            {{ $opname->checker->name ?? '-' }}
                        </td>

                        <td>

                            @php
                                $physicalClass = match($opname->physical_status) {
                                    'found' => 'bg-success-subtle text-success',
                                    'missing' => 'bg-danger-subtle text-danger',
                                    'damaged' => 'bg-warning-subtle text-warning',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <span class="badge {{ $physicalClass }}">
                                {{ ucfirst($opname->physical_status) }}
                            </span>

                        </td>

                        <td>

                            @php
                                $conditionClass = match($opname->condition_status) {
                                    'good' => 'bg-success-subtle text-success',
                                    'minor_issue' => 'bg-warning-subtle text-warning',
                                    'damaged' => 'bg-danger-subtle text-danger',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <span class="badge {{ $conditionClass }}">
                                {{ ucwords(str_replace('_', ' ', $opname->condition_status)) }}
                            </span>

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('stock-opnames.show', $opname->id) }}"
                                   class="btn btn-sm btn-info text-white">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <form action="{{ route('stock-opnames.destroy', $opname->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this stock opname record?')">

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

                            No stock opname records found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection