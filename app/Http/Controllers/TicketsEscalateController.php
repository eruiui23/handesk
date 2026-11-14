<?php

namespace App\Http\Controllers;

use App\Ticket;

class TicketsEscalateController extends Controller
{
    public function store(Ticket $ticket)
    {
        $ticket->setLevel(Ticket::LEVEL_ESCALATED);

        return redirect()->route('tickets.index');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->setLevel(Ticket::LEVEL_NORMAL);

        return redirect()->route('tickets.index');
    }
}
