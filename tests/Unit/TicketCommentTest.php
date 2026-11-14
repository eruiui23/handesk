<?php

namespace Tests\Unit;

use App\Events\TicketCommented;
use App\Events\TicketStatusUpdated;
use App\Filters\TicketFilters;
use App\Ticket;
use App\TicketEvent;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TicketCommentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    /** @test */
    public function a_comment_equal_to_the_agent_signature_is_not_saved_but_status_changes()
    {
        $user = factory(User::class)->create();
        $user->settings()->create(['tickets_signature' => 'Regards']);
        $ticket = factory(Ticket::class)->create();

        $this->assertNull($ticket->addComment($user->fresh(), 'Regards', Ticket::STATUS_PENDING));

        $this->assertCount(0, $ticket->comments);
        $this->assertEquals(Ticket::STATUS_PENDING, $ticket->fresh()->status);
        $this->assertEquals($user->id, $ticket->fresh()->user_id);
    }

    /** @test */
    public function a_requester_comment_reopens_a_pending_ticket()
    {
        $ticket = factory(Ticket::class)->create(['status' => Ticket::STATUS_PENDING]);

        $ticket->addComment(null, 'Any news?');

        $this->assertEquals(Ticket::STATUS_OPEN, $ticket->fresh()->status);
    }

    /** @test */
    public function a_requester_comment_keeps_a_new_ticket_new()
    {
        $ticket = factory(Ticket::class)->create();

        $ticket->addComment(null, 'More info');

        $this->assertEquals(Ticket::STATUS_NEW, $ticket->fresh()->status);
    }

    /** @test */
    public function a_comment_stores_the_new_status_and_fires_events()
    {
        Event::fake([TicketCommented::class, TicketStatusUpdated::class]);
        $user   = factory(User::class)->create();
        $ticket = factory(Ticket::class)->create();

        $comment = $ticket->addComment($user, 'Done', Ticket::STATUS_SOLVED);

        $this->assertEquals(Ticket::STATUS_SOLVED, $comment->new_status);
        $this->assertEquals($user->id, $comment->user_id);
        Event::assertDispatched(TicketStatusUpdated::class, function ($e) {
            return $e->previousStatus == Ticket::STATUS_NEW;
        });
        Event::assertDispatched(TicketCommented::class, function ($e) use ($comment) {
            return $e->comment->id == $comment->id && $e->previousStatus == Ticket::STATUS_NEW;
        });
    }

    /** @test */
    public function ticket_events_record_the_authenticated_user()
    {
        $user   = factory(User::class)->create();
        $ticket = factory(Ticket::class)->create();
        $this->actingAs($user);

        $ticket->updatePriority(Ticket::PRIORITY_HIGH);

        $this->assertEquals($user->id, $ticket->events()->first()->user_id);
        $this->assertEquals('Priority updated: high', $ticket->events()->first()->body);
    }

    /** @test */
    public function ticket_events_can_be_recorded_for_an_explicit_user_without_authentication()
    {
        $user   = factory(User::class)->create();
        $ticket = factory(Ticket::class)->create();

        TicketEvent::make($ticket, 'Imported', $user);

        $this->assertEquals($user->id, $ticket->events()->first()->user_id);
    }

    /** @test */
    public function ticket_filters_ignore_unknown_fields()
    {
        factory(Ticket::class)->create(['priority' => Ticket::PRIORITY_HIGH]);
        factory(Ticket::class)->create(['priority' => Ticket::PRIORITY_LOW]);

        $query = (new TicketFilters)->apply(Ticket::query(), ['priority' => Ticket::PRIORITY_HIGH, 'unknown' => 1]);

        $this->assertCount(1, $query->get());
    }
}
