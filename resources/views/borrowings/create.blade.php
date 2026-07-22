@extends('layouts.app')

@section('title', 'New Borrowing')

@section('content')

@php
    $assetsCount = $assets->count();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">New Asset Borrowing</h2>
        <p class="text-muted mb-0">Request peminjaman aset IT</p>
    </div>

    <a href="{{ route('borrowings.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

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

<div class="dashboard-card">
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Nama Peminjam</label>
                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Department</label>
                <input type="text" class="form-control" value="{{ Auth::user()->department->name ?? '-' }}" readonly>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Jabatan</label>
                <input type="text" class="form-control" value="{{ Auth::user()->jobTitle->name ?? '-' }}" readonly>
            </div>
        </div>

        @if($assetsCount === 0)
            <div class="alert alert-warning mb-4">
                <div class="fw-semibold mb-1">
                    <i class="bi bi-exclamation-triangle"></i>
                    Tidak ada asset tersedia untuk dipinjam.
                </div>
                <div class="small mb-0">
                    Asset akan tampil jika status stock opname <strong>Found</strong>, kondisi <strong>Good</strong>,
                    belum sedang dipinjam, tidak rusak, tidak hilang, tidak disposal, dan tidak dalam maintenance.
                </div>
            </div>
        @endif

        <div class="mb-4">
            <label class="form-label fw-semibold">Pilih Asset</label>
            <select name="asset_id" id="asset_id" class="form-select" {{ $assetsCount === 0 ? 'disabled' : 'required' }}>
                <option value="">
                    {{ $assetsCount === 0 ? 'No asset available' : 'Select Available Asset' }}
                </option>

                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}" data-locations='@json($asset->locations->map->only(["id", "name"]))' {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_name ?? '-' }}
                        -
                        {{ $asset->asset_code ?? '-' }}
                        -
                        {{ $asset->brand->name ?? '-' }}
                        -
                        {{ $asset->location->name ?? '-' }}
                    </option>
                @endforeach
            </select>

            @error('asset_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4"><label class="form-label fw-semibold">Location</label><select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required><option value="">Select asset first</option></select>@error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Tujuan Pinjam</label>
            <textarea name="purpose"
                      class="form-control @error('purpose') is-invalid @enderror"
                      rows="4"
                      {{ $assetsCount === 0 ? 'disabled' : 'required' }}>{{ old('purpose') }}</textarea>

            @error('purpose')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Tanggal Pinjam</label>
                <input type="date"
                       name="borrow_date"
                       class="form-control @error('borrow_date') is-invalid @enderror"
                       value="{{ old('borrow_date', now()->format('Y-m-d')) }}"
                       min="{{ now()->format('Y-m-d') }}"
                       {{ $assetsCount === 0 ? 'disabled' : 'required' }}>

                @error('borrow_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Tanggal Kembali</label>
                <input type="date"
                       name="return_date"
                       class="form-control @error('return_date') is-invalid @enderror"
                       value="{{ old('return_date') }}"
                       min="{{ old('borrow_date', now()->format('Y-m-d')) }}"
                       {{ $assetsCount === 0 ? 'disabled' : 'required' }}>

                @error('return_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Notes</label>
            <textarea name="notes"
                      class="form-control @error('notes') is-invalid @enderror"
                      rows="3"
                      {{ $assetsCount === 0 ? 'disabled' : '' }}>{{ old('notes') }}</textarea>

            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" {{ $assetsCount === 0 ? 'disabled' : '' }}>
                <i class="bi bi-send"></i> Submit Request
            </button>

            <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>

@endsection
@push('scripts')<script>document.addEventListener('DOMContentLoaded',()=>{const a=document.getElementById('asset_id'),l=document.getElementById('location_id'),old=@json(old('location_id'));function fill(){let x=[];try{x=JSON.parse(a.selectedOptions[0]?.dataset.locations||'[]')}catch(e){}l.innerHTML='<option value="">Select location</option>'+x.map(v=>`<option value="${v.id}">${v.name}</option>`).join('');if(old)l.value=String(old)}a.addEventListener('change',fill);fill()});</script>@endpush
