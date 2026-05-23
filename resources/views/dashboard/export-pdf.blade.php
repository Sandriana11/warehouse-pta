<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Inventaris</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        h2 {
            margin-bottom: 4px;
        }

        .text-muted {
            color: #6B7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        th {
            background: #F3F4F6;
            color: #374151;
            font-weight: bold;
        }

        th, td {
            border: 1px solid #E5E7EB;
            padding: 7px;
            text-align: left;
        }

        .section-title {
            margin-top: 24px;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <h2>Dashboard Inventaris</h2>
    <div class="text-muted">
        Exported at {{ now()->format('d M Y H:i') }}
    </div>

    <div class="section-title">Assets</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Asset</th>
                <th>Code</th>
                <th>Serial Number</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($assets as $asset)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $asset->name ?? $asset->asset_name ?? '-' }}</td>
                    <td>{{ $asset->asset_code ?? $asset->code ?? '-' }}</td>
                    <td>{{ $asset->serial_number ?? '-' }}</td>
                    <td>{{ $asset->status ?? '-' }}</td>
                    <td>{{ optional($asset->created_at)->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No asset data found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Tickets</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ticket</th>
                <th>Title</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ticket->ticket_number ?? $ticket->code ?? $ticket->id }}</td>
                    <td>{{ $ticket->title ?? $ticket->subject ?? '-' }}</td>
                    <td>{{ $ticket->priority ?? '-' }}</td>
                    <td>{{ $ticket->status ?? '-' }}</td>
                    <td>{{ optional($ticket->created_at)->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No ticket data found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>