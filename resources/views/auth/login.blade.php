@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <form class="login-form" action="{{ route('login.store') }}" method="POST">
        @csrf
        <h1>Connexion</h1>

        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" autocomplete="username" required
               value="{{ is_string(old('email')) ? old('email') : '' }}"
               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')
            <span id="email-error" role="alert">{{ $message }}</span>
        @enderror

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required
               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
        @error('password')
            <span id="password-error" role="alert">{{ $message }}</span>
        @enderror

        <button type="submit">Se connecter</button>
    </form>
@endsection
