@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="alert alert-info d-flex justify-content-between align-items-center"><div><strong>Stock Transfer Report</strong><div class="small">{{ $stockTransferTotal }} total transfers; {{ $stockTransfersThisMonth }} this month.</div></div><a href="{{ route('asset-transfers.index') }}" class="btn btn-sm btn-primary">Open Transfer Report</a></div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Reports & Analytics</h2>
        <p class="text-muted mb-0">Overview asset, ticket, maintenance, and stock opname performance</p>
    </div>
</div>

<div class="row mb-4">

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Total Assets</p>
            <h2 class="fw-bold">{{ $totalAssets }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Active Assets</p>
            <h2 class="fw-bold text-success">{{ $activeAssets }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Damaged Assets</p>
            <h2 class="fw-bold text-danger">{{ $damagedAssets }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Open Tickets</p>
            <h2 class="fw-bold text-primary">{{ $openTickets }}</h2>
        </div>
    </div>

</div>

<div class="row mb-4">

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Critical Tickets</p>
            <h2 class="fw-bold text-danger">{{ $criticalTickets }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Maintenance Records</p>
            <h2 class="fw-bold">{{ $maintenanceTotal }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Stock Opname</p>
            <h2 class="fw-bold">{{ $stockOpnameTotal }}</h2>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <p class="text-muted mb-1">Missing Assets</p>
            <h2 class="fw-bold text-danger">{{ $missingAssets }}</h2>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6 mb-4">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-3">Assets by Status</h5>

            <table class="table enterprise-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($assetsByStatus as $item)
                        <tr>
                            <td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                            <td><strong>{{ $item->total }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted text-center py-4">
                                No asset data available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-3">Tickets by Status</h5>

            <table class="table enterprise-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ticketsByStatus as $item)
                        <tr>
                            <td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                            <td><strong>{{ $item->total }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted text-center py-4">
                                No ticket data available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
