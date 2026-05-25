<?php

namespace Database\Seeders;

use App\Models\Paiement;
use Illuminate\Database\Seeder;

class PaiementSeeder extends Seeder
{
    public function run()
    {
        Paiement::create([
            'reservation_id' => 1,
            'montant' => 30000,
            'methode_paiement' => 'Mobile Money',
            'date_paiement' => '2025-05-20',
        ]);
    }
}