<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Personne extends Model
{
    protected $table = 'personnes';

    protected $primaryKey = 'id_personne';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'email',
        'adresse',
        'cpostal',
        'ville',
        'pays',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    public function employe(): HasOne
    {
        return $this->hasOne(Employe::class, 'id_personne', 'id_personne');
    }

    public function nomComplet(): string
    {
        return mb_strtoupper($this->nom).' '.ucfirst($this->prenom);
    }
}
