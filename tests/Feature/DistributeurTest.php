<?php

namespace Tests\Feature;

use App\Models\Distributeur;
use App\Models\Film;
use App\Models\User;
use Database\Seeders\CinemaSeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DistributeurTest extends TestCase
{
    public function test_guests_cannot_access_any_distributeur_action(): void
    {
        foreach (['/distributeurs', '/distributeurs/create', '/distributeur/1', '/distributeurs/1/edit'] as $url) {
            $this->get($url)->assertRedirectToRoute('login');
        }

        $this->post('/distributeurs', ['nom' => 'Essai'])->assertRedirectToRoute('login');
        $this->put('/distributeurs/1')->assertRedirectToRoute('login');
        $this->patch('/distributeurs/1')->assertRedirectToRoute('login');
        $this->delete('/distributeurs/1')->assertRedirectToRoute('login');
        $this->assertDatabaseCount('distributeurs', 0);
    }

    public function test_index_orders_and_paginates_distributeurs_with_film_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/distributeurs')->assertOk()->assertSeeText('Aucun distributeur disponible.');
        $this->seed(CinemaSeeder::class);
        foreach (['Orion', 'Bellevue', 'Zenith', 'Lumière', 'Rivage', 'Delta', 'Eclipse', 'Mistral'] as $nom) {
            Distributeur::create(['nom' => $nom]);
        }

        $this->expectsDatabaseQueryCount(4);
        $this->get('/distributeurs')->assertOk()
            ->assertSeeTextInOrder(['Atlas Studio', 'Distribution de productions grand public.', '5', 'Consulter', 'Modifier', 'Supprimer', 'Bellevue', '0', 'Delta'])
            ->assertSee(route('distributeurs.create'))
            ->assertSeeText('Suivant')
            ->assertDontSeeText('Zenith')
            ->assertViewHas('distributeurs', fn ($distributeurs) => $distributeurs->count() === 10 && $distributeurs->total() === 11);
        $this->get('/distributeurs?page=2')->assertOk()->assertSeeText('Zenith')->assertDontSeeText('Bellevue');
    }

    public function test_original_show_url_lists_related_films_and_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $distributeur = Distributeur::where('nom', 'Nova Pictures')->firstOrFail();

        $this->assertSame('/distributeur/'.$distributeur->id, route('distributeurs.show', $distributeur, false));
        $this->get('/distributeur/'.$distributeur->id)->assertOk()
            ->assertSeeText('Films associés (5)')->assertSeeText($distributeur->description)->assertSeeText('Dernière Mission')
            ->assertDontSeeText('Paradoxe')
            ->assertSeeText('Retour à la liste des distributeurs')->assertSee(route('distributeurs.index'))->assertSee(route('distributeurs.edit', $distributeur))
            ->assertSee(route('distributeurs.destroy', $distributeur))->assertSee('value="DELETE"', false)
            ->assertSee('Supprimer le distributeur « Nova Pictures » ?');
    }

    public function test_creation_accepts_duplicate_names_and_an_optional_description(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/distributeurs/create')->assertOk()->assertSee('name="_token"', false);
        Distributeur::create(['nom' => 'Orion', 'description' => 'Première description']);

        $this->post('/distributeurs', ['nom' => 'Orion', 'id' => 999])
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertDatabaseCount('distributeurs', 2);
        $this->assertDatabaseHas('distributeurs', ['nom' => 'Orion', 'description' => null]);
        $this->assertDatabaseMissing('distributeurs', ['id' => 999]);
    }

    public function test_invalid_creation_keeps_input_and_shows_french_errors(): void
    {
        $this->actingAs(User::factory()->create());
        $this->followingRedirects()->from('/distributeurs/create')->post('/distributeurs', [
            'nom' => ' ', 'description' => 'Texte conservé',
        ])->assertOk()->assertSeeText('Le nom du distributeur est obligatoire.')->assertSeeText('Texte conservé');

        $this->post('/distributeurs', ['nom' => ['a'], 'description' => ['b']])
            ->assertSessionHasErrors(['nom', 'description']);
        $this->post('/distributeurs', ['nom' => str_repeat('a', 256), 'description' => str_repeat('é', 32768)])
            ->assertSessionHasErrors(['nom', 'description']);
        $this->assertDatabaseCount('distributeurs', 0);
    }

    public function test_edit_is_prefilled_and_update_can_clear_description(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['nom' => 'Orion', 'description' => 'Ancienne description']);

        $this->get(route('distributeurs.edit', $distributeur))->assertOk()->assertSee('value="Orion"', false)
            ->assertSeeText('Ancienne description')->assertSee('value="PUT"', false);
        $this->put(route('distributeurs.update', $distributeur), ['nom' => 'Rivage', 'description' => ''])
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertDatabaseHas('distributeurs', ['id' => $distributeur->id, 'nom' => 'Rivage', 'description' => null]);
    }

    public function test_invalid_update_leaves_distributeur_unchanged(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['nom' => 'Lumière']);
        $this->patch(route('distributeurs.update', $distributeur), ['nom' => '', 'description' => 'Erreur'])
            ->assertSessionHasErrors('nom');
        $this->assertDatabaseHas('distributeurs', ['id' => $distributeur->id, 'nom' => 'Lumière', 'description' => null]);
    }

    public function test_unused_distributeur_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $distributeur = Distributeur::create(['nom' => 'Zenith']);
        $this->delete(route('distributeurs.destroy', $distributeur))
            ->assertRedirectToRoute('distributeurs.index')->assertSessionHas('success');
        $this->assertModelMissing($distributeur);
    }

    public function test_distributeur_with_films_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $distributeur = Film::firstOrFail()->distributeur;

        $this->followingRedirects()->delete(route('distributeurs.destroy', $distributeur))
            ->assertOk()->assertSeeText('Impossible de supprimer ce distributeur car des films lui sont encore associés.');
        $this->assertModelExists($distributeur);
        $this->assertDatabaseCount('films', 15);
    }

    public function test_foreign_key_violation_during_delete_is_handled(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $distributeur = Distributeur::create(['nom' => 'Zenith']);

        DB::statement('CREATE TEMP TRIGGER attach_film BEFORE DELETE ON distributeurs
            BEGIN UPDATE films SET distributeur_id = OLD.id WHERE id = (SELECT MIN(id) FROM films); END');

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
        $this->put('/distributeurs/999', ['nom' => 'Orion'])->assertNotFound();
        $this->delete('/distributeurs/999')->assertNotFound();
    }
}
