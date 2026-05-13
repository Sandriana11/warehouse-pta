<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockOpnameController extends Controller
{
    public function index()
    {
        $stockOpnames = StockOpname::with(['asset', 'checker'])
            ->latest()
            ->get();

        return view('stock_opnames.index', compact('stockOpnames'));
    }

    public function create()
    {
        $assets = Asset::with(['category', 'brand', 'location'])->get();

        return view('stock_opnames.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'opname_date' => 'required|date',
            'physical_status' => 'required|in:found,missing,damaged',
            'condition_status' => 'required|in:good,minor_issue,damaged',
            'notes' => 'nullable|string',
        ]);

        StockOpname::create([
            'asset_id' => $request->asset_id,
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
        $stockOpname->load(['asset', 'checker']);

        return view('stock_opnames.show', compact('stockOpname'));
    }

    public function destroy(StockOpname $stockOpname)
    {
        $stockOpname->delete();

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname deleted successfully.');
    }
}