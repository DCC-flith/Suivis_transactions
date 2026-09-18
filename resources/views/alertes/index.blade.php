@extends('layouts.app')

@section('title', 'Alertes - CEET')
@section('page-title', 'Gestion des alertes')

@section('content')
<style>
    .alerte-list-item {
        display: block;
        padding: 16px 4px;
        border-bottom: 1px solid var(--ceet-border);
        color: inherit;
        text-decoration: none;
        background: transparent;
    }

    .alerte-list-item:last-child {
        border-bottom: none;
    }

    .alerte-list-item:hover {
        color: inherit;
        background: transparent;
    }
</style>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-wrap gap-4 text-muted">
            <div><strong>Total alertes :</strong> {{ number_format($stats['total']) }}</div>
            <div><strong>Récentes (24h) :</strong> {{ number_format($stats['recentes']) }}</div>
            <div><strong>Types :</strong> {{ number_format($stats['types_count']) }}</div>
        </div>
    </div>
</div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Liste des alertes</h5>
        </div>
        <div class="card-body">
            <!-- Filtres -->
            <form method="GET" action="{{ route('alertes.index') }}" class="mb-4">
                <div class="row g-3 justify-content-center align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">Tous les types</option>
                            <option value="transaction_echouee"
                                {{ request('type') == 'transaction_echouee' ? 'selected' : '' }}>
                                Transaction échouée
                            </option>
                            <option value="fichier_import" {{ request('type') == 'fichier_import' ? 'selected' : '' }}>
                                Fichier import
                            </option>
                            <option value="anomalie" {{ request('type') == 'anomalie' ? 'selected' : '' }}>
                                Anomalie
                            </option>
                            <option value="autre" {{ request('type') == 'autre' ? 'selected' : '' }}>
                                Autre
                            </option>
                        </select>
                    </div>

                <div class="col-md-2">
                    <label class="form-label">Date début</label>
                    <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Date fin</label>
                    <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Partenaire</label>
                    <select name="partenaire_id" class="form-select">
                        <option value="">Tous les partenaires</option>
                        @foreach($partenaires as $partenaire)
                            <option value="{{ $partenaire->id }}" {{ request('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                {{ $partenaire->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

        <!-- Liste des alertes -->
            <div>
                @forelse($alertes as $alerte)
                    <a href="{{ route('alertes.show', $alerte) }}" class="alerte-list-item d-block">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                @php
                                    [$typeIcon, $typeLabel, $typeColor] = match ($alerte->type) {
                                        'transaction_echouee' => ['exclamation-triangle', 'Transaction échouée', '#dc3545'],
                                        'anomalie' => ['exclamation-circle', 'Anomalie détectée', '#dc3545'],
                                        'fichier_import' => ['file-import', 'Import de fichier', '#b8430a'],
                                        default => ['info-circle', 'Autre', 'var(--ceet-text-label)'],
                                    };
                                @endphp
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge-soft" style="color: {{ $typeColor }};">
                                        <i class="fas fa-{{ $typeIcon }} me-1"></i>{{ $typeLabel }}
                                    </span>

                                    @if($alerte->created_at->gt(now()->subDay()))
                                        <span class="badge-soft" style="color: var(--ceet-primary);">Nouveau</span>
                                    @endif

                                    @if ($alerte->partenaire)
                                        <span class="badge-soft">{{ $alerte->partenaire->nom }}</span>
                                    @endif
                                </div>

                                <p class="mb-0 text-muted">{{ $alerte->message }}</p>
                            </div>

                            <div class="text-end ms-3">
                                <small class="text-muted d-block">{{ $alerte->date_alerte->diffForHumans() }}</small>
                                <small class="text-muted">{{ $alerte->date_alerte->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <h5>Aucune alerte</h5>
                        <p>Tout est en ordre !</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-2">
                <div class="text-muted small">
                    Affichage de {{ $alertes->firstItem() ?? 0 }} à {{ $alertes->lastItem() ?? 0 }}
                    sur {{ $alertes->total() }} alertes
                </div>
                <div class="pagination-no-summary">
                    {{ $alertes->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
