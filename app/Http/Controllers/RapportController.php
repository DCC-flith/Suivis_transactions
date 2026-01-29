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
        $query = Rapport::query();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $rapports = $query->orderBy('created_at', 'desc')
            ->paginate(15);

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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:quotidien,hebdomadaire,mensuel,personnalise',
            'date_rapport' => 'required|date',
            'total_vente' => 'required|string',
            'graphique' => 'nullable|string',
        ]);

        $rapport = Rapport::create([
            'type' => $validated['type'],
            'date_rapport' => $validated['date_rapport'],
            'total_vente' => $validated['total_vente'],
            'graphique' => $validated['graphique'] ?? null,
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
        return view('rapports.show', compact('rapport'));
    }

    /**
     * Télécharger le rapport en CSV
     */
    public function download(Rapport $rapport)
    {
        $filename = 'rapport_' . $rapport->id . '_' . now()->format('YmdHis') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rapport) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Type', $rapport->type]);
            fputcsv($file, ['Date du rapport', $rapport->date_rapport->format('d/m/Y')]);
            fputcsv($file, ['Total vente', $rapport->total_vente]);
            fputcsv($file, ['Graphique', $rapport->graphique]);
            fputcsv($file, ['Créé le', $rapport->created_at->format('d/m/Y H:i')]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
