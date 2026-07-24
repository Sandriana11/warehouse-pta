@extends('layouts.app')

@section('title', 'Asset Borrowing')

@section('content')

@php
    $isAdminRole = in_array(auth()->user()->role, ['super_admin', 'admin', 'it_support']);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Asset Borrowing</h2>
        <p class="text-muted mb-0">
            {{ $isAdminRole ? 'Asset borrowing request and tracking' : 'Your asset borrowing request and tracking' }}
        </p>
    </div>

    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Borrowing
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

<div class="card shadow-sm border-0">
    <div class="card-body">

        @if(!$isAdminRole)
            <div class="alert alert-info mb-3">
                <i class="bi bi-info-circle"></i>
                Anda hanya dapat membuat pengajuan peminjaman dan melihat riwayat peminjaman milik Anda sendiri.
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>

                        @if($isAdminRole)
                            <th>User</th>
                        @endif

                        <th>Asset</th>
                        <th>Source → Borrower Location</th>
                        <th>Qty</th>
                        <th>Borrow Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th width="{{ $isAdminRole ? '260' : '100' }}">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->borrowing_code }}</td>

                            @if($isAdminRole)
                                <td>{{ $borrowing->user->name ?? '-' }}</td>
                            @endif

                            <td>{{ $borrowing->asset->asset_name ?? '-' }}</td>
                            <td>{{ $borrowing->sourceLocation->name ?? $borrowing->location->name ?? '-' }} → {{ $borrowing->borrowerLocation->name ?? '-' }}</td>
                            <td>{{ $borrowing->quantity }}</td>

                            <td>
                                {{ $borrowing->borrow_date ? \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') : '-' }}
                            </td>

                            <td>
                                {{ $borrowing->return_date ? \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') : '-' }}
                            </td>

                            <td>
                                @switch($borrowing->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                        @break

                                    @case('approved')
                                        <span class="badge bg-info text-dark">Approved</span>
                                        @break

                                    @case('borrowed')
                                        <span class="badge bg-primary">Borrowed</span>
                                        @break

                                    @case('returned')
                                        <span class="badge bg-success">Returned</span>
                                        @break

                                    @case('rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                        @break

                                    @default
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                @endswitch
                            </td>

                            <td>
                                <div class="d-flex gap-1 flex-wrap">

                                    <a href="{{ route('borrowings.show', $borrowing) }}"
                                       class="btn btn-sm btn-outline-info">
                                        Detail
                                    </a>

                                    @if($isAdminRole)

                                        @if($borrowing->status === 'pending')
                                            <form action="{{ route('borrowings.approve', $borrowing) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Approve peminjaman asset ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('borrowings.reject', $borrowing) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Reject peminjaman asset ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif

                                        @if($borrowing->status === 'approved')
                                            <form action="{{ route('borrowings.handover', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirm item handover?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary">Handover</button>
                                            </form>
                                        @endif

                                        @if($borrowing->status === 'borrowed')
                                            <a href="{{ route('borrowings.return-form', $borrowing) }}"
                                               class="btn btn-sm btn-warning">
                                                Return
                                            </a>
                                        @endif

                                        @if($borrowing->status !== 'borrowed')
                                            <form action="{{ route('borrowings.destroy', $borrowing) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Hapus data peminjaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif

                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdminRole ? '9' : '8' }}" class="text-center text-muted py-4">
                                No borrowing data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
