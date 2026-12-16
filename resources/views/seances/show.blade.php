@extends('layouts.app')

@section('title', 'Séance · '.($seance->film?->titre ?? 'Film indisponible'))

@section('content')
    <div class="page-header">
        <a href="{{ route('seances.index') }}">← Retour à la liste des séances</a>
        <div class="resource-header">
            <h1>Séance du {{ $seance->debut_seance->format('d/m/Y à H:i') }}</h1>
            @include('seances.actions')
        </div>
        <p>Fin le {{ $seance->fin_seance->format('d/m/Y à H:i') }}</p>
        <p>{{ $seance->salle?->libelle() ?? '—' }}</p>
    </div>

    <h2>Film</h2>
    @if ($seance->film)
        <a href="{{ route('films.show', $seance->film) }}">{{ $seance->film->titre }}</a>
    @else
        Film indisponible
    @endif

    <h2>Équipe</h2>
    @include('seances.equipe')
@endsection
