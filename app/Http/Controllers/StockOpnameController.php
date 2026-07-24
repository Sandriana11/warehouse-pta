<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\StockMovement;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $stockOpnames = StockOpname::accessibleBy($request->user())->with(['asset', 'checker', 'location'])
            ->latest()
            ->paginate(15)->withQueryString();

        return view('stock_opnames.index', compact('stockOpnames'));
    }

    public function create()
    {
        $assets = Asset::accessibleBy(auth()->user())->with(['category', 'brand', 'locations'])->get();
        if (!auth()->user()->hasGlobalLocationAccess()) {
            $allowed = auth()->user()->accessibleLocationIds();
            $assets->each(fn ($asset) =>
                $asset->setRelation('locations', $asset->locations->whereIn('id', $allowed)->values())
            );
        }

        return view('stock_opnames.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id', 'location_id' => 'required|exists:locations,id',
            'actual_quantity' => 'required|integer|min:0|max:1000000',
            'opname_date' => 'required|date',
            'physical_status' => 'required|in:found,missing,damaged',
            'condition_status' => 'required|in:good,minor_issue,damaged',
            'notes' => 'nullable|string',
        ]);

        abort_unless($request->user()->hasGlobalLocationAccess()
            || in_array((int) $request->location_id, $request->user()->accessibleLocationIds(), true), 403);
        DB::transaction(function () use ($request) {
            $asset = Asset::accessibleBy($request->user())->lockForUpdate()->findOrFail($request->asset_id);
            $stock = AssetLocation::query()->where('asset_id', $asset->id)
                ->where('location_id', $request->location_id)->lockForUpdate()->firstOrFail();
            $expected = (int) $stock->quantity;
            $actual = (int) $request->actual_quantity;
            $difference = $actual - $expected;

            StockOpname::create([
                'asset_id' => $asset->id, 'location_id' => $stock->location_id,
                'expected_quantity' => $expected, 'actual_quantity' => $actual,
                'quantity_difference' => $difference, 'checked_by' => Auth::id(),
                'opname_date' => $request->opname_date, 'physical_status' => $request->physical_status,
                'condition_status' => $request->condition_status, 'notes' => $request->notes,
            ]);
            $stock->update(['quantity' => $actual]);
            $asset->syncTotalStock();

            if ($difference !== 0) {
                StockMovement::create([
                    'movement_number' => 'OPN-'.now()->format('YmdHis').'-'.random_int(100, 999),
                    'asset_id' => $asset->id, 'movement_type' => 'adjustment',
                    'quantity' => abs($difference), 'stock_before' => $expected, 'stock_after' => $actual,
                    'location_id' => $stock->location_id, 'movement_date' => $request->opname_date,
                    'purpose' => 'Stock opname adjustment', 'notes' => $request->notes,
                    'created_by' => Auth::id(),
                ]);
            }
        }, 3);

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname saved successfully.');
    }

    public function show(StockOpname $stockOpname)
    {
        abort_unless($stockOpname->isAccessibleBy(request()->user()), 403);
        $stockOpname->load(['asset', 'checker']);

        return view('stock_opnames.show', compact('stockOpname'));
    }

    public function destroy(StockOpname $stockOpname)
    {
        abort_unless($stockOpname->isAccessibleBy(request()->user()), 403);
        $stockOpname->delete();

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname deleted successfully.');
    }
}
