<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        @include('layouts.partials.favicon')

        <script>
            (function () {
                var theme = 'light';
                try {
                    var savedTheme = localStorage.getItem('warehouse_theme');
                    if (savedTheme === 'dark-logistics') theme = savedTheme;
                } catch (error) {}
                document.documentElement.dataset.theme = theme;
                document.documentElement.classList.toggle('warehouse-auth-theme', theme === 'dark-logistics');
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/warehouse-theme.css') }}">
        <script src="{{ asset('js/warehouse-theme.js') }}" defer></script>
        <style>
            .warehouse-auth-shell {
                position: relative;
                isolation: isolate;
                min-height: 100vh;
                min-height: 100dvh;
                overflow-x: hidden;
                padding: 28px 20px;
                background:
                    radial-gradient(circle at 18% 18%, rgba(47, 107, 99, .24), transparent 30%),
                    radial-gradient(circle at 84% 78%, rgba(207, 47, 55, .14), transparent 28%),
                    linear-gradient(135deg, #eef4f2 0%, #e7eef2 48%, #f4f6f9 100%) !important;
            }
            .warehouse-auth-shell::before {
                content: "";
                position: absolute;
                inset: 0;
                z-index: -2;
                background-image:
                    linear-gradient(rgba(255,255,255,.22) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255,255,255,.22) 1px, transparent 1px);
                background-size: 44px 44px;
                mask-image: linear-gradient(to bottom, rgba(0,0,0,.38), transparent 78%);
            }
            .warehouse-auth-shell::after {
                content: "";
                position: absolute;
                inset: 0;
                z-index: -1;
                background: rgba(15, 23, 42, .06);
                pointer-events: none;
            }
            .warehouse-auth-card {
                width: min(100%, 430px) !important;
                margin-top: 0 !important;
                padding: 30px !important;
                border: 1px solid rgba(255,255,255,.72) !important;
                border-radius: 22px !important;
                background: rgba(255,255,255,.84) !important;
                box-shadow: 0 24px 60px rgba(15,23,42,.18) !important;
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
            }
            .warehouse-auth-brand-link { margin-bottom: 1rem; }
            .warehouse-auth-theme .warehouse-auth-shell {
                background:
                    radial-gradient(circle at 18% 18%, rgba(15,159,168,.2), transparent 30%),
                    radial-gradient(circle at 84% 78%, rgba(249,115,22,.1), transparent 28%),
                    linear-gradient(135deg, #07111f, #091827) !important;
            }
            .warehouse-auth-theme .warehouse-auth-shell::after { background: rgba(2,8,18,.24); }
            .warehouse-auth-theme .warehouse-auth-card {
                background: linear-gradient(180deg,rgba(18,48,65,.91),rgba(11,29,43,.94)) !important;
                border-color: rgba(148,163,184,.2) !important;
            }
            @media (max-width: 639px) {
                .warehouse-auth-shell { padding: 18px 14px; justify-content: center; }
                .warehouse-auth-card { padding: 24px 20px !important; border-radius: 18px !important; }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 warehouse-auth-shell">
            @unless(request()->routeIs('login'))
            <div class="warehouse-auth-brand-link">
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>
            @endunless

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg warehouse-auth-card {{ request()->routeIs('login') ? 'warehouse-login-card' : '' }}">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
