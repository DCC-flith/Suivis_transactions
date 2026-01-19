@extends('layouts.app')

@section('title', 'Import Fichiers - CEET')
@section('page-title', 'Import de fichiers CSV')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-import me-2"></i>Historique des imports</h5>
                    <a href="{{ route('imports.create') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-upload me-1"></i>Nouvel import
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-hover table">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Partenaire</th>
                                    <th>Fichier</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Importées</th>
                                    <th class="text-center">Rejetées</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($imports as $import)
                                    <tr>
                                        <td>
                                            {{ $import->date_import->format('d/m/Y') }}
                                            <br><small class="text-muted">
                                                @if ($import->date_debut)
                                                    {{ $import->date_debut->format('H:i:s') }}
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <strong>{{ $import->partenaire->nom }}</strong>
                                        </td>
                                        <td>
                                            <small>{{ $import->nom_fichier }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge"
                                                style="background-color: #E81717; color: white;">{{ number_format($import->nb_lignes_total) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-success">{{ number_format($import->nb_lignes_importees) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-danger">{{ number_format($import->nb_lignes_rejetees) }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($import->statut === 'termine')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Terminé
                                                </span>
                                            @elseif($import->statut === 'en_cours')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-spinner fa-spin me-1"></i>En cours
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Erreur
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('imports.show', $import) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-muted py-4 text-center">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <p>Aucun import effectué</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $imports->links() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5><i class="fas fa-info-circle me-2"></i>Format du fichier CSV</h5>
                    <p class="text-muted">Le fichier doit contenir les colonnes suivantes :</p>
                    <ol class="small">
                        <li>Numéro compteur</li>
                        <li>Référence transaction</li>
                        <li>Date transaction (dd/mm/yyyy HH:mm)</li>
                        <li>Opérateur/Unité</li>
                        <li>Numéro reçu</li>
                        <li>Montant</li>
                        <li>KWH</li>
                        <li>Jeton</li>
                        <li>Échec (oui/non)</li>
                        <li>Nom client</li>
                    </ol>
                    <hr>
                    <h6>Formats acceptés</h6>
                    <p class="small text-muted">CSV, TXT (max 10 MB)</p>

                    <h6>Partenaires actifs</h6>
                    <ul class="small">
                        @foreach ($partenaires as $partenaire)
                            <li>{{ $partenaire->nom }} ({{ $partenaire->code }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
