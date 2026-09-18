@extends('layouts.app')

@section('title', 'Tableau de bord - CEET')
@section('page-title', 'Tableau de bord')

@section('content')
    <style>
        /* Stat Cards */
        .stat-card {
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card .card-body {
            padding: 22px 25px;
            position: relative;
            z-index: 1;
        }

        .stat-card h6 {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--ceet-text-label);
        }

        .stat-card h2 {
            font-size: 2.3rem;
            font-weight: 700;
        }

        /* Charts */
        #chartTransactions {
            width: 100% !important;
            height: 420px !important;
            display: block;
        }

        #chartTaux {
            height: 300px !important;
            max-width: 260px;
            max-height: 260px;
            margin: 0 auto;
        }

        /* Table */
        .table {
            margin-bottom: 0;
        }

        .table th {
            font-weight: 600;
            color: var(--ceet-text-label);
            border-bottom: 2px solid var(--ceet-border);
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        /* Alertes récentes : pas de fond coloré, juste une bordure gauche indiquant le type */
        .alerte-item {
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--ceet-border);
            padding: 12px 4px;
            margin-bottom: 0;
        }

        .alerte-item:last-child {
            border-bottom: none;
        }

        /* Card headers */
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
            <div class="card stat-card kpi-card h-100" style="--kpi-color: var(--ceet-primary);">
                <div class="card-body">
                    <h6 class="mb-1">Total Transactions</h6>
                    <h2 class="mb-0" style="color: var(--ceet-primary);">{{ number_format($statsHier['total']) }}</h2>
                </div>
                <i class="fas fa-exchange-alt kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card kpi-card h-100" style="--kpi-color: #198754;">
                <div class="card-body">
                    <h6 class="mb-1">Réussies</h6>
                    <h2 class="mb-0 text-success">{{ number_format($statsHier['reussies']) }}</h2>
                </div>
                <i class="fas fa-check-circle kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card kpi-card h-100" style="--kpi-color: #dc3545;">
                <div class="card-body">
                    <h6 class="mb-1">Échouées</h6>
                    <h2 class="mb-0 text-danger">{{ number_format($statsHier['echouees']) }}</h2>
                </div>
                <i class="fas fa-times-circle kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card stat-card kpi-card h-100" style="--kpi-color: var(--ceet-accent);">
                <div class="card-body">
                    <h6 class="mb-1">Montant Total</h6>
                    <h2 class="mb-0" style="color: var(--ceet-primary-dark);">
                        {{ number_format($statsHier['montant_achat_total'], 0, ',', ' ') }} F</h2>
                </div>
                <i class="fas fa-coins kpi-watermark"></i>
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
                <div class="card-body p-0">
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
                        <table class="table stats-table">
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
                                            <span class="badge-soft">{{ number_format($stat->total) }}</span>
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
                            @php
                                [$alerteVariant, $alerteLabel] = match ($alerte->type) {
                                    'transaction_echouee' => ['danger', 'Transaction échouée'],
                                    'anomalie' => ['danger', 'Anomalie détectée'],
                                    'fichier_import' => ['warning', 'Import de fichier'],
                                    default => ['info', 'Alerte'],
                                };
                            @endphp
                            <div class="alerte-item alerte-{{ $alerteVariant }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <strong>{{ $alerteLabel }}</strong>
                                    <small class="text-muted">{{ $alerte->date_alerte->diffForHumans() }}</small>
                                </div>
                                <small class="text-muted">{{ $alerte->message }}</small>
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

        // Dégradé vertical (couleur pleine en haut, transparent en bas) pour chaque courbe
        function fondDegrade(ctx, r, g, b) {
            const degrade = ctx.createLinearGradient(0, 0, 0, 420);
            degrade.addColorStop(0, `rgba(${r}, ${g}, ${b}, 0.35)`);
            degrade.addColorStop(1, `rgba(${r}, ${g}, ${b}, 0)`);
            return degrade;
        }

        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: @json(array_column($derniersSeptJours, 'date')),
                datasets: [{
                        label: 'Total',
                        data: @json(array_column($derniersSeptJours, 'total')),
                        borderColor: 'rgb(232, 89, 12)',
                        backgroundColor: fondDegrade(ctx1, 232, 89, 12),
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Réussies',
                        data: @json(array_column($derniersSeptJours, 'reussies')),
                        borderColor: 'rgb(25, 135, 84)',
                        backgroundColor: fondDegrade(ctx1, 25, 135, 84),
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Échouées',
                        data: @json(array_column($derniersSeptJours, 'echouees')),
                        borderColor: 'rgb(220, 53, 69)',
                        backgroundColor: fondDegrade(ctx1, 220, 53, 69),
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: 12
                },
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
