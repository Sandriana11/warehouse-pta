@extends('layouts.app')

@section('title', 'Add Asset')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add Asset</h2>
        <p class="text-muted mb-0">Create new company asset</p>
    </div>

    <a href="{{ route('assets.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>There are some errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card">
    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Asset Code</label>
                <input type="text" name="asset_code" class="form-control"
                       value="{{ old('asset_code') }}" placeholder="Example: AST-0001" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Asset Name</label>
                <input type="text" name="asset_name" class="form-control"
                       value="{{ old('asset_name') }}" placeholder="Example: Dell Latitude 5440" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Serial Number</label>
                <input type="text" name="serial_number" class="form-control"
                       value="{{ old('serial_number') }}">
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Model</label>
                <input type="text" name="model" class="form-control"
                       value="{{ old('model') }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Brand</label>
                <select name="brand_id" class="form-select">
                    <option value="">Select Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Department</label>
                <select name="department_id" id="department_id" class="form-select">
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Location</label>
                <select name="location_id" class="form-select">
                    <option value="">Select Location</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Assigned User</label>
                <select name="assigned_user_id" id="assigned_user_id" class="form-select">
                    <option value="">Select Department First</option>
                </select>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="idle" {{ old('status') == 'idle' ? 'selected' : '' }}>Idle</option>
                    <option value="borrowed" {{ old('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="under_maintenance" {{ old('status') == 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    <option value="damaged" {{ old('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                    <option value="disposal" {{ old('status') == 'disposal' ? 'selected' : '' }}>Disposal</option>
                </select>
            </div>

            <div class="col-md-4 mb-4">
                <label class="form-label fw-semibold">Condition</label>
                <select name="condition" class="form-select">
                    <option value="good" {{ old('condition') == 'good' ? 'selected' : '' }}>Good</option>
                    <option value="minor_issue" {{ old('condition') == 'minor_issue' ? 'selected' : '' }}>Minor Issue</option>
                    <option value="damaged" {{ old('condition') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Purchase Date</label>
                <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date') }}">
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Warranty Expiry</label>
                <input type="date" name="warranty_expiry" class="form-control" value="{{ old('warranty_expiry') }}">
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">PO Number</label>
                <input type="text" name="po_number" class="form-control" value="{{ old('po_number') }}">
            </div>

            <div class="col-md-3 mb-4">
                <label class="form-label fw-semibold">Purchase Price</label>
                <input type="number" name="purchase_price" class="form-control" value="{{ old('purchase_price') }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Asset Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/png,image/jpeg,image/jpg">
            <small class="text-muted">Allowed: JPG, JPEG, PNG. Max 2MB.</small>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Save Asset
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const departmentSelect = document.getElementById('department_id');
    const userSelect = document.getElementById('assigned_user_id');

    const oldDepartmentId = "{{ old('department_id') }}";
    const oldAssignedUserId = "{{ old('assigned_user_id') }}";

    function loadUsersByDepartment(departmentId, selectedUserId = null) {
        userSelect.innerHTML = '<option value="">Loading...</option>';

        if (!departmentId) {
            userSelect.innerHTML = '<option value="">Select Department First</option>';
            return;
        }

        fetch(`/assets/users-by-department/${departmentId}`)
            .then(response => response.json())
            .then(users => {
                userSelect.innerHTML = '<option value="">Select User</option>';

                if (users.length === 0) {
                    userSelect.innerHTML = '<option value="">No user in this department</option>';
                    return;
                }

                users.forEach(user => {
                    const selected = selectedUserId == user.id ? 'selected' : '';

                    userSelect.innerHTML += `
                        <option value="${user.id}" ${selected}>${user.name}</option>
                    `;
                });
            })
            .catch(() => {
                userSelect.innerHTML = '<option value="">Failed to load users</option>';
            });
    }

    departmentSelect.addEventListener('change', function () {
        loadUsersByDepartment(this.value);
    });

    if (oldDepartmentId) {
        loadUsersByDepartment(oldDepartmentId, oldAssignedUserId);
    }
});
</script>

@endsection