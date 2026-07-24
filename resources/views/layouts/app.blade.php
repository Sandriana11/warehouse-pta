<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warehouse PTA')</title>
    @include('layouts.partials.favicon')

    <script>
        (function () {
            var theme = 'light';
            try {
                var savedTheme = localStorage.getItem('warehouse_theme');
                if (savedTheme === 'dark-logistics') theme = savedTheme;
            } catch (error) {}
            document.documentElement.dataset.theme = theme;
            document.documentElement.classList.toggle('warehouse-theme', theme === 'dark-logistics');
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/warehouse-theme.css') }}">
    <script src="{{ asset('js/warehouse-theme.js') }}" defer></script>

    <script>
        (function () {
            try {
                if (window.matchMedia('(min-width: 992px)').matches &&
                    localStorage.getItem('warehouse_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-state-collapsed');
                }
            } catch (error) {}
        })();
    </script>

    <style>
        :root {
            --warehouse-sidebar-width: 230px;
            --warehouse-sidebar-transition: 250ms ease;
        }

        body {
            margin: 0;
            background-color: #F4F6F9;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--warehouse-sidebar-width);
            flex: 0 0 var(--warehouse-sidebar-width);
            background: linear-gradient(180deg, #2F6B63 0%, #143B45 50%, #050B16 100%);
            color: white;
            min-height: 100vh;
            padding: 18px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
            transition: width var(--warehouse-sidebar-transition),
                        flex-basis var(--warehouse-sidebar-transition),
                        padding var(--warehouse-sidebar-transition),
                        transform var(--warehouse-sidebar-transition);
            z-index: 1030;
        }

        html.sidebar-state-collapsed .sidebar {
            width: 0;
            flex-basis: 0;
            padding-left: 0;
            padding-right: 0;
            transform: translateX(-100%);
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 26px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #d1d5db;
            padding: 11px 14px;
            border-radius: 12px;
            transition: 0.2s;
            font-size: 14px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu .active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            width: 0;
            transition: width var(--warehouse-sidebar-transition), flex var(--warehouse-sidebar-transition);
        }

        .top-navbar {
            height: 68px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .navbar-heading {
            min-width: 0;
        }

        .navbar-title-wrap {
            min-width: 0;
        }

        .sidebar-toggle-btn {
            width: 40px;
            height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #243b53;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            font-size: 1.45rem;
            transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .sidebar-toggle-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .sidebar-toggle-btn:focus-visible {
            outline: 3px solid rgba(79, 110, 247, .35);
            outline-offset: 2px;
        }

        .sidebar-backdrop {
            display: none;
        }

        .content {
            padding: 22px;
            width: 100%;
            overflow-x: hidden;
        }

        .card {
            border-radius: 14px;
        }

        .chart-box {
            height: 260px;
            position: relative;
        }

        .chart-box canvas {
            max-height: 260px !important;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
        }

        .profile-circle {
            width: 38px;
            height: 38px;
            background-color: #4F6EF7;
            border-radius: 50%;
        }

        .pagination svg,
        nav[role="navigation"] svg {
            width: 18px !important;
            height: 18px !important;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .action-buttons .btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                width: min(var(--warehouse-sidebar-width), 86vw);
                height: 100dvh;
                flex-basis: auto;
                padding: 18px;
                transform: translateX(-100%);
                box-shadow: 12px 0 30px rgba(5, 11, 22, .25);
            }

            html.sidebar-state-collapsed .sidebar {
                width: min(var(--warehouse-sidebar-width), 86vw);
                padding: 18px;
            }

            body.mobile-sidebar-open {
                overflow: hidden;
            }

            body.mobile-sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1025;
                border: 0;
                padding: 0;
                background: rgba(5, 11, 22, .52);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity var(--warehouse-sidebar-transition), visibility var(--warehouse-sidebar-transition);
            }

            body.mobile-sidebar-open .sidebar-backdrop {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            .content {
                padding: 16px;
            }

            .top-navbar {
                padding-inline: 14px;
            }

            .navbar-subtitle {
                display: none;
            }

            .navbar-right {
                gap: .35rem !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="warehouse-app">

<div class="wrapper">
    @include('layouts.sidebar')

    <button type="button" class="sidebar-backdrop" id="sidebarBackdrop"
            aria-label="Close sidebar" tabindex="-1"></button>

    <div class="main-content">
        @include('layouts.navbar')

        <div class="content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const storageKey = 'warehouse_sidebar_collapsed';
    const desktopQuery = window.matchMedia('(min-width: 992px)');
    const root = document.documentElement;
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('warehouseSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!toggle || !sidebar || !backdrop) return;

    function desktopCollapsed() {
        return root.classList.contains('sidebar-state-collapsed');
    }

    function mobileOpen() {
        return document.body.classList.contains('mobile-sidebar-open');
    }

    function updateAria() {
        toggle.setAttribute('aria-expanded', String(desktopQuery.matches ? !desktopCollapsed() : mobileOpen()));
        backdrop.setAttribute('aria-hidden', String(!mobileOpen()));
    }

    function closeMobile(restoreFocus) {
        document.body.classList.remove('mobile-sidebar-open');
        updateAria();
        if (restoreFocus) toggle.focus();
    }

    toggle.addEventListener('click', function () {
        if (desktopQuery.matches) {
            const collapsed = root.classList.toggle('sidebar-state-collapsed');
            try { localStorage.setItem(storageKey, String(collapsed)); } catch (error) {}
            updateAria();
            return;
        }

        document.body.classList.toggle('mobile-sidebar-open');
        updateAria();
        if (mobileOpen()) sidebar.querySelector('a')?.focus();
    });

    backdrop.addEventListener('click', function () { closeMobile(true); });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !desktopQuery.matches && mobileOpen()) closeMobile(true);
    });

    sidebar.addEventListener('click', function (event) {
        if (!desktopQuery.matches && event.target.closest('a')) closeMobile(false);
    });

    function handleBreakpointChange() {
        document.body.classList.remove('mobile-sidebar-open');
        if (desktopQuery.matches) {
            try {
                root.classList.toggle('sidebar-state-collapsed', localStorage.getItem(storageKey) === 'true');
            } catch (error) {}
        }
        updateAria();
    }

    desktopQuery.addEventListener?.('change', handleBreakpointChange);
    updateAria();
});
</script>

@stack('scripts')

</body>
</html>
