<?php

namespace Tests\Concerns;

use App\Team;
use App\User;

trait CreatesUsers
{
    protected function actingAsAdmin()
    {
        $this->actingAs($user = factory(User::class)->states('admin')->create());

        return $user;
    }

    protected function actingAsTeamMember()
    {
        $user = factory(User::class)->create();
        $team = factory(Team::class)->create();
        $team->memberships()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        return [$user, $team];
    }
}
