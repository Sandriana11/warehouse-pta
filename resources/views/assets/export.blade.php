<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>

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
            width: 110px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #3c8b5a;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .company-info {
            text-align: center;
            font-size: 13px;
            line-height: 1.6;
        }

        h1 {
            text-align: center;
            font-size: 24px;
            margin: 10px 0;
        }

        h2 {
            text-align: center;
            font-size: 20px;
            margin: 10px 0 20px;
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
            padding: 8px;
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

<h1>LAPORAN INVENTARIS</h1>
<h2>Tanggal: {{ now()->translatedFormat('d F Y') }}</h2>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:35px;">No</th>
            <th>No Inventaris</th>
            <th>Nama Barang</th>
            <th>Serial Number</th>
            <th>Kategori</th>
            <th>Brand</th>
            <th>Department</th>
            <th>Lokasi</th>
            <th>Pengguna</th>
            <th>Status</th>
            <th>Tahun</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($assets as $asset)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $asset->asset_code ?? '-' }}</td>
                <td>{{ $asset->asset_name ?? '-' }}</td>
                <td>{{ $asset->serial_number ?? '-' }}</td>
                <td>{{ $asset->category->name ?? '-' }}</td>
                <td>{{ $asset->brand->name ?? '-' }}</td>
                <td>{{ $asset->department->name ?? '-' }}</td>
                <td>{{ $asset->locations->pluck('name')->join(', ') ?: ($asset->location->name ?? '-') }}</td>
                <td>{{ $asset->assignedUser->name ?? '-' }}</td>
                <td>{{ ucwords(str_replace('_', ' ', $asset->status ?? '-')) }}</td>
                <td class="text-center">
                    @if(!empty($asset->purchase_date))
                        {{ \Carbon\Carbon::parse($asset->purchase_date)->format('Y') }}
                    @else
                        {{ optional($asset->created_at)->format('Y') }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11" class="text-center">
                    Data inventaris tidak ditemukan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
