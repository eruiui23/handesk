<?php

namespace App\Notifications;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class IdeaCreated extends BaseNotification implements ShouldQueue
{
    protected $settingsFlag = 'new_idea_notification';
    protected $checksShouldBeNotified = true;

    public $idea;

    public function __construct($idea)
    {
        $this->idea = $idea;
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
        $mail = (new MailMessage)
            ->subject(__('notification.newIdea').": #{$this->idea->id}: {$this->idea->title}")
            ->replyTo(config('mail.fetch.username'))
            ->view('emails.idea', [
                    'title' => __('notification.newIdeaCreated'),
                    'idea'  => $this->idea,
                    'url'   => route('ideas.show', $this->idea),
                ]
            );
        if ($this->idea->requester->email) {
            $mail->from($this->idea->requester->email, $this->idea->requester->name);
        }

        return $mail;
    }

    public function toSlack($notifiable)
    {
        return (new BaseTicketSlackMessage($this->idea, $notifiable))
                ->content(__('notification.newIdeaCreated'));
    }
}
