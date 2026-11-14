<?php

namespace App\Notifications;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class LeadAssigned extends BaseNotification implements ShouldQueue
{
    protected $settingsFlag = 'lead_assigned_notification';
    protected $usesSlack = false;

    public $lead;

    public function __construct($lead)
    {
        $this->lead = $lead;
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
                    ->replyTo(config('mail.fetch.username'))
                    ->view('emails.lead', [
                        'title' => __('notification.leadAssigned'),
                        'lead'  => $this->lead,
                    ]);
    }
}
