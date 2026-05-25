<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $fillable = [
        'voyageur_id',
        'trajet_id',
        'note',
        'commentaire',
        'date_avis',
    ];

    public function voyageur()
    {
        return $this->belongsTo(Voyageur::class);
    }

    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
}