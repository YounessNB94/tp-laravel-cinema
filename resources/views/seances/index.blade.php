@extends('layouts.app')

@section('title', 'Séances')

@section('content')
    <div class="page-header seance-header">
        <h1>Séances</h1>
        <x-action-button :href="route('seances.create')">Nouvelle séance</x-action-button>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">Film</th>
                    <th scope="col">Date</th>
                    <th scope="col">Heure</th>
                    <th scope="col">Salle</th>
                    <th scope="col">Équipe</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($seances as $seance)
                    <tr>
                        <td>
                            @if ($seance->film)
                                <a href="{{ route('films.show', $seance->film) }}">{{ $seance->film->titre }}</a>
                            @else
                                Film indisponible
                            @endif
                        </td>
                        <td>{{ $seance->debut_seance->format('d/m/Y') }}</td>
                        <td>{{ $seance->debut_seance->format('H:i') }} – {{ $seance->fin_seance->format('H:i') }}</td>
                        <td>{{ $seance->salle?->libelle() ?? '—' }}</td>
                        <td>@include('seances.equipe')</td>
                        <td>@include('seances.actions', ['showLink' => true])</td>
                    </tr>
                @empty
                    <x-empty-row columns="6">Aucune séance disponible.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
