<?php

namespace Tests\Feature\Back;

use App\Lead;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadTagsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_add_and_detach_a_lead_tag()
    {
        $user = factory(User::class)->states('admin')->create();
        $lead = factory(Lead::class)->create();

        $this->actingAs($user)->post("leads/{$lead->id}/tags", ['tag' => 'hello'])->assertStatus(200);
        $this->assertCount(1, $lead->fresh()->tags);

        $this->actingAs($user)->delete("leads/{$lead->id}/tags/hello")->assertStatus(200);
        $this->assertCount(0, $lead->fresh()->tags);
    }
}
