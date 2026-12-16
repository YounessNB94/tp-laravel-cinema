<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distributeur extends Model
{
    protected $table = 'distributeurs';

    protected $primaryKey = 'id_distributeur';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'telephone',
        'adresse',
        'cpostal',
        'ville',
        'pays',
    ];

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_distributeur', 'id_distributeur');
    }
}
