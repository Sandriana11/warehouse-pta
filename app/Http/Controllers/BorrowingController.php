<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLocation;
use App\Models\Borrowing;
use App\Models\Location;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    private function isAdminRole(): bool
    {
        return in_array(Auth::user()->role, ['super_admin', 'admin', 'it_support']);
    }

    private function blockedAssetStatuses(): array
    {
        return [
            'borrowed',
            'damaged',
            'lost',
            'disposal',
            'under_maintenance',
        ];
    }

    private function activeBorrowingStatuses(): array
    {
        return [
            'pending',
            'approved',
            'borrowed',
        ];
    }

    public function index()
    {
        $query = Borrowing::accessibleBy(Auth::user())->with([
                'user.department',
                'user.jobTitle',
                'asset.category',
                'asset.brand',
                'asset.location', 'asset.locations',
                'sourceLocation',
                'borrowerLocation',
                'approver',
                'returner',
            ])
            ->latest();

        if (!$this->isAdminRole()) {
            $query->where('user_id', Auth::id());
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $mode = request('location_scope', 'mine');
        $locationIds = Auth::user()->accessibleLocationIds();
        $stocks = AssetLocation::query()
            ->with(['asset.category', 'asset.brand', 'asset.unit', 'location'])
            ->whereHas('asset', fn ($q) => $q->where('item_type', 'borrowable')
                ->whereNotIn('status', $this->blockedAssetStatuses()))
            ->whereRaw('quantity - reserved_quantity - borrowed_quantity > 0')
            ->when(!$this->isAdminRole() && $mode === 'mine', fn ($q) => $q->whereIn('location_id', $locationIds))
            ->when(!$this->isAdminRole() && $mode === 'other', fn ($q) => $q->whereNotIn('location_id', $locationIds))
            ->when(request('search'), fn ($q, $search) => $q->whereHas('asset', fn ($a) =>
                $a->where('asset_name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%")))
            ->orderBy('location_id')->paginate(20)->withQueryString();
        $borrowerLocations = Auth::user()->hasGlobalLocationAccess()
            ? Location::where('is_active', true)->orderBy('name')->get()
            : Auth::user()->locations()->where('is_active', true)->orderBy('name')->get();
        $primaryLocationId = Auth::user()->primaryLocation()->value('locations.id')
            ?? $borrowerLocations->first()?->id;

        return view('borrowings.create', compact('stocks', 'borrowerLocations', 'primaryLocationId', 'mode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'source_location_id' => 'required|exists:locations,id',
            'borrower_location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1|max:1000000',
            'purpose' => 'required|string|max:1000',
            'borrow_date' => 'required|date',
            'expected_return_date' => 'required|date|after_or_equal:borrow_date',
            'notes' => 'nullable|string|max:1000',
        ]);
        abort_unless($request->user()->hasGlobalLocationAccess()
            || in_array((int) $request->borrower_location_id, $request->user()->accessibleLocationIds(), true), 403);

        DB::transaction(function () use ($request) {
            $stock = AssetLocation::query()->where('asset_id', $request->asset_id)
                ->where('location_id', $request->source_location_id)->lockForUpdate()->firstOrFail();
            if ((int) $request->quantity > $stock->available_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Quantity melebihi stok tersedia ({$stock->available_quantity}).",
                ]);
            }

            Borrowing::create([
                'borrowing_code' => 'BRW-'.now()->format('YmdHis').'-'.random_int(100, 999),
                'user_id' => Auth::id(),
                'asset_id' => $stock->asset_id,
                'location_id' => $stock->location_id,
                'source_location_id' => $stock->location_id,
                'borrower_location_id' => $request->borrower_location_id,
                'quantity' => $request->quantity,
                'purpose' => $request->purpose,
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->expected_return_date,
                'expected_return_date' => $request->expected_return_date,
                'notes' => $request->notes,
                'status' => 'pending',
            ]);
        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Request peminjaman berhasil dibuat dan menunggu approval.');
    }

    public function show(Borrowing $borrowing)
    {
        if (!$borrowing->isAccessibleBy(Auth::user())) {
            abort(403, 'Unauthorized access.');
        }

        $borrowing->load([
            'user.department',
            'user.jobTitle',
            'asset.category',
            'asset.brand',
            'asset.location',
            'sourceLocation',
            'borrowerLocation',
            'approver',
            'returner',
        ]);

        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status === 'borrowed') {
            return redirect()
                ->route('borrowings.show', $borrowing)
                ->with('error', 'Data peminjaman aktif tidak bisa diedit.');
        }

        $borrowing->load([
            'user.department',
            'asset.category',
            'asset.brand',
            'asset.location',
        ]);

        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status === 'borrowed') {
            return back()->with('error', 'Data peminjaman aktif tidak bisa diubah.');
        }

        $request->validate([
            'purpose' => 'required|string|max:1000',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $borrowing->update([
            'purpose' => $request->purpose,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('borrowings.show', $borrowing)
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function approve(Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);
            abort_unless($borrowing->status === 'pending', 422, 'Request ini sudah diproses.');
            $stock = AssetLocation::query()->where('asset_id', $borrowing->asset_id)
                ->where('location_id', $borrowing->source_location_id)->lockForUpdate()->firstOrFail();
            if ($borrowing->quantity > $stock->available_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tersedia hanya {$stock->available_quantity} unit.",
                ]);
            }
            $stock->increment('reserved_quantity', $borrowing->quantity);
            $borrowing->update(['status' => 'approved', 'approved_by' => Auth::id(), 'approved_at' => now()]);
        }, 3);

        return back()->with('success', 'Peminjaman berhasil di-approve.');
    }

    public function handover(Borrowing $borrowing)
    {
        abort_unless($this->isAdminRole(), 403);
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);
            abort_unless($borrowing->status === 'approved', 422);
            $stock = AssetLocation::query()->where('asset_id', $borrowing->asset_id)
                ->where('location_id', $borrowing->source_location_id)->lockForUpdate()->firstOrFail();
            abort_unless($stock->reserved_quantity >= $borrowing->quantity, 422);
            $stock->decrement('reserved_quantity', $borrowing->quantity);
            $stock->increment('borrowed_quantity', $borrowing->quantity);
            $borrowing->update(['status' => 'borrowed']);
        }, 3);
        return back()->with('success', 'Barang telah diserahkan kepada peminjam.');
    }

    public function reject(Request $request, Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Request ini sudah diproses.');
        }

        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $borrowing->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function returnForm(Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status !== 'borrowed') {
            return redirect()
                ->route('borrowings.show', $borrowing)
                ->with('error', 'Asset ini belum berstatus borrowed.');
        }

        $borrowing->load([
            'user.department',
            'asset.brand',
            'asset.category',
            'asset.location',
        ]);

        return view('borrowings.return', compact('borrowing'));
    }

    public function returnAsset(Request $request, Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Asset ini belum berstatus borrowed.');
        }

        $request->validate([
            'return_condition' => 'required|in:good,minor_issue,damaged',
            'return_notes' => 'nullable|string|max:1000',
        ]);

        $borrowing->load('asset');

        if (!$borrowing->asset) {
            return back()->with('error', 'Asset tidak ditemukan.');
        }

        DB::transaction(function () use ($borrowing, $request) {
            $borrowing = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);
            $stock = AssetLocation::query()->where('asset_id', $borrowing->asset_id)
                ->where('location_id', $borrowing->source_location_id)->lockForUpdate()->firstOrFail();
            abort_unless($stock->borrowed_quantity >= $borrowing->quantity, 422);
            $stock->decrement('borrowed_quantity', $borrowing->quantity);
            $borrowing->update([
                'status' => 'returned', 'returned_by' => Auth::id(), 'returned_at' => now(),
                'return_condition' => $request->return_condition, 'return_notes' => $request->return_notes,
            ]);
        }, 3);

        return redirect()
            ->route('borrowings.show', $borrowing)
            ->with('success', 'Asset berhasil dikembalikan dan kondisi asset sudah diperbarui.');
    }

    public function destroy(Borrowing $borrowing)
    {
        if (!$this->isAdminRole()) {
            abort(403, 'Unauthorized access.');
        }

        if ($borrowing->status === 'borrowed') {
            return back()->with('error', 'Data peminjaman aktif tidak bisa dihapus.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::query()->lockForUpdate()->findOrFail($borrowing->id);
            if ($borrowing->status === 'approved') {
                $stock = AssetLocation::query()->where('asset_id', $borrowing->asset_id)
                    ->where('location_id', $borrowing->source_location_id)->lockForUpdate()->firstOrFail();
                abort_unless($stock->reserved_quantity >= $borrowing->quantity, 422);
                $stock->decrement('reserved_quantity', $borrowing->quantity);
            }
            $borrowing->delete();
        }, 3);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
