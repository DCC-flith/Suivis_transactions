<?php

namespace Tests\Feature;

use App\Models\Alerte;
use App\Models\Partenaire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlerteTest extends TestCase
{
    use RefreshDatabase;

    private function partenaire(): Partenaire
    {
        return Partenaire::create([
            'nom' => 'MOOV Africa',
            'numero_caisse' => 'CAISSE_MOOV',
            'email' => 'contact@moov.tg',
            'mot_de_passe' => bcrypt('password'),
            'type' => 'telecom',
            'code' => 'MOOV',
        ]);
    }

    public function test_alerte_list_maps_every_type_to_a_readable_label(): void
    {
        $user = User::factory()->create();
        $partenaire = $this->partenaire();

        foreach (['transaction_echouee', 'anomalie', 'fichier_import', 'autre'] as $type) {
            Alerte::create([
                'partenaire_id' => $partenaire->id,
                'message' => "Alerte $type",
                'date_alerte' => now(),
                'type' => $type,
                'declencheur' => 'test',
            ]);
        }

        $response = $this->actingAs($user)->get('/alertes');

        $response->assertOk();
        $response->assertSee('Transaction échouée');
        $response->assertSee('Anomalie détectée');
        $response->assertSee('Import de fichier');
    }

    public function test_alerte_show_page_is_displayed(): void
    {
        $user = User::factory()->create();
        $partenaire = $this->partenaire();

        $alerte = Alerte::create([
            'partenaire_id' => $partenaire->id,
            'message' => 'Transaction échouée pour le compteur 12345',
            'date_alerte' => now(),
            'type' => 'transaction_echouee',
            'declencheur' => 'import',
        ]);

        $response = $this->actingAs($user)->get(route('alertes.show', $alerte));

        $response->assertOk();
        $response->assertSee($alerte->message);
    }
}
