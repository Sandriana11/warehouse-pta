<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\Maintenance;
use App\Models\StockOpname;

class ReportController extends Controller
{
    public function index()
    {
        $totalAssets = Asset::count();
        $activeAssets = Asset::where('status', 'active')->count();
        $damagedAssets = Asset::where('status', 'damaged')->count();

        $openTickets = Ticket::where('status', 'open')->count();
        $criticalTickets = Ticket::where('priority', 'critical')->count();

        $maintenanceTotal = Maintenance::count();
        $maintenanceInProgress = Maintenance::where('status', 'in_progress')->count();

        $stockOpnameTotal = StockOpname::count();
        $missingAssets = StockOpname::where('physical_status', 'missing')->count();

        $assetsByStatus = Asset::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        $ticketsByStatus = Ticket::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        return view('reports.index', compact(
            'totalAssets',
            'activeAssets',
            'damagedAssets',
            'openTickets',
            'criticalTickets',
            'maintenanceTotal',
            'maintenanceInProgress',
            'stockOpnameTotal',
            'missingAssets',
            'assetsByStatus',
            'ticketsByStatus'
        ));
    }
}