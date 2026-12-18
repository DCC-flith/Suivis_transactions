@extends('layouts.app')

@section('title', 'Détail de l\'import - CEET')
@section('page-title', 'Import #' . $fichier->id)

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div
                    class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                    <h5 class="mb-0"><i class="fas fa-file-import me-2"></i>Import #{{ $fichier->id }}</h5>
                    <a href="{{ route('imports.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
                <div class="card-body">
                    <!-- Informations du fichier -->
                    <div class="row mb-4">
                        <div class="col-md-2 col-sm-6 mb-md-0 mb-3">
                            <strong>Fichier :</strong><br>
                            <code class="small">{{ $fichier->nom_fichier }}</code>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-md-0 mb-3">
                            <strong>Partenaire :</strong><br>
                            <span class="badge-soft">{{ $fichier->partenaire->nom }}</span>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-md-0 mb-3">
                            <strong>Total Lignes :</strong><br>
                            <span class="badge-soft">{{ number_format($fichier->nb_lignes_total) }}</span>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-md-0 mb-3">
                            <strong>Statut :</strong><br>
                            @php
                                $statutColor = match ($fichier->statut) {
                                    'termine' => '#198754',
                                    'en_cours' => '#b8430a',
                                    default => '#dc3545',
                                };
                            @endphp
                            <span class="badge-soft" style="color: {{ $statutColor }};">
                                <i class="fas fa-circle" style="font-size: 6px; vertical-align: 1px;"></i>
                                {{ ucfirst(str_replace('_', ' ', $fichier->statut)) }}
                            </span>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-md-0 mb-3">
                            <strong>Date d'import :</strong><br>
                            {{ $fichier->created_at->format('d/m/Y H:i:s') }}
                        </div>
                    </div>

                    <!-- Statistiques de l'import -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card kpi-card h-100" style="--kpi-color: var(--ceet-primary);">
                                <div class="card-body">
                                    <h6 class="text-muted mb-1">Total Lignes</h6>
                                    <h2 class="mb-0" style="color: var(--ceet-primary);">{{ number_format($fichier->nb_lignes_total) }}</h2>
                                </div>
                                <i class="fas fa-list kpi-watermark"></i>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card kpi-card h-100" style="--kpi-color: #198754;">
                                <div class="card-body">
                                    <h6 class="text-muted mb-1">Importées</h6>
                                    <h2 class="mb-0 text-success">{{ $transactions->total() }}</h2>
                                </div>
                                <i class="fas fa-check-circle kpi-watermark"></i>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card kpi-card h-100" style="--kpi-color: #dc3545;">
                                <div class="card-body">
                                    <h6 class="text-muted mb-1">Rejetées</h6>
                                    <h2 class="mb-0 text-danger">{{ number_format($fichier->nb_lignes_total - $transactions->total()) }}</h2>
                                </div>
                                <i class="fas fa-times-circle kpi-watermark"></i>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card kpi-card h-100" style="--kpi-color: {{ $statutColor }};">
                                <div class="card-body">
                                    <h6 class="text-muted mb-1">Statut</h6>
                                    <h4 class="mb-0" style="color: {{ $statutColor }};">{{ ucfirst(str_replace('_', ' ', $fichier->statut)) }}</h4>
                                </div>
                                <i class="fas fa-info-circle kpi-watermark"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Barre de progression -->
                    @if ($fichier->statut === 'en_cours')
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Progression</h6>
                                        @php
                                            $progress =
                                                $fichier->nb_lignes_total > 0
                                                    ? (($fichier->nb_lignes_importees + $fichier->nb_lignes_rejetees) /
                                                            $fichier->nb_lignes_total) *
                                                        100
                                                    : 0;
                                        @endphp
                                        <div class="progress" style="height: 30px;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                role="progressbar" style="width: {{ $progress }}%"
                                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ number_format($progress, 1) }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Erreurs d'import -->
                    @if ($fichier->erreurs && count($fichier->erreurs) > 0)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Erreurs d'import
                                            ({{ count($fichier->erreurs) }})</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                            <table class="table-sm table-striped table">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th style="width: 60px;">Ligne</th>
                                                        <th>Message d'erreur</th>
                                                        <th style="width: 400px;">Données</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($fichier->erreurs as $erreur)
                                                        @php
                                                            // ImportTransactionsJob enregistre chaque erreur en texte : « Ligne N : message »
                                                            if (is_string($erreur)) {
                                                                preg_match('/^Ligne (\d+) : (.*)$/su', $erreur, $morceaux);
                                                                $erreur = ['ligne' => $morceaux[1] ?? '?', 'message' => $morceaux[2] ?? $erreur];
                                                            }
                                                            $donnees = $erreur['data'] ?? null;
                                                        @endphp
                                                        <tr>
                                                            <td><span class="badge bg-danger">{{ $erreur['ligne'] ?? '?' }}</span>
                                                            </td>
                                                            <td><span class="text-danger">{{ $erreur['message'] ?? '' }}</span>
                                                            </td>
                                                            <td><small><code>{{ is_array($donnees) ? json_encode($donnees) : ($donnees ?? '—') }}</code></small>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Transactions importées -->
                    <div class="card">
                        {{-- <div class="card-header">
                            <h6 class="mb-0">Transactions importées ({{ $transactions->total() }})</h6>
                        </div> --}}
                        <div class="card-body">
                            @if ($transactions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table-sm table">

                                        <tbody>
                                            @foreach ($transactions as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->date_transaction->format('d/m H:i') }}</td>
                                                    <td><code
                                                            style="font-size: 0.8em;">{{ $transaction->numero_compteur }}</code>
                                                    </td>
                                                    <td><small>{{ $transaction->reference }}</small></td>
                                                    <td>{{ is_object($transaction->client) ? $transaction->client->nom : (is_string($transaction->client) ? $transaction->client : '-') }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{ number_format($transaction->montant_achat, 0, ',', ' ') }} F
                                                    </td>
                                                    <td class="text-end">
                                                        {{ $transaction->kwh ? number_format($transaction->kwh, 2) : '-' }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($transaction->echec === false)
                                                            <span class="badge bg-success">Réussie</span>
                                                        @else
                                                            <span class="badge bg-danger">Échouée</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3">
                                    {{ $transactions->links() }}
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Aucune transaction importée pour ce fichier.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($fichier->statut === 'en_cours')
        <script>
            // Auto-rafraîchir la page toutes les 5 secondes si l'import est en cours
            setTimeout(function() {
                location.reload();
            }, 5000);
        </script>
    @endif
@endsection
