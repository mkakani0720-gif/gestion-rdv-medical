@extends('layouts.app')

@section('title', 'Profil patient')

@section('content')

<div class="page-head">
    <h1>Profil du patient</h1>
</div>

<div class="card">
    <h2>{{ $patient->user->name }}</h2>
    <ul class="infos">
        <li>@include('partials.icon', ['name' => 'mail']) {{ $patient->user->email }}</li>
        <li>@include('partials.icon', ['name' => 'phone']) {{ $patient->telephone ?? 'Non renseigné' }}</li>
    </ul>
</div>

<h2 class="section-title">Mes rendez-vous</h2>

@if($patient->rendezVous->isEmpty())
    <div class="empty"><p>Aucun rendez-vous.</p></div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Médecin</th><th>Date</th><th>Heure</th><th>Statut</th></tr>
            </thead>
            <tbody>
                @foreach($patient->rendezVous as $rdv)
                    <tr>
                        <td>{{ $rdv->medecin->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') }}</td>
                        <td>{{ substr($rdv->heure_debut, 0, 5) }}</td>
                        <td>@include('partials.statut', ['statut' => $rdv->statutAffiche()])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
