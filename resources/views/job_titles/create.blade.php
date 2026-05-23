@extends('layouts.app')

@section('title', 'Add Job Title')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Add Job Title</h2>
        <p class="text-muted mb-0">Create job title / jabatan under selected division.</p>
    </div>

    <a href="{{ route('job-titles.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <form action="{{ route('job-titles.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Division</label>
                <select name="division_id" class="form-select @error('division_id') is-invalid @enderror" required>
                    <option value="">Select Division</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                            {{ $division->department->name ?? '-' }} - {{ $division->name }}
                        </option>
                    @endforeach
                </select>
                @error('division_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Job Title / Jabatan</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-4">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" checked>
                <label class="form-check-label" for="is_active">Active</label>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('job-titles.index') }}" class="btn btn-light">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-save"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection