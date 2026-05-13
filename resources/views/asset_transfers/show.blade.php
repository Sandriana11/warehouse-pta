@extends('layouts.app')

@section('title', 'Transfer Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Transfer Detail</h2>
        <p class="text-muted mb-0">Asset transfer history detail</p>
    </div>

    <a href="{{ route('asset-transfers.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="dashboard-card">
    <div class="row">
        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Asset</h6>
            <h5>{{ $assetTransfer->asset->asset_code ?? '-' }} - {{ $assetTransfer->asset->asset_name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Transfer Date</h6>
            <h5>{{ $assetTransfer->transfer_date }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">From User</h6>
            <h5>{{ $assetTransfer->fromUser->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">To User</h6>
            <h5>{{ $assetTransfer->toUser->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">From Department</h6>
            <h5>{{ $assetTransfer->fromDepartment->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">To Department</h6>
            <h5>{{ $assetTransfer->toDepartment->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">From Location</h6>
            <h5>{{ $assetTransfer->fromLocation->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">To Location</h6>
            <h5>{{ $assetTransfer->toLocation->name ?? '-' }}</h5>
        </div>

        <div class="col-md-6 mb-4">
            <h6 class="text-muted">Created By</h6>
            <h5>{{ $assetTransfer->creator->name ?? '-' }}</h5>
        </div>

        <div class="col-md-12">
            <h6 class="text-muted">Notes</h6>
            <p>{{ $assetTransfer->notes ?? '-' }}</p>
        </div>
    </div>
</div>

@endsection