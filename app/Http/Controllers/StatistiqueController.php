<?php

namespace App\Http\Controllers;

use App\Models\Partenaire;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
    /**
     * Affiche la page de statistiques
     */
    public function index(Request $request)
    {
        $partners = Partenaire::orderBy('nom')->get();

        $partenaire_id = $request->query('partenaire_id');
        $period = $request->query('period');
        $start = $request->query('start');
        $end = $request->query('end');

        if ($start && $end) {
            $startDate = Carbon::parse($start)->startOfDay();
            $endDate = Carbon::parse($end)->endOfDay();
        } else {
            switch ($period) {
                case 'day':
                    $startDate = Carbon::today()->startOfDay();
                    $endDate = Carbon::today()->endOfDay();
                    break;
                case 'month':
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate = Carbon::now()->endOfMonth();
                    break;
                case 'year':
                    $startDate = Carbon::now()->startOfYear();
                    $endDate = Carbon::now()->endOfYear();
                    break;
                default:
                    $startDate = Carbon::now()->subDays(29)->startOfDay();
                    $endDate = Carbon::now()->endOfDay();
                    break;
            }
        }

        $baseQuery = Transaction::reussies()->whereBetween('date_transaction', [$startDate, $endDate]);
        if ($partenaire_id) {
            $baseQuery->where('partenaire_id', $partenaire_id);
        }

        $totalMontant = (float) $baseQuery->sum('montant_achat');
        $count = $baseQuery->count();
        $avg = $count ? ($totalMontant / $count) : 0;

        $failedCount = Transaction::echouees()
            ->whereBetween('date_transaction', [$startDate, $endDate])
            ->when($partenaire_id, function ($q) use ($partenaire_id) {
                $q->where('partenaire_id', $partenaire_id);
            })->count();

        return view('statistiques.index', compact(
            'partners',
            'totalMontant',
            'count',
            'avg',
            'failedCount',
            'startDate',
            'endDate',
            'partenaire_id',
            'period'
        ));
    }

    /**
     * Retourne les données JSON pour les graphiques (évolution et comparaison)
     */
    public function data(Request $request)
    {
        $partenaire_id = $request->query('partenaire_id');
        $groupBy = $request->query('group_by', 'day'); // day|month|year
        $start = $request->query('start');
        $end = $request->query('end');

        $startDate = $start ? Carbon::parse($start)->startOfDay() : Carbon::now()->subDays(29)->startOfDay();
        $endDate = $end ? Carbon::parse($end)->endOfDay() : Carbon::now()->endOfDay();

        $query = Transaction::reussies()->whereBetween('date_transaction', [$startDate, $endDate]);
        if ($partenaire_id) {
            $query->where('partenaire_id', $partenaire_id);
        }

        $periodSql = $this->periodeSql($groupBy, $query->getConnection()->getDriverName());

        $evolution = $query->selectRaw("{$periodSql} as period, SUM(montant_achat) as total, COUNT(*) as count")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $labels = $evolution->pluck('period')->toArray();
        $totals = $evolution->pluck('total')->map(function ($v) {
            return (float) $v;
        })->toArray();

        // KPIs de la période filtrée (montant total, nombre, moyenne, échecs)
        $totalMontant = array_sum($totals);
        $count = (int) $evolution->sum('count');
        $avg = $count ? ($totalMontant / $count) : 0;

        $failedCount = Transaction::echouees()
            ->whereBetween('date_transaction', [$startDate, $endDate])
            ->when($partenaire_id, fn ($q) => $q->where('partenaire_id', $partenaire_id))
            ->count();

        // Gestion de la comparaison : si compare_start & compare_end sont fournis
        $comparison = null;
        if ($request->has('compare_start') && $request->has('compare_end')) {
            $cStart = Carbon::parse($request->query('compare_start'))->startOfDay();
            $cEnd = Carbon::parse($request->query('compare_end'))->endOfDay();

            $compQuery = Transaction::reussies()->whereBetween('date_transaction', [$cStart, $cEnd]);
            if ($partenaire_id) {
                $compQuery->where('partenaire_id', $partenaire_id);
            }

            $compTotals = (float) $compQuery->sum('montant_achat');
            $compCount = $compQuery->count();
            $comparison = [
                'periodA' => [
                    'start' => $startDate->toDateString(),
                    'end' => $endDate->toDateString(),
                    'total' => array_sum($totals),
                    'count' => array_sum($evolution->pluck('count')->toArray()),
                ],
                'periodB' => [
                    'start' => $cStart->toDateString(),
                    'end' => $cEnd->toDateString(),
                    'total' => $compTotals,
                    'count' => $compCount,
                ],
            ];
        }

        return response()->json([
            'labels' => $labels,
            'totals' => $totals,
            'comparison' => $comparison,
            'count' => $count,
            'avg' => $avg,
            'failedCount' => $failedCount,
        ]);
    }

    /**
     * Expression SQL qui regroupe date_transaction par jour (Y-m-d), mois (Y-m) ou année (Y).
     * Le projet tourne en MySQL sur certains postes et en PostgreSQL sur d'autres
     * (SQLite pour les tests) : chaque moteur a sa propre fonction de formatage.
     */
    private function periodeSql(string $groupBy, string $driver): string
    {
        $formats = match ($groupBy) {
            'month' => ['mysql' => '%Y-%m', 'pgsql' => 'YYYY-MM'],
            'year' => ['mysql' => '%Y', 'pgsql' => 'YYYY'],
            default => ['mysql' => '%Y-%m-%d', 'pgsql' => 'YYYY-MM-DD'],
        };

        return match ($driver) {
            'pgsql' => "TO_CHAR(date_transaction, '{$formats['pgsql']}')",
            'sqlite' => "strftime('{$formats['mysql']}', date_transaction)",
            default => "DATE_FORMAT(date_transaction, '{$formats['mysql']}')", // mysql, mariadb
        };
    }
}
