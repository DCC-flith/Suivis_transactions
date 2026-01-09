<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur administrateur
        User::create([
            'name' => 'Administrateur CEET',
            'email' => 'admin@ceet.tg',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Créer un utilisateur de test
        User::create([
            'name' => 'Utilisateur Test',
            'email' => 'test@ceet.tg',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}

