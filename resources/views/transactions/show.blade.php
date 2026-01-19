@extends('layouts.app')

@section('title', 'Détail de la transaction - CEET')
@section('page-title', 'Transaction #' . $transaction->id)

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>Transaction #{{ $transaction->id }}
                        @if ($transaction->statut === 'reussie')
                            <span class="badge bg-success ms-2">Réussie</span>
                        @else
                            <span class="badge bg-danger ms-2">Échouée</span>
                        @endif
                    </h5>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Colonne gauche -->
                        <div class="col-lg-6 mb-3">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations générales</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table-sm table-borderless table">
                                        <tr>
                                            <td width="40%"><strong>Date de transaction :</strong></td>
                                            <td>{{ $transaction->date_transaction->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Partenaire :</strong></td>
                                            <td>
                                                <span class="badge bg-info">{{ $transaction->partenaire->nom }}</span>
                                                <small class="text-muted">({{ $transaction->partenaire->code }})</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Référence :</strong></td>
                                            <td><code>{{ $transaction->reference_transaction }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Importé le :</strong></td>
                                            <td>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</td>
                                        </tr>
                                        @if ($transaction->fichierImport)
                                            <tr>
                                                <td><strong>Fichier d'import :</strong></td>
                                                <td>
                                                    <a href="{{ route('imports.show', $transaction->fichierImport) }}">
                                                        <i class="fas fa-file me-1"></i>{{ $transaction->fichierImport->nom_fichier }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>Informations client</h6>
                                </div>
                                <div class="card-body">
                                    @if ($transaction->client)
                                        <table class="table-sm table-borderless table">
                                            <tr>
                                                <td width="40%"><strong>Nom :</strong></td>
                                                <td>{{ $transaction->client->nom }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Téléphone :</strong></td>
                                                <td>{{ $transaction->client->telephone ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Email :</strong></td>
                                                <td>{{ $transaction->client->email ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nombre de compteurs :</strong></td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $transaction->client->transactions()->distinct('numero_compteur')->count('numero_compteur') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total transactions :</strong></td>
                                                <td>
                                                    <span class="badge" style="background-color: #E81717; color: white;">{{ $transaction->client->transactions()->count() }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    @else
                                        <div class="alert alert-warning mb-0">
                                            <i class="fas fa-exclamation-triangle me-2"></i>Aucune information client disponible
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Colonne droite -->
                        <div class="col-lg-6 mb-3">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Détails compteur</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table-sm table-borderless table">
                                        <tr>
                                            <td width="40%"><strong>Numéro compteur :</strong></td>
                                            <td><code class="fs-5">{{ $transaction->numero_compteur }}</code></td>
                                        </tr>
                                        <tr>
                                            <td><strong>kWh vendus :</strong></td>
                                            <td>
                                                @if ($transaction->kwh)
                                                    <span class="text-success fs-5 fw-bold">{{ number_format($transaction->kwh, 2) }} kWh</span>
                                                @else
                                                    <span class="text-muted">Non disponible</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Jeton :</strong></td>
                                            <td>
                                                @if ($transaction->jeton)
                                                    <code class="fs-6">{{ $transaction->jeton }}</code>
                                                @else
                                                    <span class="text-muted">Non disponible</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Historique du compteur -->
                                    <div class="mt-3">
                                        <h6 class="text-muted">Historique de ce compteur</h6>
                                        @php
                                            $historiqueCompteur = \App\Models\Transaction::where('numero_compteur', $transaction->numero_compteur)->where('id', '!=', $transaction->id)->latest('date_transaction')->limit(5)->get();
                                        @endphp

                                        @if ($historiqueCompteur->count() > 0)
                                            <div class="list-group list-group-flush">
                                                @foreach ($historiqueCompteur as $hist)
                                                    <a href="{{ route('transactions.show', $hist) }}" class="list-group-item list-group-item-action py-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small>
                                                                {{ $hist->date_transaction->format('d/m/Y') }}
                                                                <span class="badge bg-light text-dark">{{ $hist->partenaire->code }}</span>
                                                            </small>
                                                            <div>
                                                                <span class="fw-bold">{{ number_format($hist->montant) }} F</span>
                                                                @if ($hist->statut === 'reussie')
                                                                    <i class="fas fa-check-circle text-success ms-1"></i>
                                                                @else
                                                                    <i class="fas fa-times-circle text-danger ms-1"></i>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <small class="text-muted">Première transaction pour ce compteur</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Informations financières</h6>
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-2">Montant de la transaction</h6>
                                    <h1 class="display-4 {{ $transaction->statut === 'reussie' ? 'text-success' : 'text-danger' }} mb-3">
                                        {{ number_format($transaction->montant, 0, ',', ' ') }} FCFA
                                    </h1>

                                    @if ($transaction->kwh && $transaction->statut === 'reussie')
                                        <div class="alert alert-info mb-0">
                                            <small>
                                                <i class="fas fa-calculator me-1"></i>
                                                Prix par kWh : <strong>{{ number_format($transaction->montant / $transaction->kwh, 0) }} FCFA/kWh</strong>
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message d'erreur si échec -->
                    @if ($transaction->statut === 'echouee' && $transaction->message_erreur)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Message d'erreur</h6>
                                    </div>
                                    <div class="card-body">
                                        <code class="text-danger">{{ $transaction->message_erreur }}</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
