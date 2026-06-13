<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Department;
use App\Models\Maintenance;
use App\Models\StockOpname;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = null;
        $dateTo = null;

        if ($request->period === '7days') {
            $dateFrom = now()->subDays(6)->startOfDay();
            $dateTo = now()->endOfDay();
        }

        if ($request->filled('date_from')) {
            $dateFrom = Carbon::parse($request->date_from)->startOfDay();
        }

        if ($request->filled('date_to')) {
            $dateTo = Carbon::parse($request->date_to)->endOfDay();
        }

        $assetQuery = Asset::query();
        $ticketQuery = Ticket::query();

        if ($dateFrom && $dateTo) {
            $assetQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
            $ticketQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
        }

        if ($request->filled('category_id') && Schema::hasColumn('assets', 'category_id')) {
            $assetQuery->where('category_id', $request->category_id);
        }

        if ($request->filled('department_id') && Schema::hasColumn('assets', 'department_id')) {
            $assetQuery->where('department_id', $request->department_id);
        }

        if ($request->filled('asset_status') && Schema::hasColumn('assets', 'status')) {
            $assetQuery->where('status', $request->asset_status);
        }

        if ($request->filled('ticket_status') && Schema::hasColumn('tickets', 'status')) {
            $ticketQuery->where('status', $request->ticket_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $assetQuery->where(function ($q) use ($search) {
                foreach (['asset_name', 'asset_code', 'serial_number', 'model', 'status', 'description'] as $column) {
                    if (Schema::hasColumn('assets', $column)) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });

            $ticketQuery->where(function ($q) use ($search) {
                foreach (['ticket_number', 'title', 'description', 'status', 'priority', 'category'] as $column) {
                    if (Schema::hasColumn('tickets', $column)) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }

        $filteredAssets = (clone $assetQuery)
            ->with(['category', 'department'])
            ->latest()
            ->take(10)
            ->get();

        $filteredTickets = (clone $ticketQuery)
            ->with(['asset', 'user', 'technician'])
            ->latest()
            ->take(10)
            ->get();

        $totalAssets = Asset::count();

        $activeAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['active', 'aktif', 'baik', 'available', 'digunakan', 'idle'])->count()
            : 0;

        $borrowedAssets = Schema::hasColumn('assets', 'status')
            ? Asset::where('status', 'borrowed')->count()
            : 0;

        $maintenanceAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['maintenance', 'under_maintenance', 'repair'])->count()
            : 0;

        $damagedAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['damaged', 'rusak', 'broken'])->count()
            : 0;

        $lostAssets = Schema::hasColumn('assets', 'status')
            ? Asset::where('status', 'lost')->count()
            : 0;

        $pendingBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::where('status', 'pending')->count()
            : 0;

        $activeBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::where('status', 'borrowed')->count()
            : 0;

        $totalStockOpname = Schema::hasTable('stock_opnames')
            ? StockOpname::count()
            : 0;

        $openTickets = Ticket::where('status', 'open')->count();
        $inProgressTickets = Ticket::where('status', 'in_progress')->count();
        $pendingTickets = Ticket::where('status', 'pending')->count();
        $escalatedTickets = Ticket::where('status', 'escalated')->count();
        $resolvedTickets = Ticket::where('status', 'resolved')->count();
        $closedTickets = Ticket::where('status', 'closed')->count();

        $activeTickets = Ticket::whereIn('status', [
            'open',
            'in_progress',
            'pending',
            'escalated'
        ])->count();

        $closedThisMonth = Ticket::where('status', 'closed')
            ->whereMonth('closed_at', now()->month)
            ->whereYear('closed_at', now()->year)
            ->count();

        $criticalTickets = Ticket::where('priority', 'critical')
            ->whereNotIn('status', ['closed', 'resolved', 'cancelled'])
            ->count();

        $maintenanceDue = $this->countMaintenanceDue();
        $warrantyExpiring = $this->countWarrantyExpiring();
        $slaAchievement = $this->calculateSlaAchievement();

        $categories = Schema::hasTable('categories')
            ? Category::orderBy('name')->get()
            : collect();

        $departments = Schema::hasTable('departments')
            ? Department::orderBy('name')->get()
            : collect();

        $recentTickets = (clone $ticketQuery)
            ->with(['asset', 'user', 'technician'])
            ->latest()
            ->take(8)
            ->get();

        $recentAssets = (clone $assetQuery)
            ->latest()
            ->take(8)
            ->get();

        $ticketTrend = $this->ticketTrend($dateFrom, $dateTo);
        $assetCategoryChart = $this->assetCategoryChart();
        $assetDepartmentChart = $this->assetDepartmentChart();
        $ticketPriorityChart = $this->ticketPriorityChart();
        $ticketCategoryChart = $this->ticketCategoryChart();
        $ticketStatusChart = $this->ticketStatusChart();
        $ticketDepartmentChart = $this->ticketDepartmentChart();

        return view('dashboard.index', compact(
            'totalAssets',
            'activeAssets',
            'damagedAssets',
            'borrowedAssets',
            'maintenanceAssets',
            'lostAssets',
            'pendingBorrowings',
            'activeBorrowings',
            'totalStockOpname',

            'openTickets',
            'inProgressTickets',
            'pendingTickets',
            'escalatedTickets',
            'resolvedTickets',
            'closedTickets',
            'activeTickets',
            'closedThisMonth',
            'criticalTickets',

            'maintenanceDue',
            'warrantyExpiring',
            'slaAchievement',

            'categories',
            'departments',
            'recentTickets',
            'recentAssets',
            'filteredAssets',
            'filteredTickets',

            'ticketTrend',
            'assetCategoryChart',
            'assetDepartmentChart',
            'ticketPriorityChart',
            'ticketCategoryChart',
            'ticketStatusChart',
            'ticketDepartmentChart'
        ));
    }

    public function notifications()
    {
        return response()->json([
            'total' => $this->notificationTotal(),
            'ticket_baru' => Schema::hasTable('tickets')
                ? Ticket::whereDate('created_at', today())->count()
                : 0,
            'asset_rusak' => Schema::hasColumn('assets', 'status')
                ? Asset::whereIn('status', ['damaged', 'rusak', 'broken', 'repair', 'maintenance'])->count()
                : 0,
            'maintenance_due' => $this->countMaintenanceDue(),
            'warranty_expiring' => $this->countWarrantyExpiring(),
        ]);
    }

  public function exportPdf(Request $request)
{
    if (auth()->user()->role === 'user') {
        abort(403, 'Unauthorized export access.');
    }

    $assets = Asset::latest()->get();
        $tickets = Ticket::with(['asset', 'user', 'technician'])
            ->latest()
            ->take(50)
            ->get();

        $pdf = Pdf::loadView('dashboard.export-pdf', compact('assets', 'tickets'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('dashboard-inventaris-' . now()->format('Ymd-His') . '.pdf');
    }

    private function notificationTotal()
    {
        $ticketToday = Schema::hasTable('tickets')
            ? Ticket::whereDate('created_at', today())->count()
            : 0;

        return $ticketToday + $this->countMaintenanceDue() + $this->countWarrantyExpiring();
    }

    private function countMaintenanceDue()
    {
        if (Schema::hasTable('maintenances') && Schema::hasColumn('maintenances', 'maintenance_date')) {
            return Maintenance::whereBetween('maintenance_date', [today(), today()->addDays(7)])->count();
        }

        if (Schema::hasColumn('assets', 'next_maintenance_date')) {
            return Asset::whereBetween('next_maintenance_date', [today(), today()->addDays(7)])->count();
        }

        return 0;
    }

    private function countWarrantyExpiring()
    {
        foreach (['warranty_expiry', 'warranty_expired_at', 'warranty_expiry_date', 'warranty_end_date'] as $column) {
            if (Schema::hasColumn('assets', $column)) {
                return Asset::whereBetween($column, [today(), today()->addDays(30)])->count();
            }
        }

        return 0;
    }

    private function calculateSlaAchievement()
    {
        $totalClosed = Ticket::whereIn('status', ['resolved', 'closed'])->count();

        if ($totalClosed === 0) {
            return 100;
        }

        $closedWithResolution = Ticket::whereIn('status', ['resolved', 'closed'])
            ->whereNotNull('resolved_at')
            ->count();

        return round(($closedWithResolution / $totalClosed) * 100);
    }

    private function ticketTrend($dateFrom = null, $dateTo = null)
    {
        $start = $dateFrom ?: now()->subDays(6)->startOfDay();
        $end = $dateTo ?: now()->endOfDay();

        $labels = [];
        $opened = [];
        $resolved = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $labels[] = $date->format('d M');

            $opened[] = Ticket::whereDate('created_at', $date)->count();

            $resolved[] = Ticket::whereDate('resolved_at', $date)
                ->whereIn('status', ['resolved', 'closed'])
                ->count();
        }

        return compact('labels', 'opened', 'resolved');
    }

    private function assetCategoryChart()
    {
        if (! Schema::hasColumn('assets', 'category_id') || ! Schema::hasTable('categories')) {
            return ['labels' => ['No Data'], 'series' => [0]];
        }

        $data = Asset::query()
            ->selectRaw('categories.name as label, COUNT(assets.id) as total')
            ->leftJoin('categories', 'categories.id', '=', 'assets.category_id')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => $v ?: 'Uncategorized')->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }

    private function assetDepartmentChart()
    {
        if (! Schema::hasColumn('assets', 'department_id') || ! Schema::hasTable('departments')) {
            return ['labels' => ['No Data'], 'series' => [0]];
        }

        $data = Asset::query()
            ->selectRaw('departments.name as label, COUNT(assets.id) as total')
            ->leftJoin('departments', 'departments.id', '=', 'assets.department_id')
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => $v ?: 'No Department')->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }

    private function ticketPriorityChart()
    {
        $data = Ticket::query()
            ->selectRaw('priority as label, COUNT(id) as total')
            ->groupBy('priority')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => ucfirst($v ?: 'Unknown'))->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }

    private function ticketCategoryChart()
    {
        if (! Schema::hasColumn('tickets', 'category')) {
            return ['labels' => ['No Data'], 'series' => [0]];
        }

        $data = Ticket::query()
            ->selectRaw('category as label, COUNT(id) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => ucwords(str_replace('_', ' ', $v ?: 'Uncategorized')))->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }

    private function ticketStatusChart()
    {
        $data = Ticket::query()
            ->selectRaw('status as label, COUNT(id) as total')
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => ucwords(str_replace('_', ' ', $v ?: 'Unknown')))->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }

    private function ticketDepartmentChart()
    {
        if (! Schema::hasColumn('users', 'department_id') || ! Schema::hasTable('departments')) {
            return ['labels' => ['No Data'], 'series' => [0]];
        }

        $data = Ticket::query()
            ->selectRaw('departments.name as label, COUNT(tickets.id) as total')
            ->leftJoin('users', 'users.id', '=', 'tickets.user_id')
            ->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $data->pluck('label')->map(fn ($v) => $v ?: 'No Department')->toArray(),
            'series' => $data->pluck('total')->toArray(),
        ];
    }
}