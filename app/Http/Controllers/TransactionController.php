<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Partenaire;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['partenaire', 'client']);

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

        if ($request->filled('numero_compteur')) {
            $query->where('numero_compteur', 'like', '%' . $request->numero_compteur . '%');
        }

        if ($request->filled('reference')) {
            $query->where('reference_transaction', 'like', '%' . $request->reference . '%');
        }

        $transactions = $query->orderBy('date_transaction', 'desc')
            ->paginate(50);

        $partenaires = Partenaire::where('actif', true)->get();

        return view('transactions.index', compact('transactions', 'partenaires'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['partenaire', 'client']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Export transactions to CSV
     */
    public function export(Request $request)
    {
        $query = Transaction::with(['partenaire', 'client']);

        // Apply same filters as index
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

        $transactions = $query->orderBy('date_transaction', 'desc')->get();

        $filename = 'transactions_' . date('Y-m-d_His') . '.csv';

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
                'Date',
                'Numéro Compteur',
                'Référence',
                'Numéro Reçu',
                'Client',
                'Montant',
                'KWH',
                'Jeton',
                'Statut',
                'Message Erreur'
            ]);

            // Données
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->partenaire->nom,
                    $transaction->date_transaction->format('d/m/Y H:i'),
                    $transaction->numero_compteur,
                    $transaction->reference_transaction,
                    $transaction->numero_recu,
                    $transaction->client ? $transaction->client->nom : '',
                    $transaction->montant,
                    $transaction->kwh,
                    $transaction->jeton,
                    $transaction->statut,
                    $transaction->message_erreur
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

