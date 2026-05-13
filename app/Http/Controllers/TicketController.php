<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['asset', 'user', 'technician'])
            ->latest()
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $assets = Asset::with(['category', 'assignedUser'])->get();
        $users = User::all();

        return view('tickets.create', compact('assets', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        Ticket::create([
            'ticket_number' => 'TCK-' . now()->format('YmdHis'),
            'asset_id' => $request->asset_id,
            'user_id' => Auth::id(),
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
        ]);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['asset', 'user', 'technician']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $assets = Asset::all();
        $users = User::all();

        return view('tickets.edit', compact('ticket', 'assets', 'users'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:open,in_progress,pending,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $data = $request->only([
            'asset_id',
            'title',
            'description',
            'priority',
            'status',
            'assigned_to',
        ]);

        if ($request->status === 'resolved' && !$ticket->resolved_at) {
            $data['resolved_at'] = now();
        }

        $ticket->update($data);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }
}