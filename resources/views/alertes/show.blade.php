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
                    @if($alerte->priorite === 'haute')
                        <span class="badge bg-danger">
                            <i class="fas fa-exclamation-triangle me-1"></i>Haute priorité
                        </span>
                    @elseif($alerte->priorite === 'moyenne')
                        <span class="badge bg-warning text-dark">Moyenne priorité</span>
                    @else
                        <span class="badge bg-info">Basse priorité</span>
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

                @if($alerte->partenaire)
                <div class="mb-3">
                    <strong>Partenaire :</strong><br>
                    <span class="badge" style="background-color: #E81717; color: white;">{{ $alerte->partenaire->nom }}</span>
                    <small class="text-muted">{{ $alerte->partenaire->code }}</small>
                </div>
                @endif

                <div class="mb-3">
                    <strong>Titre :</strong>
                    <h4>{{ $alerte->titre }}</h4>
                </div>

                <div class="mb-3">
                    <strong>Message :</strong>
                    <div class="alert alert-{{ $alerte->priorite === 'haute' ? 'danger' : ($alerte->priorite === 'moyenne' ? 'warning' : 'info') }}">
                        {{ $alerte->message }}
                    </div>
                </div>

                <div class="mb-3">
                    <strong>Statut :</strong><br>
                    @if($alerte->lu)
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Lu</span>
                        <small class="text-muted">le {{ $alerte->updated_at->format('d/m/Y H:i') }}</small>
                    @else
                        <span class="badge bg-warning text-dark"><i class="fas fa-circle" style="font-size: 6px;"></i> Non lu</span>
                    @endif
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('alertes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>

                    @if(!$alerte->lu)
                    <form action="{{ route('alertes.update', $alerte) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="lu" value="1">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i>Marquer comme lu
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
