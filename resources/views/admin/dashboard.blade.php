@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<div class="page-head">
    <div>
        <h1>Administration</h1>
        <p>Vue d'ensemble de la plateforme.</p>
    </div>
</div>

<div class="stats">
    @foreach($stats as $libelle => $total)
        <div class="card stat">
            <strong>{{ $total }}</strong>
            <span>{{ $libelle }}</span>
        </div>
    @endforeach
</div>

<h2 class="section-title">Rendez-vous par statut</h2>

@if($parStatut->isEmpty())
    <div class="empty"><p>Aucun rendez-vous pour le moment.</p></div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Statut</th><th>Nombre</th></tr></thead>
            <tbody>
                @foreach($parStatut as $statut => $total)
                    <tr>
                        <td>@include('partials.statut', ['statut' => $statut])</td>
                        <td>{{ $total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<h2 class="section-title">Gestion</h2>

<div class="grid">
    <a href="{{ route('admin.medecins.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'users'])</span>
        <div><h3>Gérer les médecins</h3><p>Ajouter, modifier ou supprimer</p></div>
    </a>
    <a href="{{ route('admin.specialites.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'grid'])</span>
        <div><h3>Gérer les spécialités</h3><p>Ajouter, modifier ou supprimer</p></div>
    </a>
    <a href="{{ route('admin.rendez-vous.index') }}" class="card tile">
        <span class="spec-icon">@include('partials.icon', ['name' => 'calendar'])</span>
        <div><h3>Rendez-vous</h3><p>Consulter toutes les réservations</p></div>
    </a>
</div>

@endsection
