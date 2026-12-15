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
                <tr>
                    <td colspan="5">Aucun film disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($films->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($films->onFirstPage())
            <span class="pagination-disabled">Précédent</span>
        @else
            <a href="{{ $films->previousPageUrl() }}">
                Précédent
            </a>
        @endif

        <span>
            Page {{ $films->currentPage() }}
            sur {{ $films->lastPage() }}
        </span>

        @if ($films->hasMorePages())
            <a href="{{ $films->nextPageUrl() }}">
                Suivant
            </a>
        @else
            <span class="pagination-disabled">Suivant</span>
        @endif
    </nav>
@endif
