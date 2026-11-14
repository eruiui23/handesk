<?php

namespace App\Notifications;

class CommentMention extends CommentNotification
{
    protected $settingsFlag = 'mention_notification';
    protected $titleKey     = 'notification.mention';
}
