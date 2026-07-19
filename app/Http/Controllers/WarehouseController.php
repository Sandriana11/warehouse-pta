<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::query()
            ->with('location')
            ->withCount([
                'racks',
                'assets',
            ])
            ->latest()
            ->paginate(10);

        return view(
            'master-data.warehouses.index',
            compact('warehouses')
        );
    }

    public function create()
    {
        $locations = Location::query()
            ->when(
                Schema::hasColumn('locations', 'is_active'),
                fn ($query) => $query->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        return view(
            'master-data.warehouses.create',
            compact('locations')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules($request),
            $this->validationMessages()
        );

        Warehouse::create([
            'location_id' => $validated['location_id'],
            'warehouse_code' => strtoupper(
                trim($validated['warehouse_code'])
            ),
            'warehouse_name' => trim(
                $validated['warehouse_name']
            ),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('warehouses.index')
            ->with('success', 'Warehouse created successfully.');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load([
            'location',
            'assets.category',
            'assets.unit',
            'racks' => fn ($query) => $query
                ->with([
                    'bins',
                ])
                ->withCount([
                    'bins',
                    'assets',
                ])
                ->orderBy('rack_name'),
        ]);

        return view(
            'master-data.warehouses.show',
            compact('warehouse')
        );
    }

    public function edit(Warehouse $warehouse)
    {
        $locations = Location::query()
            ->when(
                Schema::hasColumn('locations', 'is_active'),
                function ($query) use ($warehouse) {
                    $query->where(function ($subQuery) use ($warehouse) {
                        $subQuery
                            ->where('is_active', true)
                            ->orWhere('id', $warehouse->location_id);
                    });
                }
            )
            ->orderBy('name')
            ->get();

        return view(
            'master-data.warehouses.edit',
            compact('warehouse', 'locations')
        );
    }

    public function update(
        Request $request,
        Warehouse $warehouse
    ) {
        $validated = $request->validate(
            $this->validationRules($request, $warehouse),
            $this->validationMessages()
        );

        $warehouse->update([
            'location_id' => $validated['location_id'],
            'warehouse_code' => strtoupper(
                trim($validated['warehouse_code'])
            ),
            'warehouse_name' => trim(
                $validated['warehouse_name']
            ),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->racks()->exists()) {
            return redirect()
                ->route('warehouses.index')
                ->with(
                    'error',
                    'Warehouse cannot be deleted because it still has rack data.'
                );
        }

        if ($warehouse->assets()->exists()) {
            return redirect()
                ->route('warehouses.index')
                ->with(
                    'error',
                    'Warehouse cannot be deleted because it is already used by an item.'
                );
        }

        $warehouse->delete();

        return redirect()
            ->route('warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }

    public function getByLocation(Location $location)
    {
        $warehouses = $location->warehouses()
            ->where('is_active', true)
            ->orderBy('warehouse_name')
            ->get([
                'id',
                'warehouse_code',
                'warehouse_name',
            ]);

        return response()->json($warehouses);
    }

    private function validationRules(
        Request $request,
        ?Warehouse $warehouse = null
    ): array {
        return [
            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
            ],

            'warehouse_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('warehouses', 'warehouse_code')
                    ->where(
                        fn ($query) => $query->where(
                            'location_id',
                            $request->location_id
                        )
                    )
                    ->ignore($warehouse?->id),
            ],

            'warehouse_name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'location_id.required' =>
                'Location wajib dipilih.',

            'location_id.exists' =>
                'Location yang dipilih tidak valid.',

            'warehouse_code.required' =>
                'Warehouse Code wajib diisi.',

            'warehouse_code.unique' =>
                'Warehouse Code sudah digunakan pada Location tersebut.',

            'warehouse_name.required' =>
                'Warehouse Name wajib diisi.',
        ];
    }
}