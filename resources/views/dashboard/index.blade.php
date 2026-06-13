@extends('layouts.app')

@section('title', 'Operations Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Operations Dashboard</h2>
        <p class="text-muted mb-0">
            Real-time view of assets, borrowings, tickets, and operational performance.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('dashboard', array_merge(request()->query(), ['period' => '7days'])) }}"
           class="btn btn-light shadow-sm {{ request('period') === '7days' ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i> Last 7 days
        </a>

        <button class="btn btn-light shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterCanvas">
            <i class="bi bi-funnel"></i> Filters
        </button>

      @if(auth()->user()->role !== 'user')
    <a href="{{ route('dashboard.export-pdf', request()->query()) }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-download"></i> Export
    </a>
@endif
    </div>
</div>

<div class="dashboard-card mb-4">
    <form action="{{ route('dashboard') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-10">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search asset, ticket, serial number, status..."
                       value="{{ request('search') }}">
            </div>
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-dark">
                Search
            </button>
        </div>
    </form>
</div>

@php
    $cards = [
        [
            'title' => 'Total Assets',
            'value' => number_format($totalAssets ?? 0),
            'change' => 'Registered Assets',
            'icon' => 'bi-box-seam',
            'color' => 'primary',
        ],
        [
            'title' => 'Active Assets',
            'value' => number_format($activeAssets ?? 0),
            'change' => 'Available / In Use',
            'icon' => 'bi-check-circle',
            'color' => 'success',
        ],
        [
            'title' => 'Borrowed Assets',
            'value' => number_format($borrowedAssets ?? 0),
            'change' => 'Currently Borrowed',
            'icon' => 'bi-arrow-left-right',
            'color' => 'info',
        ],
        [
            'title' => 'Damaged Assets',
            'value' => number_format($damagedAssets ?? 0),
            'change' => 'Need Attention',
            'icon' => 'bi-exclamation-triangle',
            'color' => 'danger',
        ],
        [
            'title' => 'Open Tickets',
            'value' => number_format($openTickets ?? 0),
            'change' => 'Need Action',
            'icon' => 'bi-ticket-detailed',
            'color' => 'info',
        ],
        [
            'title' => 'In Progress',
            'value' => number_format($inProgressTickets ?? 0),
            'change' => 'Being Worked',
            'icon' => 'bi-arrow-repeat',
            'color' => 'warning',
        ],
        [
            'title' => 'Closed This Month',
            'value' => number_format($closedThisMonth ?? 0),
            'change' => 'Completed',
            'icon' => 'bi-check2-circle',
            'color' => 'success',
        ],
        [
            'title' => 'Critical Tickets',
            'value' => number_format($criticalTickets ?? 0),
            'change' => 'High Priority',
            'icon' => 'bi-exclamation-octagon',
            'color' => 'danger',
        ],
    ];
@endphp

