<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CinemaSeeder extends Seeder
{
    /**
     * Charge les données du dump (database/sql/cinema_data.sql).
     */
    public function run(): void
    {
        foreach (['genres', 'distributeurs', 'films', 'personnes', 'fonctions', 'employes', 'salles'] as $table) {
            if (DB::table($table)->exists()) {
                throw new \RuntimeException("Import annulé : la table {$table} contient déjà des données.");
            }
        }

        // Le genre « detective » a l'id 0 : sans ce mode, MySQL le renumérote.
        DB::statement("SET SESSION sql_mode = CONCAT(@@SESSION.sql_mode, ',NO_AUTO_VALUE_ON_ZERO')");

        DB::unprepared(file_get_contents(database_path('sql/cinema_data.sql')));
    }
}
