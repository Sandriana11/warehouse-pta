<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransfer;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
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
        $users = User::orderBy('name')->get();
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $locations = Location::where('is_active', true)->orderBy('name')->get();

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

    public function exportPdf()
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

        $pdf = Pdf::loadView('asset_transfers.export', compact('transfers'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-asset-transfer-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel()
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

        $filename = 'laporan-asset-transfer-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        return response()->stream(function () use ($transfers) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'No',
                'No Inventaris',
                'Nama Barang',
                'Serial Number',
                'Dari User',
                'Ke User',
                'Dari Department',
                'Ke Department',
                'Dari Lokasi',
                'Ke Lokasi',
                'Tanggal Transfer',
                'Dibuat Oleh',
                'Keterangan',
            ]);

            foreach ($transfers as $index => $transfer) {
                fputcsv($file, [
                    $index + 1,
                    $transfer->asset->asset_code ?? '-',
                    $transfer->asset->asset_name ?? '-',
                    $transfer->asset->serial_number ?? '-',
                    $transfer->fromUser->name ?? '-',
                    $transfer->toUser->name ?? '-',
                    $transfer->fromDepartment->name ?? '-',
                    $transfer->toDepartment->name ?? '-',
                    $transfer->fromLocation->name ?? '-',
                    $transfer->toLocation->name ?? '-',
                    !empty($transfer->transfer_date)
                        ? date('d M Y', strtotime($transfer->transfer_date))
                        : optional($transfer->created_at)->format('d M Y'),
                    $transfer->creator->name ?? '-',
                    $transfer->notes ?? '-',
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }

    public function destroy(AssetTransfer $assetTransfer)
    {
        $assetTransfer->delete();

        return redirect()
            ->route('asset-transfers.index')
            ->with('success', 'Asset transfer deleted successfully.');
    }
}