@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                    <h1 class="text-2xl font-bold text-gray-900 mb-4">Tableau de bord</h1>
                    <p>{{ __('You\'re logged in!') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
