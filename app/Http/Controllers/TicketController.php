<?php

namespace App\Http\Controllers;

use App\Exports\TicketsExport;
use App\Models\Asset;
use App\Models\Ticket;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TicketController extends Controller
{
    public function index()
    {
        $query = Ticket::with([
            'asset',
            'asset.assignedUser',
            'user',
            'user.department',
            'user.jobTitle',
            'technician',
            'closer',
            'canceller',
        ])->latest();

        if (Auth::user()->role === 'user') {
            $query->where('user_id', Auth::id());
        }

        $tickets = $query->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $assets = $this->getAvailableAssets();

        $users = User::whereIn('role', ['super_admin', 'admin', 'it_support'])
            ->orderBy('name')
            ->get();

        $autoPriority = Auth::user()->ticketPriorityByJobTitle();

        return view('tickets.create', compact('assets', 'users', 'autoPriority'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $this->authorizeAssetAccess($request->asset_id);

        $data = [
            'ticket_number' => $this->generateTicketNumber(),
            'asset_id' => $request->asset_id,
            'user_id' => Auth::id(),
            'assigned_to' => Auth::user()->role === 'user' ? null : $request->assigned_to,
            'category' => $request->category,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => Auth::user()->ticketPriorityByJobTitle(),
            'status' => 'open',
            'progress_started_at' => null,
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('tickets', 'public');
        }

        Ticket::create($data);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeTicketAccess($ticket);

        $ticket->load([
            'asset',
            'asset.assignedUser',
            'asset.department',
            'asset.location',
            'user',
            'user.department',
            'user.jobTitle',
            'technician',
            'closer',
            'canceller',
        ]);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        if (Auth::user()->role === 'user') {
            abort(403, 'Users are not allowed to edit submitted tickets.');
        }

        $ticket->load(['user', 'user.department', 'user.jobTitle']);

        $assets = $this->getAvailableAssets();

        $users = User::whereIn('role', ['super_admin', 'admin', 'it_support'])
            ->orderBy('name')
            ->get();

        return view('tickets.edit', compact('ticket', 'assets', 'users'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (Auth::user()->role === 'user') {
            abort(403, 'Users are not allowed to update submitted tickets.');
        }

        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical,vip',
            'status' => 'required|in:open,in_progress,pending,escalated,resolved,closed,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
            'root_cause' => 'nullable|string',
            'action_taken' => 'nullable|string',
            'resolution_summary' => 'nullable|string',
            'user_confirmation' => 'nullable|boolean',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $data = $request->only([
            'asset_id',
            'category',
            'title',
            'description',
            'priority',
            'status',
            'assigned_to',
            'root_cause',
            'action_taken',
            'resolution_summary',
        ]);

        $data['user_confirmation'] = $request->boolean('user_confirmation');

        if ($request->status === 'in_progress' && empty($ticket->progress_started_at)) {
            $data['progress_started_at'] = now();
        }

        if (in_array($request->status, ['resolved', 'closed'])) {
            if (empty($ticket->progress_started_at)) {
                $data['progress_started_at'] = now();
            }

            $data['resolved_at'] = $ticket->resolved_at ?: now();
        }

        if ($request->status === 'closed') {
            $data['closed_at'] = $ticket->closed_at ?: now();
            $data['closed_by'] = $ticket->closed_by ?: Auth::id();
        }

        if ($request->status === 'cancelled') {
            $data['cancelled_at'] = $ticket->cancelled_at ?: now();
            $data['cancelled_by'] = $ticket->cancelled_by ?: Auth::id();

            if (empty($ticket->cancel_reason)) {
                $data['cancel_reason'] = 'Cancelled by administrator or IT support.';
            }
        }

        if (! in_array($request->status, ['resolved', 'closed'])) {
            $data['resolved_at'] = null;
        }

        if ($request->status !== 'closed') {
            $data['closed_at'] = null;
            $data['closed_by'] = null;
            $data['user_confirmation'] = false;
        }

        if ($request->status !== 'cancelled') {
            $data['cancel_reason'] = null;
            $data['cancelled_at'] = null;
            $data['cancelled_by'] = null;
        }

        if ($request->status === 'open') {
            $data['progress_started_at'] = null;
        }

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('tickets', 'public');
        }

        $ticket->update($data);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }

    public function cancelForm(Ticket $ticket)
    {
        $this->authorizeUserCancelAccess($ticket);

        return view('tickets.cancel', compact('ticket'));
    }

    public function cancel(Request $request, Ticket $ticket)
    {
        $this->authorizeUserCancelAccess($ticket);

        $request->validate([
            'cancel_reason' => 'required|string|min:10|max:2000',
        ]);

        $ticket->update([
            'status' => 'cancelled',
            'cancel_reason' => $request->cancel_reason,
            'cancelled_by' => Auth::id(),
            'cancelled_at' => now(),
            'resolved_at' => null,
            'closed_at' => null,
            'closed_by' => null,
            'user_confirmation' => false,
        ]);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket has been cancelled successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        if (Auth::user()->role === 'user') {
            abort(403);
        }

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }

    public function exportExcel()
    {
        if (Auth::user()->role === 'user') {
            abort(403);
        }

        return Excel::download(
            new TicketsExport,
            'helpdesk-tickets-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function exportPdf()
    {
        if (Auth::user()->role === 'user') {
            abort(403);
        }

        $query = Ticket::with([
            'asset',
            'user',
            'user.department',
            'user.jobTitle',
            'technician',
            'closer',
            'canceller',
        ])->latest();

        $tickets = $query->get();

        $pdf = Pdf::loadView('tickets.export-pdf', compact('tickets'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('helpdesk-tickets-' . now()->format('Ymd-His') . '.pdf');
    }

    private function getAvailableAssets()
    {
        if (Auth::user()->role === 'user') {
            return Asset::with(['category', 'assignedUser'])
                ->where('assigned_user_id', Auth::id())
                ->orderBy('asset_code')
                ->get();
        }

        return Asset::with(['category', 'assignedUser'])
            ->orderBy('asset_code')
            ->get();
    }

    private function authorizeTicketAccess(Ticket $ticket): void
    {
        if (Auth::user()->role === 'user' && $ticket->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function authorizeAssetAccess($assetId): void
    {
        if (! Auth::check() || Auth::user()->role !== 'user') {
            return;
        }

        if ($assetId) {
            Asset::where('id', $assetId)
                ->where('assigned_user_id', Auth::id())
                ->firstOrFail();
        }
    }

    private function authorizeUserCancelAccess(Ticket $ticket): void
    {
        if (Auth::user()->role !== 'user') {
            abort(403, 'Only requesters can cancel their own tickets from this page.');
        }

        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'You can only cancel your own ticket.');
        }

        if (! $ticket->canBeCancelledByUser()) {
            abort(403, 'This ticket can no longer be cancelled.');
        }
    }

    private function generateTicketNumber(): string
    {
        $prefix = 'TCK-' . now()->format('Ymd') . '-';

        $lastTicket = Ticket::whereDate('created_at', today())
            ->where('ticket_number', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        $nextNumber = 1;

        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, -4);
            $nextNumber = $lastNumber + 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}