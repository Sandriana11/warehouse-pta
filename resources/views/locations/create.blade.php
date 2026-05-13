@extends('layouts.app')

@section('title', 'Add Location')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Add Location</h2>

        <p class="text-muted mb-0">
            Create new office or asset location
        </p>
    </div>

    <a href="{{ route('locations.index') }}"
       class="btn btn-light shadow-sm">

        <i class="bi bi-arrow-left"></i>

        Back

    </a>

</div>

<div class="dashboard-card">

    <form action="{{ route('locations.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Location Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Example: Jakarta Office"
                       required>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Location Code
                </label>

                <input type="text"
                       name="code"
                       class="form-control"
                       placeholder="Example: JKT">

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Type
                </label>

                <select name="type" class="form-select">

                    <option value="">
                        Select Type
                    </option>

                    <option value="Office">
                        Office
                    </option>

                    <option value="Warehouse">
                        Warehouse
                    </option>

                    <option value="Offshore">
                        Offshore
                    </option>

                    <option value="Site">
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

                    <option value="1">
                        Active
                    </option>

                    <option value="0">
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
                      rows="3"></textarea>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Description
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="4"></textarea>

        </div>

        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-save"></i>

            Save Location

        </button>

    </form>

</div>

@endsection