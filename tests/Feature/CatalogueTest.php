<?php

namespace Tests\Feature;

use App\Models\Film;
use Database\Seeders\CinemaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null]);
    }

    public function test_catalogue_links_and_pagination(): void
    {
        $this->seed(CinemaSeeder::class);
        $film = Film::where('titre', 'Dernière Mission')->firstOrFail();

        $this->get('/films')->assertOk()
            ->assertViewHas('films', fn ($films) => $films->count() === 10)
            ->assertSee(route('films.show', $film))
            ->assertSee(route('genres.show', $film->genre))
            ->assertSee(route('distributeurs.show', $film->distributeur));

        $this->get('/films?page=2')->assertOk()
            ->assertViewHas('films', fn ($films) => $films->count() === 5);
    }

    public function test_film_and_related_lists(): void
    {
        $this->seed(CinemaSeeder::class);
        $film = Film::where('titre', 'Dernière Mission')->firstOrFail();

        $this->get('/film/'.$film->id)->assertOk()
            ->assertSeeText($film->titre)->assertSeeText($film->synopsis)
            ->assertSeeText('15/01/2025')->assertSeeText('120 min')
            ->assertSeeText('Action')->assertSeeText('Nova Pictures');

        $this->get('/genre/'.$film->genre_id)->assertOk()
            ->assertSeeText($film->genre->description)->assertSeeText($film->titre)
            ->assertSeeText('Impact final')->assertDontSeeText('Lune artificielle');

        $this->get('/distributeur/'.$film->distributeur_id)->assertOk()
            ->assertSeeText($film->distributeur->description)->assertSeeText($film->titre)
            ->assertSeeText('Lune artificielle')->assertDontSeeText('Impact final');
    }

    public function test_unknown_and_malformed_ids_return_404(): void
    {
        foreach (['film', 'genre', 'distributeur'] as $path) {
            $this->get('/'.$path.'/999999')->assertNotFound();
            $this->get('/'.$path.'/1abc')->assertNotFound();
        }
    }
}
