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
                </tr>
            </thead>
            <tbody>
                @forelse ($seances as $seance)
                    <tr>
                        <td><a href="{{ route('films.show', $seance->film) }}">{{ $seance->film->titre }}</a></td>
                        <td>{{ $seance->date_heure->format('d/m/Y') }}</td>
                        <td>{{ $seance->date_heure->format('H:i') }}</td>
                        <td>{{ $seance->salle }}</td>
                        <td>
                            @foreach ([$seance->projectionniste, $seance->caissier, $seance->controleur] as $employe)
                                <div>
                                    <strong>{{ $employe->fonction->nom }}</strong>
                                    {{ $employe->personne->nom }} {{ $employe->personne->prenom }}
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <x-empty-row columns="5">Aucune séance disponible.</x-empty-row>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
