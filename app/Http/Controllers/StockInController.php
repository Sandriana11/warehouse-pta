<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\StockMovement;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Support\UploadValidation;

class StockInController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STOCK IN LIST
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = StockMovement::query()
            ->accessibleBy($request->user())
            ->with([
                'asset.category',
                'asset.unit',
                'supplier',
                'location',
                'warehouse',
                'rack',
                'bin',
                'creator',
                'documents',
            ])
            ->where('movement_type', 'stock_in');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($subQuery) use ($search) {
                $subQuery
                    ->where('movement_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('asset', function ($assetQuery) use ($search) {
                        $assetQuery
                            ->where('asset_code', 'like', "%{$search}%")
                            ->orWhere('asset_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                        $supplierQuery
                            ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'movement_date',
                '>=',
                $request->input('date_from')
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'movement_date',
                '<=',
                $request->input('date_to')
            );
        }

        $stockIns = $query
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('stock-ins.index', compact('stockIns'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE STOCK IN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $assets = Asset::query()
            ->accessibleBy(auth()->user())
            ->with([
                'category',
                'unit',
                'location', 'locations',
                'warehouse',
                'rack',
                'bin',
            ])
            ->orderBy('asset_name')
            ->get();
        if (!auth()->user()->hasGlobalLocationAccess()) {
            $allowed = auth()->user()->accessibleLocationIds();
            $assets->each(fn ($asset) =>
                $asset->setRelation('locations', $asset->locations->whereIn('id', $allowed)->values())
            );
        }

        $suppliers = Vendor::query()
            ->when(
                Schema::hasColumn('vendors', 'is_active'),
                function ($query) {
                    $query->where('is_active', true);
                }
            )
            ->orderBy('name')
            ->get();

        return view('stock-ins.create', compact(
            'assets',
            'suppliers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE STOCK IN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'asset_id' => [
                    'required',
                    'integer',
                    'exists:assets,id',
                ],
                'location_id' => ['required', 'integer', 'exists:locations,id'],

                'quantity' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:1000000',
                ],

                'supplier_id' => [
                    'nullable',
                    'integer',
                    'exists:vendors,id',
                ],

                'reference_number' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                'movement_date' => [
                    'required',
                    'date',
                ],

                'purpose' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'notes' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],
                'po_file' => UploadValidation::purchaseDocument(),
                'do_file' => UploadValidation::purchaseDocument(),
            ],
            [
                'asset_id.required' =>
                    'Item wajib dipilih.',

                'asset_id.integer' =>
                    'Item yang dipilih tidak valid.',

                'asset_id.exists' =>
                    'Item yang dipilih tidak ditemukan.',

                'quantity.required' =>
                    'Quantity wajib diisi.',

                'quantity.integer' =>
                    'Quantity harus berupa angka bulat.',

                'quantity.min' =>
                    'Quantity minimal 1.',

                'quantity.max' =>
                    'Quantity maksimal 1.000.000.',

                'supplier_id.exists' =>
                    'Supplier yang dipilih tidak ditemukan.',

                'movement_date.required' =>
                    'Tanggal penerimaan wajib diisi.',

                'movement_date.date' =>
                    'Format tanggal penerimaan tidak valid.',
            ]
        );

        $storedFiles = [];
        try {
        $stockMovement = DB::transaction(function () use ($validated, $request, &$storedFiles) {
            abort_unless($request->user()->hasGlobalLocationAccess() || in_array((int) $validated['location_id'], $request->user()->accessibleLocationIds(), true), 403);
            $asset = Asset::query()->lockForUpdate()->findOrFail($validated['asset_id']);
            $locationStock = AssetLocation::query()->lockForUpdate()->firstOrCreate(
                ['asset_id' => $asset->id, 'location_id' => $validated['location_id']],
                ['is_primary' => false, 'quantity' => 0, 'reserved_quantity' => 0, 'borrowed_quantity' => 0]
            );

            $quantity = (int) $validated['quantity'];
            $stockBefore = (int) $locationStock->quantity;
            $stockAfter = $stockBefore + $quantity;

            $supplierId = $validated['supplier_id']
                ?? $asset->supplier_id
                ?? null;

            /*
             * Menggunakan assignment langsung supaya tidak terganggu
             * apabila current_stock belum dimasukkan ke $fillable.
             */
            if ($supplierId !== null) {
                $asset->supplier_id = $supplierId;
            }

            $asset->save();
            $locationStock->update(['quantity' => $stockAfter]);
            $asset->syncTotalStock();

            $movement = StockMovement::create([
                'movement_number' => $this->generateMovementNumber(),

                'asset_id' => $asset->id,

                'movement_type' => 'stock_in',

                'quantity' => $quantity,

                'stock_before' => $stockBefore,

                'stock_after' => $stockAfter,

                'location_id' => $validated['location_id'],

                'warehouse_id' => $asset->warehouse_id,

                'rack_id' => $asset->rack_id,

                'bin_id' => $asset->bin_id,

                'supplier_id' => $supplierId,

                'department_id' => null,

                'reference_number' =>
                    $validated['reference_number'] ?? null,

                'movement_date' =>
                    $validated['movement_date'],

                'purpose' =>
                    $validated['purpose'] ?? 'Stock receipt',

                'notes' =>
                    $validated['notes'] ?? null,

                'created_by' => auth()->id(),
            ]);

            foreach (['po', 'do'] as $type) {
                if ($request->hasFile("{$type}_file")) {
                    $file = $request->file("{$type}_file");
                    $storedFiles[] = $path = $file->store('stock-movement-documents', 'public');
                    $movement->documents()->create([
                        'document_type' => $type, 'file_path' => $path,
                        'original_name' => mb_substr(preg_replace('/[^A-Za-z0-9._ -]/u', '_', basename($file->getClientOriginalName())) ?: 'document', 0, 200),
                        'mime_type' => $file->getMimeType(), 'uploaded_by' => auth()->id(),
                    ]);
                }
            }
            return $movement;
        }, 3);
        } catch (\Throwable $e) {
            foreach ($storedFiles as $path) Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('stock-ins.show', $stockMovement)
            ->with(
                'success',
                'Stock In berhasil disimpan dan stok item sudah bertambah.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW STOCK IN
    |--------------------------------------------------------------------------
    */

    public function show(StockMovement $stockIn)
    {
        abort_unless(
            $stockIn->movement_type === 'stock_in',
            404
        );
        abort_unless($stockIn->isAccessibleBy(request()->user()), 403);

        $stockIn->load([
            'asset.category',
            'asset.brand',
            'asset.unit',
            'supplier',
            'location',
            'warehouse',
            'rack',
            'bin',
            'creator',
            'documents',
        ]);

        return view('stock-ins.show', compact('stockIn'));
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATE MOVEMENT NUMBER
    |--------------------------------------------------------------------------
    */

    private function generateMovementNumber(): string
    {
        do {
            $number = sprintf(
                'SI-%s-%04d',
                now()->format('Ymd'),
                random_int(1, 9999)
            );

            $alreadyExists = StockMovement::query()
                ->where('movement_number', $number)
                ->exists();
        } while ($alreadyExists);

        return $number;
    }
}
