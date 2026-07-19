<?php

namespace App\Http\Controllers;

use App\Models\Bin;
use App\Models\Rack;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BinController extends Controller
{
    public function index()
    {
        $bins = Bin::with('rack.warehouse')
            ->latest()
            ->paginate(10);

        return view('master-data.bins.index', compact('bins'));
    }

    public function create()
    {
        $racks = Rack::with('warehouse')
            ->where('is_active', true)
            ->orderBy('rack_name')
            ->get();

        return view('master-data.bins.create', compact('racks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rack_id' => [
                'required',
                'integer',
                'exists:racks,id',
            ],
            'bin_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('bins', 'bin_code')
                    ->where(
                        fn ($query) => $query->where(
                            'rack_id',
                            $request->rack_id
                        )
                    ),
            ],
            'bin_name' => [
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

        Bin::create([
            'rack_id' => $validated['rack_id'],
            'bin_code' => strtoupper(trim($validated['bin_code'])),
            'bin_name' => trim($validated['bin_name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('bins.index')
            ->with('success', 'Bin created successfully.');
    }

    public function show(Bin $bin)
    {
        $bin->load([
            'rack.warehouse',
            'assets.category',
            'assets.unit',
        ]);

        return view('master-data.bins.show', compact('bin'));
    }

    public function edit(Bin $bin)
    {
        $racks = Rack::with('warehouse')
            ->where(function ($query) use ($bin) {
                $query->where('is_active', true)
                    ->orWhere('id', $bin->rack_id);
            })
            ->orderBy('rack_name')
            ->get();

        return view(
            'master-data.bins.edit',
            compact('bin', 'racks')
        );
    }

    public function update(Request $request, Bin $bin)
    {
        $validated = $request->validate([
            'rack_id' => [
                'required',
                'integer',
                'exists:racks,id',
            ],
            'bin_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('bins', 'bin_code')
                    ->where(
                        fn ($query) => $query->where(
                            'rack_id',
                            $request->rack_id
                        )
                    )
                    ->ignore($bin->id),
            ],
            'bin_name' => [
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

        $bin->update([
            'rack_id' => $validated['rack_id'],
            'bin_code' => strtoupper(trim($validated['bin_code'])),
            'bin_name' => trim($validated['bin_name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('bins.index')
            ->with('success', 'Bin updated successfully.');
    }

    public function destroy(Bin $bin)
    {
        if ($bin->assets()->exists()) {
            return redirect()
                ->route('bins.index')
                ->with(
                    'error',
                    'Bin cannot be deleted because it is already used by an item.'
                );
        }

        $bin->delete();

        return redirect()
            ->route('bins.index')
            ->with('success', 'Bin deleted successfully.');
    }

    public function getByRack(Rack $rack)
    {
        $bins = $rack->bins()
            ->where('is_active', true)
            ->orderBy('bin_name')
            ->get([
                'id',
                'bin_code',
                'bin_name',
            ]);

        return response()->json($bins);
    }
}