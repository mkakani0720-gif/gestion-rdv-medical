@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<div class="page-head">
    <div>
        <h1>Espace patient</h1>
        <p>Bonjour {{ auth()->user()->name }}, que souhaitez-vous faire ?</p>
    </div>
</div>

<div class="grid">
    <a href="{{ route('rendez-vous.create') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'plus'])</span>
        <div>
            <h3>Réserver un rendez-vous</h3>
            <p>Choisir un médecin et un créneau</p>
        </div>
    </a>
    <a href="{{ route('rendez-vous.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'calendar'])</span>
        <div>
            <h3>Mes rendez-vous</h3>
            <p>Suivre leur statut</p>
        </div>
    </a>
    <a href="{{ route('medecins.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'users'])</span>
        <div>
            <h3>Consulter les médecins</h3>
            <p>Profils et disponibilités</p>
        </div>
    </a>
    <a href="{{ route('specialites.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'grid'])</span>
        <div>
            <h3>Consulter les spécialités</h3>
            <p>Découvrir les services</p>
        </div>
    </a>
</div>

@endsection
