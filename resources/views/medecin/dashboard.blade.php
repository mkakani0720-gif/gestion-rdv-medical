@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<div class="page-head">
    <div>
        <h1>Espace médecin</h1>
        <p>Bonjour {{ auth()->user()->name }}, voici votre espace de travail.</p>
    </div>
</div>

<div class="grid">
    <a href="{{ route('medecin.disponibilites.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'clock'])</span>
        <div>
            <h3>Mes disponibilités</h3>
            <p>Définir vos jours et horaires</p>
        </div>
    </a>
    <a href="{{ route('medecin.rendez-vous.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'calendar'])</span>
        <div>
            <h3>Rendez-vous</h3>
            <p>Accepter ou refuser les demandes</p>
        </div>
    </a>
</div>

@endsection
