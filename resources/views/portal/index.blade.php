<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PTA System Portal</title>
    @include('layouts.partials.favicon')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #14532d);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .portal-wrapper {
            width: 100%;
            max-width: 980px;
            padding: 30px;
        }

        .portal-header {
            text-align: center;
            color: #fff;
            margin-bottom: 40px;
        }

        .portal-header h1 {
            font-weight: 800;
            margin-bottom: 10px;
        }

        .portal-header p {
            color: rgba(255,255,255,.75);
        }

        .portal-card {
            background: #fff;
            border-radius: 22px;
            padding: 35px;
            height: 100%;
            box-shadow: 0 20px 50px rgba(0,0,0,.18);
            transition: .25s ease;
            text-decoration: none;
            color: #0f172a;
            display: block;
        }

        .portal-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 70px rgba(0,0,0,.25);
            color: #0f172a;
        }

        .portal-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 22px;
        }

        .inventory-icon {
            background: #e0f2fe;
            color: #0284c7;
        }

        .warehouse-icon {
            background: #dcfce7;
            color: #16a34a;
        }

        .portal-card h4 {
            font-weight: 800;
            margin-bottom: 12px;
        }

        .portal-card p {
            color: #64748b;
            margin-bottom: 22px;
        }

        .portal-btn {
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .footer-text {
            text-align: center;
            margin-top: 35px;
            color: rgba(255,255,255,.65);
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="portal-wrapper">
    <div class="portal-header">
        <h1>PTA System Portal</h1>
        <p>Select system access according to your operational needs</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <a href="{{ route('login') }}" class="portal-card">
                <div class="portal-icon inventory-icon">
                    <i class="bi bi-pc-display"></i>
                </div>

                <h4>Inventory IT</h4>
                <p>
                    Access asset management, IT inventory, borrowing, maintenance,
                    and helpdesk ticketing system.
                </p>

                <span class="portal-btn text-primary">
                    Open Inventory IT <i class="bi bi-arrow-right-circle"></i>
                </span>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('dashboard') }}" class="portal-card">
                <div class="portal-icon warehouse-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h4>Web Warehouse</h4>
                <p>
                    Access warehouse system for stock, material, item movement,
                    and warehouse operational monitoring.
                </p>

                <span class="portal-btn text-success">
                    Open Warehouse <i class="bi bi-arrow-right-circle"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="footer-text">
        © {{ date('Y') }} PT Pakarti Tirtoagung. Internal System Portal.
    </div>
</div>

</body>
</html>
