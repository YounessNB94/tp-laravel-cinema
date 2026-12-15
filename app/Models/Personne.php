<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Personne extends Model
{
    protected $table = 'personnes';

    protected $fillable = [
        'nom',
        'prenom',
    ];

    public function employe(): HasOne
    {
        return $this->hasOne(Employe::class, 'personne_id');
    }
}
