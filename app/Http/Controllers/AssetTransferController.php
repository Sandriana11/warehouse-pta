<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransfer;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetTransferController extends Controller
{
    public function index()
    {
        $transfers = AssetTransfer::with([
            'asset',
            'fromUser',
            'toUser',
            'fromDepartment',
            'toDepartment',
            'fromLocation',
            'toLocation',
            'creator',
        ])->latest()->get();

        return view('asset_transfers.index', compact('transfers'));
    }

    public function create()
    {
        $assets = Asset::with(['assignedUser', 'department', 'location'])->get();
        $users = User::all();
        $departments = Department::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();

        return view('asset_transfers.create', compact(
            'assets',
            'users',
            'departments',
            'locations'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'to_user_id' => 'nullable|exists:users,id',
            'to_department_id' => 'nullable|exists:departments,id',
            'to_location_id' => 'nullable|exists:locations,id',
            'transfer_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $asset = Asset::findOrFail($request->asset_id);

        AssetTransfer::create([
            'asset_id' => $asset->id,

            'from_user_id' => $asset->assigned_user_id,
            'to_user_id' => $request->to_user_id,

            'from_department_id' => $asset->department_id,
            'to_department_id' => $request->to_department_id,

            'from_location_id' => $asset->location_id,
            'to_location_id' => $request->to_location_id,

            'transfer_date' => $request->transfer_date,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        $asset->update([
            'assigned_user_id' => $request->to_user_id,
            'department_id' => $request->to_department_id,
            'location_id' => $request->to_location_id,
        ]);

        return redirect()
            ->route('asset-transfers.index')
            ->with('success', 'Asset transfer created successfully.');
    }

    public function show(AssetTransfer $assetTransfer)
    {
        $assetTransfer->load([
            'asset',
            'fromUser',
            'toUser',
            'fromDepartment',
            'toDepartment',
            'fromLocation',
            'toLocation',
            'creator',
        ]);

        return view('asset_transfers.show', compact('assetTransfer'));
    }

    public function destroy(AssetTransfer $assetTransfer)
    {
        $assetTransfer->delete();

        return redirect()
            ->route('asset-transfers.index')
            ->with('success', 'Asset transfer deleted successfully.');
    }
}