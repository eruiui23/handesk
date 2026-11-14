<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class RateTicket extends BaseNotification
{
    protected $checksShouldBeNotified = true;
    protected $usesSlack = false;

    public $ticket;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('notification.rateTicket').": #{$this->ticket->id}: {$this->ticket->title}")
            ->replyTo(config('mail.fetch.username'))
            ->view('emails.rateTicket', [
                    'title'   => __('notification.rateTicket'),
                    'ticket'  => $this->ticket,
                    'url'     => route('requester.tickets.rate', $this->ticket->public_token),
                ]
            );
    }
}
