<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'voyageur_id',
        'trajet_id',
        'date_reservation',
        'statut_reservation',
        'nombre_places',
        'mode_operation',
    ];

    public function voyageur()
    {
        return $this->belongsTo(Voyageur::class);
    }

    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }

    public function billet()
    {
        return $this->hasOne(Billet::class);
    }
}