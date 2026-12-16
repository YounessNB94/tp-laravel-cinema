<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\CinemaSeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GenreTest extends TestCase
{
    public function test_guests_cannot_access_any_genre_action(): void
    {
        foreach (['/genres', '/genres/create', '/genre/1', '/genres/1/edit'] as $url) {
            $this->get($url)->assertRedirectToRoute('login');
        }

        $this->post('/genres', ['nom' => 'Essai'])->assertRedirectToRoute('login');
        $this->put('/genres/1')->assertRedirectToRoute('login');
        $this->patch('/genres/1')->assertRedirectToRoute('login');
        $this->delete('/genres/1')->assertRedirectToRoute('login');
        $this->assertDatabaseCount('genres', 0);
    }

    public function test_index_orders_and_paginates_genres_with_film_counts(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/genres')->assertOk()->assertSeeText('Aucun genre disponible.');
        $this->seed(CinemaSeeder::class);
        foreach (['Polar', 'Aventure', 'Western', 'Musical', 'Thriller', 'Fantastique'] as $nom) {
            Genre::create(['nom' => $nom]);
        }

        $this->expectsDatabaseQueryCount(4);
        $this->get('/genres')->assertOk()
            ->assertSeeTextInOrder(['Action', 'Films riches en action et en aventures.', '3', 'Consulter', 'Modifier', 'Supprimer', 'Aventure', '0', 'Comédie'])
            ->assertSee(route('genres.create'))
            ->assertDontSeeText('Western')
            ->assertViewHas('genres', fn ($genres) => $genres->count() === 10 && $genres->total() === 11);
        $this->get('/genres?page=2')->assertOk()->assertSeeText('Western')->assertDontSeeText('Aventure');
    }

    public function test_original_show_url_lists_related_films_and_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $genre = Genre::where('nom', 'Action')->firstOrFail();

        $this->assertSame('/genre/'.$genre->id, route('genres.show', $genre, false));
        $this->get('/genre/'.$genre->id)->assertOk()
            ->assertSeeText($genre->description)->assertSeeText('Dernière Mission')
            ->assertDontSeeText('Lune artificielle')
            ->assertSee(route('genres.index'))->assertSee(route('genres.edit', $genre))
            ->assertSee(route('genres.destroy', $genre))->assertSee('value="DELETE"', false)
            ->assertSee('Supprimer le genre « Action » ?');
    }

    public function test_creation_accepts_duplicate_names_and_an_optional_description(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/genres/create')->assertOk()->assertSee('name="_token"', false);
        Genre::create(['nom' => 'Polar', 'description' => 'Premier genre']);

        $this->post('/genres', ['nom' => 'Polar', 'id' => 999])
            ->assertRedirectToRoute('genres.index')->assertSessionHas('success');
        $this->assertDatabaseCount('genres', 2);
        $this->assertDatabaseHas('genres', ['nom' => 'Polar', 'description' => null]);
        $this->assertDatabaseMissing('genres', ['id' => 999]);
    }

    public function test_invalid_creation_keeps_input_and_shows_french_errors(): void
    {
        $this->actingAs(User::factory()->create());
        $this->followingRedirects()->from('/genres/create')->post('/genres', [
            'nom' => ' ', 'description' => 'Texte conservé',
        ])->assertOk()->assertSeeText('Le nom du genre est obligatoire.')->assertSeeText('Texte conservé');

        $this->post('/genres', ['nom' => ['a'], 'description' => ['b']])
            ->assertSessionHasErrors(['nom', 'description']);
        $this->post('/genres', ['nom' => str_repeat('a', 256), 'description' => str_repeat('é', 32768)])
            ->assertSessionHasErrors(['nom', 'description']);
        $this->assertDatabaseCount('genres', 0);
    }

    public function test_edit_is_prefilled_and_update_can_clear_description(): void
    {
        $this->actingAs(User::factory()->create());
        $genre = Genre::create(['nom' => 'Polar', 'description' => 'Ancienne description']);

        $this->get(route('genres.edit', $genre))->assertOk()->assertSee('value="Polar"', false)
            ->assertSeeText('Ancienne description')->assertSee('value="PUT"', false);
        $this->put(route('genres.update', $genre), ['nom' => 'Thriller', 'description' => ''])
            ->assertRedirectToRoute('genres.index')->assertSessionHas('success');
        $this->assertDatabaseHas('genres', ['id' => $genre->id, 'nom' => 'Thriller', 'description' => null]);
    }

    public function test_invalid_update_leaves_genre_unchanged(): void
    {
        $this->actingAs(User::factory()->create());
        $genre = Genre::create(['nom' => 'Musical']);
        $this->patch(route('genres.update', $genre), ['nom' => '', 'description' => 'Erreur'])
            ->assertSessionHasErrors('nom');
        $this->assertDatabaseHas('genres', ['id' => $genre->id, 'nom' => 'Musical', 'description' => null]);
    }

    public function test_unused_genre_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $genre = Genre::create(['nom' => 'Western']);
        $this->delete(route('genres.destroy', $genre))
            ->assertRedirectToRoute('genres.index')->assertSessionHas('success');
        $this->assertModelMissing($genre);
    }

    public function test_genre_with_films_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $genre = Film::firstOrFail()->genre;

        $this->followingRedirects()->delete(route('genres.destroy', $genre))
            ->assertOk()->assertSeeText('Impossible de supprimer ce genre car des films lui sont encore associés.');
        $this->assertModelExists($genre);
        $this->assertDatabaseCount('films', 15);
    }

    public function test_foreign_key_violation_during_delete_is_handled(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaSeeder::class);
        $genre = Genre::create(['nom' => 'Western']);

        DB::statement('CREATE TEMP TRIGGER attach_film BEFORE DELETE ON genres
            BEGIN UPDATE films SET genre_id = OLD.id WHERE id = (SELECT MIN(id) FROM films); END');

        $this->delete(route('genres.destroy', $genre))
            ->assertRedirectToRoute('genres.index')
            ->assertSessionHas('error', 'Impossible de supprimer ce genre car des films lui sont encore associés.');
        $this->assertModelExists($genre);
        $this->assertSame(0, $genre->films()->count());
        $this->assertDatabaseCount('films', 15);
    }

    public function test_unknown_genres_return_404(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/genre/999')->assertNotFound();
        $this->get('/genres/999/edit')->assertNotFound();
        $this->put('/genres/999', ['nom' => 'Polar'])->assertNotFound();
        $this->delete('/genres/999')->assertNotFound();
    }
}
