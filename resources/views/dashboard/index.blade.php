@extends('layouts.app')

@section('title', 'Tableau de bord - CEET')
@section('page-title', 'Tableau de bord')

@section('content')
    <style>
        /* Stat Cards */
        .stat-card {
            border-radius: 12px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-card .card-body {
            padding: 25px;
        }

        .stat-card h6 {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card h2 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* Charts */
        #chartTransactions,
        #chartTaux {
            height: 300px !important;
        }

        #chartTaux {
            max-width: 220px;
            max-height: 220px;
            margin: 0 auto;
        }

        /* Table */
        .table-hover tbody tr:hover {
            background-color: rgba(220, 53, 69, 0.05);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px;
            margin-bottom: 12px;
        }

        /* Card headers */
        .card-header {
            background-color: white;
            border-bottom: 1px solid #e9ecef;
            padding: 20px 25px;
        }

        .card-body {
            padding: 25px;
        }
    </style>
    <div class="row">
        <!-- Statistiques du jour précédent -->
        <div class="col-12 mb-4">
            <h5 class="mb-0">
                <i class="fas fa-chart-line me-2"></i>
                Statistiques du {{ now()->subDay()->format('d/m/Y') }}
            </h5>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card" style="background-color: #ec4e4e; color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Transactions</h6>
                            <h2 class="mb-0">{{ number_format($statsHier['total']) }}</h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Réussies</h6>
                            <h2 class="mb-0">{{ number_format($statsHier['reussies']) }}</h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Échouées</h6>
                            <h2 class="mb-0">{{ number_format($statsHier['echouees']) }}</h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card" style="background-color: #ecc060; color: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Montant Total</h6>
                            <h2 class="mb-0">{{ number_format($statsHier['montant_achat_total'], 0, ',', ' ') }} F</h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Graphique des 7 derniers jours -->
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-area me-2"></i>Évolution des 7 derniers jours</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTransactions"></canvas>
                </div>
            </div>
        </div>

        <!-- Taux de réussite -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-percentage me-2"></i>Taux de réussite</h5>
                </div>
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <canvas id="chartTaux"></canvas>
                    <h2 class="mb-0 mt-3">{{ $statsHier['taux_reussite'] }}%</h2>
                    <p class="text-muted mb-0">Jour précédent</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <!-- Transactions par partenaire -->
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-handshake me-2"></i>Transactions par partenaire</h5>
                    <span class="badge bg-secondary">{{ now()->subDay()->format('d/m/Y') }}</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Partenaire</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">Réussies</th>
                                    <th class="text-center">Échouées</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-center">Taux</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactionsParPartenaire as $stat)
                                    <tr>
                                        <td>
                                            <strong>{{ $stat->partenaire->nom }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $stat->partenaire->type }}</small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge"
                                                style="background-color: #E81717; color: white;">{{ number_format($stat->total) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ number_format($stat->reussies) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger">{{ number_format($stat->echouees) }}</span>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ number_format($stat->montant_total, 0, ',', ' ') }} F</strong>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $taux =
                                                    $stat->total > 0
                                                        ? round(($stat->reussies / $stat->total) * 100, 1)
                                                        : 0;
                                                $badgeClass =
                                                    $taux >= 90 ? 'success' : ($taux >= 70 ? 'warning' : 'danger');
                                            @endphp
                                            <span class="badge bg-{{ $badgeClass }}">{{ $taux }}%</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-muted py-4 text-center">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <p>Aucune transaction pour cette période</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertes récentes -->
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Alertes récentes</h5>
                    <a href="{{ route('alertes.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body">
                    <div style="max-height: 400px; overflow-y: auto;">
                        @forelse($alertes as $alerte)
                            <div
                                class="alert alert-{{ $alerte->priorite === 'haute' ? 'danger' : ($alerte->priorite === 'moyenne' ? 'warning' : 'info') }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <strong>{{ $alerte->titre }}</strong>
                                    <small>{{ $alerte->date_alerte->diffForHumans() }}</small>
                                </div>
                                <small>{{ $alerte->message }}</small>
                                @if ($alerte->partenaire)
                                    <br><small class="text-muted">{{ $alerte->partenaire->nom }}</small>
                                @endif
                            </div>
                        @empty
                            <div class="text-muted py-5 text-center">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <p class="mb-0">Aucune alerte</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Graphique des transactions
        const ctx1 = document.getElementById('chartTransactions').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json(array_column($derniersSeptJours, 'date')),
                datasets: [{
                        label: 'Total',
                        data: @json(array_column($derniersSeptJours, 'total')),
                        borderColor: 'rgb(13, 110, 253)',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Réussies',
                        data: @json(array_column($derniersSeptJours, 'reussies')),
                        borderColor: 'rgb(25, 135, 84)',
                        backgroundColor: 'rgba(25, 135, 84, 0.1)',
                        tension: 0.4
                    },
                    {
                        label: 'Échouées',
                        data: @json(array_column($derniersSeptJours, 'echouees')),
                        borderColor: 'rgb(220, 53, 69)',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        tension: 0.4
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
                }
            }
        });

        // Graphique taux de réussite
        const ctx2 = document.getElementById('chartTaux').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Réussies', 'Échouées'],
                datasets: [{
                    data: [{{ $statsHier['reussies'] }}, {{ $statsHier['echouees'] }}],
                    backgroundColor: [
                        'rgb(25, 135, 84)',
                        'rgb(220, 53, 69)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                aspectRatio: 1,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endpush
