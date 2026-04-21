<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category' => 'required|in:hardware,software,network,account,other',
            'priority' => 'required|in:low,medium,high,critical',
            'department' => 'required|in:it,hr,finance,operations',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:5120',
            'due_date' => 'nullable|date|after:now',
        ]);

        // Create the ticket (for now, we'll store in session)
        $ticket = [
            'id' => rand(1000, 9999),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'department' => $validated['department'],
            'status' => 'open',
            'assigned_to' => null,
            'due_date' => $validated['due_date'] ?? null,
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->name,
            'created_at' => now()->format('Y-m-d H:i:s'),
            'updated_at' => now()->format('Y-m-d H:i:s'),
        ];

        // Handle file upload if present
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('attachments', $filename, 'public');
            $ticket['attachment'] = $filename;
        }

        // Store in session (for demo purposes)
        $tickets = session('tickets', []);
        $tickets[] = $ticket;
        session(['tickets' => $tickets]);

        return redirect('/tickets')->with('success', 'Ticket created successfully!');
    }

    public function index()
    {
        $tickets = session('tickets', []);
        return view('tickets.index', compact('tickets'));
    }

    public function show($id)
    {
        $tickets = session('tickets', []);
        $ticket = collect($tickets)->firstWhere('id', $id);
        
        if (!$ticket) {
            abort(404);
        }

        return view('tickets.show', compact('ticket'));
    }

    public function edit($id)
    {
        $tickets = session('tickets', []);
        $ticket = collect($tickets)->firstWhere('id', $id);
        
        if (!$ticket) {
            abort(404);
        }

        // Check if user can edit this ticket
        if (!$this->canEditTicket($ticket)) {
            abort(403, 'You do not have permission to edit this ticket.');
        }

        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $tickets = session('tickets', []);
        $ticketIndex = collect($tickets)->search(function ($ticket) use ($id) {
            return $ticket['id'] == $id;
        });

        if ($ticketIndex === false) {
            abort(404);
        }

        $ticket = $tickets[$ticketIndex];

        // Check if user can edit this ticket
        if (!$this->canEditTicket($ticket)) {
            abort(403, 'You do not have permission to edit this ticket.');
        }

        // Check if closing ticket
        if ($request->has('close_ticket')) {
            $tickets[$ticketIndex]['status'] = 'closed';
            $tickets[$ticketIndex]['updated_at'] = now()->format('Y-m-d H:i:s');
            session(['tickets' => $tickets]);
            return redirect('/tickets')->with('success', 'Ticket closed successfully!');
        }

        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'category' => 'required|in:hardware,software,network,account,other',
            'priority' => 'required|in:low,medium,high,critical',
            'department' => 'required|in:it,hr,finance,operations',
            'status' => 'required|in:open,assigned,in-progress,pending,resolved,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date|after:now',
        ]);

        // Update ticket
        $tickets[$ticketIndex] = array_merge($tickets[$ticketIndex], [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'department' => $validated['department'],
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'updated_at' => now()->format('Y-m-d H:i:s'),
        ]);

        session(['tickets' => $tickets]);

        return redirect('/tickets')->with('success', 'Ticket updated successfully!');
    }

    private function canEditTicket($ticket)
    {
        $user = Auth::user();

        // Super Admin can edit all tickets
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admin can edit all tickets
        if ($user->isAdmin()) {
            return true;
        }

        // Manager can edit tickets in their department
        if ($user->isManager()) {
            return true; // For demo, managers can edit all tickets
        }

        // Agent can edit tickets they created or assigned to them
        if ($user->isAgent()) {
            return $ticket['user_id'] == $user->id; // Can edit their own tickets
        }

        // Regular user can only edit their own tickets
        return $ticket['user_id'] == $user->id;
    }

    public static function canUserEditTicket($ticket)
    {
        $user = Auth::user();

        // Super Admin can edit all tickets
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admin can edit all tickets
        if ($user->isAdmin()) {
            return true;
        }

        // Manager can edit tickets in their department
        if ($user->isManager()) {
            return true; // For demo, managers can edit all tickets
        }

        // Agent can edit tickets they created or assigned to them
        if ($user->isAgent()) {
            return $ticket['user_id'] == $user->id; // Can edit their own tickets
        }

        // Regular user can only edit their own tickets
        return $ticket['user_id'] == $user->id;
    }
}
