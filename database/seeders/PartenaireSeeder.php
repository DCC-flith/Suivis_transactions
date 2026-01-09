<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Partenaire;

class PartenaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $partenaires = [
            [
                'code' => 'MOOV',
                'nom' => 'MOOV Africa',
                'type' => 'telecom',
                'email' => 'contact@moov.tg',
                'telephone' => '+228 90 00 00 00',
                'contact_nom' => 'Service Commercial',
                'actif' => true
            ],
            [
                'code' => 'YAS',
                'nom' => 'YAS (Togocom)',
                'type' => 'telecom',
                'email' => 'contact@togocom.tg',
                'telephone' => '+228 91 00 00 00',
                'contact_nom' => 'Service Partenariat',
                'actif' => true
            ],
            [
                'code' => 'SPT',
                'nom' => 'Société des Postes du Togo',
                'type' => 'banque',
                'email' => 'contact@spt.tg',
                'telephone' => '+228 22 21 00 00',
                'contact_nom' => 'Direction Financière',
                'actif' => true
            ],
            [
                'code' => 'CORIS',
                'nom' => 'Coris Bank International',
                'type' => 'banque',
                'email' => 'contact@corisbank.tg',
                'telephone' => '+228 22 22 00 00',
                'contact_nom' => 'Service Partenariat',
                'actif' => true
            ]
        ];

        foreach ($partenaires as $partenaire) {
            Partenaire::create($partenaire);
        }
    }
}

