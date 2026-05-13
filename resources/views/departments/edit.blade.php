@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit Department</h2>
        <p class="text-muted mb-0">Update department data.</p>
    </div>

    <a href="{{ route('departments.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="dashboard-card">
    <form action="{{ route('departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Department Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $department->name) }}"
                       required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label fw-semibold">Department Code</label>
                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $department->code) }}">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Department Head</label>

            <input type="text"
                   name="head_name"
                   class="form-control"
                   value="{{ old('head_name', $department->head_name) }}">
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $department->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Status</label>

            <select name="is_active" class="form-select">

                <option value="1"
                    {{ $department->is_active ? 'selected' : '' }}>
                    Active
                </option>

                <option value="0"
                    {{ !$department->is_active ? 'selected' : '' }}>
                    Inactive
                </option>

            </select>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Department
        </button>
    </form>
</div>

@endsection