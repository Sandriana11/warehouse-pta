<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\Maintenance;
use App\Models\StockOpname;
use App\Models\StockTransfer;

class ReportController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $assetQuery = fn () => Asset::query()->accessibleBy($user);
        $opnameQuery = fn () => StockOpname::query()->accessibleBy($user);
        $totalAssets = $assetQuery()->count();
        $activeAssets = $assetQuery()->where('status', 'active')->count();
        $damagedAssets = $assetQuery()->where('status', 'damaged')->count();

        $openTickets = Ticket::where('status', 'open')->count();
        $criticalTickets = Ticket::where('priority', 'critical')->count();

        $maintenanceTotal = Maintenance::count();
        $maintenanceInProgress = Maintenance::where('status', 'in_progress')->count();

        $stockOpnameTotal = $opnameQuery()->count();
        $missingAssets = $opnameQuery()->where('physical_status', 'missing')->count();

        $assetsByStatus = $assetQuery()->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        $ticketsByStatus = Ticket::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();
        $stockTransferTotal = StockTransfer::count();
        $stockTransfersThisMonth = StockTransfer::whereBetween(
            'transfer_date', [now()->startOfMonth(), now()->endOfMonth()]
        )->count();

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
            'ticketsByStatus',
            'stockTransferTotal',
            'stockTransfersThisMonth'
        ));
    }
}
