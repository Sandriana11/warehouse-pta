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

class DashboardController extends Controller
{
    public function index(Request $request)
    {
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
        $latestBorrowings = Schema::hasTable('borrowings')
            ? Borrowing::with(['user'])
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
            ? Borrowing::where('status', 'pending')->count()
            : 0;

        $lowStock = Schema::hasColumn('assets', 'minimum_stock')
            ? Asset::whereColumn('current_stock', '<=', 'minimum_stock')->count()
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