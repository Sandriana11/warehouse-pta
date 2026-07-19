@extends('layouts.app')

@section('title', 'Warehouse Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            {{ $warehouse->warehouse_name }}
        </h2>

        <p class="text-muted mb-0">
            Warehouse Detail Information
        </p>
    </div>

    <div>

        <a href="{{ route('warehouses.edit',$warehouse) }}"
           class="btn btn-warning text-white">

            <i class="bi bi-pencil"></i>
            Edit
        </a>

        <a href="{{ route('warehouses.index') }}"
           class="btn btn-light">

            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="dashboard-card mb-4">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-building"></i>

                Warehouse Information

            </h5>

            <table class="table table-borderless">

                <tr>
                    <th width="40%">Code</th>
                    <td>{{ $warehouse->warehouse_code }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>{{ $warehouse->warehouse_name }}</td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>
                        {{ $warehouse->location->name ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>

                        @if($warehouse->is_active)

                            <span class="badge bg-success">

                                Active

                            </span>

                        @else

                            <span class="badge bg-secondary">

                                Inactive

                            </span>

                        @endif

                    </td>
                </tr>

                <tr>

                    <th>Description</th>

                    <td>

                        {{ $warehouse->description ?: '-' }}

                    </td>

                </tr>

                <tr>

                    <th>Created</th>

                    <td>

                        {{ $warehouse->created_at->format('d M Y H:i') }}

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="row">

            <div class="col-md-4">

                <div class="dashboard-card text-center mb-3">

                    <h3 class="fw-bold text-primary">

                        {{ $warehouse->racks->count() }}

                    </h3>

                    <small class="text-muted">

                        Total Rack

                    </small>

                </div>

            </div>

            <div class="col-md-4">

                <div class="dashboard-card text-center mb-3">

                    <h3 class="fw-bold text-success">

                        {{ $warehouse->racks->sum(function($rack){
                            return $rack->bins->count();
                        }) }}

                    </h3>

                    <small class="text-muted">

                        Total Bin

                    </small>

                </div>

            </div>

            <div class="col-md-4">

                <div class="dashboard-card text-center mb-3">

                    <h3 class="fw-bold text-warning">

                        {{ $warehouse->assets->count() }}

                    </h3>

                    <small class="text-muted">

                        Total Item

                    </small>

                </div>

            </div>

        </div>

        <div class="dashboard-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">

                    Rack List

                </h5>

                <a href="{{ route('racks.create') }}"
                   class="btn btn-primary btn-sm">

                    <i class="bi bi-plus-circle"></i>

                    Add Rack

                </a>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                    <tr>

                        <th>Rack Code</th>

                        <th>Rack Name</th>

                        <th>Total Bin</th>

                        <th>Status</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($warehouse->racks as $rack)

                        <tr>

                            <td>

                                {{ $rack->rack_code }}

                            </td>

                            <td>

                                {{ $rack->rack_name }}

                            </td>

                            <td>

                                {{ $rack->bins->count() }}

                            </td>

                            <td>

                                @if($rack->is_active)

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="text-center text-muted py-5">

                                No Rack Found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection