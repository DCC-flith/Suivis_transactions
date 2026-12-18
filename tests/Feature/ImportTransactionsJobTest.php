<?php

namespace Tests\Feature;

use App\Jobs\ImportTransactionsJob;
use App\Models\FichierImport;
use App\Models\Partenaire;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportTransactionsJobTest extends TestCase
{
    use RefreshDatabase;

    private function fakeFichierImport(string $fixture): FichierImport
    {
        Storage::fake('local');

        $partenaire = Partenaire::create([
            'nom' => 'MOOV Africa',
            'numero_caisse' => 'CAISSE_MOOV',
            'email' => 'contact@moov.tg',
            'mot_de_passe' => bcrypt('password'),
            'type' => 'telecom',
            'code' => 'MOOV',
        ]);

        $path = UploadedFile::fake()->createWithContent(
            'import.csv',
            file_get_contents(base_path('tests/Fixtures/csv/'.$fixture))
        )->storeAs('imports', 'import.csv');

        return FichierImport::create([
            'partenaire_id' => $partenaire->id,
            'fichier_source' => 'import.csv',
            'nom_fichier' => 'import.csv',
            'chemin_fichier' => $path,
            'date_import' => now(),
            'statut' => 'en_cours',
            'nb_lignes_total' => 0,
            'nom_partenaire' => $partenaire->nom,
        ]);
    }

    public function test_it_imports_valid_rows_and_records_statistics(): void
    {
        $fichier = $this->fakeFichierImport('moov_sample.csv');

        (new ImportTransactionsJob($fichier))->handle();

        $fichier->refresh();

        $this->assertSame('termine', $fichier->statut);
        $this->assertSame(6, $fichier->nb_lignes_total);
        $this->assertSame(6, $fichier->nb_lignes_importees);
        $this->assertSame(0, $fichier->nb_lignes_rejetees);
        $this->assertIsArray($fichier->erreurs);
        $this->assertNotNull($fichier->date_fin);
        $this->assertSame(6, Transaction::count());
    }

    public function test_imported_transactions_carry_the_correct_partner_code(): void
    {
        $fichier = $this->fakeFichierImport('moov_sample.csv');

        (new ImportTransactionsJob($fichier))->handle();

        $transaction = Transaction::with('partenaire')->first();

        $this->assertSame('MOOV', $transaction->partenaire->code);
        $this->assertNotEmpty($transaction->reference);
    }

    public function test_it_skips_a_transaction_already_imported(): void
    {
        $fichier = $this->fakeFichierImport('moov_sample.csv');

        (new ImportTransactionsJob($fichier))->handle();

        // Réimporter le même fichier (même partenaire) : tout doit être rejeté comme doublon.
        $fichierDoublon = FichierImport::create([
            'partenaire_id' => $fichier->partenaire_id,
            'fichier_source' => 'import2.csv',
            'nom_fichier' => 'import2.csv',
            'chemin_fichier' => $fichier->chemin_fichier,
            'date_import' => now(),
            'statut' => 'en_cours',
            'nb_lignes_total' => 0,
            'nom_partenaire' => $fichier->nom_partenaire,
        ]);

        (new ImportTransactionsJob($fichierDoublon))->handle();

        $fichierDoublon->refresh();

        $this->assertSame(0, $fichierDoublon->nb_lignes_importees);
        $this->assertSame(6, $fichierDoublon->nb_lignes_rejetees);
        $this->assertSame(6, Transaction::count(), 'aucune transaction en double ne doit être créée');
    }

    public function test_it_creates_an_alert_for_each_failed_transaction(): void
    {
        $fichier = $this->fakeFichierImport('yas_sample.csv');

        (new ImportTransactionsJob($fichier))->handle();

        $nbEchouees = Transaction::where('echec', true)->count();

        $this->assertGreaterThan(0, $nbEchouees);
        $this->assertSame(
            $nbEchouees,
            \App\Models\Alerte::where('type', 'transaction_echouee')->count()
        );
    }

    public function test_import_detail_page_lists_rejected_lines(): void
    {
        $fichier = $this->fakeFichierImport('moov_sample.csv');
        (new ImportTransactionsJob($fichier))->handle();

        // Le même fichier réimporté : chaque ligne est rejetée comme doublon.
        $fichierDoublon = $fichier->replicate()->fill(['statut' => 'en_cours']);
        $fichierDoublon->save();
        (new ImportTransactionsJob($fichierDoublon))->handle();

        $response = $this->actingAs(\App\Models\User::factory()->create())
            ->get(route('imports.show', $fichierDoublon));

        $response->assertOk();
        $response->assertSeeInOrder(["Erreurs d'import", '(6)'], false);
        $response->assertSee('Transaction déjà importée (réf: 10 30 17 0730 01)');
    }
}
