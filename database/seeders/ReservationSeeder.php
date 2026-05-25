<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        Reservation::create([
            'voyageur_id' => 1,   // correspond à l'utilisateur voyageur
            'trajet_id' => 1,
            'date_reservation' => '2025-05-20',
            'statut_reservation' => 'confirmée',
            'nombre_places' => 2,
            'mode_operation' => 'réservation',
        ]);
    }
}