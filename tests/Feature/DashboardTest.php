<?php

namespace Tests\Feature;

use App\Models\Alerte;
use App\Models\Partenaire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_displayed_to_authenticated_users(): void
    {
        $user = User::factory()->create();

        $partenaire = Partenaire::create([
            'nom' => 'MOOV Africa',
            'numero_caisse' => 'CAISSE_MOOV',
            'email' => 'contact@moov.tg',
            'mot_de_passe' => bcrypt('password'),
            'type' => 'telecom',
            'code' => 'MOOV',
        ]);

        // Une alerte de chaque type, pour couvrir le mapping type -> libellé/icône du dashboard.
        foreach (['transaction_echouee', 'anomalie', 'fichier_import', 'autre'] as $type) {
            Alerte::create([
                'partenaire_id' => $partenaire->id,
                'message' => "Alerte de type $type",
                'date_alerte' => now(),
                'type' => $type,
                'declencheur' => 'test',
            ]);
        }

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertSee('Tableau de bord');
    }
}
