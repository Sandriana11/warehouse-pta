<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warehouse PTA')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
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
            width: 230px;
            background: linear-gradient(180deg, #2F6B63 0%, #143B45 50%, #050B16 100%);
            color: white;
            min-height: 100vh;
            padding: 18px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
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

        @media (max-width: 992px) {
            .sidebar {
                width: 210px;
            }

            .content {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="wrapper">
    @include('layouts.sidebar')

    <div class="main-content">
        @include('layouts.navbar')

        <div class="content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>