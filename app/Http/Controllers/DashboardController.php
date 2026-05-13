<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\Maintenance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalAssets' => Asset::count(),
            'activeAssets' => Asset::where('status', 'active')->count(),
            'damagedAssets' => Asset::where('status', 'damaged')->count(),

            'openTickets' => Ticket::where('status', 'open')->count(),
            'criticalTickets' => Ticket::where('priority', 'critical')->count(),

            'maintenanceDue' => Maintenance::whereBetween('maintenance_date', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count(),

            'warrantyExpiring' => Asset::whereNotNull('warranty_expiry')
                ->whereBetween('warranty_expiry', [
                    now(),
                    now()->addDays(30),
                ])
                ->count(),

            'slaAchievement' => 97.4,
        ]);
    }
}