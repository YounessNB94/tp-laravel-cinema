<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('distributeurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('synopsis');
            $table->unsignedSmallInteger('duree');
            $table->date('date_sortie');
            $table->foreignId('genre_id')->constrained('genres');
            $table->foreignId('distributeur_id')->constrained('distributeurs');
            $table->timestamps();
        });

        Schema::create('personnes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->timestamps();
        });

        Schema::create('fonctions', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->timestamps();
        });

        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personne_id')->unique()
                ->constrained('personnes');
            $table->foreignId('fonction_id')->constrained('fonctions');
            $table->timestamps();
        });

        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained('films');
            $table->dateTime('date_heure');
            $table->string('salle');

            $table->foreignId('projectionniste_id')
                ->constrained('employes');

            $table->foreignId('caissier_id')
                ->constrained('employes');

            $table->foreignId('controleur_id')
                ->constrained('employes');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
        Schema::dropIfExists('employes');
        Schema::dropIfExists('fonctions');
        Schema::dropIfExists('personnes');
        Schema::dropIfExists('films');
        Schema::dropIfExists('distributeurs');
        Schema::dropIfExists('genres');
    }
};
