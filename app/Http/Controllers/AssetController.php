<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['category', 'brand', 'department', 'location', 'assignedUser']);

        $this->applyFilters($query, $request);

        $assets = $query->latest()->paginate(10)->withQueryString();

        $categories = Category::when(Schema::hasColumn('categories', 'is_active'), function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        $locations = Location::when(Schema::hasColumn('locations', 'is_active'), function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        $years = $this->getAssetYears();

        return view('assets.index', compact('assets', 'categories', 'locations', 'years'));
    }

    public function create()
    {
        $categories = Category::when(Schema::hasColumn('categories', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $brands = Brand::when(Schema::hasColumn('brands', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $departments = Department::when(Schema::hasColumn('departments', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $locations = Location::when(Schema::hasColumn('locations', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('assets.create', compact('categories', 'brands', 'departments', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_code' => 'nullable|string|max:255|unique:assets,asset_code',
            'asset_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'quantity' => 'required|integer|min:1|max:100',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $quantity = (int) $request->quantity;

        if ($quantity > 1 && $request->filled('serial_number')) {
            return back()
                ->withErrors(['serial_number' => 'Serial number hanya boleh diisi jika quantity 1.'])
                ->withInput();
        }

        $data = $request->except('_token', 'photo', 'quantity');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('assets', 'public');
        }

        DB::transaction(function () use ($data, $quantity) {
            for ($i = 1; $i <= $quantity; $i++) {
                $assetData = $data;

                if ($quantity > 1 || empty($assetData['asset_code'])) {
                    $assetData['asset_code'] = $this->generateAssetCode();
                }

                if ($quantity > 1) {
                    $assetData['serial_number'] = null;
                }

                Asset::create($assetData);
            }
        });

        $message = $quantity > 1
            ? "{$quantity} assets created successfully."
            : "Asset created successfully.";

        return redirect()
            ->route('assets.index')
            ->with('success', $message);
    }

    public function show(Asset $asset)
    {
        $asset->load([
            'category',
            'brand',
            'department',
            'location',
            'assignedUser',
            'stockOpnames.checker',
            'maintenances',
            'transfers',
            'borrowings.user',
        ]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = Category::when(Schema::hasColumn('categories', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $brands = Brand::when(Schema::hasColumn('brands', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $departments = Department::when(Schema::hasColumn('departments', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $locations = Location::when(Schema::hasColumn('locations', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        $users = User::when($asset->department_id, function ($q) use ($asset) {
                $q->where('department_id', $asset->department_id);
            })
            ->orderBy('name')
            ->get();

        return view('assets.edit', compact('asset', 'categories', 'brands', 'departments', 'locations', 'users'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'asset_code' => 'required|string|max:255|unique:assets,asset_code,' . $asset->id,
            'asset_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number,' . $asset->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('_token', '_method', 'photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('assets', 'public');
        }

        $asset->update($data);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset updated successfully.');
    }

    public function label(Asset $asset)
    {
        $asset->load(['category', 'brand', 'department', 'location', 'assignedUser']);

        return view('assets.label', compact('asset'));
    }

    public function exportPdf(Request $request)
    {
        $query = Asset::with(['category', 'brand', 'department', 'location', 'assignedUser']);

        $this->applyFilters($query, $request);

        $assets = $query->latest()->get();

        $pdf = Pdf::loadView('assets.export', compact('assets'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris-' . now()->format('Ymd-His') . '.pdf');
    }

    public function download(Request $request)
    {
        $query = Asset::with(['category', 'brand', 'department', 'location', 'assignedUser']);

        $this->applyFilters($query, $request);

        $assets = $query->latest()->get();

        $filename = 'daftar-inventaris-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        return response()->stream(function () use ($assets) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'No',
                'No Inventaris',
                'Nama Barang',
                'Serial Number',
                'Kategori',
                'Brand',
                'Department',
                'Lokasi',
                'Pengguna',
                'Status',
                'Tahun',
            ]);

            foreach ($assets as $index => $asset) {
                fputcsv($file, [
                    $index + 1,
                    $asset->asset_code ?? '-',
                    $asset->asset_name ?? '-',
                    $asset->serial_number ?? '-',
                    $asset->category->name ?? '-',
                    $asset->brand->name ?? '-',
                    $asset->department->name ?? '-',
                    $asset->location->name ?? '-',
                    $asset->assignedUser->name ?? '-',
                    $asset->status ?? '-',
                    $this->getAssetYear($asset),
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }

    public function getUsersByDepartment($department_id)
    {
        $users = User::where('department_id', $department_id)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($users);
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset deleted successfully.');
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('year')) {
            if (Schema::hasColumn('assets', 'purchase_date')) {
                $query->whereYear('purchase_date', $request->year);
            } else {
                $query->whereYear('created_at', $request->year);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                foreach (['asset_code', 'asset_name', 'serial_number', 'status', 'description'] as $column) {
                    if (Schema::hasColumn('assets', $column)) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }
    }

    private function getAssetYears()
    {
        if (Schema::hasColumn('assets', 'purchase_date')) {
            return Asset::selectRaw('YEAR(purchase_date) as year')
                ->whereNotNull('purchase_date')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year');
        }

        return Asset::selectRaw('YEAR(created_at) as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');
    }

    private function getAssetYear($asset)
    {
        if (!empty($asset->purchase_date)) {
            return date('Y', strtotime($asset->purchase_date));
        }

        return optional($asset->created_at)->format('Y') ?? '-';
    }

    private function generateAssetCode()
    {
        do {
            $code = 'AST-' . now()->format('Ymd') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (Asset::where('asset_code', $code)->exists());

        return $code;
    }
}