@php
    $libelles = [
        'en_attente' => 'En attente',
        'accepte' => 'Accepté',
        'refuse' => 'Refusé',
        'annule' => 'Annulé',
        'termine' => 'Terminé',
        'expire' => 'Expiré',
    ];
@endphp
<span class="badge badge-{{ $statut }}">{{ $libelles[$statut] ?? $statut }}</span>
