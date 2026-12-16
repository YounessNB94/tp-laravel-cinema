<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Genre</th>
                <th>Distributeur</th>
                <th>Durée</th>
                <th>Date de sortie</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($films as $film)
                <tr>
                    <td><a href="{{ route('films.show', $film) }}">{{ $film->titre }}</a></td>
                    <td>
                        <a class="genre" href="{{ route('genres.show', $film->genre) }}">
                            {{ $film->genre->nom }}
                        </a>
                    </td>
                    <td><a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a></td>
                    <td>{{ $film->duree }} min</td>
                    <td>{{ $film->date_sortie->format('d/m/Y') }}</td>
                </tr>
            @empty
                <x-empty-row columns="5">Aucun film disponible.</x-empty-row>
            @endforelse
        </tbody>
    </table>
</div>

<x-pagination :paginator="$films" />
