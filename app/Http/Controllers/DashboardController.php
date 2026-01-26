<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Partenaire;
use App\Models\Alerte;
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
            'montant_total' => $transactionsHier
                ->where('statut', 'reussie')
                ->sum('montant_achat'),
            'taux_reussite' => $transactionsHier->count() > 0
                ? round(
                    ($transactionsHier->where('statut', 'reussie')->count() / $transactionsHier->count()) * 100,
                    2
                )
                : 0
        ];

        // Transactions par partenaire (hier)
        $transactionsParPartenaire = Transaction::with('partenaire')
            ->whereDate('date_transaction', $hier)
            ->select(
                'partenaire_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN statut = "reussie" THEN 1 ELSE 0 END) as reussies'),
                DB::raw('SUM(CASE WHEN statut = "echouee" THEN 1 ELSE 0 END) as echouees'),
                DB::raw('SUM(CASE WHEN statut = "reussie" THEN montant_achat ELSE 0 END) as montant_total')
            )
            ->groupBy('partenaire_id')
            ->get();

        // Alertes non lues
         $alertes = Alerte::with('partenaire')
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
        $partenaires = Partenaire::all();

        return view('dashboard.index', compact(
            'statsHier',
            'transactionsParPartenaire',
            'alertes',
            'derniersSeptJours',
            'partenaires'
        ));
    }
}
