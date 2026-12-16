@extends('layouts.app')

@section('title', $film->titre)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <div class="resource-header">
            <h1>{{ $film->titre }}</h1>
            @include('films.actions')
        </div>
        <p>Sortie le {{ $film->date_sortie->format('d/m/Y') }} · {{ $film->duree }} min</p>
        <a class="genre" href="{{ route('genres.show', $film->genre) }}">{{ $film->genre->nom }}</a>
        · Distribué par
        <a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a>
    </div>

    <h2>Synopsis</h2>
    <p class="film-synopsis">{{ $film->synopsis }}</p>

    <h2>Séances associées ({{ $seances->count() }})</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">Date</th>
                    <th scope="col">Heure</th>
                    <th scope="col">Salle</th>
                    <th scope="col">Séance</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($seances as $seance)
                    <tr>
                        <td>{{ $seance->date_heure->format('d/m/Y') }}</td>
                        <td>{{ $seance->date_heure->format('H:i') }}</td>
                        <td>{{ $seance->salle }}</td>
                        <td><a href="{{ route('seances.show', $seance) }}">Consulter</a></td>
                    </tr>
                @empty
                    <x-empty-row columns="4">Aucune séance pour ce film.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
