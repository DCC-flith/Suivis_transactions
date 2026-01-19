@extends('layouts.app')

@section('title', 'Modifier le Profil')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Modifier le Profil</h2>
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Changer le Mot de Passe</h2>
                    @include('profile.partials.update-password-form')
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Supprimer le Compte</h2>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection