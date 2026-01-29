@extends('layouts.app')

@section('title', 'Alertes - CEET')
@section('page-title', 'Gestion des alertes')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Alertes</h6>
                <h2 class="mb-0">{{ number_format($stats['total']) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="text-white-50">Récentes (24h)</h6>
                <h2 class="mb-0">{{ number_format($stats['recentes']) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="text-white-50">Types</h6>
                <h2 class="mb-0">{{ number_format($stats['types_count']) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 d-flex align-items-center">
        <!-- Placeholder to keep layout consistent; no 'marquer lu' feature in current schema -->
    </div>
</div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Liste des alertes</h5>
        </div>
        <div class="card-body">
            <!-- Filtres -->
            <form method="GET" action="{{ route('alertes.index') }}" class="mb-4">
                <div class="row g-3">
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

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

        <!-- Liste des alertes -->
          <div class="list-group">
                @forelse($alertes as $alerte)
                <a href="{{ route('alertes.show', $alerte) }}"
                    class="list-group-item list-group-item-action {{ $alerte->created_at->gt(now()->subDay()) ? 'list-group-item-warning' : '' }}">
                <div class="d-flex w-100 justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center mb-2">
                            @if($alerte->created_at->gt(now()->subDay()))
                                <span class="badge bg-warning text-dark me-2">
                                    <i class="fas fa-circle" style="font-size: 6px;"></i> Nouveau
                                </span>
                            @endif
            <!-- Liste des alertes -->
            <div class="list-group">
                @forelse($alertes as $alerte)
                    <a href="{{ route('alertes.show', $alerte) }}"
                        class="list-group-item list-group-item-action {{ !$alerte->lu ? 'list-group-item-warning' : '' }}">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    @if (!$alerte->lu)
                                        <span class="badge bg-warning text-dark me-2">
                                            <i class="fas fa-circle" style="font-size: 6px;"></i> Nouveau
                                        </span>
                                    @endif

                                    @if ($alerte->priorite === 'haute')
                                        <span class="badge bg-danger me-2">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Haute priorité
                                        </span>
                                    @elseif($alerte->priorite === 'moyenne')
                                        <span class="badge bg-warning text-dark me-2">Moyenne</span>
                                    @else
                                        <span class="badge bg-info me-2">Basse</span>
                                    @endif

                                    <span
                                        class="badge bg-secondary me-2">{{ ucfirst(str_replace('_', ' ', $alerte->type)) }}</span>

                                    @if ($alerte->partenaire)
                                        <span class="badge"
                                            style="background-color: #E81717; color: white;">{{ $alerte->partenaire->nom }}</span>
                                    @endif
                                </div>

                                <h5 class="mb-1">{{ $alerte->titre }}</h5>
                                <p class="mb-1 text-muted">{{ $alerte->message }}</p>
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
            <div class="mt-4">
                {{ $alertes->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
