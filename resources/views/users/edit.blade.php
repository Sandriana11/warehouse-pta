@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bold mb-1">Edit User</h2>
        <p class="text-muted mb-0">
            Update employee account and organizational structure.
        </p>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i>
        Back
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

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <form action="{{ route('users.update', $user->id) }}"
              method="POST"
              id="userForm">

            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        First Name
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="first_name"
                           class="form-control @error('first_name') is-invalid @enderror"
                           value="{{ old('first_name', $user->first_name) }}"
                           autocomplete="given-name"
                           required>

                    @error('first_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Last Name
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="last_name"
                           class="form-control @error('last_name') is-invalid @enderror"
                           value="{{ old('last_name', $user->last_name) }}"
                           autocomplete="family-name"
                           required>

                    @error('last_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Username
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $user->username) }}"
                           autocomplete="username"
                           required>

                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Email
                        <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}"
                           autocomplete="email"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Role
                        <span class="text-danger">*</span>
                    </label>

                    <select name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required>

                        <option value="">Select Role</option>

                        <option value="super_admin"
                            {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>
                            Super Admin
                        </option>

                        <option value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                

                        <option value="user"
                            {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                            User
                        </option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Locations <span class="text-danger">*</span></label>
                    @php($selectedLocations = old('location_ids', $user->locations->pluck('id')->all()))
                    <select name="location_ids[]" id="location_ids" multiple searchable="Search locations..."
                            class="form-select @error('location_ids') is-invalid @enderror @error('location_ids.*') is-invalid @enderror">
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" @selected(in_array($location->id, $selectedLocations))>{{ $location->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select more than one location. Required for User role.</small>
                    @error('location_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @error('location_ids.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Primary Location <span class="text-danger">*</span></label>
                    <select name="primary_location_id" class="form-select @error('primary_location_id') is-invalid @enderror">
                        <option value="">Select Primary Location</option>
                        @php($primaryLocationId = old('primary_location_id', optional($user->locations->firstWhere('pivot.is_primary', true))->id))
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) $primaryLocationId === (string) $location->id)>{{ $location->name }}</option>
                        @endforeach
                    </select>
                    @error('primary_location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Primary location must be included in Assigned Locations.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Department
                    </label>

                    <select name="department_id"
                            id="department_id"
                            class="form-select @error('department_id') is-invalid @enderror">

                        <option value="">Select Department</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ (string) old('department_id', $user->department_id) === (string) $department->id ? 'selected' : '' }}>

                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('department_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Division
                    </label>

                    <select name="division_id"
                            id="division_id"
                            class="form-select @error('division_id') is-invalid @enderror">

                        <option value="">Select Division</option>

                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}"
                                    data-department="{{ $division->department_id }}"
                                    {{ (string) old('division_id', $user->division_id) === (string) $division->id ? 'selected' : '' }}>

                                {{ $division->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('division_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Job Title / Jabatan
                    </label>

                    <select name="job_title_id"
                            id="job_title_id"
                            class="form-select @error('job_title_id') is-invalid @enderror">

                        <option value="">Select Job Title</option>

                        @foreach($jobTitles as $jobTitle)
                            <option value="{{ $jobTitle->id }}"
                                    data-division="{{ $jobTitle->division_id }}"
                                    {{ (string) old('job_title_id', $user->job_title_id) === (string) $jobTitle->id ? 'selected' : '' }}>

                                {{ $jobTitle->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('job_title_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        New Password
                    </label>

                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Leave blank if unchanged"
                               autocomplete="new-password">

                        <button class="btn btn-outline-secondary toggle-password"
                                type="button"
                                data-target="password">

                            <i class="bi bi-eye"></i>
                        </button>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <small class="text-muted">
                        Leave blank if the password is unchanged.
                    </small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Confirm New Password
                    </label>

                    <div class="input-group">
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Leave blank if unchanged"
                               autocomplete="new-password">

                        <button class="btn btn-outline-secondary toggle-password"
                                type="button"
                                data-target="password_confirmation">

                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}"
                   class="btn btn-light">
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary"
                        id="submitButton">

                    <i class="bi bi-save"></i>
                    Update User
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const departmentSelect = document.getElementById('department_id');
    const divisionSelect = document.getElementById('division_id');
    const jobTitleSelect = document.getElementById('job_title_id');
    const form = document.getElementById('userForm');
    const submitButton = document.getElementById('submitButton');

    const divisionOptions = Array.from(divisionSelect.options);
    const jobTitleOptions = Array.from(jobTitleSelect.options);

    let selectedDivisionId =
        @json(old('division_id', $user->division_id));

    let selectedJobTitleId =
        @json(old('job_title_id', $user->job_title_id));

    function filterDivisions(selectedId = null) {
        const departmentId = departmentSelect.value;

        divisionSelect.innerHTML = '';
        divisionSelect.appendChild(
            divisionOptions[0].cloneNode(true)
        );

        divisionOptions.slice(1).forEach(function (option) {
            if (
                !departmentId ||
                option.dataset.department === departmentId
            ) {
                divisionSelect.appendChild(
                    option.cloneNode(true)
                );
            }
        });

        if (selectedId) {
            divisionSelect.value = String(selectedId);
        }

        filterJobTitles(selectedJobTitleId);
    }

    function filterJobTitles(selectedId = null) {
        const divisionId = divisionSelect.value;

        jobTitleSelect.innerHTML = '';
        jobTitleSelect.appendChild(
            jobTitleOptions[0].cloneNode(true)
        );

        jobTitleOptions.slice(1).forEach(function (option) {
            if (
                !divisionId ||
                option.dataset.division === divisionId
            ) {
                jobTitleSelect.appendChild(
                    option.cloneNode(true)
                );
            }
        });

        if (selectedId) {
            jobTitleSelect.value = String(selectedId);
        }
    }

    departmentSelect.addEventListener('change', function () {
        selectedDivisionId = null;
        selectedJobTitleId = null;

        filterDivisions();
    });

    divisionSelect.addEventListener('change', function () {
        selectedJobTitleId = null;

        filterJobTitles();
    });

    document.querySelectorAll('.toggle-password')
        .forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');
                const showPassword = input.type === 'password';

                input.type = showPassword
                    ? 'text'
                    : 'password';

                icon.className = showPassword
                    ? 'bi bi-eye-slash'
                    : 'bi bi-eye';
            });
        });

    form.addEventListener('submit', function () {
        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-1"></span> Updating...';
    });

    filterDivisions(selectedDivisionId);
});
</script>
@endpush
