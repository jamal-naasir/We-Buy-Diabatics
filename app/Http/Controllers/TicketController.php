<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    // List all tickets
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $role = auth()->user()->type;
        if($role == 1){
            $tickets = Ticket::with('user')->get() ?? [];
        }else
        {
            $tickets = Ticket::with('user')->where('user_id', auth()->id())->get() ?? [];
        }
        return Inertia::render('Tickets/Index', [
            'tickets' => $tickets,
        ]);
    }

    public function get()
    {
        $tickets = Ticket::all();
        return Inertia::render('Ticket', [
            'tickets' => $tickets,
        ]);
    }


    // Show the form for creating a new ticket
    public function create()
    {
        return Inertia::render('Tickets/Create');
    }

    // Store a newly created ticket
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tickets,email',
            'phone' => 'required|string',
            'description'=> 'required|string',
            'reviews' => 'nullable|string'
        ]);

        $validatedData['user_id'] = auth()->id();

        Ticket::create($validatedData);

        return redirect()->route('tickets.index')->with('success', 'Ticket created successfully.');
    }

    // Show the form for editing a ticket
    public function edit(Ticket $ticket)
    {

        return Inertia::render('Tickets/Edit', [
            'ticket' => $ticket,
        ]);
    }

    // Update the specified ticket
    public function update(Request $request, Ticket $ticket)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tickets,email,' . $ticket->id,
            'phone' => 'required|numeric',
            'description'=> 'required|string',
            'reviews' => 'nullable|string'
            // 'user_id' => auth()->id(),
        ]);


        $ticket->update($validatedData);

        return redirect()->route('tickets.index')->with('success', 'Ticket updated successfully.');
    }

    public function show(Ticket $ticket)
    {
        return Inertia::render('Tickets/Show', [
            'ticket' => $ticket->load('user'),
            'isAdmin' => auth()->user()->type === 1
        ]);
    }
    public function ticketReview(Ticket $ticket, Request $request)
    {
        $ticket->reviews = $request->reviews ?? '';
        $ticket->save();
        return redirect()->route('tickets.index')->with('success', 'Ticket reviewed successfully.');
    }

    // Remove the specified ticket
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