<div class="row g-4 mb-4">
    @foreach ($cards as $card)
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted text-uppercase fw-semibold small mb-3">
                            {{ $card['title'] }}
                        </div>

                        <h2 class="fw-bold mb-1">{{ $card['value'] }}</h2>

                        <div class="text-muted small">
                            {{ $card['change'] }}
                        </div>
                    </div>

                    <div class="kpi-icon bg-{{ $card['color'] }}-soft text-{{ $card['color'] }}">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Ticket Trend</h5>
                <small class="text-muted">Opened vs resolved based on selected period</small>
            </div>

            <div id="ticketTrendChart"></div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Tickets by Category</h5>
                <small class="text-muted">Helpdesk issue distribution</small>
            </div>

            <div id="ticketCategoryChart"></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Tickets by Status</h5>
                <small class="text-muted">Current ticket workflow status</small>
            </div>

            <div id="ticketStatusChart"></div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Tickets by Department</h5>
                <small class="text-muted">Requester department breakdown</small>
            </div>

            <div id="ticketDepartmentChart"></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Assets by Category</h5>
                <small class="text-muted">Asset distribution</small>
            </div>

            <div id="assetCategoryChart"></div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Assets by Department</h5>
                <small class="text-muted">Total asset ownership per department</small>
            </div>

            <div id="assetDepartmentChart"></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Recent Tickets</h5>
                    <small class="text-muted">Latest user reported issues</small>
                </div>

                <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-light">
                    View All
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle enterprise-table">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Subject</th>
                            <th>Category</th>
                            <th>Requester</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentTickets as $ticket)
                            @php
                                $priority = strtolower($ticket->priority ?? 'low');
                                $priorityClass = match($priority) {
                                    'critical' => 'bg-dark text-white',
                                    'high' => 'bg-danger-subtle text-danger',
                                    'medium' => 'bg-warning-subtle text-warning',
                                    'low' => 'bg-success-subtle text-success',
                                    default => 'bg-secondary-subtle text-secondary',
                                };

                                $status = strtolower($ticket->status ?? 'open');
                                $statusClass = match($status) {
                                    'open' => 'bg-primary-subtle text-primary',
                                    'in_progress' => 'bg-info-subtle text-info',
                                    'pending' => 'bg-warning-subtle text-warning',
                                    'escalated' => 'bg-danger-subtle text-danger',
                                    'resolved' => 'bg-success-subtle text-success',
                                    'closed' => 'bg-secondary-subtle text-secondary',
                                    'cancelled' => 'bg-dark text-white',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <a href="{{ route('tickets.show', $ticket->id) }}" class="fw-bold text-decoration-none">
                                        {{ $ticket->ticket_number ?? '-' }}
                                    </a>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $ticket->title ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($ticket->description ?? '', 45) }}
                                    </small>
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $ticket->category ?? '-')) }}
                                </td>

                                <td>
                                    {{ $ticket->user->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge {{ $priorityClass }}">
                                        {{ ucfirst($ticket->priority ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ ucwords(str_replace('_', ' ', $ticket->status ?? '-')) }}
                                    </span>
                                </td>

                                <td>
                                    {{ optional($ticket->created_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No ticket data found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="dashboard-card h-100">
            <h5 class="fw-bold mb-3">Operational Summary</h5>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Active Tickets</div>
                    <small class="text-muted">Open, progress, pending, escalated</small>
                </div>
                <span class="badge bg-info">{{ $activeTickets ?? 0 }}</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Critical Tickets</div>
                    <small class="text-muted">Need urgent action</small>
                </div>
                <span class="badge bg-danger">{{ $criticalTickets ?? 0 }}</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Escalated Tickets</div>
                    <small class="text-muted">Need vendor / internal escalation</small>
                </div>
                <span class="badge bg-danger">{{ $escalatedTickets ?? 0 }}</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Maintenance Due</div>
                    <small class="text-muted">Scheduled this week</small>
                </div>
                <span class="badge bg-warning">{{ $maintenanceDue ?? 0 }}</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Warranty Expiring</div>
                    <small class="text-muted">Within 30 days</small>
                </div>
                <span class="badge bg-warning">{{ $warrantyExpiring ?? 0 }}</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">SLA Achievement</div>
                    <small class="text-muted">Service performance</small>
                </div>
                <span class="badge bg-success">{{ $slaAchievement ?? 0 }}%</span>
            </div>

            <div class="summary-item">
                <div>
                    <div class="fw-semibold">Active Borrowing</div>
                    <small class="text-muted">Assets currently borrowed</small>
                </div>
                <span class="badge bg-primary">{{ $activeBorrowings ?? 0 }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Filtered Assets</h5>
                    <small class="text-muted">Assets matching current dashboard filters</small>
                </div>

                <a href="{{ route('assets.index') }}" class="btn btn-sm btn-light">
                    View All
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle enterprise-table">
                    <thead>
                        <tr>
                            <th>Asset Code</th>
                            <th>Asset Name</th>
                            <th>Category</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($filteredAssets ?? [] as $asset)
                            @php
                                $status = strtolower($asset->status ?? '-');
                                $assetStatusClass = match($status) {
                                    'active', 'available', 'idle' => 'bg-success-subtle text-success',
                                    'borrowed' => 'bg-primary-subtle text-primary',
                                    'damaged', 'lost', 'disposal' => 'bg-danger-subtle text-danger',
                                    'maintenance', 'under_maintenance' => 'bg-warning-subtle text-warning',
                                    default => 'bg-secondary-subtle text-secondary',
                                };
                            @endphp

                            <tr>
                                <td>{{ $asset->asset_code ?? '-' }}</td>
                                <td>{{ $asset->asset_name ?? '-' }}</td>
                                <td>{{ $asset->category->name ?? '-' }}</td>
                                <td>{{ $asset->department->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $assetStatusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $asset->status ?? '-')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No asset data found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-3">Recent Assets</h5>

            @forelse ($recentAssets as $asset)
                <div class="activity-item">
                    <div class="activity-dot bg-primary"></div>

                    <div>
                        <div class="fw-semibold">
                            {{ $asset->asset_name ?? $asset->asset_code ?? 'Asset' }}
                        </div>

                        <small class="text-muted">
                            {{ ucfirst(str_replace('_', ' ', $asset->status ?? 'Registered')) }}
                            •
                            {{ optional($asset->created_at)->diffForHumans() }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="text-muted small">
                    No recent asset found.
                </div>
            @endforelse
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="filterCanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title fw-bold">Dashboard Filters</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="mb-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">All Department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Asset Status</label>
                <select name="asset_status" class="form-select">
                    <option value="">All Asset Status</option>
                    <option value="active" {{ request('asset_status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="idle" {{ request('asset_status') == 'idle' ? 'selected' : '' }}>Idle</option>
                    <option value="borrowed" {{ request('asset_status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="damaged" {{ request('asset_status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="under_maintenance" {{ request('asset_status') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    <option value="lost" {{ request('asset_status') == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Ticket Status</label>
                <select name="ticket_status" class="form-select">
                    <option value="">All Ticket Status</option>
                    <option value="open" {{ request('ticket_status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('ticket_status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="pending" {{ request('ticket_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="escalated" {{ request('ticket_status') == 'escalated' ? 'selected' : '' }}>Escalated</option>
                    <option value="resolved" {{ request('ticket_status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('ticket_status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    <option value="cancelled" {{ request('ticket_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    Apply Filter
                </button>

                <a href="{{ route('dashboard') }}" class="btn btn-light">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #EEF2F7;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .bg-primary-soft { background-color: #E0E7FF; }
    .bg-info-soft { background-color: #DBEAFE; }
    .bg-success-soft { background-color: #DCFCE7; }
    .bg-warning-soft { background-color: #FEF3C7; }
    .bg-danger-soft { background-color: #FEE2E2; }

    .enterprise-table thead th {
        background-color: #F9FAFB;
        color: #6B7280;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 1px solid #E5E7EB;
        white-space: nowrap;
    }

    .enterprise-table tbody td {
        font-size: 14px;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-top: 7px;
        flex: 0 0 auto;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .summary-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    const chartColors = ['#6366F1', '#22C55E', '#F59E0B', '#0EA5E9', '#8B5CF6', '#EF4444', '#14B8A6'];

    const ticketTrendOptions = {
        chart: {
            type: 'area',
            height: 320,
            toolbar: { show: false }
        },
        series: [
            {
                name: 'Opened',
                data: @json($ticketTrend['opened'] ?? [])
            },
            {
                name: 'Resolved',
                data: @json($ticketTrend['resolved'] ?? [])
            }
        ],
        xaxis: {
            categories: @json($ticketTrend['labels'] ?? [])
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        dataLabels: {
            enabled: false
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4
        },
        colors: ['#6366F1', '#22C55E'],
        fill: {
            type: 'gradient',
            gradient: {
                opacityFrom: 0.25,
                opacityTo: 0.05
            }
        }
    };

    new ApexCharts(document.querySelector("#ticketTrendChart"), ticketTrendOptions).render();

    const ticketCategoryOptions = {
        chart: {
            type: 'donut',
            height: 320
        },
        series: @json($ticketCategoryChart['series'] ?? []),
        labels: @json($ticketCategoryChart['labels'] ?? []),
        colors: chartColors,
        legend: {
            position: 'bottom'
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%'
                }
            }
        }
    };

    new ApexCharts(document.querySelector("#ticketCategoryChart"), ticketCategoryOptions).render();

    const ticketStatusOptions = {
        chart: {
            type: 'bar',
            height: 320,
            toolbar: { show: false }
        },
        series: [{
            name: 'Tickets',
            data: @json($ticketStatusChart['series'] ?? [])
        }],
        xaxis: {
            categories: @json($ticketStatusChart['labels'] ?? [])
        },
        colors: ['#0EA5E9'],
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '48%'
            }
        },
        dataLabels: {
            enabled: false
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4
        }
    };

    new ApexCharts(document.querySelector("#ticketStatusChart"), ticketStatusOptions).render();

    const ticketDepartmentOptions = {
        chart: {
            type: 'bar',
            height: 320,
            toolbar: { show: false }
        },
        series: [{
            name: 'Tickets',
            data: @json($ticketDepartmentChart['series'] ?? [])
        }],
        xaxis: {
            categories: @json($ticketDepartmentChart['labels'] ?? [])
        },
        colors: ['#8B5CF6'],
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8
            }
        },
        dataLabels: {
            enabled: false
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4
        }
    };

    new ApexCharts(document.querySelector("#ticketDepartmentChart"), ticketDepartmentOptions).render();

    const assetCategoryOptions = {
        chart: {
            type: 'donut',
            height: 320
        },
        series: @json($assetCategoryChart['series'] ?? []),
        labels: @json($assetCategoryChart['labels'] ?? []),
        colors: chartColors,
        legend: {
            position: 'bottom'
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '65%'
                }
            }
        }
    };

    new ApexCharts(document.querySelector("#assetCategoryChart"), assetCategoryOptions).render();

    const assetDepartmentOptions = {
        chart: {
            type: 'bar',
            height: 320,
            toolbar: { show: false }
        },
        series: [{
            name: 'Assets',
            data: @json($assetDepartmentChart['series'] ?? [])
        }],
        xaxis: {
            categories: @json($assetDepartmentChart['labels'] ?? [])
        },
        colors: ['#143B45'],
        plotOptions: {
            bar: {
                borderRadius: 8,
                columnWidth: '48%'
            }
        },
        dataLabels: {
            enabled: false
        },
        grid: {
            borderColor: '#E5E7EB',
            strokeDashArray: 4
        }
    };

    new ApexCharts(document.querySelector("#assetDepartmentChart"), assetDepartmentOptions).render();
</script>
@endpush