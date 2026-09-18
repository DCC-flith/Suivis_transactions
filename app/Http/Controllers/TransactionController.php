<?php

namespace App\Http\Controllers;

use App\Models\Partenaire;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Afficher la liste des transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with('partenaire', 'client');

        $this->applyFilters($request, $query);

        $transactions = $query
            ->orderBy('date_transaction', 'desc')
            ->paginate(15)
            ->appends($request->except('page'));

        $partenaires = Partenaire::orderBy('nom')->get();

        return view('transactions.index', compact('transactions', 'partenaires'));
    }

    /**
     * Afficher une transaction
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('partenaire');

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Export CSV
     */
    public function export(Request $request)
    {
        $query = Transaction::with('partenaire');

        $this->applyFilters($request, $query);

        $transactions = $query
            ->orderBy('date_transaction', 'desc')
            ->get();

        $filename = 'transactions_'.now()->format('Y-m-d_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            $writeRow = fn (array $row) => fputcsv($file, $row, ',', '"', '\\');

            // En-têtes CSV (selon le fichier MOOV)
            $writeRow([
                'Référence',
                'Numéro compteur',
                'Date transaction',
                'Unité',
                'Opérateur',
                'Numéro reçu',
                'KWH',
                'Montant achat',
                'Jeton',
                'Échec',
                'Client',
                'Partenaire',
            ]);

            foreach ($transactions as $transaction) {
                $writeRow([
                    $transaction->reference,
                    $transaction->numero_compteur,
                    $transaction->date_transaction->format('d/m/Y H:i'),
                    $transaction->unite,
                    $transaction->operateur,
                    $transaction->numero_recu,
                    $transaction->kwh,
                    $transaction->montant_achat,
                    $transaction->jeton,
                    $transaction->echec ? 'oui' : 'non',
                    $transaction->client,
                    $transaction->partenaire->nom,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function applyFilters(Request $request, $query): void
    {
        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        if ($request->filled('statut')) {
            if ($request->statut === 'reussie') {
                $query->where('echec', false);
            } elseif ($request->statut === 'echouee') {
                $query->where('echec', true);
            }
            // Remarque : il n'existe pas d'état "en attente" - la colonne `echec` est un
            // booléen non-nullable, toujours renseigné explicitement lors de l'import.
        } elseif ($request->filled('echec')) {
            $query->where('echec', $request->echec);
        }

        if ($request->filled('numero_compteur')) {
            $query->where('numero_compteur', 'like', '%'.$request->numero_compteur.'%');
        }

        if ($request->filled('date_debut') || $request->filled('date_fin')) {
            try {
                $debut = $request->filled('date_debut')
                    ? Carbon::parse($request->date_debut)->startOfDay()
                    : null;
                $fin = $request->filled('date_fin')
                    ? Carbon::parse($request->date_fin)->endOfDay()
                    : null;

                if ($debut && $fin) {
                    $query->whereBetween('date_transaction', [$debut, $fin]);
                } elseif ($debut) {
                    $query->where('date_transaction', '>=', $debut);
                } elseif ($fin) {
                    $query->where('date_transaction', '<=', $fin);
                }
            } catch (\Exception $e) {
            }
        }
    }
}
