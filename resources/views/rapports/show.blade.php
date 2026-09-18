@extends('layouts.app')

@section('title', 'Rapport - CEET')
@section('page-title', $rapport->titre)

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>{{ $rapport->titre }}</h5>
                <div>
                    <a href="{{ route('rapports.download', $rapport) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-download me-1"></i>Télécharger CSV
                    </a>
                    <a href="{{ route('rapports.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Informations du rapport -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <strong>Type :</strong><br>
                        <span class="badge" style="background-color: var(--ceet-primary); color: white;">{{ ucfirst($rapport->type) }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Période :</strong><br>
                        {{ $rapport->date_debut->format('d/m/Y') }} - {{ $rapport->date_fin->format('d/m/Y') }}
                    </div>
                    <div class="col-md-3">
                        <strong>Partenaire :</strong><br>
                        @if($rapport->partenaire)
                            <span class="badge bg-info">{{ $rapport->partenaire->nom }}</span>
                        @else
                            <span class="text-muted">Tous les partenaires</span>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <strong>Créé le :</strong><br>
                        {{ $rapport->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                <!-- Statistiques principales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card kpi-card h-100" style="--kpi-color: var(--ceet-primary);">
                            <div class="card-body">
                                <h6 class="text-muted mb-1">Total Transactions</h6>
                                <h2 class="mb-0" style="color: var(--ceet-primary);">{{ number_format($rapport->nb_transactions) }}</h2>
                            </div>
                            <i class="fas fa-exchange-alt kpi-watermark"></i>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card kpi-card h-100" style="--kpi-color: #198754;">
                            <div class="card-body">
                                <h6 class="text-muted mb-1">Réussies</h6>
                                <h2 class="mb-0 text-success">{{ number_format($rapport->nb_reussies) }}</h2>
                            </div>
                            <i class="fas fa-check-circle kpi-watermark"></i>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card kpi-card h-100" style="--kpi-color: #dc3545;">
                            <div class="card-body">
                                <h6 class="text-muted mb-1">Échouées</h6>
                                <h2 class="mb-0 text-danger">{{ number_format($rapport->nb_echouees) }}</h2>
                            </div>
                            <i class="fas fa-times-circle kpi-watermark"></i>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card kpi-card h-100" style="--kpi-color: var(--ceet-accent);">
                            <div class="card-body">
                                <h6 class="text-muted mb-1">Montant Total</h6>
                                <h2 class="mb-0" style="color: var(--ceet-primary-dark);">{{ number_format($rapport->montant_total, 0, ',', ' ') }} F</h2>
                            </div>
                            <i class="fas fa-coins kpi-watermark"></i>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Taux de Réussite</h6>
                                <h1 class="display-3 mb-0">
                                    @php
                                        $color = $rapport->taux_reussite >= 90 ? 'success' : ($rapport->taux_reussite >= 70 ? 'warning' : 'danger');
                                    @endphp
                                    <span class="text-{{ $color }}">{{ $rapport->taux_reussite }}%</span>
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphique par jour -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Évolution par jour</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="chartJours" height="80"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau des transactions -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Détails des transactions</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                            <table class="table table-hover table-sm">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Date</th>
                                        <th>Partenaire</th>
                                        <th>Compteur</th>
                                        <th>Référence</th>
                                        <th>Client</th>
                                        <th class="text-end">Montant</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->date_transaction->format('d/m H:i') }}</td>
                                        <td><small>{{ $transaction->partenaire->code }}</small></td>
                                        <td><code style="font-size: 0.8em;">{{ $transaction->numero_compteur }}</code></td>
                                        <td><small>{{ $transaction->reference }}</small></td>
                                        <td>{{ $transaction->client ?? '-' }}</td>
                                        <td class="text-end">{{ number_format($transaction->montant_achat, 0, ',', ' ') }}</td>
                                        <td class="text-center">
                                            @if($transaction->statut === 'reussie')
                                                <span class="badge bg-success">✓</span>
                                            @else
                                                <span class="badge bg-danger">✗</span>
                                            @endif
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
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('chartJours').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($statsParJour->pluck('date')->map(fn($d) => date('d/m', strtotime($d)))),
        datasets: [
            {
                label: 'Total',
                data: @json($statsParJour->pluck('total')),
                backgroundColor: 'rgba(232, 89, 12, 0.2)',
                borderColor: 'rgb(232, 89, 12)',
                borderWidth: 1
            },
            {
                label: 'Réussies',
                data: @json($statsParJour->pluck('reussies')),
                backgroundColor: 'rgba(25, 135, 84, 0.2)',
                borderColor: 'rgb(25, 135, 84)',
                borderWidth: 1
            },
            {
                label: 'Échouées',
                data: @json($statsParJour->pluck('echouees')),
                backgroundColor: 'rgba(220, 53, 69, 0.2)',
                borderColor: 'rgb(220, 53, 69)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
