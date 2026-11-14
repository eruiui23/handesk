<?php

namespace Tests\Feature\Back;

use App\Idea;
use App\Ticket;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormValidationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function storing_a_ticket_is_validated()
    {
        $this->actingAs(factory(User::class)->states('admin')->create())
             ->post('tickets', ['title' => 'a', 'team_id' => 999])
             ->assertSessionHasErrors(['requester', 'title', 'body', 'team_id']);
    }

    /** @test */
    public function updating_a_ticket_is_validated()
    {
        $ticket = factory(Ticket::class)->create();

        $this->actingAs(factory(User::class)->states('admin')->create())
             ->put("tickets/{$ticket->id}", ['type' => 'x'])
             ->assertSessionHasErrors(['requester', 'priority', 'type']);
    }

    /** @test */
    public function storing_an_idea_is_validated()
    {
        $this->actingAs(factory(User::class)->states('admin')->create())
             ->post('ideas', ['title' => 'a', 'sales_impact' => 11])
             ->assertSessionHasErrors(['requester', 'title', 'body', 'sales_impact']);
    }

    /** @test */
    public function updating_an_idea_is_validated()
    {
        $idea = factory(Idea::class)->create();

        $this->actingAs(factory(User::class)->states('admin')->create())
             ->put("ideas/{$idea->id}", ['title' => 'a'])
             ->assertSessionHasErrors(['title', 'body'])
             ->assertSessionDoesntHaveErrors(['requester']);
    }
}
