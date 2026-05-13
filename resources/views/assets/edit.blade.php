@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Edit Asset</h2>

        <p class="text-muted mb-0">
            Update asset information
        </p>
    </div>

    <a href="{{ route('assets.index') }}"
       class="btn btn-light shadow-sm">

        <i class="bi bi-arrow-left"></i>

        Back

    </a>

</div>

<div class="dashboard-card">

    <form action="{{ route('assets.update', $asset->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Asset Code
                </label>

                <input type="text"
                       name="asset_code"
                       class="form-control"
                       value="{{ old('asset_code', $asset->asset_code) }}"
                       required>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Asset Name
                </label>

                <input type="text"
                       name="asset_name"
                       class="form-control"
                       value="{{ old('asset_name', $asset->asset_name) }}"
                       required>

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Serial Number
                </label>

                <input type="text"
                       name="serial_number"
                       class="form-control"
                       value="{{ old('serial_number', $asset->serial_number) }}">

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Model
                </label>

                <input type="text"
                       name="model"
                       class="form-control"
                       value="{{ old('model', $asset->model) }}">

            </div>

        </div>

        <div class="row">

            <div class="col-md-3 mb-4">

                <label class="form-label fw-semibold">
                    Category
                </label>

                <select name="category_id"
                        class="form-select">

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ $asset->category_id == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3 mb-4">

                <label class="form-label fw-semibold">
                    Brand
                </label>

                <select name="brand_id"
                        class="form-select">

                    @foreach($brands as $brand)

                        <option value="{{ $brand->id }}"
                            {{ $asset->brand_id == $brand->id ? 'selected' : '' }}>

                            {{ $brand->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3 mb-4">

                <label class="form-label fw-semibold">
                    Department
                </label>

                <select name="department_id"
                        class="form-select">

                    @foreach($departments as $department)

                        <option value="{{ $department->id }}"
                            {{ $asset->department_id == $department->id ? 'selected' : '' }}>

                            {{ $department->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3 mb-4">

                <label class="form-label fw-semibold">
                    Location
                </label>

                <select name="location_id"
                        class="form-select">

                    @foreach($locations as $location)

                        <option value="{{ $location->id }}"
                            {{ $asset->location_id == $location->id ? 'selected' : '' }}>

                            {{ $location->name }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-save"></i>

            Update Asset

        </button>

    </form>

</div>

@endsection