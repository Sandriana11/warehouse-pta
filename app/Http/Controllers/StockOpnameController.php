<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return view('stock_opnames.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id', 'location_id' => 'required|exists:locations,id',
            'opname_date' => 'required|date',
            'physical_status' => 'required|in:found,missing,damaged',
            'condition_status' => 'required|in:good,minor_issue,damaged',
            'notes' => 'nullable|string',
        ]);

        $asset = Asset::accessibleBy($request->user())->findOrFail($request->asset_id);
        abort_unless($asset->locations()->whereKey($request->location_id)->exists(), 403);
        StockOpname::create([
            'asset_id' => $request->asset_id,
            'location_id' => $request->location_id,
            'checked_by' => Auth::id(),
            'opname_date' => $request->opname_date,
            'physical_status' => $request->physical_status,
            'condition_status' => $request->condition_status,
            'notes' => $request->notes,
        ]);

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
