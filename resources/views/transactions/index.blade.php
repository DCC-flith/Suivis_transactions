@extends('layouts.app')

@section('title', 'Transactions - CEET')
@section('page-title', 'Gestion des transactions')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <h5 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Liste des transactions</h5>
            <div>
                <a href="{{ route('transactions.export', request()->all()) }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-excel me-1"></i><span class="d-none d-sm-inline">Exporter</span> CSV
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filtres -->
            <form method="GET" action="{{ route('transactions.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Partenaire</label>
                        <select name="partenaire_id" class="form-select">
                            <option value="">Tous les partenaires</option>
                            @foreach ($partenaires as $partenaire)
                                <option value="{{ $partenaire->id }}" {{ request('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                    {{ $partenaire->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="">Tous</option>
                            <option value="reussie" {{ request('statut') == 'reussie' ? 'selected' : '' }}>Réussie</option>
                            <option value="echouee" {{ request('statut') == 'echouee' ? 'selected' : '' }}>Échouée</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label class="form-label">Date début</label>
                        <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label class="form-label">Date fin</label>
                        <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                    </div>

                    <div class="col-md-2 col-sm-6">
                        <label class="form-label">N° Compteur</label>
                        <input type="text" name="numero_compteur" class="form-control" placeholder="Numéro" value="{{ request('numero_compteur') }}">
                    </div>

                    <div class="col-md-1 col-sm-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Résultats -->
            <div class="table-responsive">
                <table class="table-hover table">
                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Partenaire</th>
                            <th>Compteur</th>
                            <th>Client</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    <code>{{ $transaction->reference_transaction }}</code>
                                    @if ($transaction->numero_recu)
                                        <br><small class="text-muted">{{ $transaction->numero_recu }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $transaction->date_transaction->format('d/m/Y') }}
                                    <br><small class="text-muted">{{ $transaction->date_transaction->format('H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $transaction->partenaire->nom }}</strong>
                                    <br><small class="text-muted">{{ $transaction->partenaire->code }}</small>
                                </td>
                                <td>
                                    <code>{{ $transaction->numero_compteur }}</code>
                                </td>
                                <td>
                                    {{ is_object($transaction->client) ? $transaction->client->nom : (is_string($transaction->client) ? $transaction->client : '-') }}
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format($transaction->montant_achat, 0, ',', ' ') }} F</strong>
                                    @if ($transaction->kwh)
                                        <br><small class="text-muted">{{ number_format($transaction->kwh, 2) }} kWh</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($transaction->echec === false)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Réussie
                                        </span>
                                    @elseif($transaction->echec === true)
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Échouée
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1"></i>En attente
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-muted py-4 text-center">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p>Aucune transaction trouvée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 gap-2">
                <div class="text-muted small">
                    Affichage de {{ $transactions->firstItem() ?? 0 }} à {{ $transactions->lastItem() ?? 0 }}
                    sur {{ $transactions->total() }} transactions
                </div>
                <div class="pagination-no-summary">
                    {{ $transactions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
