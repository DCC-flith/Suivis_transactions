<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partenaire;
use Illuminate\Support\Facades\Hash; // ✅ AJOUT IMPORTANT

class PartenaireSeeder extends Seeder
{
    public function run(): void
    {
        $partenaires = [
            [
                'code_Partenaire' => 'MOOV',
                'nom' => 'MOOV Africa',
                'type' => 'telecom',
                'email' => 'contact@moov.tg',
                'numero_caisse' => 'CAISSE_MOOV',
                'mot_de_passe' => Hash::make('password'),
            ],
            [
                'code_Partenaire' => 'YAS',
                'nom' => 'YAS (Togocom)',
                'type' => 'telecom',
                'email' => 'contact@togocom.tg',
                'numero_caisse' => 'CAISSE_YAS',
                'mot_de_passe' => Hash::make('password'),
            ],
            [
                'code_Partenaire' => 'SPT',
                'nom' => 'Société des Postes du Togo',
                'type' => 'banque',
                'email' => 'contact@spt.tg',
                'numero_caisse' => 'CAISSE_SPT',
                'mot_de_passe' => Hash::make('password'),
            ],
            [
                'code_Partenaire' => 'CORIS',
                'nom' => 'Coris Bank International',
                'type' => 'banque',
                'email' => 'contact@corisbank.tg',
                'numero_caisse' => 'CAISSE_CORIS',
                'mot_de_passe' => Hash::make('password'),
            ],
        ];

        foreach ($partenaires as $partenaire) {
            Partenaire::create($partenaire);
        }
    }
}
