@extends('layouts.app')

@section('title', 'Distributeurs')

@section('content')
    <div class="page-header resource-header">
        <h1>Distributeurs</h1>
        <x-action-button :href="route('distributeurs.create')">Nouveau distributeur</x-action-button>
    </div>

    <div class="table-container">
        <table class="distributeur-list">
            <thead>
                <tr>
                    <th scope="col">Nom</th>
                    <th scope="col">Description</th>
                    <th scope="col">Films</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($distributeurs as $distributeur)
                    <tr>
                        <td>{{ $distributeur->nom }}</td>
                        <td>{{ $distributeur->description ?? '—' }}</td>
                        <td>{{ $distributeur->films_count }}</td>
                        <td>
                            <div class="resource-actions">
                                <a href="{{ route('distributeurs.show', $distributeur) }}">Consulter</a>
                                <a href="{{ route('distributeurs.edit', $distributeur) }}">Modifier</a>
                                <x-delete-form :action="route('distributeurs.destroy', $distributeur)"
                                               :confirm="'Supprimer le distributeur « '.$distributeur->nom.' » ?'" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <x-empty-row columns="4">Aucun distributeur disponible.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :paginator="$distributeurs" />
@endsection
