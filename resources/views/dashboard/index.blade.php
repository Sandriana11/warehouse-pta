@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Warehouse Dashboard</h2>
        <p class="text-muted mb-0">
            Overview stok barang, peminjaman, dan aktivitas warehouse.
        </p>
    </div>

    @if(auth()->user()->role !== 'user')
        <a href="{{ route('dashboard.export-pdf') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    @endif
</div>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Items</div>
                        <h3 class="fw-bold mb-0">{{ $totalAssets ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary p-3">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Available Items</div>
                        <h3 class="fw-bold mb-0">{{ $activeAssets ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success p-3">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Pending Borrowings</div>
                        <h3 class="fw-bold mb-0">{{ $pendingBorrowings ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle bg-warning-subtle text-warning p-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Borrowed Items</div>
                        <h3 class="fw-bold mb-0">{{ $activeBorrowings ?? $borrowedAssets ?? 0 }}</h3>
                    </div>
                    <div class="rounded-circle bg-info-subtle text-info p-3">
                        <i class="bi bi-arrow-left-right fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Items by Category</h5>
                <small class="text-muted">Distribusi barang berdasarkan kategori.</small>
            </div>
            <div class="card-body">
                <canvas id="assetCategoryChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0">Borrowing Status</h5>
                <small class="text-muted">Status pengajuan peminjaman barang.</small>
            </div>
            <div class="card-body">
                <canvas id="borrowingStatusChart"></canvas>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0">Latest Items</h5>
                    <small class="text-muted">Barang terbaru yang masuk ke sistem.</small>
                </div>

                @if(auth()->user()->role !== 'user')
                    <a href="{{ route('assets.index') }}" class="btn btn-sm btn-light">
                        View All
                    </a>
                @endif
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentAssets as $asset)
                                @php
                                    $status = strtolower($asset->status ?? 'active');

                                    $statusClass = match($status) {
                                        'active', 'available', 'idle', 'baik', 'aktif' => 'bg-success-subtle text-success',
                                        'borrowed' => 'bg-info-subtle text-info',
                                        'damaged', 'rusak', 'broken' => 'bg-danger-subtle text-danger',
                                        'lost' => 'bg-dark text-white',
                                        'disposal' => 'bg-secondary-subtle text-secondary',
                                        default => 'bg-light text-dark',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if(!empty($asset->photo))
                                                <img src="{{ asset('storage/' . $asset->photo) }}"
                                                     alt="Item Photo"
                                                     width="42"
                                                     height="42"
                                                     class="rounded object-fit-cover">
                                            @else
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                                     style="width:42px; height:42px;">
                                                    <i class="bi bi-box text-muted"></i>
                                                </div>
                                            @endif

                                            <div>
                                                <div class="fw-semibold">
                                                    {{ $asset->asset_name ?? $asset->name ?? '-' }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $asset->asset_code ?? '-' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $asset->category->name ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ ucwords(str_replace('_', ' ', $asset->status ?? 'active')) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ optional($asset->created_at)->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No item data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0">Latest Borrowing Requests</h5>
                    <small class="text-muted">Pengajuan peminjaman terbaru.</small>
                </div>

                <a href="{{ route('borrowings.index') }}" class="btn btn-sm btn-light">
                    View All
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Borrowing Code</th>
                                <th>Purpose</th>
                                <th>Item</th>
                                <th>Requester</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentBorrowings as $borrowing)
                                @php
                                    $status = strtolower($borrowing->status ?? 'pending');

                                    $statusClass = match($status) {
                                        'pending' => 'bg-warning-subtle text-warning',
                                        'approved' => 'bg-primary-subtle text-primary',
                                        'rejected' => 'bg-danger-subtle text-danger',
                                        'borrowed' => 'bg-info-subtle text-info',
                                        'returned' => 'bg-success-subtle text-success',
                                        default => 'bg-secondary-subtle text-secondary',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <a href="{{ route('borrowings.show', $borrowing->id) }}"
                                           class="fw-bold text-decoration-none">
                                            {{ $borrowing->borrowing_code ?? 'BRW-' . str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}
                                        </a>
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $borrowing->purpose ?? '-' }}
                                        </div>
                                        <small class="text-muted">
                                            Planned return:
                                            {{ optional($borrowing->planned_return_date)->format('d M Y') ?? '-' }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $borrowing->asset->asset_name ?? $borrowing->asset->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $borrowing->user->name ?? '-' }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ ucwords(str_replace('_', ' ', $borrowing->status ?? 'pending')) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ optional($borrowing->created_at)->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No borrowing data found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoryLabels = @json($assetCategoryChart['labels'] ?? []);
    const categoryData = @json($assetCategoryChart['data'] ?? []);

    const borrowingLabels = @json($borrowingStatusChart['labels'] ?? []);
    const borrowingData = @json($borrowingStatusChart['data'] ?? []);

    const categoryCanvas = document.getElementById('assetCategoryChart');
    if (categoryCanvas) {
        new Chart(categoryCanvas, {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Items',
                    data: categoryData,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    const borrowingCanvas = document.getElementById('borrowingStatusChart');
    if (borrowingCanvas) {
        new Chart(borrowingCanvas, {
            type: 'doughnut',
            data: {
                labels: borrowingLabels,
                datasets: [{
                    label: 'Borrowings',
                    data: borrowingData,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    }
});
</script>
@endpush