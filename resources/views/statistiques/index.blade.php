@extends('layouts.app')

@section('page-title', 'Statistiques')

@section('content')
    <style>
        #evolutionChart {
            width: 100% !important;
            height: 380px !important;
            display: block;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Statistiques des ventes</h4>
    </div>

    <div class="card p-3 mb-3">
        <form id="filtersForm" class="row g-3 justify-content-center align-items-end">
            <div class="col-md-3">
                <label class="form-label">Partenaire</label>
                <select name="partenaire_id" id="partenaire_id" class="form-select">
                    <option value="">Tous</option>
                    @foreach ($partners as $p)
                        <option value="{{ $p->id }}" {{ isset($partenaire_id) && $partenaire_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Période rapide</label>
                <select id="period" name="period" class="form-select">
                    <option value="30d">30 derniers jours</option>
                    <option value="day">Aujourd'hui</option>
                    <option value="month">Ce mois</option>
                    <option value="year">Cette année</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Début</label>
                <input type="date" id="start" name="start" value="{{ optional($startDate)->toDateString() }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label">Fin</label>
                <input type="date" id="end" name="end" value="{{ optional($endDate)->toDateString() }}" class="form-control">
            </div>

            <div class="col-auto d-flex gap-2">
                <button type="button" id="applyFilters" class="btn btn-primary">Appliquer</button>
                <button type="button" id="resetFilters" class="btn btn-outline-secondary">Réinitialiser</button>
            </div>
        </form>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card kpi-card h-100" style="--kpi-color: var(--ceet-primary);">
                <div class="card-body">
                    <div class="small text-muted">Montant total</div>
                    <div id="kpi-total" class="h4 mt-2 mb-0" style="color: var(--ceet-primary);">
                        {{ number_format($totalMontant ?? 0, 2, ',', ' ') }} XOF</div>
                    <div class="mt-2 small text-muted">Sur la période sélectionnée</div>
                </div>
                <i class="fas fa-coins kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card h-100" style="--kpi-color: #198754;">
                <div class="card-body">
                    <div class="small text-muted">Nombre de transactions</div>
                    <div id="kpi-count" class="h4 mt-2 mb-0 text-success">{{ $count ?? 0 }}</div>
                    <div class="mt-2 small text-muted">Transactions réussies</div>
                </div>
                <i class="fas fa-receipt kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card h-100" style="--kpi-color: var(--ceet-accent);">
                <div class="card-body">
                    <div class="small text-muted">Montant moyen</div>
                    <div id="kpi-avg" class="h4 mt-2 mb-0" style="color: var(--ceet-primary-dark);">
                        {{ number_format($avg ?? 0, 2, ',', ' ') }} XOF</div>
                    <div class="mt-2 small text-muted">Par transaction</div>
                </div>
                <i class="fas fa-chart-simple kpi-watermark"></i>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card kpi-card h-100" style="--kpi-color: #dc3545;">
                <div class="card-body">
                    <div class="small text-muted">Transactions échouées</div>
                    <div id="kpi-failed" class="h4 mt-2 mb-0 text-danger">{{ $failedCount ?? 0 }}</div>
                    <div class="mt-2 small text-muted">Vérifier les erreurs</div>
                </div>
                <i class="fas fa-exclamation-triangle kpi-watermark"></i>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-chart-area me-2"></i>Évolution des ventes</h5>
        </div>
        <div class="card-body p-0">
            <canvas id="evolutionChart"></canvas>
        </div>
    </div>

    <div class="card p-3 mb-5">
        <h5>Comparaison périodique</h5>
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Comparaison - début</label>
                <input type="date" id="compare_start" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Comparaison - fin</label>
                <input type="date" id="compare_end" class="form-control">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button id="applyCompare" class="btn btn-secondary">Comparer</button>
            </div>
        </div>

        <div id="comparisonResult" class="row"></div>
    </div>

@endsection

@push('scripts')
    <script>
        const dataUrl = "{{ route('statistiques.data') }}";
        let evolutionChart = null;

        function formatCurrency(v) {
            return new Intl.NumberFormat('fr-FR', {style: 'currency', currency: 'XOF', maximumFractionDigits:2}).format(v);
        }

        function demarrerSpinner(btn) {
            if (!btn || btn.disabled) return;
            btn.dataset.texteOriginal = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner me-2"></span>' + btn.dataset.texteOriginal;
        }

        function arreterSpinner(btn) {
            if (!btn || btn.dataset.texteOriginal === undefined) return;
            btn.disabled = false;
            btn.innerHTML = btn.dataset.texteOriginal;
            delete btn.dataset.texteOriginal;
        }

        function fetchAndRender(params = {}, btn = null) {
            const url = new URL(dataUrl, window.location.origin);
            Object.keys(params).forEach(k => params[k] !== null && params[k] !== undefined && url.searchParams.set(k, params[k]));

            demarrerSpinner(btn);

            fetch(url)
                .then(r => r.json())
                .then(json => {
                    // KPIs
                    const total = json.comparison ? json.comparison.periodA.total : (json.totals.reduce((a,b)=>a+b,0) || 0);
                    document.getElementById('kpi-total').textContent = formatCurrency(total);
                    document.getElementById('kpi-count').textContent = json.count ?? 0;
                    document.getElementById('kpi-avg').textContent = formatCurrency(json.avg ?? 0);
                    document.getElementById('kpi-failed').textContent = json.failedCount ?? 0;

                    // Evolution chart
                    const labels = json.labels || [];
                    const totals = json.totals || [];

                    if (!evolutionChart) {
                        const ctx = document.getElementById('evolutionChart').getContext('2d');
                        const degrade = ctx.createLinearGradient(0, 0, 0, 380);
                        degrade.addColorStop(0, 'rgba(232, 89, 12, 0.35)');
                        degrade.addColorStop(1, 'rgba(232, 89, 12, 0)');

                        evolutionChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Montant (XOF)',
                                    data: totals,
                                    borderColor: '#e8590c',
                                    backgroundColor: degrade,
                                    fill: true,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                layout: { padding: 12 },
                                scales: { y: { beginAtZero: true } },
                            }
                        });
                    } else {
                        evolutionChart.data.labels = labels;
                        evolutionChart.data.datasets[0].data = totals;
                        evolutionChart.update();
                    }

                    // Comparison
                    const comp = json.comparison;
                    const compDiv = document.getElementById('comparisonResult');
                    compDiv.innerHTML = '';
                    if (comp) {
                        compDiv.innerHTML = `
                            <div class="col-md-6">
                                <div class="card p-3 text-center">
                                    <div class="text-muted">Période A<br><small>${comp.periodA.start} → ${comp.periodA.end}</small></div>
                                    <div class="h4 mt-2">${formatCurrency(comp.periodA.total)}</div>
                                    <div class="text-muted">${comp.periodA.count} transactions</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card p-3 text-center">
                                    <div class="text-muted">Période B<br><small>${comp.periodB.start} → ${comp.periodB.end}</small></div>
                                    <div class="h4 mt-2">${formatCurrency(comp.periodB.total)}</div>
                                    <div class="text-muted">${comp.periodB.count} transactions</div>
                                </div>
                            </div>
                        `;
                    }
                })
                .finally(() => arreterSpinner(btn));
        }

        // Calcule les dates de début/fin (format YYYY-MM-DD) pour une période rapide donnée.
        // L'endpoint AJAX ne connaît que start/end : on les calcule donc côté client.
        function datesPourPeriode(period) {
            const iso = d => d.toISOString().slice(0, 10);
            const today = new Date();

            switch (period) {
                case 'day':
                    return { start: iso(today), end: iso(today) };
                case 'month': {
                    const debut = new Date(today.getFullYear(), today.getMonth(), 1);
                    return { start: iso(debut), end: iso(today) };
                }
                case 'year': {
                    const debut = new Date(today.getFullYear(), 0, 1);
                    return { start: iso(debut), end: iso(today) };
                }
                default: { // 30d
                    const debut = new Date(today);
                    debut.setDate(debut.getDate() - 29);
                    return { start: iso(debut), end: iso(today) };
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const applyBtn = document.getElementById('applyFilters');
            const resetBtn = document.getElementById('resetFilters');
            const periodSelect = document.getElementById('period');
            const startInput = document.getElementById('start');
            const endInput = document.getElementById('end');

            // Choisir une période rapide recalcule immédiatement les dates de début/fin affichées
            periodSelect.addEventListener('change', function () {
                const { start, end } = datesPourPeriode(periodSelect.value);
                startInput.value = start;
                endInput.value = end;
            });

            applyBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const partenaire = document.getElementById('partenaire_id').value;
                const start = startInput.value;
                const end = endInput.value;

                const params = { partenaire_id: partenaire || null, start: start || null, end: end || null };
                fetchAndRender(params, applyBtn);
            });

            resetBtn.addEventListener('click', function () {
                document.getElementById('partenaire_id').value = '';
                document.getElementById('period').value = '30d';
                document.getElementById('start').value = '';
                document.getElementById('end').value = '';
                fetchAndRender({}, resetBtn);
            });

            const compareBtn = document.getElementById('applyCompare');
            compareBtn.addEventListener('click', function () {
                const partenaire = document.getElementById('partenaire_id').value;
                const start = document.getElementById('start').value;
                const end = document.getElementById('end').value;
                const compareStart = document.getElementById('compare_start').value;
                const compareEnd = document.getElementById('compare_end').value;
                const params = { partenaire_id: partenaire || null, start: start || null, end: end || null, compare_start: compareStart || null, compare_end: compareEnd || null };
                fetchAndRender(params, compareBtn);
            });

            // initial load
            fetchAndRender({ start: '{{ optional($startDate)->toDateString() }}', end: '{{ optional($endDate)->toDateString() }}', partenaire_id: '{{ $partenaire_id ?? '' }}' });
        });
    </script>
@endpush
