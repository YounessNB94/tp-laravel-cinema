<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employe extends Model
{
    protected $table = 'employes';

    protected $primaryKey = 'id_employe';

    public $timestamps = false;

    protected $fillable = ['id_personne', 'id_fonction'];

    public function personne(): BelongsTo
    {
        return $this->belongsTo(Personne::class, 'id_personne', 'id_personne');
    }

    public function fonction(): BelongsTo
    {
        return $this->belongsTo(Fonction::class, 'id_fonction', 'id_fonction');
    }
}
