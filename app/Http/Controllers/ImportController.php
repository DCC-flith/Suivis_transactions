<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FichierImport;
use App\Models\Partenaire;
use App\Jobs\ImportTransactionsJob;

class ImportController extends Controller
{
    public function index()
    {
        $imports = FichierImport::with('partenaire')
            ->orderBy('date_import', 'desc')
            ->paginate(20);

        $partenaires = Partenaire::orderBy('nom')->get();

        return view('imports.index', compact('imports', 'partenaires'));
    }

    public function create()
    {
        $partenaires = Partenaire::orderBy('nom')->get();
        return view('imports.create', compact('partenaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'partenaire_id' => 'required|exists:partenaires,id',
            'fichier' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
        ]);

        $file = $request->file('fichier');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('imports', $filename);

        $fichierImport = FichierImport::create([
            'partenaire_id' => $request->partenaire_id,
            'fichier_source' => $filename,
            'nom_fichier' => $filename,
            'chemin_fichier' => $path,
            'date_import' => now(),
            'statut' => 'en_cours',
            'nb_lignes_total' => 0,
            'nom_partenaire' => Partenaire::find($request->partenaire_id)->nom
        ]);

        // Lancer le job d'import
        ImportTransactionsJob::dispatch($fichierImport);

        return redirect()->route('imports.show', $fichierImport)
            ->with('success', 'Import lancé avec succès. Le traitement est en cours...');
    }

    public function show(FichierImport $import)
    {
        $import->load('partenaire');

        $transactions = $import->transactions()
            ->with(['partenaire', 'client'])
            ->latest('date_transaction')
            ->paginate(50);

        return view('imports.show', [
            'fichier' => $import,
            'transactions' => $transactions
        ]);
    }
}

