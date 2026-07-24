@extends('layouts.app')
@section('title', 'Stock Transfer Detail')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h2 class="fw-bold mb-1">Stock Transfer Detail</h2><p class="text-muted">{{ $assetTransfer->transfer_number }}</p></div><a href="{{ route('asset-transfers.index') }}" class="btn btn-light">Back</a></div>
<div class="dashboard-card mb-4">
    <div class="d-flex justify-content-center align-items-center gap-4 text-center py-4">
        <div><i class="bi bi-geo-alt fs-2 text-danger"></i><h4>{{ $assetTransfer->fromLocation->name ?? '-' }}</h4></div>
        <div><i class="bi bi-arrow-right fs-1 text-primary"></i><div class="fw-bold">{{ $assetTransfer->quantity }} units</div></div>
        <div><i class="bi bi-geo-alt-fill fs-2 text-success"></i><h4>{{ $assetTransfer->toLocation->name ?? '-' }}</h4></div>
    </div>
    <div class="row g-3">
        @foreach([
            'Transfer Number'=>$assetTransfer->transfer_number,
            'Date'=>optional($assetTransfer->transfer_date)->format('d M Y'),
            'Status'=>ucfirst($assetTransfer->status),
            'Asset'=>($assetTransfer->asset->asset_code ?? '-').' - '.($assetTransfer->asset->asset_name ?? '-'),
            'Reason'=>$assetTransfer->reason,
            'Reference Number'=>$assetTransfer->reference_number ?: '-',
            'Created By'=>$assetTransfer->creator->name ?? '-',
            'Completed By'=>$assetTransfer->completer->name ?? '-',
            'Completed At'=>optional($assetTransfer->completed_at)->format('d M Y H:i') ?: '-',
        ] as $label=>$value)
            <div class="col-md-4"><div class="text-muted small">{{ $label }}</div><div class="fw-semibold">{{ $value }}</div></div>
        @endforeach
        @if($assetTransfer->attachment_path)<div class="col-12"><a target="_blank" rel="noopener noreferrer" href="{{ route('asset-transfers.attachment',$assetTransfer) }}" class="btn btn-outline-primary"><i class="bi bi-paperclip"></i> {{ $assetTransfer->attachment_original_name }}</a></div>@endif
    </div>
</div>
<div class="dashboard-card"><h5 class="fw-bold mb-3">Related Stock Movements</h5><div class="table-responsive"><table class="table">
<thead><tr><th>Movement</th><th>Type</th><th>Location</th><th>Quantity</th><th>Before</th><th>After</th></tr></thead>
<tbody>@foreach($assetTransfer->stockMovements as $movement)<tr><td>{{ $movement->movement_number }}</td><td><span class="badge bg-{{ $movement->movement_type==='transfer_out'?'danger':'success' }}">{{ str_replace('_',' ',strtoupper($movement->movement_type)) }}</span></td><td>{{ $movement->location->name ?? '-' }}</td><td>{{ $movement->quantity }}</td><td>{{ $movement->stock_before }}</td><td>{{ $movement->stock_after }}</td></tr>@endforeach</tbody>
</table></div></div>
@endsection
