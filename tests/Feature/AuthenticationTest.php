<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_login_page_is_public_without_registration(): void
    {
        $this->get('/login')->assertOk()->assertViewIs('auth.login')
            ->assertSee('name="_token"', false)->assertSeeText('Se connecter')
            ->assertDontSeeText('Déconnexion')->assertDontSee('/register');
        $this->get('/register')->assertNotFound();
    }

    public function test_guests_cannot_access_business_routes(): void
    {
        foreach (['/', '/films', '/film/1', '/genre/1', '/distributeur/1', '/seances', '/seances/create'] as $url) {
            $this->get($url)->assertRedirectToRoute('login');
        }

        $this->post('/seances')->assertRedirectToRoute('login');
        $this->post('/logout')->assertRedirectToRoute('login');
        $this->assertDatabaseCount('seances', 0);
    }

    public function test_login_rotates_the_session_and_redirects_to_the_catalogue(): void
    {
        $user = User::factory()->create();
        $this->get('/login');
        $previousId = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('films.index');

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousId, session()->getId());
        $this->get('/films')->assertSeeText($user->name)->assertSeeText('Déconnexion');
        $this->get('/login')->assertRedirect();
        $this->post('/login')->assertRedirect();
    }

    public function test_login_returns_to_the_requested_page(): void
    {
        $user = User::factory()->create();
        $this->get('/seances/create')->assertRedirectToRoute('login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirectToRoute('seances.create');
    }

    public function test_failed_login_keeps_only_the_email_and_reports_a_generic_error(): void
    {
        $user = User::factory()->create();
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => Str::random()])
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])
            ->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password');
        $this->assertGuest();
    }

    public function test_login_requires_an_email_and_password_in_french(): void
    {
        $this->post('/login', ['email' => 'invalide'])->assertSessionHasErrors([
            'email' => 'Saisissez une adresse e-mail valide.',
            'password' => 'Saisissez votre mot de passe.',
        ]);
        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session_and_rotates_the_token(): void
    {
        $this->actingAs(User::factory()->create())->withSession(['private' => 'value']);
        $token = session()->token();
        $this->post('/logout')->assertRedirectToRoute('login')->assertSessionMissing('private');
        $this->assertGuest();
        $this->assertNotSame($token, session()->token());
        $this->get('/films')->assertRedirectToRoute('login');
    }

    public function test_login_is_blocked_after_five_failures_then_available_again(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $credentials = ['email' => $user->email, 'password' => 'password'];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => Str::random()])
                ->assertSessionHasErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.']);
        }

        $this->post('/login', $credentials)->assertSessionHasErrors([
            'email' => 'Trop de tentatives. Réessayez dans 60 s.',
        ]);
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', $credentials)->assertRedirectToRoute('films.index');
        $this->assertAuthenticatedAs($user);
    }
}
