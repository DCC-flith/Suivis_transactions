@extends('layouts.app')

@section('title', 'Détails Alerte - CEET')
@section('page-title', 'Détails de l\'alerte')

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Alerte #{{ $alerte->id }}</h5>
                    <div>
                        @if ($alerte->type === 'transaction_echouee' || $alerte->type === 'anomalie')
                            <span class="badge bg-danger">
                                <i class="fas fa-exclamation-triangle me-1"></i>Critique
                            </span>
                        @elseif($alerte->type === 'fichier_import')
                            <span class="badge bg-warning text-dark">Important</span>
                        @else
                            <span class="badge bg-info">Information</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Type :</strong><br>
                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $alerte->type)) }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Date :</strong><br>
                            {{ $alerte->date_alerte->format('d/m/Y H:i') }}
                            <small class="text-muted">({{ $alerte->date_alerte->diffForHumans() }})</small>
                        </div>
                    </div>

                    @if ($alerte->partenaire)
                        <div class="mb-3">
                            <strong>Partenaire :</strong><br>
                            <span class="badge"
                                style="background-color: var(--ceet-primary); color: white;">{{ $alerte->partenaire->nom }}</span>
                            <small class="text-muted">{{ $alerte->partenaire->code }}</small>
                        </div>
                    @endif

                    <div class="mb-3">
                        <strong>Type d'alerte :</strong>
                        <h4>{{ ucfirst(str_replace('_', ' ', $alerte->type)) }}</h4>
                    </div>

                    <div class="mb-3">
                        <strong>Message :</strong>
                        <div
                            class="alert alert-{{ $alerte->type === 'transaction_echouee' || $alerte->type === 'anomalie' ? 'danger' : ($alerte->type === 'fichier_import' ? 'warning' : 'info') }}">
                            {{ $alerte->message }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Statut :</strong><br>
                        <span class="badge bg-info"><i class="fas fa-clock me-1"></i>Créé le
                            {{ $alerte->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('alertes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
