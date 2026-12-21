@extends('layouts.app')

@section('title', 'Médecins')

@section('content')

<div class="page-head">
    <div>
        <h1>Nos médecins</h1>
        <p>Consultez les profils et les spécialités.</p>
    </div>

    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('admin.medecins.create') }}" class="btn">
            @include('partials.icon', ['name' => 'plus'])
            Ajouter un médecin
        </a>
    @endif
</div>

<form method="GET" action="{{ url()->current() }}" class="filters">
    <input type="search" name="q" value="{{ $recherche }}" placeholder="Nom du médecin" aria-label="Nom du médecin">

    <select name="specialite" aria-label="Spécialité">
        <option value="">Toutes les spécialités</option>
        @foreach($specialites as $specialite)
            <option value="{{ $specialite->id }}" {{ $specialiteId == $specialite->id ? 'selected' : '' }}>{{ $specialite->nom }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn">Rechercher</button>

    @if($recherche !== '' || $specialiteId)
        <a href="{{ url()->current() }}" class="btn btn-secondary">Effacer</a>
    @endif
</form>

<div class="grid">
    @forelse($medecins as $medecin)

        <div class="card card-item">
            <div class="card-head">
                @include('partials.specialite-icon', ['nom' => $medecin->specialite->nom])
                <div>
                    <h3>{{ $medecin->user->name }}</h3>
                    <p class="muted">{{ $medecin->specialite->nom }}</p>
                </div>
            </div>

            <ul class="infos">
                <li>
                    @include('partials.icon', ['name' => 'phone'])
                    {{ $medecin->telephone ?? 'Non renseigné' }}
                </li>
            </ul>

            <div class="card-actions">
                <a href="{{ route('medecins.show', $medecin->id) }}" class="btn btn-sm">Voir le profil</a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.medecins.edit', $medecin->id) }}" class="btn btn-secondary btn-sm">
                        @include('partials.icon', ['name' => 'edit'])
                        Modifier
                    </a>

                    <form action="{{ route('admin.medecins.destroy', $medecin->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Voulez-vous supprimer ce médecin ?')">
                            @include('partials.icon', ['name' => 'trash'])
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>

    @empty
        <div class="empty full"><p>Aucun médecin trouvé.</p></div>
    @endforelse
</div>

@endsection
