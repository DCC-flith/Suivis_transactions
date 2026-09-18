@extends('layouts.app')

@section('title', 'Rapports - CEET')
@section('page-title', 'Gestion des rapports')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Liste des rapports</h5>
            <a href="{{ route('rapports.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i>Nouveau rapport
            </a>
        </div>
        <div class="card-body">
            <!-- Filtres -->
            <form method="GET" action="{{ route('rapports.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">Tous les types</option>
                            <option value="quotidien" {{ request('type') == 'quotidien' ? 'selected' : '' }}>Quotidien
                            </option>
                            <option value="hebdomadaire" {{ request('type') == 'hebdomadaire' ? 'selected' : '' }}>
                                Hebdomadaire</option>
                            <option value="mensuel" {{ request('type') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                            <option value="personnalise" {{ request('type') == 'personnalise' ? 'selected' : '' }}>
                                Personnalisé</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Partenaire</label>
                        <select name="partenaire_id" class="form-select">
                            <option value="">Tous les partenaires</option>
                            @foreach ($partenaires as $partenaire)
                                <option value="{{ $partenaire->id }}"
                                    {{ request('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                    {{ $partenaire->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </form>

            <!-- Liste des rapports -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Type</th>
                            <th>Période</th>
                            <th>Partenaire</th>
                            <th class="text-center">Transactions</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Taux</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rapports as $rapport)
                            <tr>
                                <td>
                                    <strong>{{ $rapport->titre }}</strong>
                                    <br><small class="text-muted">Créé le
                                        {{ $rapport->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge"
                                        style="background-color: var(--ceet-primary); color: white;">{{ ucfirst($rapport->type) }}</span>
                                </td>
                                <td>
                                    {{ $rapport->date_debut->format('d/m/Y') }}
                                    <br>
                                    <i class="fas fa-arrow-down text-muted"></i>
                                    <br>
                                    {{ $rapport->date_fin->format('d/m/Y') }}
                                </td>
                                <td>
                                    @if ($rapport->partenaire)
                                        <span class="badge bg-info">{{ $rapport->partenaire->nom }}</span>
                                    @else
                                        <span class="text-muted">Tous</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <strong>{{ number_format($rapport->nb_transactions) }}</strong>
                                    <br>
                                    <small class="text-success">{{ number_format($rapport->nb_reussies) }} ✓</small>
                                    <small class="text-danger">{{ number_format($rapport->nb_echouees) }} ✗</small>
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format($rapport->montant_total, 0, ',', ' ') }} F</strong>
                                </td>
                                <td class="text-center">
                                    @php
                                        $badgeClass =
                                            $rapport->taux_reussite >= 90
                                                ? 'success'
                                                : ($rapport->taux_reussite >= 70
                                                    ? 'warning'
                                                    : 'danger');
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $rapport->taux_reussite }}%</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('rapports.show', $rapport) }}" class="icon-button"
                                            title="Voir" aria-label="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('rapports.download', $rapport) }}" class="icon-button"
                                            title="Télécharger CSV" aria-label="Télécharger CSV">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                    <h5>Aucun rapport généré</h5>
                                    <p>Créez votre premier rapport pour commencer</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $rapports->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
