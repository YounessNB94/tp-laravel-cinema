@extends('layouts.app')

@section('title', 'Séances')

@section('content')
    <div class="page-header seance-header">
        <h1>Séances</h1>
        <a class="seance-button" href="{{ route('seances.create') }}">Nouvelle séance</a>
    </div>

    @if (session('success'))
        <p class="seance-success" role="status">{{ session('success') }}</p>
    @endif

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
                    <tr>
                        <td colspan="5">Aucune séance disponible.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
