@extends('layouts.app')

@section('title', 'Nouveau Rapport - CEET')
@section('page-title', 'Créer un nouveau rapport')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Générer un rapport</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('rapports.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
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

                    <div class="mb-3">
                        <label for="partenaire_id" class="form-label">Partenaire (optionnel)</label>
                        <select name="partenaire_id" id="partenaire_id" class="form-select @error('partenaire_id') is-invalid @enderror">
                            <option value="">Tous les partenaires</option>
                            @foreach($partenaires as $partenaire)
                                <option value="{{ $partenaire->id }}" {{ old('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                    {{ $partenaire->nom }} - {{ $partenaire->type }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Laissez vide pour inclure tous les partenaires</div>
                        @error('partenaire_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_debut" class="form-label">Date de début <span class="text-danger">*</span></label>
                                <input type="date" name="date_debut" id="date_debut"
                                       class="form-control @error('date_debut') is-invalid @enderror"
                                       value="{{ old('date_debut') }}" required>
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_fin" class="form-label">Date de fin <span class="text-danger">*</span></label>
                                <input type="date" name="date_fin" id="date_fin"
                                       class="form-control @error('date_fin') is-invalid @enderror"
                                       value="{{ old('date_fin') }}" required>
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Information :</strong> Le rapport sera généré immédiatement et contiendra toutes les statistiques pour la période sélectionnée.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('rapports.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                        <button type="submit" style="color: brown text-with">
                            <i class="fas fa-chart-bar me-1"></i>Générer le rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Suggestions de périodes -->
        <div class="card mt-3">
            <div class="card-body">
                <h6><i class="fas fa-lightbulb me-2"></i>Périodes suggérées</h6>
                <div class="row">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('today')">
                            Aujourd'hui
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('yesterday')">
                            Hier
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('week')">
                            Cette semaine
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('last_week')">
                            Semaine dernière
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('month')">
                            Ce mois
                        </button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="setPeriode('last_month')">
                            Mois dernier
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setPeriode(type) {
    const today = new Date();
    let debut, fin;

    switch(type) {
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
</script>
@endpush
