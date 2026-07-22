<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                'approver',
                'returner',
            ])
            ->latest();

        if (!$this->isAdminRole()) {
            $query->where(function ($q) { $q->where('user_id', Auth::id())->orWhereIn('location_id', Auth::user()->accessibleLocationIds()); });
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $activeBorrowedAssetIds = Borrowing::whereIn('status', $this->activeBorrowingStatuses())
            ->pluck('asset_id')
            ->toArray();

        $stockOpnames = StockOpname::accessibleBy(Auth::user())->with([
                'asset.category',
                'asset.brand',
                'asset.department',
                'asset.location',
            ])
            ->where('physical_status', 'found')
            ->where('condition_status', 'good')
            ->whereHas('asset', function ($q) use ($activeBorrowedAssetIds) {
                $q->whereNotIn('status', $this->blockedAssetStatuses())
                  ->whereNotIn('id', $activeBorrowedAssetIds);
            })
            ->latest('opname_date')
            ->get()
            ->unique('asset_id');

        $assets = $stockOpnames
            ->pluck('asset')
            ->filter()
            ->sortBy('asset_name')
            ->values();

        return view('borrowings.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id', 'location_id' => 'required|exists:locations,id',
            'purpose' => 'required|string|max:1000',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $asset = Asset::accessibleBy($request->user())->where('id', $request->asset_id)
            ->whereHas('locations', fn ($q) => $q->whereKey($request->location_id))
            ->whereHas('stockOpnames', function ($q) {
                $q->where('physical_status', 'found')
                  ->where('condition_status', 'good');
            })
            ->whereNotIn('status', $this->blockedAssetStatuses())
            ->first();

        if (!$asset) {
            return back()
                ->withInput()
                ->with('error', 'Asset tidak tersedia, stok kosong, rusak, hilang, disposal, atau sedang maintenance.');
        }

        $activeBorrowing = Borrowing::where('asset_id', $asset->id)
            ->whereIn('status', $this->activeBorrowingStatuses())
            ->exists();

        if ($activeBorrowing) {
            return back()
                ->withInput()
                ->with('error', 'Asset ini sedang dalam proses peminjaman atau sudah dipinjam.');
        }

        Borrowing::create([
            'borrowing_code' => 'BRW-' . now()->format('YmdHis'),
            'user_id' => Auth::id(),
            'asset_id' => $asset->id,
            'location_id' => $request->location_id,
            'purpose' => $request->purpose,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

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

        $borrowing->load('asset');

        if (!$borrowing->asset) {
            return back()->with('error', 'Asset tidak ditemukan.');
        }

        $assetUnavailable = Borrowing::where('asset_id', $borrowing->asset_id)
            ->where('id', '!=', $borrowing->id)
            ->whereIn('status', $this->activeBorrowingStatuses())
            ->exists();

        if ($assetUnavailable) {
            return back()->with('error', 'Asset ini sudah masuk request peminjaman lain atau sedang dipinjam.');
        }

        if (in_array($borrowing->asset->status, $this->blockedAssetStatuses())) {
            return back()->with('error', 'Asset tidak tersedia untuk dipinjam.');
        }

        $borrowing->update([
            'status' => 'borrowed',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $borrowing->asset->update([
            'status' => 'borrowed',
            'assigned_user_id' => $borrowing->user_id,
        ]);

        return back()->with('success', 'Peminjaman berhasil di-approve.');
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

        $borrowing->update([
            'status' => 'returned',
            'returned_by' => Auth::id(),
            'returned_at' => now(),
            'return_condition' => $request->return_condition,
            'return_notes' => $request->return_notes,
        ]);

        $borrowing->asset->update([
            'status' => $request->return_condition === 'damaged' ? 'damaged' : 'active',
            'condition' => $request->return_condition,
            'assigned_user_id' => null,
        ]);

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

        $borrowing->delete();

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
