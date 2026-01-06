<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mairie extends Model
{
    protected $fillable = [
        'nom',
        'ville',
        'addresse',
        'telephone'
    ];

    
    public function demandes()
    {
        return $this->hasMany(demande::class);
    }
}
