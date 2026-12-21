@extends('layouts.app')

@section('title', 'Nouveau mot de passe')

@section('content')

<div class="card auth-card">
    <h1>Nouveau mot de passe</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
            @error('password_confirmation')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions field">
            <button type="submit" class="btn">Réinitialiser</button>
        </div>
    </form>
</div>

@endsection
