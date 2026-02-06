<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Partenaire;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $aujourdhui = Carbon::today();
        $hier = Carbon::yesterday();

        // dd($aujourdhui, $hier);

        // Statistiques du jour précédent
        $transactionsHier = Transaction::whereDate('date_transaction', $hier)->get();

        $montantTotal = $transactionsHier
            ->where('echec', false)
            ->sum('montant_achat');

        $statsHier = [
            'total' => $transactionsHier->count(),
            'reussies' => $transactionsHier->where('echec', false)->count(),
            'echouees' => $transactionsHier->where('echec', true)->count(),
            'montant_total' => $montantTotal,
            // backward compatibility for views expecting this key
            'montant_achat_total' => $montantTotal,
            'taux_reussite' => $transactionsHier->count() > 0
                ? round(
                    ($transactionsHier->where('echec', false)->count() / $transactionsHier->count()) * 100,
                    2
                )
                : 0,
        ];

        // dd($statsHier);

        // Transactions par partenaire (hier)
        $transactionsParPartenaire = Transaction::with('partenaire')
            ->whereDate('date_transaction', $hier)
            ->select(
                'partenaire_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN echec = false THEN 1 ELSE 0 END) as reussies'),
                DB::raw('SUM(CASE WHEN echec = true THEN 1 ELSE 0 END) as echouees'),
                DB::raw('SUM(CASE WHEN echec = false THEN montant_achat ELSE 0 END) as montant_total')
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
                'reussies' => $transactions->where('echec', false)->count(),
                'echouees' => $transactions->where('echec', true)->count(),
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
