@if($liste->isEmpty())
    <div class="empty"><p>{{ $vide }}</p></div>
@else
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Patient</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($liste as $rdv)
                    @php
                        $actions = [];

                        if ($rdv->estAVenir() && $rdv->statut === 'en_attente') {
                            $actions = [['accepte', 'Accepter', 'check', ''], ['refuse', 'Refuser', 'x', 'btn-danger']];
                        } elseif ($rdv->estAVenir()) {
                            $actions = [['annule', 'Annuler', 'x', 'btn-danger']];
                        } elseif ($rdv->statut === 'accepte') {
                            $actions = [['termine', 'Terminer', 'check', '']];
                        }
                    @endphp
                    <tr>
                        <td><strong>{{ $rdv->patient->user->name }}</strong></td>
                        <td>{{ $rdv->debut()->format('d/m/Y') }}</td>
                        <td style="white-space:nowrap">{{ substr($rdv->heure_debut, 0, 5) }} - {{ substr($rdv->heure_fin, 0, 5) }}</td>
                        <td>{{ $rdv->motif ?? 'Non précisé' }}</td>
                        <td>@include('partials.statut', ['statut' => $rdv->statutAffiche()])</td>
                        <td style="white-space:nowrap">
                            @foreach($actions as [$valeur, $libelle, $icone, $classe])
                                <form action="{{ route('medecin.rendez-vous.updateStatus', $rdv->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="statut" value="{{ $valeur }}">
                                    <button type="submit" class="btn btn-sm {{ $classe }}"
                                        @if($valeur === 'annule') onclick="return confirm('Voulez-vous annuler ce rendez-vous ?')" @endif>
                                        @include('partials.icon', ['name' => $icone])
                                        {{ $libelle }}
                                    </button>
                                </form>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
