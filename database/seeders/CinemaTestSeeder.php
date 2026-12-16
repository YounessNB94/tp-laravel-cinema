<?php

namespace Database\Seeders;

use App\Models\Distributeur;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Fonction;
use App\Models\Genre;
use App\Models\Personne;
use App\Models\Salle;
use App\Models\Seance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CinemaTestSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('testing') || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \LogicException('Jeu de données réservé aux tests SQLite en mémoire.');
        }

        DB::transaction(function () {

            $genres = [];
            foreach (['Action', 'Comédie', 'Science-fiction', 'Drame', 'Horreur'] as $nom) {
                $genres[$nom] = Genre::create(['nom' => $nom]);
            }

            $distributeurs = [];
            foreach (['Nova Pictures', 'Horizon Films', 'Atlas Studio'] as $nom) {
                $distributeurs[$nom] = Distributeur::create(['nom' => $nom, 'telephone' => '0102030405']);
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
                        'resum' => $film[1],
                        'duree_minutes' => $film[2],
                        'date_debut_affiche' => $film[3],
                        'id_genre' => $genres[$film[4]]->getKey(),
                        'id_distributeur' => $distributeurs[$film[5]]->getKey(),
                    ]
                );
            }

            // Fonctions
            $fonctions = [];

            foreach (['projectionniste', 'hotesse', 'agent entretien'] as $nom) {
                $fonctions[$nom] = Fonction::firstOrCreate([
                    'nom' => $nom, 'salaire' => '20000', 'cadre' => false,
                ]);
            }

            // Les identifiants des personnes et des employés ne doivent pas coïncider.
            Personne::create([
                'nom' => 'Test', 'prenom' => 'Camille', 'date_naissance' => '1990-01-01',
                'email' => 'camille@example.test', 'cpostal' => '75001', 'ville' => 'Paris', 'pays' => 'France',
            ]);

            // Personnes et employés
            $employes = [];

            $listeEmployes = [
                ['Martin', 'Lucas', 'projectionniste'],
                ['Bernard', 'Emma', 'projectionniste'],
                ['Dubois', 'Hugo', 'hotesse'],
                ['Thomas', 'Léa', 'hotesse'],
                ['Robert', 'Adam', 'agent entretien'],
                ['Richard', 'Sarah', 'agent entretien'],
            ];

            foreach ($listeEmployes as $donnees) {
                $personne = Personne::firstOrCreate([
                    'nom' => $donnees[0],
                    'prenom' => $donnees[1],
                    'date_naissance' => '1990-01-01', 'email' => $donnees[0].'@example.test',
                    'cpostal' => '75001', 'ville' => 'Paris', 'pays' => 'France',
                ]);

                $employes[] = Employe::updateOrCreate(
                    ['id_personne' => $personne->getKey()],
                    ['id_fonction' => $fonctions[$donnees[2]]->getKey()]
                );
            }

            foreach ([
                [0, '2026-12-16 14:00', 0, 2, 4],
                [1, '2026-12-16 18:00', 1, 3, 5],
                [2, '2026-12-17 20:00', 0, 3, 4],
            ] as [$index, $debut, $tech, $accueil, $menage]) {
                $salle = Salle::create(['numero_salle' => $index + 1, 'nom_salle' => 'Studio', 'etage_salle' => 1, 'places' => 100]);
                Seance::create([
                    'id_film' => $films[$index]->getKey(),
                    'id_salle' => $salle->getKey(),
                    'debut_seance' => $debut,
                    'fin_seance' => Carbon::parse($debut)->addMinutes($films[$index]->duree_minutes),
                    'id_personne_technicien' => $employes[$tech]->id_personne,
                    'id_personne_ouvreur' => $employes[$accueil]->id_personne,
                    'id_personne_menage' => $employes[$menage]->id_personne,
                ]);
            }
        });
    }
}
