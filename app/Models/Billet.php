<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billet extends Model
{
    protected $fillable = [
        'reservation_id',
        'code_qr',
        'date_emission',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}