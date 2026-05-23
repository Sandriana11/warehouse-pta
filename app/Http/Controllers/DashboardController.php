<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Maintenance;
use App\Models\Ticket;
use App\Models\User;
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
                foreach (['name', 'asset_name', 'asset_code', 'code', 'serial_number', 'merk', 'brand'] as $column) {
                    if (Schema::hasColumn('assets', $column)) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });

            $ticketQuery->where(function ($q) use ($search) {
                foreach (['ticket_number', 'code', 'title', 'subject', 'description', 'status', 'priority'] as $column) {
                    if (Schema::hasColumn('tickets', $column)) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }

        $filteredAssets = (clone $assetQuery)->latest()->get();
        $filteredTickets = (clone $ticketQuery)->latest()->get();

        $totalAssets = Asset::count();

        $activeAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['active', 'aktif', 'baik', 'available', 'digunakan'])->count()
            : 0;

        $damagedAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['damaged', 'rusak', 'broken', 'repair', 'maintenance'])->count()
            : 0;

        $openTickets = Schema::hasColumn('tickets', 'status')
            ? Ticket::whereNotIn('status', ['closed', 'resolved', 'done', 'selesai'])->count()
            : Ticket::count();

        $criticalTickets = Schema::hasColumn('tickets', 'priority')
            ? Ticket::whereIn('priority', ['critical', 'urgent', 'high'])->count()
            : 0;

        $maintenanceDue = $this->countMaintenanceDue();

        $warrantyExpiring = $this->countWarrantyExpiring();

        $slaAchievement = $this->calculateSlaAchievement();

        $categories = Schema::hasTable('categories')
            ? Category::orderBy('name')->get()
            : collect();

        $departments = Schema::hasTable('departments')
            ? Department::orderBy('name')->get()
            : collect();

        $recentTickets = (clone $ticketQuery)->latest()->take(8)->get();

        $recentAssets = (clone $assetQuery)->latest()->take(8)->get();

        $ticketTrend = $this->ticketTrend($dateFrom, $dateTo);

        $assetCategoryChart = $this->assetCategoryChart();

        $assetDepartmentChart = $this->assetDepartmentChart();

        $ticketPriorityChart = $this->ticketPriorityChart();

        return view('dashboard.index', compact(
            'totalAssets',
            'activeAssets',
            'damagedAssets',
            'openTickets',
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
            'ticketPriorityChart'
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
        $assets = Asset::latest()->get();
        $tickets = Ticket::latest()->take(50)->get();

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
        foreach (['warranty_expired_at', 'warranty_expiry_date', 'warranty_end_date'] as $column) {
            if (Schema::hasColumn('assets', $column)) {
                return Asset::whereBetween($column, [today(), today()->addDays(30)])->count();
            }
        }

        return 0;
    }

    private function calculateSlaAchievement()
    {
        if (! Schema::hasTable('tickets')) {
            return 0;
        }

        if (! Schema::hasColumn('tickets', 'status')) {
            return 0;
        }

        $total = Ticket::count();

        if ($total === 0) {
            return 100;
        }

        $resolved = Ticket::whereIn('status', ['resolved', 'closed', 'done', 'selesai'])->count();

        return round(($resolved / $total) * 100);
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

            if (Schema::hasColumn('tickets', 'status')) {
                $resolved[] = Ticket::whereDate('updated_at', $date)
                    ->whereIn('status', ['resolved', 'closed', 'done', 'selesai'])
                    ->count();
            } else {
                $resolved[] = 0;
            }
        }

        return [
            'labels' => $labels,
            'opened' => $opened,
            'resolved' => $resolved,
        ];
    }

    private function assetCategoryChart()
    {
        if (! Schema::hasColumn('assets', 'category_id') || ! Schema::hasTable('categories')) {
            return [
                'labels' => ['No Data'],
                'series' => [0],
            ];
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
            return [
                'labels' => ['No Data'],
                'series' => [0],
            ];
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
        if (! Schema::hasColumn('tickets', 'priority')) {
            return [
                'labels' => ['No Data'],
                'series' => [0],
            ];
        }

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
}