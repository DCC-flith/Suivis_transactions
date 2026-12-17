@extends('layouts.app')

@section('title', 'Import Fichiers - CEET')
@section('page-title', 'Import de fichiers CSV')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-import me-2"></i>Historique des imports</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#newImportModal">
                        <i class="fas fa-upload me-1"></i>Nouvel import
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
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
                                            <span class="badge-soft">{{ number_format($import->nb_lignes_total) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-soft" style="color: #198754;">{{ number_format($import->transactions->count()) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-soft" style="color: #dc3545;">{{ number_format($import->nb_lignes_total - $import->transactions->count()) }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if ($import->statut === 'termine')
                                                <span class="badge-soft" style="color: #198754;">
                                                    <i class="fas fa-check me-1"></i>Terminé
                                                </span>
                                            @elseif($import->statut === 'en_cours')
                                                <span class="badge-soft" style="color: #b8430a;">
                                                    <i class="fas fa-spinner fa-spin me-1"></i>En cours
                                                </span>
                                            @else
                                                <span class="badge-soft" style="color: #dc3545;">
                                                    <i class="fas fa-times me-1"></i>Erreur
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('imports.show', $import) }}" class="icon-button"
                                                title="Voir le détail" aria-label="Voir le détail">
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
                    <p class="text-muted">Séparateur point-virgule (;), colonnes dans l'ordre :</p>
                    <ol class="small">
                        <li>Référence transaction</li>
                        <li>Numéro compteur</li>
                        <li>Date transaction (dd/mm/yyyy HH:mm)</li>
                        <li>Unité</li>
                        <li>Opérateur</li>
                        <li>Numéro reçu</li>
                        <li>KWH</li>
                        <li>Montant achat</li>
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

    <!-- Modale : nouvel import -->
    <div class="modal fade" id="newImportModal" tabindex="-1" aria-labelledby="newImportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('imports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="newImportModalLabel">
                            <i class="fas fa-upload me-2" style="color: var(--ceet-primary);"></i>Importer un fichier CSV
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="partenaire_id" class="form-label">Partenaire <span class="text-danger">*</span></label>
                            <select id="partenaire_id" name="partenaire_id" class="form-select @error('partenaire_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez un partenaire</option>
                                @foreach ($partenaires as $partenaire)
                                    <option value="{{ $partenaire->id }}" {{ old('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                        {{ $partenaire->nom }} - {{ $partenaire->type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('partenaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fichier" class="form-label">Fichier CSV <span class="text-danger">*</span></label>
                            <input id="fichier" type="file" name="fichier" class="form-control @error('fichier') is-invalid @enderror" accept=".csv,.txt" required>
                            <div class="form-text">Formats acceptés : CSV, TXT (10 MB maximum)</div>
                            @error('fichier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>L'import sera traité en arrière-plan. Vous serez notifié une fois le traitement terminé.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i>Lancer l'import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->any())
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    new bootstrap.Modal(document.getElementById('newImportModal')).show();
                });
            </script>
        @endpush
    @endif
@endsection
