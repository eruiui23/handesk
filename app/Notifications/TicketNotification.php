<?php

namespace App\Notifications;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

abstract class TicketNotification extends BaseNotification implements ShouldQueue
{
    public $ticket;

    protected $subjectKey;
    protected $titleKey;
    protected $slackKey;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }

    protected function mailTitle($notifiable)
    {
        return __($this->titleKey);
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject(__($this->subjectKey).": #{$this->ticket->id}: {$this->ticket->title}")
            ->replyTo(config('mail.fetch.username'))
            ->view('emails.ticket', [
                'title'  => $this->mailTitle($notifiable),
                'ticket' => $this->ticket,
                'url'    => route('tickets.show', $this->ticket),
            ]);
        if ($this->ticket->requester->email) {
            $mail->from($this->ticket->requester->email, $this->ticket->requester->name);
        }

        return $mail;
    }

    public function toSlack($notifiable)
    {
        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
                ->content(__($this->slackKey));
    }
}
