<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AssetDesk')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Custom Style --}}
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F4F6F9;
            font-family: 'Segoe UI', sans-serif;
        }

        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 260px;
            background: linear-gradient(
                180deg,
                #2F6B63 0%,
                #143B45 50%,
                #050B16 100%
            );
            color: white;
            min-height: 100vh;
            padding: 20px;
            flex-shrink: 0;
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #d1d5db;
            padding: 12px 15px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-menu .active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }

        /* ================= MAIN ================= */

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ================= NAVBAR ================= */

        .top-navbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .top-navbar h5 {
            margin: 0;
            font-weight: 600;
            color: #111827;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-circle {
            width: 40px;
            height: 40px;
            background-color: #4F6EF7;
            border-radius: 50%;
        }

        /* ================= CONTENT ================= */

        .content {
            padding: 25px;
            width: 100%;
            overflow-x: hidden;
        }

        /* ================= CARD ================= */

        .dashboard-card {
            background: white;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.08);
        }

        /* ================= TABLE FIX ================= */

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
        }

        /* ================= PAGINATION FIX ================= */

        .pagination {
            margin-bottom: 0;
        }

        .pagination svg {
            width: 18px !important;
            height: 18px !important;
        }

        nav[role="navigation"] svg {
            width: 18px !important;
            height: 18px !important;
        }

        nav[role="navigation"] p {
            margin-bottom: 0;
        }

        nav[role="navigation"] .flex {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span {
            text-decoration: none;
        }

        /* ================= BUTTON / ICON FIX ================= */

        .btn i {
            line-height: 1;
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

        /* ================= RESPONSIVE ================= */

        @media (max-width: 992px) {
            .sidebar {
                width: 220px;
            }

            .content {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')

</head>
<body>

<div class="wrapper">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    <div class="main-content">

        {{-- NAVBAR --}}
        @include('layouts.navbar')

        {{-- CONTENT --}}
        <div class="content">
            @yield('content')
        </div>

    </div>

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>