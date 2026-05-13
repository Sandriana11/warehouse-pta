@extends('layouts.app')

@section('title', 'Edit Location')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Edit Location</h2>

        <p class="text-muted mb-0">
            Update location data
        </p>
    </div>

    <a href="{{ route('locations.index') }}"
       class="btn btn-light shadow-sm">

        <i class="bi bi-arrow-left"></i>

        Back

    </a>

</div>

<div class="dashboard-card">

    <form action="{{ route('locations.update', $location->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Location Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $location->name) }}"
                       required>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Location Code
                </label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $location->code) }}">

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Type
                </label>

                <select name="type"
                        class="form-select">

                    <option value="Office"
                        {{ $location->type == 'Office' ? 'selected' : '' }}>
                        Office
                    </option>

                    <option value="Warehouse"
                        {{ $location->type == 'Warehouse' ? 'selected' : '' }}>
                        Warehouse
                    </option>

                    <option value="Offshore"
                        {{ $location->type == 'Offshore' ? 'selected' : '' }}>
                        Offshore
                    </option>

                    <option value="Site"
                        {{ $location->type == 'Site' ? 'selected' : '' }}>
                        Site
                    </option>

                </select>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Status
                </label>

                <select name="is_active"
                        class="form-select">

                    <option value="1"
                        {{ $location->is_active ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ !$location->is_active ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Address
            </label>

            <textarea name="address"
                      class="form-control"
                      rows="3">{{ old('address', $location->address) }}</textarea>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Description
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $location->description) }}</textarea>

        </div>

        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-save"></i>

            Update Location

        </button>

    </form>

</div>

@endsection