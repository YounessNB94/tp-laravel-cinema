@extends('layouts.app')

@section('title', 'Genres')

@section('content')
    <div class="page-header resource-header">
        <h1>Genres</h1>
        <x-action-button :href="route('genres.create')">Nouveau genre</x-action-button>
    </div>

    <div class="table-container">
        <table class="genre-list">
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Description</th>
                    <th scope="col">Films</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($genres as $genre)
                    <tr>
                        <td>{{ $genre->nom }}</td>
                        <td>{{ $genre->description ?? '—' }}</td>
                        <td>{{ $genre->films_count }}</td>
                        <td>
                            <div class="resource-actions">
                                <a href="{{ route('genres.show', $genre) }}">Consulter</a>
                                <a href="{{ route('genres.edit', $genre) }}">Modifier</a>
                                <x-delete-form :action="route('genres.destroy', $genre)"
                                               :confirm="'Supprimer le genre « '.$genre->nom.' » ?'" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-empty-row columns="4">Aucun genre disponible.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$genres" />
@endsection
