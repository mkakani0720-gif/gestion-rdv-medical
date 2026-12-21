@extends('layouts.app')

@section('title', 'Tous les rendez-vous')

@section('content')

<div class="page-head">
    <h1>Tous les rendez-vous</h1>
</div>

<form method="GET" action="{{ route('admin.rendez-vous.index') }}" class="filters">
    <select name="statut" aria-label="Statut">
        <option value="">Tous les statuts</option>
        @foreach(['en_attente' => 'En attente', 'accepte' => 'Accepté', 'refuse' => 'Refusé', 'annule' => 'Annulé', 'termine' => 'Terminé'] as $valeur => $libelle)
            <option value="{{ $valeur }}" {{ $statut === $valeur ? 'selected' : '' }}>{{ $libelle }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Filtrer</button>
</form>

@if($rendezVous->isEmpty())
    <div class="empty"><p>Aucun rendez-vous.</p></div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Patient</th><th>Médecin</th><th>Date</th><th>Heure</th><th>Statut</th></tr>
            </thead>
            <tbody>
                @foreach($rendezVous as $rdv)
                    <tr>
                        <td>{{ $rdv->patient->user->name }}</td>
                        <td>{{ $rdv->medecin->user->name }}</td>
                        <td>{{ $rdv->debut()->format('d/m/Y') }}</td>
                        <td>{{ substr($rdv->heure_debut, 0, 5) }}</td>
                        <td>@include('partials.statut', ['statut' => $rdv->statutAffiche()])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($rendezVous->hasPages())
        <div class="pager">
            @if($rendezVous->previousPageUrl())
                <a href="{{ $rendezVous->previousPageUrl() }}" class="btn btn-secondary btn-sm">Précédent</a>
            @endif
            <span class="muted">Page {{ $rendezVous->currentPage() }} sur {{ $rendezVous->lastPage() }}</span>
            @if($rendezVous->nextPageUrl())
                <a href="{{ $rendezVous->nextPageUrl() }}" class="btn btn-secondary btn-sm">Suivant</a>
            @endif
        </div>
    @endif
@endif

@endsection
