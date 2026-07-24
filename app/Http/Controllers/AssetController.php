<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Bin;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\Rack;
use App\Models\StockMovement;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Warehouse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Support\UploadValidation;

class AssetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ITEM LIST
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Asset::query()->accessibleBy($request->user())->with([
            'category',
            'brand',
            'unit',
            'supplier',
            'location',
            'locations',
            'warehouse',
            'rack',
            'bin',
        ]);

        $this->applyFilters($query, $request);

        $assets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();
        if (!$request->user()->hasGlobalLocationAccess()) {
            $allowedLocationIds = $request->user()->accessibleLocationIds();
            $assets->getCollection()->each(fn ($asset) =>
                $asset->setRelation('locations', $asset->locations->whereIn('id', $allowedLocationIds)->values())
            );
        }

        $categories = Category::query()
            ->when(
                Schema::hasColumn('categories', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->when(!$request->user()->hasGlobalLocationAccess(), fn ($query) => $query->whereIn('id', $request->user()->accessibleLocationIds()))
            ->when(
                Schema::hasColumn('locations', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::query()
            ->when(!$request->user()->hasGlobalLocationAccess(), fn ($query) => $query->whereIn('location_id', $request->user()->accessibleLocationIds()))
            ->where('is_active', true)
            ->orderBy('warehouse_name')
            ->get();

        $years = $this->getAssetYears();

        return view('assets.index', compact(
            'assets',
            'categories',
            'locations',
            'warehouses',
            'years'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE ITEM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::query()
            ->when(
                Schema::hasColumn('categories', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $brands = Brand::query()
            ->when(
                Schema::hasColumn('brands', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $units = Unit::query()
            ->orderBy('name')
            ->get();

        $suppliers = Vendor::query()
            ->when(
                Schema::hasColumn('vendors', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->when(
                Schema::hasColumn('locations', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        return view('assets.create', compact(
            'categories',
            'brands',
            'units',
            'suppliers',
            'locations'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE ITEM
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules($request),
            $this->validationMessages()
        );

        DB::transaction(function () use ($validated, $request) {
            $data = $this->prepareItemData(
                $validated,
                $request
            );

            if (empty($data['asset_code'])) {
                $data['asset_code'] = $this->generateItemCode();
            }

            if ($request->hasFile('photo')) {
                $data['photo'] = $request
                    ->file('photo')
                    ->store('assets', 'public');
            }

            if ($request->hasFile('reference_file')) {
                $file = $request->file('reference_file');
                $data['reference_file_path'] = $file->store('asset-references', 'public');
                $data['reference_file_original_name'] = $this->safeOriginalName($file->getClientOriginalName());
            }
            $this->storeItemDocuments($request, $data, ['po', 'do']);

            $asset = Asset::create($data);
            $this->syncLocations($asset, $validated);

            $initialStock = (int) $asset->current_stock;

            if (
                $initialStock > 0 &&
                Schema::hasTable('stock_movements')
            ) {
                StockMovement::create([
                    'movement_number' => $this->generateMovementNumber('IN'),
                    'asset_id' => $asset->id,
                    'movement_type' => 'stock_in',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,

                    'location_id' => $asset->location_id,
                    'warehouse_id' => $asset->warehouse_id,
                    'rack_id' => $asset->rack_id,
                    'bin_id' => $asset->bin_id,

                    'supplier_id' => $asset->supplier_id,
                    'department_id' => null,

                    'reference_number' => null,
                    'movement_date' => now()->toDateString(),
                    'purpose' => 'Initial stock',
                    'notes' => 'Initial stock when item was created.',
                    'created_by' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('assets.index')
            ->with('success', 'Item created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW ITEM
    |--------------------------------------------------------------------------
    */

    public function show(Asset $asset)
    {
        abort_unless($asset->isAccessibleBy(request()->user()), 403);
        $relations = [
            'category',
            'brand',
            'unit',
            'supplier',
            'location',
            'locations',
            'warehouse',
            'rack',
            'bin',
        ];

        if (Schema::hasTable('stock_movements')) {
            $relations[] = 'stockMovements.creator';
        }

        if (Schema::hasTable('stock_opnames')) {
            $relations[] = 'stockOpnames.checker';
        }

        if (Schema::hasTable('borrowings')) {
            $relations[] = 'borrowings.user';
        }

        if (Schema::hasTable('maintenances')) {
            $relations[] = 'maintenances';
        }

        if (Schema::hasTable('asset_transfers')) {
            $relations[] = 'transfers';
        }

        $asset->load($relations);
        if (!request()->user()->hasGlobalLocationAccess()) {
            $allowedLocationIds = request()->user()->accessibleLocationIds();
            $asset->setRelation('locations', $asset->locations->whereIn('id', $allowedLocationIds)->values());
            if ($asset->relationLoaded('stockMovements')) {
                $asset->setRelation('stockMovements', $asset->stockMovements->whereIn('location_id', $allowedLocationIds)->values());
            }
            if ($asset->relationLoaded('stockOpnames')) {
                $asset->setRelation('stockOpnames', $asset->stockOpnames->whereIn('location_id', $allowedLocationIds)->values());
            }
            if ($asset->relationLoaded('borrowings')) {
                $asset->setRelation('borrowings', $asset->borrowings->filter(fn ($borrowing) =>
                    (int) $borrowing->user_id === (int) request()->user()->id
                    || in_array((int) $borrowing->source_location_id, $allowedLocationIds, true)
                )->values());
            }
        }

        return view('assets.show', compact('asset'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT ITEM
    |--------------------------------------------------------------------------
    */

    public function edit(Asset $asset)
    {
        abort_unless($asset->isAccessibleBy(request()->user()), 403);
        $asset->load('locations');
        $categories = Category::query()
            ->when(
                Schema::hasColumn('categories', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $brands = Brand::query()
            ->when(
                Schema::hasColumn('brands', 'is_active'),
                function ($query) use ($asset) {
                    $query->where(function ($subQuery) use ($asset) {
                        $subQuery
                            ->where('is_active', true)
                            ->orWhere('id', $asset->brand_id);
                    });
                }
            )
            ->orderBy('name')
            ->get();

        $units = Unit::query()
            ->orderBy('name')
            ->get();

        $suppliers = Vendor::query()
            ->when(
                Schema::hasColumn('vendors', 'is_active'),
                function ($query) use ($asset) {
                    $query->where(function ($subQuery) use ($asset) {
                        $subQuery
                            ->where('is_active', true)
                            ->orWhere('id', $asset->supplier_id);
                    });
                }
            )
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->when(
                Schema::hasColumn('locations', 'is_active'),
                function ($query) use ($asset) {
                    $query->where(function ($subQuery) use ($asset) {
                        $subQuery
                            ->where('is_active', true)
                            ->orWhere('id', $asset->location_id);
                    });
                }
            )
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::query()
            ->where('location_id', $asset->location_id)
            ->where(function ($query) use ($asset) {
                $query
                    ->where('is_active', true)
                    ->orWhere('id', $asset->warehouse_id);
            })
            ->orderBy('warehouse_name')
            ->get();

        $racks = Rack::query()
            ->where('warehouse_id', $asset->warehouse_id)
            ->where(function ($query) use ($asset) {
                $query
                    ->where('is_active', true)
                    ->orWhere('id', $asset->rack_id);
            })
            ->orderBy('rack_name')
            ->get();

        $bins = Bin::query()
            ->where('rack_id', $asset->rack_id)
            ->where(function ($query) use ($asset) {
                $query
                    ->where('is_active', true)
                    ->orWhere('id', $asset->bin_id);
            })
            ->orderBy('bin_name')
            ->get();

        return view('assets.edit', compact(
            'asset',
            'categories',
            'brands',
            'units',
            'suppliers',
            'locations',
            'warehouses',
            'racks',
            'bins'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ITEM
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Asset $asset)
    {
        abort_unless($asset->isAccessibleBy($request->user()), 403);

        $validated = $request->validate(
            $this->validationRules($request, $asset),
            $this->validationMessages()
        );

        DB::transaction(function () use (
            $validated,
            $request,
            $asset
        ) {
            $asset = Asset::query()->lockForUpdate()->findOrFail($asset->id);
            abort_unless($asset->isAccessibleBy($request->user()), 403);

            $stockBefore = (int) $asset->current_stock;
            $stockAfter = (int) $validated['quantity'];

            if ($stockAfter < $stockBefore && Schema::hasTable('borrowings')) {
                $allocatedQuantity = $asset->borrowings()
                    ->whereIn('status', ['pending', 'approved', 'borrowed'])
                    ->count();

                if ($stockAfter < $allocatedQuantity) {
                    throw ValidationException::withMessages([
                        'quantity' => "Quantity tidak dapat dikurangi karena masih terdapat {$allocatedQuantity} unit yang sedang dipinjam atau dialokasikan.",
                    ]);
                }
            }

            $data = $this->prepareItemData(
                $validated,
                $request,
                $asset
            );

            if ($request->hasFile('photo')) {
                $oldPhoto = $asset->photo;
                $data['photo'] = $request->file('photo')->store('assets', 'public');
                if ($oldPhoto) DB::afterCommit(fn () => Storage::disk('public')->delete($oldPhoto));
            }

            if ($request->hasFile('reference_file')) {
                $file = $request->file('reference_file');
                $newPath = $file->store('asset-references', 'public');
                $oldPath = $asset->reference_file_path;
                $data['reference_file_path'] = $newPath;
                $data['reference_file_original_name'] = $this->safeOriginalName($file->getClientOriginalName());
                if ($oldPath) DB::afterCommit(fn () => Storage::disk('public')->delete($oldPath));
            }
            foreach (['po', 'do'] as $type) {
                if ($request->hasFile("{$type}_file")) {
                    $file = $request->file("{$type}_file");
                    $newPath = $file->store('asset-documents', 'public');
                    $oldPath = $asset->{"{$type}_file_path"};
                    $data["{$type}_file_path"] = $newPath;
                    $data["{$type}_file_original_name"] = $this->safeOriginalName($file->getClientOriginalName());
                    if ($oldPath) DB::afterCommit(fn () => Storage::disk('public')->delete($oldPath));
                }
            }

            $asset->update($data);
            $this->syncLocations($asset, $validated);
            $asset->refresh();

            $stockAfter = (int) $asset->current_stock;

            if (
                $stockBefore !== $stockAfter &&
                Schema::hasTable('stock_movements')
            ) {
                $difference = abs($stockAfter - $stockBefore);

                StockMovement::create([
                    'movement_number' => $this->generateMovementNumber('ADJ'),
                    'asset_id' => $asset->id,
                    'movement_type' => 'adjustment',
                    'quantity' => $difference,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,

                    'location_id' => $asset->location_id,
                    'warehouse_id' => $asset->warehouse_id,
                    'rack_id' => $asset->rack_id,
                    'bin_id' => $asset->bin_id,

                    'supplier_id' => $asset->supplier_id,
                    'department_id' => null,

                    'reference_number' => null,
                    'movement_date' => now()->toDateString(),
                    'purpose' => 'Manual stock adjustment',
                    'notes' => 'Manual quantity adjustment from Edit Item ('
                        .($stockAfter > $stockBefore ? 'increase' : 'decrease').').',
                    'created_by' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('assets.show', $asset->id)
            ->with('success', 'Item updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE ITEM
    |--------------------------------------------------------------------------
    */

    public function destroy(Asset $asset)
    {
        if ($asset->borrowings()->exists()) {
            return redirect()
                ->route('assets.index')
                ->with(
                    'error',
                    'Item cannot be deleted because it has borrowing history.'
                );
        }

        if ($asset->stockOpnames()->exists()) {
            return redirect()
                ->route('assets.index')
                ->with(
                    'error',
                    'Item cannot be deleted because it has stock opname history.'
                );
        }

        if (
            Schema::hasTable('stock_movements') &&
            $asset->stockMovements()->exists()
        ) {
            return redirect()
                ->route('assets.index')
                ->with(
                    'error',
                    'Item cannot be deleted because it has stock movement history.'
                );
        }

        if ($asset->transfers()->exists()) {
            return redirect()
                ->route('assets.index')
                ->with(
                    'error',
                    'Item cannot be deleted because it has transfer history.'
                );
        }

        DB::transaction(function () use ($asset) {
            if (
                $asset->photo &&
                Storage::disk('public')->exists($asset->photo)
            ) {
                Storage::disk('public')->delete($asset->photo);
            }

            if ($asset->reference_file_path) {
                Storage::disk('public')->delete($asset->reference_file_path);
            }
            foreach (['po_file_path', 'do_file_path'] as $column) {
                if ($asset->{$column}) Storage::disk('public')->delete($asset->{$column});
            }

            $asset->delete();
        });

        return redirect()
            ->route('assets.index')
            ->with('success', 'Item deleted successfully.');
    }

    public function reference(Asset $asset)
    {
        abort_unless($asset->isAccessibleBy(request()->user()), 403);

        $disk = Storage::disk('public');
        $path = $asset->reference_file_path;
        abort_unless($path && $disk->exists($path), 404);

        try {
            $mime = $disk->mimeType($path);
        } catch (\Throwable) {
            $mime = null;
        }

        if (!$mime || in_array(strtolower($mime), ['application/octet-stream', 'binary/octet-stream'], true)) {
            $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
                'pdf' => 'application/pdf',
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                default => null,
            };
        }

        $allowedMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/jpg',
            'image/png',
        ];
        abort_unless($mime && in_array(strtolower($mime), $allowedMimeTypes, true), 415);

        $originalName = $asset->reference_file_original_name ?: basename($path);
        $safeFileName = mb_substr(
            str_replace(['"', "\r", "\n"], '', basename($originalName)),
            0,
            200
        ) ?: 'reference';

        return $disk->response($path, $safeFileName, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$safeFileName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function document(Asset $asset, string $type)
    {
        abort_unless($asset->isAccessibleBy(request()->user()), 403);
        abort_unless(in_array($type, ['po', 'do'], true), 404);
        $path = $asset->{"{$type}_file_path"};
        $name = $asset->{"{$type}_file_original_name"};
        abort_unless($path && Storage::disk('public')->exists($path), 404);
        $mime = Storage::disk('public')->mimeType($path);
        abort_unless(in_array($mime, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true), 415);
        return Storage::disk('public')->response($path, $name, [
            'Content-Type' => $mime, 'Content-Disposition' => 'inline; filename="'.addslashes($name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | QR LABEL
    |--------------------------------------------------------------------------
    */

    public function label(Asset $asset)
    {
        abort_unless($asset->isAccessibleBy(request()->user()), 403);
        $size = request()->string('size')->lower()->value();
        $size = in_array($size, ['small', 'medium', 'large'], true) ? $size : 'medium';
        $asset->load([
            'category',
            'brand',
            'unit',
            'supplier',
            'location',
            'locations',
            'warehouse',
            'rack',
            'bin',
        ]);

        return view('assets.label', compact('asset', 'size'));
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $query = Asset::query()->with([
            'category',
            'brand',
            'unit',
            'supplier',
            'location',
            'locations',
            'warehouse',
            'rack',
            'bin',
        ]);

        $this->applyFilters($query, $request);

        $assets = $query
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'assets.export',
            compact('assets')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'warehouse-items-'
            . now()->format('Ymd-His')
            . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT CSV
    |--------------------------------------------------------------------------
    */

    public function download(Request $request)
    {
        $query = Asset::query()->with([
            'category',
            'brand',
            'unit',
            'supplier',
            'location',
            'locations',
            'warehouse',
            'rack',
            'bin',
        ]);

        $this->applyFilters($query, $request);

        $assets = $query
            ->latest()
            ->get();

        $filename = 'warehouse-items-'
            . now()->format('Ymd-His')
            . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' =>
                "attachment; filename={$filename}",
        ];

        return response()->stream(
            function () use ($assets) {
                $file = fopen('php://output', 'w');

                fwrite($file, "\xEF\xBB\xBF");

                fputcsv($file, [
                    'No',
                    'Item Code',
                    'Item Name',
                    'Category',
                    'Brand',
                    'Unit',
                    'Supplier',
                    'Location',
                    'Warehouse',
                    'Rack',
                    'Bin',
                    'Current Stock',
                    'Minimum Stock',
                    'Item Type',
                    'Stock Status',
                    'Item Status',
                    'Condition',
                    'PO Number',
                    'Purchase Date',
                    'Purchase Price',
                    'Created At',
                ]);

                foreach ($assets as $index => $asset) {
                    fputcsv($file, [
                        $index + 1,
                        $asset->asset_code ?? '-',
                        $asset->asset_name ?? '-',
                        $asset->category->name ?? '-',
                        $asset->brand->name ?? '-',
                        $asset->unit->code
                            ?? $asset->unit->name
                            ?? '-',
                        $asset->supplier->name ?? '-',
                        $asset->locations->pluck('name')->join(', ') ?: ($asset->location->name ?? '-'),
                        $asset->warehouse->warehouse_name ?? '-',
                        $asset->rack->rack_name ?? '-',
                        $asset->bin->bin_name ?? '-',
                        $asset->current_stock ?? 0,
                        $asset->minimum_stock ?? 0,
                        $asset->item_type ?? '-',
                        $this->getStockStatus($asset),
                        $asset->status ?? '-',
                        $asset->condition ?? '-',
                        $asset->po_number ?? '-',
                        optional($asset->purchase_date)
                            ->format('d M Y'),
                        $asset->purchase_price ?? 0,
                        optional($asset->created_at)
                            ->format('d M Y H:i'),
                    ]);
                }

                fclose($file);
            },
            200,
            $headers
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LEGACY AJAX
    |--------------------------------------------------------------------------
    */

    public function getUsersByDepartment($departmentId)
    {
        $users = User::query()
            ->where('department_id', $departmentId)
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        return response()->json($users);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    private function validationRules(
        Request $request,
        ?Asset $asset = null
    ): array {
        return [
            'asset_code' => [
                $asset ? 'required' : 'nullable',
                'string',
                'max:255',
                Rule::unique('assets', 'asset_code')
                    ->ignore($asset?->id),
            ],

            'asset_name' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'brand_id' => [
                'nullable',
                'integer',
                'exists:brands,id',
            ],

            'unit_id' => [
                'required',
                'integer',
                'exists:units,id',
            ],

            'supplier_id' => [
                'nullable',
                'integer',
                'exists:vendors,id',
            ],

            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
                Rule::in($request->input('location_ids', [])),
            ],

            'location_ids' => ['required', 'array', 'min:1'],
            'location_ids.*' => ['integer', 'distinct', 'exists:locations,id'],
            'allocation_quantities' => ['required', 'array'],
            'allocation_quantities.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],

            'warehouse_id' => [
                'required',
                'integer',
                Rule::exists('warehouses', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'location_id',
                            $request->location_id
                        )
                    ),
            ],

            'rack_id' => [
                'required',
                'integer',
                Rule::exists('racks', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'warehouse_id',
                            $request->warehouse_id
                        )
                    ),
            ],

            'bin_id' => [
                'required',
                'integer',
                Rule::exists('bins', 'id')
                    ->where(
                        fn ($query) => $query->where(
                            'rack_id',
                            $request->rack_id
                        )
                    ),
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'current_stock' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'minimum_stock' => [
                'nullable',
                'integer',
                'min:0',
                'max:1000000',
            ],

            'item_type' => [
                'required',
                Rule::in([
                    'consumable',
                    'borrowable',
                ]),
            ],

            'po_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'purchase_date' => [
                'nullable',
                'date',
            ],

            'purchase_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'model' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'idle',
                    'borrowed',
                    'under_maintenance',
                    'damaged',
                    'lost',
                    'disposal',
                ]),
            ],

            'condition' => [
                'required',
                Rule::in([
                    'good',
                    'minor_issue',
                    'damaged',
                    'fair',
                    'poor',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'photo' => UploadValidation::photo(),
            'reference_file' => UploadValidation::referenceDocument(),
            'po_file' => UploadValidation::purchaseDocument(),
            'do_file' => UploadValidation::purchaseDocument(),
        ];
    }

    private function validationMessages(): array
    {
        return [
            'asset_name.required' =>
                'Item Name wajib diisi.',

            'category_id.required' =>
                'Category wajib dipilih.',

            'unit_id.required' =>
                'Unit wajib dipilih.',

            'location_id.required' =>
                'Location wajib dipilih.',

            'warehouse_id.required' =>
                'Warehouse wajib dipilih.',

            'warehouse_id.exists' =>
                'Warehouse tidak sesuai dengan Location.',

            'rack_id.required' =>
                'Rack wajib dipilih.',

            'rack_id.exists' =>
                'Rack tidak sesuai dengan Warehouse.',

            'bin_id.required' =>
                'Bin wajib dipilih.',

            'bin_id.exists' =>
                'Bin tidak sesuai dengan Rack.',

            'quantity.required' =>
                'Initial Quantity wajib diisi.',

            'item_type.required' =>
                'Item Type wajib dipilih.',

            'status.required' =>
                'Status wajib dipilih.',

            'condition.required' =>
                'Condition wajib dipilih.',

            'purchase_date.date' =>
                'Purchase Date harus berupa tanggal yang valid.',

            'purchase_price.numeric' =>
                'Purchase Price harus berupa angka.',

            'purchase_price.min' =>
                'Purchase Price tidak boleh kurang dari 0.',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PREPARE DATA
    |--------------------------------------------------------------------------
    */

    private function prepareItemData(
        array $validated,
        Request $request,
        ?Asset $asset = null
    ): array {
        $currentStock = $asset
            ? collect($validated['location_ids'])->sum(
                fn ($id) => (int) ($validated['allocation_quantities'][$id] ?? 0)
            )
            : collect($validated['location_ids'])->sum(
                fn ($id) => (int) ($validated['allocation_quantities'][$id] ?? 0)
            );

        return [
            'asset_code' =>
                $validated['asset_code']
                ?? $asset?->asset_code,

            'asset_name' =>
                trim($validated['asset_name']),

            'model' =>
                array_key_exists('model', $validated)
                    ? $this->nullableTrim($validated['model'])
                    : $asset?->model,

            'category_id' =>
                $validated['category_id'],

            'brand_id' =>
                $validated['brand_id']
                ?? ($asset?->brand_id),

            'unit_id' =>
                $validated['unit_id'],

            'supplier_id' =>
                $validated['supplier_id']
                ?? ($asset?->supplier_id),

            'location_id' =>
                $validated['location_id'],

            'warehouse_id' =>
                $validated['warehouse_id'],

            'rack_id' =>
                $validated['rack_id'],

            'bin_id' =>
                $validated['bin_id'],

            'current_stock' =>
                $currentStock,

            'minimum_stock' =>
                array_key_exists('minimum_stock', $validated)
                    ? (int) ($validated['minimum_stock'] ?? 0)
                    : (int) ($asset?->minimum_stock ?? 0),

            'item_type' =>
                $validated['item_type'],

            'po_number' =>
                array_key_exists('po_number', $validated)
                    ? $this->nullableTrim($validated['po_number'])
                    : $asset?->po_number,

            'purchase_date' =>
                array_key_exists('purchase_date', $validated)
                    ? ($validated['purchase_date'] ?: null)
                    : $asset?->purchase_date,

            'purchase_price' =>
                array_key_exists('purchase_price', $validated)
                    ? (float) ($validated['purchase_price'] ?? 0)
                    : (float) ($asset?->purchase_price ?? 0),

            'status' =>
                $validated['status'],

            'condition' =>
                $validated['condition'],

            'description' =>
                array_key_exists('description', $validated)
                    ? $this->nullableTrim($validated['description'])
                    : $asset?->description,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | FILTERS
    |--------------------------------------------------------------------------
    */

    private function applyFilters(
        Builder $query,
        Request $request
    ): void {
        if ($request->filled('category_id')) {
            $query->where(
                'category_id',
                $request->category_id
            );
        }

        if ($request->filled('location_id')) {
            $query->whereHas('locations', fn ($locations) => $locations->where('locations.id', $request->location_id));
        }

        if ($request->filled('warehouse_id')) {
            $query->where(
                'warehouse_id',
                $request->warehouse_id
            );
        }

        if ($request->filled('rack_id')) {
            $query->where(
                'rack_id',
                $request->rack_id
            );
        }

        if ($request->filled('bin_id')) {
            $query->where(
                'bin_id',
                $request->bin_id
            );
        }

        if ($request->filled('item_type')) {
            $query->where(
                'item_type',
                $request->item_type
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'out_of_stock') {
                $query->where('current_stock', '<=', 0);
            }

            if ($request->stock_status === 'low_stock') {
                $query
                    ->where('current_stock', '>', 0)
                    ->whereColumn(
                        'current_stock',
                        '<=',
                        'minimum_stock'
                    );
            }

            if ($request->stock_status === 'available') {
                $query->where(function ($subQuery) {
                    $subQuery
                        ->where('minimum_stock', '<=', 0)
                        ->orWhereColumn(
                            'current_stock',
                            '>',
                            'minimum_stock'
                        );
                });
            }
        }

        if ($request->filled('year')) {
            $query->whereYear(
                'created_at',
                $request->year
            );
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where(
                        'asset_code',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'asset_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'model',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'status',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'description',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'item_type',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'category',
                        fn ($relation) => $relation->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                    )
                    ->orWhereHas(
                        'brand',
                        fn ($relation) => $relation->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                    )
                    ->orWhereHas(
                        'supplier',
                        fn ($relation) => $relation->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                    )
                    ->orWhereHas(
                        'location',
                        fn ($relation) => $relation->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                    )
                    ->orWhereHas(
                        'warehouse',
                        fn ($relation) => $relation
                            ->where(
                                'warehouse_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'warehouse_code',
                                'like',
                                "%{$search}%"
                            )
                    )
                    ->orWhereHas(
                        'rack',
                        fn ($relation) => $relation
                            ->where(
                                'rack_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'rack_code',
                                'like',
                                "%{$search}%"
                            )
                    )
                    ->orWhereHas(
                        'bin',
                        fn ($relation) => $relation
                            ->where(
                                'bin_name',
                                'like',
                                "%{$search}%"
                            )
                            ->orWhere(
                                'bin_code',
                                'like',
                                "%{$search}%"
                            )
                    );
            });
        }
    }


    private function syncLocations(Asset $asset, array $validated): void
    {
        $ids = collect($validated['location_ids'])->unique();
        $existing = $asset->locationStocks()->get()->keyBy('location_id');
        $removed = $existing->keys()->diff($ids);

        foreach ($removed as $locationId) {
            $stock = $existing->get($locationId);
            if ($stock && ($stock->reserved_quantity > 0 || $stock->borrowed_quantity > 0)) {
                $name = Location::find($locationId)?->name ?? "ID {$locationId}";
                throw ValidationException::withMessages([
                    'location_ids' => "Lokasi {$name} tidak dapat dihapus karena masih memiliki stok reserved atau borrowed.",
                ]);
            }
        }

        foreach ($ids as $locationId) {
            $stock = $existing->get((int) $locationId);
            $newQuantity = (int) ($validated['allocation_quantities'][$locationId] ?? 0);
            $committed = (int) ($stock?->reserved_quantity ?? 0) + (int) ($stock?->borrowed_quantity ?? 0);
            if ($newQuantity < $committed) {
                $name = Location::find($locationId)?->name ?? "ID {$locationId}";
                throw ValidationException::withMessages([
                    "allocation_quantities.{$locationId}" =>
                        "Quantity lokasi {$name} tidak boleh kurang dari {$committed} unit reserved/borrowed.",
                ]);
            }
        }

        $asset->locations()->sync($ids->mapWithKeys(function ($id) use ($validated, $existing) {
            $old = $existing->get((int) $id);
            return [$id => [
                'is_primary' => (int) $id === (int) $validated['location_id'],
                'quantity' => (int) ($validated['allocation_quantities'][$id] ?? 0),
                'reserved_quantity' => (int) ($old?->reserved_quantity ?? 0),
                'borrowed_quantity' => (int) ($old?->borrowed_quantity ?? 0),
                'minimum_stock' => $old?->minimum_stock,
            ]];
        })->all());
    }

    private function safeOriginalName(string $name): string
    {
        return mb_substr(preg_replace('/[^A-Za-z0-9._ -]/u', '_', basename($name)) ?: 'reference', 0, 200);
    }

    private function storeItemDocuments(Request $request, array &$data, array $types): void
    {
        foreach ($types as $type) {
            if (! $request->hasFile("{$type}_file")) continue;
            $file = $request->file("{$type}_file");
            $data["{$type}_file_path"] = $file->store('asset-documents', 'public');
            $data["{$type}_file_original_name"] = $this->safeOriginalName($file->getClientOriginalName());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    private function getAssetYears()
    {
        $yearExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y', created_at)"
            : 'YEAR(created_at)';

        return Asset::query()
            ->selectRaw("{$yearExpression} as year")
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');
    }

    private function getStockStatus(Asset $asset): string
    {
        $currentStock = (int) $asset->current_stock;
        $minimumStock = (int) $asset->minimum_stock;

        if ($currentStock <= 0) {
            return 'Out of Stock';
        }

        if (
            $minimumStock > 0 &&
            $currentStock <= $minimumStock
        ) {
            return 'Low Stock';
        }

        return 'Available';
    }

    private function nullableTrim(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function generateItemCode(): string
    {
        do {
            $code = 'WH-'
                . now()->format('Ymd')
                . '-'
                . str_pad(
                    random_int(1, 9999),
                    4,
                    '0',
                    STR_PAD_LEFT
                );
        } while (
            Asset::query()
                ->where('asset_code', $code)
                ->exists()
        );

        return $code;
    }

    private function generateMovementNumber(
        string $prefix
    ): string {
        do {
            $number = $prefix
                . '-'
                . now()->format('YmdHis')
                . '-'
                . str_pad(
                    random_int(1, 9999),
                    4,
                    '0',
                    STR_PAD_LEFT
                );
        } while (
            StockMovement::query()
                ->where('movement_number', $number)
                ->exists()
        );

        return $number;
    }
}
