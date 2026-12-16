<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\User;
use Database\Seeders\CinemaTestSeeder;
use Dom\HTMLDocument;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    public function test_guest_sees_no_business_navigation_or_account_actions(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertDontSee('<nav', false)
            ->assertDontSee(route('films.index'))
            ->assertDontSee(route('genres.index'))
            ->assertDontSee(route('distributeurs.index'))
            ->assertDontSee(route('seances.index'))
            ->assertDontSee(route('logout'));
    }

    public function test_navigation_shows_only_existing_lists_and_links_work(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->get(route('films.index'))->assertOk()
            ->assertSeeText('Aucun film disponible.');
        $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR, 'UTF-8');
        $nav = $page->querySelector('header nav');

        $this->assertSame(2, $nav->querySelectorAll('.nav-section')->count());
        $this->assertSame('Films', trim($nav->querySelector('[aria-current="page"]')->textContent));
        $links = [];
        foreach ($nav->querySelectorAll('a') as $link) {
            $url = $link->getAttribute('href');
            $links[trim($link->textContent)] = $url;
            $this->get($url)->assertOk();
        }

        $this->assertSame([
            'Films' => route('films.index'),
            'Genres' => route('genres.index'),
            'Distributeurs' => route('distributeurs.index'),
            'Séances' => route('seances.index'),
        ], $links);
    }

    public function test_active_section_follows_the_current_resource(): void
    {
        $this->actingAs(User::factory()->create());
        $this->seed(CinemaTestSeeder::class);
        $film = Film::firstOrFail();

        foreach ([
            route('films.show', $film) => 'Catalogue',
            route('genres.show', $film->id_genre) => 'Catalogue',
            route('distributeurs.index') => 'Catalogue',
            route('distributeurs.show', $film->id_distributeur) => 'Catalogue',
            route('seances.index') => 'Programmation',
            route('seances.create') => 'Programmation',
        ] as $url => $section) {
            $html = $this->get($url)->assertOk()->getContent();
            $page = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');
            $active = $page->querySelectorAll('nav .nav-section.active > span');
            $this->assertCount(1, $active);
            $this->assertSame($section, $active->item(0)->textContent);
        }
    }

    public function test_flash_messages_are_escaped_and_displayed_once(): void
    {
        $this->actingAs(User::factory()->create());
        session()->flash('success', 'Enregistrement effectué.');
        session()->flash('error', 'Erreur <exemple>');
        session()->save();

        $this->get(route('films.index'))->assertOk()
            ->assertSee('role="status">Enregistrement effectué.', false)
            ->assertSee('role="alert">Erreur &lt;exemple&gt;', false);

        $this->get(route('seances.index'))->assertOk()
            ->assertDontSeeText('Enregistrement effectué.')
            ->assertDontSeeText('Erreur <exemple>');
    }

    public function test_delete_component_uses_confirmation_csrf_and_method_spoofing(): void
    {
        $this->blade('<x-delete-form :action="$action" />', ['action' => '/'])
            ->assertSee('method="POST"', false)
            ->assertSee('window.confirm(this.dataset.confirm)', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSeeText('Supprimer');
    }
}
