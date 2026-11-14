<?php

namespace App\Http\Controllers;

use App\Ticket;

class TicketsTagsController extends TagsController
{
    public function store(Ticket $ticket)
    {
        return $this->attachTag($ticket);
    }

    public function destroy(Ticket $ticket, $tag)
    {
        return $this->detachTag($ticket, $tag);
    }
}
