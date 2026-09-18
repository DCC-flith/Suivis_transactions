@extends('layouts.app')

@section('page-title', 'Statistiques')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Statistiques des ventes</h4>
    </div>

    <div class="card p-3 mb-3">
        <form id="filtersForm" class="row g-2 align-items-end">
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

            <div class="col-md-3 d-flex gap-2">
                <button id="applyFilters" class="btn btn-primary">Appliquer</button>
                <button id="resetFilters" type="button" class="btn btn-outline-secondary">Réinitialiser</button>
            </div>
        </form>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card p-3 text-center text-white bg-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-start">
                        <div class="small">Montant total</div>
                        <div id="kpi-total" class="h4 mt-2">{{ number_format($totalMontant ?? 0, 2, ',', ' ') }} XOF</div>
                    </div>
                    <div class="ms-2"><i class="fas fa-coins fa-2x"></i></div>
                </div>
                <div class="mt-2 small-italic text-white-50">Sur la période sélectionnée</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center text-white bg-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-start">
                        <div class="small">Nombre de transactions</div>
                        <div id="kpi-count" class="h4 mt-2">{{ $count ?? 0 }}</div>
                    </div>
                    <div class="ms-2"><i class="fas fa-receipt fa-2x"></i></div>
                </div>
                <div class="mt-2 small-italic text-white-50">Transactions réussies</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center text-dark bg-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-start">
                        <div class="small">Montant moyen</div>
                        <div id="kpi-avg" class="h4 mt-2">{{ number_format($avg ?? 0, 2, ',', ' ') }} XOF</div>
                    </div>
                    <div class="ms-2"><i class="fas fa-chart-simple fa-2x"></i></div>
                </div>
                <div class="mt-2 small-italic text-dark-50">Par transaction</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 text-center text-white bg-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-start">
                        <div class="small">Transactions échouées</div>
                        <div id="kpi-failed" class="h4 mt-2">{{ $failedCount ?? 0 }}</div>
                    </div>
                    <div class="ms-2"><i class="fas fa-exclamation-triangle fa-2x"></i></div>
                </div>
                <div class="mt-2 small-italic text-white-50">Vérifier les erreurs</div>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <h5>Evolution des ventes</h5>
        <canvas id="evolutionChart" height="100"></canvas>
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

        function fetchAndRender(params = {}) {
            const url = new URL(dataUrl, window.location.origin);
            Object.keys(params).forEach(k => params[k] !== null && params[k] !== undefined && url.searchParams.set(k, params[k]));

            fetch(url)
                .then(r => r.json())
                .then(json => {
                    // KPIs
                    const total = json.comparison ? json.comparison.periodA.total : (json.totals.reduce((a,b)=>a+b,0) || 0);
                    document.getElementById('kpi-total').textContent = formatCurrency(total);

                    // Evolution chart
                    const labels = json.labels || [];
                    const totals = json.totals || [];

                    if (!evolutionChart) {
                        const ctx = document.getElementById('evolutionChart').getContext('2d');
                        evolutionChart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Montant (XOF)',
                                    data: totals,
                                    borderColor: '#0d6efd',
                                    backgroundColor: 'rgba(13,110,253,0.1)',
                                    fill: true,
                                }]
                            },
                            options: {responsive:true, scales:{y:{beginAtZero:true}}}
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
                });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const applyBtn = document.getElementById('applyFilters');
            const resetBtn = document.getElementById('resetFilters');

            applyBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const partenaire = document.getElementById('partenaire_id').value;
                const start = document.getElementById('start').value;
                const end = document.getElementById('end').value;
                const period = document.getElementById('period').value;

                const params = { partenaire_id: partenaire || null, start: start || null, end: end || null };
                if (period && !start && !end) params.period = period;
                fetchAndRender(params);
            });

            resetBtn.addEventListener('click', function () {
                document.getElementById('partenaire_id').value = '';
                document.getElementById('period').value = '30d';
                document.getElementById('start').value = '';
                document.getElementById('end').value = '';
                fetchAndRender();
            });

            document.getElementById('applyCompare').addEventListener('click', function () {
                const partenaire = document.getElementById('partenaire_id').value;
                const start = document.getElementById('start').value;
                const end = document.getElementById('end').value;
                const compareStart = document.getElementById('compare_start').value;
                const compareEnd = document.getElementById('compare_end').value;
                const params = { partenaire_id: partenaire || null, start: start || null, end: end || null, compare_start: compareStart || null, compare_end: compareEnd || null };
                fetchAndRender(params);
            });

            // initial load
            fetchAndRender({ start: '{{ optional($startDate)->toDateString() }}', end: '{{ optional($endDate)->toDateString() }}', partenaire_id: '{{ $partenaire_id ?? '' }}' });
        });
    </script>
@endpush
