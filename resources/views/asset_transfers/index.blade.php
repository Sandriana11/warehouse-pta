@extends('layouts.app')

@section('title', 'Asset Transfer')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h2 class="fw-bold mb-1">Asset Transfer</h2>

        <p class="text-muted mb-0">
            Track asset movement between users, departments, and locations
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('asset-transfers.export-pdf') }}"
           class="btn btn-danger shadow-sm">
            <i class="bi bi-file-earmark-pdf"></i>
            Export PDF
        </a>

        <a href="{{ route('asset-transfers.export-excel') }}"
           class="btn btn-success shadow-sm">
            <i class="bi bi-file-earmark-excel"></i>
            Export Excel
        </a>

        <a href="{{ route('asset-transfers.create') }}"
           class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i>
            Create Transfer
        </a>

    </div>

</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="dashboard-card">

    <div class="table-responsive">

        <table class="table align-middle enterprise-table">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Asset</th>
                    <th>From User</th>
                    <th>To User</th>
                    <th>From Department</th>
                    <th>To Department</th>
                    <th>From Location</th>
                    <th>To Location</th>
                    <th>Created By</th>
                    <th width="140">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transfers as $transfer)

                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse($transfer->transfer_date)->format('Y-m-d') }}
                        </td>

                        <td>
                            <strong>
                                {{ $transfer->asset->asset_code ?? '-' }}
                            </strong>

                            <br>

                            <small class="text-muted">
                                {{ $transfer->asset->asset_name ?? '-' }}
                            </small>
                        </td>

                        <td>
                            {{ $transfer->fromUser->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->toUser->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->fromDepartment->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->toDepartment->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->fromLocation->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->toLocation->name ?? '-' }}
                        </td>

                        <td>
                            {{ $transfer->creator->name ?? '-' }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('asset-transfers.show', $transfer->id) }}"
                                   class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <form action="{{ route('asset-transfers.destroy', $transfer->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this transfer history?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10"
                            class="text-center py-5 text-muted">

                            No asset transfer records found.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection