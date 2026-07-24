@extends('layouts.app')
@section('title', 'Stock Transfer')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div><h2 class="fw-bold mb-1">Stock Transfer</h2><p class="text-muted mb-0">Permanent stock movement between locations.</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('asset-transfers.export-pdf', request()->query()) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        <a href="{{ route('asset-transfers.export-excel', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet"></i> CSV</a>
        <a href="{{ route('asset-transfers.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Create Transfer</a>
    </div>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="dashboard-card mb-4"><form method="GET" class="row g-2">
    <div class="col-lg-3"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Transfer number, reference, item"></div>
    <div class="col-lg-2"><select name="asset_id" class="form-select"><option value="">All Assets</option>@foreach($assets as $asset)<option value="{{ $asset->id }}" @selected(request('asset_id') == $asset->id)>{{ $asset->asset_code }} - {{ $asset->asset_name }}</option>@endforeach</select></div>
    <div class="col-lg-2"><select name="from_location_id" class="form-select"><option value="">All Sources</option>@foreach($locations as $location)<option value="{{ $location->id }}" @selected(request('from_location_id') == $location->id)>{{ $location->name }}</option>@endforeach</select></div>
    <div class="col-lg-2"><select name="to_location_id" class="form-select"><option value="">All Destinations</option>@foreach($locations as $location)<option value="{{ $location->id }}" @selected(request('to_location_id') == $location->id)>{{ $location->name }}</option>@endforeach</select></div>
    <div class="col-lg-2"><select name="status" class="form-select"><option value="">All Statuses</option><option value="completed" @selected(request('status') === 'completed')>Completed</option><option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option></select></div>
    <div class="col-lg-1"><button class="btn btn-outline-primary w-100">Filter</button></div>
    <div class="col-md-3"><input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control"></div>
</form></div>
<div class="dashboard-card"><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Transfer Number</th><th>Date</th><th>Asset</th><th>From</th><th>To</th><th>Qty</th><th>Status</th><th>Created By</th><th></th></tr></thead>
<tbody>@forelse($transfers as $transfer)<tr>
    <td class="fw-semibold">{{ $transfer->transfer_number }}</td><td>{{ optional($transfer->transfer_date)->format('d M Y') }}</td>
    <td>{{ $transfer->asset->asset_name ?? '-' }}<div class="small text-muted">{{ $transfer->asset->asset_code ?? '-' }}</div></td>
    <td>{{ $transfer->fromLocation->name ?? '-' }}</td><td>{{ $transfer->toLocation->name ?? '-' }}</td><td>{{ $transfer->quantity }}</td>
    <td><span class="badge bg-{{ $transfer->status === 'completed' ? 'success' : 'secondary' }}">{{ ucfirst($transfer->status) }}</span></td>
    <td>{{ $transfer->creator->name ?? '-' }}</td><td><a href="{{ route('asset-transfers.show', $transfer) }}" class="btn btn-sm btn-outline-primary">View</a></td>
</tr>@empty<tr><td colspan="9" class="text-center text-muted py-4">No stock transfers found.</td></tr>@endforelse</tbody>
</table></div>{{ $transfers->links() }}</div>
@endsection
