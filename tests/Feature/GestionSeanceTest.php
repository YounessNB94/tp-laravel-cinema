<?php

namespace Tests\Feature;

use App\Models\Seance;
use App\Models\User;
use Database\Seeders\CinemaSeeder;
use Dom\HTMLDocument;
use Tests\TestCase;

class GestionSeanceTest extends TestCase
{
    private Seance $seance;

    /** @var array<string, int|string> */
    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CinemaSeeder::class);
        $this->seance = Seance::where('salle', 'Salle 1')->firstOrFail();
        $this->payload = Seance::where('salle', 'Salle 2')->firstOrFail()
            ->only(['film_id', ...array_keys(Seance::POSTES)])
            + ['date' => '2024-02-29', 'heure' => '09:15', 'salle' => 'Salle A'];
    }

    public function test_guests_cannot_view_edit_update_or_delete_a_screening(): void
    {
        $url = route('seances.show', $this->seance);
        $this->get($url)->assertRedirectToRoute('login');
        $this->get($url.'/edit')->assertRedirectToRoute('login');
        $this->put($url, $this->payload)->assertRedirectToRoute('login');
        $this->patch($url, $this->payload)->assertRedirectToRoute('login');
        $this->delete($url)->assertRedirectToRoute('login');
        $this->assertSame('Salle 1', $this->seance->refresh()->salle);
    }

    public function test_schedule_and_film_link_to_details_with_staff_and_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $show = route('seances.show', $this->seance);
        $film = route('films.show', $this->seance->film_id);
        $edit = route('seances.edit', $this->seance);
        $this->get('/seances')->assertOk()->assertSee('href="'.$show.'"', false)->assertSee($edit);
        $this->get($film)->assertOk()->assertSee('href="'.$show.'"', false);
        $this->get($show)->assertOk()->assertSee($film)->assertSee($edit)
            ->assertSee(route('seances.index'))->assertSee('value="DELETE"', false)
            ->assertSee('Supprimer la séance de « Dernière Mission »')
            ->assertSeeTextInOrder([
                '16/12/2026 à 14:00', 'Salle 1', 'Dernière Mission',
                'Projectionniste', 'Martin Lucas', 'Caissier', 'Dubois Hugo', 'Contrôleur', 'Robert Adam',
            ]);
    }

    public function test_edit_prefills_all_fields_and_filters_the_roles(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->get(route('seances.edit', $this->seance))->assertOk()
            ->assertSee(route('seances.update', $this->seance))->assertSee('value="PUT"', false)
            ->assertSee('name="_token"', false)->assertSee('value="2026-12-16"', false)
            ->assertSee('value="14:00"', false)->assertSee('value="Salle 1"', false);
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach (['film_id', ...array_keys(Seance::POSTES)] as $field) {
            $selected = $page->querySelector("select[name='$field'] option[selected]");
            $this->assertSame((string) $this->seance->$field, $selected->getAttribute('value'));
        }
        foreach (array_keys(Seance::POSTES) as $field) {
            $options = $page->querySelectorAll("select[name='$field'] option:not([value=''])");
            $ids = [];
            foreach ($options as $option) {
                $ids[] = (int) $option->getAttribute('value');
            }
            $this->assertEqualsCanonicalizing([$this->seance->$field, $this->payload[$field]], $ids);
        }
    }

    public function test_update_replaces_film_schedule_room_and_staff_on_the_same_record(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('seances.update', $this->seance), $this->payload + ['date_heure' => 'invalid'])
            ->assertSessionHasNoErrors()->assertRedirectToRoute('seances.index')
            ->assertSessionHas('success', 'La séance a été modifiée avec succès.');
        $this->assertDatabaseCount('seances', 3);
        $this->seance->refresh();
        $this->assertSame('2024-02-29 09:15:00', $this->seance->date_heure->toDateTimeString());
        foreach (['film_id', 'salle', ...array_keys(Seance::POSTES)] as $field) {
            $this->assertSame($this->payload[$field], $this->seance->$field);
        }
    }

    public function test_invalid_update_rejects_missing_fields_invalid_schedule_and_unknown_ids(): void
    {
        $this->actingAs(User::factory()->create());
        $url = route('seances.update', $this->seance);
        $original = $this->seance->getAttributes();
        $this->put($url)->assertSessionHasErrors(array_keys($this->payload));
        $this->patch($url, [
            'date' => '2025-02-29', 'heure' => '24:00', 'salle' => str_repeat('a', 256),
        ] + $this->payload)->assertSessionHasErrors(['date', 'heure', 'salle']);
        foreach (['film_id', ...array_keys(Seance::POSTES)] as $field) {
            $this->put($url, [$field => 99999] + $this->payload)->assertOnlyInvalid($field);
        }
        $this->assertSame($original, $this->seance->refresh()->getAttributes());
    }

    public function test_edit_preserves_submitted_values_after_validation_failure(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->followingRedirects()->from(route('seances.edit', $this->seance))
            ->put(route('seances.update', $this->seance), ['heure' => ''] + $this->payload)
            ->assertOk()->assertSeeText('Ce champ est obligatoire.')
            ->assertSee('value="2024-02-29"', false)->assertSee('value="Salle A"', false)
            ->assertDontSee('value="14:00"', false);
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach (['film_id', ...array_keys(Seance::POSTES)] as $field) {
            $selected = $page->querySelector("select[name='$field'] option[selected]");
            $this->assertSame((string) $this->payload[$field], $selected->getAttribute('value'));
        }
    }

    public function test_update_rejects_distinct_employees_in_incompatible_roles(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('seances.update', $this->seance), [
            'projectionniste_id' => $this->payload['caissier_id'],
            'caissier_id' => $this->payload['controleur_id'],
            'controleur_id' => $this->payload['projectionniste_id'],
        ] + $this->payload)->assertSessionHasErrors(array_keys(Seance::POSTES));
        $this->assertSame('Salle 1', $this->seance->refresh()->salle);
    }

    public function test_update_rejects_duplicate_assignments(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('seances.update', $this->seance), [
            'caissier_id' => $this->payload['controleur_id'],
        ] + $this->payload)->assertSessionHasErrors([
            'caissier_id' => 'Chaque poste doit être occupé par une personne différente.',
        ]);
        $this->assertSame('Salle 1', $this->seance->refresh()->salle);
    }

    public function test_deletion_preserves_other_screenings_film_and_employees(): void
    {
        $this->actingAs(User::factory()->create());
        $others = Seance::whereKeyNot($this->seance->id)->get();
        $related = [$this->seance->film, $this->seance->projectionniste, $this->seance->caissier, $this->seance->controleur];
        $this->delete(route('seances.destroy', $this->seance))->assertRedirectToRoute('seances.index')
            ->assertSessionHas('success', 'La séance a été supprimée avec succès.');
        $this->assertModelMissing($this->seance);
        $this->assertDatabaseCount('seances', 2);
        foreach ([...$others, ...$related] as $model) {
            $this->assertModelExists($model);
        }
    }

    public function test_unknown_screenings_return_404(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/seances/99999')->assertNotFound();
        $this->get('/seances/99999/edit')->assertNotFound();
        $this->put('/seances/99999', $this->payload)->assertNotFound();
        $this->delete('/seances/99999')->assertNotFound();
        $this->get('/seances/abc')->assertNotFound();
    }
}
