@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')

<div class="page-head">
    <h1>Mon profil</h1>
</div>

<div class="card form-card">
    <h2>Mes informations</h2>

    <form method="POST" action="{{ route('profil.update') }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        @if($user->role === 'patient')
        <div class="field">
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $user->patient?->telephone) }}">
            @error('telephone')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="date_naissance">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance', substr((string) $user->patient?->date_naissance, 0, 10)) }}">
            @error('date_naissance')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" value="{{ old('adresse', $user->patient?->adresse) }}">
            @error('adresse')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        @elseif($user->role === 'medecin')
        <div class="field">
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $user->medecin?->telephone) }}">
            @error('telephone')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="adresse_cabinet">Adresse du cabinet</label>
            <input type="text" id="adresse_cabinet" name="adresse_cabinet" value="{{ old('adresse_cabinet', $user->medecin?->adresse_cabinet) }}">
            @error('adresse_cabinet')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        @endif

        <button type="submit" class="btn">Enregistrer</button>
    </form>
</div>

<h2 class="section-title">Mot de passe</h2>

<div class="card form-card">
    <form method="POST" action="{{ route('profil.password') }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="mot_de_passe_actuel">Mot de passe actuel</label>
            <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" required>
            @error('mot_de_passe_actuel')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            @error('password_confirmation')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Modifier le mot de passe</button>
    </form>
</div>

@endsection
