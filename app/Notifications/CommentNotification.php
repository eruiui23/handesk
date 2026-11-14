<?php

namespace App\Notifications;

use App\Requester;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

abstract class CommentNotification extends BaseNotification implements ShouldQueue
{
    public $ticket;
    public $comment;

    protected $titleKey;

    public function __construct($ticket, $comment)
    {
        $this->ticket  = $ticket;
        $this->comment = $comment;
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject(__($this->titleKey).": #{$this->ticket->id}: {$this->ticket->title}")
            ->replyTo(config('mail.fetch.username'))
            ->view('emails.ticket', [
                'title'   => __($this->titleKey),
                'ticket'  => $this->ticket,
                'comment' => $this->comment,
                'url'     => $notifiable instanceof Requester ? route('requester.tickets.show', $this->ticket->public_token) : route('tickets.show', $this->ticket),
            ]);
        if ($this->shouldUseAgentName()) {
            $mail->from(config('mail.fetch.username'), $this->comment->author()->name);
        }

        return $mail;
    }

    private function shouldUseAgentName()
    {
        return $this->comment->author() instanceof User &&
               $this->comment->author()->email;
    }

    public function toSlack($notifiable)
    {
        return (new BaseTicketSlackMessage(null, $notifiable))
                ->content(__('notification.ticketUpdated'))
                ->attachment(function ($attachment) {
                    $attachment->title($this->ticket->requester->name.': '.$this->ticket->title, route('tickets.show', $this->ticket))
                               ->content(trans_choice('lead.status', 1).': '.__('ticket.'.$this->ticket->statusName())."\n\n".$this->comment->body);
                });
    }
}
