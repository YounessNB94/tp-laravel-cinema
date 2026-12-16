<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Salle extends Model
{
    protected $table = 'salles';

    protected $primaryKey = 'id_salle';

    public $timestamps = false;

    protected $fillable = ['numero_salle', 'nom_salle', 'etage_salle', 'places'];

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'id_salle', 'id_salle');
    }

    public function libelle(): string
    {
        return 'Salle '.$this->numero_salle.' · '.$this->nom_salle;
    }
}
