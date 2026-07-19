<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RackController extends Controller
{
    public function index()
    {
        $racks = Rack::with('warehouse')
            ->withCount('bins')
            ->latest()
            ->paginate(10);

        return view('master-data.racks.index', compact('racks'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)
            ->orderBy('warehouse_name')
            ->get();

        return view('master-data.racks.create', compact('warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => [
                'required',
                'integer',
                'exists:warehouses,id',
            ],
            'rack_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('racks', 'rack_code')
                    ->where(
                        fn ($query) => $query->where(
                            'warehouse_id',
                            $request->warehouse_id
                        )
                    ),
            ],
            'rack_name' => [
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
        ]);

        Rack::create([
            'warehouse_id' => $validated['warehouse_id'],
            'rack_code' => strtoupper(trim($validated['rack_code'])),
            'rack_name' => trim($validated['rack_name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack created successfully.');
    }

    public function show(Rack $rack)
    {
        $rack->load([
            'warehouse',
            'bins' => fn ($query) => $query->orderBy('bin_name'),
        ]);

        return view('master-data.racks.show', compact('rack'));
    }

    public function edit(Rack $rack)
    {
        $warehouses = Warehouse::where('is_active', true)
            ->orWhere('id', $rack->warehouse_id)
            ->orderBy('warehouse_name')
            ->get();

        return view(
            'master-data.racks.edit',
            compact('rack', 'warehouses')
        );
    }

    public function update(Request $request, Rack $rack)
    {
        $validated = $request->validate([
            'warehouse_id' => [
                'required',
                'integer',
                'exists:warehouses,id',
            ],
            'rack_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('racks', 'rack_code')
                    ->where(
                        fn ($query) => $query->where(
                            'warehouse_id',
                            $request->warehouse_id
                        )
                    )
                    ->ignore($rack->id),
            ],
            'rack_name' => [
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
        ]);

        $rack->update([
            'warehouse_id' => $validated['warehouse_id'],
            'rack_code' => strtoupper(trim($validated['rack_code'])),
            'rack_name' => trim($validated['rack_name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack updated successfully.');
    }

    public function destroy(Rack $rack)
    {
        if ($rack->bins()->exists()) {
            return redirect()
                ->route('racks.index')
                ->with(
                    'error',
                    'Rack cannot be deleted because it still has bin data.'
                );
        }

        if ($rack->assets()->exists()) {
            return redirect()
                ->route('racks.index')
                ->with(
                    'error',
                    'Rack cannot be deleted because it is already used by an item.'
                );
        }

        $rack->delete();

        return redirect()
            ->route('racks.index')
            ->with('success', 'Rack deleted successfully.');
    }

    public function getByWarehouse(Warehouse $warehouse)
    {
        $racks = $warehouse->racks()
            ->where('is_active', true)
            ->orderBy('rack_name')
            ->get([
                'id',
                'rack_code',
                'rack_name',
            ]);

        return response()->json($racks);
    }
}