<?php

namespace Database\Seeders;

use App\Models\Billet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BilletSeeder extends Seeder
{
    public function run()
    {
        Billet::create([
            'reservation_id' => 1,
            'code_qr' => Str::random(20),
            'date_emission' => '2025-05-20',
        ]);
    }
}