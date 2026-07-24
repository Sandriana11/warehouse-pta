@extends('layouts.app')

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;

    $currentStock = (int) ($asset->current_stock ?? 0);
    $minimumStock = (int) ($asset->minimum_stock ?? 0);

    $unitLabel = $asset->unit->code
        ?? $asset->unit->name
        ?? '';

    $isOutOfStock = $currentStock <= 0;

    $isLowStock = !$isOutOfStock
        && $minimumStock > 0
        && $currentStock <= $minimumStock;

    $stockStatusLabel = match (true) {
        $isOutOfStock => 'Out of Stock',
        $isLowStock => 'Low Stock',
        default => 'Available',
    };

    $stockStatusClass = match (true) {
        $isOutOfStock => 'bg-danger-subtle text-danger',
        $isLowStock => 'bg-warning-subtle text-warning',
        default => 'bg-success-subtle text-success',
    };

    $itemStatusClass = match ($asset->status) {
        'active', 'available', 'idle' => 'bg-success-subtle text-success',
        'borrowed' => 'bg-primary-subtle text-primary',
        'under_maintenance' => 'bg-warning-subtle text-warning',
        'damaged', 'lost', 'disposal' => 'bg-danger-subtle text-danger',
        default => 'bg-secondary-subtle text-secondary',
    };

    $conditionClass = match ($asset->condition) {
        'good' => 'bg-success-subtle text-success',
        'minor_issue', 'fair' => 'bg-warning-subtle text-warning',
        'damaged', 'poor' => 'bg-danger-subtle text-danger',
        default => 'bg-secondary-subtle text-secondary',
    };

    $itemTypeClass = match ($asset->item_type) {
        'borrowable' => 'bg-primary-subtle text-primary',
        'consumable' => 'bg-success-subtle text-success',
        default => 'bg-secondary-subtle text-secondary',
    };
@endphp

