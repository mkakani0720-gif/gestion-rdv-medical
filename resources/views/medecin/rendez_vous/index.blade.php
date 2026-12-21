@extends('layouts.app')

@section('title', 'Rendez-vous des patients')

@section('content')

<div class="page-head">
    <div>
        <h1>Les rendez-vous de mes patients</h1>
        <p>Acceptez, refusez ou clôturez les rendez-vous.</p>
    </div>
</div>

<h2>À venir</h2>
@include('partials.table-rdv-medecin', ['liste' => $aVenir, 'vide' => 'Aucun rendez-vous à venir.'])

@if($aCloturer->isNotEmpty())
    <h2 class="section-title">À clôturer</h2>
    @include('partials.table-rdv-medecin', ['liste' => $aCloturer, 'vide' => ''])
@endif

<h2 class="section-title">Historique</h2>
@include('partials.table-rdv-medecin', ['liste' => $historique, 'vide' => 'Aucun ancien rendez-vous.'])

@endsection
