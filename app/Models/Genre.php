<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Genre extends Model
{
    protected $table = 'genres';

    protected $primaryKey = 'id_genre';

    public $timestamps = false;

    protected $fillable = ['nom'];

    public function films(): HasMany
    {
        return $this->hasMany(Film::class, 'id_genre', 'id_genre');
    }
}
