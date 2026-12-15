<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    public const POSTES = [
        'projectionniste_id' => 'Projectionniste',
        'caissier_id' => 'Caissier',
        'controleur_id' => 'Contrôleur',
    ];

    protected $table = 'seances';

    protected $fillable = [
        'film_id',
        'date_heure',
        'salle',
        'projectionniste_id',
        'caissier_id',
        'controleur_id',
    ];

    protected function casts(): array
    {
        return [
            'date_heure' => 'datetime',
        ];
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'film_id');
    }

    public function projectionniste(): BelongsTo
    {
        return $this->belongsTo(
            Employe::class,
            'projectionniste_id'
        );
    }

    public function caissier(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'caissier_id');
    }

    public function controleur(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'controleur_id');
    }
}
