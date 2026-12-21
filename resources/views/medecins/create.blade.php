
@extends('layouts.app')

@section('title', 'Ajouter un médecin')

@section('content')

<div class="page-head">
    <h1>Ajouter un médecin</h1>
</div>

<div class="card form-card">

<form action="{{ route('admin.medecins.store') }}" method="POST">
    @csrf

    <div class="form-grid">
    <div class="field">
        <label>Nom complet</label>
        <input type="text" name="name" value="{{ old('name') }}">

        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Mot de passe</label>
        <input type="password" name="password">

        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation">
    </div>

    <div class="field">
        <label>Spécialité</label>

        <select name="specialite_id">
            <option value="">Choisir une spécialité</option>

            @foreach($specialites as $specialite)
                <option value="{{ $specialite->id }}"
                    {{ old('specialite_id') == $specialite->id ? 'selected' : '' }}>
                    {{ $specialite->nom }}
                </option>
            @endforeach
        </select>

        @error('specialite_id')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Téléphone</label>
        <input type="text" name="telephone" value="{{ old('telephone') }}">

        @error('telephone')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Adresse du cabinet</label>
        <input type="text" name="adresse_cabinet"
            value="{{ old('adresse_cabinet') }}">

        @error('adresse_cabinet')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    </div>

    <div class="form-actions">
    <button type="submit" class="btn">Ajouter le médecin</button>

    <a href="{{ route('admin.medecins.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
</div>

@endsection
