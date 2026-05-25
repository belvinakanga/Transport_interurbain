<?php

namespace Database\Seeders;

use App\Models\Trajet;
use Illuminate\Database\Seeder;

class TrajetSeeder extends Seeder
{
    public function run()
    {
        Trajet::create([
            'agence_id' => 1,
            'ville_depart' => 'Brazzaville',
            'ville_arrivee' => 'Pointe-Noire',
            'heure_depart' => '08:00:00',
            'heure_arrivee' => '14:00:00',
            'prix' => 15000,
            'places_disponibles' => 30,
        ]);

        Trajet::create([
            'agence_id' => 2,
            'ville_depart' => 'Pointe-Noire',
            'ville_arrivee' => 'Brazzaville',
            'heure_depart' => '10:00:00',
            'heure_arrivee' => '16:00:00',
            'prix' => 15000,
            'places_disponibles' => 25,
        ]);
    }
}