<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    /** Champ => [libellé affiché, nom de la fonction dans la table fonctions] */
    public const POSTES = [
        'id_personne_ouvreur' => ['Ouvreur', 'hotesse'],
        'id_personne_technicien' => ['Technicien', 'projectionniste'],
        'id_personne_menage' => ['Ménage', 'agent entretien'],
    ];

    protected $table = 'seances';

    public $timestamps = false;

    protected $fillable = [
        'id_film',
        'id_salle',
        'id_personne_ouvreur',
        'id_personne_technicien',
        'id_personne_menage',
        'debut_seance',
        'fin_seance',
    ];

    protected function casts(): array
    {
        return [
            'debut_seance' => 'datetime',
            'fin_seance' => 'datetime',
        ];
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'id_salle', 'id_salle');
    }

    public function ouvreur(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'id_personne_ouvreur', 'id_personne');
    }

    public function technicien(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'id_personne_technicien', 'id_personne');
    }

    public function menage(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'id_personne_menage', 'id_personne');
    }
}
