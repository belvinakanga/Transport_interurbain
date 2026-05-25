<?php

namespace Database\Seeders;

use App\Models\Agence;
use Illuminate\Database\Seeder;

class AgenceSeeder extends Seeder
{
    public function run()
    {
        Agence::create([
            'nom_agence' => 'Trans-Congo',
            'ville' => 'Brazzaville',
            'adresse' => 'Avenue de la Paix',
            'telephone' => '+242 123456789',
        ]);

        Agence::create([
            'nom_agence' => 'Rapide du Pool',
            'ville' => 'Pointe-Noire',
            'adresse' => 'Boulevard Maritime',
            'telephone' => '+242 987654321',
        ]);
    }
}