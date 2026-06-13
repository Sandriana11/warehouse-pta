@extends('layouts.app')

@section('title', 'Return Asset')

@section('content')

@php
    $isAdminRole = in_array(auth()->user()->role, ['super_admin', 'admin', 'it_support']);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Return Asset</h2>
        <p class="text-muted mb-0">
            Confirm asset return and condition check
        </p>
    </div>

    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if(!$isAdminRole)
    <div class="alert alert-danger">
        You are not authorized to return this asset.
    </div>
@else

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>There are some errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($borrowing->status !== 'borrowed')
    <div class="alert alert-warning">
        Asset ini belum berstatus <strong>Borrowed</strong>, sehingga tidak bisa diproses return.
    </div>
@endif

<div class="row">

    <div class="col-md-5 mb-4">
        <div class="dashboard-card h-100">

            <h5 class="fw-bold mb-3">Borrowing Information</h5>

            <div class="mb-3">
                <label class="form-label fw-semibold">Borrowing Code</label>
                <input type="text" class="form-control" value="{{ $borrowing->borrowing_code ?? '-' }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Borrower</label>
                <input type="text" class="form-control" value="{{ $borrowing->user->name ?? '-' }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Department</label>
                <input type="text" class="form-control" value="{{ $borrowing->user->department->name ?? '-' }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Borrow Date</label>
                <input type="text"
                       class="form-control"
                       value="{{ $borrowing->borrow_date ? \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') : '-' }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Return Plan Date</label>
                <input type="text"
                       class="form-control"
                       value="{{ $borrowing->return_date ? \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') : '-' }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Purpose</label>
                <textarea class="form-control" rows="3" readonly>{{ $borrowing->purpose ?? '-' }}</textarea>
            </div>

        </div>
    </div>

    <div class="col-md-7 mb-4">
        <div class="dashboard-card h-100">

            <h5 class="fw-bold mb-3">Asset Information</h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Asset Name</label>
                    <input type="text" class="form-control" value="{{ $borrowing->asset->asset_name ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Asset Code</label>
                    <input type="text" class="form-control" value="{{ $borrowing->asset->asset_code ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Brand</label>
                    <input type="text" class="form-control" value="{{ $borrowing->asset->brand->name ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Serial Number</label>
                    <input type="text" class="form-control" value="{{ $borrowing->asset->serial_number ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Current Asset Status</label>
                    <input type="text"
                           class="form-control"
                           value="{{ ucfirst(str_replace('_', ' ', $borrowing->asset->status ?? '-')) }}"
                           readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Current Condition</label>
                    <input type="text"
                           class="form-control"
                           value="{{ ucfirst(str_replace('_', ' ', $borrowing->asset->condition ?? '-')) }}"
                           readonly>
                </div>

            </div>

            <hr class="my-4">

            <form action="{{ route('borrowings.return', $borrowing) }}"
                  method="POST"
                  onsubmit="return confirm('Konfirmasi asset sudah dikembalikan?')">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Return Condition</label>
                    <select name="return_condition"
                            class="form-select @error('return_condition') is-invalid @enderror"
                            {{ $borrowing->status !== 'borrowed' ? 'disabled' : 'required' }}>
                        <option value="">Select Return Condition</option>

                        <option value="good" {{ old('return_condition') == 'good' ? 'selected' : '' }}>
                            Good
                        </option>

                        <option value="minor_issue" {{ old('return_condition') == 'minor_issue' ? 'selected' : '' }}>
                            Minor Issue
                        </option>

                        <option value="damaged" {{ old('return_condition') == 'damaged' ? 'selected' : '' }}>
                            Damaged
                        </option>
                    </select>

                    @error('return_condition')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Return Notes</label>
                    <textarea name="return_notes"
                              class="form-control @error('return_notes') is-invalid @enderror"
                              rows="4"
                              {{ $borrowing->status !== 'borrowed' ? 'disabled' : '' }}
                              placeholder="Example: Asset returned in good condition, charger complete, no physical damage.">{{ old('return_notes') }}</textarea>

                    @error('return_notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-warning"
                            {{ $borrowing->status !== 'borrowed' ? 'disabled' : '' }}>
                        <i class="bi bi-arrow-return-left"></i>
                        Confirm Return
                    </button>

                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-light">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endif

@endsection