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
        $query = Ticket::with([
            'asset',
            'user',
            'technician',
        ])->latest();

        if (Auth::user()->role === 'user') {
            $query->where('user_id', Auth::id());
        }

        $tickets = $query->get();

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        if (Auth::user()->role === 'user') {
            $assets = Asset::with(['category', 'assignedUser'])
                ->where('assigned_user_id', Auth::id())
                ->get();
        } else {
            $assets = Asset::with(['category', 'assignedUser'])
                ->orderBy('asset_code')
                ->get();
        }

        $users = User::whereIn('role', ['super_admin', 'admin', 'it_support'])
            ->orderBy('name')
            ->get();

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
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        if (Auth::user()->role === 'user' && $request->filled('asset_id')) {
            Asset::where('id', $request->asset_id)
                ->where('assigned_user_id', Auth::id())
                ->firstOrFail();
        }

        $data = [
            'ticket_number' => 'TCK-' . now()->format('YmdHis'),
            'asset_id' => $request->asset_id,
            'user_id' => Auth::id(),
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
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
        if (Auth::user()->role === 'user' && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $ticket->load([
            'asset',
            'user',
            'technician',
        ]);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        if (Auth::user()->role === 'user' && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        if (Auth::user()->role === 'user') {
            $assets = Asset::with(['category', 'assignedUser'])
                ->where('assigned_user_id', Auth::id())
                ->get();
        } else {
            $assets = Asset::with(['category', 'assignedUser'])
                ->orderBy('asset_code')
                ->get();
        }

        $users = User::whereIn('role', ['super_admin', 'admin', 'it_support'])
            ->orderBy('name')
            ->get();

        return view('tickets.edit', compact('ticket', 'assets', 'users'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (Auth::user()->role === 'user' && $ticket->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:open,in_progress,pending,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        if (Auth::user()->role === 'user') {
            if ($request->filled('asset_id')) {
                Asset::where('id', $request->asset_id)
                    ->where('assigned_user_id', Auth::id())
                    ->firstOrFail();
            }

            $data = $request->only([
                'asset_id',
                'title',
                'description',
                'priority',
            ]);
        } else {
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
        }

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('tickets', 'public');
        }

        $ticket->update($data);

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Ticket updated successfully.');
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
}