<?php

namespace Tests\Feature;

use App\Models\Seance;
use Database\Seeders\CinemaSeeder;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreSeanceTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, int|string> */
    private array $payload;

    protected function beforeRefreshingDatabase(): void
    {
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CinemaSeeder::class);
        $this->payload = Seance::where('salle', 'Salle 1')->firstOrFail()
            ->only(['film_id', 'projectionniste_id', 'caissier_id', 'controleur_id'])
            + ['date' => '2024-02-29', 'heure' => '09:15', 'salle' => 'Salle A'];
    }

    public function test_form_displays_only_the_right_people_for_each_position(): void
    {
        $this->get('/seances')->assertSee(route('seances.create'))->assertSeeText('Nouvelle séance');
        $response = $this->get('/seances/create')->assertOk()
            ->assertSee(route('seances.store'))->assertSee('name="_token"', false)
            ->assertSeeText('Annuler')->assertSeeText('Dernière Mission');

        $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach ([
            'projectionniste_id' => ['Bernard Emma', 'Martin Lucas'],
            'caissier_id' => ['Dubois Hugo', 'Thomas Léa'],
            'controleur_id' => ['Richard Sarah', 'Robert Adam'],
        ] as $field => $names) {
            $options = $document->querySelectorAll("select[name='$field'] option:not([value=''])");
            $actual = [];
            foreach ($options as $option) {
                $actual[] = trim($option->textContent);
            }
            $this->assertEqualsCanonicalizing($names, $actual);
        }
    }

    public function test_creation_redirects_and_displays_the_saved_screening(): void
    {
        $this->post('/seances', $this->payload)->assertSessionHasNoErrors()
            ->assertRedirectToRoute('seances.index')->assertSessionHas('success');

        $this->assertDatabaseCount('seances', 4);
        $this->assertDatabaseHas('seances', array_diff_key($this->payload, array_flip(['date', 'heure']))
            + ['date_heure' => '2024-02-29 09:15:00']);
        $this->get('/seances')->assertSeeText('La séance a été créée avec succès.')
            ->assertSeeTextInOrder(['29/02/2024', '09:15', 'Salle A']);
    }

    public function test_all_fields_are_required(): void
    {
        $this->post('/seances', [])->assertSessionHasErrors(array_keys($this->payload));
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_missing_references_are_rejected(): void
    {
        foreach (['film_id', 'projectionniste_id', 'caissier_id', 'controleur_id'] as $field) {
            $this->post('/seances', [$field => 999999] + $this->payload)->assertOnlyInvalid($field);
        }
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_incorrect_roles_are_rejected_even_with_distinct_ids(): void
    {
        $this->post('/seances', [
            'projectionniste_id' => $this->payload['caissier_id'],
            'caissier_id' => $this->payload['controleur_id'],
            'controleur_id' => $this->payload['projectionniste_id'],
        ] + $this->payload)->assertSessionHasErrors(['projectionniste_id', 'caissier_id', 'controleur_id']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_duplicate_assignments_are_rejected(): void
    {
        $this->post('/seances', ['caissier_id' => $this->payload['controleur_id']] + $this->payload)
            ->assertSessionHasErrors(['caissier_id' => 'Chaque poste doit être occupé par une personne différente.']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_invalid_date_time_and_room_are_rejected(): void
    {
        $this->post('/seances', [
            'date' => '2025-02-29', 'heure' => '24:00', 'salle' => str_repeat('a', 256),
        ] + $this->payload)->assertSessionHasErrors(['date', 'heure', 'salle']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_form_preserves_input_and_shows_french_errors(): void
    {
        $this->from('/seances/create')->post('/seances', ['heure' => ''] + $this->payload)
            ->assertRedirectToRoute('seances.create');
        $response = $this->get('/seances/create')->assertOk()->assertSeeText('Ce champ est obligatoire.')
            ->assertSee('value="Salle A"', false)->assertSee('value="2024-02-29"', false);
        foreach (['film_id', 'projectionniste_id', 'caissier_id', 'controleur_id'] as $field) {
            $response->assertSee('value="'.$this->payload[$field].'" selected', false);
        }
    }

    public function test_malformed_fields_do_not_break_the_form_after_redirection(): void
    {
        $this->followingRedirects()->from('/seances/create')->post('/seances', [
            'date' => ['2024-01-01'], 'heure' => ['18:00'], 'salle' => ['Salle 1'],
        ] + $this->payload)->assertOk()->assertSeeText('Le nom de la salle doit être du texte.');
        $this->assertDatabaseCount('seances', 3);
    }
}
