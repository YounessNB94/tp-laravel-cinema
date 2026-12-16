<div class="table-container">
    <table class="film-list">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Genre</th>
                <th>Distributeur</th>
                <th>Durée</th>
                <th>Année</th>
                <th>À l’affiche</th>
                @if ($showActions ?? false)
                    <th>Actions</th>
                @endif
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
                    @if ($showActions ?? false)
                        <td>@include('films.actions')</td>
                    @endif
                </tr>
            @empty
                <x-empty-row :columns="($showActions ?? false) ? 7 : 6">Aucun film disponible.</x-empty-row>
            @endforelse
        </tbody>
    </table>
</div>

<x-pagination :paginator="$films" />
