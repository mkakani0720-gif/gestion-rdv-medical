@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')

<div class="card auth-card">
    <h1>Mot de passe oublié</h1>
    <p class="muted">Saisissez votre email pour recevoir un lien de réinitialisation.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', '') }}" required>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions field">
            <button type="submit" class="btn">Envoyer le lien</button>
        </div>
    </form>

    <p><a href="{{ route('login') }}">Retour à la connexion</a></p>
</div>

@endsection
