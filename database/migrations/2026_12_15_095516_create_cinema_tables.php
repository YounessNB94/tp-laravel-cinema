<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Schéma repris du dump database/sql (cinema.sql).
 * Pas de clés étrangères : les données d'origine contiennent des
 * références orphelines (ex. id_distributeur = 0) qui les feraient échouer.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->increments('id_genre');
            $table->string('nom');
        });

        Schema::create('distributeurs', function (Blueprint $table) {
            $table->increments('id_distributeur');
            $table->string('nom');
            $table->string('telephone');
            $table->string('adresse')->nullable();
            $table->string('cpostal')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->nullable();
        });

        Schema::create('films', function (Blueprint $table) {
            $table->increments('id_film');
            $table->integer('id_genre')->nullable()->index();
            $table->integer('id_distributeur')->nullable()->index();
            $table->string('titre');
            $table->string('resum')->nullable();
            $table->date('date_debut_affiche')->nullable();
            $table->date('date_fin_affiche')->nullable();
            $table->integer('duree_minutes')->nullable();
            $table->integer('annee_production')->nullable();
        });

        Schema::create('personnes', function (Blueprint $table) {
            $table->increments('id_personne');
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->string('email');
            $table->string('adresse')->nullable();
            $table->string('cpostal');
            $table->string('ville');
            $table->string('pays');
        });

        Schema::create('fonctions', function (Blueprint $table) {
            $table->increments('id_fonction');
            $table->string('nom');
            $table->string('salaire');
            $table->boolean('cadre');
        });

        Schema::create('employes', function (Blueprint $table) {
            $table->increments('id_employe');
            $table->integer('id_personne')->index();
            $table->integer('id_fonction')->index();
        });

        Schema::create('salles', function (Blueprint $table) {
            $table->increments('id_salle');
            $table->integer('numero_salle');
            $table->string('nom_salle');
            $table->integer('etage_salle');
            $table->integer('places');
        });

        Schema::create('seances', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_film')->index();
            $table->integer('id_salle')->index();
            $table->integer('id_personne_ouvreur');
            $table->integer('id_personne_technicien');
            $table->integer('id_personne_menage');
            $table->dateTime('debut_seance');
            $table->dateTime('fin_seance');
        });

        Schema::create('forfaits', function (Blueprint $table) {
            $table->increments('id_forfait');
            $table->string('nom');
            $table->string('resum');
            $table->integer('prix');
            $table->integer('duree_jours');
        });

        Schema::create('abonnements', function (Blueprint $table) {
            $table->increments('id_abonnement');
            $table->integer('id_forfait');
            $table->dateTime('debut');
        });

        Schema::create('membres', function (Blueprint $table) {
            $table->increments('id_membre');
            $table->integer('id_personne');
            $table->integer('id_abonnement');
            $table->dateTime('date_inscription');
            $table->dateTime('debut_abonnement');
        });

        Schema::create('historique_membre', function (Blueprint $table) {
            $table->increments('id_historique');
            $table->integer('id_membre');
            $table->integer('id_seance');
            $table->dateTime('date');
        });

        Schema::create('reductions', function (Blueprint $table) {
            $table->increments('id_reduction');
            $table->string('nom');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->integer('pourcentage_reduction');
        });
    }

    public function down(): void
    {
        foreach ([
            'reductions', 'historique_membre', 'membres', 'abonnements',
            'forfaits', 'seances', 'salles', 'employes', 'fonctions',
            'personnes', 'films', 'distributeurs', 'genres',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
