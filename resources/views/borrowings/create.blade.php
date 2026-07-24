@extends('layouts.app')

@section('title', 'Borrowing Catalogue')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Borrowing Catalogue</h2>
        <p class="text-muted mb-0">Browse borrowable stock without exposing internal purchasing data.</p>
    </div>
    <a href="{{ route('borrowings.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6"><label class="form-label">Search item</label><input name="search" value="{{ request('search') }}" class="form-control"></div>
            <div class="col-md-4">
                <label class="form-label">Location scope</label>
                <select name="location_scope" class="form-select">
                    <option value="mine" @selected($mode === 'mine')>My Locations</option>
                    <option value="other" @selected($mode === 'other')>Other Locations</option>
                    <option value="all" @selected($mode === 'all')>All Borrowable Locations</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf
            <div class="table-responsive mb-4">
                <table class="table table-hover align-middle">
                    <thead><tr><th></th><th>Item</th><th>Category</th><th>Source Location</th><th>Available</th></tr></thead>
                    <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td><input required type="radio" name="stock_selection" value="{{ $stock->asset_id }}:{{ $stock->location_id }}" data-asset="{{ $stock->asset_id }}" data-location="{{ $stock->location_id }}"></td>
                            <td>{{ $stock->asset->asset_name }}<div class="small text-muted">{{ $stock->asset->asset_code }}</div></td>
                            <td>{{ $stock->asset->category->name ?? '-' }}</td>
                            <td>{{ $stock->location->name ?? '-' }}</td>
                            <td>{{ $stock->available_quantity }} {{ $stock->asset->unit->code ?? '' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No borrowable stock found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $stocks->links() }}

            <input type="hidden" name="asset_id" id="asset_id" value="{{ old('asset_id') }}">
            <input type="hidden" name="source_location_id" id="source_location_id" value="{{ old('source_location_id') }}">
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Borrower Location</label><select required name="borrower_location_id" class="form-select">@foreach($borrowerLocations as $location)<option value="{{ $location->id }}" @selected((string) old('borrower_location_id', $primaryLocationId) === (string) $location->id)>{{ $location->name }}</option>@endforeach</select></div>
                <div class="col-md-2 mb-3"><label class="form-label">Quantity</label><input required type="number" min="1" step="1" name="quantity" value="{{ old('quantity', 1) }}" class="form-control"></div>
                <div class="col-md-3 mb-3"><label class="form-label">Borrow Date</label><input required type="date" name="borrow_date" value="{{ old('borrow_date', now()->toDateString()) }}" class="form-control"></div>
                <div class="col-md-3 mb-3"><label class="form-label">Expected Return</label><input required type="date" name="expected_return_date" value="{{ old('expected_return_date') }}" class="form-control"></div>
                <div class="col-12 mb-3"><label class="form-label">Purpose</label><textarea required name="purpose" class="form-control" rows="3">{{ old('purpose') }}</textarea></div>
                <div class="col-12 mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
            </div>
            <button class="btn btn-primary" @disabled($stocks->isEmpty())><i class="bi bi-send"></i> Request Borrowing</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[name="stock_selection"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            document.getElementById('asset_id').value = radio.dataset.asset;
            document.getElementById('source_location_id').value = radio.dataset.location;
        });
    });
});
</script>
@endpush
