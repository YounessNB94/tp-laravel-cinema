<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Genre</th>
                <th>Distributeur</th>
                <th>Durée</th>
                <th>Année</th>
                <th>À l'affiche</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($films as $film)
                <tr>
                    <td><a href="{{ route('films.show', $film) }}">{{ $film->titre }}</a></td>
                    <td>
                        @if ($film->genre)
                            <a class="genre" href="{{ route('genres.show', $film->genre) }}">{{ $film->genre->nom }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($film->distributeur)
                            <a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $film->duree_minutes ? $film->duree_minutes.' min' : '—' }}</td>
                    <td>{{ $film->annee_production ?: '—' }}</td>
                    <td>{{ $film->date_debut_affiche?->format('d/m/Y') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun film disponible.</td>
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
            <a href="{{ $films->previousPageUrl() }}">Précédent</a>
        @endif

        <span>Page {{ $films->currentPage() }} sur {{ $films->lastPage() }}</span>

        @if ($films->hasMorePages())
            <a href="{{ $films->nextPageUrl() }}">Suivant</a>
        @else
            <span class="pagination-disabled">Suivant</span>
        @endif
    </nav>
@endif
