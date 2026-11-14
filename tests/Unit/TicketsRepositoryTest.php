<?php

namespace Tests\Unit;

use App\Repositories\TicketsRepository;
use App\Team;
use App\Ticket;
use App\User;
use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TicketsRepositoryTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_get_all_tickets_for_admin(){
        $this->actingAs(factory(User::class)->states('admin')->create());
        factory(Ticket::class, 2)->create();
        factory(Ticket::class)->states('closed')->create();

        $this->assertCount(2, (new TicketsRepository)->all()->get());
    }

    /** @test */
    public function can_get_all_tickets_for_non_admin(){
        $user = factory(User::class)->create();
        $team = factory(Team::class)->create();
        $team->memberships()->create(['user_id' => $user->id]);
        factory(Ticket::class)->create(['team_id' => $team->id]);
        factory(Ticket::class)->create();
        $this->actingAs($user);

        $this->assertCount(1, (new TicketsRepository)->all()->get());
    }

    /** @test */
    public function can_get_assigned_tickets(){
        $user = factory(User::class)->create();
        factory(Ticket::class)->create(['user_id' => $user->id]);
        factory(Ticket::class)->states('closed')->create(['user_id' => $user->id]);
        factory(Ticket::class)->create();
        $this->actingAs($user);

        $this->assertCount(1, (new TicketsRepository)->assignedToMe()->get());
    }

    /** @test */
    public function can_get_unassigned_tickets_for_admin(){
        $user = factory(User::class)->states('admin')->create();
        factory(Ticket::class)->create(['user_id' => $user->id]);
        factory(Ticket::class, 2)->create();
        $this->actingAs($user);

        $this->assertCount(2, (new TicketsRepository)->unassigned()->get());
    }

    /** @test */
    public function can_get_unassigned_tickets_for_non_admin(){
        $user = factory(User::class)->create();
        $team = factory(Team::class)->create();
        $team->memberships()->create(['user_id' => $user->id]);
        factory(Ticket::class)->create(['team_id' => $team->id]);
        factory(Ticket::class)->create(['team_id' => $team->id, 'user_id' => $user->id]);
        factory(Ticket::class)->create();
        $this->actingAs($user);

        $this->assertCount(1, (new TicketsRepository)->unassigned()->get());
    }

    /** @test */
    public function can_get_archived_tickets(){
        $this->actingAs(factory(User::class)->states('admin')->create());
        factory(Ticket::class)->create();
        factory(Ticket::class)->create(['status' => Ticket::STATUS_SOLVED]);
        factory(Ticket::class, 2)->states('closed')->create();

        $this->assertCount(1, (new TicketsRepository)->solved()->get());
        $this->assertCount(2, (new TicketsRepository)->closed()->get());
    }

    /** @test */
    public function can_get_recently_updated_tickets(){
        $this->actingAs(factory(User::class)->states('admin')->create());
        factory(Ticket::class)->create();
        factory(Ticket::class)->create(['updated_at' => Carbon::parse('-3 days')]);

        $this->assertCount(1, (new TicketsRepository)->recentlyUpdated()->get());
    }

    /** @test */
    public function escalated_tickets_are_only_visible_to_assistants(){
        factory(Ticket::class)->create(['level' => 1]);
        factory(Ticket::class)->create();

        $this->actingAs(factory(User::class)->create());
        $this->assertCount(0, (new TicketsRepository)->escalated()->get());

        $this->actingAs(factory(User::class)->states('assistant')->create());
        $this->assertCount(1, (new TicketsRepository)->escalated()->get());
    }
}
