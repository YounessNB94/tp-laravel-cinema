<?php

namespace Tests\Feature;

use App\Models\Seance;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Tests\TestCase;

class SeanceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_navigation_and_empty_schedule(): void
    {
        $this->get('/films')->assertOk()->assertSee(route('seances.index'));
        $this->get('/seances')->assertOk()->assertSeeText('Aucune séance disponible.');
    }

    public function test_schedule_lists_films_and_staff_in_chronological_order(): void
    {
        $this->seed(CinemaTestSeeder::class);
        $seance = Seance::where('id_salle', 1)->firstOrFail();
        $seance->update(['debut_seance' => '2026-12-16 21:30:00']);

        $this->expectsDatabaseQueryCount(6);
        $this->get('/seances')->assertOk()
            ->assertSee(route('films.show', $seance->id_film))
            ->assertSeeTextInOrder([
                'Au-delà des étoiles', '16/12/2026', '18:00', 'Salle 2',
                'Thomas Léa', 'Bernard Emma', 'Richard Sarah',
                'Dernière Mission', '16/12/2026', '21:30', 'Salle 1',
                'Ouvreur', 'Dubois Hugo', 'Technicien', 'Martin Lucas', 'Ménage', 'Robert Adam',
                'Un dimanche de folie', '17/12/2026', '20:00', 'Salle 3',
                'Thomas Léa', 'Martin Lucas', 'Robert Adam',
            ]);
    }
}
