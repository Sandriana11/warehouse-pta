<form method="POST" action="{{ route('password.update') }}" class="row g-3">
    @csrf @method('PUT')
    <div class="col-12"><label for="current_password" class="form-label fw-semibold">Current Password</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif">@foreach($errors->updatePassword->get('current_password') as $error)<div class="invalid-feedback">{{ $error }}</div>@endforeach</div>
    <div class="col-md-6"><label for="new_password" class="form-label fw-semibold">New Password</label><input id="new_password" name="password" type="password" autocomplete="new-password" required class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif">@foreach($errors->updatePassword->get('password') as $error)<div class="invalid-feedback">{{ $error }}</div>@endforeach</div>
    <div class="col-md-6"><label for="new_password_confirmation" class="form-label fw-semibold">Confirm New Password</label><input id="new_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="form-control"></div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-key me-1"></i> Change Password</button></div>
</form>
