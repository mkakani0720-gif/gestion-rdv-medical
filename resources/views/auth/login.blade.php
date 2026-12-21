@extends('layouts.app')

@section('title', 'Connexion')

@section('content')

<div class="card auth-card">
    <h1>Connexion</h1>
    <p class="muted">Accédez à votre espace.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>

        <p class="field"><a href="{{ route('password.request') }}">Mot de passe oublié ?</a></p>

        <div class="form-actions field">
            <button type="submit" class="btn">Se connecter</button>
        </div>
    </form>

    <p>Vous n'avez pas de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
</div>

@endsection
