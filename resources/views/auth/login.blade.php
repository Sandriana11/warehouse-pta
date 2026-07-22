<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative mt-1 overflow-hidden rounded-md shadow-sm" style="position:relative;">
                <input id="password" type="password" name="password"
                       required autocomplete="current-password"
                       style="height:44px; width:100%; padding-right:56px;"
                       class="block h-11 w-full rounded-md border-gray-300 py-2.5 pl-3 pr-12 text-gray-900 transition focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror">

                <button type="button" id="toggle-login-password"
                        class="absolute right-0 top-0 flex h-11 w-11 items-center justify-center border-l border-gray-200 bg-gray-50 text-gray-500 transition hover:bg-indigo-50 hover:text-indigo-600 focus:bg-indigo-50 focus:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500"
                        style="position:absolute; right:0; top:0; width:44px; height:44px; display:flex; align-items:center; justify-content:center; padding:0; border:0; border-left:1px solid #e5e7eb; border-radius:0 0.375rem 0.375rem 0; background:#f8fafc; color:#475569; cursor:pointer; z-index:10;"
                        aria-label="Show password" aria-pressed="false">
                    <svg id="login-eye-open" class="h-5 w-5" style="display:block; width:21px; height:21px;" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                    <svg id="login-eye-closed" class="hidden h-5 w-5" style="display:none; width:21px; height:21px;" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 5.4A10.7 10.7 0 0 1 12 5.25c6 0 9.75 6.75 9.75 6.75a17.6 17.6 0 0 1-2.2 3.1M6.2 6.2C3.7 8.1 2.25 12 2.25 12S6 18.75 12 18.75c1.6 0 3-.48 4.2-1.18" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const password = document.getElementById('password');
            const toggle = document.getElementById('toggle-login-password');
            const eyeOpen = document.getElementById('login-eye-open');
            const eyeClosed = document.getElementById('login-eye-closed');

            toggle.addEventListener('click', function () {
                const showPassword = password.type === 'password';
                password.type = showPassword ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', showPassword);
                eyeClosed.classList.toggle('hidden', !showPassword);
                eyeOpen.style.display = showPassword ? 'none' : 'block';
                eyeClosed.style.display = showPassword ? 'block' : 'none';
                toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</x-guest-layout>
