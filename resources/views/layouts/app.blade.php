<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Gestion médicale')</title>

    <link rel="stylesheet" href="{{ asset('css/medical.css') }}?v={{ @filemtime(public_path('css/medical.css')) }}">
</head>

<body>

@php
    $liens = [];

    if (auth()->guest()) {
        $liens = [
            ['specialites.index', 'Spécialités', 'grid', 'specialites.*'],
            ['medecins.index', 'Médecins', 'users', 'medecins.*'],
        ];
    } elseif (auth()->user()->role === 'admin') {
        $liens = [
            ['admin.dashboard', 'Tableau de bord', 'home', 'admin.dashboard'],
            ['admin.specialites.index', 'Gérer les spécialités', 'grid', ['admin.specialites.index', 'admin.specialites.create', 'admin.specialites.edit']],
            ['admin.medecins.index', 'Gérer les médecins', 'users', ['admin.medecins.index', 'admin.medecins.create', 'admin.medecins.edit']],
            ['admin.rendez-vous.index', 'Rendez-vous', 'calendar', 'admin.rendez-vous.*'],
        ];
    } elseif (auth()->user()->role === 'medecin') {
        $liens = [
            ['medecin.dashboard', 'Tableau de bord', 'home', 'medecin.dashboard'],
            ['medecin.disponibilites.index', 'Disponibilités', 'clock', 'medecin.disponibilites.*'],
            ['medecin.rendez-vous.index', 'Rendez-vous', 'calendar', 'medecin.rendez-vous.*'],
        ];
    } elseif (auth()->user()->role === 'patient') {
        $liens = [
            ['patient.dashboard', 'Tableau de bord', 'home', 'patient.dashboard'],
            ['specialites.index', 'Spécialités', 'grid', 'specialites.*'],
            ['medecins.index', 'Médecins', 'users', 'medecins.*'],
            ['rendez-vous.index', 'Mes rendez-vous', 'calendar', 'rendez-vous.index'],
            ['rendez-vous.create', 'Réserver', 'plus', 'rendez-vous.create'],
        ];
    }

    if (auth()->check()) {
        $liens[] = ['profil.edit', 'Mon profil', 'user', 'profil.*'];
    }
@endphp

@auth
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">@include('partials.icon', ['name' => 'plus'])</span>
            Plateforme médicale
        </a>

        <nav>
            @foreach($liens as [$route, $texte, $icone, $actif])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($actif) ? 'active' : '' }}">
                    @include('partials.icon', ['name' => $icone])
                    {{ $texte }}
                </a>
            @endforeach
        </nav>

        <div class="user-box">
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role === 'medecin' ? 'Médecin' : auth()->user()->role }}</div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Déconnexion</button>
            </form>
        </div>
    </aside>
@else
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark">@include('partials.icon', ['name' => 'plus'])</span>
                Plateforme médicale
            </a>

            <nav>
                @foreach($liens as [$route, $texte, $icone, $actif])
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($actif) ? 'active' : '' }}">{{ $texte }}</a>
                @endforeach
                <a href="{{ route('login') }}" class="btn btn-secondary">Connexion</a>
                <a href="{{ route('register') }}" class="btn">Inscription</a>
            </nav>
        </div>
    </header>
@endauth

    <main class="content">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>
    </main>

@auth
</div>
@endauth

</body>
</html>
