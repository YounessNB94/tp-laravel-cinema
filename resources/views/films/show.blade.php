@extends('layouts.app')

@section('title', $film->titre)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <h1>{{ $film->titre }}</h1>
        <p>Sortie le {{ $film->date_sortie->format('d/m/Y') }} · {{ $film->duree }} min</p>
        <a class="genre" href="{{ route('genres.show', $film->genre) }}">{{ $film->genre->nom }}</a>
        · Distribué par
        <a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a>
    </div>

    <h2>Synopsis</h2>
    <p>{{ $film->synopsis }}</p>
@endsection
