<div class="card card-item">
    <div class="card-head">
        @include('partials.specialite-icon', ['nom' => $rdv->medecin->specialite->nom])
        <div>
            <h3>Dr. {{ $rdv->medecin->user->name }}</h3>
            <p class="muted">{{ $rdv->medecin->specialite->nom }}</p>
        </div>
    </div>

    <div>@include('partials.statut', ['statut' => $rdv->statutAffiche()])</div>

    <ul class="infos">
        <li>@include('partials.icon', ['name' => 'calendar']) {{ $rdv->debut()->format('d/m/Y') }}</li>
        <li>@include('partials.icon', ['name' => 'clock']) {{ substr($rdv->heure_debut, 0, 5) }} - {{ substr($rdv->heure_fin, 0, 5) }}</li>
    </ul>

    <p><strong>Motif :</strong> {{ $rdv->motif ?? 'Non précisé' }}</p>

    @if($rdv->estAVenir())
        <div class="card-actions">
            <form action="{{ route('rendez-vous.cancel', $rdv->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Voulez-vous annuler ce rendez-vous ?')">
                    @include('partials.icon', ['name' => 'x'])
                    Annuler
                </button>
            </form>
        </div>
    @endif
</div>
