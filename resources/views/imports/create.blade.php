@extends('layouts.app')

@section('title', 'Nouvel Import - CEET')
@section('page-title', 'Nouvel import de fichier')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-upload me-2"></i>Importer un fichier CSV</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('imports.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="partenaire_id" class="form-label">Partenaire <span class="text-danger">*</span></label>
                            <select id="partenaire_id" name="partenaire_id" class="form-select @error('partenaire_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez un partenaire</option>
                                @foreach ($partenaires as $partenaire)
                                    <option value="{{ $partenaire->id }}" {{ old('partenaire_id') == $partenaire->id ? 'selected' : '' }}>
                                        {{ $partenaire->nom }} - {{ $partenaire->type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('partenaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fichier" class="form-label">Fichier CSV <span class="text-danger">*</span></label>
                            <input id="fichier" type="file" name="fichier" class="form-control @error('fichier') is-invalid @enderror" accept=".csv,.txt" required>
                            <div class="form-text">
                                Formats acceptés : CSV, TXT (10 MB maximum)
                            </div>
                            @error('fichier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Information :</strong> L'import sera traité en arrière-plan. Vous serez notifié une fois le traitement terminé.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('imports.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-1"></i>Lancer l'import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
