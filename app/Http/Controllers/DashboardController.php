<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Department;
use App\Models\StockOpname;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $assetQuery = fn () => Asset::query()->accessibleBy($user);
        $movementQuery = fn () => StockMovement::query()->accessibleBy($user);
        $summary = $user->hasGlobalLocationAccess()
            ? $assetQuery()->selectRaw('COUNT(*) total_items, COALESCE(SUM(current_stock),0) total_stock, COALESCE(SUM(CASE WHEN current_stock > 0 THEN 1 ELSE 0 END),0) available_items, COALESCE(SUM(CASE WHEN current_stock > 0 AND current_stock <= minimum_stock THEN 1 ELSE 0 END),0) low_stock, COALESCE(SUM(CASE WHEN current_stock <= 0 THEN 1 ELSE 0 END),0) out_of_stock, COALESCE(SUM(current_stock * COALESCE(purchase_price,0)),0) inventory_value')->first()
            : DB::table('asset_location')->join('assets', 'assets.id', '=', 'asset_location.asset_id')
                ->whereIn('asset_location.location_id', $user->accessibleLocationIds())
                ->selectRaw('COUNT(DISTINCT assets.id) total_items, COALESCE(SUM(asset_location.quantity),0) total_stock, COUNT(DISTINCT CASE WHEN asset_location.quantity > 0 THEN assets.id END) available_items, COUNT(DISTINCT CASE WHEN asset_location.quantity > 0 AND asset_location.quantity <= COALESCE(asset_location.minimum_stock, assets.minimum_stock) THEN assets.id END) low_stock, COUNT(DISTINCT CASE WHEN asset_location.quantity <= 0 THEN assets.id END) out_of_stock, COALESCE(SUM(asset_location.quantity * COALESCE(assets.purchase_price,0)),0) inventory_value')
                ->first();
        $monthMovements = $movementQuery()->whereBetween('movement_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->selectRaw("SUM(CASE WHEN movement_type = 'stock_in' THEN quantity ELSE 0 END) stock_in, SUM(CASE WHEN movement_type = 'stock_out' THEN quantity ELSE 0 END) stock_out")->first();
        $pendingBorrowings = Schema::hasTable('borrowings') ? Borrowing::accessibleBy($user)->where('status', 'pending')->count() : 0;
        $periodExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', movement_date)"
            : "DATE_FORMAT(movement_date, '%Y-%m')";
        $trendRows = $movementQuery()->whereDate('movement_date', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("{$periodExpression} period, SUM(CASE WHEN movement_type='stock_in' THEN quantity ELSE 0 END) stock_in, SUM(CASE WHEN movement_type='stock_out' THEN quantity ELSE 0 END) stock_out")
            ->groupBy('period')->orderBy('period')->get()->keyBy('period');
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
        $trendChart = ['labels' => $months->map->format('M Y'), 'stockIn' => $months->map(fn ($m) => (int) optional($trendRows->get($m->format('Y-m')))->stock_in), 'stockOut' => $months->map(fn ($m) => (int) optional($trendRows->get($m->format('Y-m')))->stock_out)];
        $categoryRows = Category::withCount(['assets' => fn ($q) => $q->accessibleBy($user)])->orderByDesc('assets_count')->limit(10)->get();
        $categoryChart = ['labels' => $categoryRows->pluck('name'), 'data' => $categoryRows->pluck('assets_count')];
        $locationRows = DB::table('locations')->leftJoin('asset_location', 'locations.id', '=', 'asset_location.location_id')
            ->when(!$user->hasGlobalLocationAccess(), fn ($q) => $q->whereIn('locations.id', $user->accessibleLocationIds()))
            ->select('locations.name', DB::raw('COUNT(asset_location.asset_id) total'))->groupBy('locations.id', 'locations.name')->orderByDesc('total')->limit(10)->get();
        $locationChart = ['labels' => $locationRows->pluck('name'), 'data' => $locationRows->pluck('total')];
        $recentMovements = $movementQuery()->with(['asset:id,asset_code,asset_name,unit_id', 'asset.unit:id,name', 'creator:id,name'])->latest('movement_date')->latest('id')->limit(8)->get();
        $transfersThisMonth = $user->hasGlobalLocationAccess()
            ? StockTransfer::whereBetween('transfer_date', [now()->startOfMonth(), now()->endOfMonth()])->count()
            : 0;
        $recentTransfers = $user->hasGlobalLocationAccess()
            ? StockTransfer::with(['asset:id,asset_code,asset_name', 'fromLocation:id,name', 'toLocation:id,name'])
                ->latest('transfer_date')->limit(5)->get()
            : collect();
        $attentionItems = $assetQuery()->with(['category:id,name', 'locations:id,name'])->where(fn ($q) => $q->where('current_stock', '<=', 0)->orWhereColumn('current_stock', '<=', 'minimum_stock'))->orderBy('current_stock')->limit(8)->get();

        return view('dashboard.index', compact('summary', 'monthMovements', 'pendingBorrowings', 'trendChart', 'categoryChart', 'locationChart', 'recentMovements', 'attentionItems', 'transfersThisMonth', 'recentTransfers'));

        /* legacy dashboard values retained below for export compatibility */
        $totalAssets = Asset::count();

        $activeAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['active', 'aktif', 'baik', 'available', 'idle'])->count()
            : 0;

        $borrowedAssets = Schema::hasColumn('assets', 'status')
            ? Asset::where('status', 'borrowed')->count()
            : 0;

        $damagedAssets = Schema::hasColumn('assets', 'status')
            ? Asset::whereIn('status', ['damaged', 'rusak', 'broken'])->count()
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

        $categories = Schema::hasTable('categories')
            ? Category::orderBy('name')->get()
            : collect();

        $departments = Schema::hasTable('departments')
            ? Department::orderBy('name')->get()
            : collect();

        $recentAssets = Asset::latest()->take(8)->get();

        $recentBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::with(['user', 'asset'])->latest()->take(8)->get()
            : collect();

        $assetCategoryChart = $this->assetCategoryChart();
        $borrowingStatusChart = $this->borrowingStatusChart();

        return view('dashboard.index', compact(
            'totalAssets',
            'activeAssets',
            'borrowedAssets',
            'damagedAssets',
            'pendingBorrowings',
            'activeBorrowings',
            'totalStockOpname',
            'categories',
            'departments',
            'recentAssets',
            'recentBorrowings',
            'assetCategoryChart',
            'borrowingStatusChart'
        ));
    }

    public function notifications()
    {
        $user = request()->user();
        $latestBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::accessibleBy($user)->with(['user'])
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($borrowing) {
                    return [
                        'id' => $borrowing->id,
                        'borrowing_code' => $borrowing->borrowing_code ?? 'BRW-' . str_pad($borrowing->id, 5, '0', STR_PAD_LEFT),
                        'purpose' => $borrowing->purpose ?? '-',
                        'requester' => $borrowing->user->name ?? '-',
                        'status_label' => strtoupper($borrowing->status ?? 'pending'),
                        'status_badge' => 'bg-warning text-dark',
                        'created_at' => optional($borrowing->created_at)->format('d M Y H:i'),
                        'url' => route('borrowings.show', $borrowing->id),
                    ];
                })
            : collect();

        $pendingBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::accessibleBy($user)->where('status', 'pending')->count()
            : 0;

        $lowStock = Schema::hasColumn('assets', 'minimum_stock')
            ? Asset::accessibleBy($user)->whereColumn('current_stock', '<=', 'minimum_stock')->count()
            : 0;

        return response()->json([
            'total' => $pendingBorrowings + $lowStock,
            'borrowing_pending' => $pendingBorrowings,
            'low_stock' => $lowStock,
            'stock_opname_issue' => 0,
            'latest_borrowings' => $latestBorrowings,

            'borrowing_url' => route('borrowings.index'),
            'item_url' => route('assets.index'),
            'stock_opname_url' => route('stock-opnames.index'),
        ]);
    }

    public function exportPdf(Request $request)
    {
        if (auth()->user()->role === 'user') {
            abort(403, 'Unauthorized export access.');
        }

        $assets = Asset::latest()->get();

        $borrowings = Schema::hasTable('borrowings')
            ? Borrowing::with(['user', 'asset'])->latest()->take(50)->get()
            : collect();

        $pdf = Pdf::loadView('dashboard.export-pdf', compact('assets', 'borrowings'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('dashboard-warehouse-' . now()->format('Ymd-His') . '.pdf');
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

    private function borrowingStatusChart()
    {
        if (! Schema::hasTable('borrowings')) {
            return ['labels' => [], 'data' => []];
        }

        $statuses = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'borrowed' => 'Borrowed',
            'returned' => 'Returned',
        ];

        return [
            'labels' => collect($statuses)->values(),
            'data' => collect($statuses)->keys()->map(fn ($status) => Borrowing::where('status', $status)->count()),
        ];
    }
}
