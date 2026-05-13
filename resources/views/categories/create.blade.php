@extends('layouts.app')

@section('title', 'Add Category')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Add Category</h2>
        <p class="text-muted mb-0">
            Create new asset category
        </p>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-light shadow-sm">
        <i class="bi bi-arrow-left"></i>
        Back
    </a>

</div>

<div class="dashboard-card">

    <form action="{{ route('categories.store') }}" method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Category Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Example: Laptop"
                       required>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Category Code
                </label>

                <input type="text"
                       name="code"
                       class="form-control"
                       placeholder="Example: LAP">

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Description
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="4"
                      placeholder="Input category description"></textarea>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Status
            </label>

            <select name="is_active" class="form-select">

                <option value="1">
                    Active
                </option>

                <option value="0">
                    Inactive
                </option>

            </select>

        </div>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-save"></i>

            Save Category

        </button>

    </form>

</div>

@endsection