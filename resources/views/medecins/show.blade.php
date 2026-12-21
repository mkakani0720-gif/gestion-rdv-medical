@extends('layouts.app')

@section('title', 'Profil médecin')

@section('content')

@php
    $jours = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 0 => 'Dimanche'];

    $disponibilitesActives = $medecin->disponibilites
        ->where('active', true)
        ->sortBy(function ($disponibilite) {
            return $disponibilite->jour_semaine == 0
                ? 7
                : $disponibilite->jour_semaine;
        });
@endphp

<div class="page-head">
    <div class="card-head">
        @include('partials.specialite-icon', ['nom' => $medecin->specialite->nom])
        <div>
            <h1>{{ $medecin->user->name }}</h1>
            <p>{{ $medecin->specialite->nom }}</p>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->role === 'patient')
        <a href="{{ route('rendez-vous.create') }}" class="btn">Réserver un rendez-vous</a>
    @endif
</div>

<div class="card">
    <h2>Coordonnées</h2>
    <ul class="infos">
        <li>@include('partials.icon', ['name' => 'mail']) {{ $medecin->user->email }}</li>
        <li>@include('partials.icon', ['name' => 'phone']) {{ $medecin->telephone ?? 'Non renseigné' }}</li>
        <li>@include('partials.icon', ['name' => 'pin']) {{ $medecin->adresse_cabinet ?? 'Non renseignée' }}</li>
    </ul>
</div>

<h2 class="section-title">Disponibilités</h2>

@if($disponibilitesActives->isEmpty())
    <div class="empty"><p>Aucune disponibilité.</p></div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Jour</th><th>De</th><th>À</th></tr>
            </thead>
            <tbody>
                @foreach($disponibilitesActives as $disponibilite)
                    <tr>
                        <td><strong>{{ $jours[$disponibilite->jour_semaine] ?? 'Inconnu' }}</strong></td>
                        <td>{{ substr($disponibilite->heure_debut, 0, 5) }}</td>
                        <td>{{ substr($disponibilite->heure_fin, 0, 5) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
