<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Database\Seeders\CinemaSeeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class CinemaSchemaTest extends TestCase
{
    public function test_previously_imported_tables_are_verified_without_recreation_or_rollback(): void
    {
        DB::table('migrations')->insert([
            'migration' => '2026_12_16_140725_create_cinema1_schema',
            'batch' => 1,
        ]);
        $film = Film::create(['titre' => 'Film importé']);
        $migration = require database_path('migrations/2026_12_15_095516_create_cinema_tables.php');
        $migration->up();
        $this->assertModelExists($film);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Retour arrière bloqué');
        $migration->down();
    }

    public function test_import_cannot_overwrite_existing_data(): void
    {
        Film::create(['titre' => 'Film existant']);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('la table films contient déjà des données');
        (new CinemaSeeder)->run();
    }

    public function test_zero_genre_is_distinct_from_no_genre_and_orphan_distributor_is_safe(): void
    {
        $this->actingAs(User::factory()->create());
        DB::table('genres')->insert(['id_genre' => 0, 'nom' => 'detective']);
        $film = Film::create(['titre' => 'Enquête', 'id_genre' => 0, 'id_distributeur' => 0]);
        $this->get('/films')->assertOk()->assertSee(route('genres.show', 0));
        $this->get('/genre/0')->assertOk()->assertSeeText('Enquête');
        $this->get(route('films.show', $film))->assertOk()->assertSeeText('detective');
        $this->get(route('films.edit', $film))->assertOk()->assertSee('value="0" selected', false);
        $this->get('/films/create')->assertOk()->assertDontSee('value="0" selected', false);
        $this->post('/films', ['titre' => 'Suite', 'id_genre' => '0'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('films', ['titre' => 'Suite', 'id_genre' => 0]);
        $this->put(route('films.update', $film), ['titre' => 'Enquête', 'id_genre' => '', 'id_distributeur' => ''])
            ->assertSessionHasNoErrors();
        $this->assertNull($film->refresh()->id_genre);
        $this->assertNull($film->id_distributeur);
    }

    public function test_incomplete_import_is_rejected_without_recreating_tables(): void
    {
        DB::table('migrations')->insert([
            'migration' => '2026_12_16_140725_create_cinema1_schema',
            'batch' => 1,
        ]);
        DB::statement('ALTER TABLE films RENAME COLUMN id_film TO legacy_id');
        $migration = require database_path('migrations/2026_12_15_095516_create_cinema_tables.php');
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('La table films ne correspond pas au schéma cinema1.');
        $migration->up();
    }
}
