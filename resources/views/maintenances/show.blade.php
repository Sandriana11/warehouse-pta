@extends('layouts.app')

@section('title', 'Maintenance Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Maintenance Detail</h2>
        <p class="text-muted mb-0">Maintenance record information</p>
    </div>

    <a href="{{ route('maintenances.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="dashboard-card">
    <div class="row">
        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Asset</h6>
            <h5>{{ $maintenance->asset->asset_code ?? '-' }} - {{ $maintenance->asset->asset_name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Maintenance Date</h6>
            <h5>{{ $maintenance->maintenance_date }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Title</h6>
            <h5>{{ $maintenance->title }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Type</h6>
            <h5>{{ ucwords(str_replace('_', ' ', $maintenance->type)) }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Status</h6>
            <h5>{{ ucwords(str_replace('_', ' ', $maintenance->status)) }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Vendor</h6>
            <h5>{{ $maintenance->vendor->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Handled By</h6>
            <h5>{{ $maintenance->handler->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Cost</h6>
            <h5>Rp {{ number_format($maintenance->cost ?? 0, 0, ',', '.') }}</h5>
        </div>

        <div class="col-md-12 mb-4">
            <h6 class="text-muted">Description</h6>
            <p>{{ $maintenance->description ?? '-' }}</p>
        </div>

        <div class="col-md-12">
            <h6 class="text-muted">Notes</h6>
            <p>{{ $maintenance->notes ?? '-' }}</p>
        </div>
    </div>
</div>

@endsection