<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\Department;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Support\UploadValidation;

class StockOutController extends Controller
{
    public function index(Request $request)
    {
        $stockOuts = StockMovement::accessibleBy($request->user())->with(['asset.unit', 'department', 'creator', 'documents'])
            ->where('movement_type', 'stock_out')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($q) => $q->where('movement_number', 'like', "%{$s}%")
                ->orWhere('reference_number', 'like', "%{$s}%")->orWhereHas('asset', fn ($a) => $a->where('asset_name', 'like', "%{$s}%")->orWhere('asset_code', 'like', "%{$s}%"))))
            ->when($request->date_from, fn ($q, $date) => $q->whereDate('movement_date', '>=', $date))
            ->when($request->date_to, fn ($q, $date) => $q->whereDate('movement_date', '<=', $date))
            ->latest('movement_date')->latest('id')->paginate(15)->withQueryString();
        return view('stock-outs.index', compact('stockOuts'));
    }

    public function create()
    {
        $assets = Asset::accessibleBy(auth()->user())->with(['unit', 'locations'])->where('current_stock', '>', 0)->orderBy('asset_name')->get();
        if (!auth()->user()->hasGlobalLocationAccess()) {
            $allowed = auth()->user()->accessibleLocationIds();
            $assets->each(fn ($asset) =>
                $asset->setRelation('locations', $asset->locations->whereIn('id', $allowed)
                    ->filter(fn ($location) => ($location->pivot->quantity - $location->pivot->reserved_quantity - $location->pivot->borrowed_quantity) > 0)->values())
            );
            $assets = $assets->filter(fn ($asset) => $asset->locations->isNotEmpty())->values();
        }
        $departments = Department::orderBy('name')->get();
        return view('stock-outs.create', compact('assets', 'departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'], 'location_id' => ['required', 'exists:locations,id'], 'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'department_id' => ['nullable', 'exists:departments,id'], 'reference_number' => ['nullable', 'string', 'max:255'],
            'movement_date' => ['required', 'date'], 'purpose' => ['required', 'string', 'max:1000'], 'notes' => ['nullable', 'string', 'max:5000'],
            'po_file' => UploadValidation::purchaseDocument(),
            'do_file' => UploadValidation::purchaseDocument(),
        ]);
        $stored = [];
        try {
            $movement = DB::transaction(function () use ($request, $data, &$stored) {
                abort_unless($request->user()->hasGlobalLocationAccess() || in_array((int) $data['location_id'], $request->user()->accessibleLocationIds(), true), 403);
                $asset = Asset::accessibleBy($request->user())->lockForUpdate()->findOrFail($data['asset_id']);
                $locationStock = AssetLocation::query()->where('asset_id', $asset->id)
                    ->where('location_id', $data['location_id'])->lockForUpdate()->firstOrFail();
                $before = (int) $locationStock->quantity;
                $available = $locationStock->available_quantity;
                if ((int) $data['quantity'] > $available) {
                    $locationName = $locationStock->location()->value('name') ?? 'selected location';
                    throw ValidationException::withMessages([
                        'quantity' => "Stock tidak mencukupi di lokasi {$locationName}. Tersedia {$available} unit.",
                    ]);
                }
                $after = $before - (int) $data['quantity'];
                $locationStock->update(['quantity' => $after]);
                $asset->syncTotalStock();
                $movement = StockMovement::create(array_merge($data, [
                    'movement_number' => $this->number(), 'movement_type' => 'stock_out', 'stock_before' => $before, 'stock_after' => $after,
                    'location_id' => $data['location_id'], 'warehouse_id' => $asset->warehouse_id, 'rack_id' => $asset->rack_id,
                    'bin_id' => $asset->bin_id, 'supplier_id' => null, 'created_by' => auth()->id(),
                ]));
                foreach (['po', 'do'] as $type) if ($request->hasFile("{$type}_file")) {
                    $file = $request->file("{$type}_file");
                    $stored[] = $path = $file->store('stock-movement-documents', 'public');
                    $movement->documents()->create(['document_type' => $type, 'file_path' => $path,
                        'original_name' => $this->safeName($file->getClientOriginalName()), 'mime_type' => $file->getMimeType(), 'uploaded_by' => auth()->id()]);
                }
                return $movement;
            }, 3);
        } catch (\Throwable $e) { foreach ($stored as $path) Storage::disk('public')->delete($path); throw $e; }
        return redirect()->route('stock-outs.show', $movement)->with('success', 'Stock Out saved successfully.');
    }

    public function show(StockMovement $stockOut)
    {
        abort_unless($stockOut->movement_type === 'stock_out', 404);
        abort_unless($stockOut->isAccessibleBy(request()->user()), 403);
        $stockOut->load(['asset.category', 'asset.unit', 'department', 'location', 'warehouse', 'rack', 'bin', 'creator', 'documents']);
        return view('stock-outs.show', compact('stockOut'));
    }

    private function number(): string { do { $n = 'SO-'.now()->format('Ymd').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT); } while (StockMovement::where('movement_number', $n)->exists()); return $n; }
    private function safeName(string $name): string { return mb_substr(preg_replace('/[^A-Za-z0-9._ -]/u', '_', basename($name)) ?: 'document', 0, 200); }
}
