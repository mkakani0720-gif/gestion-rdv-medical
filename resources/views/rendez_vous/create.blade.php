
@extends('layouts.app')

@section('title', 'Réserver un rendez-vous')

@section('content')

<div class="page-head">
    <div>
        <h1>Réserver un rendez-vous</h1>
        <p>Choisissez un médecin, une date puis un créneau.</p>
    </div>
</div>

<div class="card form-card">
<form action="{{ route('rendez-vous.store') }}" method="POST">

    @csrf

    {{-- Choisir un medecin --}}
    <div class="field">
        <label>Médecin</label>

        <select name="medecin_id" id="medecin_id" required>

            <option value="">Choisir un médecin</option>

            @foreach($medecins as $medecin)
                <option value="{{ $medecin->id }}"
                    {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>

                    {{ $medecin->user->name }}
                    - {{ $medecin->specialite->nom }}

                </option>
            @endforeach

        </select>

        @error('medecin_id')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>


    {{-- Choisir une date --}}
    <div class="field">
        <label>Date du rendez-vous</label>

        <input
            type="date"
            name="date_rendez_vous"
            id="date_rendez_vous"
            value="{{ old('date_rendez_vous') }}"
            min="{{ date('Y-m-d') }}"
            required
        >

        @error('date_rendez_vous')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>


    {{-- Choisir un creneau disponible --}}
    <div class="field">
        <label>Heure du rendez-vous</label>

        <select
            name="heure_debut"
            id="heure_debut"
            required
            disabled
        >

            <option value="">
                Choisissez d'abord un médecin et une date
            </option>

        </select>

        <p id="message-creneaux" class="hint">
            Chaque rendez-vous dure 60 minutes.
        </p>

        @error('heure_debut')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>


    {{-- Motif du rendez-vous --}}
    <div class="field">
        <label>Motif</label>

        <textarea
            name="motif"
            id="motif"
        >{{ old('motif') }}</textarea>

        @error('motif')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>


    {{-- Boutons --}}
    <div class="form-actions">
    <button type="submit" class="btn">
        Réserver
    </button>

    <a href="{{ route('rendez-vous.index') }}" class="btn btn-secondary">
        Annuler
    </a>
    </div>

</form>
</div>


{{-- JavaScript : chargement automatique des creneaux --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const medecinSelect = document.getElementById('medecin_id');

    const dateInput = document.getElementById('date_rendez_vous');

    const heureSelect = document.getElementById('heure_debut');

    const message = document.getElementById('message-creneaux');


    function chargerCreneaux() {

        const medecinId = medecinSelect.value;

        const date = dateInput.value;


        // Vider les anciennes heures
        heureSelect.innerHTML = '';

        heureSelect.disabled = true;


        // Verifier que le medecin et la date sont choisis
        if (!medecinId || !date) {

            heureSelect.innerHTML =
                '<option value="">Choisissez un médecin et une date</option>';

            message.textContent =
                'Chaque rendez-vous dure 60 minutes.';

            return;
        }


        // Afficher le chargement
        heureSelect.innerHTML =
            '<option value="">Chargement...</option>';


        // Construire l'URL de la requete
        const url = new URL(
            @json(route('rendez-vous.availableSlots')),
            window.location.origin
        );

        url.searchParams.set('medecin_id', medecinId);

        url.searchParams.set('date_rendez_vous', date);


        // Envoyer la requete a Laravel
        fetch(url)

            .then(response => {

                if (!response.ok) {
                    throw new Error('Erreur lors du chargement');
                }

                return response.json();

            })

            .then(creneaux => {

                // Vider la liste
                heureSelect.innerHTML = '';


                // Verifier si des creneaux existent
                if (creneaux.length === 0) {

                    heureSelect.innerHTML =
                        '<option value="">Aucun créneau disponible</option>';

                    message.textContent =
                        'Aucun rendez-vous disponible pour cette date.';

                    return;
                }


                // Ajouter la premiere option
                heureSelect.innerHTML =
                    '<option value="">Choisir une heure</option>';


                // Ajouter chaque creneau disponible
                creneaux.forEach(creneau => {

                    const option = document.createElement('option');

                    option.value = creneau.heure_debut;

                    option.textContent =
                        creneau.heure_debut + ' - ' + creneau.heure_fin;

                    heureSelect.appendChild(option);

                });


                // Autoriser le choix
                heureSelect.disabled = false;

                message.textContent =
                    'Choisissez un créneau de 60 minutes.';

            })


            .catch(error => {

                heureSelect.innerHTML =
                    '<option value="">Erreur de chargement</option>';

                message.textContent =
                    'Une erreur est survenue. Réessayez.';

                console.error(error);

            });

    }


    // Quand le medecin change
    medecinSelect.addEventListener('change', chargerCreneaux);


    // Quand la date change
    dateInput.addEventListener('change', chargerCreneaux);


    // Recharger les creneaux si les anciennes valeurs existent
    if (medecinSelect.value && dateInput.value) {
        chargerCreneaux();
    }

});

</script>

@endsection
