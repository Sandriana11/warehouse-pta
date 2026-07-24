<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockTransferRequest;
use App\Models\Asset;
use App\Models\Location;
use App\Models\StockTransfer;
use App\Services\StockTransferService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetTransferController extends Controller
{
    public function index(Request $request)
    {
        $transfers = $this->filteredQuery($request)
            ->latest('transfer_date')->latest('id')->paginate(15)->withQueryString();
        $assets = Asset::orderBy('asset_name')->get(['id', 'asset_code', 'asset_name']);
        $locations = Location::where('is_active', true)->orderBy('name')->get();

        return view('asset_transfers.index', compact('transfers', 'assets', 'locations'));
    }

    public function create()
    {
        $assets = Asset::with(['unit', 'locations'])->whereHas(
            'locationStocks',
            fn ($q) => $q->whereRaw('quantity - reserved_quantity - borrowed_quantity > 0')
        )->orderBy('asset_name')->get();
        $locations = Location::where('is_active', true)->orderBy('name')->get();

        return view('asset_transfers.create', compact('assets', 'locations'));
    }

    public function store(
        StoreStockTransferRequest $request,
        StockTransferService $service
    ) {
        $data = $request->validated();
        if ($existing = StockTransfer::where('request_token', $data['request_token'])->first()) {
            return redirect()->route('asset-transfers.show', $existing)
                ->with('success', 'This transfer request was already processed.');
        }
        $storedPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $storedPath = $file->store('stock-transfer-attachments', 'public');
            $data += [
                'attachment_path' => $storedPath,
                'attachment_original_name' => mb_substr(
                    preg_replace('/[^A-Za-z0-9._ -]/u', '_', basename($file->getClientOriginalName()))
                        ?: 'attachment',
                    0,
                    200
                ),
                'attachment_mime' => $file->getMimeType(),
                'attachment_size' => $file->getSize(),
            ];
        }

        try {
            $transfer = $service->createTransfer($data, (int) $request->user()->id);
        } catch (\Throwable $exception) {
            if ($storedPath) Storage::disk('public')->delete($storedPath);
            if ($existing = StockTransfer::where('request_token', $data['request_token'])->first()) {
                return redirect()->route('asset-transfers.show', $existing)
                    ->with('success', 'This transfer request was already processed.');
            }
            throw $exception;
        }

        return redirect()->route('asset-transfers.show', $transfer)
            ->with('success', 'Stock transfer completed successfully.');
    }

    public function show(StockTransfer $assetTransfer)
    {
        $assetTransfer->load([
            'asset.category', 'asset.unit', 'fromLocation', 'toLocation',
            'creator', 'completer', 'canceller', 'stockMovements.location',
        ]);

        return view('asset_transfers.show', compact('assetTransfer'));
    }

    public function attachment(StockTransfer $assetTransfer)
    {
        abort_unless($assetTransfer->attachment_path, 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($assetTransfer->attachment_path), 404);
        $mime = $assetTransfer->attachment_mime ?: $disk->mimeType($assetTransfer->attachment_path);
        abort_unless(in_array($mime, ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'], true), 415);
        $name = str_replace(['"', "\r", "\n"], '', basename($assetTransfer->attachment_original_name ?: 'attachment'));

        return $disk->response($assetTransfer->attachment_path, $name, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$name.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $transfers = $this->filteredQuery($request)->latest('transfer_date')->get();
        return Pdf::loadView('asset_transfers.export', compact('transfers'))
            ->setPaper('a4', 'landscape')
            ->download('stock-transfer-report-'.now()->format('Ymd-His').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $transfers = $this->filteredQuery($request)->latest('transfer_date')->get();
        return response()->stream(function () use ($transfers) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, [
                'Transfer Number', 'Date', 'Asset', 'Category', 'From Location',
                'To Location', 'Quantity', 'Status', 'Reason', 'Reference Number',
                'Created By', 'Completed At',
            ]);
            foreach ($transfers as $transfer) {
                fputcsv($file, [
                    $transfer->transfer_number, optional($transfer->transfer_date)->format('Y-m-d'),
                    $transfer->asset->asset_name ?? '-', $transfer->asset->category->name ?? '-',
                    $transfer->fromLocation->name ?? '-', $transfer->toLocation->name ?? '-',
                    $transfer->quantity, $transfer->status, $transfer->reason,
                    $transfer->reference_number, $transfer->creator->name ?? '-',
                    optional($transfer->completed_at)->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=stock-transfer-report-'.now()->format('Ymd-His').'.csv',
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        return StockTransfer::query()->with([
            'asset.category', 'fromLocation', 'toLocation', 'creator', 'completer',
        ])->when($request->search, fn ($q, $search) => $q->where(fn ($q) =>
            $q->where('transfer_number', 'like', "%{$search}%")
                ->orWhere('reference_number', 'like', "%{$search}%")
                ->orWhereHas('asset', fn ($a) => $a->where('asset_name', 'like', "%{$search}%")
                    ->orWhere('asset_code', 'like', "%{$search}%"))))
            ->when($request->asset_id, fn ($q, $id) => $q->where('asset_id', $id))
            ->when($request->from_location_id, fn ($q, $id) => $q->where('from_location_id', $id))
            ->when($request->to_location_id, fn ($q, $id) => $q->where('to_location_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->date_from, fn ($q, $date) => $q->whereDate('transfer_date', '>=', $date))
            ->when($request->date_to, fn ($q, $date) => $q->whereDate('transfer_date', '<=', $date));
    }
}
