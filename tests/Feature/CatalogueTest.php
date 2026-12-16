<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_catalogue_links_and_pagination(): void
    {
        $this->seed(CinemaTestSeeder::class);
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
        $this->seed(CinemaTestSeeder::class);
        $film = Film::where('titre', 'Dernière Mission')->firstOrFail();

        $this->get('/film/'.$film->getKey())->assertOk()
            ->assertSeeText($film->titre)->assertSeeText($film->resum)
            ->assertSeeText('15/01/2025')->assertSeeText('120 min')
            ->assertSeeText('Action')->assertSeeText('Nova Pictures');

        $this->get('/genre/'.$film->id_genre)->assertOk()
            ->assertSeeText($film->genre->nom)->assertSeeText($film->titre)
            ->assertSeeText('Impact final')->assertDontSeeText('Lune artificielle');

        $this->get('/distributeur/'.$film->id_distributeur)->assertOk()
            ->assertSeeText($film->distributeur->telephone)->assertSeeText($film->titre)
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
