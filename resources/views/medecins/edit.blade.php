
@extends('layouts.app')

@section('title', 'Modifier un médecin')

@section('content')

<div class="page-head">
    <h1>Modifier le médecin</h1>
</div>

<div class="card form-card">

<form action="{{ route('admin.medecins.update', $medecin->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="form-grid">
    <div class="field">
        <label>Nom complet</label>
        <input type="text" name="name"
            value="{{ old('name', $medecin->user->name) }}">

        @error('name')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email', $medecin->user->email) }}">

        @error('email')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Nouveau mot de passe (facultatif)</label>
        <input type="password" name="password">

        @error('password')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Confirmer le nouveau mot de passe</label>
        <input type="password" name="password_confirmation">
    </div>

    <div class="field">
        <label>Spécialité</label>

        <select name="specialite_id">
            @foreach($specialites as $specialite)
                <option value="{{ $specialite->id }}"
                    {{ old('specialite_id', $medecin->specialite_id) == $specialite->id ? 'selected' : '' }}>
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
        <input type="text" name="telephone"
            value="{{ old('telephone', $medecin->telephone) }}">
    </div>

    <div class="field">
        <label>Adresse du cabinet</label>
        <input type="text" name="adresse_cabinet"
            value="{{ old('adresse_cabinet', $medecin->adresse_cabinet) }}">
    </div>

    </div>

    <div class="form-actions">
    <button type="submit" class="btn">Enregistrer les modifications</button>

    <a href="{{ route('admin.medecins.index') }}" class="btn btn-secondary">Annuler</a>
    </div>

</form>
</div>

@endsection
