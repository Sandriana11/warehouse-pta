@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Edit User</h2>
        <p class="text-muted mb-0">Update employee account and organizational structure.</p>
    </div>

    <a href="{{ route('users.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">NIP</label>
                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                           value="{{ old('nip', $user->nip) }}">
                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $user->username) }}">
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Select Role</option>
                        <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="it_support" {{ old('role', $user->role) == 'it_support' ? 'selected' : '' }}>IT Support</option>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Department</label>
                    <select name="department_id" id="department_id" class="form-select">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Division</label>
                    <select name="division_id" id="division_id" class="form-select">
                        <option value="">Select Division</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}"
                                    data-department="{{ $division->department_id }}"
                                    {{ old('division_id', $user->division_id) == $division->id ? 'selected' : '' }}>
                                {{ $division->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Job Title / Jabatan</label>
                    <select name="job_title_id" id="job_title_id" class="form-select">
                        <option value="">Select Job Title</option>
                        @foreach($jobTitles as $jobTitle)
                            <option value="{{ $jobTitle->id }}"
                                    data-division="{{ $jobTitle->division_id }}"
                                    {{ old('job_title_id', $user->job_title_id) == $jobTitle->id ? 'selected' : '' }}>
                                {{ $jobTitle->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="Leave blank if unchanged">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Leave blank if unchanged">
                </div>

            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-light">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update User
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

    const currentDivision = "{{ old('division_id', $user->division_id) }}";
    const currentJobTitle = "{{ old('job_title_id', $user->job_title_id) }}";

    function filterDivisions() {
        const departmentId = departmentSelect.value;

        divisionSelect.innerHTML = '';
        divisionSelect.appendChild(divisionOptions[0].cloneNode(true));

        divisionOptions.slice(1).forEach(option => {
            if (!departmentId || option.dataset.department === departmentId) {
                divisionSelect.appendChild(option.cloneNode(true));
            }
        });

        divisionSelect.value = currentDivision;
        filterJobTitles();
    }

    function filterJobTitles() {
        const divisionId = divisionSelect.value;

        jobTitleSelect.innerHTML = '';
        jobTitleSelect.appendChild(jobTitleOptions[0].cloneNode(true));

        jobTitleOptions.slice(1).forEach(option => {
            if (!divisionId || option.dataset.division === divisionId) {
                jobTitleSelect.appendChild(option.cloneNode(true));
            }
        });

        jobTitleSelect.value = currentJobTitle;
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