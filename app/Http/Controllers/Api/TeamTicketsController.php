<?php

namespace App\Http\Controllers\Api;

use App\Team;
use App\Ticket;

class TeamTicketsController extends ApiController
{
    public function index(Team $team)
    {
        if (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_SOLVED]) {
            $tickets = $team->solvedTickets();
        } elseif (request('status') == Ticket::STATUS_NAMES[Ticket::STATUS_CLOSED]) {
            $tickets = $team->closedTickets();
        } else {
            $tickets = $team->openTickets();
        }

        if (request('count')) {
            return $this->respond(['count' => $tickets->count()]);
        }

        return $this->respond($tickets->get());
    }
}
