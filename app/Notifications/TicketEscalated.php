<?php

namespace App\Notifications;

class TicketEscalated extends TicketNotification
{
    protected $settingsFlag = 'escalated_ticket_notification';
    protected $subjectKey   = 'notification.ticketEscalated';
    protected $titleKey     = 'notification.ticketEscalated';
    protected $slackKey     = 'notification.ticketEscalated';
}
