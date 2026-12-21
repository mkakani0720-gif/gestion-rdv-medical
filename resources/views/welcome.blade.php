@extends('layouts.app')

@section('title', 'Plateforme médicale')

@section('content')

<section class="hero">
    <div>
        <h1>Prenez rendez-vous avec votre médecin</h1>
        <p>Choisissez une spécialité, consultez les profils des médecins et réservez le créneau qui vous convient.</p>

        <div class="form-actions">
            <a href="{{ route('medecins.index') }}" class="btn">Trouver un médecin</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-secondary">Créer un compte patient</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Mon espace</a>
            @endguest
        </div>
    </div>

    <div class="card">
        <h2>Comment ça marche</h2>
        <ol class="steps">
            <li>Créez votre compte patient</li>
            <li>Choisissez un médecin et une date</li>
            <li>Réservez un créneau, puis attendez la confirmation du médecin</li>
        </ol>
    </div>
</section>

<h2 class="section-title">Nos spécialités</h2>

<div class="grid">
    @foreach(['Cardiologie', 'Dermatologie', 'Pédiatrie', 'Ophtalmologie', 'Dentisterie', 'Gynécologie'] as $nom)
        <a href="{{ route('specialites.index') }}" class="card tile">
            @include('partials.specialite-icon', ['nom' => $nom])
            <h3>{{ $nom }}</h3>
        </a>
    @endforeach
</div>

@endsection
