@extends('layouts.app')
@section('title','Warehouse Dashboard')

@section('content')
<div class="warehouse-dashboard">
    <div class="dashboard-heading">
        <div>
            <h2 class="fw-bold mb-1">Warehouse Overview</h2>
            <p class="text-muted mb-0">Live inventory health and movement insights.</p>
        </div>
        <div class="dashboard-actions">
            <a href="{{ route('assets.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Item</a>
            <a href="{{ route('stock-ins.create') }}" class="btn btn-success"><i class="bi bi-box-arrow-in-down"></i> Stock In</a>
            <a href="{{ route('stock-outs.create') }}" class="btn btn-danger"><i class="bi bi-box-arrow-up"></i> Stock Out</a>
        </div>
    </div>

    @php
        $cards = [
            ['Total Item Master',$summary->total_items,'bi-box-seam','primary'],
            ['Total Quantity Stock',$summary->total_stock,'bi-stack','info'],
            ['Available Items',$summary->available_items,'bi-check-circle','success'],
            ['Low Stock',$summary->low_stock,'bi-exclamation-triangle','warning'],
            ['Out of Stock',$summary->out_of_stock,'bi-x-circle','danger'],
            ['Inventory Value','Rp '.number_format($summary->inventory_value,0,',','.'),'bi-cash-stack','primary'],
            ['Stock In This Month',$monthMovements->stock_in ?? 0,'bi-box-arrow-in-down','success'],
            ['Stock Out This Month',$monthMovements->stock_out ?? 0,'bi-box-arrow-up','danger'],
            ['Pending Borrowing',$pendingBorrowings,'bi-hourglass-split','warning'],
        ];
        if(auth()->user()->hasGlobalLocationAccess()) {
            $cards[] = ['Transfers This Month',$transfersThisMonth,'bi-arrow-left-right','info'];
        }
    @endphp

    <section class="dashboard-kpi-grid" aria-label="Warehouse summary">
        @foreach($cards as [$label,$value,$icon,$color])
            <article class="dashboard-kpi-card">
                <div class="dashboard-kpi-icon bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="dashboard-kpi-content">
                    <div class="dashboard-kpi-label">{{ $label }}</div>
                    <div class="dashboard-kpi-value">{{ is_numeric($value) ? number_format($value) : $value }}</div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="dashboard-chart-grid">
        <article class="dashboard-panel dashboard-panel-wide">
            <header class="dashboard-panel-header">
                <div><h5>Stock In &amp; Out Trend</h5><p>Monthly inventory movement</p></div>
            </header>
            <div class="dashboard-panel-body"><div class="dashboard-chart-box"><canvas id="trendChart"></canvas></div></div>
        </article>
        <article class="dashboard-panel">
            <header class="dashboard-panel-header"><div><h5>By Category</h5><p>Item distribution</p></div></header>
            <div class="dashboard-panel-body"><div class="dashboard-chart-box"><canvas id="categoryChart"></canvas></div></div>
        </article>
        <article class="dashboard-panel">
            <header class="dashboard-panel-header"><div><h5>By Location</h5><p>Inventory footprint</p></div></header>
            <div class="dashboard-panel-body"><div class="dashboard-chart-box"><canvas id="locationChart"></canvas></div></div>
        </article>
    </section>

    @if(auth()->user()->hasGlobalLocationAccess())
        <section class="dashboard-panel dashboard-table-panel">
            <header class="dashboard-panel-header">
                <div><h5>Recent Transfers</h5><p>Latest permanent location transfers</p></div>
            </header>
            <div class="dashboard-table-wrap">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Number</th><th>Asset</th><th>Route</th><th class="text-end">Qty</th></tr></thead>
                    <tbody>
                    @forelse($recentTransfers as $transfer)
                        <tr>
                            <td><a href="{{ route('asset-transfers.show',$transfer) }}" class="fw-semibold">{{ $transfer->transfer_number }}</a></td>
                            <td>{{ $transfer->asset->asset_name ?? '-' }}</td>
                            <td>{{ $transfer->fromLocation->name ?? '-' }} <i class="bi bi-arrow-right mx-1 text-muted"></i> {{ $transfer->toLocation->name ?? '-' }}</td>
                            <td class="text-end fw-semibold">{{ $transfer->quantity }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="dashboard-empty-state">No recent transfers.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="dashboard-table-grid">
        <article class="dashboard-panel dashboard-table-panel">
            <header class="dashboard-panel-header"><div><h5>Recent Stock Movements</h5><p>Latest inventory activity</p></div></header>
            <div class="dashboard-table-wrap">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Movement</th><th>Item</th><th>Type</th><th>Before</th><th>Qty</th><th>After</th></tr></thead>
                    <tbody>
                    @forelse($recentMovements as $m)
                        <tr>
                            <td>{{ $m->movement_number }}<div class="small text-muted">{{ $m->movement_date?->format('d M Y') }}</div></td>
                            <td>{{ $m->asset?->asset_name }}</td>
                            <td><span class="badge bg-{{ $m->movement_type==='stock_in'?'success':($m->movement_type==='stock_out'?'danger':'secondary') }}">{{ str($m->movement_type)->replace('_',' ')->title() }}</span></td>
                            <td>{{ number_format($m->stock_before) }}</td><td>{{ number_format($m->quantity) }}</td><td class="fw-bold">{{ number_format($m->stock_after) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="dashboard-empty-state">No movement yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="dashboard-panel dashboard-table-panel">
            <header class="dashboard-panel-header"><div><h5>Items Requiring Attention</h5><p>Low or unavailable inventory</p></div></header>
            <div class="dashboard-table-wrap">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Item</th><th>Locations</th><th>Stock / Min</th><th></th></tr></thead>
                    <tbody>
                    @forelse($attentionItems as $item)
                        <tr>
                            <td>{{ $item->asset_name }}<div class="small text-muted">{{ $item->asset_code }}</div></td>
                            <td class="small">{{ $item->locations->pluck('name')->join(', ') ?: '-' }}</td>
                            <td><span class="badge bg-{{ $item->current_stock<=0?'danger':'warning text-dark' }}">{{ $item->current_stock }} / {{ $item->minimum_stock }}</span></td>
                            <td class="text-end"><a href="{{ route('assets.show',$item) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="dashboard-empty-state">Inventory is healthy.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</div>
@endsection

@push('styles')
<style>
    :root {
        --dashboard-page-bg: #f4f6f9;
        --dashboard-card-bg: #ffffff;
        --dashboard-card-border: rgba(15, 23, 42, .09);
        --dashboard-card-shadow: 0 8px 24px rgba(15, 23, 42, .07);
        --dashboard-card-hover-shadow: 0 12px 28px rgba(15, 23, 42, .11);
        --dashboard-heading: #0f172a;
        --dashboard-muted: #64748b;
        --dashboard-table-head: #f8fafc;
        --dashboard-table-hover: #f8fafc;
        --dashboard-row-border: rgba(15, 23, 42, .075);
    }
    .warehouse-theme {
        --dashboard-page-bg: transparent;
        --dashboard-card-bg: linear-gradient(180deg, rgba(18,48,65,.97), rgba(11,29,43,.98));
        --dashboard-card-border: var(--warehouse-border);
        --dashboard-card-shadow: var(--warehouse-shadow);
        --dashboard-card-hover-shadow: 0 18px 38px rgba(0,0,0,.3);
        --dashboard-heading: var(--warehouse-text-primary);
        --dashboard-muted: var(--warehouse-text-muted);
        --dashboard-table-head: rgba(4,15,25,.88);
        --dashboard-table-hover: rgba(15,159,168,.065);
        --dashboard-row-border: var(--warehouse-border-light);
    }
    .warehouse-dashboard { color: var(--dashboard-heading); }
    .dashboard-heading { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:1.5rem; }
    .dashboard-actions { display:flex; align-items:center; flex-wrap:wrap; gap:.625rem; }
    .dashboard-actions .btn { min-height:42px; display:inline-flex; align-items:center; gap:.45rem; }
    .dashboard-kpi-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1rem; margin-bottom:1.5rem; }
    .dashboard-kpi-card, .dashboard-panel {
        background:var(--dashboard-card-bg);
        border:1px solid var(--dashboard-card-border);
        border-radius:16px;
        box-shadow:var(--dashboard-card-shadow);
    }
    .dashboard-kpi-card { min-height:118px; padding:1.25rem; display:flex; align-items:center; gap:1rem; transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
    .dashboard-kpi-card:hover { transform:translateY(-2px); box-shadow:var(--dashboard-card-hover-shadow); border-color:rgba(15,23,42,.14); }
    .warehouse-theme .dashboard-kpi-card:hover { border-color:rgba(67,221,208,.3); }
    .dashboard-kpi-icon { width:50px; height:50px; flex:0 0 50px; border-radius:14px; display:grid; place-items:center; font-size:1.4rem; }
    .dashboard-kpi-content { min-width:0; }
    .dashboard-kpi-label { color:var(--dashboard-muted); font-size:.78rem; font-weight:600; line-height:1.35; margin-bottom:.3rem; }
    .dashboard-kpi-value { color:var(--dashboard-heading); font-size:clamp(1.25rem,2vw,1.65rem); font-weight:750; line-height:1.2; overflow-wrap:anywhere; }
    .dashboard-chart-grid { display:grid; grid-template-columns:2fr 1fr 1fr; gap:1.25rem; margin-bottom:1.5rem; }
    .dashboard-panel { min-width:0; overflow:hidden; margin-bottom:1.5rem; }
    .dashboard-chart-grid .dashboard-panel { margin-bottom:0; }
    .dashboard-panel-header { min-height:72px; padding:1.15rem 1.25rem .9rem; border-bottom:1px solid var(--dashboard-row-border); display:flex; align-items:center; }
    .dashboard-panel-header h5 { color:var(--dashboard-heading); font-size:1rem; font-weight:700; margin:0 0 .18rem; }
    .dashboard-panel-header p { color:var(--dashboard-muted); font-size:.78rem; margin:0; }
    .dashboard-panel-body { padding:1rem 1.25rem 1.25rem; }
    .dashboard-chart-box { position:relative; width:100%; height:300px; min-height:260px; overflow:hidden; }
    .dashboard-chart-box canvas { width:100%!important; height:100%!important; max-width:100%; }
    .dashboard-table-grid { display:grid; grid-template-columns:minmax(0,7fr) minmax(0,5fr); gap:1.25rem; }
    .dashboard-table-grid .dashboard-panel { margin-bottom:0; }
    .dashboard-table-wrap { width:100%; overflow-x:auto; }
    .dashboard-table-panel .table { min-width:580px; color:var(--dashboard-heading); }
    .dashboard-table-panel .table > :not(caption) > * > * { padding:.85rem 1.15rem; border-color:var(--dashboard-row-border); background:transparent; color:inherit; }
    .dashboard-table-panel .table thead th { color:var(--dashboard-muted); background:var(--dashboard-table-head); font-size:.7rem; font-weight:700; letter-spacing:.055em; text-transform:uppercase; white-space:nowrap; }
    .dashboard-table-panel .table tbody tr:hover > * { background:var(--dashboard-table-hover); }
    .dashboard-empty-state { color:var(--dashboard-muted)!important; text-align:center; padding:2.3rem 1rem!important; }
    @media (max-width:1199.98px) {
        .dashboard-kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .dashboard-chart-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .dashboard-panel-wide { grid-column:1/-1; }
        .dashboard-table-grid { grid-template-columns:1fr; }
    }
    @media (max-width:767.98px) {
        .dashboard-heading { align-items:flex-start; flex-direction:column; }
        .dashboard-actions { width:100%; }
        .dashboard-actions .btn { flex:1 1 auto; justify-content:center; }
        .dashboard-kpi-grid, .dashboard-chart-grid { grid-template-columns:1fr; gap:.875rem; }
        .dashboard-panel-wide { grid-column:auto; }
        .dashboard-kpi-card { min-height:104px; padding:1rem; }
        .dashboard-panel-header { padding:1rem; }
        .dashboard-panel-body { padding:.85rem 1rem 1rem; }
        .dashboard-chart-box { height:270px; min-height:240px; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3"></script>
<script>
const warehouseCharts=[];
const chartTheme=()=>document.documentElement.dataset.theme==='dark-logistics'?{text:'#cbd5e1',grid:'rgba(148,163,184,.14)'}:{text:'#64748b',grid:'rgba(15,23,42,.08)'};
const applyChartTheme=()=>{const colors=chartTheme();Chart.defaults.color=colors.text;Chart.defaults.borderColor=colors.grid;warehouseCharts.forEach(chart=>{chart.options.color=colors.text;if(chart.options.scales)Object.values(chart.options.scales).forEach(scale=>{scale.ticks={...(scale.ticks||{}),color:colors.text};scale.grid={...(scale.grid||{}),color:colors.grid}});chart.update()})};
applyChartTheme();
warehouseCharts.push(new Chart(document.getElementById('trendChart'),{type:'line',data:{labels:@json($trendChart['labels']),datasets:[{label:'Stock In',data:@json($trendChart['stockIn']),borderColor:'#22c55e',backgroundColor:'#22c55e22',fill:true,tension:.35},{label:'Stock Out',data:@json($trendChart['stockOut']),borderColor:'#f97316',backgroundColor:'#f9731622',fill:true,tension:.35}]},options:{responsive:true,maintainAspectRatio:false}}));
for(const [id,data,color] of [['categoryChart',@json($categoryChart),'#0d6efd'],['locationChart',@json($locationChart),'#20c997']])warehouseCharts.push(new Chart(document.getElementById(id),{type:'doughnut',data:{labels:data.labels,datasets:[{data:data.data,backgroundColor:['#0d6efd','#20c997','#ffc107','#dc3545','#6f42c1','#0dcaf0','#fd7e14','#6c757d']}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}}}}));
window.addEventListener('warehouse:theme-changed',applyChartTheme);
</script>
@endpush
