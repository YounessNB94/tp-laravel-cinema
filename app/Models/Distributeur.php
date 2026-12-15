<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distributeur extends Model
{
    protected $table = 'distributeurs';

    protected $fillable = [
        'nom',
        'description',
    ];

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'distributeur_id');
    }
}
