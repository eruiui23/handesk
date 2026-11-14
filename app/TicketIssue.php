<?php

namespace App;

use App\Services\IssueCreator;
use Illuminate\Support\Str;

class TicketIssue
{
    protected $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function create(IssueCreator $issueCreator, $repository, $user)
    {
        $repo  = explode('/', $repository);
        $issue = $issueCreator->createIssue(
            $repo[0],
            $repo[1],
            $this->ticket->subject ?? $this->ticket->title,
            'Issue from ticket: '.route('tickets.show', $this->ticket)."   \n\r".($this->ticket->summary ?? $this->ticket->body)
        );
        $issueUrl = "https://bitbucket.org/{$repository}/issues/{$issue->id}";
        $this->ticket->addNote($user, "Issue created {$issueUrl} with id #{$issue->id}");
        TicketEvent::make($this->ticket, "Issue created #{$issue->id} at {$repository}", $user);

        return $issue;
    }

    public function note()
    {
        return $this->ticket->commentsAndNotes->first(function ($comment) {
            return Str::startsWith($comment->body, 'Issue created');
        });
    }

    public function id()
    {
        $issueNote = $this->note();
        if (! $issueNote) {
            return null;
        }

        return substr($issueNote->body, strpos($issueNote->body, '#') + 1);
    }

    public function url()
    {
        $issueNote = $this->note();
        if (! $issueNote) {
            return null;
        }
        $start = strpos($issueNote->body, 'https://');
        $end   = strpos($issueNote->body, 'with id');

        return substr($issueNote->body, $start, $end - $start);
    }
}
