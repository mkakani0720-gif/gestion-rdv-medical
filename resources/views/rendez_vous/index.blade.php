@extends('layouts.app')

@section('title', 'Mes rendez-vous')

@section('content')

<div class="page-head">
    <h1>Mes rendez-vous</h1>
    <a href="{{ route('rendez-vous.create') }}" class="btn">
        @include('partials.icon', ['name' => 'plus'])
        Réserver un rendez-vous
    </a>
</div>

<h2>À venir</h2>

<div class="grid">
    @forelse($aVenir as $rdv)
        @include('partials.carte-rdv', ['rdv' => $rdv])
    @empty
        <div class="empty full"><p>Aucun rendez-vous à venir.</p></div>
    @endforelse
</div>

<h2 class="section-title">Historique</h2>

<div class="grid">
    @forelse($historique as $rdv)
        @include('partials.carte-rdv', ['rdv' => $rdv])
    @empty
        <div class="empty full"><p>Aucun ancien rendez-vous.</p></div>
    @endforelse
</div>

@endsection
