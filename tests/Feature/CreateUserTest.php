<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateUserTest extends TestCase
{
    public function test_command_creates_a_user_with_a_hashed_password(): void
    {
        $password = Str::random(24);
        $email = fake()->safeEmail();

        $this->artisan('user:create')
            ->expectsQuestion('Nom', 'Camille')
            ->expectsQuestion('Adresse e-mail', $email)
            ->expectsQuestion('Mot de passe', $password)
            ->expectsQuestion('Confirmez le mot de passe', $password)
            ->expectsOutput('Compte créé avec succès.')
            ->assertSuccessful();

        $user = User::sole();
        $this->assertSame('Camille', $user->name);
        $this->assertSame($email, $user->email);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->post('/login', compact('email', 'password'))->assertRedirectToRoute('films.index');
        $this->assertAuthenticatedAs($user);
    }

    public function test_command_rejects_duplicate_email_and_mismatched_passwords(): void
    {
        $user = User::factory()->create();
        $this->artisan('user:create')
            ->expectsQuestion('Nom', 'Camille')
            ->expectsQuestion('Adresse e-mail', $user->email)
            ->expectsQuestion('Mot de passe', Str::random())
            ->expectsQuestion('Confirmez le mot de passe', Str::random())
            ->expectsOutput('Cette adresse e-mail est déjà utilisée.')
            ->expectsOutput('Les mots de passe ne correspondent pas.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
    }
}
