<?php

namespace Tests\Feature;

use App\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_numerically_equal_token_is_rejected()
    {
        config(['handesk.api_token' => '1000']);

        $team = factory(Team::class)->create();
        $this->getJson("api/teams/{$team->id}/tickets", ['token' => '1e3'])->assertStatus(403);
    }

    /** @test */
    public function a_missing_token_is_rejected()
    {
        $team = factory(Team::class)->create();
        $this->getJson("api/teams/{$team->id}/tickets")->assertStatus(403);
    }
}