@section('title', 'Item Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h2 class="fw-bold mb-1">
            {{ $asset->asset_name }}
        </h2>

        <p class="text-muted mb-0">
            Item information, storage location, stock status, and movement history.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        @if($asset->reference_file_path)<a target="_blank" rel="noopener noreferrer" href="{{ route('assets.reference',$asset) }}" class="btn btn-outline-primary"><i class="bi bi-paperclip"></i> View Reference</a>@endif
        @if($asset->po_file_path)<a target="_blank" href="{{ route('assets.document',[$asset,'po']) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-text"></i> View PO</a>@endif
        @if($asset->do_file_path)<a target="_blank" href="{{ route('assets.document',[$asset,'do']) }}" class="btn btn-outline-warning"><i class="bi bi-file-earmark-check"></i> View DO</a>@endif

        <a href="{{ route('assets.edit', $asset->id) }}"
           class="btn btn-warning text-white shadow-sm">

            <i class="bi bi-pencil"></i>
            Edit Item

        </a>

        <a href="{{ route('assets.index') }}"
           class="btn btn-light shadow-sm">

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>

</div>

{{-- STOCK SUMMARY --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">

        <div class="summary-card">

            <div class="summary-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <div class="summary-label">
                    Current Stock
                </div>

                <div class="summary-value">
                    {{ number_format($currentStock) }}

                    @if($unitLabel)
                        <span>{{ $unitLabel }}</span>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="summary-card">

            <div class="summary-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>
                <div class="summary-label">
                    Minimum Stock
                </div>

                <div class="summary-value">
                    {{ number_format($minimumStock) }}

                    @if($unitLabel)
                        <span>{{ $unitLabel }}</span>
                    @endif
                </div>
            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="summary-card">

            <div class="summary-icon">
                <i class="bi bi-activity"></i>
            </div>

            <div>
                <div class="summary-label">
                    Stock Status
                </div>

                <div class="mt-2">
                    <span class="badge {{ $stockStatusClass }} px-3 py-2">
                        {{ $stockStatusLabel }}
                    </span>
                </div>
            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6">

        <div class="summary-card">

            <div class="summary-icon">
                <i class="bi bi-tag"></i>
            </div>

            <div>
                <div class="summary-label">
                    Item Type
                </div>

                <div class="mt-2">
                    <span class="badge {{ $itemTypeClass }} px-3 py-2">
                        {{ ucwords(str_replace('_', ' ', $asset->item_type ?? '-')) }}
                    </span>
                </div>
            </div>

        </div>

    </div>

</div>

<div class="row g-4 mb-4">

    {{-- ITEM PROFILE --}}
    <div class="col-xl-4">

        <div class="dashboard-card h-100">

            <div class="item-profile">

                @if($asset->photo)

                    <img src="{{ asset('storage/' . $asset->photo) }}"
                         alt="{{ $asset->asset_name }}"
                         loading="lazy"
                         decoding="async"
                         class="item-image">

                @else

                    <div class="item-image-placeholder">
                        <i class="bi bi-box-seam"></i>
                        <span>No Item Photo</span>
                    </div>

                @endif

                <h4 class="fw-bold mb-1">
                    {{ $asset->asset_name }}
                </h4>

                <div class="text-muted mb-3">
                    {{ $asset->asset_code }}
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap mb-4">

                    <span class="badge {{ $itemStatusClass }} px-3 py-2">
                        {{ ucwords(str_replace('_', ' ', $asset->status ?? '-')) }}
                    </span>

                    <span class="badge {{ $conditionClass }} px-3 py-2">
                        {{ ucwords(str_replace('_', ' ', $asset->condition ?? '-')) }}
                    </span>

                </div>

                <div class="qr-wrapper">

                    <div class="qr-title">
                        QR Item
                    </div>

                    <div class="qr-box">
                        {!! QrCode::size(170)->generate(
                            route('assets.public-scan', $asset->public_token)
                        ) !!}
                    </div>

                    <small class="text-muted d-block mt-2">
                        Scan to open the public asset identification page.
                    </small>

                    <a href="{{ route('assets.label', $asset->id) }}"
                       target="_blank"
                       class="btn btn-dark btn-sm mt-3">

                        <i class="bi bi-printer"></i>
                        Print Label

                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- ITEM INFORMATION --}}
    <div class="col-xl-8">

        <div class="dashboard-card mb-4">

            <div class="section-title">
                <i class="bi bi-info-circle"></i>
                Item Information
            </div>

            <div class="row">

                <div class="col-md-6 mb-4">
                    <div class="info-label">Item Code</div>
                    <div class="info-value">
                        {{ $asset->asset_code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="info-label">Item Name</div>
                    <div class="info-value">
                        {{ $asset->asset_name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="info-label">Category</div>
                    <div class="info-value">
                        {{ $asset->category->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="info-label">Brand</div>
                    <div class="info-value">
                        {{ $asset->brand->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="info-label">Unit</div>

                    <div class="info-value">
                        {{ $asset->unit->name ?? '-' }}

                        @if($asset->unit?->code)
                            <span class="text-muted">
                                ({{ $asset->unit->code }})
                            </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="info-label">Supplier</div>
                    <div class="info-value">
                        {{ $asset->supplier->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="info-label">
                        Model / Specification
                    </div>

                    <div class="info-value">
                        {{ $asset->model ?? '-' }}
                    </div>
                </div>

            </div>

        </div>

        {{-- STORAGE INFORMATION --}}
        <div class="dashboard-card">

            <div class="section-title">
                <i class="bi bi-geo-alt"></i>
                Storage Information
            </div>

            <div class="storage-path">

                <div class="storage-step">

                    <div class="storage-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <div class="storage-content">
                        <div class="storage-label">
                            Location
                        </div>

                        <div class="storage-value">
                            {{ $asset->locations->pluck('name')->join(', ') ?: ($asset->location->name ?? '-') }}
                        </div>
                    </div>

                </div>

                <i class="bi bi-chevron-right storage-arrow"></i>

                <div class="storage-step">

                    <div class="storage-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <div class="storage-content">
                        <div class="storage-label">
                            Warehouse
                        </div>

                        <div class="storage-value">
                            {{ $asset->warehouse->warehouse_name ?? '-' }}
                        </div>

                        <div class="storage-code">
                            {{ $asset->warehouse->warehouse_code ?? '' }}
                        </div>
                    </div>

                </div>

                <i class="bi bi-chevron-right storage-arrow"></i>

                <div class="storage-step">

                    <div class="storage-icon">
                        <i class="bi bi-layout-three-columns"></i>
                    </div>

                    <div class="storage-content">
                        <div class="storage-label">
                            Rack
                        </div>

                        <div class="storage-value">
                            {{ $asset->rack->rack_name ?? '-' }}
                        </div>

                        <div class="storage-code">
                            {{ $asset->rack->rack_code ?? '' }}
                        </div>
                    </div>

                </div>

                <i class="bi bi-chevron-right storage-arrow"></i>

                <div class="storage-step">

                    <div class="storage-icon">
                        <i class="bi bi-box"></i>
                    </div>

                    <div class="storage-content">
                        <div class="storage-label">
                            Bin
                        </div>

                        <div class="storage-value">
                            {{ $asset->bin->bin_name ?? '-' }}
                        </div>

                        <div class="storage-code">
                            {{ $asset->bin->bin_code ?? '' }}
                        </div>
                    </div>

                </div>

            </div>

            @if(!$asset->warehouse_id || !$asset->rack_id || !$asset->bin_id)

                <div class="alert alert-warning border-0 mt-4 mb-0">

                    <i class="bi bi-exclamation-triangle me-1"></i>

                    Storage position is incomplete. Edit this item and select
                    Warehouse, Rack, and Bin.

                </div>

            @endif

        </div>

    </div>

</div>

{{-- INVENTORY AND PROCUREMENT --}}
<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="dashboard-card h-100">

            <div class="section-title">
                <i class="bi bi-bar-chart"></i>
                Inventory Information
            </div>

            <div class="detail-grid">

                <div class="detail-box" style="grid-column: 1 / -1">
                    <div class="detail-label">Location Stock Allocation</div>
                    <div class="table-responsive mt-2">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Location</th><th>Quantity</th><th>Reserved</th><th>Borrowed</th><th>Available</th></tr></thead>
                            <tbody>
                            @foreach($asset->locations as $location)
                                <tr><td>{{ $location->name }}</td><td>{{ $location->pivot->quantity }}</td><td>{{ $location->pivot->reserved_quantity }}</td><td>{{ $location->pivot->borrowed_quantity }}</td><td>{{ max(0, $location->pivot->quantity - $location->pivot->reserved_quantity - $location->pivot->borrowed_quantity) }}</td></tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Current Stock
                    </div>

                    <div class="detail-value">
                        {{ number_format($currentStock) }}
                        {{ $unitLabel }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Minimum Stock
                    </div>

                    <div class="detail-value">
                        {{ number_format($minimumStock) }}
                        {{ $unitLabel }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Item Type
                    </div>

                    <div class="detail-value">
                        {{ ucwords(str_replace('_', ' ', $asset->item_type ?? '-')) }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Stock Status
                    </div>

                    <div>
                        <span class="badge {{ $stockStatusClass }} px-3 py-2">
                            {{ $stockStatusLabel }}
                        </span>
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Item Status
                    </div>

                    <div>
                        <span class="badge {{ $itemStatusClass }} px-3 py-2">
                            {{ ucwords(str_replace('_', ' ', $asset->status ?? '-')) }}
                        </span>
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Condition
                    </div>

                    <div>
                        <span class="badge {{ $conditionClass }} px-3 py-2">
                            {{ ucwords(str_replace('_', ' ', $asset->condition ?? '-')) }}
                        </span>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="dashboard-card h-100">

            <div class="section-title">
                <i class="bi bi-receipt"></i>
                Procurement Information
            </div>

            <div class="detail-grid">

                <div class="detail-box">
                    <div class="detail-label">
                        Supplier
                    </div>

                    <div class="detail-value">
                        {{ $asset->supplier->name ?? '-' }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        PO Number
                    </div>

                    <div class="detail-value">
                        {{ $asset->po_number ?? '-' }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Purchase Date
                    </div>

                    <div class="detail-value">
                        {{ optional($asset->purchase_date)->format('d M Y') ?? '-' }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Purchase Price
                    </div>

                    <div class="detail-value">
                        Rp {{ number_format(
                            $asset->purchase_price ?? 0,
                            0,
                            ',',
                            '.'
                        ) }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Created At
                    </div>

                    <div class="detail-value">
                        {{ optional($asset->created_at)->format('d M Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="detail-box">
                    <div class="detail-label">
                        Last Updated
                    </div>

                    <div class="detail-value">
                        {{ optional($asset->updated_at)->format('d M Y H:i') ?? '-' }}
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

{{-- DESCRIPTION --}}
<div class="dashboard-card mb-4">

    <div class="section-title">
        <i class="bi bi-card-text"></i>
        Description
    </div>

    <div class="description-box">
        {{ $asset->description ?: 'No description available.' }}
    </div>

</div>

{{-- ITEM HISTORY --}}
<div class="dashboard-card">

    <div class="section-title">
        <i class="bi bi-clock-history"></i>
        Item History
    </div>

    <ul class="nav nav-tabs item-tabs mb-4"
        id="itemHistoryTabs"
        role="tablist">

        <li class="nav-item">
            <button class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#movement-history"
                    type="button">

                Stock Movement

            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#borrowing-history"
                    type="button">

                Borrowing

            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#opname-history"
                    type="button">

                Stock Opname

            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#transfer-history"
                    type="button">

                Transfer

            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#maintenance-history"
                    type="button">

                Maintenance

            </button>
        </li>

    </ul>

    <div class="tab-content">

        {{-- STOCK MOVEMENT --}}
        <div class="tab-pane fade show active"
             id="movement-history">

            <div class="table-responsive">

                <table class="table history-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Movement No.</th>
                            <th>Date</th>
                            <th>Transfer Number</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Stock Before</th>
                            <th>Stock After</th>
                            <th>Reference</th>
                            <th>Created By</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(
                            $asset->stockMovements->sortByDesc('created_at')
                            as $movement
                        )

                            @php
                                $movementClass = match ($movement->movement_type) {
                                    'stock_in', 'return', 'transfer_in'
                                        => 'bg-success-subtle text-success',

                                    'stock_out', 'transfer_out'
                                        => 'bg-danger-subtle text-danger',

                                    'adjustment'
                                        => 'bg-warning-subtle text-warning',

                                    default
                                        => 'bg-secondary-subtle text-secondary',
                                };
                            @endphp

                            <tr>

                                <td class="fw-semibold">
                                    {{ $movement->movement_number ?? '-' }}
                                </td>

                                <td>
                                    {{ optional($movement->movement_date)
                                        ->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge {{ $movementClass }}">
                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $movement->movement_type ?? '-'
                                            )
                                        ) }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format($movement->quantity ?? 0) }}
                                    {{ $unitLabel }}
                                </td>

                                <td>
                                    {{ number_format($movement->stock_before ?? 0) }}
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($movement->stock_after ?? 0) }}
                                </td>

                                <td>
                                    {{ $movement->reference_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $movement->creator->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $movement->notes ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-arrow-left-right history-empty-icon"></i>

                                    <div class="fw-semibold mt-3">
                                        No stock movement history found.
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- BORROWING --}}
        <div class="tab-pane fade"
             id="borrowing-history">

            <div class="table-responsive">

                <table class="table history-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Borrowing Code</th>
                            <th>User</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Purpose</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(
                            $asset->borrowings->sortByDesc('created_at')
                            as $borrowing
                        )

                            <tr>

                                <td class="fw-semibold">
                                    {{ $borrowing->borrowing_code ?? '-' }}
                                </td>

                                <td>
                                    {{ $borrowing->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ optional($borrowing->borrow_date)
                                        ->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ optional($borrowing->return_date)
                                        ->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $borrowing->status ?? '-'
                                            )
                                        ) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $borrowing->purpose ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="text-center py-5 text-muted">

                                    No borrowing history found.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- STOCK OPNAME --}}
        <div class="tab-pane fade"
             id="opname-history">

            <div class="table-responsive">

                <table class="table history-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Checked By</th>
                            <th>Physical Status</th>
                            <th>Condition Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(
                            $asset->stockOpnames->sortByDesc('opname_date')
                            as $opname
                        )

                            <tr>

                                <td>
                                    {{ optional($opname->opname_date)
                                        ->format('d M Y')
                                        ?? optional($opname->created_at)
                                        ->format('d M Y')
                                        ?? '-' }}
                                </td>

                                <td>
                                    {{ $opname->checker->name ?? '-' }}
                                </td>

                                <td>
                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $opname->physical_status ?? '-'
                                        )
                                    ) }}
                                </td>

                                <td>
                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $opname->condition_status ?? '-'
                                        )
                                    ) }}
                                </td>

                                <td>
                                    {{ $opname->notes ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center py-5 text-muted">

                                    No stock opname history found.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- TRANSFER --}}
        <div class="tab-pane fade"
             id="transfer-history">

            <div class="table-responsive">

                <table class="table history-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>From Location</th>
                            <th>To Location</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>From User</th>
                            <th>To User</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(
                            $asset->transfers->sortByDesc('created_at')
                            as $transfer
                        )

                            <tr>

                                <td>
                                    {{ optional($transfer->transfer_date)
                                        ->format('d M Y')
                                        ?? optional($transfer->created_at)
                                        ->format('d M Y')
                                        ?? '-' }}
                                </td>
                                <td>@if($transfer->transfer_number)<a href="{{ route('asset-transfers.show',$transfer) }}">{{ $transfer->transfer_number }}</a>@else - @endif</td>

                                <td>
                                    {{ $transfer->fromLocation->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->toLocation->name ?? '-' }}
                                </td>
                                <td>{{ $transfer->quantity ?? 1 }}</td>
                                <td>{{ ucfirst($transfer->status ?? 'completed') }}</td>

                                <td>
                                    {{ $transfer->fromUser->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->toUser->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transfer->notes ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center py-5 text-muted">

                                    No transfer history found.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- MAINTENANCE --}}
        <div class="tab-pane fade"
             id="maintenance-history">

            <div class="table-responsive">

                <table class="table history-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse(
                            $asset->maintenances->sortByDesc('created_at')
                            as $maintenance
                        )

                            <tr>

                                <td>
                                    {{ optional($maintenance->maintenance_date)
                                        ->format('d M Y')
                                        ?? optional($maintenance->created_at)
                                        ->format('d M Y')
                                        ?? '-' }}
                                </td>

                                <td>
                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $maintenance->maintenance_type ?? '-'
                                        )
                                    ) }}
                                </td>

                                <td>
                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $maintenance->status ?? '-'
                                        )
                                    ) }}
                                </td>

                                <td>
                                    Rp {{ number_format(
                                        $maintenance->cost ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td>
                                    {{ $maintenance->notes ?? '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center py-5 text-muted">

                                    No maintenance history found.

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

@push('styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e8edf4;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .summary-card {
        height: 100%;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 13px;
        font-size: 21px;
    }

    .summary-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .summary-value {
        margin-top: 6px;
        color: #0f172a;
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    .summary-value span {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .item-profile {
        text-align: center;
    }

    .item-image,
    .item-image-placeholder {
        width: 100%;
        max-width: 300px;
        height: 270px;
        margin: 0 auto 20px;
        border-radius: 16px;
    }

    .item-image {
        object-fit: contain;
        background: #f8fafc;
        border: 1px solid #e8edf4;
    }

    .item-image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e8edf4;
        color: #94a3b8;
    }

    .item-image-placeholder i {
        font-size: 72px;
    }

    .item-image-placeholder span {
        font-size: 13px;
        font-weight: 600;
    }

    .qr-wrapper {
        padding-top: 20px;
        border-top: 1px solid #e8edf4;
    }

    .qr-title {
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 800;
    }

    .qr-box {
        display: inline-flex;
        padding: 12px;
        background: #ffffff;
        border: 1px solid #dbe3ee;
        border-radius: 14px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 20px;
        padding-bottom: 11px;
        border-bottom: 1px solid #e8edf4;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .section-title i {
        color: #2563eb;
        font-size: 17px;
    }

    .info-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .info-value {
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
    }

    .storage-path {
        display: grid;
        grid-template-columns: 1fr auto 1fr auto 1fr auto 1fr;
        align-items: center;
        gap: 10px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .storage-step {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .storage-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 11px;
    }

    .storage-content {
        min-width: 0;
    }

    .storage-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .storage-value {
        overflow: hidden;
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .storage-code {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
    }

    .storage-arrow {
        color: #94a3b8;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .detail-box {
        min-height: 84px;
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 12px;
    }

    .detail-label {
        margin-bottom: 7px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .detail-value {
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .description-box {
        min-height: 90px;
        padding: 17px;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 12px;
        color: #334155;
        line-height: 1.7;
        white-space: pre-line;
    }

    .item-tabs {
        gap: 5px;
        border-bottom: 1px solid #e5e7eb;
    }

    .item-tabs .nav-link {
        padding: 10px 14px;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        border: none;
        border-bottom: 2px solid transparent;
    }

    .item-tabs .nav-link.active {
        color: #2563eb;
        background: transparent;
        border-bottom-color: #2563eb;
    }

    .history-table thead th {
        padding: 13px 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .history-empty-icon {
        color: #94a3b8;
        font-size: 42px;
    }

    .btn {
        border-radius: 10px;
    }

    @media (max-width: 1199.98px) {
        .storage-path {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .storage-arrow {
            display: none;
        }
    }

    @media (max-width: 767.98px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .storage-path {
            grid-template-columns: 1fr;
        }

        .dashboard-card {
            padding: 18px;
        }
    }
</style>
@endpush
