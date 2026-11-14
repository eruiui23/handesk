<?php

namespace Tests\Unit;

use App\Notifications;
use PHPUnit\Framework\TestCase;

class NotificationChannelsTest extends TestCase
{
    public function notifications()
    {
        // class, settings flag, checks shouldBeNotified, can use slack
        return [
            [Notifications\CommentMention::class,          'mention_notification',          false, true],
            [Notifications\IdeaCreated::class,             'new_idea_notification',         true,  true],
            [Notifications\LeadAssigned::class,            'lead_assigned_notification',    false, false],
            [Notifications\LeadCreated::class,             'new_lead_notification',         false, true],
            [Notifications\NewComment::class,              'ticket_updated_notification',   true,  true],
            [Notifications\RateTicket::class,              null,                            true,  false],
            [Notifications\TicketAssigned::class,          'ticket_assigned_notification',  false, true],
            [Notifications\TicketCreated::class,           'new_ticket_notification',       false, true],
            [Notifications\TicketEscalated::class,         'escalated_ticket_notification', false, true],
            [Notifications\TicketRatedNotification::class, 'ticket_rated_notification',     false, true],
        ];
    }

    /**
     * @test
     * @dataProvider notifications
     */
    public function via_returns_the_expected_channels($class, $flag, $checksShouldBeNotified, $canUseSlack)
    {
        $notification = new $class(null, null);

        $this->assertEquals(['mail'], $notification->via($this->notifiable()));
        $this->assertEquals([$canUseSlack ? 'slack' : 'mail'], $notification->via($this->notifiable(['slack' => 'hook'])));
        $this->assertEquals($checksShouldBeNotified ? [] : ['mail'], $notification->via($this->notifiable(['notify' => false])));
        if ($flag) {
            $this->assertEquals([], $notification->via($this->notifiable(['settings' => (object) [$flag => false]])));
        }
    }

    private function notifiable($attributes = [])
    {
        return new class($attributes) {
            public $slack;
            public $notify = true;

            public function __construct($attributes)
            {
                foreach ($attributes as $key => $value) {
                    $this->$key = $value;
                }
            }

            public function routeNotificationForSlack()
            {
                return $this->slack;
            }

            public function shouldBeNotified()
            {
                return $this->notify;
            }
        };
    }
}
