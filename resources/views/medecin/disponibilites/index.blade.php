
@extends('layouts.app')

@section('content')

<div class="page-head">
    <div>
        <h1>Gestion de mes disponibilités</h1>
        <p>Les patients réservent dans ces plages horaires.</p>
    </div>
</div>

<div class="card form-card">
<h2>Ajouter une disponibilité</h2>

<form action="{{ route('medecin.disponibilites.store') }}" method="POST">
    @csrf

    <div class="form-grid">
    <div class="field full">
        <label>Jour de la semaine</label>

        <select name="jour_semaine">
            <option value="1" {{ old('jour_semaine') == '1' ? 'selected' : '' }}>Lundi</option>
            <option value="2" {{ old('jour_semaine') == '2' ? 'selected' : '' }}>Mardi</option>
            <option value="3" {{ old('jour_semaine') == '3' ? 'selected' : '' }}>Mercredi</option>
            <option value="4" {{ old('jour_semaine') == '4' ? 'selected' : '' }}>Jeudi</option>
            <option value="5" {{ old('jour_semaine') == '5' ? 'selected' : '' }}>Vendredi</option>
            <option value="6" {{ old('jour_semaine') == '6' ? 'selected' : '' }}>Samedi</option>
            <option value="0" {{ old('jour_semaine') == '0' ? 'selected' : '' }}>Dimanche</option>
        </select>

        @error('jour_semaine')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Heure de début</label>
        <input type="time" name="heure_debut" value="{{ old('heure_debut') }}">

        @error('heure_debut')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label>Heure de fin</label>
        <input type="time" name="heure_fin" value="{{ old('heure_fin') }}">

        @error('heure_fin')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    </div>

    <button type="submit" class="btn">Ajouter</button>
</form>
</div>

<h2 class="section-title">Mes disponibilités</h2>

@if($disponibilites->isEmpty())

    <div class="empty"><p>Aucune disponibilité enregistrée.</p></div>

@else

    @php
        $jours = [
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
            0 => 'Dimanche'
        ];
    @endphp

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Jour</th>
                <th>Heure de début</th>
                <th>Heure de fin</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($disponibilites->sortBy(fn($item) => $item->jour_semaine == 0 ? 7 : $item->jour_semaine) as $disponibilite)
                <tr>
                    <td>
                        {{ $jours[$disponibilite->jour_semaine] ?? 'Inconnu' }}
                    </td>

                    <td>{{ substr($disponibilite->heure_debut, 0, 5) }}</td>

                    <td>{{ substr($disponibilite->heure_fin, 0, 5) }}</td>

                    <td>
                        <form
                            action="{{ route('medecin.disponibilites.destroy', $disponibilite->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

@endif

@endsection
