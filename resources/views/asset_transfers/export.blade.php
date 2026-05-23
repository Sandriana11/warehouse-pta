<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Asset Transfer</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .header-table td {
            border: 1px solid #ddd;
            padding: 10px;
            vertical-align: middle;
        }

        .logo-box {
            width: 130px;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            color: #168047;
            line-height: 1.5;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }

        .company-info {
            text-align: center;
            font-size: 13px;
            line-height: 1.7;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            margin: 28px 0 8px;
        }

        h2 {
            text-align: center;
            font-size: 20px;
            margin: 0 0 26px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: #eeeeee;
            font-weight: bold;
            text-align: left;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #d9d9d9;
            padding: 7px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

<table class="header-table">
    <tr>
        <td class="logo-box">
            PAKARTI<br>
            TIRTOAGUNG
        </td>

        <td>
            <div class="company-name">PT PAKARTI TIRTOAGUNG</div>
            <div class="company-info">
                Jl. Raya Tengah No. 4 - Ps. Rebo Jakarta Timur Tlp. (021) 87783422 / 87783423. Faksimili (021)8403133<br>
                Website: www.pakarti.com Email: Info@pakarti.com
            </div>
        </td>
    </tr>
</table>

<h1>LAPORAN ASSET TRANSFER</h1>
<h2>Tanggal: {{ now()->translatedFormat('d F Y') }}</h2>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:30px;">No</th>
            <th>No Inventaris</th>
            <th>Nama Barang</th>
            <th>Serial Number</th>
            <th>Dari User</th>
            <th>Ke User</th>
            <th>Dari Dept</th>
            <th>Ke Dept</th>
            <th>Dari Lokasi</th>
            <th>Ke Lokasi</th>
            <th>Tgl Transfer</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($transfers as $transfer)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $transfer->asset->asset_code ?? '-' }}</td>
                <td>{{ $transfer->asset->asset_name ?? '-' }}</td>
                <td>{{ $transfer->asset->serial_number ?? '-' }}</td>
                <td>{{ $transfer->fromUser->name ?? '-' }}</td>
                <td>{{ $transfer->toUser->name ?? '-' }}</td>
                <td>{{ $transfer->fromDepartment->name ?? '-' }}</td>
                <td>{{ $transfer->toDepartment->name ?? '-' }}</td>
                <td>{{ $transfer->fromLocation->name ?? '-' }}</td>
                <td>{{ $transfer->toLocation->name ?? '-' }}</td>
                <td>
                    {{ !empty($transfer->transfer_date)
                        ? \Carbon\Carbon::parse($transfer->transfer_date)->format('d M Y')
                        : optional($transfer->created_at)->format('d M Y') }}
                </td>
                <td>{{ $transfer->notes ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" class="text-center">
                    Data asset transfer tidak ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>