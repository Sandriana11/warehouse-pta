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

        $activeTickets = Ticket::whereIn('status', ['open', 'in_progress', 'pending', 'escalated'])->count();

        $closedThisMonth = Ticket::where('status', 'closed')
            ->whereMonth('closed_at', now()->month)
            ->whereYear('closed_at', now()->year)
            ->count();

        $criticalTickets = Ticket::whereIn('priority', ['critical', 'vip'])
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
        $latestTickets = Schema::hasTable('tickets')
            ? Ticket::with(['user', 'user.department'])
                ->whereDate('created_at', today())
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($ticket) {
                    $priorityBadge = match ($ticket->priority) {
                        'vip' => 'bg-primary',
                        'critical' => 'bg-dark',
                        'high' => 'bg-danger',
                        'medium' => 'bg-warning text-dark',
                        'low' => 'bg-success',
                        default => 'bg-secondary',
                    };

                    return [
                        'id' => $ticket->id,
                        'ticket_number' => $ticket->ticket_number ?? '-',
                        'title' => $ticket->title ?? '-',
                        'requester' => $ticket->user->name ?? '-',
                        'priority_label' => $ticket->priority_label ?? strtoupper($ticket->priority ?? '-'),
                        'priority_badge' => $priorityBadge,
                        'created_at' => optional($ticket->created_at)->format('d M Y H:i'),
                        'url' => route('tickets.show', $ticket->id),
                    ];
                })
            : collect();

        return response()->json([
            'total' => $this->notificationTotal(),
            'ticket_baru' => Schema::hasTable('tickets')
                ? Ticket::whereDate('created_at', today())->count()
                : 0,
            'asset_rusak' => Schema::hasColumn('assets', 'status')
                ? Asset::whereIn('status', ['damaged', 'rusak', 'broken', 'repair', 'maintenance', 'under_maintenance'])->count()
                : 0,
            'maintenance_due' => $this->countMaintenanceDue(),
            'warranty_expiring' => $this->countWarrantyExpiring(),
            'latest_tickets' => $latestTickets,

            'ticket_url' => route('tickets.index'),
            'asset_url' => route('assets.index', ['asset_status' => 'damaged']),
            'maintenance_url' => route('maintenances.index'),
            'warranty_url' => route('assets.index'),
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

        $assetDamaged = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['damaged', 'rusak', 'broken', 'repair', 'maintenance', 'under_maintenance'])->count()
            : 0;

        return $ticketToday
            + $assetDamaged
            + $this->countMaintenanceDue()
            + $this->countWarrantyExpiring();
    }

    private function countMaintenanceDue()
    {
        if (! Schema::hasTable('maintenances')) {
            return 0;
        }

        if (Schema::hasColumn('maintenances', 'next_maintenance_date')) {
            return Maintenance::whereDate('next_maintenance_date', '<=', now()->addDays(7))->count();
        }

        if (Schema::hasColumn('maintenances', 'maintenance_date')) {
            return Maintenance::whereDate('maintenance_date', '<=', now()->addDays(7))->count();
        }

        return 0;
    }

    private function countWarrantyExpiring()
    {
        if (! Schema::hasColumn('assets', 'warranty_expiry')) {
            return 0;
        }

        return Asset::whereNotNull('warranty_expiry')
            ->whereDate('warranty_expiry', '>=', now())
            ->whereDate('warranty_expiry', '<=', now()->addDays(30))
            ->count();
    }

    private function calculateSlaAchievement()
    {
        if (! Schema::hasTable('tickets')) {
            return 0;
        }

        $resolvedTickets = Ticket::whereIn('status', ['resolved', 'closed'])
            ->whereNotNull('resolved_at')
            ->count();

        $totalTickets = Ticket::whereIn('status', ['resolved', 'closed'])->count();

        if ($totalTickets <= 0) {
            return 0;
        }

        return round(($resolvedTickets / $totalTickets) * 100);
    }

    private function ticketTrend($dateFrom = null, $dateTo = null)
    {
        $start = $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : now()->subDays(6)->startOfDay();
        $end = $dateTo ? Carbon::parse($dateTo)->endOfDay() : now()->endOfDay();

        $period = CarbonPeriod::create($start, $end);

        $labels = [];
        $data = [];

        foreach ($period as $date) {
            $labels[] = $date->format('d M');

            $data[] = Ticket::whereDate('created_at', $date)->count();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

   private function assetCategoryChart()
{
    if (! Schema::hasTable('categories') || ! Schema::hasColumn('assets', 'category_id')) {
        return ['labels' => [], 'data' => []];
    }

    $rows = Category::orderBy('name')->get();

    return [
        'labels' => $rows->pluck('name'),
        'data' => $rows->map(function ($category) {
            return Asset::where('category_id', $category->id)->count();
        }),
    ];
}

   private function assetDepartmentChart()
{
    if (! Schema::hasTable('departments') || ! Schema::hasColumn('assets', 'department_id')) {
        return ['labels' => [], 'data' => []];
    }

    $rows = Department::orderBy('name')->get();

    return [
        'labels' => $rows->pluck('name'),
        'data' => $rows->map(function ($department) {
            return Asset::where('department_id', $department->id)->count();
        }),
    ];
}

    private function ticketPriorityChart()
    {
        $priorities = ['low', 'medium', 'high', 'critical', 'vip'];

        return [
            'labels' => ['Low', 'Medium', 'High', 'Critical', 'VIP'],
            'data' => collect($priorities)->map(fn ($priority) => Ticket::where('priority', $priority)->count()),
        ];
    }

    private function ticketCategoryChart()
    {
        $categories = [
            'hardware' => 'Hardware',
            'software' => 'Software',
            'network' => 'Network',
            'account' => 'Account',
            'microsoft_365' => 'Microsoft 365',
            'printer' => 'Printer',
            'others' => 'Others',
        ];

        return [
            'labels' => collect($categories)->values(),
            'data' => collect($categories)->keys()->map(fn ($category) => Ticket::where('category', $category)->count()),
        ];
    }

    private function ticketStatusChart()
    {
        $statuses = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'pending' => 'Pending',
            'escalated' => 'Escalated',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
            'cancelled' => 'Cancelled',
        ];

        return [
            'labels' => collect($statuses)->values(),
            'data' => collect($statuses)->keys()->map(fn ($status) => Ticket::where('status', $status)->count()),
        ];
    }

    private function ticketDepartmentChart()
    {
        if (! Schema::hasTable('departments')) {
            return ['labels' => [], 'data' => []];
        }

        $departments = Department::orderBy('name')->get();

        return [
            'labels' => $departments->pluck('name'),
            'data' => $departments->map(function ($department) {
                return Ticket::whereHas('user', function ($q) use ($department) {
                    $q->where('department_id', $department->id);
                })->count();
            }),
        ];
    }
}