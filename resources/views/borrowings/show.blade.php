@extends('layouts.app')

@section('title', 'Borrowing Detail')

@section('content')

@php
    $isAdminRole = in_array(auth()->user()->role, ['super_admin', 'admin', 'it_support']);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Borrowing Detail</h2>
        <p class="text-muted mb-0">{{ $borrowing->borrowing_code ?? '-' }}</p>
    </div>

    <a href="{{ route('borrowings.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="dashboard-card mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Data Peminjam</h5>
            <p class="text-muted mb-0 small">Informasi user yang mengajukan peminjaman asset.</p>
        </div>

        @switch($borrowing->status)
            @case('pending')
                <span class="badge bg-warning text-dark px-3 py-2">Pending</span>
                @break

            @case('approved')
                <span class="badge bg-info text-dark px-3 py-2">Approved</span>
                @break

            @case('borrowed')
                <span class="badge bg-primary px-3 py-2">Borrowed</span>
                @break

            @case('returned')
                <span class="badge bg-success px-3 py-2">Returned</span>
                @break

            @case('rejected')
                <span class="badge bg-danger px-3 py-2">Rejected</span>
                @break

            @default
                <span class="badge bg-secondary px-3 py-2">
                    {{ ucfirst($borrowing->status ?? '-') }}
                </span>
        @endswitch
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control" value="{{ $borrowing->user->name ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Department</label>
            <input type="text" class="form-control" value="{{ $borrowing->user->department->name ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Jabatan</label>
            <input type="text" class="form-control" value="{{ $borrowing->user->jobTitle->name ?? '-' }}" readonly>
        </div>
    </div>
</div>

<div class="dashboard-card mb-4">
    <h5 class="fw-bold mb-3">Detail Asset</h5>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Asset Name</label>
            <input type="text" class="form-control" value="{{ $borrowing->asset->asset_name ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Asset Code</label>
            <input type="text" class="form-control" value="{{ $borrowing->asset->asset_code ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Brand</label>
            <input type="text" class="form-control" value="{{ $borrowing->asset->brand->name ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Serial Number</label>
            <input type="text" class="form-control" value="{{ $borrowing->asset->serial_number ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Source Location</label>
            <input type="text" class="form-control" value="{{ $borrowing->sourceLocation->name ?? $borrowing->location->name ?? '-' }}" readonly>
        </div>

        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Borrower Location</label><input type="text" class="form-control" value="{{ $borrowing->borrowerLocation->name ?? '-' }}" readonly></div>
        <div class="col-md-4 mb-3"><label class="form-label fw-semibold">Requested Quantity</label><input type="text" class="form-control" value="{{ $borrowing->quantity }}" readonly></div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Condition</label>
            <input type="text"
                   class="form-control"
                   value="{{ ucfirst(str_replace('_', ' ', $borrowing->asset->condition ?? '-')) }}"
                   readonly>
        </div>
    </div>
</div>

<div class="dashboard-card">
    <h5 class="fw-bold mb-3">Informasi Peminjaman</h5>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Tanggal Pinjam</label>
            <input type="text"
                   class="form-control"
                   value="{{ $borrowing->borrow_date ? \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') : '-' }}"
                   readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Tanggal Kembali</label>
            <input type="text"
                   class="form-control"
                   value="{{ $borrowing->return_date ? \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') : '-' }}"
                   readonly>
        </div>

        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Status</label>
            <input type="text"
                   class="form-control"
                   value="{{ strtoupper($borrowing->status ?? '-') }}"
                   readonly>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Tujuan Pinjam</label>
        <textarea class="form-control" rows="3" readonly>{{ $borrowing->purpose ?? '-' }}</textarea>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Notes</label>
        <textarea class="form-control" rows="3" readonly>{{ $borrowing->notes ?? '-' }}</textarea>
    </div>

    @if($borrowing->status === 'returned' || $borrowing->returned_at)
        <hr>

        <h5 class="fw-bold mb-3">Informasi Pengembalian</h5>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Returned By</label>
                <input type="text" class="form-control" value="{{ $borrowing->returner->name ?? '-' }}" readonly>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Returned At</label>
                <input type="text"
                       class="form-control"
                       value="{{ $borrowing->returned_at ? \Carbon\Carbon::parse($borrowing->returned_at)->format('d M Y H:i') : '-' }}"
                       readonly>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Return Condition</label>
                <input type="text"
                       class="form-control"
                       value="{{ ucfirst(str_replace('_', ' ', $borrowing->return_condition ?? '-')) }}"
                       readonly>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Return Notes</label>
            <textarea class="form-control" rows="3" readonly>{{ $borrowing->return_notes ?? '-' }}</textarea>
        </div>
    @endif

    <div class="d-flex gap-2 flex-wrap">

        @if($isAdminRole && $borrowing->status === 'pending')

            <form action="{{ route('borrowings.approve', $borrowing) }}"
                  method="POST"
                  onsubmit="return confirm('Approve peminjaman asset ini?')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Approve
                </button>
            </form>

            <form action="{{ route('borrowings.reject', $borrowing) }}"
                  method="POST"
                  onsubmit="return confirm('Reject peminjaman asset ini?')">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-x-circle"></i> Reject
                </button>
            </form>

        @endif

        @if($isAdminRole && $borrowing->status === 'borrowed')

            <a href="{{ route('borrowings.return-form', $borrowing) }}" class="btn btn-warning">
                <i class="bi bi-arrow-return-left"></i> Return Asset
            </a>

        @endif

        @if($isAdminRole && $borrowing->status !== 'borrowed')

            <form action="{{ route('borrowings.destroy', $borrowing) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus data peminjaman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>

        @endif

    </div>
</div>

@endsection
