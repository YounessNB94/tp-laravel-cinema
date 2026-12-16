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
                    <th scope="col">Horaire</th>
                    <th scope="col">Salle</th>
                    <th scope="col">Équipe</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($seances as $seance)
                    <tr>
                        <td>
                            @if ($seance->film)
                                <a href="{{ route('films.show', $seance->film) }}">{{ $seance->film->titre }}</a>
                            @else
                                Film supprimé
                            @endif
                        </td>
                        <td>{{ $seance->debut_seance->format('d/m/Y') }}</td>
                        <td>{{ $seance->debut_seance->format('H:i') }} – {{ $seance->fin_seance->format('H:i') }}</td>
                        <td>{{ $seance->salle?->libelle() ?? '—' }}</td>
                        <td>
                            @foreach (['ouvreur' => 'Ouvreur', 'technicien' => 'Technicien', 'menage' => 'Ménage'] as $relation => $libelle)
                                <div>
                                    <strong>{{ $libelle }}</strong>
                                    {{ $seance->{$relation}?->nomComplet() ?? '—' }}
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Aucune séance programmée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
