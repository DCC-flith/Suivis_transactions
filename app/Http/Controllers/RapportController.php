<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;
use App\Models\Partenaire;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Rapport::with(['partenaire', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        $rapports = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        $partenaires = Partenaire::where('actif', true)->get();

        return view('rapports.index', compact('rapports', 'partenaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partenaires = Partenaire::where('actif', true)->get();
        return view('rapports.create', compact('partenaires'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'partenaire_id' => 'nullable|exists:partenaires,id',
            'type' => 'required|in:quotidien,hebdomadaire,mensuel,personnalise',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        // Générer le titre automatiquement
        $dateDebut = Carbon::parse($validated['date_debut']);
        $dateFin = Carbon::parse($validated['date_fin']);

        $titre = 'Rapport ' . $validated['type'] . ' du ' .
            $dateDebut->format('d/m/Y') . ' au ' . $dateFin->format('d/m/Y');

        // Créer le rapport
        $rapport = Rapport::create([
            'partenaire_id' => $validated['partenaire_id'],
            'type' => $validated['type'],
            'titre' => $titre,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ]);

        // Calculer les statistiques
        $query = Transaction::whereBetween('date_transaction', [$dateDebut, $dateFin]);

        if ($validated['partenaire_id']) {
            $query->where('partenaire_id', $validated['partenaire_id']);
        }

        $transactions = $query->get();

        $rapport->update([
            'nb_transactions' => $transactions->count(),
            'nb_reussies' => $transactions->where('statut', 'reussie')->count(),
            'nb_echouees' => $transactions->where('statut', 'echouee')->count(),
            'montant_total' => $transactions->where('statut', 'reussie')->sum('montant'),
        ]);

        return redirect()->route('rapports.show', $rapport)
            ->with('success', 'Rapport généré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rapport $rapport)
    {
        $rapport->load(['partenaire', 'user']);

        // Récupérer les transactions du rapport
        $query = Transaction::with(['partenaire', 'client'])
            ->whereBetween('date_transaction', [$rapport->date_debut, $rapport->date_fin]);

        if ($rapport->partenaire_id) {
            $query->where('partenaire_id', $rapport->partenaire_id);
        }

        $transactions = $query->orderBy('date_transaction', 'desc')->get();

        // Statistiques par jour
        $statsParJour = Transaction::selectRaw('DATE(date_transaction) as date, COUNT(*) as total,
                SUM(CASE WHEN statut = "reussie" THEN 1 ELSE 0 END) as reussies,
                SUM(CASE WHEN statut = "echouee" THEN 1 ELSE 0 END) as echouees,
                SUM(CASE WHEN statut = "reussie" THEN montant ELSE 0 END) as montant')
            ->whereBetween('date_transaction', [$rapport->date_debut, $rapport->date_fin])
            ->when($rapport->partenaire_id, function ($q) use ($rapport) {
                return $q->where('partenaire_id', $rapport->partenaire_id);
            })
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('rapports.show', compact('rapport', 'transactions', 'statsParJour'));
    }

    /**
     * Télécharger le rapport en CSV
     */
    public function download(Rapport $rapport)
    {
        $query = Transaction::with(['partenaire', 'client'])
            ->whereBetween('date_transaction', [$rapport->date_debut, $rapport->date_fin]);

        if ($rapport->partenaire_id) {
            $query->where('partenaire_id', $rapport->partenaire_id);
        }

        $transactions = $query->orderBy('date_transaction', 'desc')->get();

        $filename = 'rapport_' . $rapport->id . '_' . date('YmdHis') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($transactions, $rapport) {
            $file = fopen('php://output', 'w');

            // En-tête du rapport
            fputcsv($file, ['RAPPORT: ' . $rapport->titre]);
            fputcsv($file, ['Période: du ' . $rapport->date_debut->format('d/m/Y') . ' au ' . $rapport->date_fin->format('d/m/Y')]);
            fputcsv($file, ['Généré le: ' . now()->format('d/m/Y H:i')]);
            fputcsv($file, []);
            fputcsv($file, ['Statistiques:']);
            fputcsv($file, ['Total transactions', $rapport->nb_transactions]);
            fputcsv($file, ['Réussies', $rapport->nb_reussies]);
            fputcsv($file, ['Échouées', $rapport->nb_echouees]);
            fputcsv($file, ['Taux de réussite', $rapport->taux_reussite . '%']);
            fputcsv($file, ['Montant total', number_format($rapport->montant_total, 0, ',', ' ') . ' F']);
            fputcsv($file, []);

            // En-têtes des colonnes
            fputcsv($file, [
                'Date',
                'Partenaire',
                'Numéro Compteur',
                'Référence',
                'Client',
                'Montant',
                'KWH',
                'Jeton',
                'Statut'
            ]);

            // Données
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->date_transaction->format('d/m/Y H:i'),
                    $transaction->partenaire->nom,
                    $transaction->numero_compteur,
                    $transaction->reference_transaction,
                    $transaction->client ? $transaction->client->nom : '',
                    $transaction->montant,
                    $transaction->kwh,
                    $transaction->jeton,
                    $transaction->statut
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
