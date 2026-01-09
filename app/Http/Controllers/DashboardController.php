<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Partenaire;
use App\Models\Alerte;
use App\Models\CumulVente;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $aujourdhui = Carbon::today();
        $hier = Carbon::yesterday();

        // Statistiques du jour précédent
        $transactionsHier = Transaction::whereDate('date_transaction', $hier)->get();
        $statsHier = [
            'total' => $transactionsHier->count(),
            'reussies' => $transactionsHier->where('statut', 'reussie')->count(),
            'echouees' => $transactionsHier->where('statut', 'echouee')->count(),
            'montant_total' => $transactionsHier->where('statut', 'reussie')->sum('montant'),
            'taux_reussite' => $transactionsHier->count() > 0
                ? round(($transactionsHier->where('statut', 'reussie')->count() / $transactionsHier->count()) * 100, 2)
                : 0
        ];

        // Transactions par partenaire (hier)
        $transactionsParPartenaire = Transaction::with('partenaire')
            ->whereDate('date_transaction', $hier)
            ->select(
                'partenaire_id',
                DB::raw('count(*) as total'),
                DB::raw('sum(case when statut = "reussie" then 1 else 0 end) as reussies'),
                DB::raw('sum(case when statut = "echouee" then 1 else 0 end) as echouees'),
                DB::raw('sum(case when statut = "reussie" then montant else 0 end) as montant_total')
            )
            ->groupBy('partenaire_id')
            ->get();

        // Alertes non lues
        $alertes = Alerte::nonLues()
            ->orderBy('date_alerte', 'desc')
            ->limit(10)
            ->get();

        // Graphique des 7 derniers jours
        $derniersSeptJours = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $transactions = Transaction::whereDate('date_transaction', $date)->get();
            $derniersSeptJours[] = [
                'date' => $date->format('d/m'),
                'total' => $transactions->count(),
                'reussies' => $transactions->where('statut', 'reussie')->count(),
                'echouees' => $transactions->where('statut', 'echouee')->count(),
            ];
        }

        // Liste des partenaires
        $partenaires = Partenaire::where('actif', true)->get();

        return view('dashboard.index', compact(
            'statsHier',
            'transactionsParPartenaire',
            'alertes',
            'derniersSeptJours',
            'partenaires'
        ));
    }
}

