<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Helpdesk Ticket Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #111827;
        }

        h2 {
            margin: 0 0 4px 0;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 5px;
            vertical-align: top;
        }

        .small {
            font-size: 8px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <h2>Helpdesk Ticket Report</h2>

    <div class="subtitle">
        Generated at {{ now()->format('d M Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ticket No</th>
                <th>Subject</th>
                <th>Category</th>
                <th>Requester</th>
                <th>Department</th>
                <th>Asset</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Created</th>
                <th>Closed</th>
            </tr>
        </thead>

        <tbody>
            @forelse($tickets as $index => $ticket)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ticket->ticket_number }}</td>
                    <td>
                        <strong>{{ $ticket->title }}</strong>
                        <br>
                        <span class="small">
                            {{ \Illuminate\Support\Str::limit($ticket->description, 80) }}
                        </span>
                    </td>
                    <td>{{ ucwords(str_replace('_', ' ', $ticket->category ?? '-')) }}</td>
                    <td>{{ $ticket->user->name ?? '-' }}</td>
                    <td>{{ $ticket->user->department->name ?? '-' }}</td>
                    <td>
                        {{ $ticket->asset->asset_code ?? '-' }}
                        <br>
                        <span class="small">
                            {{ $ticket->asset->asset_name ?? 'General IT Issue' }}
                        </span>
                    </td>
                    <td>{{ ucfirst($ticket->priority ?? '-') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $ticket->status ?? '-')) }}</td>
                    <td>{{ $ticket->technician->name ?? '-' }}</td>
                    <td>{{ optional($ticket->created_at)->format('d M Y H:i') }}</td>
                    <td>{{ optional($ticket->closed_at)->format('d M Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align: center; padding: 20px;">
                        No ticket data found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
