<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

class TicketRatedNotification extends BaseNotification
{
    protected $settingsFlag = 'ticket_rated_notification';

    public $ticket;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     *
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('notification.ticketRated').": #{$this->ticket->id}: {$this->ticket->title}")
            ->replyTo(config('mail.fetch.username'))
            ->view('emails.ticketRated', [
                    'title'  => __('notification.ticketRated'),
                    'ticket' => $this->ticket,
                    'url'    => route('tickets.show', $this->ticket),
                ]
            );
    }

    public function toSlack($notifiable)
    {
        return (new BaseTicketSlackMessage($this->ticket, $notifiable))
            ->content(__('notification.ticketRated').': '.$this->ticket->rating);
    }
}
