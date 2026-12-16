<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createOrVerify('abonnements', ['id_abonnement', 'id_forfait', 'debut'], function (Blueprint $table) {
            $table->integer('id_abonnement', true);
            $table->integer('id_forfait');
            $table->dateTime('debut');
        });

        $this->createOrVerify('distributeurs', ['id_distributeur', 'nom', 'telephone', 'adresse', 'cpostal', 'ville', 'pays'], function (Blueprint $table) {
            $table->integer('id_distributeur', true);
            $table->string('nom');
            $table->string('telephone');
            $table->string('adresse')->nullable();
            $table->string('cpostal')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->nullable();
        });

        $this->createOrVerify('employes', ['id_employe', 'id_personne', 'id_fonction'], function (Blueprint $table) {
            $table->integer('id_employe', true);
            $table->integer('id_personne');
            $table->integer('id_fonction');
        });

        $this->createOrVerify('films', ['id_film', 'id_genre', 'id_distributeur', 'titre', 'resum', 'date_debut_affiche', 'date_fin_affiche', 'duree_minutes', 'annee_production'], function (Blueprint $table) {
            $table->integer('id_film', true);
            $table->integer('id_genre')->nullable();
            $table->integer('id_distributeur')->nullable();
            $table->string('titre');
            $table->string('resum')->nullable();
            $table->date('date_debut_affiche')->nullable();
            $table->date('date_fin_affiche')->nullable();
            $table->integer('duree_minutes')->nullable();
            $table->integer('annee_production')->nullable();
            $table->index('id_film', 'id_film');
            $table->index('id_genre', 'id_genre');
        });

        $this->createOrVerify('fonctions', ['id_fonction', 'nom', 'salaire', 'cadre'], function (Blueprint $table) {
            $table->integer('id_fonction', true);
            $table->string('nom');
            $table->string('salaire');
            $table->boolean('cadre');
        });

        $this->createOrVerify('forfaits', ['id_forfait', 'nom', 'resum', 'prix', 'duree_jours'], function (Blueprint $table) {
            $table->integer('id_forfait', true);
            $table->string('nom');
            $table->string('resum');
            $table->integer('prix');
            $table->integer('duree_jours');
        });

        $this->createOrVerify('genres', ['id_genre', 'nom'], function (Blueprint $table) {
            $table->integer('id_genre', true);
            $table->string('nom');
        });

        $this->createOrVerify('historique_membre', ['id_historique', 'id_membre', 'id_seance', 'date'], function (Blueprint $table) {
            $table->integer('id_historique', true);
            $table->integer('id_membre');
            $table->integer('id_seance');
            $table->dateTime('date');
        });

        $this->createOrVerify('membres', ['id_membre', 'id_personne', 'id_abonnement', 'date_inscription', 'debut_abonnement'], function (Blueprint $table) {
            $table->integer('id_membre', true);
            $table->integer('id_personne');
            $table->integer('id_abonnement');
            $table->dateTime('date_inscription');
            $table->dateTime('debut_abonnement');
        });

        $this->createOrVerify('personnes', ['id_personne', 'nom', 'prenom', 'date_naissance', 'email', 'adresse', 'cpostal', 'ville', 'pays'], function (Blueprint $table) {
            $table->integer('id_personne', true);
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->string('email');
            $table->string('adresse')->nullable();
            $table->string('cpostal');
            $table->string('ville');
            $table->string('pays');
        });

        $this->createOrVerify('reductions', ['id_reduction', 'nom', 'date_debut', 'date_fin', 'pourcentage_reduction'], function (Blueprint $table) {
            $table->integer('id_reduction', true);
            $table->string('nom');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->integer('pourcentage_reduction');
        });

        $this->createOrVerify('salles', ['id_salle', 'numero_salle', 'nom_salle', 'etage_salle', 'places'], function (Blueprint $table) {
            $table->integer('id_salle', true);
            $table->integer('numero_salle');
            $table->string('nom_salle');
            $table->integer('etage_salle');
            $table->integer('places');
        });

        $this->createOrVerify('seances', ['id', 'id_film', 'id_salle', 'id_personne_ouvreur', 'id_personne_technicien', 'id_personne_menage', 'debut_seance', 'fin_seance'], function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_film');
            $table->integer('id_salle');
            $table->integer('id_personne_ouvreur');
            $table->integer('id_personne_technicien');
            $table->integer('id_personne_menage');
            $table->dateTime('debut_seance');
            $table->dateTime('fin_seance');
        });
    }

    /** @param list<string> $columns */
    private function createOrVerify(string $name, array $columns, Closure $define): void
    {
        if (Schema::hasTable($name)) {
            if (! Schema::hasColumns($name, $columns)) {
                throw new RuntimeException("La table {$name} est incompatible avec cinema1.sql.");
            }

            return;
        }

        Schema::create($name, function (Blueprint $table) use ($define) {
            $table->engine('MyISAM');
            $table->charset('utf8mb3');
            $table->collation('utf8mb3_unicode_ci');
            $define($table);
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Retour arrière bloqué pour préserver les tables importées de cinema1.sql.');
    }
};
