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
            'role' => 'admin',
        ]);

        // Créer un utilisateur partenaire
        User::create([
            'name' => 'Partenaire CEET',
            'email' => 'partenaire@ceet.tg',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'partenaire',
        ]);

        // Créer un utilisateur gestionnaire
        User::create([
            'name' => 'Gestionnaire CEET',
            'email' => 'gestionnaire@ceet.tg',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'gestionnaire',
        ]);
    }
}



