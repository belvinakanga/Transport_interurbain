<?php

namespace Database\Seeders;

use App\Models\Avis;
use Illuminate\Database\Seeder;

class AvisSeeder extends Seeder
{
    public function run()
    {
        Avis::create([
            'voyageur_id' => 1,
            'trajet_id' => 1,
            'note' => 4,
            'commentaire' => 'Bon trajet, ponctuel.',
            'date_avis' => '2025-05-21',
        ]);
    }
}