<div class="table-container">
    <table class="film-list">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Genre</th>
                <th>Distributeur</th>
                <th>Durée</th>
                <th>Date de sortie</th>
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
                        <a class="genre" href="{{ route('genres.show', $film->genre) }}">
                            {{ $film->genre->nom }}
                        </a>
                    </td>
                    <td><a href="{{ route('distributeurs.show', $film->distributeur) }}">{{ $film->distributeur->nom }}</a></td>
                    <td>{{ $film->duree }} min</td>
                    <td>{{ $film->date_sortie->format('d/m/Y') }}</td>
                    @if ($showActions ?? false)
                        <td>@include('films.actions')</td>
                    @endif
                </tr>
            @empty
                <x-empty-row :columns="($showActions ?? false) ? 6 : 5">Aucun film disponible.</x-empty-row>
            @endforelse
        </tbody>
    </table>
</div>

<x-pagination :paginator="$films" />
