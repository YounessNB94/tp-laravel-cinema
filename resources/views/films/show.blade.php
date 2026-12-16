@extends('layouts.app')

@section('title', $film->titre)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <h1>{{ $film->titre }}</h1>
        <p>
            {{ $film->annee_production ? 'Production '.$film->annee_production : 'Année inconnue' }}
            · {{ $film->duree_minutes ? $film->duree_minutes.' min' : 'durée inconnue' }}
        </p>
        @if ($film->date_debut_affiche)
            <p>
                À l'affiche du {{ $film->date_debut_affiche->format('d/m/Y') }}
                @if ($film->date_fin_affiche)
                    au {{ $film->date_fin_affiche->format('d/m/Y') }}
                @endif
            </p>
        @endif
        @if ($film->genre)
            <a class="genre" href="{{ route('genres.show', $film->genre) }}">{{ $film->genre->nom }}</a>
        @endif
        @if ($film->distributeur)
            · Distribué par
            <a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a>
        @endif
    </div>

    <h2>Résumé</h2>
    <p>{{ $film->resum ?: 'Aucun résumé disponible.' }}</p>
@endsection
