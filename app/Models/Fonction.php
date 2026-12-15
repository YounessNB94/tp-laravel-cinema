<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fonction extends Model
{
    protected $table = 'fonctions';

    protected $fillable = [
        'nom',
    ];

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class, 'fonction_id');
    }
}
