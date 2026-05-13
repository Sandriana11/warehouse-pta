@extends('layouts.app')

@section('title', 'Edit Vendor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Vendor</h2>
        <p class="text-muted mb-0">Update vendor data</p>
    </div>

    <a href="{{ route('vendors.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Vendor Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $vendor->name) }}" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Vendor Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $vendor->code) }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Contact Person</label>
                <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $vendor->contact_person) }}">
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $vendor->phone) }}">
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $vendor->email) }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Address</label>
            <textarea name="address" class="form-control" rows="3">{{ old('address', $vendor->address) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $vendor->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ $vendor->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$vendor->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Vendor
        </button>
    </form>
</div>

@endsection