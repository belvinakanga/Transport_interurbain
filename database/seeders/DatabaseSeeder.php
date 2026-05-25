<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UtilisateurSeeder::class,
            AgenceSeeder::class,
            TrajetSeeder::class,
            ReservationSeeder::class,
            PaiementSeeder::class,
            BilletSeeder::class,
            AvisSeeder::class,
        ]);
    }
}