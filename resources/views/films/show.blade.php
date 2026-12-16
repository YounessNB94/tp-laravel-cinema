@extends('layouts.app')

@section('title', $film->titre)

@section('content')
    <div class="page-header">
        <a href="{{ route('films.index') }}">← Retour au catalogue</a>
        <div class="resource-header">
            <h1>{{ $film->titre }}</h1>
            @include('films.actions')
        </div>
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
                        <td>{{ $seance->debut_seance->format('d/m/Y') }}</td>
                        <td>{{ $seance->debut_seance->format('H:i') }} – {{ $seance->fin_seance->format('H:i') }}</td>
                        <td>{{ $seance->salle?->libelle() ?? '—' }}</td>
                        <td><a href="{{ route('seances.show', $seance) }}">Consulter</a></td>
                    </tr>
                @empty
                    <x-empty-row columns="4">Aucune séance pour ce film.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
