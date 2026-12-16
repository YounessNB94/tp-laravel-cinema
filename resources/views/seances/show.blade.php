@extends('layouts.app')

@section('title', 'Séance · '.$seance->film->titre)

@section('content')
    <div class="page-header">
        <a href="{{ route('seances.index') }}">← Retour à la liste des séances</a>
        <div class="resource-header">
            <h1>Séance du {{ $seance->date_heure->format('d/m/Y à H:i') }}</h1>
            @include('seances.actions')
        </div>
        <p>{{ $seance->salle }}</p>
    </div>

    <h2>Film</h2>
    <a href="{{ route('films.show', $seance->film) }}">{{ $seance->film->titre }}</a>

    <h2>Équipe</h2>
    @include('seances.equipe')
@endsection
