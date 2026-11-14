<?php

namespace Tests\Feature\Back;

use App\Lead;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_user_can_not_update_a_lead_they_can_not_view()
    {
        $lead = factory(Lead::class)->create(['company' => 'Old']);

        $this->actingAs(factory(User::class)->create())
             ->put("leads/{$lead->id}", ['company' => 'New'])
             ->assertStatus(403);

        $this->assertEquals('Old', $lead->fresh()->company);
    }

    /** @test */
    public function the_lead_owner_can_update_it()
    {
        $user = factory(User::class)->create();
        $lead = factory(Lead::class)->create(['user_id' => $user->id, 'company' => 'Old']);

        $this->actingAs($user)->put("leads/{$lead->id}", ['company' => 'New'])->assertRedirect(route('leads.index'));

        $this->assertEquals('New', $lead->fresh()->company);
    }
}
