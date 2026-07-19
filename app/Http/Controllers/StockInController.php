<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\StockMovement;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
            ->with([
                'asset.category',
                'asset.unit',
                'supplier',
                'location',
                'warehouse',
                'rack',
                'bin',
                'creator',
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
            ->with([
                'category',
                'unit',
                'location',
                'warehouse',
                'rack',
                'bin',
            ])
            ->orderBy('asset_name')
            ->get();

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

        $stockMovement = DB::transaction(function () use ($validated) {
            $asset = Asset::query()
                ->lockForUpdate()
                ->findOrFail($validated['asset_id']);

            $quantity = (int) $validated['quantity'];
            $stockBefore = (int) ($asset->current_stock ?? 0);
            $stockAfter = $stockBefore + $quantity;

            $supplierId = $validated['supplier_id']
                ?? $asset->supplier_id
                ?? null;

            /*
             * Menggunakan assignment langsung supaya tidak terganggu
             * apabila current_stock belum dimasukkan ke $fillable.
             */
            $asset->current_stock = $stockAfter;

            if ($supplierId !== null) {
                $asset->supplier_id = $supplierId;
            }

            $asset->save();

            return StockMovement::create([
                'movement_number' => $this->generateMovementNumber(),

                'asset_id' => $asset->id,

                'movement_type' => 'stock_in',

                'quantity' => $quantity,

                'stock_before' => $stockBefore,

                'stock_after' => $stockAfter,

                'location_id' => $asset->location_id,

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
        }, 3);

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