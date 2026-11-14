<?php

namespace App\Notifications;

class TicketCreated extends TicketNotification
{
    protected $settingsFlag = 'new_ticket_notification';
    protected $subjectKey   = 'notification.newTicket';
    protected $titleKey     = 'notification.newTicketCreated';
    protected $slackKey     = 'notification.ticketCreated';
}
