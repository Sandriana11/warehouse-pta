@extends('layouts.app')

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

@section('title', 'Asset Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">{{ $asset->asset_name }}</h2>
        <p class="text-muted mb-0">Asset detail information & history</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-warning text-white shadow-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>

        <a href="{{ route('assets.index') }}" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="dashboard-card text-center h-100">

            @if($asset->photo)
                <img src="{{ asset('storage/' . $asset->photo) }}"
                     class="img-fluid rounded shadow-sm mb-3"
                     style="max-height:300px; object-fit:cover;">
            @else
                <div class="py-5 text-muted">
                    <i class="bi bi-image" style="font-size:80px;"></i>
                    <p class="mt-3">No Image</p>
                </div>
            @endif

            <h5 class="fw-bold">{{ $asset->asset_name }}</h5>
            <p class="text-muted">{{ $asset->asset_code }}</p>

            @php
                $statusClass = match($asset->status) {
                    'active', 'available', 'idle' => 'bg-success-subtle text-success',
                    'borrowed' => 'bg-primary-subtle text-primary',
                    'damaged', 'lost', 'disposal' => 'bg-danger-subtle text-danger',
                    'under_maintenance' => 'bg-warning-subtle text-warning',
                    default => 'bg-secondary-subtle text-secondary',
                };
            @endphp

            <span class="badge {{ $statusClass }} px-3 py-2">
                {{ ucfirst(str_replace('_', ' ', $asset->status ?? '-')) }}
            </span>

            <hr>

            <h6 class="fw-bold mb-3">QR Asset</h6>

            <div class="bg-white p-2 rounded border d-inline-block">
                {!! QrCode::size(180)->generate(route('assets.show', $asset->id)) !!}
            </div>

            <div class="mt-2 small text-muted">
                Scan untuk membuka detail asset
            </div>

            <div class="mt-3">
                <a href="{{ route('assets.label', $asset->id) }}" class="btn btn-dark btn-sm">
                    <i class="bi bi-printer"></i> Print Label
                </a>
            </div>

        </div>
    </div>

    <div class="col-md-8">
        <div class="dashboard-card h-100">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Asset Code</h6>
                    <h5>{{ $asset->asset_code }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Serial Number</h6>
                    <h5>{{ $asset->serial_number ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Model</h6>
                    <h5>{{ $asset->model ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Category</h6>
                    <h5>{{ $asset->category->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Brand</h6>
                    <h5>{{ $asset->brand->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Department</h6>
                    <h5>{{ $asset->department->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Location</h6>
                    <h5>{{ $asset->location->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Assigned User</h6>
                    <h5>{{ $asset->assignedUser->name ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Purchase Date</h6>
                    <h5>{{ $asset->purchase_date ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Warranty Expiry</h6>
                    <h5>{{ $asset->warranty_expiry ?? '-' }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Purchase Price</h6>
                    <h5>Rp {{ number_format($asset->purchase_price ?? 0, 0, ',', '.') }}</h5>
                </div>

                <div class="col-md-6 mb-4">
                    <h6 class="text-muted">Condition</h6>
                    <h5>{{ ucfirst(str_replace('_', ' ', $asset->condition ?? '-')) }}</h5>
                </div>

                <div class="col-md-12">
                    <h6 class="text-muted">Description</h6>
                    <p>{{ $asset->description ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-card">
    <ul class="nav nav-tabs mb-4" id="assetHistoryTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#borrowing" type="button">
                Borrowing History
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#maintenance" type="button">
                Maintenance History
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#transfer" type="button">
                Transfer History
            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#opname" type="button">
                Stock Opname History
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active" id="borrowing">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>User</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Purpose</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asset->borrowings->sortByDesc('created_at') as $borrowing)
                            <tr>
                                <td>{{ $borrowing->borrowing_code }}</td>
                                <td>{{ $borrowing->user->name ?? '-' }}</td>
                                <td>{{ optional($borrowing->borrow_date)->format('d M Y') }}</td>
                                <td>{{ optional($borrowing->return_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ ucfirst($borrowing->status) }}
                                    </span>
                                </td>
                                <td>{{ $borrowing->purpose ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No borrowing history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="maintenance">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Cost</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asset->maintenances->sortByDesc('created_at') as $maintenance)
                            <tr>
                                <td>{{ $maintenance->maintenance_date ?? optional($maintenance->created_at)->format('d M Y') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $maintenance->maintenance_type ?? '-')) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $maintenance->status ?? '-')) }}</td>
                                <td>Rp {{ number_format($maintenance->cost ?? 0, 0, ',', '.') }}</td>
                                <td>{{ $maintenance->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No maintenance history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="transfer">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>From Location</th>
                            <th>To Location</th>
                            <th>From User</th>
                            <th>To User</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asset->transfers->sortByDesc('created_at') as $transfer)
                            <tr>
                                <td>{{ $transfer->transfer_date ?? optional($transfer->created_at)->format('d M Y') }}</td>
                                <td>{{ $transfer->fromLocation->name ?? '-' }}</td>
                                <td>{{ $transfer->toLocation->name ?? '-' }}</td>
                                <td>{{ $transfer->fromUser->name ?? '-' }}</td>
                                <td>{{ $transfer->toUser->name ?? '-' }}</td>
                                <td>{{ $transfer->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No transfer history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="opname">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Checked By</th>
                            <th>Physical Status</th>
                            <th>Condition Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asset->stockOpnames->sortByDesc('opname_date') as $opname)
                            <tr>
                                <td>{{ $opname->opname_date ?? optional($opname->created_at)->format('d M Y') }}</td>
                                <td>{{ $opname->checker->name ?? '-' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $opname->physical_status ?? '-')) }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $opname->condition_status ?? '-')) }}</td>
                                <td>{{ $opname->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No stock opname history found.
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