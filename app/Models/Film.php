<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    protected $table = 'films';

    protected $fillable = [
        'titre',
        'synopsis',
        'duree',
        'date_sortie',
        'genre_id',
        'distributeur_id',
    ];

    protected function casts(): array
    {
        return [
            'date_sortie' => 'date',
            'duree' => 'integer',
        ];
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'genre_id');
    }

    public function distributeur(): BelongsTo
    {
        return $this->belongsTo(
            Distributeur::class,
            'distributeur_id'
        );
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'film_id');
    }
}
