<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Services\TicketService;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', request()->user()->id)
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        abort_unless(
            $ticket->user_id === request()->user()->id,
            403
        );

        $ticket->load([
            'category',
            'attachments',
            'assignedOfficer',
        ]);

        return view(
            'tickets.show',
            compact('ticket')
        );
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'tickets.create',
            compact('categories')
        );
    }

    public function store(
        StoreTicketRequest $request,
        TicketService $ticketService
    ) {
        $category = Category::findOrFail(
            $request->category_id
        );

        $ticket = $ticketService->createTicket(
            $request->user(),
            $category,
            $request->instance_name,
            $request->title,
            $request->description,
            $request->file('attachment')
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Permohonan berhasil dibuat.');
    }
}
