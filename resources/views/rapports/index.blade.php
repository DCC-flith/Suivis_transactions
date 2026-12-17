@extends('layouts.app')

@section('title', 'Rapports - CEET')
@section('page-title', 'Gestion des rapports')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Liste des rapports</h5>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                data-bs-target="#newRapportModal">
                <i class="fas fa-plus me-1"></i>Nouveau rapport
            </button>
        </div>
        <div class="card-body">
            <!-- Filtres -->
            <form method="GET" action="{{ route('rapports.index') }}" class="mb-4">
                <div class="row g-3 justify-content-center align-items-end">
                    <div class="col-md-3">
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

                    <div class="col-md-3">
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

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </form>

            <!-- Liste des rapports -->
            <div class="table-responsive">
                <table class="table">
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
                                    <span class="badge-soft">{{ ucfirst($rapport->type) }}</span>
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
                                        <span class="badge-soft">{{ $rapport->partenaire->nom }}</span>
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

    <!-- Modale : nouveau rapport -->
    <div class="modal fade" id="newRapportModal" tabindex="-1" aria-labelledby="newRapportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('rapports.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="newRapportModalLabel">
                            <i class="fas fa-chart-bar me-2" style="color: var(--ceet-primary);"></i>Générer un rapport
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="type" class="form-label">Type de rapport <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="quotidien" {{ old('type') == 'quotidien' ? 'selected' : '' }}>Quotidien</option>
                                    <option value="hebdomadaire" {{ old('type') == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
                                    <option value="mensuel" {{ old('type') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                    <option value="personnalise" {{ old('type') == 'personnalise' ? 'selected' : '' }}>Personnalisé</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="partenaire_id" class="form-label">Partenaire (optionnel)</label>
                                <select name="partenaire_id" id="partenaire_id" class="form-select @error('partenaire_id') is-invalid @enderror">
                                    <option value="">Tous les partenaires</option>
                                    @foreach ($partenaires as $partenaire)
                                        <option value="{{ $partenaire->id }}" {{ old('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                            {{ $partenaire->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('partenaire_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">Date de début <span class="text-danger">*</span></label>
                                <input type="date" name="date_debut" id="date_debut"
                                    class="form-control @error('date_debut') is-invalid @enderror"
                                    value="{{ old('date_debut') }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Date de fin <span class="text-danger">*</span></label>
                                <input type="date" name="date_fin" id="date_fin"
                                    class="form-control @error('date_fin') is-invalid @enderror"
                                    value="{{ old('date_fin') }}" required>
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label small text-muted mb-2">Périodes rapides</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('today')">Aujourd'hui</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('yesterday')">Hier</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('week')">Cette semaine</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('last_week')">Semaine dernière</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('month')">Ce mois</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPeriode('last_month')">Mois dernier</button>
                            </div>
                        </div>

                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>Le rapport sera généré immédiatement à partir des transactions de la période sélectionnée.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-1"></i>Générer le rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function setPeriode(type) {
            const today = new Date();
            let debut, fin;

            switch (type) {
                case 'today':
                    debut = fin = today;
                    break;
                case 'yesterday':
                    debut = fin = new Date(today.setDate(today.getDate() - 1));
                    break;
                case 'week':
                    const firstDay = today.getDate() - today.getDay() + 1;
                    debut = new Date(today.setDate(firstDay));
                    fin = new Date();
                    break;
                case 'last_week':
                    const lastWeekEnd = new Date(today.setDate(today.getDate() - today.getDay()));
                    const lastWeekStart = new Date(lastWeekEnd);
                    lastWeekStart.setDate(lastWeekEnd.getDate() - 6);
                    debut = lastWeekStart;
                    fin = lastWeekEnd;
                    break;
                case 'month':
                    debut = new Date(today.getFullYear(), today.getMonth(), 1);
                    fin = new Date();
                    break;
                case 'last_month':
                    debut = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                    fin = new Date(today.getFullYear(), today.getMonth(), 0);
                    break;
            }

            document.getElementById('date_debut').value = formatDate(debut);
            document.getElementById('date_fin').value = formatDate(fin);
        }

        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('newRapportModal')).show();
            });
        @endif
    </script>
@endpush
