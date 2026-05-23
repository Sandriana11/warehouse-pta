@extends('layouts.app')

@section('title', 'Operations Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Operations Dashboard</h2>
        <p class="text-muted mb-0">
            Real-time view of assets, tickets, and SLA performance across all sites.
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

        <a href="{{ route('dashboard.export-pdf', request()->query()) }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-download"></i> Export
        </a>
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

<div class="row g-4 mb-4">

@php
    $cards = [
        [
            'title' => 'Total Assets',
            'value' => number_format($totalAssets),
            'change' => 'Realtime',
            'icon' => 'bi-box-seam',
            'color' => 'info'
        ],
        [
            'title' => 'Active Assets',
            'value' => number_format($activeAssets),
            'change' => 'Active',
            'icon' => 'bi-check-circle',
            'color' => 'success'
        ],
        [
            'title' => 'Damaged Assets',
            'value' => number_format($damagedAssets),
            'change' => 'Need Review',
            'icon' => 'bi-exclamation-triangle',
            'color' => 'warning'
        ],
        [
            'title' => 'Open Tickets',
            'value' => number_format($openTickets),
            'change' => 'Open Issue',
            'icon' => 'bi-ticket-detailed',
            'color' => 'info'
        ],
        [
            'title' => 'Critical Tickets',
            'value' => number_format($criticalTickets),
            'change' => 'Urgent',
            'icon' => 'bi-fire',
            'color' => 'danger'
        ],
        [
            'title' => 'Maintenance Due',
            'value' => number_format($maintenanceDue),
            'change' => 'This Week',
            'icon' => 'bi-tools',
            'color' => 'warning'
        ],
        [
            'title' => 'Warranty Expiring',
            'value' => number_format($warrantyExpiring),
            'change' => '30 Days',
            'icon' => 'bi-shield-exclamation',
            'color' => 'warning'
        ],
        [
            'title' => 'SLA Achievement',
            'value' => $slaAchievement . '%',
            'change' => 'Service Performance',
            'icon' => 'bi-speedometer2',
            'color' => 'success'
        ],
    ];
@endphp

    @foreach ($cards as $card)
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted text-uppercase fw-semibold small mb-3">
                            {{ $card['title'] }}
                        </div>

                        <h2 class="fw-bold mb-1">
                            {{ $card['value'] }}
                        </h2>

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
                <h5 class="fw-bold mb-0">Assets by Category</h5>
                <small class="text-muted">Asset distribution</small>
            </div>

            <div id="assetCategoryChart"></div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Assets by Department</h5>
                <small class="text-muted">Total asset ownership per department</small>
            </div>

            <div id="assetDepartmentChart"></div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="dashboard-card">
            <div class="mb-3">
                <h5 class="fw-bold mb-0">Tickets by Priority</h5>
                <small class="text-muted">Current ticket priority breakdown</small>
            </div>

            <div id="ticketPriorityChart"></div>
        </div>
    </div>

</div>

<div class="row g-4">

    <div class="col-xl-8">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Recent Tickets</h5>
                    <small class="text-muted">Latest user reported issues</small>
                </div>

                <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-light">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle enterprise-table">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTickets as $ticket)
                            <tr>
                                <td>
                                    #{{ $ticket->ticket_number ?? $ticket->code ?? $ticket->id }}
                                </td>
                                <td>
                                    {{ $ticket->title ?? $ticket->subject ?? $ticket->description ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger">
                                        {{ ucfirst($ticket->priority ?? 'Normal') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status ?? 'Open')) }}
                                    </span>
                                </td>
                                <td>
                                    {{ optional($ticket->created_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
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
        <div class="dashboard-card">
            <h5 class="fw-bold mb-3">Recent Assets</h5>

            @forelse ($recentAssets as $asset)
                <div class="activity-item">
                    <div class="activity-dot bg-primary"></div>
                    <div>
                        <div class="fw-semibold">
                            {{ $asset->name ?? $asset->asset_name ?? $asset->asset_code ?? 'Asset' }}
                        </div>
                        <small class="text-muted">
                            {{ $asset->status ?? 'Registered' }} • {{ optional($asset->created_at)->diffForHumans() }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="text-muted small">No recent asset found.</div>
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
                    <option value="damaged" {{ request('asset_status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="maintenance" {{ request('asset_status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="rusak" {{ request('asset_status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Ticket Status</label>
                <select name="ticket_status" class="form-select">
                    <option value="">All Ticket Status</option>
                    <option value="open" {{ request('ticket_status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="pending" {{ request('ticket_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('ticket_status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('ticket_status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('ticket_status') == 'closed' ? 'selected' : '' }}>Closed</option>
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

    .bg-info-soft {
        background-color: #DBEAFE;
    }

    .bg-success-soft {
        background-color: #DCFCE7;
    }

    .bg-warning-soft {
        background-color: #FEF3C7;
    }

    .bg-danger-soft {
        background-color: #FEE2E2;
    }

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
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    const ticketTrendOptions = {
        chart: {
            type: 'area',
            height: 320,
            toolbar: { show: false }
        },
        series: [
            {
                name: 'Opened',
                data: @json($ticketTrend['opened'])
            },
            {
                name: 'Resolved',
                data: @json($ticketTrend['resolved'])
            }
        ],
        xaxis: {
            categories: @json($ticketTrend['labels'])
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

    const assetCategoryOptions = {
        chart: {
            type: 'donut',
            height: 320
        },
        series: @json($assetCategoryChart['series']),
        labels: @json($assetCategoryChart['labels']),
        colors: ['#6366F1', '#22C55E', '#F59E0B', '#0EA5E9', '#8B5CF6', '#EF4444'],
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
            data: @json($assetDepartmentChart['series'])
        }],
        xaxis: {
            categories: @json($assetDepartmentChart['labels'])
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

    const ticketPriorityOptions = {
        chart: {
            type: 'bar',
            height: 320,
            toolbar: { show: false }
        },
        series: [{
            name: 'Tickets',
            data: @json($ticketPriorityChart['series'])
        }],
        xaxis: {
            categories: @json($ticketPriorityChart['labels'])
        },
        colors: ['#6366F1'],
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

    new ApexCharts(document.querySelector("#ticketPriorityChart"), ticketPriorityOptions).render();
</script>
@endpush