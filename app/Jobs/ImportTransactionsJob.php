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

                    // Vérifier si la transaction existe déjà (si champ de référence présent)
                    $transactionModel = new Transaction();
                    $fillable = $transactionModel->getFillable();

                    $referenceField = null;
                    if (in_array('reference', $fillable)) {
                        $referenceField = 'reference';
                    } elseif (in_array('reference_transaction', $fillable)) {
                        $referenceField = 'reference_transaction';
                    }

                    if ($referenceField) {
                        $exists = Transaction::where($referenceField, $data['reference_transaction'])->exists();

                        if ($exists) {
                            $nbRejetees++;
                            $erreurs[] = "Ligne $nbTotal : Transaction déjà importée (réf: {$data['reference_transaction']})";
                            continue;
                        }
                    }

                    // Créer ou récupérer le client
                    $client = Client::firstOrCreate(
                        ['numero_compteur' => $data['numero_compteur']],
                        ['nom' => $data['client_nom']]
                    );

                    // Construire les données de la transaction selon les champs disponibles
                    $tx = [];

                    if (in_array('partenaire_id', $fillable)) {
                        $tx['partenaire_id'] = $this->fichierImport->partenaire_id;
                    }

                    if (in_array('fichier_import_id', $fillable)) {
                        $tx['fichier_import_id'] = $this->fichierImport->id;
                    }

                    if (in_array('client_id', $fillable)) {
                        $tx['client_id'] = $client->id;
                    } elseif (in_array('client', $fillable)) {
                        $tx['client'] = $client->nom;
                    }

                    if (in_array('numero_compteur', $fillable)) {
                        $tx['numero_compteur'] = $data['numero_compteur'];
                    }

                    if ($referenceField) {
                        $tx[$referenceField] = $data['reference_transaction'];
                    }

                    if (in_array('numero_recu', $fillable)) {
                        $tx['numero_recu'] = $data['numero_recu'];
                    }

                    if (in_array('date_transaction', $fillable)) {
                        $tx['date_transaction'] = $data['date_transaction'];
                    }

                    if (in_array('montant_achat', $fillable)) {
                        $tx['montant_achat'] = $data['montant'];
                    } elseif (in_array('montant', $fillable)) {
                        $tx['montant'] = $data['montant'];
                    }

                    if (in_array('kwh', $fillable)) {
                        $tx['kwh'] = $data['kwh'];
                    }

                    if (in_array('jeton', $fillable)) {
                        $tx['jeton'] = $data['jeton'];
                    }

                    if (in_array('unite', $fillable)) {
                        $tx['unite'] = $data['unite'];
                    }

                    if (in_array('operateur', $fillable)) {
                        $tx['operateur'] = $data['operateur'];
                    }

                    // statut vs echec
                    if (in_array('statut', $fillable)) {
                        $tx['statut'] = $data['statut'];
                    } elseif (in_array('echec', $fillable)) {
                        $tx['echec'] = ($data['statut'] === 'echouee');
                    }

                    // Créer la transaction avec les champs compatibles
                    Transaction::create($tx);

                    $nbImportees++;

                    // Créer une alerte si la transaction a échoué (utiliser les champs existants dans le modèle Alerte)
                    if ($data['statut'] === 'echouee') {
                        $alerteData = [
                            'partenaire_id' => $this->fichierImport->partenaire_id,
                            'type' => 'transaction_echouee',
                            'message' => "Transaction échouée pour le compteur {$data['numero_compteur']} - Montant: {$data['montant']}",
                            'declencheur' => 'import',
                            'date_alerte' => now()
                        ];

                        $alerteModel = new Alerte();
                        $alerteFillable = $alerteModel->getFillable();
                        $toCreate = array_intersect_key($alerteData, array_flip($alerteFillable));

                        Alerte::create($toCreate);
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

            // Mettre à jour le fichier import (ne mettre à jour que les colonnes définies dans le modèle)
            $fichierModel = $this->fichierImport;
            $fillableFichier = $fichierModel->getFillable();

            $updateData = [
                'nb_lignes_total' => $nbTotal,
                'nb_lignes_importees' => $nbImportees,
                'nb_lignes_rejetees' => $nbRejetees,
                'statut' => 'termine',
                'erreurs' => json_encode($erreurs),
                'date_fin' => now()
            ];

            $toUpdate = array_intersect_key($updateData, array_flip($fillableFichier));
            if (!empty($toUpdate)) {
                $this->fichierImport->update($toUpdate);
            }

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
        // Format basé sur la structure réelle du CSV :
        // reference;numero compteur;date transaction;unite;operateur;numero reçu;kwh;montant achat;jeton;echec;client
        return [
            'reference_transaction' => trim($row[0] ?? ''),
            'numero_compteur' => trim($row[1] ?? ''),
            'date_transaction' => isset($row[2]) ? Carbon::createFromFormat('d/m/Y H:i', trim($row[2])) : now(),
            'unite' => trim($row[3] ?? ''),
            'operateur' => trim($row[4] ?? ''),
            'numero_recu' => trim($row[5] ?? ''),
            'kwh' => floatval(str_replace(',', '.', $row[6] ?? 0)),
            'montant' => floatval(str_replace(',', '.', $row[7] ?? 0)),
            'jeton' => trim($row[8] ?? ''),
            'statut' => (strtolower(trim($row[9] ?? 'non')) === 'oui') ? 'echouee' : 'reussie',
            'client_nom' => trim($row[10] ?? 'Client inconnu')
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

        $txModel = new Transaction();
        $fillable = $txModel->getFillable();

        // Déterminer si le modèle utilise 'echec' (bool) ou 'statut' (enum)
        if (in_array('echec', $fillable)) {
            $cumul->nb_reussies = $transactions->where('echec', false)->count();
            $cumul->nb_echouees = $transactions->where('echec', true)->count();

            // montant field
            if (in_array('montant_achat', $fillable)) {
                $cumul->montant_total = $transactions->where('echec', false)->sum('montant_achat');
            } elseif (in_array('montant', $fillable)) {
                $cumul->montant_total = $transactions->where('echec', false)->sum('montant');
            } else {
                $cumul->montant_total = 0;
            }

            $cumul->kwh_total = $transactions->where('echec', false)->sum('kwh');
        } elseif (in_array('statut', $fillable)) {
            $cumul->nb_reussies = $transactions->where('statut', 'reussie')->count();
            $cumul->nb_echouees = $transactions->where('statut', 'echouee')->count();

            if (in_array('montant_achat', $fillable)) {
                $cumul->montant_total = $transactions->where('statut', 'reussie')->sum('montant_achat');
            } elseif (in_array('montant', $fillable)) {
                $cumul->montant_total = $transactions->where('statut', 'reussie')->sum('montant');
            } else {
                $cumul->montant_total = 0;
            }

            $cumul->kwh_total = $transactions->where('statut', 'reussie')->sum('kwh');
        } else {
            // Fallback
            $cumul->nb_reussies = 0;
            $cumul->nb_echouees = 0;
            $cumul->montant_total = 0;
            $cumul->kwh_total = 0;
        }

        $cumul->taux_reussite = $cumul->nb_transactions > 0
            ? round(($cumul->nb_reussies / $cumul->nb_transactions) * 100, 2)
            : 0;

        $cumul->save();
    }
}

