<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    protected $table = 'employes';

    protected $fillable = [
        'personne_id',
        'fonction_id',
    ];

    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    public function fonction(): BelongsTo
    {
        return $this->belongsTo(Fonction::class, 'fonction_id');
    }

    public function seancesProjectionniste(): HasMany
    {
        return $this->hasMany(Seance::class, 'projectionniste_id');
    }

    public function seancesCaissier(): HasMany
    {
        return $this->hasMany(Seance::class, 'caissier_id');
    }

    public function seancesControleur(): HasMany
    {
        return $this->hasMany(Seance::class, 'controleur_id');
    }
}
