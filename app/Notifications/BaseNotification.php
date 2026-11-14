<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

abstract class BaseNotification extends Notification
{
    use Queueable;

    protected $settingsFlag;
    protected $checksShouldBeNotified = false;
    protected $usesSlack = true;

    public function via($notifiable)
    {
        if ($this->settingsFlag && isset($notifiable->settings) && $notifiable->settings->{$this->settingsFlag} == false) {
            return [];
        }
        if ($this->checksShouldBeNotified && method_exists($notifiable, 'shouldBeNotified') && ! $notifiable->shouldBeNotified()) {
            return [];
        }

        return ($this->usesSlack && method_exists($notifiable, 'routeNotificationForSlack') && $notifiable->routeNotificationForSlack() != null) ? ['slack'] : ['mail'];
    }

    public function toArray($notifiable)
    {
        return [];
    }
}
