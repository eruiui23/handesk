<?php

namespace Tests\Feature\Auth;

use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_renders_centered_login_page_without_slideshow()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('hd-auth-center');
        $response->assertSee('hd-auth-card');
        $response->assertSee('modern-auth.css');
        $response->assertDontSee('hd-feature-slideshow');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="remember"', false);
        $response->assertSee(route('password.request'), false);
    }

    /** @test */
    public function it_authenticates_valid_user_and_redirects_to_tickets()
    {
        $user = factory(User::class)->create([
            'email'    => 'agent@handesk.io',
            'password' => bcrypt('secret-pass'),
        ]);

        $response = $this->post('/login', [
            'email'    => 'agent@handesk.io',
            'password' => 'secret-pass',
        ]);

        $response->assertRedirect('/tickets');
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_shows_validation_error_for_invalid_credentials()
    {
        factory(User::class)->create([
            'email'    => 'agent@handesk.io',
            'password' => bcrypt('secret-pass'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'agent@handesk.io',
            'password' => 'wrong-pass',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
