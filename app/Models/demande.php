<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class demande extends Model
{
    protected $fillable = [
        'prenom',
        'nom',
        'telephone',
        'registre',
        'exemplaire',
        'statut',
        'mairie_id',
        'mairie',
    ];

    public function mairie()
    {
        return $this->belongsTo(mairie::class);
    }
}
