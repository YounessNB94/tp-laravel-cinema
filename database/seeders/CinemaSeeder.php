<?php

namespace Database\Seeders;

use App\Models\Distributeur;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Fonction;
use App\Models\Genre;
use App\Models\Personne;
use App\Models\Seance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CinemaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Genres
            $genres = [];

            $listeGenres = [
                'Action' => 'Films riches en action et en aventures.',
                'Comédie' => 'Films humoristiques et divertissants.',
                'Science-fiction' => 'Films imaginant des mondes futuristes.',
                'Drame' => 'Films racontant des histoires humaines.',
                'Horreur' => 'Films à suspense et histoires effrayantes.',
            ];

            foreach ($listeGenres as $nom => $description) {
                $genres[$nom] = Genre::updateOrCreate(
                    ['nom' => $nom],
                    ['description' => $description]
                );
            }

            // Distributeurs
            $distributeurs = [];

            $listeDistributeurs = [
                'Nova Pictures' => 'Distribution de films internationaux.',
                'Horizon Films' => 'Distribution de films indépendants.',
                'Atlas Studio' => 'Distribution de productions grand public.',
            ];

            foreach ($listeDistributeurs as $nom => $description) {
                $distributeurs[$nom] = Distributeur::updateOrCreate(
                    ['nom' => $nom],
                    ['description' => $description]
                );
            }

            // Films
            $films = [];

            $listeFilms = [
                ['Dernière Mission', 'Un agent doit accomplir une ultime mission.', 120, '2025-01-15', 'Action', 'Nova Pictures'],
                ['Au-delà des étoiles', 'Une équipe explore une planète inconnue.', 145, '2025-02-12', 'Science-fiction', 'Atlas Studio'],
                ['Un dimanche de folie', 'Une famille vit une journée inattendue.', 95, '2025-03-05', 'Comédie', 'Horizon Films'],
                ['Le Dernier Souvenir', 'Un homme part à la recherche de son passé.', 110, '2025-04-16', 'Drame', 'Horizon Films'],
                ['La Maison silencieuse', 'Des visiteurs découvrent un terrible secret.', 98, '2025-05-21', 'Horreur', 'Nova Pictures'],
                ['Course contre la nuit', 'Un pilote participe à une course dangereuse.', 125, '2025-06-11', 'Action', 'Atlas Studio'],
                ['Lune artificielle', 'Une colonie spatiale lutte pour sa survie.', 130, '2025-07-09', 'Science-fiction', 'Nova Pictures'],
                ['Vacances imprévues', 'Deux amis organisent un voyage mouvementé.', 102, '2025-08-13', 'Comédie', 'Horizon Films'],
                ['Les Chemins croisés', 'Deux inconnus voient leurs destins se rejoindre.', 115, '2025-09-10', 'Drame', 'Atlas Studio'],
                ['Les Ombres du grenier', 'Une présence mystérieuse hante une maison.', 105, '2025-10-29', 'Horreur', 'Nova Pictures'],
                ['Impact final', 'Une équipe tente de sauver une ville.', 138, '2026-01-14', 'Action', 'Atlas Studio'],
                ['Paradoxe', 'Une scientifique découvre une anomalie temporelle.', 142, '2026-02-18', 'Science-fiction', 'Horizon Films'],
                ['Colocation impossible', 'Trois colocataires très différents doivent cohabiter.', 100, '2026-03-11', 'Comédie', 'Nova Pictures'],
                ['Une seconde chance', 'Une rencontre bouleverse la vie d’un musicien.', 118, '2026-04-15', 'Drame', 'Horizon Films'],
                ['Minuit passé', 'Un groupe découvre un phénomène inexplicable.', 107, '2026-05-20', 'Horreur', 'Atlas Studio'],
            ];

            foreach ($listeFilms as $film) {
                $films[] = Film::updateOrCreate(
                    ['titre' => $film[0]],
                    [
                        'synopsis' => $film[1],
                        'duree' => $film[2],
                        'date_sortie' => $film[3],
                        'genre_id' => $genres[$film[4]]->id,
                        'distributeur_id' => $distributeurs[$film[5]]->id,
                    ]
                );
            }

            // Fonctions
            $fonctions = [];

            foreach (['Projectionniste', 'Caissier', 'Contrôleur'] as $nom) {
                $fonctions[$nom] = Fonction::firstOrCreate([
                    'nom' => $nom,
                ]);
            }

            // Personnes et employés
            $employes = [];

            $listeEmployes = [
                ['Martin', 'Lucas', 'Projectionniste'],
                ['Bernard', 'Emma', 'Projectionniste'],
                ['Dubois', 'Hugo', 'Caissier'],
                ['Thomas', 'Léa', 'Caissier'],
                ['Robert', 'Adam', 'Contrôleur'],
                ['Richard', 'Sarah', 'Contrôleur'],
            ];

            foreach ($listeEmployes as $donnees) {
                $personne = Personne::firstOrCreate([
                    'nom' => $donnees[0],
                    'prenom' => $donnees[1],
                ]);

                $employes[] = Employe::updateOrCreate(
                    ['personne_id' => $personne->id],
                    ['fonction_id' => $fonctions[$donnees[2]]->id]
                );
            }

            // Séances
            Seance::updateOrCreate(
                [
                    'film_id' => $films[0]->id,
                    'date_heure' => '2026-12-16 14:00:00',
                    'salle' => 'Salle 1',
                ],
                [
                    'projectionniste_id' => $employes[0]->id,
                    'caissier_id' => $employes[2]->id,
                    'controleur_id' => $employes[4]->id,
                ]
            );

            Seance::updateOrCreate(
                [
                    'film_id' => $films[1]->id,
                    'date_heure' => '2026-12-16 18:00:00',
                    'salle' => 'Salle 2',
                ],
                [
                    'projectionniste_id' => $employes[1]->id,
                    'caissier_id' => $employes[3]->id,
                    'controleur_id' => $employes[5]->id,
                ]
            );

            Seance::updateOrCreate(
                [
                    'film_id' => $films[2]->id,
                    'date_heure' => '2026-12-17 20:00:00',
                    'salle' => 'Salle 3',
                ],
                [
                    'projectionniste_id' => $employes[0]->id,
                    'caissier_id' => $employes[3]->id,
                    'controleur_id' => $employes[4]->id,
                ]
            );
        });
    }
}
