<?php

namespace Tests\Feature;

use App\Models\Seance;
use Database\Seeders\CinemaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeanceTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
        ]);
    }

    public function test_navigation_and_empty_schedule(): void
    {
        $this->get('/films')->assertOk()->assertSee(route('seances.index'));
        $this->get('/seances')->assertOk()->assertSeeText('Aucune séance disponible.');
    }

    public function test_schedule_lists_films_and_staff_in_chronological_order(): void
    {
        $this->seed(CinemaSeeder::class);
        $seance = Seance::where('salle', 'Salle 1')->firstOrFail();
        $seance->update(['date_heure' => '2026-12-16 21:30:00']);

        $this->expectsDatabaseQueryCount(11);
        $this->get('/seances')->assertOk()
            ->assertSee(route('films.show', $seance->film_id))
            ->assertSeeTextInOrder([
                'Au-delà des étoiles', '16/12/2026', '18:00', 'Salle 2',
                'Bernard Emma', 'Thomas Léa', 'Richard Sarah',
                'Dernière Mission', '16/12/2026', '21:30', 'Salle 1',
                'Projectionniste', 'Martin Lucas', 'Caissier', 'Dubois Hugo', 'Contrôleur', 'Robert Adam',
                'Un dimanche de folie', '17/12/2026', '20:00', 'Salle 3',
                'Martin Lucas', 'Thomas Léa', 'Robert Adam',
            ]);
    }
}
