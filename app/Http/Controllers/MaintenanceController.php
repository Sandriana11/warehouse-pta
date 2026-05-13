<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with(['asset', 'vendor', 'handler'])
            ->latest()
            ->get();

        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $assets = Asset::all();
        $vendors = Vendor::where('is_active', true)->get();
        $users = User::all();

        return view('maintenances.create', compact('assets', 'vendors', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'handled_by' => 'nullable|exists:users,id',
            'maintenance_date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:preventive,corrective,inspection,repair',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        Maintenance::create($request->only([
            'asset_id',
            'vendor_id',
            'handled_by',
            'maintenance_date',
            'title',
            'description',
            'type',
            'status',
            'cost',
            'notes',
        ]));

        return redirect()
            ->route('maintenances.index')
            ->with('success', 'Maintenance record created successfully.');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load(['asset', 'vendor', 'handler']);

        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        $assets = Asset::all();
        $vendors = Vendor::where('is_active', true)->get();
        $users = User::all();

        return view('maintenances.edit', compact('maintenance', 'assets', 'vendors', 'users'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'handled_by' => 'nullable|exists:users,id',
            'maintenance_date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:preventive,corrective,inspection,repair',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'cost' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $maintenance->update($request->only([
            'asset_id',
            'vendor_id',
            'handled_by',
            'maintenance_date',
            'title',
            'description',
            'type',
            'status',
            'cost',
            'notes',
        ]));

        return redirect()
            ->route('maintenances.index')
            ->with('success', 'Maintenance record updated successfully.');
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()
            ->route('maintenances.index')
            ->with('success', 'Maintenance record deleted successfully.');
    }
}