<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Partenaire;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AlerteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Alerte::with('partenaire');

        // Filtres autorisés par la migration
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            try {
                $debut = Carbon::parse($request->date_debut)->startOfDay();
                $fin = Carbon::parse($request->date_fin)->endOfDay();
                $query->whereBetween('date_alerte', [$debut, $fin]);
            } catch (\Exception $e) {
                // ignore invalid date formats
            }
        }

        $alertes = $query
            ->orderBy('date_alerte', 'desc')
            ->paginate(20);

        $partenaires = Partenaire::orderBy('nom')->get();

        // Statistiques basées sur la migration existante (pas de colonnes 'lu'/'priorite')
        $stats = [
            'total' => Alerte::count(),
            'recentes' => Alerte::where('created_at', '>=', now()->subDay())->count(),
            'types_count' => Alerte::select('type')->distinct()->count(),
            'par_type' => Alerte::selectRaw('type, COUNT(*) as total')
                ->groupBy('type')
                ->pluck('total', 'type'),
        ];

        $request->session()->put('alertes_last_seen_at', now());

        return view('alertes.index', compact('alertes', 'partenaires', 'stats'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Alerte $alerte)
    {
        $alerte->load('partenaire');

        request()->session()->put('alertes_last_seen_at', now());

        return view('alertes.show', compact('alerte'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'partenaire_id' => 'required|exists:partenaires,id',
            'message' => 'required|string',
            'date_alerte' => 'required|date',
            'type' => 'required|in:transaction_echouee,fichier_import,anomalie,autre',
            'declencheur' => 'required|string',
        ]);

        Alerte::create($validated);

        return redirect()
            ->route('alertes.index')
            ->with('success', 'Alerte créée avec succès');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alerte $alerte)
    {
        $validated = $request->validate([
            'message' => 'sometimes|string',
            'type' => 'sometimes|in:transaction_echouee,fichier_import,anomalie,autre',
            'declencheur' => 'sometimes|string',
        ]);

        $alerte->update($validated);

        return redirect()
            ->route('alertes.show', $alerte)
            ->with('success', 'Alerte mise à jour avec succès');
    }

    public function markAllAsRead(Request $request)
    {
        $request->session()->put('alertes_last_seen_at', now());

        return response()->json(['status' => 'ok']);
    }
}
