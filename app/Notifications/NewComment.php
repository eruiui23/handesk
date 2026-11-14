<?php

namespace App\Notifications;

class NewComment extends CommentNotification
{
    protected $settingsFlag           = 'ticket_updated_notification';
    protected $checksShouldBeNotified = true;
    protected $titleKey               = 'notification.ticketUpdated';
}
