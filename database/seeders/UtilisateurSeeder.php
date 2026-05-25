<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'password' => Hash::make('password'),
            'telephone' => '+242 123456789',
            'role' => 'voyageur',
            'date_inception' => '2025-01-01',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'telephone' => '+242 987654321',
            'role' => 'admin',
            'date_inception' => '2025-01-01',
        ]);
    }
}