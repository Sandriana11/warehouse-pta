@extends('layouts.app')

@section('title', 'Asset Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            {{ $asset->asset_name }}
        </h2>

        <p class="text-muted mb-0">
            Asset detail information
        </p>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('assets.edit', $asset->id) }}"
           class="btn btn-warning text-white shadow-sm">

            <i class="bi bi-pencil"></i>

            Edit

        </a>

        <a href="{{ route('assets.index') }}"
           class="btn btn-light shadow-sm">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

</div>

<div class="row">

    <div class="col-md-4">

        <div class="dashboard-card text-center">

            @if($asset->photo)

                <img src="{{ asset('storage/' . $asset->photo) }}"
                     class="img-fluid rounded shadow-sm mb-3"
                     style="max-height:300px; object-fit:cover;">

            @else

                <div class="py-5 text-muted">

                    <i class="bi bi-image"
                       style="font-size:80px;"></i>

                    <p class="mt-3">
                        No Image
                    </p>

                </div>

            @endif

            <h5 class="fw-bold">
                {{ $asset->asset_name }}
            </h5>

            <p class="text-muted">
                {{ $asset->asset_code }}
            </p>

            <span class="badge bg-success-subtle text-success px-3 py-2">

                {{ ucfirst($asset->status) }}

            </span>

        </div>

    </div>

    <div class="col-md-8">

        <div class="dashboard-card">

            <div class="row">

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Asset Code
                    </h6>

                    <h5>
                        {{ $asset->asset_code }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Serial Number
                    </h6>

                    <h5>
                        {{ $asset->serial_number ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Model
                    </h6>

                    <h5>
                        {{ $asset->model ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Category
                    </h6>

                    <h5>
                        {{ $asset->category->name ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Brand
                    </h6>

                    <h5>
                        {{ $asset->brand->name ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Department
                    </h6>

                    <h5>
                        {{ $asset->department->name ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Location
                    </h6>

                    <h5>
                        {{ $asset->location->name ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Assigned User
                    </h6>

                    <h5>
                        {{ $asset->assignedUser->name ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Purchase Date
                    </h6>

                    <h5>
                        {{ $asset->purchase_date ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Warranty Expiry
                    </h6>

                    <h5>
                        {{ $asset->warranty_expiry ?? '-' }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Purchase Price
                    </h6>

                    <h5>
                        Rp {{ number_format($asset->purchase_price ?? 0, 0, ',', '.') }}
                    </h5>

                </div>

                <div class="col-md-6 mb-4">

                    <h6 class="text-muted">
                        Condition
                    </h6>

                    <h5>
                        {{ ucfirst(str_replace('_', ' ', $asset->condition)) }}
                    </h5>

                </div>

                <div class="col-md-12">

                    <h6 class="text-muted">
                        Description
                    </h6>

                    <p>
                        {{ $asset->description ?? '-' }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection