
@extends('layouts.app')

@section('content')

<div class="page-head">
    <h1>Modifier une spécialité</h1>
</div>

<div class="card form-card">

<form action="{{ route('admin.specialites.update', $specialite->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
        <label>Nom de la spécialité</label>
        <input
            type="text"
            name="nom"
            value="{{ old('nom', $specialite->nom) }}"
        >

        @error('nom')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Description</label>
        <textarea name="description">{{ old('description', $specialite->description) }}</textarea>

        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
    <button type="submit" class="btn">Enregistrer les modifications</button>

    <a href="{{ route('admin.specialites.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
</div>

@endsection
