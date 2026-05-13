@extends('layouts.app')

@section('title', 'Add Vendor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add Vendor</h2>
        <p class="text-muted mb-0">Create new vendor or supplier</p>
    </div>

    <a href="{{ route('vendors.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('vendors.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Vendor Name</label>
                <input type="text" name="name" class="form-control" placeholder="Example: PT Valusion" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Vendor Code</label>
                <input type="text" name="code" class="form-control" placeholder="Example: VAL">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Contact Person</label>
                <input type="text" name="contact_person" class="form-control">
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Address</label>
            <textarea name="address" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>
            <select name="is_active" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Save Vendor
        </button>
    </form>
</div>

@endsection