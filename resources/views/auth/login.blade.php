<x-guest-layout>
    <div class="warehouse-login">
        <header class="warehouse-login-header">
            <a href="/" class="warehouse-login-logo-link" aria-label="PT. Pakarti Tirtoagung">
                <img src="{{ asset('images/logo1_pakarti.png') }}"
                     alt="PT. Pakarti Tirtoagung"
                     class="warehouse-login-logo">
            </a>
            <h1>Welcome to Warehouse Management System</h1>
            <p>PT. Pakarti Tirtoagung</p>
        </header>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="warehouse-login-form">
            @csrf

            <div class="warehouse-login-field">
                <label for="email">Email Address</label>
                <div class="warehouse-login-input-wrap">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm0 2 8 5 8-5M4 17h16V9l-8 5-8-5v8Z"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username"
                           placeholder="you@pakarti.co.id"
                           class="@error('email') is-invalid @enderror">
                </div>
                @error('email')<div class="warehouse-login-error">{{ $message }}</div>@enderror
            </div>

            <div class="warehouse-login-field">
                <label for="password">Password</label>
                <div class="warehouse-login-input-wrap">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10V8a5 5 0 0 1 10 0v2h1a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2h1Zm2 0h6V8a3 3 0 0 0-6 0v2Zm3 3a2 2 0 0 0-1 3.73V18h2v-1.27A2 2 0 0 0 12 13Z"/></svg>
                    <input id="password" type="password" name="password" required
                           autocomplete="current-password" placeholder="Enter your password"
                           class="@error('password') is-invalid @enderror">
                    <button type="button" id="toggle-login-password" class="warehouse-password-toggle"
                            aria-label="Show password" aria-pressed="false">
                        <svg id="login-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.25 12S6 5.25 12 5.25 21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Zm9.75 4.25A4.25 4.25 0 1 0 12 7.75a4.25 4.25 0 0 0 0 8.5Zm0-2A2.25 2.25 0 1 1 12 9.75a2.25 2.25 0 0 1 0 4.5Z"/></svg>
                        <svg id="login-eye-closed" viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m3.7 2.3 18 18-1.4 1.4-3.04-3.04A10.64 10.64 0 0 1 12 20C5.7 20 2 13 2 13a19.3 19.3 0 0 1 3.2-4.3L2.3 5.7 3.7 2.3ZM6.63 10.13A15.9 15.9 0 0 0 4.3 13c1.16 1.7 3.95 5 7.7 5 1.35 0 2.57-.43 3.63-1.05l-1.65-1.65A4 4 0 0 1 8.7 10.02l-2.07-2.07v2.18ZM12 6c6.3 0 10 7 10 7a18.6 18.6 0 0 1-2.27 3.25l-1.43-1.43A15.4 15.4 0 0 0 19.7 13C18.54 11.3 15.75 8 12 8c-.48 0-.95.05-1.4.16L8.93 6.49A10.4 10.4 0 0 1 12 6Z"/></svg>
                    </button>
                </div>
                @error('password')<div class="warehouse-login-error">{{ $message }}</div>@enderror
            </div>

            <div class="warehouse-login-options">
                <label for="remember_me" class="warehouse-remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Remember Me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot Password?</a>
                @endif
            </div>

            <button type="submit" class="warehouse-login-button">
                <span>Login</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m13 5 7 7-7 7-1.4-1.4 4.6-4.6H4v-2h12.2l-4.6-4.6L13 5Z"/></svg>
            </button>
        </form>
    </div>

    <style>
        .warehouse-login { color:#0f172a; }
        .warehouse-login-header { text-align:center; margin-bottom:1.65rem; }
        .warehouse-login-logo-link { display:inline-flex; justify-content:center; margin-bottom:1.1rem; }
        .warehouse-login-logo { display:block; width:min(180px,58vw); height:auto; max-height:112px; object-fit:contain; }
        .warehouse-login-header h1 { margin:0 auto .42rem; max-width:330px; color:#0f172a; font-size:1.45rem; line-height:1.3; font-weight:750; letter-spacing:-.025em; }
        .warehouse-login-header p { margin:0; color:#64748b; font-size:.9rem; font-weight:600; letter-spacing:.025em; }
        .warehouse-login-form { display:grid; gap:1.15rem; }
        .warehouse-login-field label { display:block; margin-bottom:.45rem; color:#334155; font-size:.82rem; font-weight:700; }
        .warehouse-login-input-wrap { position:relative; }
        .warehouse-login-input-wrap > svg { position:absolute; left:15px; top:50%; width:19px; height:19px; transform:translateY(-50%); fill:#64748b; pointer-events:none; }
        .warehouse-login-input-wrap input { width:100%; height:50px; padding:0 48px 0 44px; border:1px solid #cbd5e1; border-radius:12px; background:rgba(255,255,255,.9); color:#0f172a; font-size:.92rem; outline:none; transition:border-color .18s,box-shadow .18s,background .18s; }
        .warehouse-login-input-wrap input::placeholder { color:#94a3b8; }
        .warehouse-login-input-wrap input:focus { border-color:#158176; background:#fff; box-shadow:0 0 0 4px rgba(21,129,118,.12); }
        .warehouse-login-input-wrap input.is-invalid { border-color:#dc3545; box-shadow:0 0 0 3px rgba(220,53,69,.09); }
        .warehouse-password-toggle { position:absolute; right:4px; top:4px; width:42px; height:42px; display:grid; place-items:center; border:0; border-radius:9px; background:transparent; color:#64748b; cursor:pointer; }
        .warehouse-password-toggle:hover,.warehouse-password-toggle:focus-visible { color:#0f766e; background:#ecfdf5; outline:none; }
        .warehouse-password-toggle svg { width:20px; height:20px; fill:currentColor; }
        .warehouse-login-error { margin-top:.4rem; color:#c92a35; font-size:.78rem; line-height:1.35; }
        .warehouse-login-options { display:flex; align-items:center; justify-content:space-between; gap:1rem; font-size:.82rem; }
        .warehouse-remember { display:flex; align-items:center; gap:.5rem; color:#475569; cursor:pointer; }
        .warehouse-remember input { width:17px; height:17px; accent-color:#158176; }
        .warehouse-login-options a { color:#0f766e; font-weight:700; text-decoration:none; }
        .warehouse-login-options a:hover { text-decoration:underline; }
        .warehouse-login-button { width:100%; min-height:50px; display:flex; align-items:center; justify-content:center; gap:.6rem; border:0; border-radius:12px; color:#fff; background:linear-gradient(135deg,#23665e,#0f766e); box-shadow:0 10px 24px rgba(15,118,110,.24); font-size:.95rem; font-weight:750; cursor:pointer; transition:transform .18s,box-shadow .18s; }
        .warehouse-login-button:hover { transform:translateY(-1px); box-shadow:0 14px 28px rgba(15,118,110,.3); }
        .warehouse-login-button:focus-visible { outline:3px solid rgba(15,118,110,.28); outline-offset:3px; }
        .warehouse-login-button svg { width:19px; height:19px; fill:currentColor; }
        .warehouse-auth-theme .warehouse-login { color:#f8fafc; }
        .warehouse-auth-theme .warehouse-login-header h1 { color:#f8fafc; }
        .warehouse-auth-theme .warehouse-login-header p,.warehouse-auth-theme .warehouse-login-field label,.warehouse-auth-theme .warehouse-remember { color:#cbd5e1; }
        .warehouse-auth-theme .warehouse-login-input-wrap input { background:rgba(4,15,25,.82)!important; color:#f8fafc!important; border-color:rgba(148,163,184,.3)!important; }
        .warehouse-auth-theme .warehouse-password-toggle:hover { color:#5eead4; background:rgba(15,159,168,.12); }
        .warehouse-auth-theme .warehouse-login-options a { color:#5eead4; }
        @media(max-width:480px) {
            .warehouse-login-header { margin-bottom:1.35rem; }
            .warehouse-login-logo { width:min(155px,52vw); max-height:94px; }
            .warehouse-login-header h1 { font-size:1.22rem; }
            .warehouse-login-options { align-items:flex-start; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-login-password');
            const eyeOpen = document.getElementById('login-eye-open');
            const eyeClosed = document.getElementById('login-eye-closed');
            if (!password || !toggle || !eyeOpen || !eyeClosed) return;

            toggle.addEventListener('click', function () {
                const showPassword = password.type === 'password';
                password.type = showPassword ? 'text' : 'password';
                eyeOpen.hidden = showPassword;
                eyeClosed.hidden = !showPassword;
                toggle.setAttribute('aria-pressed', String(showPassword));
                toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</x-guest-layout>
