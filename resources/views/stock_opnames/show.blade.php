@extends('layouts.app')

@section('title', 'Stock Opname Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Stock Opname Detail</h2>

        <p class="text-muted mb-0">
            Physical asset verification detail
        </p>
    </div>

    <a href="{{ route('stock-opnames.index') }}"
       class="btn btn-light shadow-sm">

        <i class="bi bi-arrow-left"></i>

        Back

    </a>

</div>

<div class="dashboard-card">

    <div class="row">

        <div class="col-md-6 mb-4">

            <h6 class="text-muted">
                Asset
            </h6>

            <h5>
                {{ $stockOpname->asset->asset_code ?? '-' }}
                -
                {{ $stockOpname->asset->asset_name ?? '-' }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <h6 class="text-muted">
                Checker
            </h6>

            <h5>
                {{ $stockOpname->checker->name ?? '-' }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <h6 class="text-muted">
                Opname Date
            </h6>

            <h5>
                {{ $stockOpname->opname_date }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <h6 class="text-muted">
                Physical Status
            </h6>

            <h5>
                {{ ucfirst($stockOpname->physical_status) }}
            </h5>

        </div>

        <div class="col-md-6 mb-4">

            <h6 class="text-muted">
                Condition Status
            </h6>

            <h5>
                {{ ucwords(str_replace('_', ' ', $stockOpname->condition_status)) }}
            </h5>

        </div>

        <div class="col-md-12">

            <h6 class="text-muted">
                Notes
            </h6>

            <p>
                {{ $stockOpname->notes ?? '-' }}
            </p>

        </div>

    </div>

</div>

@endsection