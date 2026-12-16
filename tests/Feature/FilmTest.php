<?php

namespace Tests\Feature;

use App\Models\Distributeur;
use App\Models\Film;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FilmTest extends TestCase
{
    /** @return array{titre: string, resum: string, duree_minutes: int, date_debut_affiche: string, id_genre: int, id_distributeur: int} */
    private function filmData(): array
    {
        return [
            'titre' => 'Le voyage',
            'resum' => 'Un voyage en mer.',
            'duree_minutes' => 113,
            'date_debut_affiche' => '2099-12-24',
            'id_genre' => Genre::create(['nom' => 'Voyage'])->getKey(),
            'id_distributeur' => Distributeur::create(['telephone' => '0102030405', 'nom' => 'Rivage'])->getKey(),
        ];
    }

    public function test_guests_cannot_access_film_routes(): void
    {
        foreach (['/films', '/film/1', '/films/create', '/films/1/edit'] as $url) {
            $this->get($url)->assertRedirectToRoute('login');
        }

        $this->post('/films')->assertRedirectToRoute('login');
        $this->put('/films/1')->assertRedirectToRoute('login');
        $this->patch('/films/1')->assertRedirectToRoute('login');
        $this->delete('/films/1')->assertRedirectToRoute('login');
        $this->assertDatabaseCount('films', 0);
    }

    public function test_create_form_links_to_missing_resources(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/films/create')->assertOk()
            ->assertSeeText('Aucun genre disponible.')->assertSee(route('genres.create'))
            ->assertSeeText('Aucun distributeur disponible.')->assertSee(route('distributeurs.create'));

        Genre::create(['nom' => 'Drame']);
        $this->get('/films/create')->assertDontSeeText('Aucun genre disponible.')
            ->assertSeeText('Aucun distributeur disponible.');
    }

    public function test_create_form_lists_sorted_options_with_their_ids(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->filmData();
        Genre::create(['nom' => 'Animation']);
        Distributeur::create(['telephone' => '0102030405', 'nom' => 'Atlas']);
        $response = $this->get(route('films.create'))->assertOk()
            ->assertSee('name="_token"', false)->assertSee(route('films.store'))
            ->assertSeeTextInOrder(['Animation', 'Voyage', 'Atlas', 'Rivage']);
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach (['id_genre' => 'Voyage', 'id_distributeur' => 'Rivage'] as $field => $label) {
            $option = $page->querySelector("#$field option[value='$data[$field]']");
            $this->assertSame($label, $option->textContent);
        }
    }

    public function test_creation_accepts_future_release_and_maximum_values(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->filmData();
        $data['titre'] = str_repeat('é', 255);
        $data['resum'] = str_repeat('a', 255);
        $data['duree_minutes'] = 2147483647;

        $this->post('/films', $data + ['id_film' => 999])->assertSessionHasNoErrors()
            ->assertRedirectToRoute('films.index')->assertSessionHas('success');

        $film = Film::sole();
        $this->assertNotSame(999, $film->getKey());
        $this->assertSame($data['date_debut_affiche'], $film->date_debut_affiche->toDateString());
        $this->assertSame(2147483647, $film->duree_minutes);
        $this->assertSame($data['titre'], $film->titre);
        $this->assertSame($data['resum'], $film->resum);
        $this->assertSame('Voyage', $film->genre->nom);
        $this->assertSame('Rivage', $film->distributeur->nom);
    }

    public function test_required_fields_and_invalid_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->filmData();
        $this->post('/films')->assertOnlyInvalid('titre');
        $this->post('/films', [
            'titre' => str_repeat('a', 256),
            'resum' => str_repeat('é', 32768),
            'duree_minutes' => 2147483648,
            'date_debut_affiche' => '2025-02-29',
        ] + $data)->assertSessionHasErrors(['titre', 'resum', 'duree_minutes', 'date_debut_affiche']);

        foreach ([0, -1, '1.5'] as $duration) {
            $this->post('/films', ['duree_minutes' => $duration] + $data)->assertOnlyInvalid('duree_minutes');
        }
        $this->post('/films', ['date_debut_affiche' => '0999-12-31'] + $data)->assertOnlyInvalid('date_debut_affiche');
        $this->assertDatabaseCount('films', 0);
    }

    public function test_unknown_genre_and_distributor_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/films', ['id_genre' => 999, 'id_distributeur' => 999] + $this->filmData())
            ->assertSessionHasErrors(['id_genre', 'id_distributeur']);
        $this->assertDatabaseCount('films', 0);
    }

    public function test_edit_is_prefilled_and_invalid_update_keeps_the_submitted_values(): void
    {
        $this->actingAs(User::factory()->create());
        $film = Film::create($this->filmData());
        $edit = route('films.edit', $film);
        $update = route('films.update', $film);
        $data = $this->filmData();
        $data['titre'] = 'Nouveau titre';
        $data['duree_minutes'] = 0;
        $first = $this->get($edit)->assertOk()->assertSee($update)->assertSee('value="PUT"', false)
            ->assertSee('value="Le voyage"', false)->assertSeeText($film->resum)
            ->assertSee('value="113"', false)->assertSee('value="2099-12-24"', false);
        $second = $this->followingRedirects()->from($edit)->put($update, $data)->assertOk()
            ->assertSeeText('La durée doit être comprise entre 1 et 2 147 483 647 minutes.')
            ->assertSee('value="Nouveau titre"', false);

        foreach ([$first, $second] as $i => $response) {
            $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
            foreach (['id_genre', 'id_distributeur'] as $field) {
                $selected = $page->querySelector("#$field option[selected]");
                $this->assertSame((string) ($i === 0 ? $film->$field : $data[$field]), $selected->getAttribute('value'));
            }
        }
        $this->assertSame('Le voyage', $film->refresh()->titre);
    }

    public function test_update_moves_film_and_updates_both_sets_of_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $film = Film::create($this->filmData());
        $oldGenre = $film->genre;
        $oldDistributor = $film->distributeur;
        $genre = Genre::create(['nom' => 'Action']);
        $distributor = Distributeur::create(['telephone' => '0102030405', 'nom' => 'Atlas']);
        $this->put(route('films.update', $film), [
            'titre' => 'Nouvelle version', 'resum' => 'Nouvelle histoire', 'duree_minutes' => 1,
            'date_debut_affiche' => '2023-01-02', 'id_genre' => $genre->getKey(), 'id_distributeur' => $distributor->getKey(),
        ])->assertRedirectToRoute('films.index')->assertSessionHas('success');
        $this->assertSame('Nouvelle version', $film->refresh()->titre);
        $this->assertTrue($film->genre->is($genre));
        $this->assertTrue($film->distributeur->is($distributor));
        foreach (['genres' => [$oldGenre, $genre], 'distributeurs' => [$oldDistributor, $distributor]] as $list => [$old, $new]) {
            $counts = $this->get(route($list.'.index'))->assertOk()->viewData($list)->pluck('films_count', $old->getKeyName());
            $this->assertSame(0, $counts[$old->getKey()]);
            $this->assertSame(1, $counts[$new->getKey()]);
        }
    }

    public function test_catalogue_actions_do_not_appear_in_related_film_tables(): void
    {
        $this->actingAs(User::factory()->create());
        $film = Film::create($this->filmData());
        $edit = route('films.edit', $film);
        $delete = route('films.destroy', $film);
        $this->get('/films')->assertOk()->assertSee(route('films.create'))->assertSee($edit)
            ->assertSee($delete)->assertSee('Supprimer le film « Le voyage » ?');
        foreach ([route('genres.show', $film->genre), route('distributeurs.show', $film->distributeur)] as $url) {
            $this->get($url)->assertOk()->assertSee(route('films.show', $film))
                ->assertDontSee($edit)->assertDontSee('action="'.$delete.'"', false);
        }
    }

    public function test_film_page_shows_only_its_screenings_and_existing_links(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $film = Film::where('titre', 'Dernière Mission')->firstOrFail();
        $this->get('/film/'.$film->getKey())->assertOk()
            ->assertSee(route('films.edit', $film))->assertSee(route('films.destroy', $film))
            ->assertSee(route('genres.show', $film->genre))->assertSee(route('distributeurs.show', $film->distributeur))
            ->assertSeeTextInOrder(['16/12/2026', '14:00', 'Salle 1'])->assertDontSeeText('Salle 2');
    }

    public function test_film_without_screenings_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $film = Film::create($this->filmData());
        $this->get(route('films.show', $film))->assertSeeText('Aucune séance pour ce film.');
        $this->delete(route('films.destroy', $film))->assertRedirectToRoute('films.index')->assertSessionHas('success');
        $this->assertModelMissing($film);
    }

    public function test_screenings_prevent_film_deletion(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $film = Film::has('seances')->firstOrFail();
        $this->delete(route('films.destroy', $film))->assertRedirectToRoute('films.index')
            ->assertSessionHas('error', 'Impossible de supprimer ce film car des séances lui sont encore associées.');
        $this->assertModelExists($film);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_foreign_key_violation_during_delete_is_handled(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $film = Film::doesntHave('seances')->firstOrFail();
        DB::statement('CREATE TEMP TRIGGER attach_screening BEFORE DELETE ON films
            BEGIN SELECT RAISE(ABORT, \'FOREIGN KEY constraint failed\'); END');
        $this->delete(route('films.destroy', $film))->assertRedirectToRoute('films.index')
            ->assertSessionHas('error', 'Impossible de supprimer ce film car des séances lui sont encore associées.');
        $this->assertModelExists($film);
        $this->assertSame(0, $film->seances()->count());
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_missing_resources_return_404(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/film/999')->assertNotFound();
        $this->get('/films/999/edit')->assertNotFound();
        $this->patch('/films/999')->assertNotFound();
        $this->delete('/films/999')->assertNotFound();
    }
}
