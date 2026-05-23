@extends('layouts.app')

@section('title', 'Add User')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add User</h2>
        <p class="text-muted mb-0">Create employee account and organizational structure.</p>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIP</label>
                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                           value="{{ old('nip') }}" placeholder="Employee ID / NIP">
                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username') }}" placeholder="Optional username">
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Select Role</option>
                        <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="it_support" {{ old('role') == 'it_support' ? 'selected' : '' }}>IT Support</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Department</label>
                    <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Division</label>
                    <select name="division_id" id="division_id" class="form-select @error('division_id') is-invalid @enderror">
                        <option value="">Select Division</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}"
                                    data-department="{{ $division->department_id }}"
                                    {{ old('division_id') == $division->id ? 'selected' : '' }}>
                                {{ $division->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('division_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Job Title / Jabatan</label>
                    <select name="job_title_id" id="job_title_id" class="form-select @error('job_title_id') is-invalid @enderror">
                        <option value="">Select Job Title</option>
                        @foreach($jobTitles as $jobTitle)
                            <option value="{{ $jobTitle->id }}"
                                    data-division="{{ $jobTitle->division_id }}"
                                    {{ old('job_title_id') == $jobTitle->id ? 'selected' : '' }}>
                                {{ $jobTitle->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('job_title_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Save User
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

    const divisionOptions = Array.from(divisionSelect.options);
    const jobTitleOptions = Array.from(jobTitleSelect.options);

    function filterDivisions() {
        const departmentId = departmentSelect.value;
        const selectedDivision = divisionSelect.value;

        divisionSelect.innerHTML = '';
        divisionSelect.appendChild(divisionOptions[0].cloneNode(true));

        divisionOptions.slice(1).forEach(option => {
            if (!departmentId || option.dataset.department === departmentId) {
                divisionSelect.appendChild(option.cloneNode(true));
            }
        });

        if (selectedDivision) {
            divisionSelect.value = selectedDivision;
        }

        filterJobTitles();
    }

    function filterJobTitles() {
        const divisionId = divisionSelect.value;
        const selectedJobTitle = jobTitleSelect.value;

        jobTitleSelect.innerHTML = '';
        jobTitleSelect.appendChild(jobTitleOptions[0].cloneNode(true));

        jobTitleOptions.slice(1).forEach(option => {
            if (!divisionId || option.dataset.division === divisionId) {
                jobTitleSelect.appendChild(option.cloneNode(true));
            }
        });

        if (selectedJobTitle) {
            jobTitleSelect.value = selectedJobTitle;
        }
    }

    departmentSelect.addEventListener('change', function () {
        divisionSelect.value = '';
        jobTitleSelect.value = '';
        filterDivisions();
    });

    divisionSelect.addEventListener('change', function () {
        jobTitleSelect.value = '';
        filterJobTitles();
    });

    filterDivisions();
});
</script>
@endpush