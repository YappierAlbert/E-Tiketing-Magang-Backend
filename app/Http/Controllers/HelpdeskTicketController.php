<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignTicketRequest;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\User;

class HelpdeskTicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $assignedTo = $request->input('assigned_to');

        $tickets = Ticket::with([
            'user',
            'category',
            'assignedOfficer',
        ])
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($assignedTo, function ($query, $assignedTo) {
                $query->where('assigned_to', $assignedTo);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $officers = User::whereHas('role', function ($query) {
            $query->where('name', 'Petugas');
        })
            ->orderBy('name')
            ->get();

        return view('helpdesk.tickets.index', compact(
            'tickets',
            'officers',
            'status',
            'assignedTo'
        ));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user',
            'category',
            'attachments',
            'assignedOfficer',
        ]);

        $officers = User::whereHas('role', function ($query) {
            $query->where('name', 'Petugas');
        })
            ->orderBy('name')
            ->get();

        return view(
            'helpdesk.tickets.show',
            compact('ticket', 'officers')
        );
    }

    public function assign(
        AssignTicketRequest $request,
        Ticket $ticket
    ) {
        $ticket->update([
            'assigned_to' => $request->assigned_to,
            'assigned_at' => now(),
            'status' => Ticket::STATUS_IN_PROGRESS,
        ]);

        return redirect()
            ->route('helpdesk.tickets.show', $ticket)
            ->with(
                'success',
                'Ticket berhasil ditugaskan kepada petugas.'
            );
    }
}
