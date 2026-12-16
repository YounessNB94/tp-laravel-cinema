<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fonction extends Model
{
    protected $table = 'fonctions';

    protected $primaryKey = 'id_fonction';

    public $timestamps = false;

    protected $fillable = ['nom', 'salaire', 'cadre'];

    protected function casts(): array
    {
        return [
            'cadre' => 'boolean',
        ];
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class, 'id_fonction', 'id_fonction');
    }
}
