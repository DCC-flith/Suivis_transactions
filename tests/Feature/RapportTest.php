<?php

namespace Tests\Feature;

use App\Models\FichierImport;
use App\Models\Partenaire;
use App\Models\Rapport;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RapportTest extends TestCase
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

    private function transaction(Partenaire $partenaire, array $overrides = []): Transaction
    {
        static $i = 0;
        $i++;

        $fichierImport = FichierImport::create([
            'partenaire_id' => $partenaire->id,
            'fichier_source' => "import-$i.csv",
            'nom_fichier' => "import-$i.csv",
            'chemin_fichier' => "imports/import-$i.csv",
            'date_import' => now(),
            'statut' => 'termine',
            'nb_lignes_total' => 1,
            'nom_partenaire' => $partenaire->nom,
        ]);

        return Transaction::create(array_merge([
            'partenaire_id' => $partenaire->id,
            'fichier_import_id' => $fichierImport->id,
            'reference' => 'REF-'.$i,
            'numero_compteur' => '1000000000'.$i,
            'date_transaction' => now()->subDays(2),
            'unite' => '100902',
            'operateur' => 'MOOV',
            'numero_recu' => '20750000'.$i,
            'kwh' => 10,
            'montant_achat' => 5000,
            'jeton' => '123456789',
            'echec' => false,
            'client' => 'Client Test',
        ], $overrides));
    }

    public function test_a_report_can_be_generated_from_real_transactions(): void
    {
        $user = User::factory()->create();
        $partenaire = $this->partenaire();

        $this->transaction($partenaire, ['echec' => false, 'montant_achat' => 5000]);
        $this->transaction($partenaire, ['echec' => false, 'montant_achat' => 3000]);
        $this->transaction($partenaire, ['echec' => true, 'montant_achat' => 2000]);

        $response = $this->actingAs($user)->post('/rapports', [
            'type' => 'personnalise',
            'partenaire_id' => $partenaire->id,
            'date_debut' => now()->subDays(7)->toDateString(),
            'date_fin' => now()->toDateString(),
        ]);

        $rapport = Rapport::first();

        $response->assertRedirect(route('rapports.show', $rapport));
        $this->assertSame(3, $rapport->nb_transactions);
        $this->assertSame(2, $rapport->nb_reussies);
        $this->assertSame(1, $rapport->nb_echouees);
        $this->assertEquals(8000, $rapport->montant_total);
        $this->assertSame(66.7, $rapport->taux_reussite);
        $this->assertNotEmpty($rapport->titre);
    }

    public function test_report_show_page_lists_matching_transactions(): void
    {
        $user = User::factory()->create();
        $partenaire = $this->partenaire();
        $this->transaction($partenaire);

        $rapport = Rapport::create([
            'type' => 'personnalise',
            'titre' => 'Rapport de test',
            'partenaire_id' => $partenaire->id,
            'date_debut' => now()->subDays(7)->toDateString(),
            'date_fin' => now()->toDateString(),
            'nb_transactions' => 1,
            'nb_reussies' => 1,
            'nb_echouees' => 0,
            'montant_total' => 5000,
        ]);

        $response = $this->actingAs($user)->get(route('rapports.show', $rapport));

        $response->assertOk();
        $response->assertViewHas('transactions', fn ($transactions) => $transactions->count() === 1);
        $response->assertViewHas('statsParJour');
    }

    public function test_report_can_be_downloaded_as_csv(): void
    {
        $user = User::factory()->create();
        $partenaire = $this->partenaire();
        $this->transaction($partenaire);

        $rapport = Rapport::create([
            'type' => 'personnalise',
            'titre' => 'Rapport de test',
            'partenaire_id' => $partenaire->id,
            'date_debut' => now()->subDays(7)->toDateString(),
            'date_fin' => now()->toDateString(),
            'nb_transactions' => 1,
            'nb_reussies' => 1,
            'nb_echouees' => 0,
            'montant_total' => 5000,
        ]);

        $response = $this->actingAs($user)->get(route('rapports.download', $rapport));

        $response->assertOk();
        $this->assertStringStartsWith('text/csv', $response->headers->get('Content-Type'));
        $response->streamedContent();
    }
}
