<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asset Label - {{ $asset->asset_code }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .label-card {
            width: 380px;
            background: #ffffff;
            border: 2px solid #111827;
            border-radius: 14px;
            padding: 18px;
            margin: auto;
        }

        .company {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 14px;
        }

        .qr {
            text-align: center;
            margin-bottom: 14px;
        }

        .info {
            font-size: 13px;
            line-height: 1.7;
        }

        .info strong {
            display: inline-block;
            width: 95px;
        }

        .print-btn {
            margin-top: 20px;
            text-align: center;
        }

        .btn {
            background: #4F6EF7;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-btn {
                display: none;
            }

            .label-card {
                margin: 0;
            }
        }
    </style>
</head>
<body>

<div class="label-card">

    <div class="company">
        PT PAKARTI TIRTOAGUNG
    </div>

    <div class="title">
        ASSET LABEL
    </div>

    <div class="qr">
        {!! QrCode::size(140)->generate(route('assets.show', $asset->id)) !!}
    </div>

    <div class="info">
        <div><strong>Code</strong>: {{ $asset->asset_code }}</div>
        <div><strong>Name</strong>: {{ $asset->asset_name }}</div>
        <div><strong>Category</strong>: {{ $asset->category->name ?? '-' }}</div>
        <div><strong>Brand</strong>: {{ $asset->brand->name ?? '-' }}</div>
        <div><strong>Location</strong>: {{ $asset->location->name ?? '-' }}</div>
        <div><strong>User</strong>: {{ $asset->assignedUser->name ?? '-' }}</div>
    </div>

</div>

<div class="print-btn">
    <button onclick="window.print()" class="btn">
        Print Label
    </button>
</div>

</body>
</html>