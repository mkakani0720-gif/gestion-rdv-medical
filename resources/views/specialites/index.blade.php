@extends('layouts.app')

@section('title', 'Spécialités')

@section('content')

<div class="page-head">
    <div>
        <h1>Spécialités médicales</h1>
        <p>Les spécialités disponibles sur la plateforme.</p>
    </div>

    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('admin.specialites.create') }}" class="btn">
            @include('partials.icon', ['name' => 'plus'])
            Ajouter une spécialité
        </a>
    @endif
</div>

<div class="grid">
    @forelse($specialites as $specialite)

        <div class="card card-item">
            <div class="card-head">
                @include('partials.specialite-icon', ['nom' => $specialite->nom])
                <h3>{{ $specialite->nom }}</h3>
            </div>

            <p class="muted">{{ $specialite->description }}</p>

            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="card-actions">
                    <a href="{{ route('admin.specialites.edit', $specialite->id) }}" class="btn btn-secondary btn-sm">
                        @include('partials.icon', ['name' => 'edit'])
                        Modifier
                    </a>

                    <form action="{{ route('admin.specialites.destroy', $specialite->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Voulez-vous supprimer cette spécialité ?')">
                            @include('partials.icon', ['name' => 'trash'])
                            Supprimer
                        </button>
                    </form>
                </div>
            @endif
        </div>

    @empty
        <div class="empty full"><p>Aucune spécialité disponible.</p></div>
    @endforelse
</div>

@endsection
