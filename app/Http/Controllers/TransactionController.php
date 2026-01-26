<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Partenaire;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Afficher la liste des transactions
     */
    public function index(Request $request)
    {
        $query = Transaction::with('partenaire');

        // Filtres
        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date_transaction', [
                $request->date_debut,
                $request->date_fin
            ]);
        }

        $transactions = $query
            ->orderBy('date_transaction', 'desc')
            ->paginate(50);

        $partenaires = Partenaire::where('actif', true)->get();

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

        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date_transaction', [
                $request->date_debut,
                $request->date_fin
            ]);
        }

        $transactions = $query
            ->orderBy('date_transaction', 'desc')
            ->get();

        $filename = 'transactions_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'ID',
                'Partenaire',
                'Date transaction',
                'Numéro reçu',
                'Montant achat',
                'KWH',
                'Jeton',
                'Statut',
            ]);

            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->partenaire->nom,
                    $transaction->date_transaction->format('d/m/Y H:i'),
                    $transaction->numero_recu,
                    $transaction->montant_achat,
                    $transaction->kwh,
                    $transaction->jeton,
                    $transaction->statut,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


