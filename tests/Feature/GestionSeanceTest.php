<?php

namespace Tests\Feature;

use App\Models\Seance;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GestionSeanceTest extends TestCase
{
    private Seance $seance;

    /** @var array<string, int|string> */
    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CinemaTestSeeder::class);
        $this->seance = Seance::where('id_salle', 1)->firstOrFail();
        $this->payload = Seance::where('id_salle', 2)->firstOrFail()
            ->only(['id_film', ...array_keys(Seance::POSTES)])
            + ['date' => '2024-02-29', 'heure' => '09:15', 'id_salle' => 3];
    }

    public function test_guests_cannot_view_edit_update_or_delete_a_screening(): void
    {
        $url = route('seances.show', $this->seance);
        $this->get($url)->assertRedirectToRoute('login');
        $this->get($url.'/edit')->assertRedirectToRoute('login');
        $this->put($url, $this->payload)->assertRedirectToRoute('login');
        $this->patch($url, $this->payload)->assertRedirectToRoute('login');
        $this->delete($url)->assertRedirectToRoute('login');
        $this->assertSame(1, $this->seance->refresh()->id_salle);
    }

    public function test_schedule_and_film_link_to_details_with_staff_and_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $show = route('seances.show', $this->seance);
        $film = route('films.show', $this->seance->id_film);
        $edit = route('seances.edit', $this->seance);
        $this->get('/seances')->assertOk()->assertSee('href="'.$show.'"', false)->assertSee($edit);
        $this->get($film)->assertOk()->assertSee('href="'.$show.'"', false);
        $this->get($show)->assertOk()->assertSee($film)->assertSee($edit)
            ->assertSee(route('seances.index'))->assertSee('value="DELETE"', false)
            ->assertSee('Supprimer la séance de « Dernière Mission »')
            ->assertSeeTextInOrder([
                '16/12/2026 à 14:00', 'Salle 1', 'Dernière Mission',
                'Ouvreur', 'Dubois Hugo', 'Technicien', 'Martin Lucas', 'Ménage', 'Robert Adam',
            ]);
    }

    public function test_edit_prefills_all_fields_and_filters_the_roles(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->get(route('seances.edit', $this->seance))->assertOk()
            ->assertSee(route('seances.update', $this->seance))->assertSee('value="PUT"', false)
            ->assertSee('name="_token"', false)->assertSee('value="2026-12-16"', false)
            ->assertSee('value="14:00"', false)->assertSee('value="1" selected', false);
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach (['id_film', 'id_salle', ...array_keys(Seance::POSTES)] as $field) {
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
        $this->put(route('seances.update', $this->seance), $this->payload + ['debut_seance' => 'invalid'])
            ->assertSessionHasNoErrors()->assertRedirectToRoute('seances.index')
            ->assertSessionHas('success', 'La séance a été modifiée avec succès.');
        $this->assertDatabaseCount('seances', 3);
        $this->seance->refresh();
        $this->assertSame('2024-02-29 11:40:00', $this->seance->fin_seance->toDateTimeString());
        $this->assertSame('2024-02-29 09:15:00', $this->seance->debut_seance->toDateTimeString());
        foreach (['id_film', 'id_salle', ...array_keys(Seance::POSTES)] as $field) {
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
            'date' => '2025-02-29', 'heure' => '24:00', 'id_salle' => str_repeat('a', 256),
        ] + $this->payload)->assertSessionHasErrors(['date', 'heure', 'id_salle']);
        foreach (['id_film', 'id_salle', ...array_keys(Seance::POSTES)] as $field) {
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
            ->assertSee('value="2024-02-29"', false)->assertSee('value="3" selected', false)
            ->assertDontSee('value="14:00"', false);
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        foreach (['id_film', 'id_salle', ...array_keys(Seance::POSTES)] as $field) {
            $selected = $page->querySelector("select[name='$field'] option[selected]");
            $this->assertSame((string) $this->payload[$field], $selected->getAttribute('value'));
        }
    }

    public function test_update_rejects_distinct_employees_in_incompatible_roles(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('seances.update', $this->seance), [
            'id_personne_technicien' => $this->payload['id_personne_ouvreur'],
            'id_personne_ouvreur' => $this->payload['id_personne_menage'],
            'id_personne_menage' => $this->payload['id_personne_technicien'],
        ] + $this->payload)->assertSessionHasErrors(array_keys(Seance::POSTES));
        $this->assertSame(1, $this->seance->refresh()->id_salle);
    }

    public function test_update_rejects_duplicate_assignments(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('seances.update', $this->seance), [
            'id_personne_ouvreur' => $this->payload['id_personne_menage'],
        ] + $this->payload)->assertSessionHasErrors([
            'id_personne_ouvreur' => 'Chaque poste doit être occupé par une personne différente.',
        ]);
        $this->assertSame(1, $this->seance->refresh()->id_salle);
    }

    public function test_deletion_preserves_other_screenings_film_and_employees(): void
    {
        $this->actingAs(User::factory()->create());
        $others = Seance::whereKeyNot($this->seance->getKey())->get();
        $related = [$this->seance->film, $this->seance->salle, $this->seance->technicien, $this->seance->ouvreur, $this->seance->menage];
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

    public function test_member_history_prevents_deletion(): void
    {
        $this->actingAs(User::factory()->create());
        DB::table('historique_membre')->insert([
            'id_membre' => 1, 'id_seance' => $this->seance->getKey(), 'date' => now(),
        ]);
        $this->delete(route('seances.destroy', $this->seance))->assertSessionHas('error');
        $this->assertModelExists($this->seance);
    }

    public function test_missing_film_does_not_break_the_schedule_or_details(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seance->update(['id_film' => 99999]);
        foreach (['/seances', route('seances.show', $this->seance)] as $url) {
            $this->get($url)->assertOk()->assertSeeText('Film indisponible')
                ->assertDontSee(route('films.show', 99999));
        }
    }
}
