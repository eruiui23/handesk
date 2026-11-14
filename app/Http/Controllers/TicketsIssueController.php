<?php

namespace App\Http\Controllers;

use App\Services\IssueCreator;
use App\Ticket;

class TicketsIssueController extends Controller
{
    public function store(IssueCreator $issueCreator, Ticket $ticket)
    {
        $this->authorize('create-issue', $ticket);
        $this->validateSubjectAndSummary($ticket);
        $this->validateIssueNotAlreadyCreated($ticket);
        $ticket->issue()->create($issueCreator, request('repository'), auth()->user());

        return back();
    }

    private function validateSubjectAndSummary($ticket)
    {
        if (! $ticket->summary || ! $ticket->subject) {
            throw new \Exception('No subject or summary defined');
        }
    }

    private function validateIssueNotAlreadyCreated($ticket)
    {
        if ($ticket->issue()->id()) {
            throw new \Exception('Issue already created');
        }
    }
}
