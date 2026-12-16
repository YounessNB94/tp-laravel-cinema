<?php

namespace Tests\Feature;

use App\Models\Distributeur;
use App\Models\Film;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DistributeurTest extends TestCase
{
    public function test_guests_cannot_access_any_distributeur_action(): void
    {
        foreach (['/distributeurs', '/distributeurs/create', '/distributeur/1', '/distributeurs/1/edit'] as $url) {
            $this->get($url)->assertRedirectToRoute('login');
        }

        $this->post('/distributeurs', ['telephone' => '0102030405', 'nom' => 'Essai'])->assertRedirectToRoute('login');
        $this->put('/distributeurs/1')->assertRedirectToRoute('login');
        $this->patch('/distributeurs/1')->assertRedirectToRoute('login');
        $this->delete('/distributeurs/1')->assertRedirectToRoute('login');
        $this->assertDatabaseCount('distributeurs', 0);
    }

    public function test_index_orders_and_paginates_distributeurs_with_film_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/distributeurs')->assertOk()->assertSeeText('Aucun distributeur disponible.');
        $this->seed(CinemaTestSeeder::class);
        foreach (['Orion', 'Bellevue', 'Zenith', 'Lumière', 'Rivage', 'Delta', 'Eclipse', 'Mistral'] as $nom) {
            Distributeur::create(['telephone' => '0102030405', 'nom' => $nom]);
        }

        $this->expectsDatabaseQueryCount(4);
        $this->get('/distributeurs')->assertOk()
            ->assertSeeTextInOrder(['Atlas Studio', '0102030405', '5', 'Consulter', 'Modifier', 'Supprimer', 'Bellevue', '0', 'Delta'])
            ->assertSee(route('distributeurs.create'))
            ->assertSeeText('Suivant')
            ->assertDontSeeText('Zenith')
            ->assertViewHas('distributeurs', fn ($distributeurs) => $distributeurs->count() === 10 && $distributeurs->total() === 11);
        $this->get('/distributeurs?page=2')->assertOk()->assertSeeText('Zenith')->assertDontSeeText('Bellevue');
    }

    public function test_original_show_url_lists_related_films_and_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $distributeur = Distributeur::where('nom', 'Nova Pictures')->firstOrFail();

        $this->assertSame('/distributeur/'.$distributeur->getKey(), route('distributeurs.show', $distributeur, false));
        $this->get('/distributeur/'.$distributeur->getKey())->assertOk()
            ->assertSeeText('Films associés (5)')->assertSeeText($distributeur->telephone)->assertSeeText('Dernière Mission')
            ->assertDontSeeText('Paradoxe')
            ->assertSeeText('Retour à la liste des distributeurs')->assertSee(route('distributeurs.index'))->assertSee(route('distributeurs.edit', $distributeur))
            ->assertSee(route('distributeurs.destroy', $distributeur))->assertSee('value="DELETE"', false)
            ->assertSee('Supprimer le distributeur « Nova Pictures » ?');
    }

    public function test_creation_accepts_duplicate_names_and_an_optional_address(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/distributeurs/create')->assertOk()->assertSee('name="_token"', false);
        Distributeur::create(['telephone' => '0102030405', 'nom' => 'Orion', 'adresse' => 'Première adresse']);

        $this->post('/distributeurs', ['telephone' => '0102030405', 'nom' => 'Orion', 'id_distributeur' => 999])
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertDatabaseCount('distributeurs', 2);
        $this->assertDatabaseHas('distributeurs', ['telephone' => '0102030405', 'nom' => 'Orion', 'adresse' => null]);
        $this->assertDatabaseMissing('distributeurs', ['id_distributeur' => 999]);
    }

    public function test_invalid_creation_keeps_input_and_shows_french_errors(): void
    {
        $this->actingAs(User::factory()->create());
        $this->followingRedirects()->from('/distributeurs/create')->post('/distributeurs', [
            'nom' => ' ', 'adresse' => 'Texte conservé',
        ])->assertOk()->assertSeeText('Le nom du distributeur est obligatoire.')->assertSee('value="Texte conservé"', false);

        $this->post('/distributeurs', ['telephone' => '0102030405', 'nom' => ['a'], 'adresse' => ['b']])
            ->assertSessionHasErrors(['nom', 'adresse']);
        $this->post('/distributeurs', ['telephone' => '0102030405', 'nom' => str_repeat('a', 256), 'adresse' => str_repeat('é', 32768)])
            ->assertSessionHasErrors(['nom', 'adresse']);
        $this->assertDatabaseCount('distributeurs', 0);
    }

    public function test_edit_is_prefilled_and_update_can_clear_address(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['telephone' => '0102030405', 'nom' => 'Orion', 'adresse' => 'Ancienne adresse']);

        $this->get(route('distributeurs.edit', $distributeur))->assertOk()->assertSee('value="Orion"', false)
            ->assertSee('value="Ancienne adresse"', false)->assertSee('value="PUT"', false);
        $this->put(route('distributeurs.update', $distributeur), ['telephone' => '0102030405', 'nom' => 'Rivage', 'adresse' => ''])
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertDatabaseHas('distributeurs', ['id_distributeur' => $distributeur->getKey(), 'nom' => 'Rivage', 'adresse' => null]);
    }

    public function test_invalid_update_leaves_distributeur_unchanged(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['telephone' => '0102030405', 'nom' => 'Lumière']);
        $this->patch(route('distributeurs.update', $distributeur), ['telephone' => '0102030405', 'nom' => '', 'adresse' => 'Erreur'])
            ->assertSessionHasErrors('nom');
        $this->assertDatabaseHas('distributeurs', ['id_distributeur' => $distributeur->getKey(), 'nom' => 'Lumière', 'adresse' => null]);
    }

    public function test_unused_distributeur_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['telephone' => '0102030405', 'nom' => 'Zenith']);
        $this->delete(route('distributeurs.destroy', $distributeur))
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertModelMissing($distributeur);
    }

    public function test_distributeur_with_films_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $distributeur = Film::firstOrFail()->distributeur;

        $this->followingRedirects()->delete(route('distributeurs.destroy', $distributeur))
            ->assertOk()->assertSeeText('Impossible de supprimer ce distributeur car des films lui sont encore associés.');
        $this->assertModelExists($distributeur);
        $this->assertDatabaseCount('films', 15);
    }

    public function test_foreign_key_violation_during_delete_is_handled(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $distributeur = Distributeur::create(['telephone' => '0102030405', 'nom' => 'Zenith']);

        DB::statement('CREATE TEMP TRIGGER attach_film BEFORE DELETE ON distributeurs
            BEGIN SELECT RAISE(ABORT, \'FOREIGN KEY constraint failed\'); END');

        $this->delete(route('distributeurs.destroy', $distributeur))
            ->assertRedirectToRoute('distributeurs.index')
            ->assertSessionHas('error', 'Impossible de supprimer ce distributeur car des films lui sont encore associés.');
        $this->assertModelExists($distributeur);
        $this->assertSame(0, $distributeur->films()->count());
        $this->assertDatabaseCount('films', 15);
    }

    public function test_unknown_distributeurs_return_404(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/distributeur/999')->assertNotFound();
        $this->get('/distributeurs/999/edit')->assertNotFound();
        $this->put('/distributeurs/999', ['telephone' => '0102030405', 'nom' => 'Orion'])->assertNotFound();
        $this->delete('/distributeurs/999')->assertNotFound();
    }

    public function test_phone_is_required_and_contact_information_is_saved(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/distributeurs', ['nom' => 'Atlas'])->assertOnlyInvalid('telephone');
        $data = ['nom' => 'Atlas', 'telephone' => '0102030405', 'ville' => 'Nice', 'cpostal' => '06000', 'pays' => 'France'];
        $this->post('/distributeurs', $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('distributeurs', $data);
    }
}
