<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\Seance;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Dom\HTMLDocument;
use Tests\TestCase;

class StoreSeanceTest extends TestCase
{
    /** @var array<string, int|string> */
    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $this->payload = Seance::where('id_salle', 1)->firstOrFail()
            ->only(['id_film', 'id_personne_technicien', 'id_personne_ouvreur', 'id_personne_menage'])
            + ['date' => '2024-02-29', 'heure' => '09:15', 'id_salle' => 3];
    }

    public function test_form_displays_only_the_right_people_for_each_position(): void
    {
        $this->get('/seances')->assertSee(route('seances.create'))->assertSeeText('Nouvelle séance');
        $response = $this->get('/seances/create')->assertOk()
            ->assertSee(route('seances.store'))->assertSee('name="_token"', false)
            ->assertSeeText('Annuler')->assertSeeText('Dernière Mission');

        $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach ([
            'id_personne_technicien' => ['Bernard Emma', 'Martin Lucas'],
            'id_personne_ouvreur' => ['Dubois Hugo', 'Thomas Léa'],
            'id_personne_menage' => ['Richard Sarah', 'Robert Adam'],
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
            + ['debut_seance' => '2024-02-29 09:15:00']);
        $this->get('/seances')->assertSeeText('La séance a été créée avec succès.')
            ->assertSeeTextInOrder(['29/02/2024', '09:15', 'Salle 3']);
    }

    public function test_all_fields_are_required(): void
    {
        $this->post('/seances', [])->assertSessionHasErrors(array_keys($this->payload));
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_missing_references_are_rejected(): void
    {
        foreach (['id_film', 'id_salle', 'id_personne_technicien', 'id_personne_ouvreur', 'id_personne_menage'] as $field) {
            $this->post('/seances', [$field => 999999] + $this->payload)->assertOnlyInvalid($field);
        }
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_incorrect_roles_are_rejected_even_with_distinct_ids(): void
    {
        $this->post('/seances', [
            'id_personne_technicien' => $this->payload['id_personne_ouvreur'],
            'id_personne_ouvreur' => $this->payload['id_personne_menage'],
            'id_personne_menage' => $this->payload['id_personne_technicien'],
        ] + $this->payload)->assertSessionHasErrors(['id_personne_technicien', 'id_personne_ouvreur', 'id_personne_menage']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_duplicate_assignments_are_rejected(): void
    {
        $this->post('/seances', ['id_personne_ouvreur' => $this->payload['id_personne_menage']] + $this->payload)
            ->assertSessionHasErrors(['id_personne_ouvreur' => 'Chaque poste doit être occupé par une personne différente.']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_invalid_date_time_and_room_are_rejected(): void
    {
        $this->post('/seances', [
            'date' => '2025-02-29', 'heure' => '24:00', 'id_salle' => str_repeat('a', 256),
        ] + $this->payload)->assertSessionHasErrors(['date', 'heure', 'id_salle']);
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_form_preserves_input_and_shows_french_errors(): void
    {
        $this->from('/seances/create')->post('/seances', ['heure' => ''] + $this->payload)
            ->assertRedirectToRoute('seances.create');
        $response = $this->get('/seances/create')->assertOk()->assertSeeText('Ce champ est obligatoire.')
            ->assertSee('value="3" selected', false)->assertSee('value="2024-02-29"', false);
        foreach (['id_film', 'id_salle', 'id_personne_technicien', 'id_personne_ouvreur', 'id_personne_menage'] as $field) {
            $response->assertSee('value="'.$this->payload[$field].'" selected', false);
        }
    }

    public function test_malformed_fields_do_not_break_the_form_after_redirection(): void
    {
        $this->followingRedirects()->from('/seances/create')->post('/seances', [
            'date' => ['2024-01-01'], 'heure' => ['18:00'], 'id_salle' => ['Salle 1'],
        ] + $this->payload)->assertOk()->assertSeeText('Sélectionnez une valeur valide.');
        $this->assertDatabaseCount('seances', 3);
    }

    public function test_fallback_duration_and_midnight_crossing(): void
    {
        $film = Film::create(['titre' => 'Séance tardive']);
        $this->post('/seances', ['id_film' => $film->getKey(), 'heure' => '23:30'] + $this->payload)
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('seances', ['id_film' => $film->getKey(), 'fin_seance' => '2024-03-01 01:30:00']);
    }
}
