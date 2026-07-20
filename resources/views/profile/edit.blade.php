@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">My Profile</h4>
        <p class="text-muted mb-0">
            Informasi akun pengguna yang sedang login.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">

                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold"
                         style="width: 90px; height: 90px; background: #6366f1; font-size: 34px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                    <p class="text-muted mb-2">{{ auth()->user()->email }}</p>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        {{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'User')) }}
                    </span>

                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h5 class="fw-bold mb-0">Profile Information</h5>
                    <p class="text-muted mb-0">
                        Detail informasi akun kamu.
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" class="form-control"
                               value="{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'User')) }}"
                               readonly>
                    </div>

                    @if(isset(auth()->user()->department))
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Department</label>
                            <input type="text" class="form-control"
                                   value="{{ auth()->user()->department->name ?? '-' }}"
                                   readonly>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Account Created</label>
                        <input type="text" class="form-control"
                               value="{{ auth()->user()->created_at ? auth()->user()->created_at->format('d M Y H:i') : '-' }}"
                               readonly>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div id="change-password" class="card border-0 shadow-sm rounded-4 mt-4"><div class="card-header bg-white border-0 p-4 pb-0"><h5 class="fw-bold">Change Password</h5><p class="text-muted">Update the password for your own account.</p></div><div class="card-body p-4">@if(session('status')==='password-updated')<div class="alert alert-success">Password changed successfully.</div>@endif@include('profile.partials.update-password-form')</div></div>

</div>
@endsection
