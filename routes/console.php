<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\ImportTransactionsJob;
use App\Models\FichierImport;
use App\Models\Partenaire;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Import automatique quotidien des fichiers CSV
Schedule::call(function () {
    $partenaires = Partenaire::orderBy('nom')->get();

    foreach ($partenaires as $partenaire) {
        $importPath = storage_path('app/imports/auto/' . $partenaire->code);

        if (!is_dir($importPath)) {
            continue;
        }

        // Chercher les fichiers CSV du jour précédent
        $files = glob($importPath . '/*.csv');

        foreach ($files as $filePath) {
            $filename = basename($filePath);

            // Vérifier si le fichier n'a pas déjà été importé
            $exists = FichierImport::where('nom_fichier', $filename)
                ->where('partenaire_id', $partenaire->id)
                ->exists();

            if (!$exists) {
                // Copier le fichier vers le storage Laravel
                $newPath = 'imports/' . $filename;
                Storage::put($newPath, file_get_contents($filePath));

                // Créer l'enregistrement d'import
                $fichierImport = FichierImport::create([
                    'partenaire_id' => $partenaire->id,
                    'fichier_source' => $filename,
                    'nom_fichier' => $filename,
                    'chemin_fichier' => $newPath,
                    'date_import' => Carbon::yesterday(),
                    'statut' => 'en_cours',
                    'nb_lignes_total' => 0,
                    'nom_partenaire' => $partenaire->nom
                ]);

                // Lancer le job d'import
                ImportTransactionsJob::dispatch($fichierImport);

                Log::info("Import automatique lancé", [
                    'partenaire' => $partenaire->nom,
                    'fichier' => $filename
                ]);
            }
        }
    }
})->daily()->at('08:00')->name('import-transactions-quotidien')
    ->description('Import automatique des transactions du jour précédent');

// Nettoyage des anciennes alertes (plus de 30 jours)
Schedule::call(function () {
    $deleted = \App\Models\Alerte::where('created_at', '<', now()->subDays(30))
        ->delete();

    Log::info("Nettoyage des alertes", ['deleted' => $deleted]);
})->weekly()->name('nettoyage-alertes')
    ->description('Suppression des alertes de plus de 30 jours');

// Génération automatique des rapports mensuels
Schedule::call(function () {
    $partenaires = Partenaire::orderBy('nom')->get();
    $moisPrecedent = now()->subMonth();

    foreach ($partenaires as $partenaire) {
        $rapport = \App\Models\Rapport::create([
            'partenaire_id' => $partenaire->id,
            'type' => 'mensuel',
            'titre' => 'Rapport mensuel ' . $moisPrecedent->format('F Y'),
            'date_debut' => $moisPrecedent->startOfMonth(),
            'date_fin' => $moisPrecedent->endOfMonth(),
        ]);

        // Calculer les statistiques
        $transactions = \App\Models\Transaction::where('partenaire_id', $partenaire->id)
            ->whereBetween('date_transaction', [$rapport->date_debut, $rapport->date_fin])
            ->get();

        $rapport->update([
            'nb_transactions' => $transactions->count(),
            'nb_reussies' => $transactions->where('echec', false)->count(),
            'nb_echouees' => $transactions->where('echec', true)->count(),
            'montant_total' => $transactions->where('echec', false)->sum('montant_achat'),
        ]);
    }

    Log::info("Rapports mensuels générés");
})->monthlyOn(1, '09:00')->name('generation-rapports-mensuels')
    ->description('Génération automatique des rapports mensuels');
