<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    protected $table = 'films';

    protected $primaryKey = 'id_film';

    public $timestamps = false;

    protected $fillable = [
        'id_genre',
        'id_distributeur',
        'titre',
        'resum',
        'date_debut_affiche',
        'date_fin_affiche',
        'duree_minutes',
        'annee_production',
    ];

    protected function casts(): array
    {
        return [
            'date_debut_affiche' => 'date',
            'date_fin_affiche' => 'date',
            'duree_minutes' => 'integer',
            'annee_production' => 'integer',
        ];
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'id_genre', 'id_genre');
    }

    public function distributeur(): BelongsTo
    {
        return $this->belongsTo(Distributeur::class, 'id_distributeur', 'id_distributeur');
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'id_film', 'id_film');
    }
}
