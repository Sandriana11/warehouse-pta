<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TicketsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Ticket::with(['asset', 'user', 'technician'])
            ->latest()
            ->get()
            ->map(function ($ticket) {
                return [
                    'ticket_number' => $ticket->ticket_number,
                    'subject' => $ticket->title,
                    'category' => ucwords(str_replace('_', ' ', $ticket->category)),
                    'requester' => $ticket->user->name ?? '-',
                    'department' => $ticket->user->department->name ?? '-',
                    'asset' => $ticket->asset->asset_name ?? 'General IT Issue',
                    'priority' => ucfirst($ticket->priority),
                    'status' => ucwords(str_replace('_', ' ', $ticket->status)),
                    'assigned_to' => $ticket->technician->name ?? '-',
                    'description' => $ticket->description,
                    'root_cause' => $ticket->root_cause,
                    'action_taken' => $ticket->action_taken,
                    'resolution_summary' => $ticket->resolution_summary,
                    'created_at' => optional($ticket->created_at)->format('d M Y H:i'),
                    'closed_at' => optional($ticket->closed_at)->format('d M Y H:i'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Ticket No',
            'Subject',
            'Category',
            'Requester',
            'Department',
            'Asset',
            'Priority',
            'Status',
            'Assigned To',
            'Description',
            'Root Cause',
            'Action Taken',
            'Resolution Summary',
            'Created At',
            'Closed At',
        ];
    }
}