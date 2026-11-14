<?php

namespace App\Notifications;

class TicketAssigned extends TicketNotification
{
    protected $settingsFlag = 'ticket_assigned_notification';
    protected $subjectKey   = 'notification.ticketAssigned';
    protected $slackKey     = 'notification.ticketAssigned';

    protected function mailTitle($notifiable)
    {
        return __('notification.ticketAssignedTo').' '.$notifiable->name;
    }
}
