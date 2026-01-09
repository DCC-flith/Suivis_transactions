<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\FichierImport;
use App\Models\Transaction;
use App\Models\Client;
use App\Models\Alerte;
use App\Models\CumulVente;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImportTransactionsJob implements ShouldQueue
{
    use Queueable;

    protected $fichierImport;

    /**
     * Create a new job instance.
     */
    public function __construct(FichierImport $fichierImport)
    {
        $this->fichierImport = $fichierImport;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $filePath = Storage::path($this->fichierImport->chemin_fichier);

            if (!file_exists($filePath)) {
                throw new \Exception("Le fichier n'existe pas: " . $filePath);
            }

            $handle = fopen($filePath, 'r');
            $header = fgetcsv($handle); // Skip header

            $nbTotal = 0;
            $nbImportees = 0;
            $nbRejetees = 0;
            $erreurs = [];

            while (($row = fgetcsv($handle)) !== false) {
                $nbTotal++;

                try {
                    // Parse la ligne CSV selon le format MOOV
                    $data = $this->parseRow($row);

                    // Validation des données
                    if (!$this->validateData($data)) {
                        $nbRejetees++;
                        $erreurs[] = "Ligne $nbTotal : Données invalides";
                        continue;
                    }

                    // Vérifier si la transaction existe déjà
                    $exists = Transaction::where('reference_transaction', $data['reference_transaction'])->exists();

                    if ($exists) {
                        $nbRejetees++;
                        $erreurs[] = "Ligne $nbTotal : Transaction déjà importée (réf: {$data['reference_transaction']})";
                        continue;
                    }

                    // Créer ou récupérer le client
                    $client = Client::firstOrCreate(
                        ['numero_compteur' => $data['numero_compteur']],
                        ['nom' => $data['client_nom']]
                    );

                    // Créer la transaction
                    Transaction::create([
                        'partenaire_id' => $this->fichierImport->partenaire_id,
                        'client_id' => $client->id,
                        'numero_compteur' => $data['numero_compteur'],
                        'reference_transaction' => $data['reference_transaction'],
                        'numero_recu' => $data['numero_recu'],
                        'date_transaction' => $data['date_transaction'],
                        'montant' => $data['montant'],
                        'kwh' => $data['kwh'],
                        'jeton' => $data['jeton'],
                        'statut' => $data['statut'],
                        'operateur_unite' => $data['operateur_unite']
                    ]);

                    $nbImportees++;

                    // Créer une alerte si la transaction a échoué
                    if ($data['statut'] === 'echouee') {
                        Alerte::create([
                            'partenaire_id' => $this->fichierImport->partenaire_id,
                            'type' => 'transaction_echouee',
                            'titre' => 'Transaction échouée',
                            'message' => "Transaction échouée pour le compteur {$data['numero_compteur']} - Montant: {$data['montant']}",
                            'priorite' => 'haute',
                            'date_alerte' => now()
                        ]);
                    }

                } catch (\Exception $e) {
                    $nbRejetees++;
                    $erreurs[] = "Ligne $nbTotal : " . $e->getMessage();
                    Log::error("Erreur import ligne $nbTotal", ['error' => $e->getMessage(), 'row' => $row]);
                }
            }

            fclose($handle);

            // Mettre à jour le cumul des ventes
            $this->updateCumulVentes();

            // Mettre à jour le fichier import
            $this->fichierImport->update([
                'nb_lignes_total' => $nbTotal,
                'nb_lignes_importees' => $nbImportees,
                'nb_lignes_rejetees' => $nbRejetees,
                'statut' => 'termine',
                'erreurs' => json_encode($erreurs),
                'date_fin' => now()
            ]);

            Log::info("Import terminé", [
                'fichier_id' => $this->fichierImport->id,
                'total' => $nbTotal,
                'importees' => $nbImportees,
                'rejetees' => $nbRejetees
            ]);

        } catch (\Exception $e) {
            $this->fichierImport->update([
                'statut' => 'erreur',
                'erreurs' => json_encode([$e->getMessage()]),
                'date_fin' => now()
            ]);

            Log::error("Erreur import fichier", [
                'fichier_id' => $this->fichierImport->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    private function parseRow($row)
    {
        // Format basé sur la liste MOOV fournie
        return [
            'numero_compteur' => trim($row[0] ?? ''),
            'reference_transaction' => trim($row[1] ?? ''),
            'date_transaction' => isset($row[2]) ? Carbon::createFromFormat('d/m/Y H:i', $row[2]) : now(),
            'operateur_unite' => trim($row[3] ?? ''),
            'numero_recu' => trim($row[4] ?? ''),
            'montant' => floatval($row[5] ?? 0),
            'kwh' => floatval($row[6] ?? 0),
            'jeton' => trim($row[7] ?? ''),
            'statut' => (strtolower(trim($row[8] ?? 'non')) === 'oui') ? 'echouee' : 'reussie',
            'client_nom' => trim($row[9] ?? 'Client inconnu')
        ];
    }

    private function validateData($data)
    {
        return !empty($data['numero_compteur'])
            && !empty($data['reference_transaction'])
            && $data['montant'] > 0;
    }

    private function updateCumulVentes()
    {
        $dateImport = $this->fichierImport->date_import;
        $partenaireId = $this->fichierImport->partenaire_id;

        $transactions = Transaction::where('partenaire_id', $partenaireId)
            ->whereDate('date_transaction', $dateImport)
            ->get();

        $cumul = CumulVente::firstOrNew([
            'partenaire_id' => $partenaireId,
            'date_vente' => $dateImport
        ]);

        $cumul->nb_transactions = $transactions->count();
        $cumul->nb_reussies = $transactions->where('statut', 'reussie')->count();
        $cumul->nb_echouees = $transactions->where('statut', 'echouee')->count();
        $cumul->montant_total = $transactions->where('statut', 'reussie')->sum('montant');
        $cumul->kwh_total = $transactions->where('statut', 'reussie')->sum('kwh');
        $cumul->taux_reussite = $cumul->nb_transactions > 0
            ? round(($cumul->nb_reussies / $cumul->nb_transactions) * 100, 2)
            : 0;

        $cumul->save();
    }
}

