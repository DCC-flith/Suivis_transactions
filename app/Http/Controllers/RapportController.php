<?php

namespace App\Http\Controllers;

use App\Models\Partenaire;
use App\Models\Rapport;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Rapport::with('partenaire');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        $rapports = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $partenaires = Partenaire::orderBy('nom')->get();

        return view('rapports.index', compact('rapports', 'partenaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partenaires = Partenaire::orderBy('nom')->get();

        return view('rapports.create', compact('partenaires'));
    }

    /**
     * Store a newly created resource in storage : calcule les statistiques
     * réelles des transactions sur la période (et le partenaire) demandés.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:quotidien,hebdomadaire,mensuel,personnalise',
            'partenaire_id' => 'nullable|exists:partenaires,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = Carbon::parse($validated['date_debut'])->startOfDay();
        $dateFin = Carbon::parse($validated['date_fin'])->endOfDay();
        $partenaire = $validated['partenaire_id'] ?? null
            ? Partenaire::find($validated['partenaire_id'])
            : null;

        $stats = $this->calculerStatistiques($dateDebut, $dateFin, $partenaire?->id);

        $titre = ucfirst($validated['type']).' - '.($partenaire->nom ?? 'Tous les partenaires')
            .' ('.$dateDebut->format('d/m/Y').' au '.$dateFin->format('d/m/Y').')';

        $rapport = Rapport::create([
            'type' => $validated['type'],
            'titre' => $titre,
            'partenaire_id' => $partenaire?->id,
            'date_debut' => $dateDebut->toDateString(),
            'date_fin' => $dateFin->toDateString(),
            'nb_transactions' => $stats['nb_transactions'],
            'nb_reussies' => $stats['nb_reussies'],
            'nb_echouees' => $stats['nb_echouees'],
            'montant_total' => $stats['montant_total'],
        ]);

        return redirect()
            ->route('rapports.show', $rapport)
            ->with('success', 'Rapport créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rapport $rapport)
    {
        $rapport->load('partenaire');

        $transactions = $this->transactionsDuRapport($rapport)
            ->orderBy('date_transaction')
            ->get();

        $statsParJour = $this->transactionsDuRapport($rapport)
            ->selectRaw('DATE(date_transaction) as date, COUNT(*) as total,
                SUM(CASE WHEN echec = false THEN 1 ELSE 0 END) as reussies,
                SUM(CASE WHEN echec = true THEN 1 ELSE 0 END) as echouees')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('rapports.show', compact('rapport', 'transactions', 'statsParJour'));
    }

    /**
     * Télécharger le rapport en CSV (résumé + détail des transactions)
     */
    public function download(Rapport $rapport)
    {
        $rapport->load('partenaire');
        $filename = 'rapport_'.$rapport->id.'_'.now()->format('YmdHis').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $transactions = $this->transactionsDuRapport($rapport)
            ->orderBy('date_transaction')
            ->get();

        $callback = function () use ($rapport, $transactions) {
            $file = fopen('php://output', 'w');
            $writeRow = fn (array $row) => fputcsv($file, $row, ',', '"', '\\');

            $writeRow(['Titre', $rapport->titre]);
            $writeRow(['Type', ucfirst($rapport->type)]);
            $writeRow(['Partenaire', $rapport->partenaire->nom ?? 'Tous les partenaires']);
            $writeRow(['Période', $rapport->date_debut->format('d/m/Y').' au '.$rapport->date_fin->format('d/m/Y')]);
            $writeRow(['Total transactions', $rapport->nb_transactions]);
            $writeRow(['Réussies', $rapport->nb_reussies]);
            $writeRow(['Échouées', $rapport->nb_echouees]);
            $writeRow(['Montant total', $rapport->montant_total]);
            $writeRow(['Taux de réussite', $rapport->taux_reussite.'%']);
            $writeRow(['Créé le', $rapport->created_at->format('d/m/Y H:i')]);
            $writeRow([]);

            $writeRow(['Date', 'Partenaire', 'Compteur', 'Référence', 'Client', 'Montant', 'Statut']);
            foreach ($transactions as $transaction) {
                $writeRow([
                    $transaction->date_transaction->format('d/m/Y H:i'),
                    $transaction->partenaire->code ?? '',
                    $transaction->numero_compteur,
                    $transaction->reference,
                    $transaction->client,
                    $transaction->montant_achat,
                    $transaction->echec ? 'Échouée' : 'Réussie',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Requête de base des transactions couvertes par un rapport (période + partenaire éventuel).
     */
    private function transactionsDuRapport(Rapport $rapport)
    {
        return Transaction::with(['partenaire', 'client'])
            ->whereBetween('date_transaction', [
                $rapport->date_debut->copy()->startOfDay(),
                $rapport->date_fin->copy()->endOfDay(),
            ])
            ->when($rapport->partenaire_id, fn ($q) => $q->where('partenaire_id', $rapport->partenaire_id));
    }

    /**
     * Calcule les statistiques (total/réussies/échouées/montant) pour une période et un partenaire optionnel.
     */
    private function calculerStatistiques(Carbon $debut, Carbon $fin, ?int $partenaireId): array
    {
        $query = Transaction::whereBetween('date_transaction', [$debut, $fin])
            ->when($partenaireId, fn ($q) => $q->where('partenaire_id', $partenaireId));

        return [
            'nb_transactions' => (clone $query)->count(),
            'nb_reussies' => (clone $query)->where('echec', false)->count(),
            'nb_echouees' => (clone $query)->where('echec', true)->count(),
            'montant_total' => (clone $query)->where('echec', false)->sum('montant_achat'),
        ];
    }
}
