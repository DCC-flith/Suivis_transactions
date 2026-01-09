<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alerte;
use App\Models\Partenaire;

class AlerteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Alerte::with('partenaire');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        if ($request->filled('lu')) {
            $query->where('lu', $request->lu === 'oui');
        }

        if ($request->filled('partenaire_id')) {
            $query->where('partenaire_id', $request->partenaire_id);
        }

        $alertes = $query->orderBy('date_alerte', 'desc')
            ->paginate(20);

        $partenaires = Partenaire::where('actif', true)->get();
        $stats = [
            'total' => Alerte::count(),
            'non_lues' => Alerte::nonLues()->count(),
            'haute_priorite' => Alerte::where('priorite', 'haute')->nonLues()->count()
        ];

        return view('alertes.index', compact('alertes', 'partenaires', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Alerte $alerte)
    {
        $alerte->load('partenaire');

        // Marquer comme lu
        if (!$alerte->lu) {
            $alerte->update(['lu' => true]);
        }

        return view('alertes.show', compact('alerte'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alerte $alerte)
    {
        $validated = $request->validate([
            'lu' => 'boolean'
        ]);

        $alerte->update($validated);

        return redirect()->route('alertes.index')
            ->with('success', 'Alerte mise à jour avec succès');
    }

    /**
     * Marquer toutes les alertes comme lues
     */
    public function markAllAsRead()
    {
        Alerte::nonLues()->update(['lu' => true]);

        return redirect()->route('alertes.index')
            ->with('success', 'Toutes les alertes ont été marquées comme lues');
    }
}
