@if (session('status') === 'password-updated')
    <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        Password berhasil diperbarui.
    </div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-12">
        <label for="current_password" class="form-label fw-semibold">Current Password</label>
        <div class="input-group">
            <input type="password" name="current_password" id="current_password"
                   autocomplete="current-password" required
                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
            <button type="button" class="btn btn-outline-secondary password-toggle"
                    data-target="current_password" aria-label="Show current password" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('current_password', 'updatePassword')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label fw-semibold">New Password</label>
        <div class="input-group">
            <input type="password" name="password" id="password"
                   autocomplete="new-password" required
                   class="form-control @error('password', 'updatePassword') is-invalid @enderror">
            <button type="button" class="btn btn-outline-secondary password-toggle"
                    data-target="password" aria-label="Show new password" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password', 'updatePassword')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
        <div class="input-group">
            <input type="password" name="password_confirmation" id="password_confirmation"
                   autocomplete="new-password" required class="form-control">
            <button type="button" class="btn btn-outline-secondary password-toggle"
                    data-target="password_confirmation" aria-label="Show password confirmation" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="col-12">
        <small class="text-muted">Password baru minimal 8 karakter. Anda akan tetap login setelah password diperbarui.</small>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-key me-1"></i> Save Password
        </button>
    </div>
</form>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.password-toggle').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const input = document.getElementById(button.dataset.target);
                        const showPassword = input.type === 'password';

                        input.type = showPassword ? 'text' : 'password';
                        button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                        button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
                        button.querySelector('i').className = showPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                    });
                });
            });
        </script>
    @endpush
@endonce
