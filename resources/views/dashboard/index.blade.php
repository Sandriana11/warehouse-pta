@extends('layouts.app')

@section('title', 'Operations Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h2 class="fw-bold mb-1">Operations Dashboard</h2>
        <p class="text-muted mb-0">
            Real-time view of assets, tickets, and SLA performance across all sites.
        </p>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-light shadow-sm">
            <i class="bi bi-calendar3"></i> Last 7 days
        </button>

        <button class="btn btn-light shadow-sm">
            <i class="bi bi-funnel"></i> Filters
        </button>

        <button class="btn btn-primary shadow-sm">
            <i class="bi bi-download"></i> Export
        </button>
    </div>
</div>

<div class="row g-4 mb-4">

   @php
    $cards = [
        [
            'title' => 'Total Assets',
            'value' => number_format($totalAssets),
            'change' => 'Realtime',
            'icon' => 'bi-arrow-up-right',
            'color' => 'info'
        ],

        [
            'title' => 'Active Assets',
            'value' => number_format($activeAssets),
            'change' => 'Active',
            'icon' => 'bi-arrow-up-right',
            'color' => 'success'
        ],

        [
            'title' => 'Damaged Assets',
            'value' => number_format($damagedAssets),
            'change' => 'Need Review',
            'icon' => 'bi-arrow-down-right',
            'color' => 'warning'
        ],

        [
            'title' => 'Open Tickets',
            'value' => number_format($openTickets),
            'change' => 'Open Issue',
            'icon' => 'bi-arrow-up-right',
            'color' => 'info'
        ],

        [
            'title' => 'Critical Tickets',
            'value' => number_format($criticalTickets),
            'change' => 'Urgent',
            'icon' => 'bi-arrow-up-right',
            'color' => 'danger'
        ],

        [
            'title' => 'Maintenance Due',
            'value' => number_format($maintenanceDue),
            'change' => 'This Week',
            'icon' => 'bi-arrow-up-right',
            'color' => 'warning'
        ],

        [
            'title' => 'Warranty Expiring',
            'value' => number_format($warrantyExpiring),
            'change' => '30 Days',
            'icon' => 'bi-arrow-up-right',
            'color' => 'warning'
        ],

        [
            'title' => 'SLA Achievement',
            'value' => $slaAchievement . '%',
            'change' => 'Service Performance',
            'icon' => 'bi-arrow-up-right',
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
                <small class="text-muted">Opened vs resolved this week</small>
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

                <a href="#" class="btn btn-sm btn-light">View All</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle enterprise-table">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Asset</th>
                            <th>Requester</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>SLA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#TCK-0001</td>
                            <td>Dell Latitude 3450</td>
                            <td>Rian Sandriana</td>
                            <td><span class="badge bg-danger-subtle text-danger">Critical</span></td>
                            <td><span class="badge bg-warning-subtle text-warning">In Progress</span></td>
                            <td>2h 15m</td>
                        </tr>
                        <tr>
                            <td>#TCK-0002</td>
                            <td>Epson L15150</td>
                            <td>Finance Dept</td>
                            <td><span class="badge bg-warning-subtle text-warning">High</span></td>
                            <td><span class="badge bg-info-subtle text-info">Assigned</span></td>
                            <td>5h 30m</td>
                        </tr>
                        <tr>
                            <td>#TCK-0003</td>
                            <td>Access Point 2F</td>
                            <td>HRGA</td>
                            <td><span class="badge bg-primary-subtle text-primary">Medium</span></td>
                            <td><span class="badge bg-success-subtle text-success">Resolved</span></td>
                            <td>Done</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="dashboard-card">
            <h5 class="fw-bold mb-3">Recent Activities</h5>

            <div class="activity-item">
                <div class="activity-dot bg-primary"></div>
                <div>
                    <div class="fw-semibold">Ticket #TCK-0001 assigned</div>
                    <small class="text-muted">Assigned to technician • 10 min ago</small>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot bg-success"></div>
                <div>
                    <div class="fw-semibold">Asset registered</div>
                    <small class="text-muted">Dell Latitude 3450 • 1 hour ago</small>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-dot bg-warning"></div>
                <div>
                    <div class="fw-semibold">Warranty expiring</div>
                    <small class="text-muted">21 assets need review • Today</small>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .kpi-icon {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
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
    }

    .enterprise-table tbody td {
        font-size: 14px;
        border-bottom: 1px solid #F1F5F9;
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
                data: [24, 31, 22, 38, 29, 12, 8]
            },
            {
                name: 'Resolved',
                data: [18, 27, 25, 30, 33, 15, 10]
            }
        ],
        xaxis: {
            categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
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
        series: [42, 25, 8, 15, 4, 6],
        labels: ['Laptops', 'Desktops', 'Servers', 'Network', 'Printers', 'Mobile'],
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
            data: [620, 884, 230, 390, 300, 520, 140]
        }],
        xaxis: {
            categories: ['Drilling', 'Refinery', 'HSE', 'Logistics', 'Finance', 'IT', 'Exec']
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
            data: [64, 142, 58, 9]
        }],
        xaxis: {
            categories: ['Low', 'Medium', 'High', 'Critical']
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