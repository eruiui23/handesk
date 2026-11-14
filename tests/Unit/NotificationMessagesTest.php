<?php

namespace Tests\Unit;

use App\Notifications\CommentMention;
use App\Notifications\NewComment;
use App\Notifications\TicketAssigned;
use App\Notifications\TicketCreated;
use App\Notifications\TicketEscalated;
use App\Team;
use App\Ticket;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function ticketNotifications()
    {
        return [
            [TicketCreated::class,   'notification.newTicket',       'notification.newTicketCreated', 'notification.ticketCreated'],
            [TicketAssigned::class,  'notification.ticketAssigned',  null,                            'notification.ticketAssigned'],
            [TicketEscalated::class, 'notification.ticketEscalated', 'notification.ticketEscalated',  'notification.ticketEscalated'],
        ];
    }

    /**
     * @test
     * @dataProvider ticketNotifications
     */
    public function ticket_notifications_build_mail_and_slack_messages($class, $subjectKey, $titleKey, $slackKey)
    {
        $ticket = factory(Ticket::class)->create();
        $user   = factory(User::class)->create();

        $mail = (new $class($ticket))->toMail($user);

        $this->assertEquals(__($subjectKey).": #{$ticket->id}: {$ticket->title}", $mail->subject);
        $this->assertEquals($titleKey ? __($titleKey) : __('notification.ticketAssignedTo').' '.$user->name, $mail->viewData['title']);
        $this->assertEquals('emails.ticket', $mail->view);
        $this->assertEquals(route('tickets.show', $ticket), $mail->viewData['url']);
        $this->assertEquals([$ticket->requester->email, $ticket->requester->name], $mail->from);

        $slack = (new $class($ticket))->toSlack($this->slackTeam());
        $this->assertEquals(__($slackKey), $slack->content);
        $this->assertCount(1, $slack->attachments);
    }

    private function slackTeam()
    {
        return factory(Team::class)->create(['slack_webhook_url' => 'https://hooks.slack.com/services/x']);
    }

    public function commentNotifications()
    {
        return [
            [NewComment::class,     'notification.ticketUpdated'],
            [CommentMention::class, 'notification.mention'],
        ];
    }

    /**
     * @test
     * @dataProvider commentNotifications
     */
    public function comment_notifications_build_mail_and_slack_messages($class, $key)
    {
        $ticket  = factory(Ticket::class)->create();
        $agent   = factory(User::class)->create();
        $comment = $ticket->comments()->create(['body' => 'Hello', 'user_id' => $agent->id, 'new_status' => Ticket::STATUS_OPEN]);

        $mail = (new $class($ticket, $comment))->toMail($agent);
        $this->assertEquals(__($key).": #{$ticket->id}: {$ticket->title}", $mail->subject);
        $this->assertEquals(__($key), $mail->viewData['title']);
        $this->assertEquals(route('tickets.show', $ticket), $mail->viewData['url']);
        $this->assertEquals([config('mail.fetch.username'), $agent->name], $mail->from);

        $requesterMail = (new $class($ticket, $comment))->toMail($ticket->requester);
        $this->assertEquals(route('requester.tickets.show', $ticket->public_token), $requesterMail->viewData['url']);

        $slack = (new $class($ticket, $comment))->toSlack($this->slackTeam());
        $this->assertEquals(__('notification.ticketUpdated'), $slack->content);
        $this->assertCount(1, $slack->attachments);
    }
}
